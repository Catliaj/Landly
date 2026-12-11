<?php
$sellerListings = $sellerListings ?? [];
$listingCounts = $listingCounts ?? [
    'all' => count($sellerListings),
    'available' => 0,
    'in_inquiry' => 0,
    'reserved' => 0,
    'sold' => 0,
    'closed' => 0,
    'pending' => 0,
    'rejected' => 0,
];
$listingPagination = $listingPagination ?? [
    'current_page' => 1,
    'per_page'     => 6,
    'total_items'  => count($sellerListings),
    'total_pages'  => 1,
    'start_item'   => count($sellerListings) > 0 ? 1 : 0,
    'end_item'     => count($sellerListings),
];
$listingFilters = $listingFilters ?? [
    'status'   => 'all',
    'q'        => '',
    'sort'     => 'newest',
    'per_page' => 6,
];

$buildListingsUrl = static function (array $overrides = []) use ($listingFilters): string {
    $params = array_merge([
        'status'   => $listingFilters['status'] ?? 'all',
        'q'        => $listingFilters['q'] ?? '',
        'sort'     => $listingFilters['sort'] ?? 'newest',
        'per_page' => (int) ($listingFilters['per_page'] ?? 6),
    ], $overrides);

    $clean = [];
    foreach ($params as $k => $v) {
        if ($v === '' || ($k === 'status' && $v === 'all')) {
            continue;
        }
        $clean[$k] = $v;
    }

    return base_url('seller/listings') . ($clean !== [] ? '?' . http_build_query($clean) : '');
};

$activeStatus = (string) ($listingFilters['status'] ?? 'all');
$currentPage = (int) ($listingPagination['current_page'] ?? 1);
$totalPages = max(1, (int) ($listingPagination['total_pages'] ?? 1));
$totalItems = (int) ($listingPagination['total_items'] ?? 0);
$startItem = (int) ($listingPagination['start_item'] ?? 0);
$endItem = (int) ($listingPagination['end_item'] ?? 0);
?>

