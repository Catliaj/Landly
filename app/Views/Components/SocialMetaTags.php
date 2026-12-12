<?php
$defaultTitle = 'Landly | Find & Secure Verified Land in Nasugbu';
$defaultDesc = 'Browse and secure admin-verified land listings, agricultural farm lots, and residential plots in Nasugbu, Batangas. Transparent pricing, direct owner contact, and verified title verification.';
$resolvedPageTitle = $page_title ?? $defaultTitle;
$resolvedMetaTitle = $meta_title ?? $resolvedPageTitle;
$resolvedMetaDesc = $meta_description ?? $defaultDesc;
$resolvedOgImage = ! empty($og_image) ? (string) $og_image : base_url('assets/images/og-preview.jpg');
$resolvedUrl = current_url();
?>
<!-- Primary Meta Tags -->
<title><?= esc($resolvedPageTitle) ?></title>
<meta name="title" content="<?= esc($resolvedMetaTitle) ?>">
<meta name="description" content="<?= esc($resolvedMetaDesc) ?>">
<meta name="keywords" content="land for sale nasugbu, agricultural land batangas, farm lot nasugbu, landly site, verified land listings, raw land philippines">
<meta name="robots" content="index, follow">

<!-- Open Graph / Facebook / Messenger / Viber -->
<meta property="og:type" content="website">
<meta property="og:url" content="<?= esc($resolvedUrl) ?>">
<meta property="og:title" content="<?= esc($resolvedMetaTitle) ?>">
<meta property="og:description" content="<?= esc($resolvedMetaDesc) ?>">
<meta property="og:image" content="<?= esc($resolvedOgImage) ?>">
<meta property="og:image:secure_url" content="<?= esc($resolvedOgImage) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:alt" content="Landly - Verified Land Marketplace in Nasugbu, Batangas">
<meta property="og:site_name" content="Landly">
<meta property="og:locale" content="en_PH">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:url" content="<?= esc($resolvedUrl) ?>">
<meta name="twitter:title" content="<?= esc($resolvedMetaTitle) ?>">
<meta name="twitter:description" content="<?= esc($resolvedMetaDesc) ?>">
<meta name="twitter:image" content="<?= esc($resolvedOgImage) ?>">

<!-- Favicon & Brand Icons -->
<link rel="icon" type="image/png" href="<?= base_url('favicon.png') ?>">
<link rel="apple-touch-icon" href="<?= base_url('apple-touch-icon.png') ?>">
