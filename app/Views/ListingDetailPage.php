<?php
$title = trim((string) ($listing['title'] ?? 'Untitled Listing'));
$price = (float) ($listing['price'] ?? 0);
$area = (float) ($listing['developing_area'] ?? 0);
$pricePerSqm = $area > 0 ? $price / $area : 0;
$description = trim((string) ($listing['description'] ?? 'No description provided.'));
$mainImage = $images[0] ?? base_url('default1.png');
$sellerName = (string) ($seller['name'] ?? 'Seller');
$sellerInitials = (string) ($seller['initials'] ?? 'LS');
$sellerAvatar = (string) ($seller['avatar_url'] ?? '');
$sellerVerified = ! empty($seller['verified']);
$sellerMemberSince = (string) ($seller['member_since'] ?? 'N/A');
$isVerified = ! empty($isVerifiedListing);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?> | Landly</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen text-slate-800">
    <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3.5 flex items-center justify-between">
            <a href="<?= base_url('/') ?>" class="inline-flex items-center gap-2 font-bold text-lg text-emerald-900">
                <svg width="26" height="26" viewBox="0 0 36 36" fill="none"><path d="M6 4H13V25H30V32H6V4Z" fill="#134E35"/><path d="M15 4H21V18H30V23H15V4Z" fill="#228B5B"/></svg>
                <span>Landly</span>
            </a>
            <div class="flex items-center gap-3">
                <a href="<?= base_url('/') ?>" class="text-sm font-medium text-gray-600 hover:text-emerald-800">Browse Marketplace</a>
                <?php if (session()->get('logged_in')): ?>
                    <a href="<?= base_url('buyer/dashboard') ?>" class="px-4 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-semibold">Dashboard</a>
                <?php else: ?>
                    <a href="<?= base_url('auth') ?>" class="px-4 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-semibold">Sign In</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left Gallery & Specs -->
            <div class="lg:col-span-8 space-y-6">
                <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-xs">
                    <div class="aspect-[16/9] bg-gray-100 overflow-hidden">
                        <img src="<?= esc($mainImage) ?>" alt="<?= esc($title) ?>" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='<?= base_url('default1.png') ?>';">
                    </div>
                    <?php if (count($images) > 1): ?>
                        <div class="p-3 flex gap-2 overflow-x-auto bg-gray-50 border-t border-gray-100">
                            <?php foreach ($images as $img): ?>
                                <img src="<?= esc($img) ?>" alt="" class="w-20 h-14 rounded-lg object-cover border border-gray-200" onerror="this.style.display='none';">
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-xs space-y-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <?php if ($isVerified): ?>
                            <span class="bg-emerald-50 text-emerald-800 border border-emerald-200 px-3 py-1 rounded-full text-xs font-semibold inline-flex items-center gap-1">
                                &#10003; Admin-Verified Listing
                            </span>
                        <?php endif; ?>
                        <span class="bg-slate-100 text-slate-800 border border-slate-200 px-3 py-1 rounded-full text-xs font-semibold">
                            <?= esc($documentStatusLabel ?? 'Clean Title') ?>
                        </span>
                        <span class="bg-slate-100 text-slate-700 px-3 py-1 rounded-full text-xs font-medium">
                            <?= esc($propertyTypeLabel ?? 'Land') ?>
                        </span>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900"><?= esc($title) ?></h1>
                            <p class="text-sm text-gray-600 mt-1"><?= esc($locationLabel ?? 'Nasugbu, Batangas') ?></p>
                        </div>
                        <div class="sm:text-right">
                            <div class="text-2xl font-bold text-emerald-900">&#8369;<?= number_format($price, 2) ?></div>
                            <?php if ($pricePerSqm > 0): ?>
                                <div class="text-xs text-gray-500">&#8369;<?= number_format($pricePerSqm, 0) ?> / sqm</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-3 border-t border-gray-100 text-sm">
                        <div class="bg-gray-50 rounded-xl p-3">
                            <div class="text-xs text-gray-500">Lot Area</div>
                            <div class="font-semibold text-gray-900"><?= $area > 0 ? number_format($area) . ' sqm' : 'N/A' ?></div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-3">
                            <div class="text-xs text-gray-500">Property Type</div>
                            <div class="font-semibold text-gray-900"><?= esc($propertyTypeLabel ?? 'Land') ?></div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-3">
                            <div class="text-xs text-gray-500">Title Status</div>
                            <div class="font-semibold text-gray-900"><?= esc($documentStatusLabel ?? 'Clean Title') ?></div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-3">
                            <div class="text-xs text-gray-500">Municipality</div>
                            <div class="font-semibold text-gray-900"><?= esc((string) ($listing['city'] ?? 'Nasugbu')) ?></div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-gray-100">
                        <h2 class="text-sm font-bold text-gray-900 mb-2">Property Description</h2>
                        <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line"><?= esc($description) ?></p>
                    </div>
                </div>
            </div>

            <!-- Right Seller Profile Card -->
            <div class="lg:col-span-4 space-y-4">
                <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-xs space-y-4">
                    <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Listed By</div>
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-full bg-emerald-800 text-white flex items-center justify-center font-bold overflow-hidden shrink-0">
                            <?php if ($sellerAvatar !== ''): ?>
                                <img src="<?= esc($sellerAvatar) ?>" alt="<?= esc($sellerName) ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <?= esc($sellerInitials) ?>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div class="font-bold text-gray-900"><?= esc($sellerName) ?></div>
                            <div class="text-xs text-gray-500">Member since <?= esc($sellerMemberSince) ?></div>
                        </div>
                    </div>

                    <?php if ($sellerVerified): ?>
                        <div class="bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-xl px-3 py-2 text-xs font-semibold inline-flex items-center gap-1.5 w-full">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            <span>&#10003; Verified Seller</span>
                        </div>
                    <?php endif; ?>

                    <a href="<?= base_url(session()->get('logged_in') ? 'buyer/dashboard' : 'auth') ?>"
                        class="block w-full text-center px-4 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-semibold transition">
                        Inquire About This Lot
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
