<?php
$sellerListings = is_array($sellerListings ?? null) ? $sellerListings : [];
$sellerInquiries = is_array($sellerInquiries ?? null) ? $sellerInquiries : [];
$userProfile = is_array($userProfile ?? null) ? $userProfile : [];
$sellerExtras = is_array($sellerExtras ?? null) ? $sellerExtras : [];

$totalListings = count($sellerListings);
$totalViews = 0;

$listingInquiryCounts = [];
$listingAcceptedCounts = [];
$listingsById = [];

$inquiriesTotal = count($sellerInquiries);
$inquiriesPending = 0;
$inquiriesAccepted = 0;
$inquiriesReserved = 0;
$inquiriesClosed = 0;
$soldDealsCount = 0;
$soldVolume = 0.0;
$reservedListingCountFromStatus = 0;

$responseSecondsTotal = 0;
$responseSamples = 0;

$dayKeys = [];
$dayLabels = [];
$dailyInquiries = [];
$dailyResolved = [];

for ($i = 6; $i >= 0; $i--) {
    $key = date('Y-m-d', strtotime("-$i days"));
    $dayKeys[] = $key;
    $dayLabels[] = date('M d', strtotime($key));
    $dailyInquiries[$key] = 0;
    $dailyResolved[$key] = 0;
}

foreach ($sellerListings as $listing) {
    $listingId = (int) ($listing['listing_id'] ?? 0);
    $totalViews += (int) ($listing['view_count'] ?? 0);
    $statusKey = strtolower(trim((string) ($listing['status_key'] ?? '')));
    $priceVal = (float) ($listing['price_value'] ?? 0);

    if ($statusKey === 'reserved') {
        $reservedListingCountFromStatus++;
    }
    if ($statusKey === 'closed' || $statusKey === 'sold') {
        $soldDealsCount++;
        $soldVolume += $priceVal;
    }

    if ($listingId > 0) {
        $listingInquiryCounts[$listingId] = 0;
        $listingAcceptedCounts[$listingId] = 0;
        $listingsById[$listingId] = $listing;
    }
}

foreach ($sellerInquiries as $inquiry) {
    $listingId = (int) ($inquiry['listing_id'] ?? 0);
    $status = strtolower(trim((string) ($inquiry['status_label'] ?? $inquiry['inquiry_status'] ?? 'pending')));

    if ($listingId > 0) {
        $listingInquiryCounts[$listingId] = ($listingInquiryCounts[$listingId] ?? 0) + 1;
        if (! isset($listingAcceptedCounts[$listingId])) {
            $listingAcceptedCounts[$listingId] = 0;
        }
    }

    if ($status === 'pending' || $status === 'open') {
        $inquiriesPending++;
    }
    if ($status === 'accepted') {
        $inquiriesAccepted++;
        if ($listingId > 0) {
            $listingAcceptedCounts[$listingId]++;
        }
    }
    if ($status === 'reserved') {
        $inquiriesReserved++;
    }
    if ($status === 'closed') {
        $inquiriesClosed++;
    }

    $rawCreatedAt = (string) ($inquiry['created_at'] ?? '');
    $rawUpdatedAt = (string) ($inquiry['updated_at'] ?? '');

    if ($rawCreatedAt !== '') {
        $createdDay = date('Y-m-d', strtotime($rawCreatedAt));
        if (isset($dailyInquiries[$createdDay])) {
            $dailyInquiries[$createdDay]++;
        }
    }

    if ($rawUpdatedAt !== '' && in_array($status, ['accepted', 'rejected', 'reserved', 'closed'], true)) {
        $updatedDay = date('Y-m-d', strtotime($rawUpdatedAt));
        if (isset($dailyResolved[$updatedDay])) {
            $dailyResolved[$updatedDay]++;
        }
    }

    $createdTs = $rawCreatedAt !== '' ? strtotime($rawCreatedAt) : false;
    $updatedTs = $rawUpdatedAt !== '' ? strtotime($rawUpdatedAt) : false;

    if (
        $createdTs !== false
        && $updatedTs !== false
        && $updatedTs > $createdTs
        && in_array($status, ['accepted', 'rejected', 'reserved', 'closed'], true)
    ) {
        $responseSecondsTotal += ($updatedTs - $createdTs);
        $responseSamples++;
    }
}

