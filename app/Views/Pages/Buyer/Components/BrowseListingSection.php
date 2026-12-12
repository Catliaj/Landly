<?php
$browseListings = $browseListings ?? [];
$browseFilterOptions = $browseFilterOptions ?? [
    'locationLabel' => 'Nasugbu, Batangas',
    'barangays' => [],
    'price' => ['min' => 0, 'max' => 0],
    'size' => ['min' => 0, 'max' => 0],
];
?>

<style>
    .browse-results-bar {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin: 18px 0 12px;
        flex-wrap: wrap;
    }

    .browse-results-count {
        font-size: 0.98rem;
        color: rgba(239, 231, 216, 0.82);
    }

    .browse-location-note {
        margin-top: 6px;
        font-size: 0.84rem;
        color: rgba(239, 231, 216, 0.58);
    }

    .browse-filter-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 10px;
    }

    .browse-filter-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 12px;
        border-radius: 999px;
        border: 1px solid #b7dcc6;
        background: #ffffff;
        color: #134e35;
        font-size: 0.82rem;
        font-weight: 600;
    }

    #section-browse .browse-toolbar {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 12px 16px;
        box-shadow: 0 2px 8px rgba(17, 24, 39, 0.04);
    }

    #section-browse .filter-btn {
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #e5e7eb;
        border-radius: 999px;
        font-weight: 600;
    }

    #section-browse .filter-btn.active,
    #section-browse .filter-btn:hover {
        background: #186a48;
        color: #ffffff;
        border-color: #186a48;
    }

    #section-browse .listing-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        color: #111827;
        box-shadow: 0 2px 10px rgba(17, 24, 39, 0.05);
    }

    #section-browse .listing-card:hover {
        border-color: #186a48;
        box-shadow: 0 12px 28px rgba(19, 78, 53, 0.14);
    }

    #section-browse .listing-card-title {
        color: #111827;
        font-weight: 700;
    }

    #section-browse .listing-card-location {
        color: #6b7280;
    }

    #section-browse .listing-card-detail {
        background: #f3f9f5;
        color: #134e35;
        border: 1px solid #d1e7da;
    }

    #section-browse .listing-card-price {
        color: #134e35;
        font-weight: 800;
    }

    #section-browse .listing-card-seller {
        color: #4b5563;
    }

    .browse-filter-chip button {
        border: 0;
        background: transparent;
        color: inherit;
        cursor: pointer;
        padding: 0;
        line-height: 1;
        font-size: 1rem;
    }

    .browse-filter-loading {
        display: none;
        align-items: center;
        justify-content: center;
        min-height: 160px;
        border-radius: 24px;
        margin-top: 14px;
        background: rgba(11, 27, 16, 0.72);
        border: 1px solid rgba(210, 180, 140, 0.12);
        color: rgba(239, 231, 216, 0.82);
    }

    .browse-filter-loading.is-visible {
        display: flex;
    }

    .browse-pagination {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        justify-content: center;
        margin-top: 20px;
    }

    .browse-pagination button {
        border: 1px solid rgba(210, 180, 140, 0.2);
        background: rgba(11, 27, 16, 0.72);
        color: var(--cream-100);
        border-radius: 12px;
        padding: 10px 14px;
        cursor: pointer;
    }

    .browse-pagination button.active,
    .browse-pagination button:hover {
        background: var(--accent);
        color: var(--green-900);
    }

    .advanced-filter-overlay {
        position: fixed;
        inset: 0;
        z-index: 1200;
        background: rgba(0, 0, 0, 0.58);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
    }

    .advanced-filter-overlay.is-visible {
        display: flex;
    }

    .advanced-filter-panel {
        width: min(1100px, 100%);
        max-height: 92vh;
        overflow: auto;
        border-radius: 28px;
        background: linear-gradient(180deg, rgba(15, 33, 20, 0.98), rgba(9, 22, 14, 0.98));
        border: 1px solid rgba(210, 180, 140, 0.16);
        box-shadow: 0 30px 90px rgba(0, 0, 0, 0.38);
        padding: 22px;
    }

    .advanced-filter-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .advanced-filter-title {
        margin: 0;
        font-size: 1.4rem;
        color: var(--cream-100);
    }

    .advanced-filter-close {
        border: 0;
        background: transparent;
        color: var(--cream-100);
        font-size: 1.8rem;
        cursor: pointer;
        line-height: 1;
    }

    .advanced-filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
    }

    .advanced-filter-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .advanced-filter-group label {
        font-size: 0.88rem;
        color: rgba(239, 231, 216, 0.88);
    }

    .advanced-filter-group input,
    .advanced-filter-group select {
        width: 100%;
        border: 1px solid rgba(210, 180, 140, 0.2);
        border-radius: 14px;
        background: rgba(11, 27, 16, 0.92);
        color: var(--cream-100);
        padding: 12px 14px;
        font: inherit;
    }

    .advanced-filter-group input::placeholder {
        color: rgba(239, 231, 216, 0.45);
    }

    .advanced-filter-hint {
        font-size: 0.78rem;
        color: rgba(239, 231, 216, 0.58);
        margin-top: -2px;
    }

    .filter-pill-note {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 999px;
        background: rgba(210, 180, 140, 0.12);
        color: var(--cream-100);
        font-size: 0.82rem;
    }

    .advanced-filter-preset-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .advanced-filter-preset {
        border: 1px solid rgba(210, 180, 140, 0.24);
        border-radius: 999px;
        background: rgba(11, 27, 16, 0.82);
        color: var(--cream-100);
        padding: 8px 12px;
        cursor: pointer;
    }

    .advanced-filter-toggle-row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 0 2px;
    }

    .advanced-filter-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
        flex-wrap: wrap;
    }

    .advanced-filter-actions .btn-secondary,
    .advanced-filter-actions .btn-primary {
        min-width: 150px;
    }

    /* === SPLIT MAP VIEW OVERLAY (Matches Screenshot 3) === */
    .split-map-overlay {
        position: fixed;
        inset: 0;
        z-index: 1180;
        background: #ffffff;
        display: none;
        grid-template-columns: 380px 1fr;
        height: 100vh;
        width: 100vw;
    }

    .split-map-overlay.is-visible {
        display: grid;
    }

    .split-map-sidebar {
        display: flex;
        flex-direction: column;
        border-right: 1px solid #e5e7eb;
        background: #ffffff;
        height: 100vh;
        overflow: hidden;
    }

    .split-map-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 16px;
        border-bottom: 1px solid #e5e7eb;
    }

    .split-map-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #111827;
        border-radius: 8px;
        padding: 7px 12px;
        font-size: 0.84rem;
        font-weight: 600;
        cursor: pointer;
    }

    .split-map-back-btn:hover {
        background: #f3f4f6;
    }

    .split-map-search {
        padding: 10px 16px;
        border-bottom: 1px solid #e5e7eb;
    }

    .split-map-search input {
        width: 100%;
        padding: 9px 12px;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        background: #f3f4f6;
        color: #111827;
        font-size: 0.88rem;
        outline: none;
    }

    .split-map-search input:focus {
        background: #ffffff;
        border-color: #186a48;
    }

    .split-map-chips {
        display: flex;
        gap: 6px;
        padding: 10px 16px;
        overflow-x: auto;
        border-bottom: 1px solid #e5e7eb;
    }

    .split-map-chip {
        padding: 5px 12px;
        border-radius: 999px;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        color: #4b5563;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
    }

    .split-map-chip.active {
        background: #186a48;
        color: #ffffff;
        border-color: #186a48;
    }

    .split-map-cards {
        flex: 1;
        overflow-y: auto;
        padding: 12px 14px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .split-map-card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        background: #ffffff;
        cursor: pointer;
        flex-shrink: 0;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .split-map-card.active,
    .split-map-card:hover {
        border-color: #186a48;
        box-shadow: 0 6px 16px rgba(24, 106, 72, 0.14);
    }

    .split-map-card-img {
        position: relative;
        height: 132px;
        background: #e5e7eb;
    }

    .split-map-card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .split-map-card-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        background: #fef08a;
        color: #854d0e;
        font-size: 0.68rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        text-transform: uppercase;
    }

    .split-map-card-body {
        padding: 12px 14px;
    }

    .split-map-card-title {
        font-size: 0.94rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 4px;
    }

    .split-map-card-meta {
        font-size: 0.78rem;
        color: #6b7280;
        margin-bottom: 10px;
    }

    .split-map-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .split-map-card-price {
        font-size: 0.96rem;
        font-weight: 800;
        color: #134e35;
    }

    .split-map-card-btn {
        background: #186a48;
        color: #ffffff;
        border: none;
        border-radius: 7px;
        padding: 6px 12px;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
    }

    .split-map-card-btn:hover {
        background: #134e35;
    }

    .split-map-canvas-wrap {
        position: relative;
        height: 100vh;
        background: #dce8e0;
    }

    #buyerSplitMapCanvas {
        width: 100%;
        height: 100%;
    }

    .split-map-layer-toggle {
        position: absolute;
        top: 16px;
        right: 16px;
        z-index: 400;
        display: flex;
        gap: 6px;
        background: rgba(255, 255, 255, 0.95);
        padding: 5px;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.14);
    }

    .split-map-layer-btn {
        border: none;
        background: transparent;
        padding: 6px 12px;
        border-radius: 7px;
        font-size: 0.78rem;
        font-weight: 600;
        color: #4b5563;
        cursor: pointer;
    }

    .split-map-layer-btn.active {
        background: #186a48;
        color: #ffffff;
    }

    .buyer-pin-wrap {
        position: relative;
        width: 30px;
        height: 30px;
    }

    .buyer-pin-core {
        width: 24px;
        height: 24px;
        border-radius: 50% 50% 50% 0;
        background: #186a48;
        border: 3px solid #ffffff;
        transform: rotate(-45deg);
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.35);
        position: relative;
        z-index: 2;
    }

    .buyer-pin-wrap.is-active .buyer-pin-core {
        background: #16a34a;
        transform: rotate(-45deg) scale(1.18);
    }

    .buyer-pin-wrap.is-active::after {
        content: "";
        position: absolute;
        top: 14px;
        left: 12px;
        width: 46px;
        height: 46px;
        border-radius: 50%;
        border: 2px solid rgba(22, 163, 74, 0.55);
        background: rgba(22, 163, 74, 0.18);
        transform: translate(-50%, -50%);
        animation: buyerPinPulse 1.8s infinite ease-out;
    }

    @keyframes buyerPinPulse {
        0% { transform: translate(-50%, -50%) scale(0.6); opacity: 0.9; }
        100% { transform: translate(-50%, -50%) scale(1.8); opacity: 0; }
    }

    @media (max-width: 820px) {
        .split-map-overlay {
            grid-template-columns: 1fr;
            grid-template-rows: 46vh 54vh;
        }
        .split-map-sidebar {
            height: 46vh;
            border-right: none;
            border-bottom: 1px solid #e5e7eb;
        }
        .split-map-canvas-wrap {
            height: 54vh;
        }
    }
