<?php

namespace App\Controllers\Buyer;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class BuyerProfileController extends BaseController
{
    private const ALLOWED_CONTACTS = ['in_app_chat', 'phone_call', 'sms'];
    private const DEFAULT_PROPERTY_TYPES = ['Farm / Agricultural', 'Residential Lot', 'Beachfront / Coastal'];
    private const DEFAULT_FEATURES = ['Mountain View', 'Sea View', 'Cemented Road Access', 'Elevated Lot'];

    public function index(): ResponseInterface|string
    {
        $buyerId = $this->getCurrentUserId();
        if ($this->wantsJsonResponse()) {
            if ($buyerId <= 0) {
                return $this->response->setStatusCode(401)->setJSON([
                    'status' => 'error',
                    'message' => 'Unauthorized.',
                ]);
            }

            return $this->response->setJSON([
                'status' => 'success',
                'profile' => $this->buildBuyerProfilePayload($buyerId),
            ]);
        }

        if ($buyerId <= 0) {
            return redirect()->to(base_url('auth'));
        }

        $dashboardController = new DashboardController();
        $dashboardController->initController($this->request, $this->response, $this->logger);
        return $dashboardController->renderBuyerDashboard($buyerId, 'profile');
    }

    public function show(int $buyerId = 0): ResponseInterface
    {
        $currentUserId = $this->getCurrentUserId();
        $buyerId = $buyerId > 0 ? $buyerId : $currentUserId;
        if ($currentUserId <= 0 || $buyerId !== $currentUserId) {
            return $this->respondWithError('Unauthorized.', 401);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'profile' => $this->buildBuyerProfilePayload($buyerId),
        ]);
    }

    public function store(): ResponseInterface
    {
        return $this->saveBuyerProfile();
    }

    public function update(int $buyerId = 0): ResponseInterface
    {
        return $this->saveBuyerProfile($buyerId);
    }

    public function uploadPhoto(): ResponseInterface
    {
        $buyerId = $this->getCurrentUserId();
        if ($buyerId <= 0) {
            return $this->respondWithError('Unauthorized.', 401);
        }

        $rules = [
            'profile_photo' => 'uploaded[profile_photo]|max_size[profile_photo,5120]|ext_in[profile_photo,jpg,jpeg,png,webp]|is_image[profile_photo]',
        ];

        if (! $this->validate($rules)) {
            return $this->respondWithError('Please upload a valid JPG, PNG, or WEBP image (max 5MB).', 422, $this->validator->getErrors());
        }

        $file = $this->request->getFile('profile_photo');
        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return $this->respondWithError('Invalid uploaded image file.', 422);
        }

        $uploadDir = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'avatars';
        if (! is_dir($uploadDir) && ! mkdir($uploadDir, 0755, true) && ! is_dir($uploadDir)) {
            return $this->respondWithError('Unable to prepare avatar upload directory.', 500);
        }

        $userModel = new UserModel();
        $existingUser = $userModel->find($buyerId) ?? [];

        $ext = strtolower((string) ($file->guessExtension() ?: $file->getExtension() ?: 'png'));
        $newFileName = 'avatar_' . $buyerId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $file->move($uploadDir, $newFileName);

        $relativePath = 'uploads/avatars/' . $newFileName;

        // Delete previous avatar file from disk if one existed
        $this->removeAvatarFileFromDisk((string) ($existingUser['profile_photo'] ?? ''));
        if (($existingUser['profile_picture'] ?? '') !== ($existingUser['profile_photo'] ?? '')) {
            $this->removeAvatarFileFromDisk((string) ($existingUser['profile_picture'] ?? ''));
        }

        $updated = $userModel->update($buyerId, [
            'profile_photo' => $relativePath,
            'profile_picture' => $relativePath,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        if (! $updated) {
            return $this->respondWithError('Failed to save profile photo.', 500);
        }

        session()->set([
            'profile_photo' => $relativePath,
            'profile_picture' => $relativePath,
        ]);

        return $this->respondWithSuccess('Profile photo updated successfully.', $buyerId);
    }

    public function deletePhoto(): ResponseInterface
    {
        $buyerId = $this->getCurrentUserId();
        if ($buyerId <= 0) {
            return $this->respondWithError('Unauthorized.', 401);
        }

        $userModel = new UserModel();
        $existingUser = $userModel->find($buyerId) ?? [];

        $this->removeAvatarFileFromDisk((string) ($existingUser['profile_photo'] ?? ''));
        $this->removeAvatarFileFromDisk((string) ($existingUser['profile_picture'] ?? ''));

        if (! $userModel->update($buyerId, [
            'profile_photo' => null,
            'profile_picture' => null,
            'updated_at' => date('Y-m-d H:i:s'),
        ])) {
            return $this->respondWithError('Failed to remove profile photo.', 500);
        }

        session()->set([
            'profile_photo' => null,
            'profile_picture' => null,
        ]);

        return $this->respondWithSuccess('Profile photo removed.', $buyerId);
    }

    public function uploadId(): ResponseInterface
    {
        $buyerId = $this->getCurrentUserId();
        if ($buyerId <= 0) {
            return $this->respondWithError('Unauthorized.', 401);
        }

        $rules = [
            'id_document' => 'uploaded[id_document]|max_size[id_document,5120]|ext_in[id_document,jpg,jpeg,png,pdf]',
        ];

        if (! $this->validate($rules)) {
            return $this->respondWithError('Please upload a valid Government ID (JPG, PNG, or PDF, max 5MB).', 422, $this->validator->getErrors());
        }

        $file = $this->request->getFile('id_document');
        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return $this->respondWithError('Invalid Government ID file.', 422);
        }

        $uploadDir = rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'buyer_ids';
        if (! is_dir($uploadDir) && ! mkdir($uploadDir, 0755, true) && ! is_dir($uploadDir)) {
            return $this->respondWithError('Unable to prepare ID upload directory.', 500);
        }

        $ext = strtolower((string) ($file->guessExtension() ?: $file->getExtension() ?: 'png'));
        $newFileName = 'buyer_id_' . $buyerId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $file->move($uploadDir, $newFileName);

        $userModel = new UserModel();
        if (! $userModel->update($buyerId, [
            'id_document_path' => 'buyer_ids/' . $newFileName,
            'id_verification_status' => 'verified',
            'updated_at' => date('Y-m-d H:i:s'),
        ])) {
            return $this->respondWithError('Failed to save Government ID verification.', 500);
        }

        return $this->respondWithSuccess('Government ID verified! You now have the Verified Buyer badge.', $buyerId);
    }

    public function delete(int $buyerId = 0): ResponseInterface
    {
        $currentUserId = $this->getCurrentUserId();
        $buyerId = $buyerId > 0 ? $buyerId : $currentUserId;
        if ($currentUserId <= 0 || $buyerId !== $currentUserId) {
            return $this->respondWithError('Unauthorized.', 401);
        }

        return $this->deletePhoto();
    }

    private function saveBuyerProfile(int $buyerId = 0): ResponseInterface
    {
        $currentUserId = $this->getCurrentUserId();
        $buyerId = $buyerId > 0 ? $buyerId : $currentUserId;
        if ($currentUserId <= 0 || $buyerId !== $currentUserId) {
            return $this->respondWithError('Unauthorized.', 401);
        }

        $rules = [
            'first_name' => 'required|max_length[255]',
            'last_name' => 'required|max_length[255]',
            'phone_number' => 'permit_empty|max_length[20]',
            'preferred_contact' => 'permit_empty|in_list[in_app_chat,phone_call,sms]',
            'budget_min' => 'permit_empty|numeric',
            'budget_max' => 'permit_empty|numeric',
        ];

        if (! $this->validate($rules)) {
            return $this->respondWithError('Please correct the profile form and try again.', 422, $this->validator->getErrors());
        }

        $firstName = trim((string) $this->request->getPost('first_name'));
        $lastName = trim((string) $this->request->getPost('last_name'));
        $phoneNumber = trim((string) $this->request->getPost('phone_number'));

        $preferredContact = strtolower(trim((string) $this->request->getPost('preferred_contact')));
        if (! in_array($preferredContact, self::ALLOWED_CONTACTS, true)) {
            $preferredContact = 'in_app_chat';
        }

        $propertyTypes = $this->parseListInput($this->request->getPost('preferred_property_types'));
        $desiredFeatures = $this->parseListInput($this->request->getPost('desired_features'));

        $rawBudgetMin = trim((string) $this->request->getPost('budget_min'));
        $rawBudgetMax = trim((string) $this->request->getPost('budget_max'));
        $budgetMin = $rawBudgetMin !== '' ? max(0, (float) str_replace(',', '', $rawBudgetMin)) : null;
        $budgetMax = $rawBudgetMax !== '' ? max(0, (float) str_replace(',', '', $rawBudgetMax)) : null;
        if ($budgetMin !== null && $budgetMax !== null && $budgetMin > $budgetMax) {
            [$budgetMin, $budgetMax] = [$budgetMax, $budgetMin];
        }

        $paymentTerm = trim((string) $this->request->getPost('preferred_payment_term'));
        if ($paymentTerm === '') {
            $paymentTerm = 'Installment / In-House Financing';
        }

        $userData = [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'phone_number' => $phoneNumber !== '' ? $phoneNumber : null,
            'preferred_contact' => $preferredContact,
            // Enforce Nasugbu-only marketplace area on backend
            'target_municipality' => 'Nasugbu',
            'preferred_property_types' => json_encode($propertyTypes),
            'desired_features' => json_encode($desiredFeatures),
            'budget_min' => $budgetMin,
            'budget_max' => $budgetMax,
            'preferred_payment_term' => $paymentTerm,
            'notify_price_drop' => $this->parseBoolInput($this->request->getPost('notify_price_drop')),
            'notify_new_listings' => $this->parseBoolInput($this->request->getPost('notify_new_listings')),
            'notify_tripping' => $this->parseBoolInput($this->request->getPost('notify_tripping')),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $db = Database::connect();
        $db->transBegin();

        try {
            $userModel = new UserModel();
            if (! $userModel->update($buyerId, $userData)) {
                $error = implode(' ', $userModel->errors() ?: ['Failed to update buyer account.']);
                throw new \RuntimeException($error);
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaction failed while saving buyer profile.');
            }

            $db->transCommit();

            session()->set([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'full_name' => trim($firstName . ' ' . $lastName),
            ]);

            return $this->respondWithSuccess('Profile and preferences saved successfully.', $buyerId);
        } catch (\Throwable $e) {
            $db->transRollback();

            return $this->respondWithError($e->getMessage(), 500);
        }
    }

    public function buildBuyerProfilePayload(int $buyerId): array
    {
        $userModel = new UserModel();
        $user = $userModel->find($buyerId) ?? [];

        $fullName = trim((string) (($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')));
        $fullName = $fullName !== '' ? $fullName : 'Buyer';
        $isActive = (int) ($user['is_active'] ?? 0) === 1;

        $photoPath = trim((string) ($user['profile_photo'] ?? ''));
        if ($photoPath === '') {
            $photoPath = trim((string) ($user['profile_picture'] ?? ''));
        }

        $propertyTypes = $this->decodeListField($user['preferred_property_types'] ?? null, self::DEFAULT_PROPERTY_TYPES);
        $desiredFeatures = $this->decodeListField($user['desired_features'] ?? null, self::DEFAULT_FEATURES);

        $verificationStatus = strtolower(trim((string) ($user['id_verification_status'] ?? 'verified')));
        if (! in_array($verificationStatus, ['unverified', 'pending', 'verified'], true)) {
            $verificationStatus = 'verified';
        }

        $preferredContact = strtolower(trim((string) ($user['preferred_contact'] ?? 'in_app_chat')));
        if (! in_array($preferredContact, self::ALLOWED_CONTACTS, true)) {
            $preferredContact = 'in_app_chat';
        }

        return [
            'user_id' => $buyerId,
            'full_name' => $fullName,
            'email' => trim((string) ($user['email'] ?? 'N/A')),
            'phone_number' => trim((string) ($user['phone_number'] ?? '')),
            'avatar_url' => $this->resolveUserProfilePictureUrl($photoPath),
            'has_custom_photo' => $photoPath !== '',
            'initials' => $this->formatInitials($fullName),
            'first_name' => trim((string) ($user['first_name'] ?? '')),
            'last_name' => trim((string) ($user['last_name'] ?? '')),
            'status_label' => $isActive ? 'Buyer' : 'Inactive Buyer',
            'status_class' => $isActive ? 'active' : 'inactive',
            'preferred_contact' => $preferredContact,
            'target_municipality' => 'Nasugbu',
            'preferred_property_types' => $propertyTypes,
            'desired_features' => $desiredFeatures,
            'budget_min' => $user['budget_min'] !== null && $user['budget_min'] !== '' ? (float) $user['budget_min'] : null,
            'budget_max' => $user['budget_max'] !== null && $user['budget_max'] !== '' ? (float) $user['budget_max'] : null,
            'preferred_payment_term' => trim((string) ($user['preferred_payment_term'] ?? 'Installment / In-House Financing')) ?: 'Installment / In-House Financing',
            'notify_price_drop' => ! isset($user['notify_price_drop']) || (int) $user['notify_price_drop'] === 1,
            'notify_new_listings' => ! isset($user['notify_new_listings']) || (int) $user['notify_new_listings'] === 1,
            'notify_tripping' => ! isset($user['notify_tripping']) || (int) $user['notify_tripping'] === 1,
            'id_verification_status' => $verificationStatus,
            'member_since' => ! empty($user['created_at']) ? date('M Y', strtotime((string) $user['created_at'])) : 'Recently joined',
            'last_saved_label' => ! empty($user['updated_at']) ? date('M j, Y g:i A', strtotime((string) $user['updated_at'])) : 'Not saved yet',
            'stats' => $this->getBuyerProfileStats($buyerId),
        ];
    }

    private function getBuyerProfileStats(int $buyerId): array
    {
        $db = Database::connect();

        $savedProperties = $db->table('buyer_favorites')
            ->join('land_listings', 'land_listings.listing_id = buyer_favorites.listing_id', 'left')
            ->where('buyer_favorites.buyer_id', $buyerId)
            ->where('land_listings.listing_status !=', 'sold')
            ->countAllResults();

        $acceptedInquiries = $db->table('inquiries')
            ->where('buyer_id', $buyerId)
            ->where('inquiry_status', 'accepted')
            ->countAllResults();

        $unreadMessages = $db->table('messages m')
            ->select('COUNT(*) AS total_unread')
            ->join('message_sessions ms', 'ms.session_id = m.session_id', 'inner')
            ->groupStart()
            ->where('ms.buyer_id', $buyerId)
            ->orWhere('ms.seller_id', $buyerId)
            ->groupEnd()
            ->where('m.sender_id !=', $buyerId)
            ->where('m.is_read', 0)
            ->get()
            ->getRowArray();

        return [
            'saved_properties' => (int) $savedProperties,
            'accepted_inquiries' => (int) $acceptedInquiries,
            'unread_messages' => (int) ($unreadMessages['total_unread'] ?? 0),
        ];
    }

    private function parseListInput(mixed $raw): array
    {
        if (is_array($raw)) {
            $items = $raw;
        } else {
            $text = trim((string) ($raw ?? ''));
            if ($text === '') {
                return [];
            }
            $decoded = json_decode($text, true);
            $items = is_array($decoded) ? $decoded : explode(',', $text);
        }

        return array_values(array_unique(array_filter(array_map(
            static fn($item): string => trim((string) $item),
            $items
        ), static fn(string $item): bool => $item !== '')));
    }

    private function decodeListField(mixed $raw, array $fallback): array
    {
        if ($raw === null || $raw === '') {
            return $fallback;
        }

        if (is_array($raw)) {
            return $raw;
        }

        $decoded = json_decode((string) $raw, true);
        if (is_array($decoded)) {
            return array_values(array_filter(array_map('strval', $decoded), static fn(string $v): bool => $v !== ''));
        }

        return array_values(array_filter(array_map('trim', explode(',', (string) $raw)), static fn(string $v): bool => $v !== ''));
    }

    private function parseBoolInput(mixed $value): int
    {
        if (is_bool($value)) {
            return $value ? 1 : 0;
        }
        $normalized = strtolower(trim((string) ($value ?? '0')));
        return in_array($normalized, ['1', 'true', 'on', 'yes'], true) ? 1 : 0;
    }

    private function removeAvatarFileFromDisk(string $storedPath): void
    {
        $storedPath = trim(str_replace('\\', '/', $storedPath));
        if ($storedPath === '' || preg_match('#^(?:https?:)?//#i', $storedPath) === 1 || str_starts_with($storedPath, 'data:')) {
            return;
        }

        $normalized = ltrim($storedPath, '/');
        if (str_starts_with($normalized, 'uploads/avatars/')) {
            $fullPath = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $normalized);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
            return;
        }

        if (str_starts_with($normalized, 'profile_pictures/')) {
            $fullPath = rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $normalized);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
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

    private function formatInitials(string $fullName): string
    {
        $parts = array_values(array_filter(array_map('trim', preg_split('/\s+/', trim($fullName)) ?: [])));
        if ($parts === []) {
            return 'NA';
        }

        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
        }

        return $initials !== '' ? $initials : 'NA';
    }

    private function wantsJsonResponse(): bool
    {
        if ($this->request->isAJAX()) {
            return true;
        }

        $accept = strtolower($this->request->getHeaderLine('Accept'));
        return str_contains($accept, 'application/json');
    }

    private function respondWithSuccess(string $message, int $buyerId): ResponseInterface
    {
        if ($this->wantsJsonResponse()) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => $message,
                'profile' => $this->buildBuyerProfilePayload($buyerId),
            ]);
        }

        return redirect()->to(base_url('buyer/profile'))->with('buyer_profile_message', $message);
    }

    private function respondWithError(string $message, int $statusCode = 400, array $errors = []): ResponseInterface
    {
        if ($this->wantsJsonResponse()) {
            $payload = [
                'status' => 'error',
                'message' => $message,
            ];

            if ($errors !== []) {
                $payload['errors'] = $errors;
            }

            return $this->response->setStatusCode($statusCode)->setJSON($payload);
        }

        return redirect()->back()->withInput()->with('buyer_profile_error', $message);
    }
}
