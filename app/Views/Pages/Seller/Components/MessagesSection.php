<section id="section-messages" class="content-section min-w-0 max-w-full">
    <style>
        #section-messages .messages-shell {
            display: grid;
            grid-template-columns: 360px minmax(0, 1fr);
            gap: 20px;
            height: calc(100vh - 190px);
            min-height: 560px;
            max-height: 820px;
        }

        #section-messages .messages-list,
        #section-messages .message-chat {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            overflow: hidden;
            min-width: 0;
            min-height: 0;
            box-shadow: 0 2px 10px rgba(17, 24, 39, 0.04);
            display: flex;
            flex-direction: column;
        }

        #section-messages .messages-list-header {
            padding: 16px 18px 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        #section-messages .messages-list-header h3 {
            font-size: 1rem;
            font-weight: 700;
            color: #111827;
            margin: 0;
        }

        #section-messages .conv-search-wrap {
            margin-top: 10px;
            position: relative;
        }

        #section-messages .conv-search-input {
            width: 100%;
            padding: 8px 12px 8px 34px;
            border-radius: 10px;
            border: 1px solid #d1d5db;
            background: #f9fafb;
            color: #111827;
            font-size: 0.82rem;
            outline: none;
        }

        #section-messages .conv-search-input:focus {
            background: #ffffff;
            border-color: #186a48;
        }

        #section-messages .conv-search-icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
            pointer-events: none;
        }

        #section-messages .conv-property-tabs {
            display: flex;
            gap: 6px;
            padding: 10px 14px;
            border-bottom: 1px solid #e5e7eb;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        #section-messages .conv-prop-tab {
            padding: 5px 11px;
            border-radius: 999px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #374151;
            font-size: 0.74rem;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        #section-messages .conv-prop-tab:hover {
            border-color: #186a48;
            color: #134e35;
        }

        #section-messages .conv-prop-tab.active {
            background: #186a48;
            border-color: #186a48;
            color: #ffffff;
        }

        #section-messages .messages-list-body {
            overflow-y: auto;
            min-height: 0;
            flex: 1;
        }

        #section-messages .message-item {
            display: flex;
            gap: 12px;
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
            cursor: pointer;
            transition: background 0.15s ease;
            align-items: flex-start;
        }

        #section-messages .message-item:hover,
        #section-messages .message-item.active {
            background: #f3f9f5;
        }

        #section-messages .message-item.active {
            border-left: 3px solid #186a48;
        }

        #section-messages .message-avatar {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 50%;
            background: #e7f3ec;
            border: 1px solid #b7dcc6;
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 0.85rem;
            color: #134e35;
            flex-shrink: 0;
            overflow: hidden;
        }

        #section-messages .message-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        #section-messages .message-content {
            flex: 1;
            min-width: 0;
        }

        #section-messages .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 2px;
        }

        #section-messages .message-sender {
            font-size: 0.88rem;
            font-weight: 700;
            color: #111827;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        #section-messages .message-time {
            font-size: 0.72rem;
            color: #6b7280;
            white-space: nowrap;
        }

        #section-messages .message-preview {
            font-size: 0.78rem;
            color: #4b5563;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin: 0 0 6px;
        }

        #section-messages .stage-badge-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            flex-wrap: wrap;
        }

        #section-messages .stage-pill {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            border: 1px solid transparent;
        }

        #section-messages .stage-inquiry { background: #f3f4f6; color: #374151; border-color: #d1d5db; }
        #section-messages .stage-tripping { background: #e0f2fe; color: #0369a1; border-color: #bae6fd; }
        #section-messages .stage-reserved { background: #ecfdf5; color: #065f46; border-color: #a7f3d0; }
        #section-messages .stage-sold { background: #dcfce7; color: #14532d; border-color: #86efac; }
        #section-messages .stage-rejected { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
        #section-messages .stage-hold { background: #fef3c7; color: #92400e; border-color: #fde68a; }

        #section-messages .message-unread-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            border-radius: 999px;
            background: #ef4444;
            color: #ffffff;
            font-size: 0.7rem;
            font-weight: 700;
        }

        /* Chat Header & Stepper */
        #section-messages .chat-header {
            padding: 14px 18px;
            border-bottom: 1px solid #e5e7eb;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        #section-messages .chat-header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        #section-messages .chat-header-main {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        #section-messages .chat-back-btn {
            display: none;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #374151;
            flex-shrink: 0;
        }

        #section-messages .chat-user-info h4 {
            font-size: 0.98rem;
            font-weight: 700;
            color: #111827;
            margin: 0;
        }

        #section-messages .chat-user-info span {
            font-size: 0.78rem;
            color: #6b7280;
        }

        #section-messages .chat-header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            position: relative;
        }

        #section-messages .primary-stage-cta {
            background: #186a48;
            color: #ffffff;
            border: none;
            border-radius: 9px;
            padding: 8px 14px;
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        #section-messages .primary-stage-cta:hover:not(:disabled) {
            background: #134e35;
        }

        #section-messages .primary-stage-cta:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        #section-messages .icon-action-btn {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #374151;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        #section-messages .icon-action-btn:hover {
            background: #f3f4f6;
        }

        #section-messages .secondary-menu {
            position: absolute;
            top: 42px;
            right: 44px;
            z-index: 50;
            width: 220px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 12px 28px rgba(17, 24, 39, 0.14);
            padding: 6px;
            display: none;
        }

        #section-messages .secondary-menu.open {
            display: block;
        }

        #section-messages .secondary-menu button {
            width: 100%;
            text-align: left;
            padding: 8px 10px;
            border: none;
            background: transparent;
            border-radius: 8px;
            font-size: 0.78rem;
            font-weight: 600;
            color: #374151;
            cursor: pointer;
        }

        #section-messages .secondary-menu button:hover {
            background: #f3f4f6;
        }

        #section-messages .secondary-menu button.danger {
            color: #b91c1c;
        }

        /* 4-Step Progress Stepper */
        #section-messages .deal-stepper {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px;
            padding: 8px 10px;
            background: #f8faf9;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        #section-messages .stepper-step {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.72rem;
            font-weight: 600;
            color: #6b7280;
            min-width: 0;
        }

        #section-messages .stepper-dot {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #e5e7eb;
            color: #4b5563;
            font-size: 0.68rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        #section-messages .stepper-step.done {
            color: #134e35;
        }

        #section-messages .stepper-step.done .stepper-dot {
            background: #186a48;
            color: #ffffff;
        }

        #section-messages .stepper-step.current {
            color: #134e35;
            font-weight: 700;
        }

        #section-messages .stepper-step.current .stepper-dot {
            background: #dcfce7;
            color: #134e35;
            border: 2px solid #186a48;
        }

        /* Chat Body & Timeline Cards */
        #section-messages .chat-body {
            flex: 1;
            padding: 18px;
            overflow-y: auto;
            min-height: 0;
            background: #f8faf9;
        }

        #section-messages .chat-message {
            max-width: min(78%, 520px);
            margin-bottom: 14px;
        }

        #section-messages .chat-message.received { margin-right: auto; }
        #section-messages .chat-message.sent { margin-left: auto; }

        #section-messages .chat-bubble {
            padding: 10px 15px;
            border-radius: 14px;
            font-size: 0.88rem;
            line-height: 1.48;
            word-break: break-word;
        }

        #section-messages .chat-message.received .chat-bubble {
            background: #ffffff;
            color: #111827;
            border: 1px solid #e5e7eb;
            border-bottom-left-radius: 4px;
        }

        #section-messages .chat-message.sent .chat-bubble {
            background: #186a48;
            color: #ffffff;
            border-bottom-right-radius: 4px;
        }

        #section-messages .chat-time {
            font-size: 0.68rem;
            color: #6b7280;
            margin-top: 4px;
        }

        #section-messages .chat-message.sent .chat-time {
            text-align: right;
        }

        #section-messages .timeline-card {
            background: #ffffff;
            border: 1px solid #d1e7da;
            border-radius: 14px;
            padding: 14px 16px;
            box-shadow: 0 3px 10px rgba(17, 24, 39, 0.05);
            color: #111827;
        }

        #section-messages .timeline-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 8px;
        }

        #section-messages .timeline-card-title {
            font-size: 0.84rem;
            font-weight: 800;
            color: #134e35;
        }

        #section-messages .timeline-card-meta {
            font-size: 0.78rem;
            color: #4b5563;
            line-height: 1.5;
        }

        #section-messages .timeline-card-actions {
            display: flex;
            gap: 8px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        #section-messages .timeline-btn-primary {
            background: #186a48;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 0.76rem;
            font-weight: 700;
            cursor: pointer;
        }

        #section-messages .timeline-btn-secondary {
            background: #ffffff;
            color: #374151;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 0.76rem;
            font-weight: 600;
            cursor: pointer;
        }

        /* Quick Action Chips + Input */
        #section-messages .quick-actions-bar {
            display: flex;
            gap: 8px;
            padding: 10px 16px 0;
            background: #ffffff;
            border-top: 1px solid #e5e7eb;
            overflow-x: auto;
        }

        #section-messages .quick-chip {
            padding: 5px 11px;
            border-radius: 999px;
            border: 1px solid #b7dcc6;
            background: #f3f9f5;
            color: #134e35;
            font-size: 0.75rem;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        #section-messages .quick-chip:hover:not(:disabled) {
            background: #e7f3ec;
        }

        #section-messages .quick-chip:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        #section-messages .chat-input {
            display: flex;
            gap: 10px;
            padding: 10px 16px 14px;
            background: #ffffff;
        }

        #section-messages .chat-input input {
            flex: 1;
            padding: 11px 16px;
            background: #f9fafb;
            border: 1px solid #d1d5db;
            border-radius: 999px;
            color: #111827;
            font-size: 0.88rem;
            outline: none;
            min-width: 0;
        }

        #section-messages .chat-input input:focus {
            border-color: #186a48;
            background: #ffffff;
        }

        #section-messages .chat-send-btn {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #186a48;
            color: #ffffff;
            border: none;
            display: grid;
            place-items: center;
            cursor: pointer;
            flex-shrink: 0;
        }

        #section-messages .chat-send-btn svg {
            width: 18px;
            height: 18px;
            stroke: #ffffff;
            stroke-width: 2;
            fill: none;
        }

        /* Tripping Modal */
        .tripping-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 1300;
            background: rgba(17, 24, 39, 0.55);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .tripping-modal-overlay.open {
            display: flex;
        }

        .tripping-modal-card {
            width: min(440px, 100%);
            background: #ffffff;
            border-radius: 16px;
            padding: 22px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.2);
        }

        @media (max-width: 991.98px) {
            #section-messages .messages-shell {
                grid-template-columns: 1fr;
                height: calc(100vh - 170px);
            }
            #section-messages .messages-shell.mobile-chat-open [data-role="conversation-list"] {
                display: none;
            }
            #section-messages .messages-shell:not(.mobile-chat-open) [data-role="chat-panel"] {
                display: none;
            }
            #section-messages .chat-back-btn {
                display: inline-flex;
            }
            #section-messages .deal-stepper {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
    </style>

    <div class="messages-shell" id="sellerMessagesShell">
        <!-- Left Sidebar: Conversations -->
        <div class="messages-list" data-role="conversation-list">
            <div class="messages-list-header">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <h3>Conversations</h3>
                    <span class="badge rounded-pill text-bg-success-subtle text-success-emphasis" id="sellerConversationTotalBadge">0</span>
                </div>
                <div class="conv-search-wrap">
                    <svg class="conv-search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                    <input type="text" id="sellerConversationSearch" class="conv-search-input" placeholder="Search buyer or property..." />
                </div>
            </div>

            <div class="conv-property-tabs" id="sellerPropertyFilterTabs">
                <button type="button" class="conv-prop-tab active" data-listing="all">All (0)</button>
            </div>

            <div class="messages-list-body" id="sellerConversationList">
                <div class="p-4 text-center text-sm text-gray-500">Loading conversations...</div>
            </div>
        </div>

        <!-- Right Panel: Chat & Deal Stepper -->
        <div class="message-chat" data-role="chat-panel">
            <div class="chat-header">
                <div class="chat-header-top">
                    <div class="chat-header-main">
                        <button class="chat-back-btn" id="sellerChatBackBtn" type="button" aria-label="Back to conversations">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
                        </button>
                        <div class="message-avatar" id="sellerChatAvatar">--</div>
                        <div class="chat-user-info">
                            <h4 id="sellerChatName">Select a conversation</h4>
                            <span id="sellerChatListing">Choose a buyer thread from the left</span>
                        </div>
                    </div>

                    <div class="chat-header-actions">
                        <button type="button" class="primary-stage-cta" id="sellerPrimaryStageCta" disabled>Schedule Tripping</button>
                        <button type="button" class="icon-action-btn" id="sellerSecondaryMenuBtn" title="More actions" aria-label="More actions">&hellip;</button>
                        <div class="secondary-menu" id="sellerSecondaryMenu">
                            <button type="button" id="sellerActionRejectLead" class="danger">Reject Lead</button>
                            <button type="button" id="sellerActionCancelReservation">Cancel Reservation / Apply Penalty</button>
                            <button type="button" id="sellerActionReportAgent" onclick="openMessageReportModal()">Report Fake Agent</button>
                        </div>
                        <button id="reportMessageBtn" class="icon-action-btn" type="button" title="Report message" aria-label="Report this conversation" onclick="openMessageReportModal()">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V4s-1 1-4 1-5-2-8-2-4 1-4 1z"></path><line x1="4" y1="22" x2="4" y2="15"></line></svg>
                        </button>
                    </div>
                </div>

                <!-- 4-Step Deal Progress Stepper -->
                <div class="deal-stepper" id="sellerDealStepper" aria-label="Deal progress">
                    <div class="stepper-step current" data-step="inquiry">
                        <span class="stepper-dot">1</span>
                        <span>Inquiry</span>
                    </div>
                    <div class="stepper-step" data-step="tripping">
                        <span class="stepper-dot">2</span>
                        <span>Tripping / Viewing</span>
                    </div>
                    <div class="stepper-step" data-step="reserved">
                        <span class="stepper-dot">3</span>
                        <span>Earnest Money / Locked</span>
                    </div>
                    <div class="stepper-step" data-step="sold">
                        <span class="stepper-dot">4</span>
                        <span>Sold &amp; Closed</span>
                    </div>
                </div>
            </div>

            <div class="chat-body" id="sellerChatBody">
                <div class="text-sm text-gray-500 text-center py-8">Select a buyer conversation to view the deal timeline.</div>
            </div>

            <!-- Composer Quick-Action Chips -->
            <div class="quick-actions-bar" id="sellerQuickActionsBar">
                <button type="button" class="quick-chip" id="chipSendSpecs" disabled>Send Property Specs</button>
                <button type="button" class="quick-chip" id="chipProposeTripping" disabled>Propose Tripping Date</button>
                <button type="button" class="quick-chip" id="chipRequestReservation" disabled>Request Reservation (&#8369;25,000)</button>
                <button type="button" class="quick-chip" id="chipMarkReserved" disabled>Mark as Reserved</button>
            </div>

            <div class="chat-input">
                <input id="sellerChatInput" type="text" placeholder="Type a message..." autocomplete="off">
                <button class="chat-send-btn" id="sellerChatSendBtn" type="button" disabled aria-label="Send message">
                    <svg viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Propose Site Tripping Modal -->
    <div class="tripping-modal-overlay" id="sellerTrippingModal" aria-hidden="true">
        <div class="tripping-modal-card" role="dialog" aria-modal="true" aria-labelledby="trippingModalTitle">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h4 id="trippingModalTitle" class="text-base font-bold text-gray-900 m-0">Propose Site Tripping</h4>
                <button type="button" id="closeTrippingModal" class="btn-close" aria-label="Close"></button>
            </div>
            <form id="sellerTrippingForm">
                <div class="mb-3">
                    <label for="trippingDatetimeInput" class="block text-xs font-semibold text-gray-700 mb-1">Proposed Date &amp; Time *</label>
                    <input type="datetime-local" id="trippingDatetimeInput" class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 cursor-pointer" required />
                </div>
                <div class="mb-4">
                    <label for="trippingLocationInput" class="block text-xs font-semibold text-gray-700 mb-1">Meetup Location *</label>
                    <input type="text" id="trippingLocationInput" class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300" placeholder="Nasugbu Town Plaza" required />
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" id="cancelTrippingModal" class="px-3 py-2 text-xs font-semibold rounded-lg border border-gray-300 bg-white text-gray-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold rounded-lg bg-emerald-800 text-white border-0">Send Proposal</button>
                </div>
            </form>
        </div>
    </div>
</section>

<?= view('Reports/ReportModal') ?>

<script>
    (function () {
        const section = document.getElementById('section-messages');
        if (!section) return;

        const currentUserId = Number('<?= (int) (session('user_id') ?? session('UserID') ?? 0) ?>');
        const endpoints = {
            sessions: '<?= base_url('messages/sessions') ?>',
            messagesBase: '<?= base_url('messages/sessions') ?>',
            send: '<?= base_url('messages/send') ?>',
            sendSpecs: '<?= base_url('seller/messages/send-specs') ?>',
            proposeTripping: '<?= base_url('seller/messages/propose-tripping') ?>',
            respondTripping: '<?= base_url('seller/messages/respond-tripping') ?>',
            requestReservation: '<?= base_url('seller/messages/request-reservation') ?>',
            confirmReservation: '<?= base_url('seller/messages/confirm-reservation') ?>',
            markSold: '<?= base_url('seller/messages/mark-sold') ?>',
            rejectLead: '<?= base_url('seller/messages/reject-lead') ?>',
        };

        const shell = document.getElementById('sellerMessagesShell');
        const conversationList = document.getElementById('sellerConversationList');
        const propTabsContainer = document.getElementById('sellerPropertyFilterTabs');
        const searchInput = document.getElementById('sellerConversationSearch');
        const totalBadge = document.getElementById('sellerConversationTotalBadge');

        const chatBody = document.getElementById('sellerChatBody');
        const chatInput = document.getElementById('sellerChatInput');
        const sendButton = document.getElementById('sellerChatSendBtn');
        const chatName = document.getElementById('sellerChatName');
        const chatListing = document.getElementById('sellerChatListing');
        const chatAvatar = document.getElementById('sellerChatAvatar');
        const chatBackBtn = document.getElementById('sellerChatBackBtn');
        const primaryCta = document.getElementById('sellerPrimaryStageCta');
        const stepper = document.getElementById('sellerDealStepper');

        const secondaryMenuBtn = document.getElementById('sellerSecondaryMenuBtn');
        const secondaryMenu = document.getElementById('sellerSecondaryMenu');
        const chipSendSpecs = document.getElementById('chipSendSpecs');
        const chipProposeTripping = document.getElementById('chipProposeTripping');
        const chipRequestReservation = document.getElementById('chipRequestReservation');
        const chipMarkReserved = document.getElementById('chipMarkReserved');

        const trippingModal = document.getElementById('sellerTrippingModal');
        const trippingForm = document.getElementById('sellerTrippingForm');
        const trippingDatetimeInput = document.getElementById('trippingDatetimeInput');
        const trippingLocationInput = document.getElementById('trippingLocationInput');

        const state = {
            sessions: [],
            activeSessionId: null,
            activeListingFilter: 'all',
            searchQuery: '',
        };

        let initPromise = null;
        let pollingTimer = null;

        function esc(value) {
            return String(value ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#39;');
        }

        function getInitials(name) {
            const parts = String(name || 'Buyer').trim().split(/\s+/).filter(Boolean);
            if (!parts.length) return 'BY';
            return parts.length === 1 ? parts[0].slice(0, 2).toUpperCase() : (parts[0][0] + parts[1][0]).toUpperCase();
        }

        function resolveStage(session) {
            const ds = String(session?.deal_stage || '').toLowerCase().trim();
            if (['inquiry', 'tripping', 'reserved', 'sold', 'rejected'].includes(ds)) return ds;
            const st = String(session?.inquiry_status || '').toLowerCase().trim();
            if (st === 'accepted') return 'tripping';
            if (st === 'reserved') return 'reserved';
            if (st === 'closed' || st === 'sold') return 'sold';
            if (st === 'rejected') return 'rejected';
            return 'inquiry';
        }

        function stageBadgeMeta(stage) {
            return {
                inquiry: { label: 'Inquiry', cls: 'stage-inquiry' },
                tripping: { label: 'Tripping (Viewing)', cls: 'stage-tripping' },
                reserved: { label: 'Reserved (Earnest Paid)', cls: 'stage-reserved' },
                sold: { label: 'Sold', cls: 'stage-sold' },
                rejected: { label: 'Rejected', cls: 'stage-rejected' },
            }[stage] || { label: 'Inquiry', cls: 'stage-inquiry' };
        }

        function isSessionOnHold(session) {
            const lockStatus = String(session?.lot_lock_status || '').toLowerCase();
            const lockedBuyer = Number(session?.locked_by_buyer_id || 0);
            const thisBuyer = Number(session?.buyer_id || 0);
            return lockStatus === 'reserved' && lockedBuyer > 0 && lockedBuyer !== thisBuyer;
        }

        function getActiveSession() {
            return state.sessions.find((s) => Number(s.session_id) === Number(state.activeSessionId)) || null;
        }

        function renderPropertyTabs() {
            if (!propTabsContainer) return;
            const counts = {};
            state.sessions.forEach((s) => {
                const lid = String(s.listing_id || '0');
                const title = String(s.listing_title || 'Listing').trim();
                if (!counts[lid]) counts[lid] = { title, count: 0 };
                counts[lid].count++;
            });

            let html = `<button type="button" class="conv-prop-tab ${state.activeListingFilter === 'all' ? 'active' : ''}" data-listing="all">All (${state.sessions.length})</button>`;
            Object.entries(counts).forEach(([lid, info]) => {
                html += `<button type="button" class="conv-prop-tab ${state.activeListingFilter === lid ? 'active' : ''}" data-listing="${esc(lid)}">${esc(info.title)} (${info.count})</button>`;
            });
            propTabsContainer.innerHTML = html;

            propTabsContainer.querySelectorAll('.conv-prop-tab').forEach((btn) => {
                btn.addEventListener('click', () => {
                    state.activeListingFilter = btn.dataset.listing || 'all';
                    renderPropertyTabs();
                    renderConversations();
                });
            });
        }

        function renderConversations() {
            if (!conversationList) return;
            if (totalBadge) totalBadge.textContent = String(state.sessions.length);

            const q = state.searchQuery.trim().toLowerCase();
            const filtered = state.sessions.filter((s) => {
                const lid = String(s.listing_id || '0');
                const matchesProp = state.activeListingFilter === 'all' || lid === state.activeListingFilter;
                const hay = `${s.buyer_name || ''} ${s.listing_title || ''}`.toLowerCase();
                return matchesProp && (q === '' || hay.includes(q));
            });

            if (filtered.length === 0) {
                conversationList.innerHTML = '<div class="p-4 text-center text-xs text-gray-500">No matching conversations found.</div>';
                return;
            }

            conversationList.innerHTML = filtered.map((s) => {
                const isActive = Number(s.session_id) === Number(state.activeSessionId);
                const buyerName = String(s.buyer_name || `Buyer #${s.buyer_id || ''}`).trim();
                const stage = resolveStage(s);
                const badge = stageBadgeMeta(stage);
                const onHold = isSessionOnHold(s);
                const unread = Number(s.unread_count || 0);
                const dateLabel = s.last_message_at ? new Date(s.last_message_at.replace(' ', 'T')).toLocaleDateString('en-US', { month: 'short', day: 'numeric' }) : 'New';
                const avatarHtml = s.buyer_avatar_url
                    ? `<img src="${esc(s.buyer_avatar_url)}" alt="${esc(buyerName)}">`
                    : esc(getInitials(buyerName));

                return `
                    <div class="message-item ${isActive ? 'active' : ''}" data-session-id="${Number(s.session_id)}">
                        <div class="message-avatar">${avatarHtml}</div>
                        <div class="message-content">
                            <div class="message-header">
                                <span class="message-sender">${esc(buyerName)}</span>
                                <span class="message-time">${esc(dateLabel)}</span>
                            </div>
                            <p class="message-preview">Listing: ${esc(s.listing_title || 'Property')}</p>
                            <div class="stage-badge-row">
                                <div class="d-flex align-items-center gap-1 flex-wrap">
                                    <span class="stage-pill ${badge.cls}">${esc(badge.label)}</span>
                                    ${onHold ? '<span class="stage-pill stage-hold">Lot On Hold</span>' : ''}
                                </div>
                                ${unread > 0 ? `<span class="message-unread-badge">${unread}</span>` : ''}
                            </div>
                        </div>
                    </div>
                `;
            }).join('');

            conversationList.querySelectorAll('.message-item').forEach((item) => {
                item.addEventListener('click', () => {
                    const sid = Number(item.dataset.sessionId || 0);
                    if (sid > 0) selectSession(sid);
                });
            });
        }

        function updateHeaderAndStepper(session) {
            const hasSession = Boolean(session);
            [chipSendSpecs, chipProposeTripping, chipRequestReservation, chipMarkReserved, sendButton].forEach((el) => {
                if (el) el.disabled = !hasSession;
            });

            if (!session) {
                chatName.textContent = 'Select a conversation';
                chatListing.textContent = 'Choose a buyer thread from the left';
                chatAvatar.textContent = '--';
                if (primaryCta) {
                    primaryCta.textContent = 'Schedule Tripping';
                    primaryCta.disabled = true;
                }
                return;
            }

            const buyerName = String(session.buyer_name || 'Buyer').trim();
            const fee = Number(session.reservation_fee || 25000);
            const loc = [session.barangay, session.city].filter(Boolean).join(', ') || 'Nasugbu, Batangas';

            chatName.textContent = buyerName;
            chatListing.textContent = `${session.listing_title || 'Property'} • ${loc} • Reservation Fee: ₱${fee.toLocaleString()}`;
            chatAvatar.textContent = getInitials(buyerName);
            if (chipRequestReservation) {
                chipRequestReservation.textContent = `Request Reservation (₱${fee.toLocaleString()})`;
            }

            const stage = resolveStage(session);
            const order = ['inquiry', 'tripping', 'reserved', 'sold'];
            const currentIdx = order.indexOf(stage);

            stepper?.querySelectorAll('.stepper-step').forEach((stepEl, idx) => {
                stepEl.classList.remove('done', 'current');
                if (stage === 'rejected') return;
                if (idx < currentIdx) stepEl.classList.add('done');
                else if (idx === currentIdx) stepEl.classList.add('current');
            });

            if (primaryCta) {
                primaryCta.disabled = false;
                if (stage === 'inquiry') {
                    primaryCta.textContent = 'Schedule Tripping';
                    primaryCta.dataset.action = 'tripping';
                } else if (stage === 'tripping') {
                    primaryCta.textContent = 'Request Reservation';
                    primaryCta.dataset.action = 'reservation';
                } else if (stage === 'reserved') {
                    primaryCta.textContent = 'Mark as Sold';
                    primaryCta.dataset.action = 'sold';
                } else if (stage === 'sold') {
                    primaryCta.textContent = 'Deal Closed';
                    primaryCta.disabled = true;
                } else {
                    primaryCta.textContent = 'Rejected Lead';
                    primaryCta.disabled = true;
                }
            }
        }

        function renderTimelineCard(msg) {
            const type = String(msg.message_type || 'text');
            let meta = {};
            try { meta = JSON.parse(msg.metadata_json || '{}') || {}; } catch (_) {}

            if (type === 'property_specs') {
                const badges = Array.isArray(meta.badges) ? meta.badges : [];
                return `
                    <div class="timeline-card">
                        <div class="timeline-card-head">
                            <span class="timeline-card-title">Property Quick Info — ${esc(meta.title || 'Listing')}</span>
                            <span class="stage-pill stage-reserved">Verified</span>
                        </div>
                        <div class="timeline-card-meta">
                            <div><strong>Location:</strong> ${esc(meta.location || 'Nasugbu, Batangas')}</div>
                            <div><strong>Area:</strong> ${Number(meta.area_sqm || 0).toLocaleString()} sqm &bull; <strong>Price/sqm:</strong> &#8369;${Number(meta.price_per_sqm || 0).toLocaleString()}</div>
                            <div class="mt-1 d-flex flex-wrap gap-1">
                                ${badges.map((b) => `<span class="stage-pill stage-reserved">${esc(b)}</span>`).join('')}
                            </div>
                        </div>
                        <div class="timeline-card-actions">
                            <a href="https://maps.google.com/?q=${esc(meta.map_query || 'Nasugbu+Batangas')}" target="_blank" rel="noopener" class="timeline-btn-secondary" style="text-decoration:none;">View Vicinity Map</a>
                        </div>
                    </div>
                `;
            }

            if (type === 'tripping_proposal') {
                const status = String(meta.status || 'awaiting_buyer');
                const statusLabel = status === 'accepted' ? 'Accepted by Buyer' : (status === 'reschedule_requested' ? 'Reschedule Requested' : 'Awaiting Buyer');
                const statusCls = status === 'accepted' ? 'stage-reserved' : 'stage-tripping';
                return `
                    <div class="timeline-card">
                        <div class="timeline-card-head">
                            <span class="timeline-card-title">Proposed Site Tripping</span>
                            <span class="stage-pill ${statusCls}">${esc(statusLabel)}</span>
                        </div>
                        <div class="timeline-card-meta">
                            <div><strong>Date &amp; Time:</strong> ${esc(meta.scheduled_at || '')}</div>
                            <div><strong>Meetup Point:</strong> ${esc(meta.meetup_location || '')}</div>
                        </div>
                        ${status === 'awaiting_buyer' ? `
                            <div class="timeline-card-actions">
                                <button type="button" class="timeline-btn-primary" data-tripping-action="accept" data-message-id="${Number(msg.message_id)}">Accept Proposal</button>
                                <button type="button" class="timeline-btn-secondary" data-tripping-action="reschedule" data-message-id="${Number(msg.message_id)}">Reschedule</button>
                            </div>
                        ` : ''}
                    </div>
                `;
            }

            if (type === 'reservation_request') {
                const status = String(meta.status || 'awaiting_payment');
                return `
                    <div class="timeline-card">
                        <div class="timeline-card-head">
                            <span class="timeline-card-title">Earnest Money / Reservation Lock Request</span>
                            <span class="stage-pill ${status === 'confirmed' ? 'stage-reserved' : 'stage-hold'}">${status === 'confirmed' ? 'Earnest Paid' : 'Awaiting Payment'}</span>
                        </div>
                        <div class="timeline-card-meta">
                            <div><strong>Reservation Fee:</strong> &#8369;${Number(meta.fee_amount || 25000).toLocaleString()}</div>
                            <div class="mt-1"><strong>Policy:</strong> ${esc(meta.policy || '')}</div>
                        </div>
                        ${status !== 'confirmed' ? `
                            <div class="timeline-card-actions">
                                <button type="button" class="timeline-btn-primary" data-confirm-reservation="${Number(msg.message_id)}">Confirm Earnest Payment</button>
                            </div>
                        ` : ''}
                    </div>
                `;
            }

            if (type === 'reservation_confirmed') {
                return `
                    <div class="timeline-card" style="background:#f3f9f5;border-color:#86efac;">
                        <div class="timeline-card-head">
                            <span class="timeline-card-title">&#10003; Earnest Money Confirmed — Lot Locked</span>
                            <span class="stage-pill stage-reserved">Reserved</span>
                        </div>
                        <div class="timeline-card-meta">
                            <div><strong>Amount Held:</strong> &#8369;${Number(meta.fee_amount || 25000).toLocaleString()}</div>
                            <div>Other active buyer threads on this property are now marked <strong>Lot On Hold</strong>.</div>
                        </div>
                    </div>
                `;
            }

            if (type === 'deal_sold') {
                return `
                    <div class="timeline-card" style="background:#ecfdf5;border-color:#22c55e;">
                        <div class="timeline-card-head">
                            <span class="timeline-card-title">&#127881; Deal Closed &amp; Marked Sold</span>
                            <span class="stage-pill stage-sold">Sold</span>
                        </div>
                        <div class="timeline-card-meta">${esc(msg.message_text || '')}</div>
                    </div>
                `;
            }

            return `<div class="chat-bubble">${esc(msg.message_text || '')}</div>`;
        }

        function renderMessages(messages) {
            if (!chatBody) return;
            if (!Array.isArray(messages) || messages.length === 0) {
                chatBody.innerHTML = '<div class="text-xs text-gray-500 text-center py-6">No messages yet. Use the quick actions below to begin!</div>';
                return;
            }

            chatBody.innerHTML = messages.map((msg) => {
                const isSent = Number(msg.sender_id || 0) === currentUserId;
                const timeStr = msg.sent_at ? new Date(String(msg.sent_at).replace(' ', 'T')).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) : '';
                return `
                    <div class="chat-message ${isSent ? 'sent' : 'received'}">
                        ${renderTimelineCard(msg)}
                        <div class="chat-time">${esc(timeStr)}</div>
                    </div>
                `;
            }).join('');

            chatBody.scrollTop = chatBody.scrollHeight;

            chatBody.querySelectorAll('[data-tripping-action]').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    const action = btn.getAttribute('data-tripping-action');
                    const messageId = Number(btn.getAttribute('data-message-id') || 0);
                    await postWorkflow(endpoints.respondTripping, {
                        session_id: state.activeSessionId,
                        message_id: messageId,
                        action,
                    });
                });
            });

            chatBody.querySelectorAll('[data-confirm-reservation]').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    const messageId = Number(btn.getAttribute('data-confirm-reservation') || 0);
                    await postWorkflow(endpoints.confirmReservation, {
                        session_id: state.activeSessionId,
                        message_id: messageId,
                    });
                });
            });
        }

        async function postWorkflow(url, payload) {
            const fd = new FormData();
            Object.entries(payload).forEach(([k, v]) => fd.append(k, String(v ?? '')));
            const res = await fetch(url, {
                method: 'POST',
                body: fd,
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (res.ok) {
                await fetchSessions();
                if (state.activeSessionId) {
                    await fetchMessages(state.activeSessionId);
                }
            }
            return res.ok;
        }

        async function fetchMessages(sessionId) {
            const res = await fetch(`${endpoints.messagesBase}/${sessionId}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) return;
            const data = await res.json();
            renderMessages(data.messages || []);
            updateHeaderAndStepper(getActiveSession());
        }

        async function selectSession(sessionId) {
            state.activeSessionId = sessionId;
            if (shell && window.matchMedia('(max-width: 991.98px)').matches) {
                shell.classList.add('mobile-chat-open');
            }
            renderConversations();
            updateHeaderAndStepper(getActiveSession());
            await fetchMessages(sessionId);
        }

        async function fetchSessions() {
            const res = await fetch(endpoints.sessions, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) return;
            const data = await res.json();
            state.sessions = Array.isArray(data.sessions) ? data.sessions : [];

            if (!state.activeSessionId && state.sessions.length > 0) {
                state.activeSessionId = Number(state.sessions[0].session_id);
            }

            renderPropertyTabs();
            renderConversations();
            updateHeaderAndStepper(getActiveSession());

            if (state.activeSessionId) {
                await fetchMessages(state.activeSessionId);
            }
        }

        async function sendTextMessage() {
            const text = (chatInput?.value || '').trim();
            if (!text || !state.activeSessionId) return;
            chatInput.value = '';
            const fd = new FormData();
            fd.append('session_id', String(state.activeSessionId));
            fd.append('message_text', text);
            const res = await fetch(endpoints.send, {
                method: 'POST',
                body: fd,
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (res.ok) {
                await fetchMessages(state.activeSessionId);
            }
        }

        function openTrippingModal() {
            if (!state.activeSessionId) return;
            if (trippingDatetimeInput && !trippingDatetimeInput.value) {
                const now = new Date();
                now.setDate(now.getDate() + 1);
                now.setHours(9, 0, 0, 0);
                const pad = (n) => String(n).padStart(2, '0');
                trippingDatetimeInput.min = `${new Date().getFullYear()}-${pad(new Date().getMonth() + 1)}-${pad(new Date().getDate())}T00:00`;
                trippingDatetimeInput.value = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}T09:00`;
            }
            trippingModal?.classList.add('open');
            trippingModal?.setAttribute('aria-hidden', 'false');
        }

        trippingDatetimeInput?.addEventListener('click', () => {
            if (typeof trippingDatetimeInput.showPicker === 'function') {
                try { trippingDatetimeInput.showPicker(); } catch (_) {}
            }
        });

        function closeTrippingModal() {
            trippingModal?.classList.remove('open');
            trippingModal?.setAttribute('aria-hidden', 'true');
        }

        searchInput?.addEventListener('input', () => {
            state.searchQuery = searchInput.value || '';
            renderConversations();
        });

        chatBackBtn?.addEventListener('click', () => {
            shell?.classList.remove('mobile-chat-open');
        });

        sendButton?.addEventListener('click', sendTextMessage);
        chatInput?.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendTextMessage();
            }
        });

        chipSendSpecs?.addEventListener('click', () => {
            if (state.activeSessionId) postWorkflow(endpoints.sendSpecs, { session_id: state.activeSessionId });
        });
        chipProposeTripping?.addEventListener('click', openTrippingModal);
        chipRequestReservation?.addEventListener('click', () => {
            if (state.activeSessionId) postWorkflow(endpoints.requestReservation, { session_id: state.activeSessionId });
        });
        chipMarkReserved?.addEventListener('click', () => {
            if (state.activeSessionId) postWorkflow(endpoints.confirmReservation, { session_id: state.activeSessionId });
        });

        primaryCta?.addEventListener('click', () => {
            const act = primaryCta.dataset.action;
            if (!state.activeSessionId) return;
            if (act === 'tripping') openTrippingModal();
            else if (act === 'reservation') postWorkflow(endpoints.requestReservation, { session_id: state.activeSessionId });
            else if (act === 'sold') postWorkflow(endpoints.markSold, { session_id: state.activeSessionId });
        });

        secondaryMenuBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            secondaryMenu?.classList.toggle('open');
        });
        document.addEventListener('click', () => secondaryMenu?.classList.remove('open'));
        document.getElementById('sellerActionRejectLead')?.addEventListener('click', () => {
            if (state.activeSessionId) postWorkflow(endpoints.rejectLead, { session_id: state.activeSessionId });
        });

        document.getElementById('closeTrippingModal')?.addEventListener('click', closeTrippingModal);
        document.getElementById('cancelTrippingModal')?.addEventListener('click', closeTrippingModal);
        trippingForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!state.activeSessionId) return;
            const rawVal = trippingDatetimeInput?.value || '';
            let formattedDatetime = rawVal;
            if (rawVal) {
                const d = new Date(rawVal);
                if (!Number.isNaN(d.getTime())) {
                    const datePart = d.toLocaleDateString('en-US', { weekday: 'long', month: 'short', day: 'numeric', year: 'numeric' });
                    const timePart = d.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true });
                    formattedDatetime = `${datePart} at ${timePart}`;
                }
            }
            const ok = await postWorkflow(endpoints.proposeTripping, {
                session_id: state.activeSessionId,
                scheduled_at: formattedDatetime,
                meetup_location: trippingLocationInput?.value || '',
            });
            if (ok) {
                trippingForm.reset();
                closeTrippingModal();
            }
        });

        window.SellerMessagesInit = function () {
            if (!initPromise) {
                initPromise = fetchSessions();
                pollingTimer = setInterval(() => {
                    if (section.classList.contains('active') && state.activeSessionId) {
                        fetchMessages(state.activeSessionId);
                    }
                }, 6000);
            }
            return initPromise;
        };

        window.SellerMessagesInit();
        window.addEventListener('seller:section-changed', (e) => {
            if (e?.detail?.sectionName === 'messages' || e?.detail?.section === 'messages') {
                window.SellerMessagesInit();
            }
        });
    })();
</script>
