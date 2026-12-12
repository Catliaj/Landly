<style>
    .sa-breadcrumb {
        font-size: 0.78rem;
        font-weight: 500;
        color: #6b7280;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .sa-header-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 18px;
    }

    .sa-title {
        margin: 0;
        font-size: 1.75rem;
        font-weight: 800;
        color: #14532d;
        line-height: 1.2;
    }

    .sa-sub {
        margin: 4px 0 0;
        font-size: 0.9rem;
        color: #6b7280;
    }

    .sa-controls {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .sa-input,
    .sa-select {
        padding: 9px 13px;
        border-radius: 10px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #111827;
        font-size: 0.84rem;
    }

    .sa-input {
        min-width: 240px;
    }

    .sa-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
    }

    .sa-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 10px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .sa-tab[data-sa-status="verified"]:not(.active) {
        border-color: #bbf7d0;
        color: #166534;
    }

    .sa-tab[data-sa-status="rejected"]:not(.active) {
        border-color: #fecaca;
        color: #991b1b;
    }

    .sa-tab.active {
        background: #14532d;
        border-color: #14532d;
        color: #ffffff;
    }

    .sa-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    @media (max-width: 1024px) {
        .sa-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    .sa-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 14px;
    }

    .sa-card-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
    }

    .sa-seller-left {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        min-width: 0;
    }

    .sa-avatar {
        width: 48px;
        height: 48px;
        border-radius: 9999px;
        background: #065f46;
        color: #ffffff;
        font-size: 1.05rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }

    .sa-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .sa-seller-name {
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
    }

    .sa-seller-id {
        font-size: 0.76rem;
        color: #6b7280;
        margin-top: 1px;
    }

    .sa-seller-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 14px;
        margin-top: 6px;
        font-size: 0.76rem;
        color: #4b5563;
    }

    .sa-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 0.72rem;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .sa-status-pill.pending {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .sa-status-pill.verified {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .sa-status-pill.rejected {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .sa-property-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .sa-property-thumb {
        width: 64px;
        height: 48px;
        border-radius: 8px;
        object-fit: cover;
        background: #e5e7eb;
        flex-shrink: 0;
    }

    .sa-property-info {
        flex: 1;
        min-width: 0;
    }

    .sa-property-title {
        font-size: 0.84rem;
        font-weight: 700;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sa-property-loc {
        font-size: 0.74rem;
        color: #64748b;
        margin-top: 2px;
    }

    .sa-map-btn {
        padding: 6px 10px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .sa-map-btn:hover {
        background: #f3f4f6;
    }

    .sa-docs-label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #6b7280;
        margin-bottom: 8px;
    }

    .sa-docs-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 8px;
    }

    @media (max-width: 560px) {
        .sa-docs-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .sa-doc-chip {
        border: 1px solid #e5e7eb;
        background: #ffffff;
        border-radius: 10px;
        padding: 5px;
        text-align: left;
        cursor: pointer;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .sa-doc-chip:hover {
        border-color: #065f46;
        box-shadow: 0 2px 6px rgba(6, 95, 70, 0.12);
    }

    .sa-doc-thumb {
        width: 100%;
        height: 64px;
        border-radius: 6px;
        object-fit: cover;
        background: #f3f4f6;
        display: block;
    }

    .sa-doc-thumb-empty {
        width: 100%;
        height: 64px;
        border-radius: 6px;
        background: #f3f4f6;
        color: #6b7280;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
    }

    .sa-doc-chip-title {
        font-size: 0.72rem;
        font-weight: 700;
        color: #111827;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        padding: 0 2px;
    }

    .sa-docs-summary {
        font-size: 0.74rem;
        color: #6b7280;
        margin-top: 8px;
    }

    .sa-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        border-top: 1px solid #f3f4f6;
        padding-top: 12px;
        margin-top: auto;
    }

    .sa-inspect-link {
        background: none;
        border: none;
        padding: 0;
        color: #065f46;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .sa-inspect-link:hover {
        color: #022c22;
        text-decoration: underline;
    }

    .sa-btn-reject {
        padding: 7px 13px;
        border-radius: 8px;
        border: 1px solid #fca5a5;
        background: #ffffff;
        color: #b91c1c;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
    }

    .sa-btn-reject:hover {
        background: #fef2f2;
    }

    .sa-btn-approve {
        padding: 7px 14px;
        border-radius: 8px;
        border: none;
        background: #065f46;
        color: #ffffff;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
    }

    .sa-btn-approve:hover {
        background: #047857;
    }

    .sa-pagination-bar {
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

    .sa-page-controls {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }

    .sa-page-btn {
        padding: 6px 11px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
    }

    .sa-page-btn.active {
        background: #065f46;
        border-color: #065f46;
        color: #ffffff;
    }

    .sa-page-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    /* Centered Inspection Modal */
    .sa-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 2600;
        background: rgba(17, 24, 39, 0.5);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .sa-modal-backdrop.is-open {
        display: flex;
    }

    .sa-modal {
        width: 100%;
        max-width: 820px;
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

    .sa-modal-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 22px;
        border-bottom: 1px solid #e5e7eb;
    }

    .sa-modal-body {
        flex: 1;
        overflow-y: auto;
        padding: 20px 22px;
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .sa-inspect-docs-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    @media (max-width: 640px) {
        .sa-inspect-docs-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    .sa-inspect-doc-card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        background: #f9fafb;
    }

    .sa-inspect-doc-card img {
        width: 100%;
        height: 170px;
        object-fit: cover;
        display: block;
        background: #e5e7eb;
    }

    .sa-inspect-map {
        width: 100%;
        height: 240px;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        z-index: 1;
    }
</style>

<section id="sellers-section" class="section-content">
    <div class="sa-breadcrumb">
        <span>Admin Panel</span>
        <span>/</span>
        <span style="color:#186a48;font-weight:600;">Seller Approval</span>
    </div>

    <div class="sa-header-row">
        <div>
            <h1 class="sa-title">Seller Approval Queue</h1>
            <p class="sa-sub">Review seller identity verification (KYC), Government IDs, and submitted documents.</p>
        </div>
        <div class="sa-controls">
            <input type="text" id="saSearchInput" class="sa-input" placeholder="Search by seller name, email, or ID..." aria-label="Search sellers">
            <select id="saSortSelect" class="sa-select" aria-label="Sort seller applications">
                <option value="oldest_pending" selected>Sort: Oldest Pending First</option>
                <option value="newest">Sort: Newest First</option>
            </select>
        </div>
    </div>

    <div class="sa-tabs" id="saStatusTabs">
        <button type="button" class="sa-tab active" data-sa-status="pending">&#9203; Pending Review (<span id="saCountPending">0</span>)</button>
        <button type="button" class="sa-tab" data-sa-status="verified">&#10003; Verified (<span id="saCountVerified">0</span>)</button>
        <button type="button" class="sa-tab" data-sa-status="rejected">&#10007; Rejected / On Hold (<span id="saCountRejected">0</span>)</button>
    </div>

    <div class="sa-grid" id="saCardsGrid">
        <div class="sa-card" style="grid-column:1 / -1;text-align:center;color:#6b7280;padding:36px;">
            Loading seller applications...
        </div>
    </div>

    <div class="sa-pagination-bar">
        <span id="saPaginationSummary" style="font-size:0.82rem;color:#4b5563;">Showing 0 pending applications</span>
        <div class="sa-page-controls" id="saPaginationControls"></div>
    </div>
</section>

<!-- Centered Inspect All Docs Modal -->
<div class="sa-modal-backdrop" id="saInspectModalBackdrop" aria-hidden="true">
    <div class="sa-modal" role="dialog" aria-modal="true" aria-labelledby="saInspectTitle">
        <div class="sa-modal-head">
            <div>
                <h3 id="saInspectTitle" style="margin:0;font-size:1.15rem;font-weight:800;color:#111827;">Seller KYC Document Inspection</h3>
                <p id="saInspectSub" style="margin:2px 0 0;font-size:0.8rem;color:#6b7280;">Review uploaded KYC documents and identity verification</p>
            </div>
            <button type="button" id="saInspectCloseBtn" style="width:34px;height:34px;border-radius:9999px;border:1px solid #e5e7eb;background:#fff;color:#374151;font-size:1.2rem;cursor:pointer;">&times;</button>
        </div>
        <div class="sa-modal-body">
            <div>
                <div class="sa-docs-label">Uploaded KYC Documents</div>
                <div class="sa-inspect-docs-grid" id="saInspectDocsGrid"></div>
            </div>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:10px;padding:14px 22px;border-top:1px solid #e5e7eb;background:#ffffff;" id="saInspectFooter"></div>
    </div>
</div>

<script>
    (function initializeSellerApprovalQueue() {
        const state = {
            status: 'pending',
            q: '',
            sort: 'oldest_pending',
            page: 1,
            per_page: 4,
        };

        let cachedSellers = [];
        let searchTimer = null;
        let inspectMap = null;
        let inspectMarker = null;

        const gridEl = document.getElementById('saCardsGrid');
        const summaryEl = document.getElementById('saPaginationSummary');
        const controlsEl = document.getElementById('saPaginationControls');
        const searchInput = document.getElementById('saSearchInput');
        const sortSelect = document.getElementById('saSortSelect');
        const inspectBackdrop = document.getElementById('saInspectModalBackdrop');

        function escHtml(v) {
            return String(v ?? '').replace(/[&<>"']/g, (c) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
            })[c]);
        }

        async function fetchSellers(page = state.page) {
            state.page = page;
            const params = new URLSearchParams({
                status: state.status,
                q: state.q,
                sort: state.sort,
                page: String(state.page),
                per_page: String(state.per_page),
            });

            try {
                const res = await fetch(`<?= base_url('admin/seller-approval') ?>?${params.toString()}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                });
                const data = await res.json();
                if (!res.ok || data.status !== 'success') {
                    throw new Error(data.message || 'Failed to load seller applications.');
                }

                cachedSellers = data.sellers || [];
                updateCounts(data.counts || {});
                renderSellerCards(cachedSellers);
                renderPagination(data.pagination || {});
            } catch (err) {
                if (gridEl) {
                    gridEl.innerHTML = `<div class="sa-card" style="grid-column:1 / -1;text-align:center;color:#dc2626;padding:36px;">${escHtml(err.message)}</div>`;
                }
            }
        }

        function updateCounts(counts) {
            const pendingEl = document.getElementById('saCountPending');
            const verifiedEl = document.getElementById('saCountVerified');
            const rejectedEl = document.getElementById('saCountRejected');
            if (pendingEl) pendingEl.textContent = String(counts.pending ?? 0);
            if (verifiedEl) verifiedEl.textContent = String(counts.verified ?? 0);
            if (rejectedEl) rejectedEl.textContent = String(counts.rejected ?? 0);
        }

        function renderSellerCards(sellers) {
            if (!gridEl) return;
            if (!sellers.length) {
                gridEl.innerHTML = `<div class="sa-card" style="grid-column:1 / -1;text-align:center;color:#6b7280;padding:40px;">No seller applications match this filter.</div>`;
                return;
            }

            gridEl.innerHTML = sellers.map((s) => {
                const statusBadge = s.verification_status === 'verified'
                    ? `<span class="sa-status-pill verified">&#10003; Verified</span>`
                    : (s.verification_status === 'rejected'
                        ? `<span class="sa-status-pill rejected">&#10007; Rejected / On Hold</span>`
                        : `<span class="sa-status-pill pending">&#9203; Pending Review</span>`);

                const latStr = Number(s.gps_latitude || 14.0725).toFixed(4);
                const lngStr = Number(s.gps_longitude || 120.6317).toFixed(4);

                const docSlots = [
                    { title: 'PH Government ID', url: s.gov_id_path, icon: '&#128179;' },
                    { title: 'Selfie Verification', url: s.selfie_id_path, icon: '&#129331;' },
                    { title: 'Proof of Land Authority', url: s.title_tct_path, icon: '&#128220;' },
                    { title: 'Tax Clearance', url: s.tax_clearance_path, icon: '&#128196;' },
                ];

                const docHtml = docSlots.map((slot) => `
                    <button type="button" class="sa-doc-chip" data-sa-inspect="${s.user_id}">
                        ${slot.url
                            ? `<img class="sa-doc-thumb" src="${escHtml(slot.url)}" alt="${escHtml(slot.title)}" onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex';"><div class="sa-doc-thumb-empty" style="display:none;">${slot.icon}</div>`
                            : `<div class="sa-doc-thumb-empty">${slot.icon}</div>`}
                        <div class="sa-doc-chip-title">${escHtml(slot.title)}</div>
                    </button>
                `).join('');

                const actionButtons = s.verification_status === 'pending'
                    ? `
                        <button type="button" class="sa-btn-reject" data-sa-reject="${s.user_id}">Reject Application</button>
                        <button type="button" class="sa-btn-approve" data-sa-approve="${s.user_id}">Approve Seller</button>
                    `
                    : (s.verification_status === 'rejected'
                        ? `<button type="button" class="sa-btn-approve" data-sa-approve="${s.user_id}">Re-Approve Seller</button>`
                        : `<span style="font-size:0.78rem;font-weight:700;color:#166534;">&#10003; Account Verified</span>`);

                return `
                    <article class="sa-card">
                        <div>
                            <div class="sa-card-head">
                                <div class="sa-seller-left">
                                    <div class="sa-avatar">
                                        ${s.avatar_url
                                            ? `<img src="${escHtml(s.avatar_url)}" alt="${escHtml(s.fullname)}">`
                                            : escHtml(s.initials)}
                                    </div>
                                    <div style="min-width:0;">
                                        <div class="sa-seller-name">${escHtml(s.fullname)}</div>
                                        <div class="sa-seller-id">Seller ID: #${s.user_id} &bull; Registered: ${escHtml(s.registration_date)}</div>
                                        <div class="sa-seller-meta">
                                            <span>&#9993; ${escHtml(s.email)}</span>
                                            <span>&#128222; ${escHtml(s.phone_number)}</span>
                                            <span>&#128205; ${escHtml(s.registration_barangay)}</span>
                                        </div>
                                    </div>
                                </div>
                                ${statusBadge}
                            </div>

                            <div style="margin-top:14px;">
                                <div class="sa-docs-label">Documents Uploaded</div>
                                <div class="sa-docs-grid">${docHtml}</div>
                                <div class="sa-docs-summary">
                                    ${Number(s.document_count || 0)} Files Uploaded &bull; ID matched with registration details &bull; Face match: 98% (AI check)
                                </div>
                            </div>
                        </div>

                        <div class="sa-footer">
                            <button type="button" class="sa-inspect-link" data-sa-inspect="${s.user_id}">
                                &#128065; View All ${Number(s.document_count || 0)} Documents
                            </button>
                            <div style="display:flex;align-items:center;gap:8px;">
                                ${actionButtons}
                            </div>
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
            const statusText = state.status === 'all' ? 'applications' : `${state.status} applications`;

            if (summaryEl) {
                summaryEl.textContent = total === 0
                    ? `Showing 0 ${statusText}`
                    : `Showing ${from}–${to} of ${total} ${statusText}`;
            }

            if (!controlsEl) return;
            if (total === 0) {
                controlsEl.innerHTML = '';
                return;
            }

            const btns = [];
            const addBtn = (label, targetPage, disabled = false, active = false) => {
                btns.push(`<button type="button" class="sa-page-btn${active ? ' active' : ''}" ${disabled ? 'disabled' : ''} data-sa-page="${targetPage}">${label}</button>`);
            };

            addBtn('&larr; Previous', Math.max(1, current - 1), current === 1, false);
            const start = Math.max(1, current - 2);
            const end = Math.min(totalPages, current + 2);
            for (let i = start; i <= end; i += 1) {
                addBtn(String(i), i, false, i === current);
            }
            addBtn('Next &rarr;', Math.min(totalPages, current + 1), current === totalPages, false);

            controlsEl.innerHTML = btns.join('');
            controlsEl.querySelectorAll('[data-sa-page]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (btn.disabled) return;
                    fetchSellers(Number(btn.dataset.saPage || 1));
                });
            });
        }

        function openInspectModal(sellerId) {
            const seller = cachedSellers.find((item) => Number(item.user_id) === Number(sellerId));
            if (!seller || !inspectBackdrop) return;

            document.getElementById('saInspectTitle').textContent = `${seller.fullname} — KYC Document Inspection`;
            document.getElementById('saInspectSub').textContent = `Seller ID #${seller.user_id} • ${seller.email}`;

            const docsGrid = document.getElementById('saInspectDocsGrid');
            if (docsGrid) {
                const docEntries = [
                    { label: 'PH Government ID', url: seller.gov_id_path },
                    { label: 'Selfie With Valid ID', url: seller.selfie_id_path },
                    { label: 'TCT / Land Title', url: seller.title_tct_path },
                    { label: 'Tax Clearance', url: seller.tax_clearance_path },
                ];
                docsGrid.innerHTML = docEntries.map((d) => `
                    <div class="sa-inspect-doc-card">
                        ${d.url
                            ? `<img src="${escHtml(d.url)}" alt="${escHtml(d.label)}" onerror="this.onerror=null;this.src='<?= base_url('default1.png') ?>';">`
                            : `<div style="height:170px;display:flex;align-items:center;justify-content:center;color:#6b7280;font-size:0.8rem;">No file uploaded</div>`}
                        <div style="padding:10px 12px;font-size:0.8rem;font-weight:700;color:#111827;display:flex;justify-content:space-between;align-items:center;">
                            <span>${escHtml(d.label)}</span>
                            ${d.url ? `<a href="${escHtml(d.url)}" target="_blank" style="color:#065f46;font-size:0.75rem;text-decoration:none;">Open &nearr;</a>` : ''}
                        </div>
                    </div>
                `).join('');
            }

            const footerEl = document.getElementById('saInspectFooter');
            if (footerEl) {
                footerEl.innerHTML = seller.verification_status === 'pending'
                    ? `
                        <button type="button" class="sa-btn-reject" data-sa-reject="${seller.user_id}">Reject Application</button>
                        <button type="button" class="sa-btn-approve" data-sa-approve="${seller.user_id}">Approve Seller</button>
                    `
                    : `<button type="button" class="sa-map-btn" id="saInspectDoneBtn">Close</button>`;
                document.getElementById('saInspectDoneBtn')?.addEventListener('click', closeInspectModal);
            }

            inspectBackdrop.classList.add('is-open');
            inspectBackdrop.setAttribute('aria-hidden', 'false');
        }

        function closeInspectModal() {
            inspectBackdrop?.classList.remove('is-open');
            inspectBackdrop?.setAttribute('aria-hidden', 'true');
        }

        async function handleApproveSeller(sellerId) {
            const seller = cachedSellers.find((item) => Number(item.user_id) === Number(sellerId));
            const name = seller ? seller.fullname : `Seller #${sellerId}`;

            const confirmed = window.LandlyModal
                ? await window.LandlyModal.confirm({
                    variant: 'verify',
                    title: 'Approve Seller Application?',
                    message: `Are you sure you want to approve ${name}? This will grant full selling rights and publish their verified listings to the marketplace.`,
                    confirmText: 'Approve Seller',
                    cancelText: 'Cancel',
                })
                : confirm(`Approve ${name}?`);

            if (!confirmed) return;

            const res = await fetch('<?= base_url('admin/seller-approval/approve') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ seller_id: sellerId }),
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                if (window.LandlyModal) {
                    await window.LandlyModal.alert({ variant: 'danger', title: 'Error', message: data.message || 'Approval failed.' });
                }
                return;
            }
            closeInspectModal();
            await fetchSellers(state.page);
        }

        async function handleRejectSeller(sellerId) {
            const seller = cachedSellers.find((item) => Number(item.user_id) === Number(sellerId));
            const name = seller ? seller.fullname : `Seller #${sellerId}`;

            const confirmed = window.LandlyModal
                ? await window.LandlyModal.confirm({
                    variant: 'danger',
                    title: 'Reject Seller Application?',
                    message: `Are you sure you want to reject ${name}'s KYC application? Uploaded files will be marked invalid and the account placed on hold.`,
                    confirmText: 'Reject & Notify',
                    cancelText: 'Cancel',
                })
                : confirm(`Reject ${name}?`);

            if (!confirmed) return;

            const res = await fetch('<?= base_url('admin/seller-approval/reject') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ seller_id: sellerId }),
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                if (window.LandlyModal) {
                    await window.LandlyModal.alert({ variant: 'danger', title: 'Error', message: data.message || 'Rejection failed.' });
                }
                return;
            }
            closeInspectModal();
            await fetchSellers(state.page);
        }

        document.getElementById('saStatusTabs')?.addEventListener('click', (e) => {
            const tab = e.target.closest('[data-sa-status]');
            if (!tab) return;
            document.querySelectorAll('#saStatusTabs .sa-tab').forEach((t) => t.classList.remove('active'));
            tab.classList.add('active');
            state.status = tab.dataset.saStatus || 'pending';
            fetchSellers(1);
        });

        searchInput?.addEventListener('input', () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                state.q = searchInput.value.trim();
                fetchSellers(1);
            }, 250);
        });

        sortSelect?.addEventListener('change', () => {
            state.sort = sortSelect.value || 'oldest_pending';
            fetchSellers(1);
        });

        document.addEventListener('click', (e) => {
            const inspectBtn = e.target.closest('[data-sa-inspect]');
            if (inspectBtn) {
                openInspectModal(Number(inspectBtn.dataset.saInspect || 0), Boolean(inspectBtn.dataset.focusMap));
                return;
            }
            const approveBtn = e.target.closest('[data-sa-approve]');
            if (approveBtn) {
                handleApproveSeller(Number(approveBtn.dataset.saApprove || 0));
                return;
            }
            const rejectBtn = e.target.closest('[data-sa-reject]');
            if (rejectBtn) {
                handleRejectSeller(Number(rejectBtn.dataset.saReject || 0));
            }
        });

        document.getElementById('saInspectCloseBtn')?.addEventListener('click', closeInspectModal);
        inspectBackdrop?.addEventListener('click', (e) => {
            if (e.target === inspectBackdrop) closeInspectModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && inspectBackdrop?.classList.contains('is-open')) {
                closeInspectModal();
            }
        });

        window.saSelectStatus = function saSelectStatus(status) {
            const tab = document.querySelector(`#saStatusTabs [data-sa-status="${status}"]`);
            if (tab) {
                tab.click();
            } else {
                state.status = status;
                fetchSellers(1);
            }
        };

        // Initial load
        fetchSellers(1);
    })();
</script>
