<style>
    .al-breadcrumb {
        font-size: 0.78rem;
        font-weight: 500;
        color: #6b7280;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .al-header-row {
        margin-bottom: 18px;
    }

    .al-title {
        margin: 0;
        font-size: 1.75rem;
        font-weight: 800;
        color: #14532d;
        line-height: 1.2;
    }

    .al-sub {
        margin: 4px 0 0;
        font-size: 0.9rem;
        color: #6b7280;
    }

    .al-toolbar-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
    }

    .al-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .al-tab {
        padding: 8px 14px;
        border-radius: 10px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
    }

    .al-tab.active {
        background: #14532d;
        border-color: #14532d;
        color: #ffffff;
    }

    .al-filters {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .al-input,
    .al-select {
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #111827;
        font-size: 0.84rem;
    }

    .al-input {
        min-width: 220px;
    }

    .al-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    @media (max-width: 1200px) {
        .al-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 720px) {
        .al-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    .al-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
    }

    .al-img-wrap {
        position: relative;
        height: 176px;
        background: #e5e7eb;
        overflow: hidden;
    }

    .al-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .al-photo-count {
        position: absolute;
        left: 10px;
        bottom: 10px;
        padding: 3px 8px;
        border-radius: 6px;
        background: rgba(17, 24, 39, 0.75);
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 700;
    }

    .al-status-pill {
        position: absolute;
        top: 10px;
        right: 10px;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 0.72rem;
        font-weight: 700;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.14);
    }

    .al-status-pill.pending {
        background: #fef3c7;
        color: #92400e;
    }

    .al-status-pill.verified {
        background: #dcfce7;
        color: #166534;
    }

    .al-status-pill.rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .al-card-body {
        padding: 16px;
        display: flex;
        flex-direction: column;
        flex: 1;
        gap: 10px;
    }

    .al-card-title {
        margin: 0;
        font-size: 1.02rem;
        font-weight: 700;
        color: #111827;
    }

    .al-seller-line {
        font-size: 0.78rem;
        color: #4b5563;
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .al-verified-seller-pill {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 2px 7px;
        border-radius: 9999px;
        background: #dcfce7;
        color: #166534;
        font-size: 0.68rem;
        font-weight: 700;
    }

    .al-meta-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        padding-top: 4px;
    }

    .al-meta-lbl {
        font-size: 0.68rem;
        color: #6b7280;
        font-weight: 600;
    }

    .al-meta-val {
        font-size: 0.8rem;
        font-weight: 700;
        color: #111827;
        margin-top: 1px;
    }

    .al-meta-sub {
        font-size: 0.7rem;
        color: #6b7280;
    }

    .al-doc-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .al-doc-pill {
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 600;
        border: 1px solid #d1fae5;
        background: #ecfdf5;
        color: #065f46;
        cursor: pointer;
    }

    .al-doc-pill.blue {
        border-color: #dbeafe;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .al-card-actions {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        padding-top: 10px;
        margin-top: auto;
        border-top: 1px solid #f3f4f6;
    }

    .al-card-actions.two-col {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .al-btn-inspect {
        padding: 7px 10px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
    }

    .al-btn-inspect:hover {
        background: #f9fafb;
    }

    .al-btn-reject {
        padding: 7px 10px;
        border-radius: 8px;
        border: 1px solid #fca5a5;
        background: #ffffff;
        color: #b91c1c;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
    }

    .al-btn-reject:hover {
        background: #fef2f2;
    }

    .al-btn-verify {
        padding: 7px 10px;
        border-radius: 8px;
        border: none;
        background: #065f46;
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
    }

    .al-btn-verify:hover {
        background: #047857;
    }

    .al-pagination-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 18px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
    }

    .al-page-controls {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }

    .al-page-btn {
        padding: 6px 11px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
    }

    .al-page-btn.active {
        background: #065f46;
        border-color: #065f46;
        color: #ffffff;
    }

    .al-page-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    /* Centered Inspect Listing Modal */
    .al-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 2650;
        background: rgba(17, 24, 39, 0.52);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .al-modal-backdrop.is-open {
        display: flex;
    }

    .al-modal {
        width: 100%;
        max-width: 1024px;
        max-height: 90vh;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.3);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        color: #111827;
    }

    .al-modal-head {
        padding: 16px 24px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        background: #ffffff;
    }

    .al-modal-body {
        flex: 1;
        overflow-y: auto;
        padding: 22px 24px;
        display: grid;
        grid-template-columns: repeat(12, minmax(0, 1fr));
        gap: 22px;
    }

    .al-modal-col-left {
        grid-column: span 6 / span 6;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .al-modal-col-right {
        grid-column: span 6 / span 6;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    @media (max-width: 980px) {
        .al-modal-col-left,
        .al-modal-col-right {
            grid-column: span 12 / span 12;
        }
    }

    .al-map-container {
        position: relative;
        height: 256px;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        overflow: hidden;
    }

    .al-map-layer-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 450;
        padding: 5px 10px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        background: rgba(255, 255, 255, 0.95);
        color: #111827;
        font-size: 0.74rem;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.14);
    }

    .al-road-bar {
        padding: 8px 12px;
        border-radius: 10px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #14532d;
        font-size: 0.78rem;
        font-weight: 600;
    }

    .al-legal-doc-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 12px;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        background: #ffffff;
    }

    .al-legal-doc-left {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .al-legal-doc-thumb {
        width: 44px;
        height: 36px;
        border-radius: 6px;
        object-fit: cover;
        background: #f3f4f6;
        flex-shrink: 0;
    }

    .al-checklist {
        display: flex;
        flex-direction: column;
        gap: 8px;
        padding: 12px 14px;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
    }

    .al-check-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.8rem;
        color: #374151;
        cursor: pointer;
    }

    .al-check-item input {
        accent-color: #065f46;
        width: 15px;
        height: 15px;
    }

    .al-modal-footer {
        border-top: 1px solid #e5e7eb;
        background: #f9fafb;
        padding: 14px 24px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
</style>

<section id="listings-section" class="section-content">
    <div class="al-breadcrumb">
        <span>Admin Panel</span>
        <span>/</span>
        <span style="color:#186a48;font-weight:600;">Land Listings</span>
    </div>

    <div class="al-header-row">
        <h1 class="al-title">Land Listings Moderation</h1>
        <p class="al-sub">Review property details, verify title documents, and manage marketplace visibility in Nasugbu.</p>
    </div>

    <div class="al-toolbar-row">
        <div class="al-tabs" id="alStatusTabs">
            <button type="button" class="al-tab active" data-al-status="pending">Pending Review (<span id="alCountPending">0</span>)</button>
            <button type="button" class="al-tab" data-al-status="verified">Verified &amp; Live (<span id="alCountVerified">0</span>)</button>
            <button type="button" class="al-tab" data-al-status="rejected">Rejected (<span id="alCountRejected">0</span>)</button>
        </div>

        <div class="al-filters">
            <input type="text" id="alSearchInput" class="al-input" placeholder="Search lot title, barangay, or seller..." aria-label="Search listings">
            <select id="alBarangaySelect" class="al-select" aria-label="Filter by Barangay">
                <option value="all">All Nasugbu Barangays</option>
            </select>
        </div>
    </div>

    <div class="al-grid" id="alListingsGrid">
        <div class="al-card" style="grid-column:1 / -1;padding:40px;text-align:center;color:#6b7280;">
            Loading land listings...
        </div>
    </div>

    <div class="al-pagination-bar">
        <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
            <span id="alPaginationSummary" style="font-size:0.82rem;color:#4b5563;">Showing 0 listings</span>
            <select id="alPerPageSelect" class="al-select" aria-label="Listings per page">
                <option value="6" selected>6 / page</option>
                <option value="9">9 / page</option>
                <option value="18">18 / page</option>
            </select>
        </div>
        <div class="al-page-controls" id="alPaginationControls"></div>
    </div>
</section>

<!-- Centered Inspect Listing Modal -->
<div class="al-modal-backdrop" id="alInspectModalBackdrop" aria-hidden="true">
    <div class="al-modal" role="dialog" aria-modal="true" aria-labelledby="alInspectTitle">
        <div class="al-modal-head">
            <div>
                <div class="al-breadcrumb" style="margin-bottom:4px;">
                    <span>Admin Panel</span><span>/</span><span>Land Listings</span><span>/</span><span style="color:#186a48;font-weight:600;">Inspection</span>
                </div>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                    <h3 id="alInspectTitle" style="margin:0;font-size:1.25rem;font-weight:800;color:#111827;">Inspect Listing</h3>
                    <span id="alInspectStatusBadge" class="al-status-pill pending" style="position:static;">Pending Verification</span>
                </div>
                <p id="alInspectSubtitle" style="margin:4px 0 0;font-size:0.82rem;color:#6b7280;">Submitted by Seller</p>
            </div>
            <button type="button" id="alInspectCloseBtn" style="width:34px;height:34px;border-radius:9999px;border:1px solid #e5e7eb;background:#fff;color:#374151;font-size:1.2rem;cursor:pointer;">&times;</button>
        </div>

        <div class="al-modal-body">
            <!-- Left Column: Property Summary & Interactive Map -->
            <div class="al-modal-col-left">
                <div style="display:flex;gap:14px;align-items:flex-start;">
                    <img id="alInspectCoverImg" src="<?= base_url('default1.png') ?>" alt="Property cover" style="width:80px;height:80px;border-radius:12px;object-fit:cover;background:#e5e7eb;flex-shrink:0;">
                    <div>
                        <div id="alInspectTitleArea" style="font-size:1rem;font-weight:800;color:#111827;">Farm Lot &bull; 1,200 sqm</div>
                        <div id="alInspectPriceType" style="font-size:0.84rem;font-weight:600;color:#065f46;margin-top:2px;">&#8369;0</div>
                        <p id="alInspectDesc" style="margin:6px 0 0;font-size:0.8rem;color:#4b5563;line-height:1.45;"></p>
                    </div>
                </div>

                <div>
                    <div style="font-size:0.9rem;font-weight:700;color:#111827;margin-bottom:4px;">&#128205; Verified Property Location &amp; Mapping</div>
                    <div id="alInspectCoordsText" style="font-size:0.78rem;color:#4b5563;margin-bottom:8px;">14.1245&deg; N, 120.6182&deg; E &bull; Nasugbu, Batangas</div>
                    <div class="al-map-container">
                        <button type="button" class="al-map-layer-btn" id="alMapLayerToggleBtn">Satellite / Hybrid</button>
                        <div id="alInspectLeafletMap" style="width:100%;height:100%;"></div>
                    </div>
                    <div class="al-road-bar" id="alInspectRoadBar" style="margin-top:8px;">&#10003; Road Access: Cemented Barangay Road</div>
                </div>
            </div>

            <!-- Right Column: Uploaded Legal Documents & Verification Checklist -->
            <div class="al-modal-col-right">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <div style="font-size:0.9rem;font-weight:700;color:#111827;">Uploaded Legal Documents</div>
                    <span id="alInspectDocCountPill" style="padding:3px 9px;border-radius:9999px;background:#ecfdf5;color:#065f46;font-size:0.72rem;font-weight:700;border:1px solid #a7f3d0;">0 Files</span>
                </div>

                <div id="alInspectDocsList" style="display:flex;flex-direction:column;gap:8px;"></div>

                <div style="font-size:0.9rem;font-weight:700;color:#111827;margin-top:4px;">Verification Checklist</div>
                <div class="al-checklist">
                    <label class="al-check-item"><input type="checkbox" checked><span>Title (TCT) verified authentic against Registry</span></label>
                    <label class="al-check-item"><input type="checkbox" checked><span>Tax Declaration matches title and paid</span></label>
                    <label class="al-check-item"><input type="checkbox" checked><span>GPS boundary verified on Nasugbu cadastral map</span></label>
                    <label class="al-check-item"><input type="checkbox" checked><span>Road access confirmed</span></label>
                </div>

                <div>
                    <label for="alInspectNotes" style="display:block;font-size:0.76rem;font-weight:700;color:#4b5563;margin-bottom:4px;">Internal Notes (Optional)</label>
                    <textarea id="alInspectNotes" rows="2" class="al-input" style="width:100%;min-width:0;" placeholder="Add verification or rejection notes..."></textarea>
                </div>
            </div>
        </div>

        <div class="al-modal-footer">
            <span id="alInspectFooterMeta" style="font-size:0.78rem;color:#6b7280;">Submitted: --</span>
            <div style="display:flex;align-items:center;gap:10px;">
                <button type="button" class="al-btn-inspect" id="alInspectCancelBtn">Cancel</button>
                <button type="button" class="al-btn-reject" id="alInspectRejectBtn">Reject Listing</button>
                <button type="button" class="al-btn-verify" id="alInspectVerifyBtn">&#10003; Verify &amp; Publish</button>
            </div>
        </div>
    </div>
</div>

<script>
    (function initializeAdminListingsModeration() {
        const state = {
            status: 'pending',
            barangay: 'all',
            q: '',
            page: 1,
            per_page: 6,
        };

        let cachedListings = [];
        let activeInspectListing = null;
        let inspectMap = null;
        let inspectMarker = null;
        let inspectPolygon = null;
        let streetLayer = null;
        let satelliteLayer = null;
        let isSatellite = false;
        let searchTimer = null;

        const gridEl = document.getElementById('alListingsGrid');
        const summaryEl = document.getElementById('alPaginationSummary');
        const controlsEl = document.getElementById('alPaginationControls');
        const searchInput = document.getElementById('alSearchInput');
        const barangaySelect = document.getElementById('alBarangaySelect');
        const perPageSelect = document.getElementById('alPerPageSelect');
        const modalBackdrop = document.getElementById('alInspectModalBackdrop');

        function escHtml(v) {
            return String(v ?? '').replace(/[&<>"']/g, (c) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
            })[c]);
        }

        async function fetchListings(page = state.page) {
            state.page = page;
            const params = new URLSearchParams({
                status: state.status,
                barangay: state.barangay,
                q: state.q,
                page: String(state.page),
                per_page: String(state.per_page),
            });

            try {
                const res = await fetch(`<?= base_url('admin/listings') ?>?${params.toString()}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                });
                const data = await res.json();
                if (!res.ok || data.status !== 'success') {
                    throw new Error(data.message || 'Failed to load listings.');
                }

                cachedListings = data.listings || [];
                updateCounts(data.counts || {});
                populateBarangayOptions(data.barangays || []);
                renderListingsGrid(cachedListings);
                renderPagination(data.pagination || {});
            } catch (err) {
                if (gridEl) {
                    gridEl.innerHTML = `<div class="al-card" style="grid-column:1 / -1;padding:36px;text-align:center;color:#dc2626;">${escHtml(err.message)}</div>`;
                }
            }
        }

        function updateCounts(counts) {
            const p = document.getElementById('alCountPending');
            const v = document.getElementById('alCountVerified');
            const r = document.getElementById('alCountRejected');
            if (p) p.textContent = String(counts.pending ?? 0);
            if (v) v.textContent = String(counts.verified ?? 0);
            if (r) r.textContent = String(counts.rejected ?? 0);
        }

        function populateBarangayOptions(barangays) {
            if (!barangaySelect || barangaySelect.options.length > 1) return;
            barangays.forEach((b) => {
                const opt = document.createElement('option');
                opt.value = b;
                opt.textContent = `Brgy. ${b}`;
                barangaySelect.appendChild(opt);
            });
        }

        function renderListingsGrid(listings) {
            if (!gridEl) return;
            if (!listings.length) {
                gridEl.innerHTML = `<div class="al-card" style="grid-column:1 / -1;padding:40px;text-align:center;color:#6b7280;">No listings match your filters.</div>`;
                return;
            }

            gridEl.innerHTML = listings.map((l) => {
                const docPillsHtml = (l.doc_pills || []).map((pill) => `
                    <button type="button" class="al-doc-pill ${pill.tone === 'blue' ? 'blue' : ''}" data-al-inspect="${l.listing_id}">
                        ${escHtml(pill.label)}
                    </button>
                `).join('');

                const actionsHtml = l.status_key === 'rejected'
                    ? `
                        <div class="al-card-actions two-col">
                            <button type="button" class="al-btn-inspect" data-al-inspect="${l.listing_id}">View Reason</button>
                            <button type="button" class="al-btn-verify" data-al-verify="${l.listing_id}">Re-Evaluate</button>
                        </div>
                    `
                    : (l.status_key === 'verified'
                        ? `
                            <div class="al-card-actions two-col">
                                <button type="button" class="al-btn-inspect" data-al-inspect="${l.listing_id}">Inspect</button>
                                <button type="button" class="al-btn-reject" data-al-reject="${l.listing_id}">Unpublish</button>
                            </div>
                        `
                        : `
                            <div class="al-card-actions">
                                <button type="button" class="al-btn-inspect" data-al-inspect="${l.listing_id}">Inspect</button>
                                <button type="button" class="al-btn-reject" data-al-reject="${l.listing_id}">Reject</button>
                                <button type="button" class="al-btn-verify" data-al-verify="${l.listing_id}">Verify &amp; Publish</button>
                            </div>
                        `);

                return `
                    <article class="al-card">
                        <div class="al-img-wrap">
                            <img src="${escHtml(l.cover_url)}" alt="${escHtml(l.title)}" onerror="this.onerror=null;this.src='<?= base_url('default1.png') ?>';">
                            <span class="al-photo-count">&#128247; 1/${Number(l.image_count || 1)}</span>
                            <span class="al-status-pill ${escHtml(l.status_key)}">${escHtml(l.status_label)}</span>
                        </div>
                        <div class="al-card-body">
                            <div>
                                <h4 class="al-card-title">${escHtml(l.title)}</h4>
                                <div class="al-seller-line">
                                    <span>By: ${escHtml(l.seller_name)}</span>
                                    ${l.seller_verified ? `<span class="al-verified-seller-pill">&#10003; Verified Seller</span>` : ''}
                                </div>
                            </div>

                            <div class="al-meta-grid">
                                <div>
                                    <div class="al-meta-lbl">Location</div>
                                    <div class="al-meta-val">&#128205; ${escHtml(l.location_label)}</div>
                                </div>
                                <div>
                                    <div class="al-meta-lbl">Total Price</div>
                                    <div class="al-meta-val">${escHtml(l.price_label)}</div>
                                    <div class="al-meta-sub">${escHtml(l.price_per_sqm_label)}</div>
                                </div>
                                <div>
                                    <div class="al-meta-lbl">Area &amp; Type</div>
                                    <div class="al-meta-val">${escHtml(l.area_label)} &bull; ${escHtml(l.property_type_label)}</div>
                                </div>
                                <div>
                                    <div class="al-meta-lbl">Title Status</div>
                                    <div class="al-meta-val">${escHtml(l.title_status_label)}</div>
                                </div>
                            </div>

                            <div>
                                <div class="al-meta-lbl" style="margin-bottom:5px;">Uploaded Documents</div>
                                <div class="al-doc-pills">${docPillsHtml}</div>
                            </div>

                            ${actionsHtml}
                        </div>
                    </article>
                `;
            }).join('');
        }

        function renderPagination(p) {
            const total = Number(p.total || 0);
            const from = Number(p.from || 0);
            const to = Number(p.to || 0);
            const current = Number(p.page || 1);
            const totalPages = Number(p.total_pages || 1);
            const label = state.status === 'all' ? 'listings' : `${state.status} listings`;

            if (summaryEl) {
                summaryEl.textContent = total === 0 ? `Showing 0 ${label}` : `Showing ${from}–${to} of ${total} ${label}`;
            }

            if (!controlsEl) return;
            if (total === 0) {
                controlsEl.innerHTML = '';
                return;
            }

            const btns = [];
            const addBtn = (text, target, disabled = false, active = false) => {
                btns.push(`<button type="button" class="al-page-btn${active ? ' active' : ''}" ${disabled ? 'disabled' : ''} data-al-page="${target}">${text}</button>`);
            };

            addBtn('&larr; Prev', Math.max(1, current - 1), current === 1, false);
            const start = Math.max(1, current - 2);
            const end = Math.min(totalPages, current + 2);
            for (let i = start; i <= end; i += 1) {
                addBtn(String(i), i, false, i === current);
            }
            addBtn('Next &rarr;', Math.min(totalPages, current + 1), current === totalPages, false);

            controlsEl.innerHTML = btns.join('');
            controlsEl.querySelectorAll('[data-al-page]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (btn.disabled) return;
                    fetchListings(Number(btn.dataset.alPage || 1));
                });
            });
        }

        async function openInspectModal(listingId) {
            try {
                const res = await fetch(`<?= base_url('admin/listings/inspect') ?>/${listingId}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                });
                const data = await res.json();
                if (!res.ok || data.status !== 'success') {
                    throw new Error(data.message || 'Unable to inspect listing.');
                }

                const l = data.listing;
                activeInspectListing = l;

                document.getElementById('alInspectTitle').textContent = `Inspect Listing: ${l.title}`;
                const badge = document.getElementById('alInspectStatusBadge');
                if (badge) {
                    badge.className = `al-status-pill ${l.status_key}`;
                    badge.textContent = l.status_label;
                }
                document.getElementById('alInspectSubtitle').textContent = `Submitted by ${l.seller_name} (${l.seller_verified ? 'Verified Seller' : 'Seller'} • ID #${l.seller_id} • ${l.location_label})`;
                document.getElementById('alInspectCoverImg').src = l.cover_url;
                document.getElementById('alInspectTitleArea').textContent = `${l.title} • ${l.area_label}`;
                document.getElementById('alInspectPriceType').textContent = `${l.price_label} (${l.price_per_sqm_label}) • ${l.property_type_label}`;
                document.getElementById('alInspectDesc').textContent = l.description;
                document.getElementById('alInspectCoordsText').textContent = `${Number(l.latitude).toFixed(4)}° N, ${Number(l.longitude).toFixed(4)}° E • ${l.location_label}`;
                document.getElementById('alInspectRoadBar').innerHTML = `&#10003; Road Access: ${escHtml(l.road_access)}`;
                document.getElementById('alInspectFooterMeta').textContent = `Submitted: ${l.submitted_date} • ${l.seller_name}`;

                const docs = l.documents || {};
                const docEntries = [
                    { title: 'Transfer Certificate of Title (TCT)', sub: l.title_status_label, url: docs.tct_oct_url, action: 'View Full Title' },
                    { title: 'Tax Declaration', sub: 'Updated Tax Clearance & Receipt', url: docs.tax_declaration_url, action: 'View Tax Dec' },
                    { title: 'LRA Approved Subdivision / Vicinity Plan', sub: 'GPS polygon matches cadastral data', url: docs.lra_plan_url, action: 'View Lot Plan' },
                    { title: 'Seller Government ID Verification', sub: `Verified Owner ID • ${l.seller_name}`, url: docs.seller_gov_id_url, action: 'View ID Details' },
                ];
                document.getElementById('alInspectDocCountPill').textContent = `${Number(docs.total_count || 0)} Files Uploaded`;

                document.getElementById('alInspectDocsList').innerHTML = docEntries.map((d) => `
                    <div class="al-legal-doc-row">
                        <div class="al-legal-doc-left">
                            <img class="al-legal-doc-thumb" src="${escHtml(d.url || '<?= base_url('default1.png') ?>')}" alt="${escHtml(d.title)}" onerror="this.onerror=null;this.src='<?= base_url('default1.png') ?>';">
                            <div style="min-width:0;">
                                <div style="font-size:0.8rem;font-weight:700;color:#111827;">${escHtml(d.title)}</div>
                                <div style="font-size:0.72rem;color:#6b7280;">${escHtml(d.sub)}</div>
                            </div>
                        </div>
                        ${d.url
                            ? `<a href="${escHtml(d.url)}" target="_blank" style="color:#065f46;font-size:0.75rem;font-weight:700;text-decoration:none;white-space:nowrap;">${escHtml(d.action)} &nearr;</a>`
                            : `<span style="color:#9ca3af;font-size:0.72rem;">On file</span>`}
                    </div>
                `).join('');

                modalBackdrop?.classList.add('is-open');
                modalBackdrop?.setAttribute('aria-hidden', 'false');

                setTimeout(() => {
                    if (typeof window.L !== 'undefined') {
                        const mapEl = document.getElementById('alInspectLeafletMap');
                        if (mapEl) {
                            const lat = Number(l.latitude || 14.1245);
                            const lng = Number(l.longitude || 120.6182);
                            if (!inspectMap) {
                                inspectMap = window.L.map(mapEl).setView([lat, lng], 16);
                                streetLayer = window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                    attribution: '&copy; OpenStreetMap'
                                }).addTo(inspectMap);
                                satelliteLayer = window.L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                                    attribution: 'Esri WorldImagery'
                                });
                            } else {
                                inspectMap.setView([lat, lng], 16);
                            }

                            if (inspectMarker) inspectMap.removeLayer(inspectMarker);
                            if (inspectPolygon) inspectMap.removeLayer(inspectPolygon);

                            inspectMarker = window.L.marker([lat, lng]).addTo(inspectMap)
                                .bindPopup(`<strong>${escHtml(l.title)}</strong><br>${escHtml(l.area_label)}`)
                                .openPopup();

                            if (Array.isArray(l.polygon_coords) && l.polygon_coords.length >= 3) {
                                inspectPolygon = window.L.polygon(l.polygon_coords, {
                                    color: '#16a34a',
                                    fillColor: '#22c55e',
                                    fillOpacity: 0.25,
                                    weight: 2,
                                }).addTo(inspectMap);
                            }
                            inspectMap.invalidateSize();
                        }
                    }
                }, 100);
            } catch (err) {
                if (window.LandlyModal) {
                    window.LandlyModal.alert({ variant: 'danger', title: 'Error', message: err.message });
                }
            }
        }

        function closeInspectModal() {
            modalBackdrop?.classList.remove('is-open');
            modalBackdrop?.setAttribute('aria-hidden', 'true');
            activeInspectListing = null;
        }

        async function handleVerifyListing(listingId, title) {
            const confirmed = window.LandlyModal
                ? await window.LandlyModal.confirm({
                    variant: 'verify',
                    title: 'Verify Property Listing?',
                    message: `Are you sure you want to verify the legal documents for ${title}? Once verified, it will be published to the Nasugbu marketplace.`,
                    notice: 'Once verified, Title Status and Location cannot be edited without admin re-approval.',
                    confirmText: 'Verify & Publish',
                    cancelText: 'Cancel',
                })
                : confirm(`Verify & Publish ${title}?`);

            if (!confirmed) return;

            const res = await fetch(`<?= base_url('admin/listings/verify') ?>/${listingId}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ admin_notes: document.getElementById('alInspectNotes')?.value || '' }),
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                if (window.LandlyModal) {
                    await window.LandlyModal.alert({ variant: 'danger', title: 'Error', message: data.message || 'Verification failed.' });
                }
                return;
            }
            closeInspectModal();
            await fetchListings(state.page);
        }

        async function handleRejectListing(listingId, title) {
            const confirmed = window.LandlyModal
                ? await window.LandlyModal.confirm({
                    variant: 'danger',
                    title: 'Reject Property Listing?',
                    message: `Are you sure you want to reject ${title}? The seller will be notified to review and resubmit corrected documents.`,
                    confirmText: 'Reject Listing',
                    cancelText: 'Cancel',
                })
                : confirm(`Reject ${title}?`);

            if (!confirmed) return;

            const res = await fetch(`<?= base_url('admin/listings/reject') ?>/${listingId}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ reason: document.getElementById('alInspectNotes')?.value || '' }),
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                if (window.LandlyModal) {
                    await window.LandlyModal.alert({ variant: 'danger', title: 'Error', message: data.message || 'Rejection failed.' });
                }
                return;
            }
            closeInspectModal();
            await fetchListings(state.page);
        }

        document.getElementById('alStatusTabs')?.addEventListener('click', (e) => {
            const tab = e.target.closest('[data-al-status]');
            if (!tab) return;
            document.querySelectorAll('#alStatusTabs .al-tab').forEach((t) => t.classList.remove('active'));
            tab.classList.add('active');
            state.status = tab.dataset.alStatus || 'pending';
            fetchListings(1);
        });

        barangaySelect?.addEventListener('change', () => {
            state.barangay = barangaySelect.value || 'all';
            fetchListings(1);
        });

        perPageSelect?.addEventListener('change', () => {
            state.per_page = Number(perPageSelect.value || 6);
            fetchListings(1);
        });

        searchInput?.addEventListener('input', () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                state.q = searchInput.value.trim();
                fetchListings(1);
            }, 250);
        });

        document.addEventListener('click', (e) => {
            const inspectBtn = e.target.closest('[data-al-inspect]');
            if (inspectBtn) {
                openInspectModal(Number(inspectBtn.dataset.alInspect || 0));
                return;
            }
            const verifyBtn = e.target.closest('[data-al-verify]');
            if (verifyBtn) {
                const id = Number(verifyBtn.dataset.alVerify || 0);
                const found = cachedListings.find((x) => Number(x.listing_id) === id);
                handleVerifyListing(id, found?.title || `Listing #${id}`);
                return;
            }
            const rejectBtn = e.target.closest('[data-al-reject]');
            if (rejectBtn) {
                const id = Number(rejectBtn.dataset.alReject || 0);
                const found = cachedListings.find((x) => Number(x.listing_id) === id);
                handleRejectListing(id, found?.title || `Listing #${id}`);
            }
        });

        document.getElementById('alMapLayerToggleBtn')?.addEventListener('click', () => {
            if (!inspectMap || !streetLayer || !satelliteLayer) return;
            if (isSatellite) {
                inspectMap.removeLayer(satelliteLayer);
                streetLayer.addTo(inspectMap);
            } else {
                inspectMap.removeLayer(streetLayer);
                satelliteLayer.addTo(inspectMap);
            }
            isSatellite = !isSatellite;
        });

        document.getElementById('alInspectCloseBtn')?.addEventListener('click', closeInspectModal);
        document.getElementById('alInspectCancelBtn')?.addEventListener('click', closeInspectModal);
        modalBackdrop?.addEventListener('click', (e) => {
            if (e.target === modalBackdrop) closeInspectModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modalBackdrop?.classList.contains('is-open')) {
                closeInspectModal();
            }
        });

        document.getElementById('alInspectVerifyBtn')?.addEventListener('click', () => {
            if (!activeInspectListing) return;
            handleVerifyListing(activeInspectListing.listing_id, activeInspectListing.title);
        });
        document.getElementById('alInspectRejectBtn')?.addEventListener('click', () => {
            if (!activeInspectListing) return;
            handleRejectListing(activeInspectListing.listing_id, activeInspectListing.title);
        });

        window.alSelectStatus = function alSelectStatus(status) {
            const tab = document.querySelector(`#alStatusTabs [data-al-status="${status}"]`);
            if (tab) {
                tab.click();
            } else {
                state.status = status;
                fetchListings(1);
            }
        };

        fetchListings(1);
    })();
</script>