<section id="section-listings" class="content-section min-w-0 max-w-full space-y-5">
    <!-- Status Filter Pills + + Add New Listing CTA -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2" id="sellerStatusPills">
            <?php
            $statusTabs = [
                'all'        => 'All',
                'available'  => 'Available',
                'in_inquiry' => 'In Inquiry',
                'reserved'   => 'Reserved',
                'sold'       => 'Sold',
                'pending'    => 'Pending',
                'rejected'   => 'Rejected',
            ];
            foreach ($statusTabs as $key => $label):
                $isActive = $activeStatus === $key;
                $cnt = (int) ($listingCounts[$key] ?? 0);
                $pillHref = $buildListingsUrl(['status' => $key, 'page_listings' => 1]);
            ?>
                <a href="<?= esc($pillHref) ?>"
                   data-filter="<?= esc($key) ?>"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition-colors no-underline <?= $isActive ? 'bg-emerald-800 border-emerald-800 text-white' : 'bg-white border-gray-200 text-gray-700 hover:border-emerald-700 hover:text-emerald-800' ?>">
                    <?= esc($label) ?> (<?= $cnt ?>)
                </a>
            <?php endforeach; ?>
        </div>

        <a href="<?= base_url('seller/listings/add') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold shadow-sm no-underline">
            <span>+</span> Add New Listing
        </a>
    </div>

    <!-- Compact Search / Sort / Per-Page / Grid-Table Toolbar -->
    <form method="get" action="<?= base_url('seller/listings') ?>" id="sellerListingsToolbarForm" class="bg-white border border-gray-200 rounded-2xl p-3 shadow-sm flex flex-wrap items-center justify-between gap-3">
        <input type="hidden" name="status" value="<?= esc($activeStatus) ?>">

        <div class="relative flex-1 min-w-[220px]">
            <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
            <input type="text" name="q" value="<?= esc((string) ($listingFilters['q'] ?? '')) ?>" placeholder="Search title or barangay..." class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-gray-200 bg-gray-50 text-gray-900 placeholder-gray-400 focus:bg-white focus:border-emerald-700 outline-none">
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <select name="sort" aria-label="Sort listings" onchange="this.form.submit()" class="px-3 py-2 text-xs font-semibold rounded-xl border border-gray-200 bg-white text-gray-700 cursor-pointer">
                <option value="newest" <?= ($listingFilters['sort'] ?? 'newest') === 'newest' ? 'selected' : '' ?>>Newest</option>
                <option value="views_desc" <?= ($listingFilters['sort'] ?? '') === 'views_desc' ? 'selected' : '' ?>>Most Views</option>
                <option value="price_desc" <?= ($listingFilters['sort'] ?? '') === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                <option value="price_asc" <?= ($listingFilters['sort'] ?? '') === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
            </select>

            <select name="per_page" aria-label="Listings per page" onchange="this.form.submit()" class="px-3 py-2 text-xs font-semibold rounded-xl border border-gray-200 bg-white text-gray-700 cursor-pointer">
                <option value="6" <?= (int) ($listingFilters['per_page'] ?? 6) === 6 ? 'selected' : '' ?>>6 / page</option>
                <option value="9" <?= (int) ($listingFilters['per_page'] ?? 6) === 9 ? 'selected' : '' ?>>9 / page</option>
                <option value="18" <?= (int) ($listingFilters['per_page'] ?? 6) === 18 ? 'selected' : '' ?>>18 / page</option>
            </select>

            <div class="inline-flex rounded-xl border border-gray-200 bg-gray-50 p-0.5" role="group" aria-label="View mode">
                <button type="button" id="sellerViewGridBtn" class="px-2.5 py-1.5 rounded-lg text-xs font-bold bg-white text-emerald-800 shadow-sm border-0 cursor-pointer">Grid</button>
                <button type="button" id="sellerViewTableBtn" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-transparent text-gray-600 border-0 cursor-pointer">Table</button>
            </div>
        </div>
    </form>

    <?php if ($sellerListings === []): ?>
        <div class="bg-white border border-gray-200 rounded-2xl p-10 text-center shadow-sm">
            <h3 class="text-base font-bold text-gray-900 m-0">No matching listings</h3>
            <p class="text-xs text-gray-500 mt-1 mb-0">Try adjusting your status filter or search query.</p>
        </div>
    <?php else: ?>
        <!-- 3-Column High-Contrast Property Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6" id="seller-listings-grid">
            <?php foreach ($sellerListings as $listing):
                $lid = (int) ($listing['listing_id'] ?? 0);
                $statusKey = strtolower((string) ($listing['status_key'] ?? 'pending'));
                $verClass = strtolower((string) ($listing['verification_class'] ?? 'pending'));
                $isVerified = $verClass === 'verified';
                $statusBadgeClasses = match ($statusKey) {
                    'available'  => 'bg-emerald-700 text-white',
                    'reserved'   => 'bg-amber-600 text-white',
                    'in_inquiry' => 'bg-sky-700 text-white',
                    'sold', 'closed' => 'bg-emerald-900 text-white',
                    'rejected'   => 'bg-red-700 text-white',
                    default      => 'bg-slate-800/90 text-white',
                };
                $pct = isset($listing['price_change_percent']) ? (float) $listing['price_change_percent'] : 0.0;
                $prevPrice = isset($listing['previous_price']) ? (float) $listing['previous_price'] : 0.0;
                $priceUpdatedAt = (string) ($listing['price_updated_at'] ?? '');
                $isRecentPriceChange = $pct != 0.0 && ($priceUpdatedAt === '' || strtotime($priceUpdatedAt) >= strtotime('-14 days'));
                $resFee = (float) ($listing['reservation_fee'] ?? 25000);
                $inqCount = (int) ($listing['inquiry_count'] ?? 0);
            ?>
                <div class="listing-card bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm flex flex-col"
                     data-listing-id="<?= $lid ?>"
                     data-listing-status="<?= esc($statusKey) ?>"
                     data-verification-status="<?= esc($verClass) ?>">
                    <div class="relative h-48 bg-gray-100">
                        <img src="<?= esc($listing['image_url']) ?>" alt="<?= esc($listing['title']) ?>" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='<?= base_url('default1.png') ?>';">
                        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold shadow-sm <?= $statusBadgeClasses ?>">
                                <?= esc($listing['status_label']) ?>
                            </span>
                            <?php if ($isVerified): ?>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/95 text-emerald-900 shadow-sm">
                                    &#10003; Clean Title Verified
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="absolute top-3 right-3 flex items-center gap-1.5">
                            <button type="button" class="listing-card-action listing-edit-btn w-8 h-8 rounded-lg bg-white/95 border border-gray-200 text-emerald-900 flex items-center justify-center shadow-sm cursor-pointer" aria-label="Edit <?= esc($listing['title']) ?>">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                            </button>
                            <div class="relative">
                                <button type="button" class="seller-card-more-btn w-8 h-8 rounded-lg bg-white/95 border border-gray-200 text-gray-700 font-bold flex items-center justify-center shadow-sm cursor-pointer" aria-label="More actions">&hellip;</button>
                                <div class="seller-card-more-menu hidden absolute right-0 mt-1 w-36 bg-white border border-gray-200 rounded-xl shadow-lg p-1 z-30">
                                    <button type="button" class="listing-delete-btn w-full text-left px-3 py-1.5 rounded-lg text-xs font-semibold text-red-700 hover:bg-red-50 bg-transparent border-0 cursor-pointer">Delete / Archive</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 flex-1 flex flex-col">
                        <h4 class="text-base font-extrabold text-gray-900 m-0 truncate"><?= esc($listing['title']) ?></h4>
                        <div class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                            <span>&#128205;</span>
                            <span class="truncate"><?= esc($listing['location_label']) ?></span>
                        </div>

                        <!-- 3-Column Metadata Strip -->
                        <div class="grid grid-cols-3 gap-2 mt-3 p-2.5 rounded-xl bg-gray-50 border border-gray-100 text-[11px]">
                            <div>
                                <div class="text-gray-400 font-medium">Type</div>
                                <div class="text-gray-800 font-bold truncate"><?= esc($listing['property_type_label']) ?></div>
                            </div>
                            <div>
                                <div class="text-gray-400 font-medium">Title</div>
                                <div class="text-gray-800 font-bold truncate"><?= esc($listing['document_status_label']) ?></div>
                            </div>
                            <div>
                                <div class="text-gray-400 font-medium">Reservation</div>
                                <div class="text-emerald-800 font-bold truncate">&#8369;<?= number_format($resFee, 0) ?></div>
                            </div>
                        </div>

                        <!-- High-Contrast Visibility Callout -->
                        <?php if ($isVerified): ?>
                            <div class="mt-3 px-3 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-[11px] font-semibold">
                                Live on Marketplace &bull; <?= $inqCount ?> Active <?= $inqCount === 1 ? 'Inquiry' : 'Inquiries' ?>
                            </div>
                        <?php else: ?>
                            <div class="mt-3 px-3 py-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-[11px] font-semibold">
                                Pending Admin Review &bull; Hidden from buyers until verified
                            </div>
                        <?php endif; ?>

                        <!-- Card Footer -->
                        <div class="mt-auto pt-3 mt-3 border-t border-gray-100 flex items-end justify-between gap-2">
                            <div>
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="text-lg font-extrabold text-gray-900">&#8369;<?= number_format((float) ($listing['price_value'] ?? 0), 0) ?></span>
                                    <?php if ($isRecentPriceChange && $pct < 0): ?>
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold"><?= abs($pct) ?>% OFF</span>
                                    <?php elseif ($isRecentPriceChange && $pct > 0): ?>
                                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold">Price Up +<?= $pct ?>%</span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($isRecentPriceChange && $prevPrice > 0): ?>
                                    <div class="text-[11px] text-gray-400 line-through">&#8369;<?= number_format($prevPrice, 0) ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="flex items-center gap-3 text-xs text-gray-600 font-medium">
                                <span><?= number_format((int) ($listing['view_count'] ?? 0)) ?> views</span>
                                <span><?= $inqCount ?> inq</span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Table View (Hidden by default, toggled via Grid/Table button) -->
        <div id="seller-listings-table-wrap" class="hidden bg-white border border-gray-200 rounded-2xl p-4 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-gray-200 text-[11px] font-semibold uppercase text-gray-500">
                        <th class="py-2.5 pr-4">Listing</th>
                        <th class="py-2.5 px-3">Status</th>
                        <th class="py-2.5 px-3">Type</th>
                        <th class="py-2.5 px-3">Price</th>
                        <th class="py-2.5 px-3 text-right">Views</th>
                        <th class="py-2.5 pl-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($sellerListings as $listing): ?>
                        <tr class="listing-card hover:bg-gray-50" data-listing-id="<?= (int) ($listing['listing_id'] ?? 0) ?>">
                            <td class="py-3 pr-4">
                                <div class="font-bold text-gray-900"><?= esc($listing['title']) ?></div>
                                <div class="text-gray-500"><?= esc($listing['location_label']) ?></div>
                            </td>
                            <td class="py-3 px-3 font-semibold text-gray-700"><?= esc($listing['status_label']) ?></td>
                            <td class="py-3 px-3 text-gray-600"><?= esc($listing['property_type_label']) ?></td>
                            <td class="py-3 px-3 font-bold text-gray-900">&#8369;<?= number_format((float) ($listing['price_value'] ?? 0), 0) ?></td>
                            <td class="py-3 px-3 text-right text-gray-700"><?= number_format((int) ($listing['view_count'] ?? 0)) ?></td>
                            <td class="py-3 pl-3 text-right">
                                <button type="button" class="listing-edit-btn px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 font-semibold cursor-pointer">Edit</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- Pagination Footer Component -->
    <div class="bg-white border border-gray-200 rounded-2xl px-4 py-3 shadow-sm flex flex-wrap items-center justify-between gap-3">
        <div class="text-xs font-medium text-gray-600">
            Showing <strong><?= $startItem ?>–<?= $endItem ?></strong> of <strong><?= $totalItems ?></strong> <?= $totalItems === 1 ? 'listing' : 'listings' ?>
        </div>

        <div class="flex items-center gap-1.5 flex-wrap">
            <?php if ($currentPage > 1): ?>
                <a href="<?= esc($buildListingsUrl(['page_listings' => $currentPage - 1])) ?>" class="px-3 py-1.5 rounded-lg border border-gray-200 bg-white text-xs font-semibold text-gray-700 hover:bg-gray-50 no-underline">&larr; Previous</a>
            <?php else: ?>
                <span class="px-3 py-1.5 rounded-lg border border-gray-100 bg-gray-50 text-xs font-semibold text-gray-400 cursor-not-allowed">&larr; Previous</span>
            <?php endif; ?>

            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <a href="<?= esc($buildListingsUrl(['page_listings' => $p])) ?>"
                   class="px-3 py-1.5 rounded-lg text-xs font-bold border no-underline <?= $p === $currentPage ? 'bg-emerald-800 border-emerald-800 text-white' : 'bg-white border-gray-200 text-gray-700 hover:bg-gray-50' ?>">
                    <?= $p ?>
                </a>
            <?php endfor; ?>

            <?php if ($currentPage < $totalPages): ?>
                <a href="<?= esc($buildListingsUrl(['page_listings' => $currentPage + 1])) ?>" class="px-3 py-1.5 rounded-lg border border-gray-200 bg-white text-xs font-semibold text-gray-700 hover:bg-gray-50 no-underline">Next &rarr;</a>
            <?php else: ?>
                <span class="px-3 py-1.5 rounded-lg border border-gray-100 bg-gray-50 text-xs font-semibold text-gray-400 cursor-not-allowed">Next &rarr;</span>
            <?php endif; ?>
        </div>
    </div>

    <script>
        (function () {
            const gridEl = document.getElementById('seller-listings-grid');
            const tableEl = document.getElementById('seller-listings-table-wrap');
            const gridBtn = document.getElementById('sellerViewGridBtn');
            const tableBtn = document.getElementById('sellerViewTableBtn');

            gridBtn?.addEventListener('click', () => {
                gridEl?.classList.remove('hidden');
                tableEl?.classList.add('hidden');
                gridBtn.className = 'px-2.5 py-1.5 rounded-lg text-xs font-bold bg-white text-emerald-800 shadow-sm border-0 cursor-pointer';
                if (tableBtn) tableBtn.className = 'px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-transparent text-gray-600 border-0 cursor-pointer';
            });

            tableBtn?.addEventListener('click', () => {
                gridEl?.classList.add('hidden');
                tableEl?.classList.remove('hidden');
                tableBtn.className = 'px-2.5 py-1.5 rounded-lg text-xs font-bold bg-white text-emerald-800 shadow-sm border-0 cursor-pointer';
                if (gridBtn) gridBtn.className = 'px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-transparent text-gray-600 border-0 cursor-pointer';
            });

            document.querySelectorAll('.seller-card-more-btn').forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const menu = btn.nextElementSibling;
                    document.querySelectorAll('.seller-card-more-menu').forEach((m) => {
                        if (m !== menu) m.classList.add('hidden');
                    });
                    menu?.classList.toggle('hidden');
                });
            });
            document.addEventListener('click', () => {
                document.querySelectorAll('.seller-card-more-menu').forEach((m) => m.classList.add('hidden'));
            });
        })();
    </script>

                <div class="seller-listing-modal" id="seller-edit-listing-modal" aria-hidden="true">
                    <div class="seller-listing-modal-backdrop" data-modal-close="edit"></div>
                    <div class="seller-listing-modal-dialog bg-white rounded-2xl max-w-4xl w-full max-h-[90vh] flex flex-col shadow-2xl border border-gray-200 overflow-hidden p-0" role="dialog" aria-modal="true" aria-labelledby="seller-edit-listing-title" style="max-width:900px;padding:0;background:#ffffff !important;color:#111827 !important;">
                        <!-- Sticky Header -->
                        <div class="px-6 py-4 border-b border-gray-200 bg-white flex items-center justify-between gap-4 shrink-0">
                            <div>
                                <h3 id="seller-edit-listing-title" class="text-lg font-extrabold text-gray-900 m-0">Edit Land Listing</h3>
                                <p class="text-xs text-gray-500 mt-0.5 mb-0">Update pricing, reservation fee, and market details. Verified legal attributes remain locked.</p>
                            </div>
                            <button type="button" class="seller-listing-modal-close w-8 h-8 rounded-full flex items-center justify-center" data-modal-close="edit" aria-label="Close edit modal">&times;</button>
                        </div>

                        <!-- Scrollable Body -->
                        <form id="seller-edit-listing-form" class="flex flex-col flex-1 min-h-0 bg-white text-gray-900" style="background:#ffffff !important;">
                            <input type="hidden" name="listing_id" id="edit-listing-id">
                            <input type="hidden" name="latitude" id="edit-latitude">
                            <input type="hidden" name="longitude" id="edit-longitude">

                            <div class="overflow-y-auto p-6 space-y-5 flex-1">
                                <!-- Top Verification Banner -->
                                <div id="editVerifiedBanner" class="hidden px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-semibold flex items-center gap-2">
                                    <span>&#10003;</span>
                                    <span>Document Verified: Clean Title &amp; Tax Declaration on File &bull; Nasugbu Land Registry</span>
                                </div>

                                <!-- Property Title -->
                                <div>
                                    <label for="edit-title" class="block text-xs font-semibold text-gray-700 mb-1.5">Property Title <span class="text-red-500">*</span></label>
                                    <input type="text" name="title" id="edit-title" required class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-emerald-700 outline-none">
                                </div>

                                <!-- Locked Legal & Location Section -->
                                <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-4">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-xs font-bold text-gray-800">&#128274; Legal &amp; Location Attributes</span>
                                        <button type="button" id="editRequestReverifyBtn" class="text-xs font-semibold text-emerald-800 hover:underline bg-transparent border-0 cursor-pointer p-0">
                                            Upload New Title Docs (Triggers Re-verification)
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                        <div>
                                            <label for="edit-title-status" class="block text-[11px] font-semibold text-gray-600 mb-1">&#128274; Title Status</label>
                                            <select name="title_status" id="edit-title-status" class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 bg-gray-100 text-gray-700" required>
                                                <option value="clean">Clean Individual Title (TCT)</option>
                                                <option value="tax-declaration">Tax Declaration / DOAS</option>
                                                <option value="untitled">Mother Title / Pending</option>
                                            </select>
                                            <div class="edit-lock-caption text-[10px] text-gray-500 mt-1">Locked after verification</div>
                                        </div>

                                        <div>
                                            <label for="edit-province" class="block text-[11px] font-semibold text-gray-600 mb-1">&#128274; Province</label>
                                            <select name="province" id="edit-province" class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 bg-gray-100 text-gray-700" required>
                                                <option value="Batangas">Batangas</option>
                                                <option value="Cavite">Cavite</option>
                                                <option value="Laguna">Laguna</option>
                                                <option value="Rizal">Rizal</option>
                                                <option value="Quezon">Quezon</option>
                                            </select>
                                            <div class="edit-lock-caption text-[10px] text-gray-500 mt-1">Locked after verification</div>
                                        </div>

                                        <div>
                                            <label for="edit-city" class="block text-[11px] font-semibold text-gray-600 mb-1">&#128274; City / Municipality</label>
                                            <input type="text" name="city" id="edit-city" class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 bg-gray-100 text-gray-700" required>
                                            <div class="edit-lock-caption text-[10px] text-gray-500 mt-1">Locked after verification</div>
                                        </div>

                                        <div>
                                            <label for="edit-barangay" class="block text-[11px] font-semibold text-gray-600 mb-1">&#128274; Barangay</label>
                                            <input type="text" name="barangay" id="edit-barangay" class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 bg-gray-100 text-gray-700">
                                            <div class="edit-lock-caption text-[10px] text-gray-500 mt-1">Locked after verification</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3-Column Pricing & Reservation Row -->
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <label for="edit-property-type" class="block text-xs font-semibold text-gray-700 mb-1.5">Property Type <span class="text-red-500">*</span></label>
                                        <select name="property_type" id="edit-property-type" class="w-full px-3 py-2.5 text-sm rounded-xl border border-gray-300 bg-white text-gray-900" required>
                                            <option value="agricultural_land">Agricultural</option>
                                            <option value="residential_land">Residential</option>
                                            <option value="commercial_land">Commercial</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="edit-price" class="block text-xs font-semibold text-gray-700 mb-1.5">Total Price (&#8369;) <span class="text-red-500">*</span></label>
                                        <input type="number" name="price" id="edit-price" min="1" step="0.01" required class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-emerald-700 outline-none">
                                        <div id="editPriceChangePreview" class="hidden mt-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold"></div>
                                    </div>

                                    <div>
                                        <label for="edit-reservation-fee" class="block text-xs font-semibold text-gray-700 mb-1.5">Seller Reservation Fee (&#8369;)</label>
                                        <input type="number" name="reservation_fee" id="edit-reservation-fee" min="0" step="100" class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-emerald-700 outline-none" placeholder="25000">
                                    </div>
                                </div>

                                <!-- Location Details & Accessibility -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="edit-complete-address" class="block text-xs font-semibold text-gray-700 mb-1.5">Complete Street / Sitio Address</label>
                                        <input type="text" id="edit-complete-address" class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 bg-white text-gray-900" placeholder="Sitio / Street / Landmark">
                                    </div>
                                    <div>
                                        <label for="edit-road-access" class="block text-xs font-semibold text-gray-700 mb-1.5">Road Access <span class="text-red-500">*</span></label>
                                        <select name="road_access_type" id="edit-road-access" class="w-full px-3 py-2.5 text-sm rounded-xl border border-gray-300 bg-white text-gray-900" required>
                                            <option value="cemented">Cemented Road</option>
                                            <option value="right_of_way">Right of Way</option>
                                            <option value="none">No Road Access</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Market & View Attributes -->
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <label for="edit-view-type" class="block text-xs font-semibold text-gray-700 mb-1.5">View Type</label>
                                        <select name="view_type" id="edit-view-type" class="w-full px-3 py-2.5 text-sm rounded-xl border border-gray-300 bg-white text-gray-900">
                                            <option value="none">No Specific View</option>
                                            <option value="mountain_view">Mountain View</option>
                                            <option value="sea_view">Sea View</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="edit-developing-area" class="block text-xs font-semibold text-gray-700 mb-1.5">Area Status</label>
                                        <select name="developing_area" id="edit-developing-area" class="w-full px-3 py-2.5 text-sm rounded-xl border border-gray-300 bg-white text-gray-900">
                                            <option value="0">Not Developing Area</option>
                                            <option value="1">Developing Area</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="edit-investment-ready" class="block text-xs font-semibold text-gray-700 mb-1.5">Investment Ready</label>
                                        <select name="investment_ready" id="edit-investment-ready" class="w-full px-3 py-2.5 text-sm rounded-xl border border-gray-300 bg-white text-gray-900">
                                            <option value="0">No</option>
                                            <option value="1">Yes</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Description -->
                                <div>
                                    <label for="edit-description" class="block text-xs font-semibold text-gray-700 mb-1.5">Description &amp; Notes <span class="text-red-500">*</span></label>
                                    <textarea name="description" id="edit-description" rows="3" required class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-emerald-700 outline-none"></textarea>
                                </div>

                                <div id="seller-edit-status" class="seller-listing-modal-status" role="status" aria-live="polite" hidden></div>
                            </div>

                            <!-- Sticky Footer -->
                            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex flex-wrap items-center justify-between gap-3 shrink-0">
                                <span id="editLastModifiedText" class="text-xs text-gray-500">Last modified: --</span>
                                <div class="flex items-center gap-2.5">
                                    <button type="button" class="btn-secondary px-4 py-2 rounded-lg text-xs font-semibold" data-modal-close="edit">Cancel</button>
                                    <button type="submit" class="btn-primary px-5 py-2 rounded-lg text-xs font-bold" id="seller-edit-submit-btn">Save Changes</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="seller-listing-modal" id="seller-delete-listing-modal" aria-hidden="true">
                    <div class="seller-listing-modal-backdrop" data-modal-close="delete"></div>
                    <div class="seller-listing-modal-dialog seller-delete-dialog" role="dialog" aria-modal="true" aria-labelledby="seller-delete-listing-title">
                        <div class="seller-listing-modal-header">
                            <h3 id="seller-delete-listing-title">Delete Listing</h3>
                            <button type="button" class="seller-listing-modal-close" data-modal-close="delete" aria-label="Close delete modal">&times;</button>
                        </div>
                        <div class="seller-delete-warning">
                            <p><strong>Warning:</strong> Do you want to delete this listing?</p>
                            <p>This action cannot be undone.</p>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="btn-secondary" data-modal-close="delete">Cancel</button>
                            <button type="button" class="btn-primary seller-delete-confirm-btn" id="seller-delete-confirm-btn">Delete</button>
                        </div>
                    </div>
                </div>
            </section>