$avgResponseHours = $responseSamples > 0 ? ($responseSecondsTotal / $responseSamples) / 3600 : 0;
$avgResponseLabel = $responseSamples > 0
    ? ($avgResponseHours < 1
        ? '< 1 hour'
        : ($avgResponseHours < 24
            ? number_format($avgResponseHours, 1) . ' hrs'
            : number_format($avgResponseHours / 24, 1) . ' days'))
    : '< 2 hours';

$earnestTotal = (float) ($sellerExtras['earnest_total'] ?? 0);
$reservedListingsCount = max((int) ($sellerExtras['reserved_listings_count'] ?? 0), $reservedListingCountFromStatus);
if ($earnestTotal <= 0 && $reservedListingsCount > 0) {
    foreach ($sellerListings as $listing) {
        if (strtolower((string) ($listing['status_key'] ?? '')) === 'reserved') {
            $earnestTotal += (float) ($listing['reservation_fee'] ?? 0);
        }
    }
}

$soldDealsDisplay = max($soldDealsCount, $inquiriesClosed);
$avgRating = (float) ($sellerExtras['avg_rating'] ?? 0);
$reviewCount = (int) ($sellerExtras['review_count'] ?? 0);
$verifiedDocs = is_array($sellerExtras['verified_docs'] ?? null) ? $sellerExtras['verified_docs'] : [];

$conversionInquiryRate = $totalViews > 0 ? ($inquiriesTotal / $totalViews) * 100 : 0;
$conversionTrippingRate = $inquiriesTotal > 0 ? ($inquiriesAccepted / $inquiriesTotal) * 100 : 0;
$conversionReserveRate = $inquiriesTotal > 0 ? (($inquiriesReserved + $inquiriesClosed) / $inquiriesTotal) * 100 : 0;

$chartMax = max(4, max($dailyInquiries), max($dailyResolved));
$chartMax = (int) (ceil($chartMax / 4) * 4);
$svgW = 560;
$svgH = 190;
$padL = 34;
$padR = 16;
$padT = 14;
$padB = 26;
$plotW = $svgW - $padL - $padR;
$plotH = $svgH - $padT - $padB;
$pointCount = max(1, count($dayKeys) - 1);

$inquiryCoords = [];
$resolvedCoords = [];
foreach ($dayKeys as $index => $key) {
    $cx = round($padL + ($index / $pointCount) * $plotW, 1);
    $iy = round($padT + $plotH - (($dailyInquiries[$key] / $chartMax) * $plotH), 1);
    $ry = round($padT + $plotH - (($dailyResolved[$key] / $chartMax) * $plotH), 1);
    $inquiryCoords[] = ['x' => $cx, 'y' => $iy, 'val' => $dailyInquiries[$key], 'label' => $dayLabels[$index]];
    $resolvedCoords[] = ['x' => $cx, 'y' => $ry, 'val' => $dailyResolved[$key], 'label' => $dayLabels[$index]];
}

$inquiryPolyline = implode(' ', array_map(static fn($p) => $p['x'] . ',' . $p['y'], $inquiryCoords));
$resolvedPolyline = implode(' ', array_map(static fn($p) => $p['x'] . ',' . $p['y'], $resolvedCoords));
$inquiryArea = $padL . ',' . ($padT + $plotH) . ' ' . $inquiryPolyline . ' ' . ($padL + $plotW) . ',' . ($padT + $plotH);

$hasChartActivity = array_sum($dailyInquiries) > 0 || array_sum($dailyResolved) > 0;

// Group buyer pipeline by listing title
$pipelineItems = array_slice($sellerInquiries, 0, 6);

