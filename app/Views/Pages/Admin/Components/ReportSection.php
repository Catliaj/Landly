<style>
    .ar-breadcrumb {
        font-size: 0.78rem;
        font-weight: 500;
        color: #6b7280;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .ar-header-row {
        margin-bottom: 18px;
    }

    .ar-title {
        margin: 0;
        font-size: 1.75rem;
        font-weight: 800;
        color: #14532d;
        line-height: 1.2;
    }

    .ar-sub {
        margin: 4px 0 0;
        font-size: 0.9rem;
        color: #6b7280;
    }

    .ar-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 16px;
    }

    .ar-tab {
        padding: 8px 14px;
        border-radius: 10px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
    }

    .ar-tab.active {
        background: #14532d;
        border-color: #14532d;
        color: #ffffff;
    }

    .ar-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    }

    .ar-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        padding: 12px 14px;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        margin-bottom: 16px;
    }

    .ar-select,
    .ar-input {
        padding: 8px 12px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #111827;
        font-size: 0.84rem;
    }

    .ar-input {
        flex: 1;
        min-width: 200px;
    }

    .ar-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .ar-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 880px;
    }

    .ar-table th {
        text-align: left;
        padding: 11px 12px;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #6b7280;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
    }

    .ar-table td {
        padding: 12px;
        font-size: 0.84rem;
        color: #1f2937;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
    }

    .ar-table tr:hover td {
        background: #f9fafb;
    }

    .ar-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 9999px;
        font-size: 0.72rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .ar-pill.amber { background: #fef3c7; color: #92400e; }
    .ar-pill.blue { background: #dbeafe; color: #1d4ed8; }
    .ar-pill.purple { background: #f3e8ff; color: #7e22ce; }
    .ar-pill.rose { background: #ffe4e6; color: #be123c; }
    .ar-pill.gray { background: #f3f4f6; color: #4b5563; }

    .ar-pill.status-pending { background: #fef3c7; color: #92400e; }
    .ar-pill.status-reviewed { background: #dcfce7; color: #166534; }
    .ar-pill.status-action_taken { background: #ccfbf1; color: #0f766e; }
    .ar-pill.status-dismissed { background: #f3f4f6; color: #4b5563; }

    .ar-actions-cell {
        position: relative;
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .ar-btn-investigate {
        padding: 6px 12px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #1f2937;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        width: auto !important;
        flex: 0 0 auto !important;
    }

    .ar-btn-investigate:hover {
        background: #f9fafb;
        border-color: #9ca3af;
    }

    .ar-btn-dots {
        padding: 6px 9px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        width: auto !important;
        flex: 0 0 auto !important;
    }

    .ar-menu-dropdown {
        position: absolute;
        right: 0;
        top: calc(100% + 4px);
        z-index: 50;
        min-width: 170px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.14);
        padding: 4px;
        display: none;
    }

    .ar-menu-dropdown.is-open {
        display: block;
    }

    .ar-menu-item {
        width: 100%;
        text-align: left;
        padding: 8px 10px;
        border: none;
        background: transparent;
        border-radius: 7px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #374151;
        cursor: pointer;
        display: block;
    }

    .ar-menu-item:hover { background: #f3f4f6; }
    .ar-menu-item.danger { color: #dc2626; }

    .ar-pagination-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid #f3f4f6;
    }

    .ar-page-controls {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }

    .ar-page-btn {
        padding: 6px 11px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
    }

    .ar-page-btn.active {
        background: #065f46;
        border-color: #065f46;
        color: #ffffff;
    }

    .ar-page-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    /* Centered Investigate Report Modal */
    .ar-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 2700;
        background: rgba(17, 24, 39, 0.52);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .ar-modal-backdrop.is-open {
        display: flex;
    }

    .ar-modal {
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

    .ar-modal-head {
        padding: 16px 24px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
    }

    .ar-modal-body {
        flex: 1;
        overflow-y: auto;
        padding: 22px 24px;
        display: grid;
        grid-template-columns: repeat(12, minmax(0, 1fr));
        gap: 22px;
    }

    .ar-col-6 {
        grid-column: span 6 / span 6;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    @media (max-width: 980px) {
        .ar-col-6 {
            grid-column: span 12 / span 12;
        }
    }

    .ar-evidence-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .ar-evidence-card {
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
        background: #f9fafb;
    }

    .ar-evidence-card img {
        width: 100%;
        height: 145px;
        object-fit: cover;
        display: block;
    }

    .ar-radio-card {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        cursor: pointer;
    }

    .ar-radio-card:hover {
        border-color: #065f46;
        background: #f0fdf4;
    }

    .ar-radio-card input {
        margin-top: 3px;
        accent-color: #065f46;
    }

    .ar-modal-footer {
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

<section id="reports-section" class="section-content">
    <div class="ar-breadcrumb">
        <span>Admin Panel</span>
        <span>/</span>
        <span style="color:#186a48;font-weight:600;">Reports &amp; Disputes</span>
    </div>

    <div class="ar-header-row">
        <h1 class="ar-title">Reports &amp; Disputes Management</h1>
        <p class="ar-sub">Investigate flagged listings, fake agent reports, and chat misconduct across Nasugbu.</p>
    </div>

    <div class="ar-tabs" id="arStatusTabs">
        <button type="button" class="ar-tab active" data-ar-status="all">All Reports (<span id="arCountAll">0</span>)</button>
        <button type="button" class="ar-tab" data-ar-status="pending">Pending Review (<span id="arCountPending">0</span>)</button>
        <button type="button" class="ar-tab" data-ar-status="reviewed">Reviewed (<span id="arCountReviewed">0</span>)</button>
        <button type="button" class="ar-tab" data-ar-status="action_taken">Action Taken (<span id="arCountAction">0</span>)</button>
        <button type="button" class="ar-tab" data-ar-status="dismissed">Dismissed (<span id="arCountDismissed">0</span>)</button>
    </div>

    <div class="ar-card">
        <div class="ar-toolbar">
            <select id="arTargetTypeSelect" class="ar-select" aria-label="Filter by Target Type">
                <option value="all">Target: All Types</option>
                <option value="listing">Target: Listing</option>
                <option value="message">Target: Chat / Message</option>
                <option value="user">Target: User</option>
            </select>

            <select id="arReasonSelect" class="ar-select" aria-label="Filter by Category">
                <option value="all">Category: All Reasons</option>
                <option value="misleading_photos">Misleading Photos</option>
                <option value="incorrect_location">Incorrect Location</option>
                <option value="spam">Spam / Fake Agent</option>
                <option value="inappropriate_message">Inappropriate Message</option>
                <option value="other">Other</option>
            </select>

            <input type="text" id="arSearchInput" class="ar-input" placeholder="Search by report ID, target title, or user..." aria-label="Search reports">

            <button type="button" id="arResetFiltersBtn" class="ar-btn-investigate">Reset Filters</button>
        </div>

        <div class="ar-table-wrap">
            <table class="ar-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Reported Target</th>
                        <th>Category</th>
                        <th>Reported By</th>
                        <th>Against</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="arTableBody">
                    <tr><td colspan="8" style="text-align:center;padding:32px;color:#6b7280;">Loading reports...</td></tr>
                </tbody>
            </table>
        </div>

        <div class="ar-pagination-bar">
            <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                <span id="arPaginationSummary" style="font-size:0.82rem;color:#4b5563;">Showing 0 reports</span>
                <select id="arPerPageSelect" class="ar-select" aria-label="Reports per page">
                    <option value="10" selected>10 / page</option>
                    <option value="25">25 / page</option>
                    <option value="50">50 / page</option>
                </select>
            </div>
            <div class="ar-page-controls" id="arPaginationControls"></div>
        </div>
    </div>
</section>

<!-- Centered Investigate Report Modal -->
<div class="ar-modal-backdrop" id="arInvestigateBackdrop" aria-hidden="true">
    <div class="ar-modal" role="dialog" aria-modal="true" aria-labelledby="arInvestigateTitle">
        <div class="ar-modal-head">
            <div>
                <div class="ar-breadcrumb" style="margin-bottom:4px;">
                    <span>Admin Panel</span><span>/</span><span>Reports &amp; Disputes</span><span>/</span><span id="arInvestigateCrumb" style="color:#186a48;font-weight:600;">Investigate Report</span>
                </div>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                    <h3 id="arInvestigateTitle" style="margin:0;font-size:1.25rem;font-weight:800;color:#111827;">Report</h3>
                    <span id="arInvestigateStatusBadge" class="ar-pill status-pending">Pending Review</span>
                </div>
                <p id="arInvestigateSub" style="margin:4px 0 0;font-size:0.82rem;color:#6b7280;">Flagged by --</p>
            </div>
            <button type="button" id="arInvestigateCloseBtn" style="width:34px;height:34px;border-radius:9999px;border:1px solid #e5e7eb;background:#fff;color:#374151;font-size:1.2rem;cursor:pointer;">&times;</button>
        </div>

        <div class="ar-modal-body">
            <!-- Left Column: Reporter Complaint & Side-by-Side Evidence -->
            <div class="ar-col-6">
                <div style="font-size:0.95rem;font-weight:800;color:#111827;">Reporter &amp; Complaint</div>
                <div style="display:grid;grid-template-columns:1fr;gap:8px;font-size:0.82rem;">
                    <div>
                        <div style="font-size:0.72rem;font-weight:700;color:#6b7280;text-transform:uppercase;">Reporter</div>
                        <div id="arInvReporter" style="font-weight:600;color:#111827;">--</div>
                    </div>
                    <div>
                        <div style="font-size:0.72rem;font-weight:700;color:#6b7280;text-transform:uppercase;">Date Submitted</div>
                        <div id="arInvDate" style="font-weight:600;color:#111827;">--</div>
                    </div>
                    <div>
                        <div style="font-size:0.72rem;font-weight:700;color:#6b7280;text-transform:uppercase;">Complaint Details</div>
                        <p id="arInvDetails" style="margin:4px 0 0;color:#374151;line-height:1.5;">--</p>
                    </div>
                </div>

                <div style="font-size:0.95rem;font-weight:800;color:#111827;margin-top:4px;">Attached Evidence (Buyer Photo vs. Listing Photo)</div>
                <div class="ar-evidence-grid" id="arInvEvidenceGrid"></div>
                <div id="arInvTranscriptBox" style="display:none;padding:12px;border-radius:10px;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-size:0.82rem;"></div>
                <button type="button" id="arExpandEvidenceBtn" style="background:none;border:none;padding:0;color:#065f46;font-size:0.8rem;font-weight:700;cursor:pointer;text-align:left;">&#128269; Expand Evidence Photos</button>
            </div>

            <!-- Right Column: Flagged Target & Moderation Decision -->
            <div class="ar-col-6">
                <div style="font-size:0.95rem;font-weight:800;color:#111827;">Flagged Listing &amp; Seller History</div>
                <div style="padding:12px;border:1px solid #e5e7eb;border-radius:12px;background:#f9fafb;display:flex;flex-direction:column;gap:8px;">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <img id="arInvTargetCover" src="<?= base_url('default1.png') ?>" alt="Target" style="width:64px;height:52px;border-radius:8px;object-fit:cover;background:#e5e7eb;">
                        <div>
                            <div id="arInvTargetTitle" style="font-size:0.9rem;font-weight:700;color:#111827;">--</div>
                            <div id="arInvTargetLoc" style="font-size:0.78rem;color:#6b7280;">Brgy. Balaytigue, Nasugbu</div>
                        </div>
                    </div>
                    <div id="arInvSellerMeta" style="font-size:0.8rem;color:#374151;">Seller: --</div>
                    <div id="arInvHistoryMeta" style="font-size:0.78rem;color:#4b5563;">Prior Violations: 0 &bull; Account Age: N/A</div>
                    <a id="arInvOriginalLink" href="#" target="_blank" style="font-size:0.78rem;font-weight:700;color:#065f46;text-decoration:none;">&#128279; View Original Listing Details</a>
                </div>

                <div style="font-size:0.95rem;font-weight:800;color:#111827;margin-top:4px;">Moderation Action (Select Resolution)</div>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    <label class="ar-radio-card">
                        <input type="radio" name="arResolutionAction" value="suspend_listing" checked>
                        <div>
                            <div style="font-size:0.84rem;font-weight:700;color:#111827;">Suspend / Remove Listing</div>
                            <div style="font-size:0.74rem;color:#6b7280;">Unpublish listing and require seller to re-submit accurate photos</div>
                        </div>
                    </label>
                    <label class="ar-radio-card">
                        <input type="radio" name="arResolutionAction" value="issue_warning">
                        <div>
                            <div style="font-size:0.84rem;font-weight:700;color:#111827;">Issue Warning &amp; Force Edit</div>
                            <div style="font-size:0.74rem;color:#6b7280;">Keep listing hidden until seller replaces images</div>
                        </div>
                    </label>
                    <label class="ar-radio-card">
                        <input type="radio" name="arResolutionAction" value="dismiss_report">
                        <div>
                            <div style="font-size:0.84rem;font-weight:700;color:#111827;">Dismiss Report</div>
                            <div style="font-size:0.74rem;color:#6b7280;">No violation found / false flag</div>
                        </div>
                    </label>
                    <label class="ar-radio-card">
                        <input type="radio" name="arResolutionAction" value="suspend_account">
                        <div>
                            <div style="font-size:0.84rem;font-weight:700;color:#111827;">Suspend Seller Account</div>
                            <div style="font-size:0.74rem;color:#6b7280;">Flagged for severe fraud / multiple offenses</div>
                        </div>
                    </label>
                </div>

                <div>
                    <label for="arInvNotes" style="display:block;font-size:0.76rem;font-weight:700;color:#4b5563;margin-bottom:4px;">Resolution Notes (Sent to &amp; Logged)</label>
                    <textarea id="arInvNotes" rows="2" class="ar-input" style="width:100%;min-width:0;" placeholder="Enter resolution decision and guidance for seller..."></textarea>
                </div>

                <label style="display:inline-flex;align-items:center;gap:8px;font-size:0.8rem;color:#374151;cursor:pointer;">
                    <input type="checkbox" id="arInvNotifyCheck" checked style="accent-color:#065f46;">
                    <span id="arInvNotifyLabel">Send official warning notification to seller</span>
                </label>
            </div>
        </div>

        <div class="ar-modal-footer">
            <span id="arInvFooterMeta" style="font-size:0.78rem;color:#6b7280;">Case Officer: Platform Admin</span>
            <div style="display:flex;align-items:center;gap:10px;">
                <button type="button" class="ar-btn-investigate" id="arInvCancelBtn">Cancel</button>
                <button type="button" id="arInvDismissBtn" style="padding:8px 14px;border-radius:8px;border:1px solid #fca5a5;background:#fff;color:#b91c1c;font-size:0.82rem;font-weight:600;cursor:pointer;">Dismiss Case</button>
                <button type="button" id="arInvApplyBtn" style="padding:8px 16px;border-radius:8px;border:none;background:#065f46;color:#fff;font-size:0.82rem;font-weight:600;cursor:pointer;">&#10003; Apply Action &amp; Resolve</button>
            </div>
        </div>
    </div>
</div>

<script>
    (function initializeAdminReportsManagement() {
        const state = {
            status: 'all',
            target_type: 'all',
            reason: 'all',
            q: '',
            page: 1,
            per_page: 10,
        };

        let cachedReports = [];
        let activeReport = null;
        let searchTimer = null;

        const tbody = document.getElementById('arTableBody');
        const summaryEl = document.getElementById('arPaginationSummary');
        const controlsEl = document.getElementById('arPaginationControls');
        const targetSelect = document.getElementById('arTargetTypeSelect');
        const reasonSelect = document.getElementById('arReasonSelect');
        const searchInput = document.getElementById('arSearchInput');
        const perPageSelect = document.getElementById('arPerPageSelect');
        const modalBackdrop = document.getElementById('arInvestigateBackdrop');

        function escHtml(v) {
            return String(v ?? '').replace(/[&<>"']/g, (c) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
            })[c]);
        }

        async function fetchReports(page = state.page) {
            state.page = page;
            const params = new URLSearchParams({
                status: state.status,
                target_type: state.target_type,
                reason: state.reason,
                q: state.q,
                page: String(state.page),
                per_page: String(state.per_page),
            });

            try {
                const res = await fetch(`<?= base_url('admin/reports') ?>?${params.toString()}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                });
                const data = await res.json();
                if (!res.ok || data.status !== 'success') {
                    throw new Error(data.message || 'Failed to load reports.');
                }

                cachedReports = data.reports || [];
                updateCounts(data.counts || {});
                renderReportsTable(cachedReports);
                renderPagination(data.pagination || {});
            } catch (err) {
                if (tbody) {
                    tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:28px;color:#dc2626;">${escHtml(err.message)}</td></tr>`;
                }
            }
        }

        function updateCounts(c) {
            const set = (id, val) => {
                const el = document.getElementById(id);
                if (el) el.textContent = String(val ?? 0);
            };
            set('arCountAll', c.all);
            set('arCountPending', c.pending);
            set('arCountReviewed', c.reviewed);
            set('arCountAction', c.action_taken);
            set('arCountDismissed', c.dismissed);
        }

        function renderReportsTable(reports) {
            if (!tbody) return;
            if (!reports.length) {
                tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:32px;color:#6b7280;">No reports match your filters.</td></tr>`;
                return;
            }

            tbody.innerHTML = reports.map((r) => `
                <tr>
                    <td style="font-weight:700;color:#6b7280;">#${r.report_id}</td>
                    <td>
                        <div style="font-weight:700;color:#111827;">${escHtml(r.target_title)}</div>
                        <div style="font-size:0.74rem;color:#6b7280;margin-top:2px;">${escHtml(r.target_snippet)}</div>
                    </td>
                    <td><span class="ar-pill ${escHtml(r.reason_tone)}">${escHtml(r.formatted_reason)}</span></td>
                    <td style="font-weight:600;color:#374151;">${escHtml(r.reported_by_name)}</td>
                    <td style="font-weight:600;color:#374151;">${escHtml(r.reported_against_name)}</td>
                    <td><span class="ar-pill status-${escHtml(r.status_key)}">${escHtml(r.status_label)}</span></td>
                    <td style="color:#4b5563;white-space:nowrap;">${escHtml(r.date_label)}</td>
                    <td class="ar-actions-cell">
                        <button type="button" class="ar-btn-investigate" data-ar-investigate="${r.report_id}">Investigate</button>
                        <button type="button" class="ar-btn-dots" data-ar-menu="${r.report_id}" aria-label="More actions">&bull;&bull;&bull;</button>
                        <div class="ar-menu-dropdown" id="arMenu-${r.report_id}">
                            <button type="button" class="ar-menu-item" data-ar-investigate="${r.report_id}">Investigate Details</button>
                            <button type="button" class="ar-menu-item" data-ar-quick-dismiss="${r.report_id}">Dismiss Case</button>
                            <button type="button" class="ar-menu-item danger" data-ar-quick-suspend="${r.report_id}">Suspend Target</button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function renderPagination(p) {
            const total = Number(p.total || 0);
            const from = Number(p.from || 0);
            const to = Number(p.to || 0);
            const current = Number(p.page || 1);
            const totalPages = Number(p.total_pages || 1);

            if (summaryEl) {
                summaryEl.textContent = total === 0 ? 'Showing 0 reports' : `Showing ${from}–${to} of ${total} reports`;
            }

            if (!controlsEl) return;
            if (total === 0) {
                controlsEl.innerHTML = '';
                return;
            }

            const btns = [];
            const addBtn = (text, target, disabled = false, active = false) => {
                btns.push(`<button type="button" class="ar-page-btn${active ? ' active' : ''}" ${disabled ? 'disabled' : ''} data-ar-page="${target}">${text}</button>`);
            };

            addBtn('&larr; Prev', Math.max(1, current - 1), current === 1, false);
            const start = Math.max(1, current - 2);
            const end = Math.min(totalPages, current + 2);
            for (let i = start; i <= end; i += 1) {
                addBtn(String(i), i, false, i === current);
            }
            addBtn('Next &rarr;', Math.min(totalPages, current + 1), current === totalPages, false);

            controlsEl.innerHTML = btns.join('');
            controlsEl.querySelectorAll('[data-ar-page]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (btn.disabled) return;
                    fetchReports(Number(btn.dataset.arPage || 1));
                });
            });
        }

        async function openInvestigateModal(reportId) {
            try {
                const res = await fetch(`<?= base_url('admin/reports/show') ?>/${reportId}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                });
                const data = await res.json();
                if (!res.ok || data.status !== 'success') {
                    throw new Error(data.message || 'Unable to load report details.');
                }

                const r = data.report;
                activeReport = r;

                document.getElementById('arInvestigateCrumb').textContent = `Investigate Report #${r.report_id}`;
                document.getElementById('arInvestigateTitle').textContent = `Report #${r.report_id}: ${r.formatted_reason}`;
                const badge = document.getElementById('arInvestigateStatusBadge');
                if (badge) {
                    badge.className = `ar-pill status-${r.status_key}`;
                    badge.textContent = r.status_label;
                }
                document.getElementById('arInvestigateSub').textContent = `Flagged by ${r.reported_by_name} on ${r.date_label} • Target: ${r.target_title} • Seller: ${r.reported_against_name}`;
                document.getElementById('arInvReporter').textContent = `${r.reported_by_name} (${r.reporter_verified ? 'Verified Buyer' : 'Buyer'} • ID #${r.reporter_id})`;
                document.getElementById('arInvDate').textContent = r.created_full_label;
                document.getElementById('arInvDetails').textContent = r.complaint_details;

                document.getElementById('arInvEvidenceGrid').innerHTML = `
                    <div class="ar-evidence-card">
                        <img src="${escHtml(r.listing_cover_photo)}" alt="Uploaded Listing Photo" onerror="this.onerror=null;this.src='<?= base_url('default1.png') ?>';">
                        <div style="padding:8px 10px;font-size:0.74rem;font-weight:600;color:#4b5563;">Uploaded Listing Photo</div>
                    </div>
                    <div class="ar-evidence-card">
                        <img src="${escHtml(r.evidence_url)}" alt="Evidence Submitted by Buyer" onerror="this.onerror=null;this.src='<?= base_url('default1.png') ?>';">
                        <div style="padding:8px 10px;font-size:0.74rem;font-weight:600;color:#4b5563;">${r.has_buyer_evidence ? 'Evidence Submitted by Buyer' : 'Flagged Listing Preview'}</div>
                    </div>
                `;

                const transcriptBox = document.getElementById('arInvTranscriptBox');
                if (transcriptBox) {
                    if (r.message_transcript) {
                        transcriptBox.style.display = 'block';
                        transcriptBox.innerHTML = `<strong>Reported Message:</strong> ${escHtml(r.message_transcript)}`;
                    } else {
                        transcriptBox.style.display = 'none';
                    }
                }

                document.getElementById('arInvTargetCover').src = r.listing_cover_photo;
                document.getElementById('arInvTargetTitle').textContent = r.listing_title || r.target_title;
                document.getElementById('arInvTargetLoc').textContent = `Brgy. ${r.barangay}, ${r.municipality}`;
                document.getElementById('arInvSellerMeta').textContent = `Seller: ${r.reported_against_name} (ID #${r.reported_user_id} • ${r.reported_user_verified ? 'Verified Seller' : 'Unverified'})`;
                document.getElementById('arInvHistoryMeta').textContent = `Prior Violations: ${r.prior_violations_count} previous offenses • Account Age: ${r.account_age}`;
                const origLink = document.getElementById('arInvOriginalLink');
                if (origLink) {
                    origLink.href = r.listing_id ? `<?= base_url('admin/listings') ?>/${r.listing_id}/view` : '#';
                    origLink.style.display = r.listing_id ? 'inline-block' : 'none';
                }

                document.getElementById('arInvNotes').value = r.admin_notes || '';
                document.getElementById('arInvNotifyLabel').textContent = `Send official warning notification to seller (${r.reported_against_name})`;
                document.getElementById('arInvFooterMeta').textContent = `Case Officer: Platform Admin • Assigned ${r.date_label}`;

                modalBackdrop?.classList.add('is-open');
                modalBackdrop?.setAttribute('aria-hidden', 'false');
            } catch (err) {
                if (window.LandlyModal) {
                    window.LandlyModal.alert({ variant: 'danger', title: 'Error', message: err.message });
                }
            }
        }

        function closeInvestigateModal() {
            modalBackdrop?.classList.remove('is-open');
            modalBackdrop?.setAttribute('aria-hidden', 'true');
            activeReport = null;
        }

        async function submitResolution(reportId, action, notes, notifySeller) {
            const actionLabels = {
                suspend_listing: { title: 'Suspend Listing & Resolve Report?', variant: 'danger', btn: 'Suspend & Resolve' },
                issue_warning: { title: 'Issue Warning & Hide Listing?', variant: 'warning', btn: 'Issue Warning' },
                dismiss_report: { title: 'Dismiss This Report?', variant: 'warning', btn: 'Dismiss Case' },
                suspend_account: { title: 'Suspend Seller Account?', variant: 'danger', btn: 'Suspend Account' },
            };
            const cfg = actionLabels[action] || { title: 'Apply Moderation Action?', variant: 'verify', btn: 'Apply Action' };

            const confirmed = window.LandlyModal
                ? await window.LandlyModal.confirm({
                    variant: cfg.variant,
                    title: cfg.title,
                    message: `Confirm applying "${cfg.btn}" to Report #${reportId}.`,
                    confirmText: cfg.btn,
                    cancelText: 'Cancel',
                })
                : confirm(cfg.title);

            if (!confirmed) return;

            const res = await fetch(`<?= base_url('admin/reports/resolve') ?>/${reportId}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({
                    resolution_action: action,
                    resolution_notes: notes,
                    notify_seller: notifySeller,
                }),
            });
            const data = await res.json();
            if (!res.ok || data.status !== 'success') {
                if (window.LandlyModal) {
                    await window.LandlyModal.alert({ variant: 'danger', title: 'Error', message: data.message || 'Unable to resolve report.' });
                }
                return;
            }
            closeInvestigateModal();
            await fetchReports(state.page);
        }

        document.getElementById('arStatusTabs')?.addEventListener('click', (e) => {
            const tab = e.target.closest('[data-ar-status]');
            if (!tab) return;
            document.querySelectorAll('#arStatusTabs .ar-tab').forEach((t) => t.classList.remove('active'));
            tab.classList.add('active');
            state.status = tab.dataset.arStatus || 'all';
            fetchReports(1);
        });

        targetSelect?.addEventListener('change', () => { state.target_type = targetSelect.value; fetchReports(1); });
        reasonSelect?.addEventListener('change', () => { state.reason = reasonSelect.value; fetchReports(1); });
        perPageSelect?.addEventListener('change', () => { state.per_page = Number(perPageSelect.value || 10); fetchReports(1); });
        searchInput?.addEventListener('input', () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                state.q = searchInput.value.trim();
                fetchReports(1);
            }, 250);
        });

        document.getElementById('arResetFiltersBtn')?.addEventListener('click', () => {
            state.target_type = 'all';
            state.reason = 'all';
            state.q = '';
            if (targetSelect) targetSelect.value = 'all';
            if (reasonSelect) reasonSelect.value = 'all';
            if (searchInput) searchInput.value = '';
            fetchReports(1);
        });

        tbody?.addEventListener('click', (e) => {
            const invBtn = e.target.closest('[data-ar-investigate]');
            if (invBtn) {
                document.querySelectorAll('.ar-menu-dropdown.is-open').forEach((m) => m.classList.remove('is-open'));
                openInvestigateModal(Number(invBtn.dataset.arInvestigate || 0));
                return;
            }
            const menuBtn = e.target.closest('[data-ar-menu]');
            if (menuBtn) {
                const menu = document.getElementById(`arMenu-${menuBtn.dataset.arMenu}`);
                document.querySelectorAll('.ar-menu-dropdown.is-open').forEach((m) => {
                    if (m !== menu) m.classList.remove('is-open');
                });
                menu?.classList.toggle('is-open');
                return;
            }
            const dismissBtn = e.target.closest('[data-ar-quick-dismiss]');
            if (dismissBtn) {
                document.querySelectorAll('.ar-menu-dropdown.is-open').forEach((m) => m.classList.remove('is-open'));
                submitResolution(Number(dismissBtn.dataset.arQuickDismiss || 0), 'dismiss_report', '', false);
                return;
            }
            const suspendBtn = e.target.closest('[data-ar-quick-suspend]');
            if (suspendBtn) {
                document.querySelectorAll('.ar-menu-dropdown.is-open').forEach((m) => m.classList.remove('is-open'));
                submitResolution(Number(suspendBtn.dataset.arQuickSuspend || 0), 'suspend_listing', '', true);
            }
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.ar-actions-cell')) {
                document.querySelectorAll('.ar-menu-dropdown.is-open').forEach((m) => m.classList.remove('is-open'));
            }
        });

        document.getElementById('arInvestigateCloseBtn')?.addEventListener('click', closeInvestigateModal);
        document.getElementById('arInvCancelBtn')?.addEventListener('click', closeInvestigateModal);
        modalBackdrop?.addEventListener('click', (e) => {
            if (e.target === modalBackdrop) closeInvestigateModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modalBackdrop?.classList.contains('is-open')) {
                closeInvestigateModal();
            }
        });

        document.getElementById('arExpandEvidenceBtn')?.addEventListener('click', () => {
            if (activeReport?.evidence_url) {
                window.open(activeReport.evidence_url, '_blank');
            }
        });

        document.getElementById('arInvDismissBtn')?.addEventListener('click', () => {
            if (!activeReport) return;
            const notes = document.getElementById('arInvNotes')?.value || '';
            submitResolution(activeReport.report_id, 'dismiss_report', notes, false);
        });

        document.getElementById('arInvApplyBtn')?.addEventListener('click', () => {
            if (!activeReport) return;
            const action = document.querySelector('input[name="arResolutionAction"]:checked')?.value || 'suspend_listing';
            const notes = document.getElementById('arInvNotes')?.value || '';
            const notify = Boolean(document.getElementById('arInvNotifyCheck')?.checked);
            submitResolution(activeReport.report_id, action, notes, notify);
        });

        fetchReports(1);
    })();
</script>
