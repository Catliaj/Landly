<?php
$buyerProfile = $buyerProfile ?? [];
$profileStats = $buyerProfile['stats'] ?? [];
$fullName = trim((string) ($buyerProfile['full_name'] ?? 'Buyer'));
$fullName = $fullName !== '' ? $fullName : 'Buyer';
$firstName = trim((string) ($buyerProfile['first_name'] ?? ''));
$lastName = trim((string) ($buyerProfile['last_name'] ?? ''));
$email = trim((string) ($buyerProfile['email'] ?? ''));
$phoneNumber = trim((string) ($buyerProfile['phone_number'] ?? ''));
$avatarUrl = trim((string) ($buyerProfile['avatar_url'] ?? ''));
$hasCustomPhoto = ! empty($buyerProfile['has_custom_photo']) && $avatarUrl !== '';
$initials = trim((string) ($buyerProfile['initials'] ?? 'NA'));
$preferredContact = (string) ($buyerProfile['preferred_contact'] ?? 'in_app_chat');
$selectedPropertyTypes = is_array($buyerProfile['preferred_property_types'] ?? null)
    ? $buyerProfile['preferred_property_types']
    : ['Farm / Agricultural', 'Residential Lot', 'Beachfront / Coastal'];
$selectedFeatures = is_array($buyerProfile['desired_features'] ?? null)
    ? $buyerProfile['desired_features']
    : ['Mountain View', 'Sea View', 'Cemented Road Access', 'Elevated Lot'];
$budgetMin = $buyerProfile['budget_min'] ?? '';
$budgetMax = $buyerProfile['budget_max'] ?? '';
$paymentTerm = (string) ($buyerProfile['preferred_payment_term'] ?? 'Installment / In-House Financing');
$notifyPriceDrop = ! isset($buyerProfile['notify_price_drop']) || (bool) $buyerProfile['notify_price_drop'];
$notifyNewListings = ! isset($buyerProfile['notify_new_listings']) || (bool) $buyerProfile['notify_new_listings'];
$notifyTripping = ! isset($buyerProfile['notify_tripping']) || (bool) $buyerProfile['notify_tripping'];
$idStatus = (string) ($buyerProfile['id_verification_status'] ?? 'verified');
$memberSince = (string) ($buyerProfile['member_since'] ?? 'Recently joined');
$lastSavedLabel = (string) ($buyerProfile['last_saved_label'] ?? 'Not saved yet');

$propertyTypeOptions = ['Farm / Agricultural', 'Residential Lot', 'Beachfront / Coastal', 'Commercial'];
$featureOptions = ['Mountain View', 'Sea View', 'Cemented Road Access', 'Elevated Lot', 'Near Highway'];
$paymentTermOptions = [
    'Installment / In-House Financing' => 'Installment / In-House Financing (Preferred)',
    'Spot Cash' => 'Spot Cash',
    'Bank Financing' => 'Bank Financing',
];