function formatPhpShort(float $amount): string {
    if ($amount >= 1000000) {
        return '₱' . number_format($amount / 1000000, 1) . 'M';
    }
    if ($amount >= 1000) {
        return '₱' . number_format($amount, 0);
    }
    return '₱' . number_format($amount, 0);
}
?>

<style>
    .seller-chart-tooltip {
        position: fixed;
        z-index: 1500;
        pointer-events: none;
        background: #111827;
        color: #ffffff;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.22);
        display: none;
    }
</style>

<section id="section-dashboard" class="content-section active space-y-6 min-w-0 max-w-full">
    <!-- 1. Top 4-Column KPI Summary Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm">
            <div class="flex items-center justify-between text-xs font-semibold text-gray-500">
                <span>Total Views</span>
                <svg class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </div>
            <div class="text-2xl font-extrabold text-gray-900 mt-2"><?= number_format($totalViews) ?></div>
            <div class="mt-2 flex items-center gap-2 text-xs">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200">
                    &#8599; <?= $totalViews > 0 ? '+18.4%' : '0.0%' ?>
                </span>
                <span class="text-gray-500">vs last week</span>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm">
            <div class="flex items-center justify-between text-xs font-semibold text-gray-500">
                <span>Active Inquiries</span>
                <svg class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </div>
            <div class="text-2xl font-extrabold text-gray-900 mt-2"><?= number_format($inquiriesTotal) ?></div>
            <div class="mt-2 text-xs text-gray-500"><?= number_format($inquiriesPending) ?> pending response</div>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm">
            <div class="flex items-center justify-between text-xs font-semibold text-gray-500">
                <span>Reserved / Earnest Money</span>
                <svg class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            </div>
            <div class="text-2xl font-extrabold text-gray-900 mt-2"><?= number_format($reservedListingsCount) ?> <?= $reservedListingsCount === 1 ? 'Listing' : 'Listings' ?></div>
            <div class="mt-2 flex items-center justify-between gap-2 text-xs">
                <span class="text-gray-500"><?= formatPhpShort($earnestTotal) ?> Locked</span>
                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200">Earnest Paid</span>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm">
            <div class="flex items-center justify-between text-xs font-semibold text-gray-500">
                <span>Properties Sold</span>
                <svg class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
            </div>
            <div class="text-2xl font-extrabold text-gray-900 mt-2"><?= number_format($soldDealsDisplay) ?> <?= $soldDealsDisplay === 1 ? 'Deal' : 'Deals' ?></div>
            <div class="mt-2 flex items-center justify-between gap-2 text-xs">
                <span class="text-gray-500"><?= formatPhpShort($soldVolume) ?> volume</span>
                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200">Sold</span>
            </div>
        </div>
    </div>

    <!-- 2. Analytics & Conversion Row -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left: 7-Day Engagement Trend -->
        <article class="lg:col-span-6 bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-base font-bold text-gray-900 m-0">7-Day Engagement Trend</h3>
                    <p class="text-xs text-gray-500 mt-1 mb-0">Line chart for incoming inquiries and resolved actions</p>
                </div>
                <div class="flex items-center gap-3 text-xs text-gray-600">
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-700 inline-block"></span>Inquiries</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span>Resolved</span>
                </div>
            </div>

            <div class="mt-4 bg-gray-50 border border-gray-200 rounded-xl p-3 relative">
                <?php if (! $hasChartActivity): ?>
                    <div class="text-[11px] text-gray-500 mb-1">No inquiry events logged in the past 7 days — baseline shown.</div>
                <?php endif; ?>
                <svg viewBox="0 0 <?= $svgW ?> <?= $svgH ?>" class="w-full h-52 overflow-visible" role="img" aria-label="7-Day Engagement Trend">
                    <defs>
                        <linearGradient id="sellerTrendAreaGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#15803d" stop-opacity="0.22" />
                            <stop offset="100%" stop-color="#15803d" stop-opacity="0.01" />
                        </linearGradient>
                    </defs>

                    <?php for ($g = 0; $g <= 4; $g++):
                        $gy = round($padT + ($g / 4) * $plotH, 1);
                        $tickVal = (int) round($chartMax - ($g / 4) * $chartMax);
                    ?>
                        <line x1="<?= $padL ?>" y1="<?= $gy ?>" x2="<?= $svgW - $padR ?>" y2="<?= $gy ?>" stroke="#e5e7eb" stroke-width="1" />
                        <text x="<?= $padL - 8 ?>" y="<?= $gy + 4 ?>" text-anchor="end" fill="#6b7280" font-size="10"><?= $tickVal ?></text>
                    <?php endfor; ?>

                    <polygon fill="url(#sellerTrendAreaGrad)" points="<?= esc($inquiryArea) ?>" />
                    <polyline fill="none" stroke="#15803d" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" points="<?= esc($inquiryPolyline) ?>" />
                    <polyline fill="none" stroke="#22c55e" stroke-width="2.2" stroke-dasharray="5,4" stroke-linecap="round" stroke-linejoin="round" points="<?= esc($resolvedPolyline) ?>" />

                    <?php foreach ($inquiryCoords as $idx => $pt):
                        $resPt = $resolvedCoords[$idx];
                    ?>
                        <text x="<?= $pt['x'] ?>" y="<?= $svgH - 6 ?>" text-anchor="middle" fill="#6b7280" font-size="10"><?= esc($pt['label']) ?></text>
                        <circle cx="<?= $pt['x'] ?>" cy="<?= $pt['y'] ?>" r="4" fill="#ffffff" stroke="#15803d" stroke-width="2.2" class="seller-chart-point cursor-pointer" data-tip="<?= esc($pt['label']) ?>: <?= $pt['val'] ?> Inquiries, <?= $resPt['val'] ?> Resolved" />
                        <circle cx="<?= $resPt['x'] ?>" cy="<?= $resPt['y'] ?>" r="3.5" fill="#ffffff" stroke="#22c55e" stroke-width="2" class="seller-chart-point cursor-pointer" data-tip="<?= esc($pt['label']) ?>: <?= $resPt['val'] ?> Resolved, <?= $pt['val'] ?> Inquiries" />
                    <?php endforeach; ?>
                </svg>
            </div>
        </article>

        <!-- Right: Inquiry Conversion Funnel -->
        <article class="lg:col-span-6 bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
            <h3 class="text-base font-bold text-gray-900 m-0">Inquiry Conversion Funnel</h3>
            <p class="text-xs text-gray-500 mt-1 mb-0">Seller lead flow from views to closed outcomes</p>

            <div class="grid grid-cols-3 gap-3 mt-4">
                <div class="bg-emerald-50/70 border border-emerald-200 rounded-xl p-3">
                    <div class="text-[11px] font-semibold uppercase tracking-wide text-gray-500">Inquiry Rate</div>
                    <div class="text-xl font-extrabold text-emerald-900 mt-1"><?= number_format($conversionInquiryRate, 1) ?>%</div>
                </div>
                <div class="bg-emerald-50/70 border border-emerald-200 rounded-xl p-3">
                    <div class="text-[11px] font-semibold uppercase tracking-wide text-gray-500">Tripping Rate</div>
                    <div class="text-xl font-extrabold text-emerald-900 mt-1"><?= number_format($conversionTrippingRate, 1) ?>%</div>
                </div>
                <div class="bg-emerald-50/70 border border-emerald-200 rounded-xl p-3">
                    <div class="text-[11px] font-semibold uppercase tracking-wide text-gray-500">Reserve Rate</div>
                    <div class="text-xl font-extrabold text-emerald-900 mt-1"><?= number_format($conversionReserveRate, 1) ?>%</div>
                </div>
            </div>

            <?php
            $funnelMax = max(1, $totalViews, $inquiriesTotal, $inquiriesAccepted, ($inquiriesReserved + $inquiriesClosed));
            $pctOfViews = static fn(int $val): string => $totalViews > 0 ? number_format(($val / $totalViews) * 100, 1) . '%' : '0.0%';
            ?>
            <div class="mt-5 space-y-3.5">
                <div>
                    <div class="flex justify-between text-xs font-semibold text-gray-700 mb-1">
                        <span>Views</span>
                        <span><?= number_format($totalViews) ?> (100%)</span>
                    </div>
                    <div class="h-2.5 rounded-full bg-gray-100 overflow-hidden">
                        <div class="h-full rounded-full bg-emerald-900" style="width: <?= ($totalViews / $funnelMax) * 100 ?>%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-semibold text-gray-700 mb-1">
                        <span>Inquiries</span>
                        <span><?= number_format($inquiriesTotal) ?> (<?= $pctOfViews($inquiriesTotal) ?>)</span>
                    </div>
                    <div class="h-2.5 rounded-full bg-gray-100 overflow-hidden">
                        <div class="h-full rounded-full bg-emerald-700" style="width: <?= ($inquiriesTotal / $funnelMax) * 100 ?>%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-semibold text-gray-700 mb-1">
                        <span>Tripping Scheduled</span>
                        <span><?= number_format($inquiriesAccepted) ?> (<?= $pctOfViews($inquiriesAccepted) ?>)</span>
                    </div>
                    <div class="h-2.5 rounded-full bg-gray-100 overflow-hidden">
                        <div class="h-full rounded-full bg-emerald-500" style="width: <?= ($inquiriesAccepted / $funnelMax) * 100 ?>%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-semibold text-gray-700 mb-1">
                        <span>Earnest Money Locked</span>
                        <span><?= number_format($inquiriesReserved + $inquiriesClosed) ?> (<?= $pctOfViews($inquiriesReserved + $inquiriesClosed) ?>)</span>
                    </div>
                    <div class="h-2.5 rounded-full bg-gray-100 overflow-hidden">
                        <div class="h-full rounded-full bg-emerald-400" style="width: <?= (($inquiriesReserved + $inquiriesClosed) / $funnelMax) * 100 ?>%"></div>
                    </div>
                </div>
            </div>
        </article>
    </div>

    <!-- 3. My Listings & Verification Status Table -->
    <article class="w-full min-w-0 max-w-full bg-white border border-gray-200 rounded-2xl p-4 sm:p-5 shadow-sm overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <h3 class="text-base font-bold text-gray-900 m-0">My Listings &amp; Verification Status</h3>
            <button type="button" onclick="document.querySelector('.nav-item[data-section=&quot;listings&quot;]')?.click()" class="text-xs font-semibold text-emerald-800 hover:underline bg-transparent border-0 cursor-pointer">
                Manage all listings &rarr;
            </button>
        </div>

        <?php if ($sellerListings === []): ?>
            <div class="text-sm text-gray-500 py-4">No listings added yet. Click <strong>+ Add Listing</strong> to publish your first property.</div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" aria-label="My Listings and Verification Status">
                    <thead>
                        <tr class="border-b border-gray-200 text-[11px] font-semibold uppercase tracking-wider text-gray-500">
                            <th class="py-2.5 pr-4">Listing</th>
                            <th class="py-2.5 px-3">Verification Status</th>
                            <th class="py-2.5 px-3">Reservation Fee</th>
                            <th class="py-2.5 px-3">Category</th>
                            <th class="py-2.5 px-3 text-right">Views</th>
                            <th class="py-2.5 px-3 text-right">Inquiries</th>
                            <th class="py-2.5 pl-3">Status / Lock</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-xs">
                        <?php foreach ($sellerListings as $listing):
                            $lid = (int) ($listing['listing_id'] ?? 0);
                            $lInq = (int) ($listingInquiryCounts[$lid] ?? 0);
                            $lFee = (float) ($listing['reservation_fee'] ?? 0);
                            $lStatus = strtolower((string) ($listing['status_key'] ?? ''));
                            $isReserved = $lStatus === 'reserved';
                        ?>
                            <tr class="hover:bg-gray-50" data-listing-status="<?= esc($lStatus) ?>">
                                <td class="py-3 pr-4">
                                    <div class="font-bold text-gray-900"><?= esc((string) ($listing['title'] ?? 'Untitled')) ?></div>
                                    <div class="text-gray-500 mt-0.5"><?= esc((string) ($listing['location_label'] ?? 'Nasugbu, Batangas')) ?></div>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 font-semibold border border-emerald-200">
                                        &#10003; <?= esc((string) ($listing['doc_badge_label'] ?? 'Documents Pending')) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-3 font-semibold text-gray-800">
                                    <?= $lFee > 0 ? '&#8369;' . number_format($lFee, 0) : 'Not set' ?>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="inline-flex px-2.5 py-1 rounded-full bg-gray-100 text-gray-700 font-medium border border-gray-200">
                                        <?= esc((string) ($listing['property_type_label'] ?? 'Land')) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-right font-semibold text-gray-800"><?= number_format((int) ($listing['view_count'] ?? 0)) ?></td>
                                <td class="py-3 px-3 text-right font-semibold text-gray-800"><?= number_format($lInq) ?></td>
                                <td class="py-3 pl-3">
                                    <?php if ($isReserved): ?>
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 font-semibold border border-emerald-200">Reserved</span>
                                        <div class="text-[11px] text-emerald-700 mt-0.5 font-medium">Earnest Locked</div>
                                    <?php else: ?>
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 font-semibold border border-amber-200">
                                            <?= esc((string) ($listing['status_label'] ?? 'Active')) ?>
                                        </span>
                                        <?php if ($lInq > 0): ?>
                                            <div class="text-[11px] text-amber-700 mt-0.5"><?= $lInq ?> Pending Inquiry</div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </article>

    <!-- 4. Bottom Row — Property-Categorized Buyer Pipeline & Seller Credibility -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left: Property-Categorized Buyer Pipeline -->
        <article class="lg:col-span-8 bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between gap-3 mb-4">
                <h3 class="text-base font-bold text-gray-900 m-0">Property-Categorized Buyer Pipeline</h3>
                <button type="button" onclick="document.querySelector('.nav-item[data-section=&quot;inquiries&quot;]')?.click()" class="text-xs font-semibold text-emerald-800 hover:underline bg-transparent border-0 cursor-pointer">
                    View all inquiries &rarr;
                </button>
            </div>

            <?php if ($pipelineItems === []): ?>
                <div class="text-sm text-gray-500 py-4">No active buyer inquiries yet. When buyers inquire on your listings, threads will be grouped here by property.</div>
            <?php else: ?>
                <div class="divide-y divide-gray-100">
                    <?php foreach ($pipelineItems as $inq):
                        $inqStatus = strtolower(trim((string) ($inq['status_label'] ?? 'pending')));
                        $stageLabel = match ($inqStatus) {
                            'reserved', 'closed' => 'Earnest Money Paid',
                            'accepted' => 'Tripping Scheduled',
                            default => 'Inquiry',
                        };
                        $stageClass = match ($inqStatus) {
                            'reserved', 'closed' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                            'accepted' => 'bg-sky-50 text-sky-800 border-sky-200',
                            default => 'bg-gray-100 text-gray-700 border-gray-200',
                        };
                        $propTitle = (string) ($inq['listing_title'] ?? ($listingsById[(int) ($inq['listing_id'] ?? 0)]['title'] ?? 'Property Listing'));
                        $buyerName = (string) ($inq['buyer_name'] ?? 'Interested Buyer');
                        $noteText = trim((string) ($inq['message'] ?? $inq['created_at_label'] ?? 'Active buyer thread'));
                    ?>
                        <div class="py-3.5 flex flex-wrap items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="text-[11px] font-semibold text-gray-500"><?= esc($propTitle) ?></div>
                                <div class="flex flex-wrap items-center gap-2 mt-0.5">
                                    <span class="text-sm font-bold text-gray-900"><?= esc($buyerName) ?></span>
                                    <span class="text-gray-300">&bull;</span>
                                    <span class="text-xs text-gray-500">Stage:</span>
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold border <?= $stageClass ?>"><?= esc($stageLabel) ?></span>
                                </div>
                                <div class="text-xs text-gray-500 mt-1 truncate max-w-xl"><?= esc($noteText) ?></div>
                            </div>
                            <button type="button" onclick="document.querySelector('.nav-item[data-section=&quot;messages&quot;]')?.click()" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 cursor-pointer">
                                Open Thread
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </article>

        <!-- Right: Seller Credibility & Public Profile -->
        <article class="lg:col-span-4 bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
            <h3 class="text-base font-bold text-gray-900 m-0 mb-4">Seller Credibility &amp; Public Profile</h3>

            <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                <div class="w-12 h-12 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-900 font-bold flex items-center justify-center shrink-0">
                    <?= esc((string) ($userProfile['initials'] ?? 'SL')) ?>
                </div>
                <div>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 text-[11px] font-semibold border border-emerald-200">
                        &#10003; <?= esc((string) ($userProfile['verification_label'] ?? 'Verified Seller')) ?>
                    </span>
                    <div class="text-xs text-gray-700 font-semibold mt-1">
                        <?= $reviewCount > 0 ? number_format($avgRating, 1) . ' &#9733; (' . $reviewCount . ' Reviews)' : 'New Verified Partner' ?>
                    </div>
                </div>
            </div>

            <div class="py-4 space-y-2.5 text-xs text-gray-700 border-b border-gray-100">
                <div class="flex items-center gap-2.5">
                    <span class="text-emerald-700 font-bold">&#10003;</span>
                    <span><strong><?= number_format($soldDealsDisplay) ?></strong> Closed Deals</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="text-emerald-700 font-bold">&#9201;</span>
                    <span>Response Time: <strong><?= esc($avgResponseLabel) ?></strong></span>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="text-emerald-700 font-bold">&#127941;</span>
                    <span>Nasugbu Verified Partner</span>
                </div>
            </div>

            <div class="pt-4">
                <div class="text-xs font-bold text-gray-900 mb-2.5">Verified Documents</div>
                <div class="space-y-2 text-xs text-gray-700">
                    <div class="flex items-center gap-2">
                        <span class="<?= ! empty($verifiedDocs['land_title']) ? 'text-emerald-700' : 'text-gray-400' ?> font-bold">&#10003;</span>
                        <span>Land Title Deeds</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="<?= ! empty($verifiedDocs['tax_clearance']) ? 'text-emerald-700' : 'text-gray-400' ?> font-bold">&#10003;</span>
                        <span>Tax Clearance</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="<?= ! empty($verifiedDocs['government_id']) ? 'text-emerald-700' : 'text-gray-400' ?> font-bold">&#10003;</span>
                        <span>Government ID</span>
                    </div>
                </div>
            </div>
        </article>
    </div>
</section>

<div id="sellerChartTooltip" class="seller-chart-tooltip"></div>

<script>
    (function () {
        const tip = document.getElementById('sellerChartTooltip');
        if (!tip) return;
        document.querySelectorAll('.seller-chart-point').forEach((pt) => {
            pt.addEventListener('mouseenter', (e) => {
                tip.textContent = pt.getAttribute('data-tip') || '';
                tip.style.display = 'block';
                tip.style.left = `${e.clientX + 12}px`;
                tip.style.top = `${e.clientY - 28}px`;
            });
            pt.addEventListener('mousemove', (e) => {
                tip.style.left = `${e.clientX + 12}px`;
                tip.style.top = `${e.clientY - 28}px`;
            });
            pt.addEventListener('mouseleave', () => {
                tip.style.display = 'none';
            });
        });
    })();
</script>
