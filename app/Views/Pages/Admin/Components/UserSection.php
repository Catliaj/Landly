<style>
    .um-breadcrumb {
        font-size: 0.78rem;
        font-weight: 500;
        color: #6b7280;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .um-header-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 20px;
    }

    .um-title {
        margin: 0;
        font-size: 1.75rem;
        font-weight: 800;
        color: #14532d;
        line-height: 1.2;
    }

    .um-sub {
        margin: 4px 0 0;
        font-size: 0.9rem;
        color: #6b7280;
    }

    .um-header-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .um-btn-outline {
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
    }

    .um-btn-outline:hover {
        background: #f9fafb;
        border-color: #9ca3af;
    }

    .um-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 10px;
        border: none;
        background: #065f46;
        color: #ffffff;
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
    }

    .um-btn-primary:hover {
        background: #047857;
    }

    .um-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    }

    .um-toolbar {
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

    .um-select,
    .um-input {
        padding: 8px 12px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #111827;
        font-size: 0.84rem;
    }

    .um-input {
        flex: 1;
        min-width: 190px;
    }

    .um-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .um-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 820px;
    }

    .um-table th {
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

    .um-table td {
        padding: 12px;
        font-size: 0.84rem;
        color: #1f2937;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
    }

    .um-row {
        cursor: pointer;
        transition: background-color 0.12s ease;
    }

    .um-row:hover {
        background: rgba(236, 253, 245, 0.55) !important;
    }

    .um-row.is-selected {
        background: #ecfdf5 !important;
    }

    .um-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 9999px;
        font-size: 0.72rem;
        font-weight: 700;
    }

    .um-pill-role {
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #e5e7eb;
    }

    .um-pill-role.seller {
        background: #eef2ff;
        color: #3730a3;
        border-color: #c7d2fe;
    }

    .um-pill-role.admin {
        background: #ecfdf5;
        color: #065f46;
        border-color: #a7f3d0;
    }

    .um-pill-active {
        background: #dcfce7;
        color: #166534;
    }

    .um-pill-inactive {
        background: #f3f4f6;
        color: #4b5563;
    }

    .um-pill-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .um-pill-unverified {
        background: #fee2e2;
        color: #991b1b;
    }

    .um-actions-cell {
        position: relative;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .um-row-btn {
        padding: 5px 10px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        font-size: 0.76rem;
        font-weight: 600;
        cursor: pointer;
    }

    .um-row-btn:hover {
        background: #f3f4f6;
        color: #111827;
    }

    .um-menu-dropdown {
        position: absolute;
        right: 0;
        top: calc(100% + 4px);
        z-index: 50;
        min-width: 165px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.14);
        padding: 4px;
        display: none;
    }

    .um-menu-dropdown.is-open {
        display: block;
    }

    .um-menu-item {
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

    .um-menu-item:hover:not(:disabled) {
        background: #f3f4f6;
    }

    .um-menu-item.danger {
        color: #dc2626;
    }

    .um-menu-item:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    .um-pagination-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid #f3f4f6;
    }

    .um-page-controls {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }

    .um-page-btn {
        padding: 6px 11px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
    }

    .um-page-btn.active {
        background: #065f46;
        border-color: #065f46;
        color: #ffffff;
    }

    .um-page-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    /* Slide-over User Detail Drawer */
    .um-drawer-backdrop {
        position: fixed;
        inset: 0;
        z-index: 2500;
        background: rgba(17, 24, 39, 0.48);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .um-drawer-backdrop.is-open {
        display: flex;
    }

    .um-drawer {
        width: 100%;
        max-width: 540px;
        max-height: 90vh;
        height: auto;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.28);
        display: flex;
        flex-direction: column;
        color: #111827;
    }

    .um-drawer-top {
        display: flex;
        justify-content: flex-end;
        padding: 14px 20px 0;
    }

    .um-drawer-close {
        width: 34px;
        height: 34px;
        border-radius: 9999px;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        color: #374151;
        font-size: 1.2rem;
        line-height: 1;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .um-drawer-close:hover {
        background: #f3f4f6;
    }

    .um-drawer-body {
        flex: 1;
        overflow-y: auto;
        padding: 6px 24px 24px;
    }

    .um-drawer-identity {
        text-align: center;
        padding-bottom: 18px;
        border-bottom: 1px solid #f3f4f6;
        margin-bottom: 18px;
    }

    .um-drawer-avatar-wrap {
        position: relative;
        width: 72px;
        height: 72px;
        margin: 0 auto 12px;
    }

    .um-drawer-avatar {
        width: 72px;
        height: 72px;
        border-radius: 9999px;
        background: #065f46;
        color: #ffffff;
        font-size: 1.35rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .um-drawer-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .um-drawer-avatar-badge {
        position: absolute;
        right: -2px;
        bottom: -2px;
        width: 24px;
        height: 24px;
        border-radius: 9999px;
        background: #ffffff;
        border: 1px solid #d1d5db;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #065f46;
        font-size: 0.72rem;
    }

    .um-drawer-meta-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px 16px;
        margin-bottom: 18px;
    }

    .um-meta-label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #6b7280;
        margin-bottom: 3px;
    }

    .um-meta-val {
        font-size: 0.88rem;
        font-weight: 600;
        color: #111827;
        word-break: break-word;
    }

    .um-activity-box {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 16px;
    }

    .um-activity-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        padding-bottom: 12px;
        border-bottom: 1px solid #e5e7eb;
        margin-bottom: 12px;
    }

    .um-drawer-footer {
        border-top: 1px solid #e5e7eb;
        padding: 14px 24px;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .um-btn-rose {
        padding: 8px 14px;
        border-radius: 10px;
        border: 1px solid #fecaca;
        background: #ffffff;
        color: #dc2626;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
    }

    .um-btn-rose:hover:not(:disabled) {
        background: #fef2f2;
    }

    .um-btn-rose:disabled,
    .um-btn-outline:disabled,
    .um-btn-primary:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }
