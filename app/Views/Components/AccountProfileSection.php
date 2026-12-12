<?php
$profile = $accountProfile ?? (new \App\Controllers\AccountProfileController())->buildProfilePayload((int) (session()->get('user_id') ?? 0));
$sectionId = $sectionId ?? 'section-profile';
$sectionClass = $sectionClass ?? 'content-section';
$portalLabel = $portalLabel ?? 'Portal';
$roleBadgeLabel = $roleBadgeLabel ?? ucfirst((string) ($profile['role'] ?? 'Account'));
$sidebarAvatarId = $sidebarAvatarId ?? '';
$sidebarNameId = $sidebarNameId ?? '';

$avatarUrl = trim((string) ($profile['avatar_url'] ?? ''));
$hasCustomPhoto = ! empty($profile['has_custom_photo']) && $avatarUrl !== '';
$initials = (string) ($profile['initials'] ?? 'U');
$fullName = (string) ($profile['full_name'] ?? 'User');
$email = (string) ($profile['email'] ?? '');
$phone = (string) ($profile['phone_number'] ?? '');
$preferredContact = (string) ($profile['preferred_contact'] ?? 'in_app_chat');
$notifyPriceDrop = ! empty($profile['notify_price_drop']);
$notifyNewListings = ! empty($profile['notify_new_listings']);
$notifyTripping = ! empty($profile['notify_tripping']);
$memberSince = (string) ($profile['member_since'] ?? date('M d, Y'));
$lastSaved = (string) ($profile['last_saved_label'] ?? 'Recently');
$role = strtolower((string) ($profile['role'] ?? 'seller'));
?>