$profileMessage = session()->getFlashdata('buyer_profile_message');
$profileError = session()->getFlashdata('buyer_profile_error');
?>
<style>
    .bp-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 24px;
        align-items: start;
        padding-bottom: 84px;
    }

    @media (min-width: 1024px) {
        .bp-grid {
            grid-template-columns: minmax(290px, 4fr) minmax(0, 8fr);
        }
    }

    .bp-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    }

    .bp-left-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 14px;
    }

    .bp-avatar-wrap {
        position: relative;
        width: 96px;
        height: 96px;
        margin: 0 auto;
    }

    .bp-avatar-circle {
        width: 96px;
        height: 96px;
        border-radius: 9999px;
        background: #065f46;
        color: #ffffff;
        font-size: 2rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 3px solid #ecfdf5;
        box-shadow: 0 6px 18px rgba(6, 95, 70, 0.22);
    }

    .bp-avatar-circle img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .bp-camera-btn {
        position: absolute;
        right: -2px;
        bottom: -2px;
        width: 34px;
        height: 34px;
        border-radius: 9999px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.14);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #111827;
        cursor: pointer;
        transition: background 0.15s ease, transform 0.15s ease;
    }

    .bp-camera-btn:hover {
        background: #f9fafb;
        transform: scale(1.05);
    }

    .bp-remove-photo-btn {
        background: none;
        border: none;
        padding: 2px 8px;
        font-size: 0.78rem;
        font-weight: 600;
        color: #dc2626;
        cursor: pointer;
        text-decoration: underline;
    }

    .bp-remove-photo-btn:hover {
        color: #b91c1c;
    }

    .bp-name {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 700;
        color: #111827;
    }

    .bp-email {
        margin: -6px 0 0;
        font-size: 0.875rem;
        color: #4b5563;
        word-break: break-word;
    }

    .bp-verified-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 9999px;
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .bp-unverified-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 9999px;
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .bp-stats-grid {
        width: 100%;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        padding: 14px 0;
        border-top: 1px solid #f3f4f6;
        border-bottom: 1px solid #f3f4f6;
    }

    .bp-stat-val {
        font-size: 1.15rem;
        font-weight: 700;
        color: #111827;
    }

    .bp-stat-lbl {
        font-size: 0.75rem;
        font-weight: 600;
        color: #6b7280;
    }

    .bp-summary-list {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 10px;
        text-align: left;
        font-size: 0.84rem;
    }

    .bp-summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .bp-summary-key {
        color: #6b7280;
        font-weight: 500;
    }

    .bp-summary-val {
        color: #111827;
        font-weight: 600;
        text-align: right;
    }

    .bp-bot-callout {
        width: 100%;
        margin-top: 4px;
        padding: 12px 14px;
        border-radius: 12px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        text-align: left;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .bp-bot-callout p {
        margin: 0;
        font-size: 0.8rem;
        line-height: 1.4;
        color: #14532d;
        font-weight: 500;
    }

    .bp-bot-callout button {
        flex-shrink: 0;
        padding: 6px 10px;
        border-radius: 8px;
        background: #065f46;
        color: #ffffff;
        border: none;
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
    }

    .bp-right-stack {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .bp-section-head {
        margin-bottom: 18px;
    }

    .bp-section-title {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 700;
        color: #111827;
    }

    .bp-section-sub {
        margin: 3px 0 0;
        font-size: 0.84rem;
        color: #6b7280;
    }

    .bp-form-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    @media (max-width: 640px) {
        .bp-form-grid-2 {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    .bp-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 16px;
    }

    .bp-field:last-child {
        margin-bottom: 0;
    }

    .bp-label {
        font-size: 0.84rem;
        font-weight: 600;
        color: #374151;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .bp-input,
    .bp-select {
        width: 100%;
        padding: 10px 13px;
        border-radius: 10px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #111827;
        font-size: 0.9rem;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .bp-input:focus,
    .bp-select:focus {
        outline: none;
        border-color: #065f46;
        box-shadow: 0 0 0 3px rgba(6, 95, 70, 0.12);
    }

    .bp-input[readonly] {
        background: #f9fafb;
        color: #4b5563;
        cursor: not-allowed;
    }

    .bp-chip-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .bp-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 9999px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        font-size: 0.84rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
        user-select: none;
    }

    .bp-chip:hover {
        border-color: #065f46;
        color: #065f46;
    }

    .bp-chip.is-active {
        background: #065f46;
        border-color: #065f46;
        color: #ffffff;
    }

    .bp-chip-locked {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 9999px;
        border: 1px solid #d1d5db;
        background: #f3f4f6;
        color: #4b5563;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: not-allowed;
    }

    .bp-toggle-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 12px 0;
        border-bottom: 1px solid #f3f4f6;
    }

    .bp-toggle-row:last-of-type {
        border-bottom: none;
    }

    .bp-toggle-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #111827;
    }

    .bp-toggle-desc {
        font-size: 0.8rem;
        color: #6b7280;
        margin-top: 2px;
    }

    .bp-switch {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 24px;
        flex-shrink: 0;
    }

    .bp-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .bp-slider {
        position: absolute;
        inset: 0;
        cursor: pointer;
        background: #d1d5db;
        border-radius: 9999px;
        transition: background 0.2s ease;
    }

    .bp-slider::before {
        content: "";
        position: absolute;
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background: #ffffff;
        border-radius: 9999px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        transition: transform 0.2s ease;
    }

    .bp-switch input:checked + .bp-slider {
        background: #065f46;
    }

    .bp-switch input:checked + .bp-slider::before {
        transform: translateX(20px);
    }

    .bp-footer-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 24px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    }

    .bp-last-saved {
        font-size: 0.82rem;
        color: #6b7280;
    }

    .bp-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .bp-btn-cancel {
        padding: 10px 18px;
        border-radius: 10px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        font-size: 0.88rem;
        font-weight: 600;
        cursor: pointer;
    }

    .bp-btn-cancel:hover {
        background: #f9fafb;
    }

    .bp-btn-save {
        padding: 10px 22px;
        border-radius: 10px;
        border: none;
        background: #065f46;
        color: #ffffff;
        font-size: 0.88rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .bp-btn-save:hover {
        background: #047857;
    }

    .bp-btn-save:disabled {
        opacity: 0.65;
        cursor: wait;
    }
</style>

<section id="section-profile" class="content-section">
    <?php if ($profileMessage !== null): ?>
        <div style="margin-bottom: 18px; padding: 12px 16px; border-radius: 12px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-weight: 600;">
            <?= esc((string) $profileMessage) ?>
        </div>
    <?php endif; ?>
    <?php if ($profileError !== null): ?>
        <div style="margin-bottom: 18px; padding: 12px 16px; border-radius: 12px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-weight: 600;">
            <?= esc((string) $profileError) ?>
        </div>
    <?php endif; ?>

    <div class="bp-grid">
        <!-- Left Column -->
        <div class="bp-card bp-left-card">
            <div class="bp-avatar-wrap">
                <div class="bp-avatar-circle" id="bpAvatarCircle">
                    <?php if ($hasCustomPhoto): ?>
                        <img src="<?= esc($avatarUrl) ?>" alt="<?= esc($fullName) ?>" id="bpAvatarImg">
                    <?php else: ?>
                        <span id="bpAvatarInitials"><?= esc($initials !== '' ? $initials : 'NA') ?></span>
                    <?php endif; ?>
                </div>
                <button type="button" class="bp-camera-btn" id="bpUploadPhotoBtn" title="Upload Profile Photo" aria-label="Upload Profile Photo">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                        <circle cx="12" cy="13" r="4"></circle>
                    </svg>
                </button>
                <input type="file" id="bpPhotoInput" name="profile_photo" accept="image/png,image/jpeg,image/webp" hidden>
            </div>

            <button type="button" class="bp-remove-photo-btn" id="bpRemovePhotoBtn" <?= $hasCustomPhoto ? '' : 'hidden' ?>>Remove Photo</button>

            <h3 class="bp-name" id="bpDisplayFullName"><?= esc($fullName) ?></h3>
            <p class="bp-email"><?= esc($email !== '' ? $email : 'No email available') ?></p>

            <div id="bpVerificationBadgeWrap">
                <?php if ($idStatus === 'verified'): ?>
                    <span class="bp-verified-pill">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        Verified Buyer (ID Approved)
                    </span>
                <?php else: ?>
                    <div style="display:flex;flex-direction:column;align-items:center;gap:8px;">
                        <span class="bp-unverified-pill">ID Verification Required</span>
                        <button type="button" class="bp-btn-cancel" id="bpUploadIdBtn" style="padding:6px 12px;font-size:0.78rem;">Upload Valid Government ID</button>
                    </div>
                <?php endif; ?>
                <input type="file" id="bpIdInput" name="id_document" accept="image/png,image/jpeg,application/pdf" hidden>
            </div>

            <div class="bp-stats-grid">
                <div>
                    <div class="bp-stat-val"><?= esc((string) ($profileStats['saved_properties'] ?? 0)) ?></div>
                    <div class="bp-stat-lbl">Saved</div>
                </div>
                <div>
                    <div class="bp-stat-val"><?= esc((string) ($profileStats['accepted_inquiries'] ?? 0)) ?></div>
                    <div class="bp-stat-lbl">Inquiries</div>
                </div>
                <div>
                    <div class="bp-stat-val"><?= esc((string) ($profileStats['unread_messages'] ?? 0)) ?></div>
                    <div class="bp-stat-lbl">Messages</div>
                </div>
            </div>

            <div class="bp-summary-list">
                <div class="bp-summary-row">
                    <span class="bp-summary-key">Phone</span>
                    <span class="bp-summary-val" id="bpSummaryPhone"><?= esc($phoneNumber !== '' ? $phoneNumber : 'Not provided') ?></span>
                </div>
                <div class="bp-summary-row">
                    <span class="bp-summary-key">Member Since</span>
                    <span class="bp-summary-val"><?= esc($memberSince) ?></span>
                </div>
                <div class="bp-summary-row">
                    <span class="bp-summary-key">Verification</span>
                    <span class="bp-summary-val" id="bpSummaryVerification"><?= $idStatus === 'verified' ? 'ID Approved' : 'Pending ID' ?></span>
                </div>
            </div>

            <div class="bp-bot-callout">
                <p>Need help? LandlyBot is ready to assist with Nasugbu properties.</p>
                <button type="button" onclick="document.getElementById('buyerChatbot')?.classList.add('open');">Ask Bot</button>
            </div>
        </div>

        <!-- Right Column -->
        <form id="buyerProfileForm" class="bp-right-stack" action="<?= esc(base_url('buyer/profile/update')) ?>" method="post">
            <?= csrf_field() ?>

            <!-- Card 1: Personal & Contact Information -->
            <div class="bp-card">
                <div class="bp-section-head">
                    <h3 class="bp-section-title">Personal &amp; Contact Information</h3>
                    <p class="bp-section-sub">Keep your contact details accurate so Nasugbu sellers can coordinate site trippings.</p>
                </div>

                <div class="bp-form-grid-2">
                    <div class="bp-field">
                        <label class="bp-label" for="buyer-first-name">First Name *</label>
                        <input id="buyer-first-name" name="first_name" type="text" class="bp-input" value="<?= esc($firstName) ?>" required>
                    </div>
                    <div class="bp-field">
                        <label class="bp-label" for="buyer-last-name">Last Name *</label>
                        <input id="buyer-last-name" name="last_name" type="text" class="bp-input" value="<?= esc($lastName) ?>" required>
                    </div>
                </div>

                <div class="bp-form-grid-2">
                    <div class="bp-field">
                        <label class="bp-label" for="buyer-email">
                            <span>Email Address *</span>
                            <span style="color:#065f46;font-size:0.75rem;font-weight:700;">&#10003; Verified</span>
                        </label>
                        <input id="buyer-email" name="email" type="email" class="bp-input" value="<?= esc($email) ?>" readonly>
                    </div>
                    <div class="bp-field">
                        <label class="bp-label" for="buyer-phone">Phone Number *</label>
                        <input id="buyer-phone" name="phone_number" type="tel" class="bp-input" placeholder="+63 917 555 0199" value="<?= esc($phoneNumber) ?>">
                    </div>
                </div>

                <div class="bp-field">
                    <label class="bp-label">Preferred Contact Method</label>
                    <input type="hidden" name="preferred_contact" id="bpPreferredContactInput" value="<?= esc($preferredContact) ?>">
                    <div class="bp-chip-row" id="bpContactMethodPills">
                        <?php
                        $contactLabels = [
                            'in_app_chat' => 'In-App Chat',
                            'phone_call' => 'Phone Call',
                            'sms' => 'SMS',
                        ];
                        foreach ($contactLabels as $cVal => $cLabel):
                        ?>
                            <button type="button" class="bp-chip<?= $preferredContact === $cVal ? ' is-active' : '' ?>" data-contact-value="<?= esc($cVal) ?>">
                                <?= esc($cLabel) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Card 2: Land Buying Preferences -->
            <div class="bp-card">
                <div class="bp-section-head">
                    <h3 class="bp-section-title">Land Buying Preferences</h3>
                    <p class="bp-section-sub">Smart matching &amp; alerts tailored to your preferred Nasugbu property profile.</p>
                </div>

                <div class="bp-field">
                    <label class="bp-label">Target Locations in Batangas *</label>
                    <input type="hidden" name="target_municipality" value="Nasugbu">
                    <div class="bp-chip-row">
                        <span class="bp-chip is-active" style="cursor:default;">&#10003; Nasugbu</span>
                        <span class="bp-chip-locked" title="Landly currently serves Nasugbu, Batangas">&#128274; Nasugbu (Current Marketplace Area)</span>
                    </div>
                </div>

                <div class="bp-field">
                    <label class="bp-label">Preferred Property Types</label>
                    <div class="bp-chip-row" data-multi-chip-group="preferred_property_types">
                        <?php foreach ($propertyTypeOptions as $typeOption):
                            $isSelected = in_array($typeOption, $selectedPropertyTypes, true);
                        ?>
                            <label class="bp-chip<?= $isSelected ? ' is-active' : '' ?>">
                                <input type="checkbox" name="preferred_property_types[]" value="<?= esc($typeOption) ?>" <?= $isSelected ? 'checked' : '' ?> hidden>
                                <span><?= esc($typeOption) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="bp-field">
                    <label class="bp-label">Desired Views &amp; Features</label>
                    <div class="bp-chip-row" data-multi-chip-group="desired_features">
                        <?php foreach ($featureOptions as $featureOption):
                            $isSelected = in_array($featureOption, $selectedFeatures, true);
                        ?>
                            <label class="bp-chip<?= $isSelected ? ' is-active' : '' ?>">
                                <input type="checkbox" name="desired_features[]" value="<?= esc($featureOption) ?>" <?= $isSelected ? 'checked' : '' ?> hidden>
                                <span><?= esc($featureOption) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="bp-form-grid-2">
                    <div class="bp-field">
                        <label class="bp-label">Budget Range (&#8369;)</label>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                            <input type="number" name="budget_min" id="bpBudgetMin" class="bp-input" placeholder="Min (e.g. 500000)" min="0" step="1000" value="<?= esc((string) $budgetMin) ?>">
                            <input type="number" name="budget_max" id="bpBudgetMax" class="bp-input" placeholder="Max (e.g. 5000000)" min="0" step="1000" value="<?= esc((string) $budgetMax) ?>">
                        </div>
                    </div>
                    <div class="bp-field">
                        <label class="bp-label" for="bpPaymentTerm">Preferred Payment Terms</label>
                        <select id="bpPaymentTerm" name="preferred_payment_term" class="bp-select">
                            <?php foreach ($paymentTermOptions as $val => $label): ?>
                                <option value="<?= esc($val) ?>" <?= $paymentTerm === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Card 3: Notification & Alert Preferences -->
            <div class="bp-card">
                <div class="bp-section-head">
                    <h3 class="bp-section-title">Notification &amp; Alert Preferences</h3>
                    <p class="bp-section-sub">Control which updates Landly sends to your notification bell.</p>
                </div>

                <div class="bp-toggle-row">
                    <div>
                        <div class="bp-toggle-title">Price Drop Alerts</div>
                        <div class="bp-toggle-desc">Notify me when a Saved Property has a price reduction, e.g. 10% OFF</div>
                    </div>
                    <label class="bp-switch">
                        <input type="checkbox" name="notify_price_drop" value="1" <?= $notifyPriceDrop ? 'checked' : '' ?>>
                        <span class="bp-slider"></span>
                    </label>
                </div>

                <div class="bp-toggle-row">
                    <div>
                        <div class="bp-toggle-title">New Matching Listings</div>
                        <div class="bp-toggle-desc">Get notified when verified Nasugbu listings match your property type &amp; budget</div>
                    </div>
                    <label class="bp-switch">
                        <input type="checkbox" name="notify_new_listings" value="1" <?= $notifyNewListings ? 'checked' : '' ?>>
                        <span class="bp-slider"></span>
                    </label>
                </div>

                <div class="bp-toggle-row">
                    <div>
                        <div class="bp-toggle-title">Tripping &amp; Viewing Reminders</div>
                        <div class="bp-toggle-desc">Receive reminders when a seller proposes or confirms a Nasugbu site visit</div>
                    </div>
                    <label class="bp-switch">
                        <input type="checkbox" name="notify_tripping" value="1" <?= $notifyTripping ? 'checked' : '' ?>>
                        <span class="bp-slider"></span>
                    </label>
                </div>
            </div>

            <!-- Sticky/Footer Action Bar -->
            <div class="bp-footer-bar">
                <span class="bp-last-saved" id="bpLastSavedText">Last saved: <?= esc($lastSavedLabel) ?></span>
                <div class="bp-actions">
                    <button type="button" class="bp-btn-cancel" id="bpCancelBtn">Cancel</button>
                    <button type="submit" class="bp-btn-save" id="bpSaveBtn">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
    (function initializeBuyerProfileSection() {
        const profileForm = document.getElementById('buyerProfileForm');
        const photoBtn = document.getElementById('bpUploadPhotoBtn');
        const photoInput = document.getElementById('bpPhotoInput');
        const removePhotoBtn = document.getElementById('bpRemovePhotoBtn');
        const idBtn = document.getElementById('bpUploadIdBtn');
        const idInput = document.getElementById('bpIdInput');
        const saveBtn = document.getElementById('bpSaveBtn');
        const cancelBtn = document.getElementById('bpCancelBtn');
        const contactInput = document.getElementById('bpPreferredContactInput');

        function notifyToast(message, type = 'success') {
            if (typeof showNotification === 'function') {
                showNotification(message, type);
            } else {
                alert(message);
            }
        }

        function syncProfileUI(profile) {
            if (!profile) {
                return;
            }

            const avatarCircle = document.getElementById('bpAvatarCircle');
            const sidebarAvatar = document.getElementById('buyerSidebarAvatar');
            const sidebarName = document.getElementById('buyerSidebarFullName');
            const displayFullName = document.getElementById('bpDisplayFullName');
            const summaryPhone = document.getElementById('bpSummaryPhone');
            const lastSavedEl = document.getElementById('bpLastSavedText');

            if (avatarCircle) {
                if (profile.avatar_url) {
                    avatarCircle.innerHTML = `<img src="${escapeHtml(profile.avatar_url)}" alt="${escapeHtml(profile.full_name || 'Buyer')}" id="bpAvatarImg">`;
                } else {
                    avatarCircle.innerHTML = `<span id="bpAvatarInitials">${escapeHtml(profile.initials || 'NA')}</span>`;
                }
            }

            if (sidebarAvatar) {
                if (profile.avatar_url) {
                    sidebarAvatar.innerHTML = `<img src="${escapeHtml(profile.avatar_url)}" alt="${escapeHtml(profile.full_name || 'Buyer')}">`;
                } else {
                    sidebarAvatar.textContent = profile.initials || 'NA';
                }
            }

            if (removePhotoBtn) {
                removePhotoBtn.hidden = !profile.has_custom_photo;
            }

            if (sidebarName && profile.full_name) {
                sidebarName.textContent = profile.full_name;
            }
            if (displayFullName && profile.full_name) {
                displayFullName.textContent = profile.full_name;
            }
            if (summaryPhone) {
                summaryPhone.textContent = profile.phone_number ? profile.phone_number : 'Not provided';
            }
            if (lastSavedEl && profile.last_saved_label) {
                lastSavedEl.textContent = `Last saved: ${profile.last_saved_label}`;
            }
        }

        // Preferred contact method pills
        document.querySelectorAll('#bpContactMethodPills [data-contact-value]').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('#bpContactMethodPills [data-contact-value]').forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');
                if (contactInput) {
                    contactInput.value = btn.dataset.contactValue || 'in_app_chat';
                }
            });
        });

        // Multi-select chip toggles
        document.querySelectorAll('[data-multi-chip-group] .bp-chip input[type="checkbox"]').forEach((checkbox) => {
            checkbox.addEventListener('change', () => {
                checkbox.closest('.bp-chip')?.classList.toggle('is-active', checkbox.checked);
            });
        });

        // Upload photo
        photoBtn?.addEventListener('click', () => {
            photoInput?.click();
        });

        photoInput?.addEventListener('change', async () => {
            const file = photoInput.files && photoInput.files[0];
            if (!file) {
                return;
            }

            const formData = new FormData();
            formData.append('profile_photo', file);

            try {
                const response = await fetch('<?= esc(base_url('buyer/profile/upload-photo')) ?>', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    body: formData,
                });
                const data = await response.json();
                if (!response.ok || data.status !== 'success') {
                    throw new Error(data.message || 'Failed to upload profile photo.');
                }
                syncProfileUI(data.profile);
                notifyToast(data.message || 'Profile photo updated!', 'success');
            } catch (error) {
                notifyToast(error.message || 'Failed to upload profile photo.', 'error');
            } finally {
                photoInput.value = '';
            }
        });

        // Delete photo
        removePhotoBtn?.addEventListener('click', () => {
            const doDelete = async () => {
                try {
                    const response = await fetch('<?= esc(base_url('buyer/profile/delete-photo')) ?>', {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    });
                    const data = await response.json();
                    if (!response.ok || data.status !== 'success') {
                        throw new Error(data.message || 'Failed to remove profile photo.');
                    }
                    syncProfileUI(data.profile);
                    notifyToast(data.message || 'Profile photo removed.', 'info');
                } catch (error) {
                    notifyToast(error.message || 'Failed to remove profile photo.', 'error');
                }
            };

            if (window.LandlyModal) {
                window.LandlyModal.confirm({
                    variant: 'danger',
                    title: 'Remove Profile Photo?',
                    message: 'Your avatar will revert to your initials until you upload a new photo.',
                    confirmText: 'Remove Photo',
                    cancelText: 'Cancel',
                    onConfirm: doDelete,
                });
            } else {
                doDelete();
            }
        });

        // Upload Government ID
        idBtn?.addEventListener('click', () => {
            idInput?.click();
        });

        idInput?.addEventListener('change', async () => {
            const file = idInput.files && idInput.files[0];
            if (!file) {
                return;
            }

            const formData = new FormData();
            formData.append('id_document', file);

            try {
                const response = await fetch('<?= esc(base_url('buyer/profile/upload-id')) ?>', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    body: formData,
                });
                const data = await response.json();
                if (!response.ok || data.status !== 'success') {
                    throw new Error(data.message || 'Failed to upload Government ID.');
                }
                const badgeWrap = document.getElementById('bpVerificationBadgeWrap');
                const summaryVerif = document.getElementById('bpSummaryVerification');
                if (badgeWrap) {
                    badgeWrap.innerHTML = `<span class="bp-verified-pill"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg> Verified Buyer (ID Approved)</span>`;
                }
                if (summaryVerif) {
                    summaryVerif.textContent = 'ID Approved';
                }
                notifyToast(data.message || 'Government ID verified!', 'success');
            } catch (error) {
                notifyToast(error.message || 'Failed to upload Government ID.', 'error');
            } finally {
                idInput.value = '';
            }
        });

        // Cancel button
        cancelBtn?.addEventListener('click', () => {
            window.location.reload();
        });

        // Save Profile & Preferences via AJAX
        profileForm?.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (saveBtn) {
                saveBtn.disabled = true;
                saveBtn.textContent = 'Saving...';
            }

            try {
                const formData = new FormData(profileForm);
                const response = await fetch(profileForm.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    body: formData,
                });
                const data = await response.json();
                if (!response.ok || data.status !== 'success') {
                    throw new Error(data.message || 'Failed to save profile.');
                }
                syncProfileUI(data.profile);
                notifyToast(data.message || 'Profile and preferences saved!', 'success');
            } catch (error) {
                notifyToast(error.message || 'Unable to save profile changes.', 'error');
            } finally {
                if (saveBtn) {
                    saveBtn.disabled = false;
                    saveBtn.textContent = 'Save Changes';
                }
            }
        });
    })();
</script>