</style>

<section id="users-section" class="section-content">
    <div class="um-breadcrumb">
        <span>Admin Panel</span>
        <span>/</span>
        <span style="color:#186a48;font-weight:600;">Users</span>
    </div>

    <div class="um-header-row">
        <div>
            <h1 class="um-title">Users Management</h1>
            <p class="um-sub">Platform governance, user verification, and account moderation.</p>
        </div>
        <div class="um-header-actions">
            <span class="um-btn-outline" style="cursor:default;">
                &#128197; Last 30 Days (<?= date('M j', strtotime('-30 days')) ?> &ndash; <?= date('M j, Y') ?>)
            </span>
            <button type="button" class="um-btn-outline" id="umToggleFilterBtn">&#9698; Filters</button>
            <button type="button" class="um-btn-primary" id="umOpenAddUserBtn">+ Add User</button>
        </div>
    </div>

    <div class="um-card">
        <div class="um-toolbar" id="umFilterBar">
            <select id="filterStatus" class="um-select" aria-label="Filter by Status">
                <option value="all">Status: All Status</option>
                <option value="active">Status: Active</option>
                <option value="deactivated">Status: Deactivated</option>
            </select>

            <select id="filterRole" class="um-select" aria-label="Filter by Role">
                <option value="all">Role: All Roles</option>
                <option value="buyer">Role: Buyer</option>
                <option value="seller">Role: Seller</option>
                <option value="admin">Role: Admin</option>
            </select>

            <select id="filterVerification" class="um-select" aria-label="Filter by Verification">
                <option value="all">Verification: All</option>
                <option value="verified">Verification: Verified</option>
                <option value="pending">Verification: Pending</option>
                <option value="unverified">Verification: Unverified</option>
            </select>

            <input type="text" id="searchUsers" class="um-input" placeholder="Search by name, email, or ID..." aria-label="Search users" />

            <button type="button" id="umResetFiltersBtn" class="um-btn-outline">Reset Filters</button>
        </div>

        <div class="um-table-wrap">
            <table class="um-table" id="usersTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Created Date</th>
                        <th>Verification</th>
                        <th>Reports</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="umTableBody">
                    <tr>
                        <td colspan="9" style="text-align:center;padding:32px;color:#6b7280;">Loading users...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="um-pagination-bar">
            <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                <span id="umPaginationSummary" style="font-size:0.82rem;color:#4b5563;">Showing 0 of 0 users</span>
                <select id="umPerPageSelect" class="um-select" aria-label="Users per page">
                    <option value="10" selected>10 / page</option>
                    <option value="25">25 / page</option>
                    <option value="50">50 / page</option>
                </select>
            </div>
            <div class="um-page-controls" id="umPaginationControls"></div>
        </div>
    </div>