<section id="<?= esc($sectionId) ?>" class="<?= esc($sectionClass) ?>">
    <div class="max-w-6xl mx-auto space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="text-xs font-medium text-gray-500 mb-1">
                    <?= esc($portalLabel) ?> <span class="mx-1">/</span> <span class="text-emerald-800 font-semibold">Profile Settings</span>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Profile Settings</h2>
                <p class="text-sm text-gray-600 mt-0.5">Manage your personal details, avatar, password, and notification preferences.</p>
            </div>
            <div id="accountProfileToast" class="hidden px-4 py-2.5 rounded-xl text-sm font-medium border shadow-xs"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Left Summary Card -->
            <div class="lg:col-span-4 bg-white border border-gray-200 rounded-2xl shadow-xs p-6 space-y-5">
                <div class="flex flex-col items-center text-center">
                    <div class="relative inline-block">
                        <div id="accountAvatarPreview" class="w-24 h-24 rounded-full bg-emerald-800 text-white flex items-center justify-center text-2xl font-bold overflow-hidden ring-4 ring-emerald-50 shadow-sm">
                            <?php if ($avatarUrl !== ''): ?>
                                <img src="<?= esc($avatarUrl) ?>" alt="<?= esc($fullName) ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <span><?= esc($initials) ?></span>
                            <?php endif; ?>
                        </div>
                        <button type="button" id="accountUploadPhotoBtn" title="Upload profile photo"
                            class="absolute bottom-0 right-0 w-8 h-8 rounded-full bg-white border border-gray-200 shadow-sm hover:bg-gray-50 text-gray-700 flex items-center justify-center transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </button>
                        <input type="file" id="accountPhotoInput" accept="image/png,image/jpeg,image/webp" class="hidden">
                    </div>

                    <h3 id="accountCardFullName" class="mt-4 text-lg font-bold text-gray-900"><?= esc($fullName) ?></h3>
                    <p class="text-sm text-gray-600 break-all"><?= esc($email) ?></p>

                    <div class="mt-2.5 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        <?= esc($roleBadgeLabel) ?>
                    </div>

                    <button type="button" id="accountDeletePhotoBtn"
                        class="<?= $hasCustomPhoto ? '' : 'hidden' ?> mt-3 text-xs font-medium text-red-600 hover:text-red-700 hover:underline cursor-pointer">
                        Remove photo
                    </button>
                </div>

                <div class="border-t border-gray-100 pt-4 space-y-2.5 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Account Role</span>
                        <span class="font-semibold text-gray-900 uppercase text-xs px-2 py-0.5 rounded bg-gray-100"><?= esc($role) ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Phone</span>
                        <span id="accountCardPhone" class="font-medium text-gray-900"><?= $phone !== '' ? esc($phone) : 'Not set' ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Member Since</span>
                        <span class="font-medium text-gray-900"><?= esc($memberSince) ?></span>
                    </div>
                </div>
            </div>

            <!-- Right Settings Form -->
            <form id="accountProfileForm" class="lg:col-span-8 space-y-6">
                <?= csrf_field() ?>

                <!-- Personal & Contact Info -->
                <div class="bg-white border border-gray-200 rounded-2xl shadow-xs p-6 space-y-5">
                    <div class="border-b border-gray-100 pb-3">
                        <h3 class="text-base font-bold text-gray-900">Personal &amp; Contact Information</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Keep your name and contact details up to date.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="accFirstName" class="block text-xs font-semibold text-gray-700 mb-1.5">First Name <span class="text-red-500">*</span></label>
                            <input type="text" id="accFirstName" name="first_name" required
                                value="<?= esc((string) ($profile['first_name'] ?? '')) ?>"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:border-emerald-700">
                        </div>
                        <div>
                            <label for="accLastName" class="block text-xs font-semibold text-gray-700 mb-1.5">Last Name <span class="text-red-500">*</span></label>
                            <input type="text" id="accLastName" name="last_name" required
                                value="<?= esc((string) ($profile['last_name'] ?? '')) ?>"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:border-emerald-700">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="accEmail" class="block text-xs font-semibold text-gray-700 mb-1.5">Email Address</label>
                            <div class="relative">
                                <input type="email" id="accEmail" readonly disabled
                                    value="<?= esc($email) ?>"
                                    class="w-full px-3.5 py-2.5 pr-20 rounded-xl border border-gray-200 bg-gray-100 text-sm text-gray-600 cursor-not-allowed">
                                <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[11px] font-semibold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">Verified</span>
                            </div>
                        </div>
                        <div>
                            <label for="accPhone" class="block text-xs font-semibold text-gray-700 mb-1.5">Phone Number</label>
                            <input type="text" id="accPhone" name="phone_number" placeholder="+63 917 123 4567"
                                value="<?= esc($phone) ?>"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:border-emerald-700">
                        </div>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold text-gray-700 mb-2">Preferred Contact Method</span>
                        <div class="flex flex-wrap gap-2">
                            <?php
                            $contactOptions = [
                                'in_app_chat' => 'In-App Chat',
                                'phone_call'  => 'Phone Call',
                                'sms'         => 'SMS',
                            ];
                            foreach ($contactOptions as $val => $label):
                                $checked = $preferredContact === $val;
                            ?>
                                <label class="cursor-pointer">
                                    <input type="radio" name="preferred_contact" value="<?= esc($val) ?>" class="peer sr-only" <?= $checked ? 'checked' : '' ?>>
                                    <span class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold border transition peer-checked:bg-emerald-800 peer-checked:text-white peer-checked:border-emerald-800 bg-white text-gray-700 border-gray-300 hover:bg-gray-50">
                                        <?= esc($label) ?>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Security & Password -->
                <div class="bg-white border border-gray-200 rounded-2xl shadow-xs p-6 space-y-4">
                    <div class="border-b border-gray-100 pb-3">
                        <h3 class="text-base font-bold text-gray-900">Security &amp; Password</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Leave blank if you do not want to change your password.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="accCurrentPassword" class="block text-xs font-semibold text-gray-700 mb-1.5">Current Password</label>
                            <input type="password" id="accCurrentPassword" name="current_password" autocomplete="current-password" placeholder="••••••••"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:border-emerald-700">
                        </div>
                        <div>
                            <label for="accNewPassword" class="block text-xs font-semibold text-gray-700 mb-1.5">New Password</label>
                            <input type="password" id="accNewPassword" name="new_password" autocomplete="new-password" placeholder="Min. 8 characters"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:border-emerald-700">
                        </div>
                        <div>
                            <label for="accConfirmPassword" class="block text-xs font-semibold text-gray-700 mb-1.5">Confirm Password</label>
                            <input type="password" id="accConfirmPassword" name="confirm_password" autocomplete="new-password" placeholder="Repeat password"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:border-emerald-700">
                        </div>
                    </div>
                </div>

                <!-- Notifications -->
                <div class="bg-white border border-gray-200 rounded-2xl shadow-xs p-6 space-y-4">
                    <div class="border-b border-gray-100 pb-3">
                        <h3 class="text-base font-bold text-gray-900">Notification Preferences</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Choose which platform alerts you want to receive.</p>
                    </div>

                    <div class="space-y-3">
                        <label class="flex items-center justify-between gap-4 p-3 rounded-xl border border-gray-200 hover:bg-gray-50 cursor-pointer">
                            <div>
                                <div class="text-sm font-semibold text-gray-900">Account &amp; Listing Activity Alerts</div>
                                <div class="text-xs text-gray-500">Receive alerts for listing status updates, price changes, and moderation actions.</div>
                            </div>
                            <input type="checkbox" name="notify_price_drop" value="1" <?= $notifyPriceDrop ? 'checked' : '' ?>
                                class="w-4 h-4 accent-emerald-800 rounded cursor-pointer">
                        </label>

                        <label class="flex items-center justify-between gap-4 p-3 rounded-xl border border-gray-200 hover:bg-gray-50 cursor-pointer">
                            <div>
                                <div class="text-sm font-semibold text-gray-900">New Inquiries &amp; Queue Updates</div>
                                <div class="text-xs text-gray-500">Get notified when new buyer inquiries, messages, or verification items arrive.</div>
                            </div>
                            <input type="checkbox" name="notify_new_listings" value="1" <?= $notifyNewListings ? 'checked' : '' ?>
                                class="w-4 h-4 accent-emerald-800 rounded cursor-pointer">
                        </label>

                        <label class="flex items-center justify-between gap-4 p-3 rounded-xl border border-gray-200 hover:bg-gray-50 cursor-pointer">
                            <div>
                                <div class="text-sm font-semibold text-gray-900">Tripping &amp; Schedule Reminders</div>
                                <div class="text-xs text-gray-500">Receive reminders for upcoming site trippings and scheduled reviews.</div>
                            </div>
                            <input type="checkbox" name="notify_tripping" value="1" <?= $notifyTripping ? 'checked' : '' ?>
                                class="w-4 h-4 accent-emerald-800 rounded cursor-pointer">
                        </label>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="bg-white border border-gray-200 rounded-2xl shadow-xs px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <span id="accountLastSavedText" class="text-xs text-gray-500">Last saved: <?= esc($lastSaved) ?></span>
                    <div class="flex items-center gap-3 justify-end">
                        <button type="reset" class="px-4 py-2 rounded-xl border border-gray-300 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition cursor-pointer">
                            Reset
                        </button>
                        <button type="submit" id="accountSaveBtn" class="px-5 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-semibold shadow-xs transition cursor-pointer">
                            Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
