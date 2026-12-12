<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class AccountProfileController extends BaseController
{
    public function show(): ResponseInterface
    {
        $userId = $this->getCurrentUserId();
        if ($userId <= 0) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized.']);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'profile' => $this->buildProfilePayload($userId),
        ]);
    }

    public function update(): ResponseInterface
    {
        $userId = $this->getCurrentUserId();
        if ($userId <= 0) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized.']);
        }

        $rules = [
            'first_name' => 'required|max_length[120]',
            'last_name' => 'required|max_length[120]',
            'phone_number' => 'permit_empty|max_length[20]',
            'preferred_contact' => 'permit_empty|in_list[in_app_chat,phone_call,sms]',
        ];

        if (! $this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'message' => implode(' ', $this->validator->getErrors()),
            ]);
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId);
        if (! is_array($user)) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'User not found.']);
        }

        $firstName = trim((string) $this->request->getPost('first_name'));
        $lastName = trim((string) $this->request->getPost('last_name'));
        $phoneNumber = trim((string) $this->request->getPost('phone_number'));
        $preferredContact = strtolower(trim((string) ($this->request->getPost('preferred_contact') ?? 'in_app_chat')));
        if (! in_array($preferredContact, ['in_app_chat', 'phone_call', 'sms'], true)) {
            $preferredContact = 'in_app_chat';
        }

        $updateData = [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'phone_number' => $phoneNumber !== '' ? $phoneNumber : null,
            'preferred_contact' => $preferredContact,
            'notify_price_drop' => $this->parseBool($this->request->getPost('notify_price_drop')),
            'notify_new_listings' => $this->parseBool($this->request->getPost('notify_new_listings')),
            'notify_tripping' => $this->parseBool($this->request->getPost('notify_tripping')),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $newPassword = (string) ($this->request->getPost('new_password') ?? '');
        $confirmPassword = (string) ($this->request->getPost('confirm_password') ?? '');
        $currentPassword = (string) ($this->request->getPost('current_password') ?? '');

        if ($newPassword !== '' || $confirmPassword !== '') {
            if (strlen($newPassword) < 6) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => 'error',
                    'message' => 'New password must be at least 6 characters.',
                ]);
            }
            if ($newPassword !== $confirmPassword) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => 'error',
                    'message' => 'New password and confirmation do not match.',
                ]);
            }
            if ($currentPassword === '' || ! password_verify($currentPassword, (string) ($user['password'] ?? ''))) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => 'error',
                    'message' => 'Current password is incorrect.',
                ]);
            }
            $updateData['password'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        if (! $userModel->update($userId, $updateData)) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to save profile settings.',
            ]);
        }

        $fullName = trim($firstName . ' ' . $lastName);
        session()->set([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'full_name' => $fullName,
            'fullname' => $fullName,
        ]);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Profile settings saved successfully.',
            'profile' => $this->buildProfilePayload($userId),
        ]);
    }

    public function uploadPhoto(): ResponseInterface
    {
        $userId = $this->getCurrentUserId();
        if ($userId <= 0) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized.']);
        }

        $rules = [
            'profile_photo' => 'uploaded[profile_photo]|max_size[profile_photo,5120]|ext_in[profile_photo,jpg,jpeg,png,webp]|is_image[profile_photo]',
        ];

        if (! $this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'message' => 'Please upload a valid JPG, PNG, or WEBP image (max 5MB).',
            ]);
        }

        $file = $this->request->getFile('profile_photo');
        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'message' => 'Invalid image upload.',
            ]);
        }

        $uploadDir = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'avatars';
        if (! is_dir($uploadDir) && ! mkdir($uploadDir, 0755, true) && ! is_dir($uploadDir)) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Unable to prepare avatar upload directory.',
            ]);
        }

        $userModel = new UserModel();
        $existingUser = $userModel->find($userId) ?? [];

        $ext = strtolower((string) ($file->guessExtension() ?: $file->getExtension() ?: 'png'));
        $newFileName = 'avatar_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $file->move($uploadDir, $newFileName);

        $relativePath = 'uploads/avatars/' . $newFileName;
        $this->removeAvatarFileFromDisk((string) ($existingUser['profile_photo'] ?? ''));
        if (($existingUser['profile_picture'] ?? '') !== ($existingUser['profile_photo'] ?? '')) {
            $this->removeAvatarFileFromDisk((string) ($existingUser['profile_picture'] ?? ''));
        }

        $userModel->update($userId, [
            'profile_photo' => $relativePath,
            'profile_picture' => $relativePath,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        session()->set([
            'profile_photo' => $relativePath,
            'profile_picture' => $relativePath,
        ]);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Profile photo updated successfully.',
            'profile' => $this->buildProfilePayload($userId),
        ]);
    }

    public function deletePhoto(): ResponseInterface
    {
        $userId = $this->getCurrentUserId();
        if ($userId <= 0) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized.']);
        }

        $userModel = new UserModel();
        $existingUser = $userModel->find($userId) ?? [];

        $this->removeAvatarFileFromDisk((string) ($existingUser['profile_photo'] ?? ''));
        $this->removeAvatarFileFromDisk((string) ($existingUser['profile_picture'] ?? ''));

        $userModel->update($userId, [
            'profile_photo' => null,
            'profile_picture' => null,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        session()->set([
            'profile_photo' => null,
            'profile_picture' => null,
        ]);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Profile photo removed.',
            'profile' => $this->buildProfilePayload($userId),
        ]);
    }

    public function buildProfilePayload(int $userId): array
    {
        $userModel = new UserModel();
        $user = $userModel->find($userId) ?? [];

        $fullName = trim((string) (($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')));
        $fullName = $fullName !== '' ? $fullName : 'User';

        $photoPath = trim((string) ($user['profile_photo'] ?? ''));
        if ($photoPath === '') {
            $photoPath = trim((string) ($user['profile_picture'] ?? ''));
        }

        $parts = array_values(array_filter(preg_split('/\s+/', $fullName) ?: []));
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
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

        return [
            'user_id' => $userId,
            'first_name' => trim((string) ($user['first_name'] ?? '')),
            'last_name' => trim((string) ($user['last_name'] ?? '')),
            'full_name' => $fullName,
            'initials' => $initials !== '' ? $initials : 'U',
            'email' => trim((string) ($user['email'] ?? '')),
            'phone_number' => trim((string) ($user['phone_number'] ?? '')),
            'preferred_contact' => (string) ($user['preferred_contact'] ?? 'in_app_chat'),
            'avatar_url' => $avatarUrl,
            'has_custom_photo' => $photoPath !== '',
            'role' => strtolower((string) ($user['roles'] ?? 'user')),
            'notify_price_drop' => ! isset($user['notify_price_drop']) || (int) $user['notify_price_drop'] === 1,
            'notify_new_listings' => ! isset($user['notify_new_listings']) || (int) $user['notify_new_listings'] === 1,
            'notify_tripping' => ! isset($user['notify_tripping']) || (int) $user['notify_tripping'] === 1,
            'member_since' => ! empty($user['created_at']) ? date('M Y', strtotime((string) $user['created_at'])) : 'Recently joined',
            'last_saved_label' => ! empty($user['updated_at']) ? date('M j, Y g:i A', strtotime((string) $user['updated_at'])) : 'Not saved yet',
        ];
    }

    private function parseBool(mixed $value): int
    {
        if (is_bool($value)) {
            return $value ? 1 : 0;
        }
        return in_array(strtolower(trim((string) ($value ?? '0'))), ['1', 'true', 'on', 'yes'], true) ? 1 : 0;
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
        }
    }
}