</section>

<!-- Slide-Over User Detail Drawer -->
<div class="um-drawer-backdrop" id="umDrawerBackdrop" aria-hidden="true">
    <aside class="um-drawer" role="dialog" aria-modal="true" aria-labelledby="umDrawerName">
        <div class="um-drawer-top">
            <button type="button" class="um-drawer-close" id="umDrawerCloseBtn" aria-label="Close user drawer">&times;</button>
        </div>

        <div class="um-drawer-body" id="umDrawerBody">
            <div class="um-drawer-identity">
                <div class="um-drawer-avatar-wrap">
                    <div class="um-drawer-avatar" id="umDrawerAvatar">U</div>
                    <span class="um-drawer-avatar-badge" title="Identity">&#128247;</span>
                </div>
                <h3 id="umDrawerName" style="margin:0 0 2px;font-size:1.2rem;font-weight:800;color:#111827;">User Name</h3>
                <p id="umDrawerEmail" style="margin:0 0 10px;font-size:0.86rem;color:#4b5563;">user@example.com</p>
                <div style="display:flex;align-items:center;justify-content:center;gap:8px;flex-wrap:wrap;">
                    <span class="um-pill um-pill-role" id="umDrawerRolePill">BUYER</span>
                    <span class="um-pill um-pill-active" id="umDrawerVerifyPill">&#10003; Verified</span>
                </div>
            </div>

            <div class="um-drawer-meta-grid">
                <div>
                    <div class="um-meta-label">User ID</div>
                    <div class="um-meta-val" id="umDrawerUserId">--</div>
                </div>
                <div>
                    <div class="um-meta-label">Account Status</div>
                    <div class="um-meta-val" id="umDrawerStatusWrap">--</div>
                </div>
                <div>
                    <div class="um-meta-label">Member Since</div>
                    <div class="um-meta-val" id="umDrawerMemberSince">--</div>
                </div>
                <div>
                    <div class="um-meta-label">Phone</div>
                    <div class="um-meta-val" id="umDrawerPhone">--</div>
                </div>
                <div>
                    <div class="um-meta-label">Location</div>
                    <div class="um-meta-val" id="umDrawerLocation">Nasugbu, Batangas</div>
                </div>
                <div>
                    <div class="um-meta-label">Verification</div>
                    <div class="um-meta-val" id="umDrawerVerifyText">--</div>
                </div>
            </div>

            <div class="um-activity-box">
                <div style="font-size:0.86rem;font-weight:700;color:#111827;margin-bottom:10px;">Activity &amp; History</div>
                <div class="um-activity-stats">
                    <div>
                        <div style="font-size:0.72rem;color:#6b7280;font-weight:600;">Reports Filed</div>
                        <div style="font-size:1.1rem;font-weight:800;color:#111827;" id="umDrawerReportsFiled">0</div>
                    </div>
                    <div>
                        <div style="font-size:0.72rem;color:#6b7280;font-weight:600;">Reports Against</div>
                        <div style="font-size:1.1rem;font-weight:800;color:#111827;" id="umDrawerReportsAgainst">0</div>
                    </div>
                    <div>
                        <div style="font-size:0.72rem;color:#6b7280;font-weight:600;" id="umDrawerThirdStatLabel">Saved Lots</div>
                        <div style="font-size:1.1rem;font-weight:800;color:#111827;" id="umDrawerThirdStatVal">0</div>
                    </div>
                </div>

                <div id="umDrawerDocWrap" style="margin-bottom:12px;"></div>
                <div id="umDrawerHistoryList" style="display:flex;flex-direction:column;gap:8px;font-size:0.8rem;color:#4b5563;"></div>
            </div>
        </div>

        <div class="um-drawer-footer">
            <div style="display:flex;align-items:center;gap:8px;">
                <button type="button" class="um-btn-rose" id="umDrawerToggleStatusBtn">Deactivate</button>
                <button type="button" class="um-btn-outline" id="umDrawerDeleteBtn">Delete</button>
            </div>
            <button type="button" class="um-btn-primary" id="umDrawerPrimaryBtn">Verify User</button>
        </div>
    </aside>
</div>

