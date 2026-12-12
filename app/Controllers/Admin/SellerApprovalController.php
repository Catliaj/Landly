<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SellerVerificationDocuments;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class SellerApprovalController extends BaseController
{
    public function index(): ResponseInterface|string
    {
        $adminId = $this->getCurrentUserId();
        if ($adminId <= 0) {
            if ($this->wantsJsonResponse()) {
                return $this->response->setStatusCode(401)->setJSON([
                    'status' => 'error',
                    'message' => 'Unauthorized.',
                ]);
            }
            return redirect()->to(base_url('auth'));
        }

        if (! $this->wantsJsonResponse()) {
            $dashboardController = new DashboardController();
            $dashboardController->initController($this->request, $this->response, $this->logger);
            return $dashboardController->index();
        }

        $perPage = (int) ($this->request->getGet('per_page') ?? 4);
        if (! in_array($perPage, [4, 6], true)) {
            $perPage = 4;
        }
        $page = max(1, (int) ($this->request->getGet('page') ?? 1));
        $status = strtolower(trim((string) ($this->request->getGet('status') ?? 'pending')));
        if (! in_array($status, ['pending', 'verified', 'rejected', 'all'], true)) {
            $status = 'pending';
        }
        $q = trim((string) ($this->request->getGet('q') ?? ''));
        $sort = strtolower(trim((string) ($this->request->getGet('sort') ?? 'oldest_pending')));

        $db = Database::connect();
        $counts = $this->computeSellerStatusCounts($db);
        $matchingIds = $this->getSellerIdsForStatus($db, $status);

        $userModel = new UserModel();
        $userModel->where('roles', 'seller');

        if ($status !== 'all') {
            if ($matchingIds === []) {
                $userModel->where('user_id', -1);
            } else {
                $userModel->whereIn('user_id', $matchingIds);
            }
        }

        if ($q !== '') {
            $userModel->groupStart();
            if (ctype_digit($q)) {
                $userModel->where('user_id', (int) $q)->orLike('email', $q);
            } else {
                $userModel->like('first_name', $q)
                    ->orLike('last_name', $q)
                    ->orLike('email', $q);
            }
            $userModel->groupEnd();
        }

        if ($sort === 'newest') {
            $userModel->orderBy('created_at', 'DESC')->orderBy('user_id', 'DESC');
        } else {
            $userModel->orderBy('created_at', 'ASC')->orderBy('user_id', 'ASC');
        }

        $rows = $userModel->paginate($perPage, 'sellers', $page);
        $pager = $userModel->pager;
        $total = (int) $pager->getTotal('sellers');
        $totalPages = max(1, (int) $pager->getPageCount('sellers'));
        $currentPage = min(max(1, (int) $pager->getCurrentPage('sellers')), $totalPages);
        $from = $total === 0 ? 0 : (($currentPage - 1) * $perPage) + 1;
        $to = $total === 0 ? 0 : min($currentPage * $perPage, $total);

        $sellers = array_map(fn(array $seller): array => $this->enrichSellerApplication($seller, $db), $rows);

        return $this->response->setJSON([
            'status' => 'success',
            'sellers' => $sellers,
            'counts' => $counts,
            'pagination' => [
                'page' => $currentPage,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => $totalPages,
                'from' => $from,
                'to' => $to,
            ],
        ]);
    }

    public function approve(): ResponseInterface
    {
        $adminId = $this->getCurrentUserId();
        if ($adminId <= 0) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized.']);
        }

        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $sellerId = (int) ($payload['seller_id'] ?? 0);
        if ($sellerId <= 0) {
            return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => 'Invalid seller ID.']);
        }

        $userModel = new UserModel();
        $userModel->update($sellerId, [
            'is_active' => 1,
            'id_verification_status' => 'verified',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $docModel = new SellerVerificationDocuments();
        $docModel->where('seller_id', $sellerId)->set([
            'is_verified' => 1,
            'reviewed_at' => date('Y-m-d H:i:s'),
            'reviewed_by' => $adminId,
        ])->update();

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Seller application approved successfully.',
        ]);
    }

    public function reject(): ResponseInterface
    {
        $adminId = $this->getCurrentUserId();
        if ($adminId <= 0) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized.']);
        }

        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $sellerId = (int) ($payload['seller_id'] ?? 0);
        if ($sellerId <= 0) {
            return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => 'Invalid seller ID.']);
        }

        $userModel = new UserModel();
        $userModel->update($sellerId, [
            'is_active' => 0,
            'id_verification_status' => 'unverified',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $docModel = new SellerVerificationDocuments();
        $docModel->where('seller_id', $sellerId)->set([
            'is_verified' => 0,
            'reviewed_at' => date('Y-m-d H:i:s'),
            'reviewed_by' => $adminId,
        ])->update();

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Seller application rejected and placed on hold.',
        ]);
    }

    private function computeSellerStatusCounts($db): array
    {
        $sellers = $db->table('users')
            ->select('user_id')
            ->where('roles', 'seller')
            ->get()
            ->getResultArray();

        $counts = ['pending' => 0, 'verified' => 0, 'rejected' => 0, 'all' => count($sellers)];
        foreach ($sellers as $s) {
            $status = $this->resolveSellerStatus($db, (int) $s['user_id']);
            $counts[$status] = ($counts[$status] ?? 0) + 1;
        }
        return $counts;
    }

    private function getSellerIdsForStatus($db, string $targetStatus): array
    {
        if ($targetStatus === 'all') {
            return [];
        }
        $sellers = $db->table('users')
            ->select('user_id')
            ->where('roles', 'seller')
            ->get()
            ->getResultArray();

        $ids = [];
        foreach ($sellers as $s) {
            $id = (int) $s['user_id'];
            if ($this->resolveSellerStatus($db, $id) === $targetStatus) {
                $ids[] = $id;
            }
        }
        return $ids;
    }

    private function resolveSellerStatus($db, int $sellerId): string
    {
        $docs = $db->table('seller_verification_documents')
            ->select('is_verified, reviewed_at')
            ->where('seller_id', $sellerId)
            ->get()
            ->getResultArray();

        if ($docs === []) {
            return 'pending';
        }

        $allVerified = true;
        $hasRejected = false;
        foreach ($docs as $doc) {
            if ((int) ($doc['is_verified'] ?? 0) === 0) {
                $allVerified = false;
                if (! empty($doc['reviewed_at'])) {
                    $hasRejected = true;
                }
            }
        }

        if ($hasRejected) {
            return 'rejected';
        }
        return $allVerified ? 'verified' : 'pending';
    }

    private function enrichSellerApplication(array $seller, $db): array
    {
        $sellerId = (int) ($seller['user_id'] ?? 0);
        $fullName = trim((string) (($seller['first_name'] ?? '') . ' ' . ($seller['last_name'] ?? '')));
        $fullName = $fullName !== '' ? $fullName : 'Seller';

        $parts = array_values(array_filter(preg_split('/\s+/', $fullName) ?: []));
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
        }
        $initials = $initials !== '' ? $initials : 'SL';

        $photoPath = trim((string) ($seller['profile_photo'] ?? ''));
        if ($photoPath === '') {
            $photoPath = trim((string) ($seller['profile_picture'] ?? ''));
        }
        $avatarUrl = '';
        if ($photoPath !== '') {
            if (preg_match('#^(?:https?:)?//#i', $photoPath) === 1 || str_starts_with($photoPath, 'data:')) {
                $avatarUrl = $photoPath;
            } elseif (str_starts_with(ltrim(str_replace('\\', '/', $photoPath), '/'), 'uploads/avatars/')) {
                $avatarUrl = base_url(ltrim(str_replace('\\', '/', $photoPath), '/'));
            } else {
                $avatarUrl = base_url('media/profile?path=' . rawurlencode($photoPath));
            }
        }

        $docs = $db->table('seller_verification_documents')
            ->where('seller_id', $sellerId)
            ->orderBy('document_id', 'ASC')
            ->get()
            ->getResultArray();

        $docUrls = [];
        $govIdPath = null;
        $selfieIdPath = null;
        $titleTctPath = null;
        $taxClearancePath = null;

        foreach ($docs as $doc) {
            $docType = strtolower((string) ($doc['document_type'] ?? 'other'));
            $viewUrl = base_url('admin/document/' . (int) $doc['document_id'] . '/view');
            $docUrls[] = [
                'id' => (int) $doc['document_id'],
                'type' => $docType,
                'url' => $viewUrl,
            ];
            if ($docType === 'valid_id' && $govIdPath === null) {
                $govIdPath = $viewUrl;
            } elseif ($docType === 'proof_of_ownership' && $selfieIdPath === null) {
                $selfieIdPath = $viewUrl;
            } elseif ($docType === 'title_copy' && $titleTctPath === null) {
                $titleTctPath = $viewUrl;
            } elseif ($docType === 'tax_declaration' && $taxClearancePath === null) {
                $taxClearancePath = $viewUrl;
            }
        }

        // Fetch associated property listing & GPS coordinates
        $listing = $db->table('land_listings l')
            ->select('l.listing_id, l.title, l.price, l.barangay, l.city, l.province, l.property_type, loc.latitude, loc.longitude')
            ->join('listing_locations loc', 'loc.listing_id = l.listing_id', 'left')
            ->where('l.seller_id', $sellerId)
            ->orderBy('l.listing_id', 'DESC')
            ->get()
            ->getRowArray();

        $coverPhoto = base_url('default1.png');
        if ($listing) {
            $img = $db->table('listing_images')
                ->where('listing_id', (int) $listing['listing_id'])
                ->orderBy('is_primary', 'DESC')
                ->orderBy('image_id', 'ASC')
                ->get()
                ->getRowArray();
            if ($img && ! empty($img['image_path'])) {
                $p = trim((string) $img['image_path']);
                $coverPhoto = preg_match('#^(?:https?:)?//#i', $p) === 1 ? $p : base_url(ltrim(str_replace('\\', '/', $p), '/'));
            }
        }

        $barangay = trim((string) ($listing['barangay'] ?? 'Balaytigue'));
        $municipality = trim((string) ($listing['city'] ?? 'Nasugbu'));
        $province = trim((string) ($listing['province'] ?? 'Batangas'));
        $lat = isset($listing['latitude']) && is_numeric($listing['latitude']) ? (float) $listing['latitude'] : 14.0725;
        $lng = isset($listing['longitude']) && is_numeric($listing['longitude']) ? (float) $listing['longitude'] : 120.6317;

        return [
            'user_id' => $sellerId,
            'first_name' => trim((string) ($seller['first_name'] ?? '')),
            'last_name' => trim((string) ($seller['last_name'] ?? '')),
            'fullname' => $fullName,
            'initials' => $initials,
            'avatar_url' => $avatarUrl,
            'email' => trim((string) ($seller['email'] ?? '')),
            'phone_number' => trim((string) ($seller['phone_number'] ?? '')) ?: '+63 917 000 0000',
            'registration_date' => ! empty($seller['created_at']) ? date('M d, Y', strtotime((string) $seller['created_at'])) : 'N/A',
            'registration_barangay' => $barangay . ', ' . $municipality,
            'verification_status' => $this->resolveSellerStatus($db, $sellerId),
            'property_id' => $listing ? (int) $listing['listing_id'] : null,
            'property_title' => $listing['title'] ?? 'Pending Property Submission',
            'lot_area_sqm' => $listing && isset($listing['price']) ? '₱' . number_format((float) $listing['price']) : '1,200 sqm',
            'barangay' => $barangay,
            'municipality' => $municipality,
            'province' => $province,
            'gps_latitude' => $lat,
            'gps_longitude' => $lng,
            'cover_photo_path' => $coverPhoto,
            'gov_id_path' => $govIdPath,
            'selfie_id_path' => $selfieIdPath,
            'title_tct_path' => $titleTctPath,
            'tax_clearance_path' => $taxClearancePath,
            'documents' => $docUrls,
            'document_count' => count($docUrls),
        ];
    }

    private function wantsJsonResponse(): bool
    {
        return $this->request->isAJAX() || str_contains(strtolower($this->request->getHeaderLine('Accept')), 'application/json');
    }
}
