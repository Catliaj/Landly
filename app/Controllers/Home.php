<?php

namespace App\Controllers;

use App\Models\LandListings;
use Config\Database;

class Home extends BaseController
{
    public function index(): string
    {
        return view('LandingPage', [
            'availableListings' => $this->getRandomAvailableListings(6),
        ]);
    }

    public function auth(): string
    {
        return view('AuthPage');
    }

    public function listingDetail(int $listingId)
    {
        $db = Database::connect();
        $row = $db->table('land_listings l')
            ->select('l.*, u.first_name, u.last_name, u.email AS seller_email, u.created_at AS seller_created_at, u.profile_photo AS seller_profile_photo, u.profile_picture AS seller_profile_picture, ll.latitude AS listing_latitude, ll.longitude AS listing_longitude')
            ->join('users u', 'u.user_id = l.seller_id', 'left')
            ->join('listing_locations ll', 'll.listing_id = l.listing_id', 'left')
            ->where('l.listing_id', $listingId)
            ->get()
            ->getRowArray();

        $viewerId = (int) (session()->get('user_id') ?? 0);
        $viewerRoles = strtolower((string) (session()->get('roles') ?? ''));
        $isAdmin = str_contains($viewerRoles, 'admin');
        $isOwner = $row && $viewerId > 0 && (int) ($row['seller_id'] ?? 0) === $viewerId;

        $isVerifiedListing = $row && in_array(strtolower(trim((string) ($row['is_verified_listing'] ?? ''))), ['true', '1'], true);
        $statusNorm = strtolower(trim((string) ($row['listing_status'] ?? '')));
        $isPublicStatus = $row && ! in_array($statusNorm, ['sold', 'suspended', 'draft', 'rejected', 'pending'], true);

        if (! $row || ((! $isVerifiedListing || ! $isPublicStatus) && ! $isOwner && ! $isAdmin)) {
            return $this->response
                ->setStatusCode(404)
                ->setBody(view('ListingUnavailablePage', [
                    'message' => 'This listing is unavailable or pending verification.',
                ]));
        }

        $images = $db->table('listing_images')
            ->select('image_path, is_primary')
            ->where('listing_id', $listingId)
            ->orderBy('is_primary', 'DESC')
            ->orderBy('image_id', 'ASC')
            ->get()
            ->getResultArray();

        $resolvedImages = [];
        $title = trim((string) ($row['title'] ?? 'Untitled Listing'));
        foreach ($images as $img) {
            $resolvedImages[] = $this->resolveListingImageUrl((string) ($img['image_path'] ?? ''), $title);
        }
        if ($resolvedImages === []) {
            $resolvedImages[] = base_url('default1.png');
        }

        $sellerId = (int) ($row['seller_id'] ?? 0);
        $sellerVerified = false;
        if ($sellerId > 0 && $db->tableExists('seller_verification_documents')) {
            $sellerVerified = $db->table('seller_verification_documents')
                ->where('seller_id', $sellerId)
                ->where('is_verified', 1)
                ->countAllResults() > 0;
        }

        $sellerName = trim((string) (($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')));
        $sellerName = $sellerName !== '' ? $sellerName : 'Verified Seller';
        $parts = array_values(array_filter(preg_split('/\s+/', $sellerName) ?: []));
        $sellerInitials = '';
        foreach (array_slice($parts, 0, 2) as $p) {
            $sellerInitials .= strtoupper(substr($p, 0, 1));
        }
        $sellerInitials = $sellerInitials !== '' ? $sellerInitials : 'LS';

        $sellerAvatarRaw = trim((string) ($row['seller_profile_photo'] ?? $row['seller_profile_picture'] ?? ''));
        $sellerAvatarUrl = '';
        if ($sellerAvatarRaw !== '') {
            if (preg_match('#^(?:https?:)?//#i', $sellerAvatarRaw) === 1 || str_starts_with($sellerAvatarRaw, 'data:')) {
                $sellerAvatarUrl = $sellerAvatarRaw;
            } elseif (str_starts_with(ltrim(str_replace('\\', '/', $sellerAvatarRaw), '/'), 'uploads/avatars/')) {
                $sellerAvatarUrl = base_url(ltrim(str_replace('\\', '/', $sellerAvatarRaw), '/'));
            } else {
                $sellerAvatarUrl = base_url('media/profile?path=' . rawurlencode($sellerAvatarRaw));
            }
        }

        $docStatus = trim((string) ($row['document_status'] ?? ''));
        if ($docStatus === '') {
            $docStatus = ! empty($row['is_titled']) ? 'Clean Title (TCT)' : 'Verified Documents';
        }

        $barangayLabel = trim((string) ($row['barangay'] ?? 'Nasugbu'));
        $areaSqm = (float) ($row['developing_area'] ?? 0);
        $priceVal = (float) ($row['price'] ?? 0);
        $coverOg = ($resolvedImages[0] ?? '') !== '' && ! str_ends_with($resolvedImages[0], 'default1.png')
            ? $resolvedImages[0]
            : base_url('assets/images/og-preview.jpg');

        return view('ListingDetailPage', [
            'page_title' => $title . ' • ' . $barangayLabel . ', Nasugbu | Landly',
            'meta_title' => $title . ' For Sale in Nasugbu, Batangas',
            'meta_description' => ($areaSqm > 0 ? number_format($areaSqm) . ' sqm property' : 'Verified land property')
                . ' in Brgy. ' . $barangayLabel
                . ($priceVal > 0 ? '. Offered at ₱' . number_format($priceVal) : '')
                . '. Admin-verified title and survey.',
            'og_image' => $coverOg,
            'listing' => $row,
            'images' => $resolvedImages,
            'locationLabel' => $this->formatLocation($row),
            'propertyTypeLabel' => $this->formatPropertyType((string) ($row['property_type'] ?? '')),
            'documentStatusLabel' => $docStatus,
            'isVerifiedListing' => $isVerifiedListing,
            'seller' => [
                'name' => $sellerName,
                'initials' => $sellerInitials,
                'avatar_url' => $sellerAvatarUrl,
                'verified' => $sellerVerified,
                'member_since' => ! empty($row['seller_created_at']) ? date('M Y', strtotime((string) $row['seller_created_at'])) : 'N/A',
            ],
        ]);
    }

    private function getRandomAvailableListings(int $limit = 6): array
    {
        $limit = max(1, $limit);
        $listingModel = new LandListings();

        $rows = $listingModel
            ->select('land_listings.listing_id, land_listings.title, land_listings.barangay, land_listings.city, land_listings.province, land_listings.price, land_listings.developing_area, land_listings.property_type, land_listings.listing_status, land_listings.is_verified_listing, land_listings.document_status, land_listings.is_titled, listing_locations.latitude AS listing_latitude, listing_locations.longitude AS listing_longitude')
            ->join('listing_locations', 'listing_locations.listing_id = land_listings.listing_id', 'left')
            ->whereIn('land_listings.is_verified_listing', ['true', '1'])
            ->groupStart()
                ->where('land_listings.listing_status', 'available')
                ->orWhere('land_listings.listing_status', 'Available')
            ->groupEnd()
            ->orderBy('RAND()')
            ->limit(60)
            ->findAll();

        if ($rows === []) {
            return [];
        }

        $rows = array_values(array_filter($rows, fn(array $row): bool => $this->isNasugbuListing($row)));
        if ($rows === []) {
            return [];
        }

        if (count($rows) > $limit) {
            shuffle($rows);
            $rows = array_slice($rows, 0, $limit);
        }

        $listingIds = array_values(array_filter(array_map(
            static fn(array $row): int => (int) ($row['listing_id'] ?? 0),
            $rows
        )));
        $primaryImages = $this->getPrimaryImagesByListing($listingIds);

        $listings = [];
        foreach ($rows as $row) {
            $listingId = (int) ($row['listing_id'] ?? 0);
            if ($listingId <= 0) {
                continue;
            }

            $title = trim((string) ($row['title'] ?? 'Untitled Listing'));
            $listings[] = [
                'listing_id' => $listingId,
                'title' => $title,
                'location_label' => $this->formatLocation($row),
                'price_value' => (float) ($row['price'] ?? 0),
                'area_value' => (float) ($row['developing_area'] ?? 0),
                'property_type_label' => $this->formatPropertyType((string) ($row['property_type'] ?? '')),
                'listing_status' => 'Available',
                'latitude' => $this->normalizeCoordinateValue($row['listing_latitude'] ?? null),
                'longitude' => $this->normalizeCoordinateValue($row['listing_longitude'] ?? null),
                'image_url' => $this->resolveListingImageUrl($primaryImages[$listingId] ?? null, $title),
            ];
        }

        return $listings;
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

    private function formatLocation(array $listing): string
    {
        $parts = array_filter([
            trim((string) ($listing['barangay'] ?? '')),
            trim((string) ($listing['city'] ?? '')),
            trim((string) ($listing['province'] ?? '')),
        ]);

        return $parts !== [] ? implode(', ', $parts) : 'Location unavailable';
    }

    private function normalizeCoordinateValue(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return is_numeric($value) ? (float) $value : null;
    }

    private function isNasugbuListing(array $listing): bool
    {
        $normalizedCity = strtolower(trim((string) ($listing['city'] ?? '')));
        $normalizedLocation = strtolower(trim($this->formatLocation($listing)));

        if (str_contains($normalizedCity, 'nasugbu') || str_contains($normalizedCity, 'nasugbo')) {
            return true;
        }

        return str_contains($normalizedLocation, 'nasugbu') || str_contains($normalizedLocation, 'nasugbo');
    }

    private function formatPropertyType(string $propertyType): string
    {
        return match ($propertyType) {
            'agricultural_land' => 'Agricultural',
            'commercial_land' => 'Commercial',
            'residential_land' => 'Residential',
            default => 'Land',
        };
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
}