<!-- Add User Modal -->
<div class="um-drawer-backdrop" id="umAddUserBackdrop" aria-hidden="true" style="justify-content:center;align-items:center;padding:16px;">
    <div style="background:#ffffff;border-radius:16px;max-width:460px;width:100%;padding:24px;border:1px solid #e5e7eb;box-shadow:0 24px 48px rgba(15,23,42,0.2);">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
            <h3 style="margin:0;font-size:1.15rem;font-weight:800;color:#111827;">Add New User</h3>
            <button type="button" class="um-drawer-close" id="umCloseAddUserBtn" aria-label="Close">&times;</button>
        </div>
        <form id="umAddUserForm" style="display:flex;flex-direction:column;gap:12px;">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <input type="text" name="first_name" class="um-input" placeholder="First Name *" required style="min-width:0;">
                <input type="text" name="last_name" class="um-input" placeholder="Last Name *" required style="min-width:0;">
            </div>
            <input type="email" name="email" class="um-input" placeholder="Email Address *" required>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <input type="tel" name="phone_number" class="um-input" placeholder="Phone (+63)" style="min-width:0;">
                <select name="roles" class="um-select" required>
                    <option value="buyer">Buyer</option>
                    <option value="seller">Seller</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <input type="password" name="password" class="um-input" placeholder="Password (min 6 chars) *" minlength="6" required>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:6px;">
                <button type="button" class="um-btn-outline" id="umCancelAddUserBtn">Cancel</button>
                <button type="submit" class="um-btn-primary" id="umSubmitAddUserBtn">Create User</button>
            </div>
        </form>
    </div>
</div>