(function () {
    const form = document.getElementById('accountProfileForm');
    if (!form || form.dataset.bound === '1') return;
    form.dataset.bound = '1';

    const baseUrl = (typeof BASE_URL !== 'undefined' ? BASE_URL : '<?= rtrim(base_url(), '/') ?>/').replace(/\/+$/, '');
    const sidebarAvatarId = <?= json_encode($sidebarAvatarId) ?>;
    const sidebarNameId = <?= json_encode($sidebarNameId) ?>;

    const toastEl = document.getElementById('accountProfileToast');
    const avatarPreview = document.getElementById('accountAvatarPreview');
    const photoInput = document.getElementById('accountPhotoInput');
    const uploadBtn = document.getElementById('accountUploadPhotoBtn');
    const deletePhotoBtn = document.getElementById('accountDeletePhotoBtn');
    const cardFullName = document.getElementById('accountCardFullName');
    const cardPhone = document.getElementById('accountCardPhone');
    const lastSavedText = document.getElementById('accountLastSavedText');
    const saveBtn = document.getElementById('accountSaveBtn');

    function showToast(message, isError = false) {
        if (!toastEl) return;
        toastEl.textContent = message;
        toastEl.className = isError
            ? 'px-4 py-2.5 rounded-xl text-sm font-medium border shadow-xs bg-red-50 text-red-700 border-red-200'
            : 'px-4 py-2.5 rounded-xl text-sm font-medium border shadow-xs bg-emerald-50 text-emerald-800 border-emerald-200';
        toastEl.classList.remove('hidden');
        clearTimeout(toastEl._timer);
        toastEl._timer = setTimeout(() => toastEl.classList.add('hidden'), 4000);
    }

    function syncAvatarUI(profile) {
        if (!profile) return;
        const avatarHtml = profile.avatar_url
            ? `<img src="${profile.avatar_url}" alt="${profile.full_name || 'User'}" class="w-full h-full object-cover">`
            : `<span>${profile.initials || 'U'}</span>`;

        if (avatarPreview) avatarPreview.innerHTML = avatarHtml;
        if (deletePhotoBtn) {
            deletePhotoBtn.classList.toggle('hidden', !profile.has_custom_photo);
        }
        if (cardFullName && profile.full_name) cardFullName.textContent = profile.full_name;
        if (cardPhone) cardPhone.textContent = profile.phone_number || 'Not set';
        if (lastSavedText && profile.last_saved_label) {
            lastSavedText.textContent = 'Last saved: ' + profile.last_saved_label;
        }

        if (sidebarAvatarId) {
            const sbAvatar = document.getElementById(sidebarAvatarId);
            if (sbAvatar) sbAvatar.innerHTML = avatarHtml;
        }
        if (sidebarNameId && profile.full_name) {
            const sbName = document.getElementById(sidebarNameId);
            if (sbName) sbName.textContent = profile.full_name;
        }
    }

    if (uploadBtn && photoInput) {
        uploadBtn.addEventListener('click', () => photoInput.click());
        photoInput.addEventListener('change', async () => {
            const file = photoInput.files && photoInput.files[0];
            if (!file) return;
            const fd = new FormData();
            fd.append('profile_photo', file);
            const csrfInput = form.querySelector('input[name^="csrf_"]');
            if (csrfInput) fd.append(csrfInput.name, csrfInput.value);

            try {
                const res = await fetch(`${baseUrl}/account/profile/upload-photo`, {
                    method: 'POST',
                    body: fd,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });
                const data = await res.json();
                if (!res.ok || !data.success) {
                    showToast(data.message || 'Failed to upload photo.', true);
                    return;
                }
                syncAvatarUI(data.profile);
                showToast(data.message || 'Profile photo updated.');
            } catch (err) {
                showToast('Network error while uploading photo.', true);
            } finally {
                photoInput.value = '';
            }
        });
    }

    if (deletePhotoBtn) {
        deletePhotoBtn.addEventListener('click', async () => {
            const doDelete = async () => {
                const fd = new FormData();
                const csrfInput = form.querySelector('input[name^="csrf_"]');
                if (csrfInput) fd.append(csrfInput.name, csrfInput.value);

                try {
                    const res = await fetch(`${baseUrl}/account/profile/delete-photo`, {
                        method: 'POST',
                        body: fd,
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    });
                    const data = await res.json();
                    if (!res.ok || !data.success) {
                        showToast(data.message || 'Failed to remove photo.', true);
                        return;
                    }
                    syncAvatarUI(data.profile);
                    showToast(data.message || 'Profile photo removed.');
                } catch (err) {
                    showToast('Network error while removing photo.', true);
                }
            };

            if (window.LandlyModal && typeof window.LandlyModal.confirm === 'function') {
                window.LandlyModal.confirm({
                    variant: 'danger',
                    title: 'Remove Profile Photo?',
                    message: 'Your avatar will revert to your account initials.',
                    confirmText: 'Remove Photo',
                    onConfirm: doDelete,
                });
            } else if (confirm('Remove your profile photo?')) {
                await doDelete();
            }
        });
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (saveBtn) {
            saveBtn.disabled = true;
            saveBtn.textContent = 'Saving...';
        }
        try {
            const fd = new FormData(form);
            const res = await fetch(`${baseUrl}/account/profile/update`, {
                method: 'POST',
                body: fd,
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                showToast(data.message || 'Failed to save profile settings.', true);
                return;
            }
            syncAvatarUI(data.profile);
            const curPw = document.getElementById('accCurrentPassword');
            const newPw = document.getElementById('accNewPassword');
            const confPw = document.getElementById('accConfirmPassword');
            if (curPw) curPw.value = '';
            if (newPw) newPw.value = '';
            if (confPw) confPw.value = '';
            showToast(data.message || 'Profile settings saved.');
        } catch (err) {
            showToast('Network error while saving profile settings.', true);
        } finally {
            if (saveBtn) {
                saveBtn.disabled = false;
                saveBtn.textContent = 'Save Changes';
            }
        }
    });
})();
</script>
