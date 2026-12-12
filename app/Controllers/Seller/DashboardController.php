<?php

namespace App\Controllers\Seller;

use App\Controllers\BaseController;
use App\Models\LandListings;
use App\Models\SellerVerificationModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class DashboardController extends BaseController
{
    public function index(): ResponseInterface|string
    {
        $userId = $this->getCurrentUserId();
        $userProfile = $this->getCurrentUserProfile($userId);
        $Fullname = (string) ($userProfile['full_name'] ?? $this->getCurrentUserFullName());

        if ($userId <= 0) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized.',
            ]);
        }

        [$sellerListings, $listingCounts, $listingPagination, $listingFilters] = $this->getSellerListingsPayload($userId, $this->extractListingFilters());
        $sellerInquiries = $this->getSellerInquiriesPayload($userId);
        $sidebarCounts = $this->getSellerSidebarCounts($userId);
        $sellerExtras = $this->getSellerDashboardExtras($userId);

        return view('Pages/Seller/Dashboard_Seller', [
            'fullname' => $Fullname,
            'userProfile' => $userProfile,
            'sellerListings' => $sellerListings,
            'listingCounts' => $listingCounts,
            'listingPagination' => $listingPagination,
            'listingFilters' => $listingFilters,
            'sellerInquiries' => $sellerInquiries,
            'sidebarCounts' => $sidebarCounts,
            'sellerExtras' => $sellerExtras,
            'geoapifyApiKey' => $this->resolveGeoapifyApiKey(),
            'initialSection' => 'dashboard',
        ]);
    }

    public function listings(): ResponseInterface|string
    {
        $userId = $this->getCurrentUserId();
        $userProfile = $this->getCurrentUserProfile($userId);
        $Fullname = (string) ($userProfile['full_name'] ?? $this->getCurrentUserFullName());

        if ($userId <= 0) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized.',
            ]);
        }

        [$sellerListings, $listingCounts, $listingPagination, $listingFilters] = $this->getSellerListingsPayload($userId, $this->extractListingFilters());
        $sellerInquiries = $this->getSellerInquiriesPayload($userId);
        $sidebarCounts = $this->getSellerSidebarCounts($userId);
        $sellerExtras = $this->getSellerDashboardExtras($userId);

        return view('Pages/Seller/Dashboard_Seller', [
            'fullname' => $Fullname,
            'userProfile' => $userProfile,
            'sellerListings' => $sellerListings,
            'listingCounts' => $listingCounts,
            'listingPagination' => $listingPagination,
            'listingFilters' => $listingFilters,
            'sellerInquiries' => $sellerInquiries,
            'sidebarCounts' => $sidebarCounts,
            'sellerExtras' => $sellerExtras,
            'geoapifyApiKey' => $this->resolveGeoapifyApiKey(),
            'initialSection' => 'listings',
        ]);
    }

    public function messages(): ResponseInterface|string
    {
        $userId = $this->getCurrentUserId();
        $userProfile = $this->getCurrentUserProfile($userId);
        $Fullname = (string) ($userProfile['full_name'] ?? $this->getCurrentUserFullName());

        if ($userId <= 0) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized.',
            ]);
        }

        [$sellerListings, $listingCounts, $listingPagination, $listingFilters] = $this->getSellerListingsPayload($userId, $this->extractListingFilters());
        $sellerInquiries = $this->getSellerInquiriesPayload($userId);
        $sidebarCounts = $this->getSellerSidebarCounts($userId);
        $sellerExtras = $this->getSellerDashboardExtras($userId);

        return view('Pages/Seller/Dashboard_Seller', [
            'fullname' => $Fullname,
            'userProfile' => $userProfile,
            'sellerListings' => $sellerListings,
            'listingCounts' => $listingCounts,
            'listingPagination' => $listingPagination,
            'listingFilters' => $listingFilters,
            'sellerInquiries' => $sellerInquiries,
            'sidebarCounts' => $sidebarCounts,
            'sellerExtras' => $sellerExtras,
            'geoapifyApiKey' => $this->resolveGeoapifyApiKey(),
            'initialSection' => 'messages',
        ]);
    }

    public function addListing(): ResponseInterface|string
    {
        $userId = $this->getCurrentUserId();
        $userProfile = $this->getCurrentUserProfile($userId);
        $Fullname = (string) ($userProfile['full_name'] ?? $this->getCurrentUserFullName());

        if ($userId <= 0) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized.',
            ]);
        }

        if (($userProfile['verification_class'] ?? 'pending') !== 'verified') {
            $blockMessage = 'Your seller account is currently pending KYC verification. You can browse and manage your profile, but you cannot post land listings until an Admin verifies your Government ID.';
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(403)->setJSON([
                    'status' => 'error',
                    'message' => $blockMessage,
                ]);
            }

            return redirect()->to(base_url('seller/dashboard'))->with('verification_error', $blockMessage);
        }

        [$sellerListings, $listingCounts, $listingPagination, $listingFilters] = $this->getSellerListingsPayload($userId, $this->extractListingFilters());
        $sellerInquiries = $this->getSellerInquiriesPayload($userId);
        $sidebarCounts = $this->getSellerSidebarCounts($userId);
        $sellerExtras = $this->getSellerDashboardExtras($userId);

        return view('Pages/Seller/Dashboard_Seller', [
            'fullname' => $Fullname,
            'userProfile' => $userProfile,
            'sellerListings' => $sellerListings,
            'listingCounts' => $listingCounts,
            'listingPagination' => $listingPagination,
            'listingFilters' => $listingFilters,
            'sellerInquiries' => $sellerInquiries,
            'sidebarCounts' => $sidebarCounts,
            'sellerExtras' => $sellerExtras,
            'geoapifyApiKey' => $this->resolveGeoapifyApiKey(),
            'initialSection' => 'add-listing',
        ]);
    }

    private function resolveGeoapifyApiKey(): string
    {
        $candidates = [
            env('GEOAPIFY_API_KEY'),
            $_ENV['GEOAPIFY_API_KEY'] ?? null,
            $_SERVER['GEOAPIFY_API_KEY'] ?? null,
            getenv('GEOAPIFY_API_KEY') ?: null,
        ];

        foreach ($candidates as $value) {
            $key = trim((string) ($value ?? ''));
            if ($key !== '') {
                return $key;
            }
        }

        return '';
    }

    public function sidebarCounts(): ResponseInterface
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'Invalid request.',
            ]);
        }

        $userId = $this->getCurrentUserId();
        if ($userId <= 0) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized.',
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'counts' => $this->getSellerSidebarCounts($userId),
        ]);
    }

    public function dashboardSection(): ResponseInterface|string
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'Invalid request.',
            ]);
        }

        $userId = $this->getCurrentUserId();
        if ($userId <= 0) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized.',
            ]);
        }

        [$sellerListings] = $this->getSellerListingsPayload($userId);
        $sellerInquiries = $this->getSellerInquiriesPayload($userId);
        $sellerExtras = $this->getSellerDashboardExtras($userId);

        return view('Pages/Seller/Components/DashboardSection', [
            'sellerListings' => $sellerListings,
            'sellerInquiries' => $sellerInquiries,
            'sellerExtras' => $sellerExtras,
        ]);
    }

    private function getCurrentUserProfile(int $userId): array
    {
        if ($userId <= 0) {
            return [
                'full_name' => 'Seller',
                'email' => 'N/A',
                'avatar_url' => '',
                'initials' => 'NA',
                'account_status_label' => 'Inactive Seller',
                'account_status_class' => 'inactive',
                'verification_label' => 'Not Verified',
                'verification_class' => 'pending',
            ];
        }

        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($userId) ?? [];
        $fullName = trim((string) (($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')));
        $fullName = $fullName !== '' ? $fullName : 'Seller';
        $isActive = (int) ($user['is_active'] ?? 0) === 1;

        $verificationModel = new SellerVerificationModel();
        $totalDocuments = $verificationModel->where('seller_id', $userId)->countAllResults();
        $verifiedDocuments = $verificationModel
            ->where('seller_id', $userId)
            ->where('is_verified', 1)
            ->countAllResults();

        $verificationLabel = 'Not Verified';
        $verificationClass = 'pending';

        if ($verifiedDocuments > 0) {
            $verificationLabel = 'Verified Seller';
            $verificationClass = 'verified';
        } elseif ($totalDocuments > 0) {
            $verificationLabel = 'Pending Verification';
            $verificationClass = 'pending';
        }

        return [
            'full_name' => $fullName,
            'email' => trim((string) ($user['email'] ?? 'N/A')),
            'avatar_url' => $this->resolveUserProfilePictureUrl((string) ($user['profile_photo'] ?? $user['profile_picture'] ?? '')),
            'initials' => $this->formatInitials($fullName),
            'account_status_label' => $isActive ? 'Active Seller' : 'Inactive Seller',
            'account_status_class' => $isActive ? 'active' : 'inactive',
            'verification_label' => $verificationLabel,
            'verification_class' => $verificationClass,
        ];
    }

    private function resolveUserProfilePictureUrl(string $profilePicture): string
    {
        $profilePicture = trim($profilePicture);
        if ($profilePicture === '') {
            return '';
        }

        if (preg_match('#^(?:https?:)?//#i', $profilePicture) === 1 || str_starts_with($profilePicture, 'data:')) {
            return $profilePicture;
        }

        $normalized = ltrim(str_replace('\\', '/', $profilePicture), '/');
        if (str_starts_with($normalized, 'uploads/avatars/')) {
            return base_url($normalized);
        }

        return base_url('media/profile?path=' . rawurlencode($profilePicture));
    }

    private function getSellerSidebarCounts(int $sellerId): array
    {
        $db = Database::connect();

        $listingsTotal = $db->table('land_listings')
            ->where('seller_id', $sellerId)
            ->countAllResults();

        $acceptedInquiries = $db->table('inquiries')
            ->where('seller_id', $sellerId)
            ->where('inquiry_status', 'accepted')
            ->countAllResults();

        $unreadMessages = $db->table('messages m')
            ->select('COUNT(*) AS total_unread')
            ->join('message_sessions ms', 'ms.session_id = m.session_id', 'inner')
            ->groupStart()
            ->where('ms.seller_id', $sellerId)
            ->orWhere('ms.buyer_id', $sellerId)
            ->groupEnd()
            ->where('m.sender_id !=', $sellerId)
            ->where('m.is_read', 0)
            ->get()
            ->getRowArray();

        return [
            'listings_total' => (int) $listingsTotal,
            'accepted_inquiries' => (int) $acceptedInquiries,
            'unread_messages' => (int) ($unreadMessages['total_unread'] ?? 0),
        ];
    }

    private function getCurrentUserFullName(): string
    {
        $userId = $this->getCurrentUserId();
        if ($userId <= 0) {
            return '';
        }

        $userModel = new \App\Models\UserModel();
        return $userModel->getFullnameById($userId) ?? '';
    }

    private function extractListingFilters(): array
    {
        $status = strtolower(trim((string) ($this->request->getGet('status') ?? 'all')));
        $allowedStatuses = ['all', 'available', 'in_inquiry', 'reserved', 'sold', 'closed', 'pending', 'rejected'];
        if (! in_array($status, $allowedStatuses, true)) {
            $status = 'all';
        }
        if ($status === 'closed') {
            $status = 'sold';
        }

        $q = trim((string) ($this->request->getGet('q') ?? ''));
        $sort = strtolower(trim((string) ($this->request->getGet('sort') ?? 'newest')));
        if (! in_array($sort, ['newest', 'views_desc', 'price_desc', 'price_asc'], true)) {
            $sort = 'newest';
        }

        $perPage = (int) ($this->request->getGet('per_page') ?? 6);
        if (! in_array($perPage, [6, 9, 18], true)) {
            $perPage = 6;
        }

        return [
            'status'   => $status,
            'q'        => $q,
            'sort'     => $sort,
            'per_page' => $perPage,
        ];
    }

    private function resolveEffectiveSellerStatus(array $listing): string
    {
        $verification = strtolower(trim((string) ($listing['is_verified_listing'] ?? 'pending')));
        if ($verification === 'rejected') {
            return 'rejected';
        }
        if (! in_array($verification, ['true', '1'], true)) {
            return 'pending';
        }

        $rawStatus = strtolower(trim((string) ($listing['listing_status'] ?? 'available')));
        return match ($rawStatus) {
            'available'  => 'available',
            'in_inquiry' => 'in_inquiry',
            'reserved'   => 'reserved',
            'closed', 'sold' => 'sold',
            'rejected'   => 'rejected',
            default      => 'pending',
        };
    }

    private function getSellerListingsPayload(int $sellerId, array $filters = []): array
    {
        $filters = array_merge([
            'status'   => 'all',
            'q'        => '',
            'sort'     => 'newest',
            'per_page' => 6,
        ], $filters);

        $db = Database::connect();
        $allRows = $db->table('land_listings')
            ->select('listing_id, listing_status, is_verified_listing')
            ->where('seller_id', $sellerId)
            ->get()
            ->getResultArray();

        $counts = [
            'all'        => count($allRows),
            'available'  => 0,
            'in_inquiry' => 0,
            'reserved'   => 0,
            'sold'       => 0,
            'closed'     => 0,
            'pending'    => 0,
            'rejected'   => 0,
        ];

        foreach ($allRows as $r) {
            $eff = $this->resolveEffectiveSellerStatus($r);
            if (array_key_exists($eff, $counts)) {
                $counts[$eff]++;
            }
        }
        $counts['closed'] = $counts['sold'];

        $listingModel = new LandListings();
        $listingModel->select('land_listings.*, COALESCE(la.total_views, 0) AS analytics_views', false)
            ->join('listing_analytics la', 'la.listing_id = land_listings.listing_id', 'left')
            ->where('land_listings.seller_id', $sellerId);

        $statusFilter = $filters['status'];
        if ($statusFilter === 'pending') {
            $listingModel->groupStart()
                ->whereNotIn('land_listings.is_verified_listing', ['true', '1', 'rejected'])
                ->orWhere('land_listings.is_verified_listing IS NULL', null, false)
                ->groupEnd();
        } elseif ($statusFilter === 'rejected') {
            $listingModel->groupStart()
                ->where('land_listings.is_verified_listing', 'rejected')
                ->orWhere('land_listings.listing_status', 'rejected')
                ->groupEnd();
        } elseif (in_array($statusFilter, ['available', 'in_inquiry', 'reserved', 'sold'], true)) {
            $listingModel->whereIn('land_listings.is_verified_listing', ['true', '1']);
            if ($statusFilter === 'sold') {
                $listingModel->whereIn('land_listings.listing_status', ['sold', 'closed']);
            } else {
                $listingModel->where('land_listings.listing_status', $statusFilter);
            }
        }

        if ($filters['q'] !== '') {
            $q = $filters['q'];
            $listingModel->groupStart()
                ->like('land_listings.title', $q)
                ->orLike('land_listings.barangay', $q)
                ->orLike('land_listings.city', $q)
                ->groupEnd();
        }

        match ($filters['sort']) {
            'views_desc' => $listingModel->orderBy('analytics_views', 'DESC')->orderBy('land_listings.created_at', 'DESC'),
            'price_desc' => $listingModel->orderBy('land_listings.price', 'DESC'),
            'price_asc'  => $listingModel->orderBy('land_listings.price', 'ASC'),
            default      => $listingModel->orderBy('land_listings.created_at', 'DESC'),
        };

        $perPage = (int) $filters['per_page'];
        $listings = $listingModel->paginate($perPage, 'listings');
        $pager = $listingModel->pager;

        $currentPage = max(1, (int) $pager->getCurrentPage('listings'));
        $totalItems = (int) $pager->getTotal('listings');
        $pageCount = max(1, (int) $pager->getPageCount('listings'));
        $startItem = $totalItems > 0 ? (($currentPage - 1) * $perPage) + 1 : 0;
        $endItem = min($totalItems, $currentPage * $perPage);

        $pagination = [
            'current_page' => $currentPage,
            'per_page'     => $perPage,
            'total_items'  => $totalItems,
            'total_pages'  => $pageCount,
            'start_item'   => $startItem,
            'end_item'     => $endItem,
        ];

        if ($listings === []) {
            return [[], $counts, $pagination, $filters];
        }

        $listingIds = array_values(array_filter(array_map(
            static fn(array $listing): int => (int) ($listing['listing_id'] ?? 0),
            $listings
        )));

        $primaryImages = $this->getPrimaryImagesByListing($listingIds);
        $viewCounts = $this->getViewCountsByListing($listingIds);
        $inquiryCounts = $this->getActiveInquiryCountsByListing($listingIds);
        $formattedListings = [];

        foreach ($listings as $listing) {
            $row = $this->formatListingForDashboard($listing, $primaryImages, $viewCounts);
            $lid = (int) ($row['listing_id'] ?? 0);
            $row['inquiry_count'] = (int) ($inquiryCounts[$lid] ?? 0);
            $formattedListings[] = $row;
        }

        return [$formattedListings, $counts, $pagination, $filters];
    }

    private function getActiveInquiryCountsByListing(array $listingIds): array
    {
        if ($listingIds === []) {
            return [];
        }

        $db = Database::connect();
        if (! $db->tableExists('inquiries')) {
            return [];
        }

        $rows = $db->table('inquiries')
            ->select('listing_id, COUNT(*) AS cnt')
            ->whereIn('listing_id', $listingIds)
            ->whereNotIn('inquiry_status', ['rejected', 'closed'])
            ->groupBy('listing_id')
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row['listing_id']] = (int) $row['cnt'];
        }
        return $map;
    }

    private function getPrimaryImagesByListing(array $listingIds): array
    {
        if ($listingIds === []) {
            return [];
        }

        $db = Database::connect();
        if (! $db->tableExists('listing_images')) {
            return [];
        }

        $rows = $db->table('listing_images')
            ->select('listing_id, image_path, is_primary, image_id')
            ->whereIn('listing_id', $listingIds)
            ->orderBy('is_primary', 'DESC')
            ->orderBy('image_id', 'ASC')
            ->get()
            ->getResultArray();

        $images = [];

        foreach ($rows as $row) {
            $listingId = (int) ($row['listing_id'] ?? 0);
            if ($listingId <= 0 || isset($images[$listingId])) {
                continue;
            }

            $images[$listingId] = (string) ($row['image_path'] ?? '');
        }

        return $images;
    }

    private function getViewCountsByListing(array $listingIds): array
    {
        if ($listingIds === []) {
            return [];
        }

        $db = Database::connect();
        if (! $db->tableExists('listing_analytics')) {
            return [];
        }

        $rows = $db->table('listing_analytics')
            ->select('listing_id, total_views')
            ->whereIn('listing_id', $listingIds)
            ->get()
            ->getResultArray();

        $viewCounts = [];

        foreach ($rows as $row) {
            $listingId = (int) ($row['listing_id'] ?? 0);
            if ($listingId <= 0) {
                continue;
            }

            $viewCounts[$listingId] = (int) ($row['total_views'] ?? 0);
        }

        return $viewCounts;
    }

    private function formatListingForDashboard(array $listing, array $primaryImages, array $viewCounts): array
    {
        $listingId = (int) ($listing['listing_id'] ?? 0);
        $effectiveStatus = $this->resolveEffectiveSellerStatus($listing);
        $statusMeta = $this->getListingStatusMeta($effectiveStatus);
        $verificationMeta = $this->getListingVerificationMeta($listing);

        $hasCleanTitle = ! empty($listing['has_clean_title']);
        $hasTaxDec = ! empty($listing['has_tax_declaration']);
        $hasLraPlan = ! empty($listing['has_lra_approved_plan']);
        $hasMotherTitle = ! empty($listing['mother_title_disclosed']);

        if ($hasCleanTitle && $hasTaxDec) {
            $docBadgeLabel = 'Clean Title & Tax Dec Verified';
        } elseif ($hasLraPlan) {
            $docBadgeLabel = 'LRA Approved Plan';
        } elseif ($hasMotherTitle) {
            $docBadgeLabel = 'Mother Title / DOAS';
        } else {
            $docBadgeLabel = $this->formatDocumentStatus($listing);
        }

        return [
            'listing_id' => $listingId,
            'title' => trim((string) ($listing['title'] ?? 'Untitled Listing')),
            'location_label' => $this->formatLocation($listing),
            'property_type_label' => $this->formatPropertyType((string) ($listing['property_type'] ?? '')),
            'document_status_label' => $this->formatDocumentStatus($listing),
            'doc_badge_label' => $docBadgeLabel,
            'verification_label' => $verificationMeta['label'],
            'verification_class' => $verificationMeta['class'],
            'verification_note' => $verificationMeta['note'],
            'status_key' => $statusMeta['key'],
            'status_label' => $statusMeta['label'],
            'status_class' => $statusMeta['class'],
            'price_value' => (float) ($listing['price'] ?? 0),
            'previous_price' => isset($listing['previous_price']) ? (float) $listing['previous_price'] : null,
            'price_change_percent' => isset($listing['price_change_percent']) ? (float) $listing['price_change_percent'] : null,
            'price_updated_at' => (string) ($listing['price_updated_at'] ?? ''),
            'reservation_fee' => (float) ($listing['reservation_fee'] ?? $listing['earnest_money'] ?? 0),
            'view_count' => (int) ($viewCounts[$listingId] ?? 0),
            'image_url' => $this->resolveListingImageUrl($primaryImages[$listingId] ?? null, (string) ($listing['title'] ?? 'Landly Listing')),
        ];
    }

    private function getSellerDashboardExtras(int $sellerId): array
    {
        $db = Database::connect();
        $earnestTotal = 0.0;
        $reservedListingsCount = 0;

        if ($db->tableExists('reservations')) {
            $resRow = $db->table('reservations r')
                ->select('COUNT(DISTINCT r.listing_id) AS reserved_count')
                ->where('r.seller_id', $sellerId)
                ->whereIn('r.reservation_status', ['confirmed', 'completed'])
                ->get()
                ->getRowArray();

            $reservedListingsCount = (int) ($resRow['reserved_count'] ?? 0);
        }

        $avgRating = 0.0;
        $reviewCount = 0;
        if ($db->tableExists('reviews')) {
            $revRow = $db->table('reviews')
                ->select('COALESCE(AVG(rating), 0) AS avg_rating, COUNT(*) AS total_reviews')
                ->where('seller_id', $sellerId)
                ->get()
                ->getRowArray();

            $avgRating = (float) ($revRow['avg_rating'] ?? 0);
            $reviewCount = (int) ($revRow['total_reviews'] ?? 0);
        }

        $verifiedDocs = [
            'land_title' => false,
            'tax_clearance' => false,
            'government_id' => false,
        ];
        if ($db->tableExists('seller_verification_documents')) {
            $docRows = $db->table('seller_verification_documents')
                ->select('document_type, is_verified')
                ->where('seller_id', $sellerId)
                ->where('is_verified', 1)
                ->get()
                ->getResultArray();

            foreach ($docRows as $doc) {
                $type = strtolower((string) ($doc['document_type'] ?? ''));
                if (str_contains($type, 'id') || str_contains($type, 'selfie')) {
                    $verifiedDocs['government_id'] = true;
                }
                if (str_contains($type, 'title') || str_contains($type, 'deed')) {
                    $verifiedDocs['land_title'] = true;
                }
                if (str_contains($type, 'tax')) {
                    $verifiedDocs['tax_clearance'] = true;
                }
            }
        }

        return [
            'earnest_total' => $earnestTotal,
            'reserved_listings_count' => $reservedListingsCount,
            'avg_rating' => $avgRating,
            'review_count' => $reviewCount,
            'verified_docs' => $verifiedDocs,
        ];
    }

    private function getListingStatusMeta(string $status): array
    {
        return match ($status) {
            'available' => ['key' => 'available', 'label' => 'Available', 'class' => 'available'],
            'in_inquiry' => ['key' => 'in_inquiry', 'label' => 'In Inquiry', 'class' => 'inquiry'],
            'reserved' => ['key' => 'reserved', 'label' => 'Reserved', 'class' => 'reserved'],
            'closed' => ['key' => 'closed', 'label' => 'Closed', 'class' => 'closed'],
            'pending' => ['key' => 'pending', 'label' => 'Pending Review', 'class' => 'pending'],
            'rejected' => ['key' => 'rejected', 'label' => 'Rejected', 'class' => 'rejected'],
            'suspended' => ['key' => 'suspended', 'label' => 'Suspended', 'class' => 'suspended'],
            'sold' => ['key' => 'sold', 'label' => 'Sold', 'class' => 'sold'],
            default => ['key' => 'other', 'label' => 'Unknown', 'class' => 'pending'],
        };
    }

    private function getListingVerificationMeta(array $listing): array
    {
        $verification = strtolower(trim((string) ($listing['is_verified_listing'] ?? 'pending')));

        return match ($verification) {
            'true', '1' => [
                'label' => 'Verified',
                'class' => 'verified',
                'note' => 'Visible to buyers',
            ],
            'rejected' => [
                'label' => 'Rejected',
                'class' => 'rejected',
                'note' => 'Hidden from buyers until updated and approved',
            ],
            'false', '0' => [
                'label' => 'Not Verified',
                'class' => 'pending',
                'note' => 'Not yet approved for buyer visibility',
            ],
            default => [
                'label' => 'Pending Verification',
                'class' => 'pending',
                'note' => 'Seller-only while waiting for approval',
            ],
        };
    }

    private function formatPropertyType(string $propertyType): string
    {
        return match ($propertyType) {
            'agricultural_land' => 'Agricultural',
            'commercial_land' => 'Commercial',
            'residential_land' => 'Residential',
            default => 'Unspecified',
        };
    }

    private function formatDocumentStatus(array $listing): string
    {
        if (! empty($listing['is_titled'])) {
            return 'Clean Title';
        }

        if (! empty($listing['has_tax_declaration'])) {
            return 'Tax Declaration';
        }

        return match ((string) ($listing['document_status'] ?? 'pending')) {
            'complete' => 'Documents Complete',
            'partial' => 'Documents Partial',
            default => 'Documents Pending',
        };
    }

    private function formatLocation(array $listing): string
    {
        $parts = array_filter([
            trim((string) ($listing['barangay'] ?? '')),
            trim((string) ($listing['city'] ?? '')),
            trim((string) ($listing['province'] ?? '')),
        ]);

        return $parts !== [] ? implode(', ', $parts) : 'Location unavailable';
    }

    private function resolveListingImageUrl(?string $imagePath, string $title): string
    {
        $imagePath = trim((string) $imagePath);
        $fallbackUrl = base_url('default1.png');

        if ($imagePath !== '') {
            if (preg_match('#^(?:https?:)?//#i', $imagePath) === 1 || str_starts_with($imagePath, 'data:')) {
                return $imagePath;
            }

            $normalizedPath = ltrim(str_replace('\\', '/', $imagePath), '/');
            return is_file(FCPATH . $normalizedPath) ? base_url($normalizedPath) : $fallbackUrl;
        }

        return $fallbackUrl;
    }

    private function getSellerInquiriesPayload(int $sellerId): array
    {
        $db = Database::connect();

        $rows = $db->table('inquiries i')
            ->select('i.inquiry_id, i.listing_id, i.buyer_id, i.inquiry_status, i.created_at, i.updated_at, l.title, l.price, ms.session_id, u.first_name, u.last_name')
            ->join('land_listings l', 'l.listing_id = i.listing_id', 'left')
            ->join('message_sessions ms', 'ms.inquiry_id = i.inquiry_id', 'left')
            ->join('users u', 'u.user_id = i.buyer_id', 'left')
            ->where('i.seller_id', $sellerId)
            ->orderBy('i.created_at', 'DESC')
            ->get()
            ->getResultArray();

        if ($rows === []) {
            return [];
        }

        $listingIds = array_values(array_filter(array_map(
            static fn(array $row): int => (int) ($row['listing_id'] ?? 0),
            $rows
        )));

        $primaryImages = $this->getPrimaryImagesByListing($listingIds);
        $inquiries = [];

        foreach ($rows as $row) {
            $listingId = (int) ($row['listing_id'] ?? 0);
            $title = trim((string) ($row['title'] ?? 'Untitled Listing'));
            $buyerName = trim((string) (($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')));
            $buyerName = $buyerName !== '' ? $buyerName : 'Buyer';
            $status = strtolower(trim((string) ($row['inquiry_status'] ?? 'pending')));

            $inquiries[] = [
                'inquiry_id' => (int) ($row['inquiry_id'] ?? 0),
                'session_id' => (int) ($row['session_id'] ?? 0),
                'listing_id' => $listingId,
                'created_at' => (string) ($row['created_at'] ?? ''),
                'updated_at' => (string) ($row['updated_at'] ?? ''),
                'buyer_id' => (int) ($row['buyer_id'] ?? 0),
                'buyer_name' => $buyerName,
                'buyer_initials' => $this->formatInitials($buyerName),
                'status_label' => $this->formatSellerInquiryStatusLabel($status),
                'status_class' => $this->formatSellerInquiryStatusClass($status),
                'title' => $title,
                'price_label' => '₱' . number_format((float) ($row['price'] ?? 0), 2),
                'image_url' => $this->resolveListingImageUrl($primaryImages[$listingId] ?? null, $title),
                'date_label' => $this->formatSellerInquiryDate((string) ($row['created_at'] ?? '')),
                'message_preview' => $this->formatSellerInquiryPreview($status),
            ];
        }

        return $inquiries;
    }

    private function formatSellerInquiryStatusLabel(string $status): string
    {
        return match ($status) {
            'accepted' => 'Accepted',
            'rejected' => 'Rejected',
            'reserved' => 'Reserved',
            'closed' => 'Closed',
            default => 'Pending',
        };
    }

    private function formatSellerInquiryStatusClass(string $status): string
    {
        return match ($status) {
            'accepted' => 'accepted',
            'rejected' => 'rejected',
            'reserved' => 'reserved',
            'closed' => 'closed',
            default => 'pending',
        };
    }

    private function formatSellerInquiryDate(string $rawDate): string
    {
        if ($rawDate === '') {
            return 'Date unavailable';
        }

        $timestamp = strtotime($rawDate);
        if ($timestamp === false) {
            return 'Date unavailable';
        }

        return date('M d, Y g:i A', $timestamp);
    }

    private function formatSellerInquiryPreview(string $status): string
    {
        return match ($status) {
            'accepted' => 'You accepted this buyer inquiry.',
            'rejected' => 'You rejected this buyer inquiry.',
            'reserved' => 'This inquiry is now marked reserved.',
            'closed' => 'This inquiry thread has been closed.',
            default => 'New inquiry received. Open conversation to reply.',
        };
    }

    private function formatInitials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $parts = array_values(array_filter($parts));

        if ($parts === []) {
            return 'NA';
        }

        $first = mb_substr((string) ($parts[0] ?? ''), 0, 1);
        $second = mb_substr((string) ($parts[1] ?? ''), 0, 1);

        return strtoupper($first . $second);
    }
}