</style>

<section id="section-browse" class="content-section">
    <div class="browse-toolbar">
        <div class="toolbar-filters" style="display:flex;flex-wrap:wrap;gap:8px;max-width:100%;">
            <button type="button" class="filter-btn active" data-filter="all">All</button>
            <button type="button" class="filter-btn" data-filter="agricultural_land">Agricultural</button>
            <button type="button" class="filter-btn" data-filter="residential_land">Residential</button>
            <button type="button" class="filter-btn" data-filter="commercial_land">Commercial</button>
            <button type="button" class="filter-btn" data-filter="industrial_land">Industrial</button>
        </div>
        <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
            <button type="button" class="btn-secondary" id="browse-open-split-map-btn" style="display:inline-flex;align-items:center;gap:7px;padding:10px 15px;border-radius:10px;font-weight:600;cursor:pointer;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"></polygon><line x1="8" y1="2" x2="8" y2="18"></line><line x1="16" y1="6" x2="16" y2="22"></line></svg>
                Map View
            </button>
            <button type="button" class="btn-primary" id="browse-advanced-filter-btn">
                <svg viewBox="0 0 24 24"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
                Advanced Filter
            </button>
        </div>
    </div>

    <div class="browse-results-bar">
        <div>
            <div class="browse-results-count" id="browse-results-count"><?= count($browseListings) ?> properties found</div>
            <div class="browse-location-note">Browsing listings in <?= esc((string) ($browseFilterOptions['locationLabel'] ?? 'Nasugbu, Batangas')) ?> only.</div>
            <div class="browse-filter-chips" id="browse-filter-chips"></div>
        </div>
    </div>

    <div class="browse-filter-loading" id="browse-filter-loading" hidden>Filtering listings...</div>

    <div class="listings-grid" id="browse-listings-grid">
        <?php if ($browseListings === []): ?>
            <div class="listing-card" style="grid-column: 1 / -1; cursor: default;">
                <div class="listing-card-content">
                    <h4 class="listing-card-title">No verified listings yet</h4>
                    <div class="listing-card-location">Check back later for newly approved properties.</div>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($browseListings as $listing): ?>
                <div class="listing-card" onclick="openSplitMapView(<?= (int) ($listing['listing_id'] ?? 0) ?>)" data-property-id="<?= (int) ($listing['listing_id'] ?? 0) ?>" data-property-type="<?= esc((string) ($listing['property_type_key'] ?? '')) ?>">
                    <div class="listing-card-image">
                        <img class="img-fluid" src="<?= esc((string) ($listing['image_url'] ?? '')) ?>" alt="<?= esc((string) ($listing['title'] ?? 'Land Listing')) ?>" onerror="this.onerror=null;this.src='<?= base_url('default1.png') ?>';">
                        <span class="listing-card-badge listing-status <?= esc((string) ($listing['status_class'] ?? 'available')) ?>"><?= esc((string) ($listing['status_label'] ?? 'Available')) ?></span>
                        <div class="listing-card-actions">
                            <button class="listing-card-action favorite-btn<?= !empty($listing['is_saved']) ? ' saved' : '' ?>" data-listing-id="<?= (int) ($listing['listing_id'] ?? 0) ?>" title="<?= !empty($listing['is_saved']) ? 'Remove from Saved' : 'Save Property' ?>" aria-pressed="<?= !empty($listing['is_saved']) ? 'true' : 'false' ?>" onclick="toggleFavorite(event, this, <?= (int) ($listing['listing_id'] ?? 0) ?>)">
                                <svg viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                            </button>
                            <button class="listing-card-action" title="Contact Seller" onclick="createInquiryForListing(event, <?= (int) ($listing['listing_id'] ?? 0) ?>)">
                                <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                            </button>
                        </div>
                    </div>
                    <div class="listing-card-content">
                        <div style="margin-bottom: 8px;">
                            <span class="bg-emerald-50 text-emerald-800 border border-emerald-200 px-2.5 py-0.5 rounded-full text-xs font-semibold inline-flex items-center gap-1">
                                &#10003; Verified Title &amp; Lot
                            </span>
                        </div>
                        <h4 class="listing-card-title"><?= esc((string) ($listing['title'] ?? 'Untitled Listing')) ?></h4>
                        <div class="listing-card-location">
                            <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <?= esc((string) ($listing['location_label'] ?? 'Location unavailable')) ?>
                        </div>
                        <div class="listing-card-details">
                            <div class="listing-card-detail"><strong><?= esc((string) ($listing['status_label'] ?? 'Available')) ?></strong></div>
                            <div class="listing-card-detail"><strong><?= esc((string) ($listing['property_type_label'] ?? 'Unspecified')) ?></strong></div>
                            <div class="listing-card-detail"><strong><?= esc((string) ($listing['document_status_label'] ?? 'Documents Pending')) ?></strong></div>
                        </div>
                        <div class="listing-card-footer">
                            <?php
                            $bPct = isset($listing['price_change_percent']) ? (float) $listing['price_change_percent'] : 0.0;
                            $bPrev = (string) ($listing['previous_price_label'] ?? '');
                            $bUpdated = (string) ($listing['price_updated_at'] ?? '');
                            $bRecent = $bPct != 0.0 && ($bUpdated === '' || strtotime($bUpdated) >= strtotime('-14 days'));
                            ?>
                            <div>
                                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                                    <span class="listing-card-price"><?= esc((string) ($listing['price_label'] ?? '₱0.00')) ?></span>
                                    <?php if ($bRecent && $bPct < 0): ?>
                                        <span style="padding:2px 7px;border-radius:999px;background:#dcfce7;color:#14532d;font-size:0.7rem;font-weight:800;"><?= abs($bPct) ?>% OFF</span>
                                    <?php elseif ($bRecent && $bPct > 0): ?>
                                        <span style="padding:2px 7px;border-radius:999px;background:#fef3c7;color:#92400e;font-size:0.7rem;font-weight:800;">Price Up +<?= $bPct ?>%</span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($bRecent && $bPrev !== ''): ?>
                                    <span style="font-size:0.74rem;color:#9ca3af;text-decoration:line-through;"><?= esc($bPrev) ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="listing-card-seller">
                                <span class="seller-avatar"><?= esc((string) ($listing['seller_initials'] ?? 'NA')) ?></span>
                                <?= esc((string) ($listing['seller_name'] ?? 'Unknown Seller')) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="buyer-pagination-bar" id="browse-pagination" hidden></div>

    <div class="advanced-filter-overlay" id="browse-advanced-filter-overlay" aria-hidden="true">
        <div class="advanced-filter-panel" role="dialog" aria-modal="true" aria-labelledby="browseAdvancedFilterTitle">
            <div class="advanced-filter-header">
                <h3 class="advanced-filter-title" id="browseAdvancedFilterTitle">Advanced Filter</h3>
                <button type="button" class="advanced-filter-close" id="browse-advanced-filter-close" aria-label="Close advanced filter">&times;</button>
            </div>

            <form id="browse-advanced-filter-form">
                <div class="advanced-filter-grid">
                    <div class="advanced-filter-group">
                        <label for="browse-filter-barangay">Barangay</label>
                        <select id="browse-filter-barangay" name="barangay">
                            <option value="">All Barangays</option>
                            <?php foreach (($browseFilterOptions['barangays'] ?? []) as $barangay): ?>
                                <option value="<?= esc((string) $barangay) ?>"><?= esc((string) $barangay) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="advanced-filter-hint">Nasugbu, Batangas only.</div>
                    </div>



                    <div class="advanced-filter-group">
                        <label for="browse-filter-property-type">Property Type</label>
                        <select id="browse-filter-property-type" name="property_type">
                            <option value="">All Types</option>
                            <option value="residential_land">Residential</option>
                            <option value="agricultural_land">Agricultural / Farm</option>
                            <option value="commercial_land">Commercial</option>
                            <option value="beach_lot">Beach Lot</option>
                        </select>
                    </div>
                    <div class="advanced-filter-group">
                        <label for="browse-filter-road-access">Road Access</label>
                        <select id="browse-filter-road-access" name="road_access">
                            <option value="">Any</option>
                            <option value="cemented">Concrete</option>
                            <option value="right_of_way">Dirt Road</option>
                            <option value="none">Highway Access</option>
                        </select>
                    </div>
                    <div class="advanced-filter-group">
                        <label for="browse-filter-view-type">View Type</label>
                        <select id="browse-filter-view-type" name="view_type">
                            <option value="">Any</option>
                            <option value="sea_view">Beach View</option>
                            <option value="mountain_view">Mountain View</option>
                            <option value="none">Plain</option>
                        </select>
                    </div>

                    <div class="advanced-filter-group">
                        <label>Price Range</label>
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <input type="text" id="browse-filter-min-price" name="min_price" placeholder="Min (e.g., 1M)" style="flex: 1;">
                            <span style="color: rgba(239, 231, 216, 0.6);">to</span>
                            <input type="text" id="browse-filter-max-price" name="max_price" placeholder="Max (e.g., 3M)" style="flex: 1;">
                        </div>
                    </div>

                    <div class="advanced-filter-group">
                        <label>Lot Size (sqm)</label>
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <input type="text" id="browse-filter-min-size" name="min_size" placeholder="Min" style="flex: 1;">
                            <span style="color: rgba(239, 231, 216, 0.6);">to</span>
                            <input type="text" id="browse-filter-max-size" name="max_size" placeholder="Max" style="flex: 1;">
                        </div>
                    </div>

                    <div class="advanced-filter-group">
                        <label for="browse-filter-sort">Sort By</label>
                        <select id="browse-filter-sort" name="sort">
                            <option value="newest">Newest Listings</option>
                            <option value="price_asc">Price: Low to High</option>
                            <option value="price_desc">Price: High to Low</option>
                            <option value="largest_lot">Largest Lot Size</option>
                        </select>
                    </div>
                </div>

                <div class="advanced-filter-actions">
                    <button type="button" class="btn-secondary" id="browse-filter-clear">Clear All Filters</button>
                    <button type="submit" class="btn-primary">Apply Filters</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Split Map View Overlay (Matches Screenshot 3) -->
    <div class="split-map-overlay" id="buyerSplitMapOverlay" aria-hidden="true">
        <div class="split-map-sidebar">
            <div class="split-map-topbar">
                <button type="button" class="split-map-back-btn" id="closeSplitMapView">
                    &larr; Back to Listings
                </button>
                <span style="font-size:0.82rem;font-weight:700;color:#134e35;">Verified Lots Map</span>
            </div>
            <div class="split-map-search">
                <input type="text" id="splitMapSearchInput" placeholder="Search for marketplace..." />
            </div>
            <div class="split-map-chips" id="splitMapChips">
                <button type="button" class="split-map-chip active" data-type="all">All</button>
                <button type="button" class="split-map-chip" data-type="agricultural">Agricultural</button>
                <button type="button" class="split-map-chip" data-type="residential">Residential</button>
                <button type="button" class="split-map-chip" data-type="commercial">Commercial</button>
            </div>
            <div class="split-map-cards" id="splitMapCardsList"></div>
        </div>

        <div class="split-map-canvas-wrap">
            <div class="split-map-layer-toggle">
                <button type="button" class="split-map-layer-btn active" id="splitMapSatBtn">Satellite</button>
                <button type="button" class="split-map-layer-btn" id="splitMapStrBtn">Street</button>
            </div>
            <div id="buyerSplitMapCanvas"></div>
        </div>
    </div>

    <script>
        (function () {
            const overlay = document.getElementById('buyerSplitMapOverlay');
            const closeBtn = document.getElementById('closeSplitMapView');
            const openMapBtn = document.getElementById('browse-open-split-map-btn');
            const cardsList = document.getElementById('splitMapCardsList');
            const searchInput = document.getElementById('splitMapSearchInput');
            const chips = document.querySelectorAll('#splitMapChips .split-map-chip');
            const satBtn = document.getElementById('splitMapSatBtn');
            const strBtn = document.getElementById('splitMapStrBtn');

            let splitMap = null;
            let satLayer = null;
            let strLayer = null;
            let markersById = {};
            let activeType = 'all';
            let activeListingId = null;

            function getAllListingsArray() {
                if (typeof propertyData === 'undefined' || !propertyData) return [];
                return Object.entries(propertyData).map(([id, item]) => ({
                    id: Number(item.listingId || id),
                    title: item.title || 'Untitled Listing',
                    location: item.location || 'Nasugbu, Batangas',
                    price: item.price || '₱0',
                    area: item.area || '',
                    type: item.type || 'Land',
                    status: item.listingStatus || 'Available',
                    image: (Array.isArray(item.images) && item.images[0]) ? item.images[0] : '<?= base_url('default1.png') ?>',
                    lat: Number(item.latitude || item.lat || 0),
                    lng: Number(item.longitude || item.lng || 0),
                }));
            }

            function renderSplitCards() {
                if (!cardsList) return;
                const q = (searchInput?.value || '').trim().toLowerCase();
                const items = getAllListingsArray().filter((item) => {
                    const typeMatch = activeType === 'all' || item.type.toLowerCase().includes(activeType);
                    const qMatch = q === '' || `${item.title} ${item.location} ${item.type}`.toLowerCase().includes(q);
                    return typeMatch && qMatch;
                });

                if (items.length === 0) {
                    cardsList.innerHTML = '<div style="padding:20px;text-align:center;color:#6b7280;font-size:0.88rem;">No matching properties found.</div>';
                    return;
                }

                cardsList.innerHTML = items.map((item) => `
                    <div class="split-map-card ${Number(item.id) === Number(activeListingId) ? 'active' : ''}" data-split-id="${item.id}">
                        <div class="split-map-card-img">
                            <img src="${item.image}" alt="${item.title}" onerror="this.onerror=null;this.src='<?= base_url('default1.png') ?>';">
                            <span class="split-map-card-badge">${item.status}</span>
                        </div>
                        <div class="split-map-card-body">
                            <div class="split-map-card-title">${item.title}</div>
                            <div class="split-map-card-meta">${item.area ? item.area + ' • ' : ''}${item.type} • ${item.location}</div>
                            <div class="split-map-card-footer">
                                <span class="split-map-card-price">${item.price}</span>
                                <button type="button" class="split-map-card-btn" data-view-details="${item.id}">View Details</button>
                            </div>
                        </div>
                    </div>
                `).join('');

                cardsList.querySelectorAll('.split-map-card').forEach((card) => {
                    card.addEventListener('click', (e) => {
                        const detailsBtn = e.target.closest('[data-view-details]');
                        const id = Number(card.dataset.splitId || 0);
                        if (detailsBtn) {
                            e.stopPropagation();
                            closeSplitMap();
                            if (typeof openPropertyModal === 'function') {
                                openPropertyModal(id);
                            }
                            return;
                        }
                        focusListingOnMap(id);
                    });
                });
            }

            function createPinIcon(L, isActive) {
                return L.divIcon({
                    className: '',
                    html: `<div class="buyer-pin-wrap ${isActive ? 'is-active' : ''}"><div class="buyer-pin-core"></div></div>`,
                    iconSize: [30, 30],
                    iconAnchor: [15, 28],
                    popupAnchor: [0, -26]
                });
            }

            async function initSplitMap(focusId) {
                if (typeof ensureLeaflet !== 'function') return;
                const L = await ensureLeaflet();
                if (!L) return;

                const canvas = document.getElementById('buyerSplitMapCanvas');
                if (!canvas) return;

                if (!splitMap) {
                    splitMap = L.map(canvas, { zoomControl: false }).setView([14.0728, 120.6322], 12);
                    L.control.zoom({ position: 'bottomright' }).addTo(splitMap);

                    satLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                        maxZoom: 19,
                        attribution: 'Tiles &copy; Esri'
                    }).addTo(splitMap);

                    strLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap'
                    });

                    satBtn?.addEventListener('click', () => {
                        if (!splitMap.hasLayer(satLayer)) splitMap.addLayer(satLayer);
                        if (splitMap.hasLayer(strLayer)) splitMap.removeLayer(strLayer);
                        satBtn.classList.add('active');
                        strBtn?.classList.remove('active');
                    });

                    strBtn?.addEventListener('click', () => {
                        if (!splitMap.hasLayer(strLayer)) splitMap.addLayer(strLayer);
                        if (splitMap.hasLayer(satLayer)) splitMap.removeLayer(satLayer);
                        strBtn.classList.add('active');
                        satBtn?.classList.remove('active');
                    });
                }

                Object.values(markersById).forEach((m) => splitMap.removeLayer(m));
                markersById = {};

                const items = getAllListingsArray();
                const validCoords = [];

                items.forEach((item) => {
                    if (!item.lat || !item.lng || Number.isNaN(item.lat) || Number.isNaN(item.lng)) return;
                    validCoords.push([item.lat, item.lng]);
                    const marker = L.marker([item.lat, item.lng], {
                        icon: createPinIcon(L, Number(item.id) === Number(focusId))
                    }).addTo(splitMap);

                    marker.bindPopup(`
                        <div style="min-width:190px;font-family:Inter,sans-serif;">
                            <strong style="display:block;font-size:13px;margin-bottom:3px;">${item.title}</strong>
                            <div style="font-size:11px;color:#6b7280;margin-bottom:6px;">${item.location}</div>
                            <div style="font-weight:700;color:#134e35;font-size:13px;margin-bottom:8px;">${item.price}</div>
                            <button type="button" onclick="window.closeSplitMapAndOpenModal(${item.id})" style="background:#186a48;color:#fff;border:none;border-radius:6px;padding:5px 10px;font-size:11px;font-weight:600;cursor:pointer;">View Details</button>
                        </div>
                    `);

                    marker.on('click', () => focusListingOnMap(item.id));
                    markersById[item.id] = marker;
                });

                setTimeout(() => {
                    splitMap.invalidateSize();
                    if (focusId && markersById[focusId]) {
                        focusListingOnMap(focusId);
                    } else if (validCoords.length > 0) {
                        splitMap.fitBounds(L.latLngBounds(validCoords), { padding: [50, 50], maxZoom: 14 });
                    }
                }, 120);
            }

            async function focusListingOnMap(listingId) {
                activeListingId = listingId;
                renderSplitCards();

                const activeCard = cardsList?.querySelector(`[data-split-id="${listingId}"]`);
                activeCard?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

                const L = typeof ensureLeaflet === 'function' ? await ensureLeaflet() : null;
                if (!L || !splitMap) return;

                Object.entries(markersById).forEach(([id, marker]) => {
                    marker.setIcon(createPinIcon(L, Number(id) === Number(listingId)));
                });

                const targetMarker = markersById[listingId];
                if (targetMarker) {
                    splitMap.flyTo(targetMarker.getLatLng(), 15, { duration: 0.65 });
                    targetMarker.openPopup();
                } else if (typeof getListingCoordinates === 'function' && typeof propertyData !== 'undefined' && propertyData[listingId]) {
                    const coords = await getListingCoordinates(listingId, propertyData[listingId]);
                    if (coords && coords.lat && coords.lng) {
                        const marker = L.marker([coords.lat, coords.lng], { icon: createPinIcon(L, true) }).addTo(splitMap);
                        markersById[listingId] = marker;
                        splitMap.flyTo([coords.lat, coords.lng], 15, { duration: 0.65 });
                    }
                }
            }

            function closeSplitMap() {
                overlay?.classList.remove('is-visible');
                overlay?.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            window.openSplitMapView = function (listingId) {
                activeListingId = listingId || null;
                overlay?.classList.add('is-visible');
                overlay?.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                renderSplitCards();
                initSplitMap(activeListingId);
            };

            window.closeSplitMapAndOpenModal = function (listingId) {
                closeSplitMap();
                if (typeof openPropertyModal === 'function') {
                    openPropertyModal(listingId);
                }
            };

            openMapBtn?.addEventListener('click', () => window.openSplitMapView(null));
            closeBtn?.addEventListener('click', closeSplitMap);
            searchInput?.addEventListener('input', renderSplitCards);
            chips.forEach((chip) => {
                chip.addEventListener('click', () => {
                    chips.forEach((c) => c.classList.remove('active'));
                    chip.classList.add('active');
                    activeType = chip.dataset.type || 'all';
                    renderSplitCards();
                });
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && overlay?.classList.contains('is-visible')) {
                    closeSplitMap();
                }
            });
        })();
    </script>
</section>
