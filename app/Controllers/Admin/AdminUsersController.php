<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LandListings;
use App\Models\Reports;
use App\Models\SellerVerificationDocuments;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class AdminUsersController extends BaseController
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

        $perPage = (int) ($this->request->getGet('per_page') ?? 10);
        if (! in_array($perPage, [10, 25, 50], true)) {
            $perPage = 10;
        }
        $page = max(1, (int) ($this->request->getGet('page') ?? 1));

        $status = strtolower(trim((string) ($this->request->getGet('status') ?? 'all')));
        $role = strtolower(trim((string) ($this->request->getGet('role') ?? 'all')));
        $verification = strtolower(trim((string) ($this->request->getGet('verification') ?? 'all')));
        $q = trim((string) ($this->request->getGet('q') ?? ''));

        $userModel = new UserModel();
        $db = Database::connect();

        if ($status === 'active') {
            $userModel->where('is_active', 1);
        } elseif ($status === 'deactivated' || $status === 'inactive') {
            $userModel->where('is_active', 0);
        }

        if (in_array($role, ['buyer', 'seller', 'admin'], true)) {
            $userModel->where('roles', $role);
        }

        if ($verification !== '' && $verification !== 'all') {
            $sellerVerifiedIds = $this->getSellerIdsByDocStatus($db, 'verified');
            $sellerPendingIds = $this->getSellerIdsByDocStatus($db, 'pending');

            if ($verification === 'verified') {
                $userModel->groupStart();
                $userModel->where('roles !=', 'seller')->where('id_verification_status', 'verified');
                if ($sellerVerifiedIds !== []) {
                    $userModel->orGroupStart()->where('roles', 'seller')->whereIn('user_id', $sellerVerifiedIds)->groupEnd();
                }
                $userModel->groupEnd();
            } elseif ($verification === 'pending') {
                $userModel->groupStart();
                $userModel->where('roles !=', 'seller')->where('id_verification_status', 'pending');
                if ($sellerPendingIds !== []) {
                    $userModel->orGroupStart()->where('roles', 'seller')->whereIn('user_id', $sellerPendingIds)->groupEnd();
                }
                $userModel->groupEnd();
            } elseif ($verification === 'unverified') {
                $excludedSellerIds = array_values(array_unique(array_merge($sellerVerifiedIds, $sellerPendingIds)));
                $userModel->groupStart();
                $userModel->where('roles !=', 'seller')->where('id_verification_status', 'unverified');
                $userModel->orGroupStart()->where('roles', 'seller');
                if ($excludedSellerIds !== []) {
                    $userModel->whereNotIn('user_id', $excludedSellerIds);
                }
                $userModel->groupEnd();
                $userModel->groupEnd();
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

        $userModel->orderBy('user_id', 'ASC');
        $rows = $userModel->paginate($perPage, 'users', $page);
        $pager = $userModel->pager;
        $total = (int) $pager->getTotal('users');
        $totalPages = max(1, (int) $pager->getPageCount('users'));
        $currentPage = min(max(1, (int) $pager->getCurrentPage('users')), $totalPages);
        $from = $total === 0 ? 0 : (($currentPage - 1) * $perPage) + 1;
        $to = $total === 0 ? 0 : min($currentPage * $perPage, $total);

        $enriched = array_map(fn(array $u): array => $this->enrichUserRow($u, $db), $rows);

        return $this->response->setJSON([
            'status' => 'success',
            'users' => $enriched,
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

    public function show(int $userId = 0): ResponseInterface
    {
        if ($this->getCurrentUserId() <= 0) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized.']);
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId);
        if (! is_array($user)) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'User not found.']);
        }

        $db = Database::connect();
        $row = $this->enrichUserRow($user, $db);

        $savedLotsCount = (int) $db->table('buyer_favorites')
            ->where('buyer_id', $userId)
            ->countAllResults();

        $listingsCount = (int) $db->table('land_listings')
            ->where('seller_id', $userId)
            ->countAllResults();

        $recentHistory = [];
        if (strtolower((string) ($user['roles'] ?? 'buyer')) === 'seller') {
            $sellerListings = $db->table('land_listings')
                ->select('listing_id, title, barangay, city, listing_status, created_at')
                ->where('seller_id', $userId)
                ->orderBy('created_at', 'DESC')
                ->limit(4)
                ->get()
                ->getResultArray();
            foreach ($sellerListings as $l) {
                $loc = trim(implode(', ', array_filter([$l['barangay'] ?? '', $l['city'] ?? ''])));
                $recentHistory[] = [
                    'title' => 'Listed ' . ($l['title'] ?? 'Property') . ($loc !== '' ? ' (' . $loc . ')' : ''),
                    'date' => ! empty($l['created_at']) ? date('M d, Y', strtotime((string) $l['created_at'])) : 'Recent',
                    'status' => ucfirst((string) ($l['listing_status'] ?? 'pending')),
                ];
            }
        } else {
            $buyerInquiries = $db->table('inquiries i')
                ->select('i.inquiry_id, i.created_at, i.inquiry_status, l.title, l.city')
                ->join('land_listings l', 'l.listing_id = i.listing_id', 'left')
                ->where('i.buyer_id', $userId)
                ->orderBy('i.created_at', 'DESC')
                ->limit(4)
                ->get()
                ->getResultArray();
            foreach ($buyerInquiries as $inq) {
                $recentHistory[] = [
                    'title' => 'Inquired on ' . ($inq['title'] ?? 'Property') . (! empty($inq['city']) ? ' (' . $inq['city'] . ')' : ''),
                    'date' => ! empty($inq['created_at']) ? date('M d, Y', strtotime((string) $inq['created_at'])) : 'Recent',
                    'status' => ucfirst((string) ($inq['inquiry_status'] ?? 'pending')),
                ];
            }
        }

        $idDocPath = trim((string) ($user['id_document_path'] ?? ''));
        $sellerDoc = null;
        if (strtolower((string) ($user['roles'] ?? '')) === 'seller') {
            $sellerDoc = $db->table('seller_verification_documents')
                ->where('seller_id', $userId)
                ->orderBy('document_id', 'DESC')
                ->get()
                ->getRowArray();
        }

        $row['phone_number'] = trim((string) ($user['phone_number'] ?? '')) ?: 'Not provided';
        $row['location'] = trim((string) ($user['target_municipality'] ?? 'Nasugbu')) . ', Batangas';
        $row['saved_lots_count'] = $savedLotsCount;
        $row['listings_count'] = $listingsCount;
        $row['has_id_document'] = $idDocPath !== '' || $sellerDoc !== null;
        $row['id_document_id'] = $sellerDoc['document_id'] ?? null;
        $row['recent_history'] = $recentHistory;

        return $this->response->setJSON([
            'status' => 'success',
            'user' => $row,
        ]);
    }

    public function verify(int $userId = 0): ResponseInterface
    {
        if ($this->getCurrentUserId() <= 0) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized.']);
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId);
        if (! is_array($user)) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'User not found.']);
        }

        $userModel->update($userId, [
            'id_verification_status' => 'verified',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        if (strtolower((string) ($user['roles'] ?? '')) === 'seller') {
            $docModel = new SellerVerificationDocuments();
            $docModel->where('seller_id', $userId)->set([
                'is_verified' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'reviewed_by' => $this->getCurrentUserId(),
            ])->update();
        }

        $updated = $userModel->find($userId) ?? $user;
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'User verification approved.',
            'user' => $this->enrichUserRow($updated, Database::connect()),
        ]);
    }

    public function toggleStatus(int $userId = 0): ResponseInterface
    {
        $currentAdminId = $this->getCurrentUserId();
        if ($currentAdminId <= 0) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized.']);
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId);
        if (! is_array($user)) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'User not found.']);
        }

        if ($userId === $currentAdminId || strtolower((string) ($user['roles'] ?? '')) === 'admin') {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error',
                'message' => 'Admin accounts cannot be deactivated.',
            ]);
        }

        $newActive = ! empty($user['is_active']) ? 0 : 1;
        $userModel->update($userId, [
            'is_active' => $newActive,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => $newActive === 1 ? 'User account activated.' : 'User account deactivated.',
            'is_active' => $newActive,
        ]);
    }

    public function delete(int $userId = 0): ResponseInterface
    {
        $currentAdminId = $this->getCurrentUserId();
        if ($currentAdminId <= 0) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized.']);
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId);
        if (! is_array($user)) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'User not found.']);
        }

        if ($userId === $currentAdminId || strtolower((string) ($user['roles'] ?? '')) === 'admin') {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error',
                'message' => 'Admin accounts cannot be deleted.',
            ]);
        }

        $userModel->delete($userId);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'User deleted successfully.',
        ]);
    }

    public function create(): ResponseInterface
    {
        if ($this->getCurrentUserId() <= 0) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized.']);
        }

        $rules = [
            'first_name' => 'required|max_length[120]',
            'last_name' => 'required|max_length[120]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'roles' => 'required|in_list[buyer,seller,admin]',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'message' => implode(' ', $this->validator->getErrors()),
            ]);
        }

        $userModel = new UserModel();
        $id = $userModel->createUser([
            'first_name' => trim((string) $this->request->getPost('first_name')),
            'last_name' => trim((string) $this->request->getPost('last_name')),
            'email' => trim((string) $this->request->getPost('email')),
            'phone_number' => trim((string) $this->request->getPost('phone_number')) ?: null,
            'roles' => strtolower(trim((string) $this->request->getPost('roles'))),
            'password' => (string) $this->request->getPost('password'),
            'target_municipality' => 'Nasugbu',
            'id_verification_status' => 'verified',
        ]);

        if (! $id) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to create user account.',
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'User account created successfully.',
            'user_id' => $id,
        ]);
    }

    private function enrichUserRow(array $user, $db): array
    {
        $userId = (int) ($user['user_id'] ?? 0);
        $role = strtolower((string) ($user['roles'] ?? 'buyer'));

        $verificationStatus = strtolower((string) ($user['id_verification_status'] ?? 'verified'));
        if ($role === 'seller') {
            $verifiedDocs = (int) $db->table('seller_verification_documents')
                ->where('seller_id', $userId)
                ->where('is_verified', 1)
                ->countAllResults();
            $pendingDocs = (int) $db->table('seller_verification_documents')
                ->where('seller_id', $userId)
                ->where('is_verified', 0)
                ->where('reviewed_at', null)
                ->countAllResults();
            if ($verifiedDocs > 0) {
                $verificationStatus = 'verified';
            } elseif ($pendingDocs > 0) {
                $verificationStatus = 'pending';
            } else {
                $verificationStatus = 'unverified';
            }
        } elseif (! in_array($verificationStatus, ['verified', 'pending', 'unverified'], true)) {
            $verificationStatus = 'verified';
        }

        $reportsFiled = (int) $db->table('reports')->where('reporter_user_id', $userId)->countAllResults();
        $reportsAgainst = (int) $db->table('reports')->where('reported_user_id', $userId)->countAllResults();

        $fullName = trim((string) (($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')));
        $fullName = $fullName !== '' ? $fullName : 'User';

        $photoPath = trim((string) ($user['profile_photo'] ?? ''));
        if ($photoPath === '') {
            $photoPath = trim((string) ($user['profile_picture'] ?? ''));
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

        $parts = array_values(array_filter(preg_split('/\s+/', $fullName) ?: []));
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
        }

        return [
            'user_id' => $userId,
            'first_name' => trim((string) ($user['first_name'] ?? '')),
            'last_name' => trim((string) ($user['last_name'] ?? '')),
            'fullname' => $fullName,
            'initials' => $initials !== '' ? $initials : 'U',
            'avatar_url' => $avatarUrl,
            'email' => trim((string) ($user['email'] ?? '')),
            'role' => $role,
            'role_label' => ucfirst($role),
            'is_active' => ! empty($user['is_active']) ? 1 : 0,
            'status_label' => ! empty($user['is_active']) ? 'Active' : 'Deactivated',
            'created_label' => ! empty($user['created_at']) ? date('M d, Y', strtotime((string) $user['created_at'])) : 'N/A',
            'verification_status' => $verificationStatus,
            'verification_label' => ucfirst($verificationStatus),
            'reports_filed' => $reportsFiled,
            'reports_against' => $reportsAgainst,
        ];
    }

    private function getSellerIdsByDocStatus($db, string $status): array
    {
        $builder = $db->table('seller_verification_documents')->select('DISTINCT(seller_id) AS seller_id');
        if ($status === 'verified') {
            $builder->where('is_verified', 1);
        } else {
            $builder->where('is_verified', 0)->where('reviewed_at', null);
        }
        $rows = $builder->get()->getResultArray();
        return array_values(array_filter(array_map(static fn(array $r): int => (int) ($r['seller_id'] ?? 0), $rows)));
    }

    private function wantsJsonResponse(): bool
    {
        return $this->request->isAJAX() || str_contains(strtolower($this->request->getHeaderLine('Accept')), 'application/json');
    }
}