<script>
    (function initializeAdminUsersManagement() {
        const currentAdminId = <?= (int) (session()->get('user_id') ?? 0) ?>;
        const state = {
            page: 1,
            per_page: 10,
            status: 'all',
            role: 'all',
            verification: 'all',
            q: '',
        };

        let activeDrawerUser = null;
        let searchTimer = null;

        const tbody = document.getElementById('umTableBody');
        const summaryEl = document.getElementById('umPaginationSummary');
        const controlsEl = document.getElementById('umPaginationControls');
        const filterStatus = document.getElementById('filterStatus');
        const filterRole = document.getElementById('filterRole');
        const filterVerification = document.getElementById('filterVerification');
        const searchInput = document.getElementById('searchUsers');
        const perPageSelect = document.getElementById('umPerPageSelect');
        const resetBtn = document.getElementById('umResetFiltersBtn');
        const filterBar = document.getElementById('umFilterBar');
        const toggleFilterBtn = document.getElementById('umToggleFilterBtn');

        const drawerBackdrop = document.getElementById('umDrawerBackdrop');
        const drawerCloseBtn = document.getElementById('umDrawerCloseBtn');

        function escHtml(v) {
            return String(v ?? '').replace(/[&<>"']/g, (c) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
            })[c]);
        }

        async function fetchUsers(page = state.page) {
            state.page = page;
            const params = new URLSearchParams({
                page: String(state.page),
                per_page: String(state.per_page),
                status: state.status,
                role: state.role,
                verification: state.verification,
                q: state.q,
            });

            try {
                const res = await fetch(`<?= base_url('admin/users') ?>?${params.toString()}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                });
                const data = await res.json();
                if (!res.ok || data.status !== 'success') {
                    throw new Error(data.message || 'Failed to load users.');
                }
                renderUsersTable(data.users || []);
                renderPagination(data.pagination || {});
            } catch (err) {
                if (tbody) {
                    tbody.innerHTML = `<tr><td colspan="9" style="text-align:center;padding:28px;color:#dc2626;">${escHtml(err.message)}</td></tr>`;
                }
            }
        }

        function renderUsersTable(users) {
            if (!tbody) return;
            if (!users.length) {
                tbody.innerHTML = `<tr><td colspan="9" style="text-align:center;padding:32px;color:#6b7280;">No users match your filters.</td></tr>`;
                return;
            }

            tbody.innerHTML = users.map((u) => {
                const isAdmin = u.role === 'admin' || Number(u.user_id) === currentAdminId;
                const roleClass = u.role === 'seller' ? 'seller' : (u.role === 'admin' ? 'admin' : '');
                const statusClass = u.is_active ? 'um-pill-active' : 'um-pill-inactive';
                const verifyClass = u.verification_status === 'verified'
                    ? 'um-pill-active'
                    : (u.verification_status === 'pending' ? 'um-pill-pending' : 'um-pill-unverified');

                return `
                    <tr class="um-row${activeDrawerUser && Number(activeDrawerUser.user_id) === Number(u.user_id) ? ' is-selected' : ''}" data-user-id="${u.user_id}">
                        <td style="color:#6b7280;">${u.user_id}</td>
                        <td style="font-weight:700;color:#111827;">${escHtml(u.fullname)}</td>
                        <td style="color:#4b5563;">${escHtml(u.email)}</td>
                        <td><span class="um-pill um-pill-role ${roleClass}">${escHtml(u.role_label)}</span></td>
                        <td><span class="um-pill ${statusClass}">${escHtml(u.status_label)}</span></td>
                        <td style="color:#4b5563;">${escHtml(u.created_label)}</td>
                        <td><span class="um-pill ${verifyClass}">${escHtml(u.verification_label)}</span></td>
                        <td style="color:#374151;font-weight:600;">${u.reports_filed} / ${u.reports_against}</td>
                        <td class="um-actions-cell" data-stop-row>
                            <button type="button" class="um-row-btn" data-action="view" data-id="${u.user_id}">View</button>
                            <button type="button" class="um-row-btn" data-action="menu" data-id="${u.user_id}" aria-label="More actions">&bull;&bull;&bull;</button>
                            <div class="um-menu-dropdown" id="umMenu-${u.user_id}">
                                <button type="button" class="um-menu-item" data-action="verify" data-id="${u.user_id}">Verify KYC</button>
                                <button type="button" class="um-menu-item" data-action="toggle-status" data-id="${u.user_id}" ${isAdmin ? 'disabled title="Admin accounts cannot be deactivated"' : ''}>
                                    ${u.is_active ? 'Deactivate' : 'Activate'}
                                </button>
                                <button type="button" class="um-menu-item danger" data-action="delete" data-id="${u.user_id}" ${isAdmin ? 'disabled title="Admin accounts cannot be deleted"' : ''}>
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function renderPagination(p) {
            const total = Number(p.total || 0);
            const from = Number(p.from || 0);
            const to = Number(p.to || 0);
            const current = Number(p.page || 1);
            const totalPages = Number(p.total_pages || 1);

            if (summaryEl) {
                summaryEl.textContent = total === 0 ? 'Showing 0 users' : `Showing ${from}–${to} of ${total} users`;
            }

            if (!controlsEl) return;
            if (total === 0) {
                controlsEl.innerHTML = '';
                return;
            }

            const btns = [];
            const addBtn = (label, targetPage, disabled = false, active = false) => {
                btns.push(`<button type="button" class="um-page-btn${active ? ' active' : ''}" ${disabled ? 'disabled' : ''} data-um-page="${targetPage}">${label}</button>`);
            };

            addBtn('&larr; Prev', Math.max(1, current - 1), current === 1, false);
            const start = Math.max(1, current - 2);
            const end = Math.min(totalPages, current + 2);
            for (let i = start; i <= end; i += 1) {
                addBtn(String(i), i, false, i === current);
            }
            addBtn('Next &rarr;', Math.min(totalPages, current + 1), current === totalPages, false);

            controlsEl.innerHTML = btns.join('');
            controlsEl.querySelectorAll('[data-um-page]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (btn.disabled) return;
                    fetchUsers(Number(btn.dataset.umPage || 1));
                });
            });
        }

        async function openUserDetailDrawer(userId) {
            try {
                const res = await fetch(`<?= base_url('admin/users/show') ?>/${userId}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                });
                const data = await res.json();
                if (!res.ok || data.status !== 'success') {
                    throw new Error(data.message || 'Unable to load user details.');
                }
                const u = data.user;
                activeDrawerUser = u;
                populateDrawer(u);
                drawerBackdrop?.classList.add('is-open');
                drawerBackdrop?.setAttribute('aria-hidden', 'false');
            } catch (err) {
                if (window.LandlyModal) {
                    window.LandlyModal.alert({ variant: 'danger', title: 'Error', message: err.message });
                }
            }
        }

        function closeUserDetailDrawer() {
            drawerBackdrop?.classList.remove('is-open');
            drawerBackdrop?.setAttribute('aria-hidden', 'true');
            activeDrawerUser = null;
        }

        function populateDrawer(u) {
            const avatarEl = document.getElementById('umDrawerAvatar');
            if (avatarEl) {
                avatarEl.innerHTML = u.avatar_url
                    ? `<img src="${escHtml(u.avatar_url)}" alt="${escHtml(u.fullname)}">`
                    : escHtml(u.initials || 'U');
            }
            document.getElementById('umDrawerName').textContent = u.fullname || 'User';
            document.getElementById('umDrawerEmail').textContent = u.email || '';

            const rolePill = document.getElementById('umDrawerRolePill');
            if (rolePill) {
                rolePill.textContent = String(u.role || 'buyer').toUpperCase();
                rolePill.className = `um-pill um-pill-role ${u.role === 'seller' ? 'seller' : (u.role === 'admin' ? 'admin' : '')}`;
            }

            const verifyPill = document.getElementById('umDrawerVerifyPill');
            if (verifyPill) {
                if (u.verification_status === 'verified') {
                    verifyPill.className = 'um-pill um-pill-active';
                    verifyPill.innerHTML = '&#10003; Verified ' + escHtml(u.role_label) + ' (ID Approved)';
                } else if (u.verification_status === 'pending') {
                    verifyPill.className = 'um-pill um-pill-pending';
                    verifyPill.textContent = 'Pending KYC Review';
                } else {
                    verifyPill.className = 'um-pill um-pill-unverified';
                    verifyPill.textContent = 'Unverified';
                }
            }

            document.getElementById('umDrawerUserId').textContent = String(u.user_id || '--');
            document.getElementById('umDrawerStatusWrap').innerHTML = `<span class="um-pill ${u.is_active ? 'um-pill-active' : 'um-pill-inactive'}">${escHtml(u.status_label)}</span>`;
            document.getElementById('umDrawerMemberSince').textContent = u.created_label || '--';
            document.getElementById('umDrawerPhone').textContent = u.phone_number || 'Not provided';
            document.getElementById('umDrawerLocation').textContent = u.location || 'Nasugbu, Batangas';
            document.getElementById('umDrawerVerifyText').textContent = u.verification_status === 'verified' ? 'Government ID Verified' : escHtml(u.verification_label);

            document.getElementById('umDrawerReportsFiled').textContent = String(u.reports_filed ?? 0);
            document.getElementById('umDrawerReportsAgainst').textContent = String(u.reports_against ?? 0);
            document.getElementById('umDrawerThirdStatLabel').textContent = u.role === 'seller' ? 'Listings' : 'Saved Lots';
            document.getElementById('umDrawerThirdStatVal').textContent = String(u.role === 'seller' ? (u.listings_count ?? 0) : (u.saved_lots_count ?? 0));

            const docWrap = document.getElementById('umDrawerDocWrap');
            if (docWrap) {
                if (u.id_document_id) {
                    docWrap.innerHTML = `<button type="button" class="um-btn-outline" style="width:100%;justify-content:center;" onclick="openSellerFilesGallery && openSellerFilesGallery(${u.user_id})">&#128196; View Submitted ID Document (TCT / Gov ID)</button>`;
                } else if (u.has_id_document) {
                    docWrap.innerHTML = `<div class="um-btn-outline" style="width:100%;justify-content:center;cursor:default;">&#128196; Government ID Document on File</div>`;
                } else {
                    docWrap.innerHTML = `<div style="font-size:0.78rem;color:#6b7280;">No ID document uploaded yet.</div>`;
                }
            }

            const historyEl = document.getElementById('umDrawerHistoryList');
            if (historyEl) {
                const items = Array.isArray(u.recent_history) ? u.recent_history : [];
                historyEl.innerHTML = items.length
                    ? items.map((h) => `<div style="display:flex;justify-content:space-between;gap:8px;padding:6px 0;border-top:1px solid #e5e7eb;"><span>${escHtml(h.title)}</span><span style="color:#6b7280;white-space:nowrap;">${escHtml(h.date)}</span></div>`).join('')
                    : `<div style="color:#6b7280;">No recent activity history.</div>`;
            }

            const isAdmin = u.role === 'admin' || Number(u.user_id) === currentAdminId;
            const toggleBtn = document.getElementById('umDrawerToggleStatusBtn');
            const deleteBtn = document.getElementById('umDrawerDeleteBtn');
            const primaryBtn = document.getElementById('umDrawerPrimaryBtn');

            if (toggleBtn) {
                toggleBtn.textContent = u.is_active ? 'Deactivate' : 'Activate';
                toggleBtn.disabled = isAdmin;
            }
            if (deleteBtn) {
                deleteBtn.disabled = isAdmin;
            }
            if (primaryBtn) {
                primaryBtn.textContent = u.verification_status === 'verified' ? 'Close' : 'Verify User';
            }
        }

        async function handleVerifyUser(userId) {
            const res = await fetch(`<?= base_url('admin/users/verify') ?>/${userId}`, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            });
            const data = await res.json();
            if (!res.ok || data.status !== 'success') {
                throw new Error(data.message || 'Verification failed.');
            }
            await fetchUsers(state.page);
            if (activeDrawerUser && Number(activeDrawerUser.user_id) === Number(userId)) {
                await openUserDetailDrawer(userId);
            }
        }

        async function handleToggleStatus(userId, userName, isActive) {
            const actionLabel = isActive ? 'Deactivate' : 'Activate';
            const confirmed = window.LandlyModal
                ? await window.LandlyModal.confirm({
                    variant: isActive ? 'danger' : 'verify',
                    title: `${actionLabel} User Account?`,
                    message: `Are you sure you want to ${actionLabel.toLowerCase()} ${userName}?`,
                    confirmText: actionLabel,
                    cancelText: 'Cancel',
                })
                : confirm(`${actionLabel} ${userName}?`);

            if (!confirmed) return;

            const res = await fetch(`<?= base_url('admin/users/toggle-status') ?>/${userId}`, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            });
            const data = await res.json();
            if (!res.ok || data.status !== 'success') {
                if (window.LandlyModal) {
                    await window.LandlyModal.alert({ variant: 'danger', title: 'Action Blocked', message: data.message || 'Unable to update status.' });
                }
                return;
            }
            await fetchUsers(state.page);
            if (activeDrawerUser && Number(activeDrawerUser.user_id) === Number(userId)) {
                await openUserDetailDrawer(userId);
            }
        }

        async function handleDeleteUser(userId, userName) {
            const confirmed = window.LandlyModal
                ? await window.LandlyModal.confirm({
                    variant: 'danger',
                    title: 'Delete User Account?',
                    message: `Are you sure you want to permanently delete ${userName}?`,
                    notice: 'This will remove the user account and cannot be undone.',
                    confirmText: 'Delete User',
                    cancelText: 'Cancel',
                })
                : confirm(`Delete ${userName}?`);

            if (!confirmed) return;

            const res = await fetch(`<?= base_url('admin/users/delete') ?>/${userId}`, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            });
            const data = await res.json();
            if (!res.ok || data.status !== 'success') {
                if (window.LandlyModal) {
                    await window.LandlyModal.alert({ variant: 'danger', title: 'Action Blocked', message: data.message || 'Unable to delete user.' });
                }
                return;
            }
            closeUserDetailDrawer();
            await fetchUsers(state.page);
        }

        tbody?.addEventListener('click', async (event) => {
            const actionBtn = event.target.closest('[data-action]');
            if (actionBtn) {
                event.stopPropagation();
                const action = actionBtn.dataset.action;
                const id = Number(actionBtn.dataset.id || 0);
                if (action === 'view') {
                    openUserDetailDrawer(id);
                    return;
                }
                if (action === 'menu') {
                    const menu = document.getElementById(`umMenu-${id}`);
                    document.querySelectorAll('.um-menu-dropdown.is-open').forEach((m) => {
                        if (m !== menu) m.classList.remove('is-open');
                    });
                    menu?.classList.toggle('is-open');
                    return;
                }
                document.querySelectorAll('.um-menu-dropdown.is-open').forEach((m) => m.classList.remove('is-open'));
                if (action === 'verify') {
                    await handleVerifyUser(id);
                    return;
                }
                if (action === 'toggle-status') {
                    const row = actionBtn.closest('tr');
                    const name = row?.children[1]?.textContent || 'User';
                    const isActive = (row?.children[4]?.textContent || '').trim().toLowerCase() === 'active';
                    await handleToggleStatus(id, name, isActive);
                    return;
                }
                if (action === 'delete') {
                    const row = actionBtn.closest('tr');
                    const name = row?.children[1]?.textContent || 'User';
                    await handleDeleteUser(id, name);
                    return;
                }
            }

            const row = event.target.closest('tr[data-user-id]');
            if (row && !event.target.closest('[data-stop-row]')) {
                openUserDetailDrawer(Number(row.dataset.userId || 0));
            }
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.um-actions-cell')) {
                document.querySelectorAll('.um-menu-dropdown.is-open').forEach((m) => m.classList.remove('is-open'));
            }
        });

        filterStatus?.addEventListener('change', () => { state.status = filterStatus.value; fetchUsers(1); });
        filterRole?.addEventListener('change', () => { state.role = filterRole.value; fetchUsers(1); });
        filterVerification?.addEventListener('change', () => { state.verification = filterVerification.value; fetchUsers(1); });
        perPageSelect?.addEventListener('change', () => { state.per_page = Number(perPageSelect.value || 10); fetchUsers(1); });
        searchInput?.addEventListener('input', () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                state.q = searchInput.value.trim();
                fetchUsers(1);
            }, 250);
        });

        resetBtn?.addEventListener('click', () => {
            state.status = 'all';
            state.role = 'all';
            state.verification = 'all';
            state.q = '';
            if (filterStatus) filterStatus.value = 'all';
            if (filterRole) filterRole.value = 'all';
            if (filterVerification) filterVerification.value = 'all';
            if (searchInput) searchInput.value = '';
            fetchUsers(1);
        });

        toggleFilterBtn?.addEventListener('click', () => {
            if (filterBar) {
                filterBar.style.display = filterBar.style.display === 'none' ? 'flex' : 'none';
            }
        });

        drawerCloseBtn?.addEventListener('click', closeUserDetailDrawer);
        drawerBackdrop?.addEventListener('click', (e) => {
            if (e.target === drawerBackdrop) closeUserDetailDrawer();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && drawerBackdrop?.classList.contains('is-open')) {
                closeUserDetailDrawer();
            }
        });

        document.getElementById('umDrawerToggleStatusBtn')?.addEventListener('click', () => {
            if (!activeDrawerUser) return;
            handleToggleStatus(activeDrawerUser.user_id, activeDrawerUser.fullname, Boolean(activeDrawerUser.is_active));
        });

        document.getElementById('umDrawerDeleteBtn')?.addEventListener('click', () => {
            if (!activeDrawerUser) return;
            handleDeleteUser(activeDrawerUser.user_id, activeDrawerUser.fullname);
        });

        document.getElementById('umDrawerPrimaryBtn')?.addEventListener('click', async () => {
            if (!activeDrawerUser) return;
            if (activeDrawerUser.verification_status === 'verified') {
                closeUserDetailDrawer();
                return;
            }
            await handleVerifyUser(activeDrawerUser.user_id);
        });

        // Add User modal
        const addUserBackdrop = document.getElementById('umAddUserBackdrop');
        const openAddUserModal = () => {
            addUserBackdrop?.classList.add('is-open');
            addUserBackdrop?.setAttribute('aria-hidden', 'false');
        };
        const closeAddUserModal = () => {
            addUserBackdrop?.classList.remove('is-open');
            addUserBackdrop?.setAttribute('aria-hidden', 'true');
        };
        document.getElementById('umOpenAddUserBtn')?.addEventListener('click', openAddUserModal);
        document.getElementById('umCloseAddUserBtn')?.addEventListener('click', closeAddUserModal);
        document.getElementById('umCancelAddUserBtn')?.addEventListener('click', closeAddUserModal);
        document.getElementById('umAddUserForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const form = e.currentTarget;
            const btn = document.getElementById('umSubmitAddUserBtn');
            if (btn) btn.disabled = true;
            try {
                const res = await fetch('<?= base_url('admin/users/create') ?>', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    body: new FormData(form),
                });
                const data = await res.json();
                if (!res.ok || data.status !== 'success') {
                    throw new Error(data.message || 'Unable to create user.');
                }
                form.reset();
                closeAddUserModal();
                await fetchUsers(1);
            } catch (err) {
                if (window.LandlyModal) {
                    window.LandlyModal.alert({ variant: 'danger', title: 'Create User Failed', message: err.message });
                }
            } finally {
                if (btn) btn.disabled = false;
            }
        });

        // Initial load
        fetchUsers(1);
    })();
</script>
