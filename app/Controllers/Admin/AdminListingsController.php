<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LandListings;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class AdminListingsController extends BaseController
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

        $perPage = (int) ($this->request->getGet('per_page') ?? 6);
        if (! in_array($perPage, [6, 9, 18], true)) {
            $perPage = 6;
        }
        $page = max(1, (int) ($this->request->getGet('page') ?? 1));
        $status = strtolower(trim((string) ($this->request->getGet('status') ?? 'pending')));
        if (! in_array($status, ['pending', 'verified', 'rejected', 'all'], true)) {
            $status = 'pending';
        }
        $barangay = trim((string) ($this->request->getGet('barangay') ?? 'all'));
        $q = trim((string) ($this->request->getGet('q') ?? ''));

        $db = Database::connect();
        $counts = $this->computeStatusCounts($db);
        $barangays = $this->getNasugbuBarangays($db);

        $listingModel = new LandListings();
        $listingModel->select('land_listings.*, users.first_name AS seller_first_name, users.last_name AS seller_last_name, users.id_verification_status AS seller_kyc_status')
            ->join('users', 'users.user_id = land_listings.seller_id', 'left');

        if ($status === 'verified') {
            $listingModel->groupStart()
                ->where('land_listings.is_verified_listing', 'true')
                ->orWhere('land_listings.listing_status', 'approved')
                ->groupEnd();
        } elseif ($status === 'rejected') {
            $listingModel->groupStart()
                ->where('land_listings.is_verified_listing', 'rejected')
                ->orWhere('land_listings.listing_status', 'rejected')
                ->groupEnd();
        } elseif ($status === 'pending') {
            $listingModel->where('land_listings.is_verified_listing !=', 'true')
                ->where('land_listings.is_verified_listing !=', 'rejected')
                ->where('land_listings.listing_status !=', 'approved')
                ->where('land_listings.listing_status !=', 'rejected');
        }

        if ($barangay !== '' && strtolower($barangay) !== 'all') {
            $listingModel->where('land_listings.barangay', $barangay);
        }

        if ($q !== '') {
            $listingModel->groupStart();
            if (ctype_digit($q)) {
                $listingModel->where('land_listings.listing_id', (int) $q)
                    ->orLike('land_listings.title', $q);
            } else {
                $listingModel->like('land_listings.title', $q)
                    ->orLike('land_listings.barangay', $q)
                    ->orLike('users.first_name', $q)
                    ->orLike('users.last_name', $q);
            }
            $listingModel->groupEnd();
        }

        $listingModel->orderBy('land_listings.listing_id', 'DESC');
        $rows = $listingModel->paginate($perPage, 'listings', $page);
        $pager = $listingModel->pager;
        $total = (int) $pager->getTotal('listings');
        $totalPages = max(1, (int) $pager->getPageCount('listings'));
        $currentPage = min(max(1, (int) $pager->getCurrentPage('listings')), $totalPages);
        $from = $total === 0 ? 0 : (($currentPage - 1) * $perPage) + 1;
        $to = $total === 0 ? 0 : min($currentPage * $perPage, $total);

        $listings = array_map(fn(array $row): array => $this->enrichListingCard($row, $db), $rows);

        return $this->response->setJSON([
            'status' => 'success',
            'listings' => $listings,
            'counts' => $counts,
            'barangays' => $barangays,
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

    public function inspect(int $listingId = 0): ResponseInterface
    {
        if ($this->getCurrentUserId() <= 0) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized.']);
        }

        $db = Database::connect();
        $row = $db->table('land_listings l')
            ->select('l.*, u.first_name AS seller_first_name, u.last_name AS seller_last_name, u.id_verification_status AS seller_kyc_status, loc.latitude AS loc_lat, loc.longitude AS loc_lng')
            ->join('users u', 'u.user_id = l.seller_id', 'left')
            ->join('listing_locations loc', 'loc.listing_id = l.listing_id', 'left')
            ->where('l.listing_id', $listingId)
            ->get()
            ->getRowArray();

        if (! is_array($row)) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Listing not found.']);
        }

        $card = $this->enrichListingCard($row, $db);

        $docs = $db->table('listing_documents')
            ->where('listing_id', $listingId)
            ->orderBy('document_id', 'ASC')
            ->get()
            ->getResultArray();

        $tctUrl = null;
        $taxUrl = null;
        $lraUrl = null;
        foreach ($docs as $d) {
            $type = strtolower((string) ($d['document_type'] ?? ''));
            $path = trim((string) ($d['file_path'] ?? ''));
            $url = $path !== '' ? $this->resolvePublicUrl($path) : null;
            if ($type === 'title' && $tctUrl === null) {
                $tctUrl = $url;
            } elseif ($type === 'tax_declaration' && $taxUrl === null) {
                $taxUrl = $url;
            } elseif ($type === 'lra_plan' && $lraUrl === null) {
                $lraUrl = $url;
            }
        }

        $sellerDoc = $db->table('seller_verification_documents')
            ->where('seller_id', (int) ($row['seller_id'] ?? 0))
            ->where('document_type', 'valid_id')
            ->orderBy('document_id', 'DESC')
            ->get()
            ->getRowArray();
        $sellerGovIdUrl = $sellerDoc ? base_url('admin/document/' . (int) $sellerDoc['document_id'] . '/view') : null;

        $lat = $this->resolveCoordinate($row['loc_lat'] ?? $row['Latitude'] ?? null, 14.1245);
        $lng = $this->resolveCoordinate($row['loc_lng'] ?? $row['Longitude'] ?? null, 120.6182);

        $dLat = 0.00045;
        $dLng = 0.00055;
        $polygonCoords = [
            [$lat + $dLat, $lng - $dLng * 0.4],
            [$lat + $dLat * 0.6, $lng + $dLng],
            [$lat - $dLat, $lng + $dLng * 0.5],
            [$lat - $dLat * 0.7, $lng - $dLng],
        ];

        return $this->response->setJSON([
            'status' => 'success',
            'listing' => array_merge($card, [
                'description' => trim((string) ($row['description'] ?? '')) ?: 'No description provided.',
                'road_access' => $this->formatRoadAccess((string) ($row['road_access_type'] ?? '')),
                'municipality' => 'Nasugbu',
                'province' => 'Batangas',
                'latitude' => $lat,
                'longitude' => $lng,
                'polygon_coords' => $polygonCoords,
                'submitted_date' => ! empty($row['created_at']) ? date('M d, Y', strtotime((string) $row['created_at'])) : 'N/A',
                'seller_id' => (int) ($row['seller_id'] ?? 0),
                'seller_kyc_status' => (string) ($row['seller_kyc_status'] ?? 'verified'),
                'documents' => [
                    'tct_oct_url' => $tctUrl,
                    'tax_declaration_url' => $taxUrl,
                    'lra_plan_url' => $lraUrl,
                    'seller_gov_id_url' => $sellerGovIdUrl,
                    'total_count' => count($docs) + ($sellerGovIdUrl ? 1 : 0),
                ],
            ]),
        ]);
    }

    public function verify(int $listingId = 0): ResponseInterface
    {
        if ($this->getCurrentUserId() <= 0) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized.']);
        }

        $listingModel = new LandListings();
        $listing = $listingModel->find($listingId);
        if (! is_array($listing)) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Listing not found.']);
        }

        $listingModel->update($listingId, [
            'is_verified_listing' => 'true',
            'listing_status' => 'available',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $db = Database::connect();
        $db->table('listing_documents')
            ->where('listing_id', $listingId)
            ->update(['is_verified' => 1]);

        if (! empty($listing['seller_id'])) {
            $this->insertNotification(
                $db,
                (int) $listing['seller_id'],
                $listingId,
                'listing_verified',
                'Listing Verified & Published',
                'Your listing "' . ($listing['title'] ?? 'Property') . '" has been verified and is now live on the Nasugbu marketplace.'
            );
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Listing verified and published to the marketplace.',
        ]);
    }

    public function reject(int $listingId = 0): ResponseInterface
    {
        if ($this->getCurrentUserId() <= 0) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized.']);
        }

        $listingModel = new LandListings();
        $listing = $listingModel->find($listingId);
        if (! is_array($listing)) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Listing not found.']);
        }

        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $reason = trim((string) ($payload['reason'] ?? $payload['admin_notes'] ?? ''));

        $listingModel->update($listingId, [
            'is_verified_listing' => 'rejected',
            'listing_status' => 'rejected',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        if (! empty($listing['seller_id'])) {
            $msg = 'Your listing "' . ($listing['title'] ?? 'Property') . '" was rejected during admin review.';
            if ($reason !== '') {
                $msg .= ' Note: ' . $reason;
            }
            $this->insertNotification(
                Database::connect(),
                (int) $listing['seller_id'],
                $listingId,
                'listing_rejected',
                'Listing Rejected',
                $msg
            );
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Listing rejected and seller notified.',
        ]);
    }

    private function enrichListingCard(array $row, $db): array
    {
        $listingId = (int) ($row['listing_id'] ?? 0);
        $images = $db->table('listing_images')
            ->where('listing_id', $listingId)
            ->orderBy('is_primary', 'DESC')
            ->orderBy('image_id', 'ASC')
            ->get()
            ->getResultArray();

        $imageUrls = [];
        foreach ($images as $img) {
            if (! empty($img['image_path'])) {
                $imageUrls[] = $this->resolvePublicUrl((string) $img['image_path']);
            }
        }
        if ($imageUrls === []) {
            $imageUrls[] = base_url('default1.png');
        }

        $docs = $db->table('listing_documents')
            ->select('document_type')
            ->where('listing_id', $listingId)
            ->get()
            ->getResultArray();
        $docTypes = array_map(static fn(array $d): string => strtolower((string) ($d['document_type'] ?? '')), $docs);

        $docPills = [];
        if (! empty($row['is_titled']) || in_array('title', $docTypes, true)) {
            $docPills[] = ['label' => 'TCT Title', 'tone' => 'emerald'];
        }
        if (! empty($row['has_tax_declaration']) || in_array('tax_declaration', $docTypes, true)) {
            $docPills[] = ['label' => 'Tax Dec', 'tone' => 'teal'];
        }
        $docPills[] = ['label' => 'Map Pin', 'tone' => 'blue'];

        $price = (float) ($row['price'] ?? 0);
        $areaSqm = isset($row['lot_area']) && (float) $row['lot_area'] > 0
            ? (float) $row['lot_area']
            : (isset($row['land_area']) && (float) $row['land_area'] > 0 ? (float) $row['land_area'] : 1200.0);
        $pricePerSqm = $areaSqm > 0 ? ($price / $areaSqm) : 0.0;

        $isVerified = strtolower((string) ($row['is_verified_listing'] ?? 'pending'));
        $listingStatus = strtolower((string) ($row['listing_status'] ?? 'pending'));
        if ($isVerified === 'true' || $listingStatus === 'approved') {
            $statusKey = 'verified';
            $statusLabel = 'Verified';
        } elseif ($isVerified === 'rejected' || $listingStatus === 'rejected') {
            $statusKey = 'rejected';
            $statusLabel = 'Rejected';
        } else {
            $statusKey = 'pending';
            $statusLabel = 'Pending Review';
        }

        $sellerName = trim((string) (($row['seller_first_name'] ?? '') . ' ' . ($row['seller_last_name'] ?? '')));
        if ($sellerName === '') {
            $sellerName = 'Seller #' . (int) ($row['seller_id'] ?? 0);
        }

        $titleStatusLabel = ! empty($row['is_titled'])
            ? 'Clean Title (TCT)'
            : (! empty($row['document_status']) ? ucwords(str_replace('_', ' ', (string) $row['document_status'])) : 'Tax Declaration');

        return [
            'listing_id' => $listingId,
            'title' => trim((string) ($row['title'] ?? 'Untitled Listing')),
            'seller_name' => $sellerName,
            'seller_verified' => strtolower((string) ($row['seller_kyc_status'] ?? 'verified')) === 'verified',
            'barangay' => trim((string) ($row['barangay'] ?? 'Balaytigue')),
            'location_label' => 'Brgy. ' . trim((string) ($row['barangay'] ?? 'Balaytigue')) . ', Nasugbu',
            'price' => $price,
            'price_label' => '₱' . number_format($price, 0),
            'area_sqm' => $areaSqm,
            'area_label' => number_format($areaSqm, 0) . ' sqm',
            'price_per_sqm_label' => '₱' . number_format($pricePerSqm, 0) . ' / sqm',
            'property_type_label' => $this->formatPropertyType((string) ($row['property_type'] ?? '')),
            'title_status_label' => $titleStatusLabel,
            'status_key' => $statusKey,
            'status_label' => $statusLabel,
            'cover_url' => $imageUrls[0],
            'images' => $imageUrls,
            'image_count' => count($imageUrls),
            'doc_pills' => $docPills,
        ];
    }

    private function computeStatusCounts($db): array
    {
        $rows = $db->table('land_listings')
            ->select('is_verified_listing, listing_status')
            ->get()
            ->getResultArray();

        $counts = ['pending' => 0, 'verified' => 0, 'rejected' => 0, 'all' => count($rows)];
        foreach ($rows as $r) {
            $v = strtolower((string) ($r['is_verified_listing'] ?? 'pending'));
            $s = strtolower((string) ($r['listing_status'] ?? 'pending'));
            if ($v === 'true' || $s === 'approved') {
                $counts['verified']++;
            } elseif ($v === 'rejected' || $s === 'rejected') {
                $counts['rejected']++;
            } else {
                $counts['pending']++;
            }
        }
        return $counts;
    }

    private function getNasugbuBarangays($db): array
    {
        $rows = $db->table('land_listings')
            ->select('DISTINCT(barangay) AS barangay')
            ->where('barangay !=', '')
            ->orderBy('barangay', 'ASC')
            ->get()
            ->getResultArray();

        return array_values(array_filter(array_map(static fn(array $r): string => trim((string) ($r['barangay'] ?? '')), $rows)));
    }

    private function resolvePublicUrl(string $path): string
    {
        $path = trim($path);
        if (preg_match('#^(?:https?:)?//#i', $path) === 1 || str_starts_with($path, 'data:')) {
            return $path;
        }
        return base_url(ltrim(str_replace('\\', '/', $path), '/'));
    }

    private function resolveCoordinate(mixed $val, float $fallback): float
    {
        return is_numeric($val) && (float) $val != 0.0 ? (float) $val : $fallback;
    }

    private function formatPropertyType(string $type): string
    {
        return match (strtolower(trim($type))) {
            'agricultural', 'agricultural_land', 'farm' => 'Agricultural',
            'residential', 'residential_land' => 'Residential',
            'commercial', 'commercial_land' => 'Commercial',
            'beachfront', 'coastal' => 'Beachfront',
            default => $type !== '' ? ucwords(str_replace('_', ' ', $type)) : 'Land Lot',
        };
    }

    private function formatRoadAccess(string $road): string
    {
        return match (strtolower(trim($road))) {
            'cemented', 'cemented_road', 'concrete' => 'Cemented Barangay Road',
            'highway', 'provincial_highway' => 'Provincial Highway',
            'right_of_way', 'row' => 'Right of Way (ROW)',
            default => $road !== '' ? ucwords(str_replace('_', ' ', $road)) : 'Cemented Barangay Road',
        };
    }

    private function insertNotification($db, int $userId, int $listingId, string $type, string $title, string $message): void
    {
        if (! $db->tableExists('notifications')) {
            return;
        }
        $db->table('notifications')->insert([
            'user_id' => $userId,
            'listing_id' => $listingId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    private function wantsJsonResponse(): bool
    {
        return $this->request->isAJAX() || str_contains(strtolower($this->request->getHeaderLine('Accept')), 'application/json');
    }
}
