<?php
$sidebarCounts = $sidebarCounts ?? [
    'listings_total' => 0,
    'accepted_inquiries' => 0,
    'unread_messages' => 0,
];
$listingCounts = $listingCounts ?? ['all' => 0];
$userProfile = $userProfile ?? [
    'full_name' => 'Seller',
    'email' => 'N/A',
    'avatar_url' => '',
    'initials' => 'NA',
    'account_status_label' => 'Inactive Seller',
    'verification_label' => 'Not Verified',
    'verification_class' => 'pending',
];
$isSellerVerified = (($userProfile['verification_class'] ?? 'pending') === 'verified');
$verificationErrorFlash = session()->getFlashdata('verification_error');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Seller Dashboard | Landly</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { corePlugins: { preflight: false } };</script>
    <script src="<?= base_url('js/landly-modal.js') ?>"></script>
    <style>
        :root {
            --green-900: #0d2818;
            --green-800: #1a4d2e;
            --green-700: #2d6a4f;
            --green-600: #40916c;
            --cream-100: #fefae0;
            --cream-200: #f5f0d6;
            --accent: #95d5b2;
            --accent-dark: #74c69d;
            --text-dark: #0d2818;
            --sidebar-width: 280px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Inter", system-ui, sans-serif;
        }

        body {
            background-color: var(--green-900);
            color: var(--cream-100);
            line-height: 1.6;
            overflow-x: hidden;
            min-height: 100vh;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image:
                radial-gradient(circle at 20% 30%, rgba(149, 213, 178, 0.03) 0%, transparent 25%),
                radial-gradient(circle at 80% 70%, rgba(149, 213, 178, 0.025) 0%, transparent 30%),
                radial-gradient(circle at 50% 50%, rgba(45, 106, 79, 0.15) 0%, transparent 50%),
                url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%2395d5b2' fill-opacity='0.015'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
        }

        /* === ANIMATIONS === */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.8; }
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        /* === LAYOUT === */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        /* === SIDEBAR === */
        .sidebar {
            --bs-offcanvas-width: var(--sidebar-width);
            width: var(--sidebar-width);
            background: linear-gradient(180deg, rgba(45, 106, 79, 0.95) 0%, rgba(13, 40, 24, 0.98) 100%);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(149, 213, 178, 0.15);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1045;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
            border-top: none;
        }

        .sidebar.offcanvas {
            padding: 0;
            color: var(--cream-100);
        }

        .sidebar .offcanvas-body {
            flex: 1;
            min-height: 0;
            overflow: hidden;
        }

        .sidebar .offcanvas-header {
            padding: 18px 20px;
            border-bottom: 1px solid rgba(149, 213, 178, 0.1);
        }

        .sidebar .btn-close {
            filter: invert(1);
            opacity: 0.9;
        }

        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(149, 213, 178, 0.1);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: inherit;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100px;
            max-width: 100px;
            height: auto;
            max-height: 100px;
            overflow: hidden;
            animation: pulse 3s ease-in-out infinite;
        }

        .brand-badge .brand-logo {
            width: 100px;
            height: 100%;
            max-height: 100px;
            object-fit: contain;
            display: block;
        }

        .brand-text {
            font-weight: 700;
            font-size: 1.3rem;
            letter-spacing: -0.5px;
        }

        .brand-subtitle {
            font-size: 0.7rem;
            color: var(--accent);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-top: 2px;
        }

        /* User Profile */
        .user-profile {
            padding: 20px;
            border-bottom: 1px solid rgba(149, 213, 178, 0.1);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
            display: grid;
            place-items: center;
            font-weight: 600;
            color: var(--green-900);
            font-size: 1.1rem;
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            display: block;
        }

        .user-details h4 {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--cream-100);
        }

        .user-details span {
            font-size: 0.75rem;
            color: rgba(245, 245, 220, 0.6);
        }

        .verification-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 8px;
            background: rgba(46, 204, 113, 0.2);
            border: 1px solid rgba(46, 204, 113, 0.4);
            border-radius: 12px;
            font-size: 0.65rem;
            color: #2ecc71;
            margin-top: 6px;
        }

        .verification-badge.pending {
            background: rgba(241, 196, 15, 0.2);
            border-color: rgba(241, 196, 15, 0.4);
            color: #f1c40f;
        }

        /* Navigation */
        .sidebar-nav {
            flex: 1 1 auto;
            min-height: 0;
            padding: 20px 0;
            overflow-y: auto;
        }

        .nav-section {
            margin-bottom: 25px;
        }

        .nav-section-title {
            padding: 0 20px;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(245, 245, 220, 0.4);
            margin-bottom: 10px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 20px;
            color: rgba(245, 245, 220, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            cursor: pointer;
        }

        .nav-item::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: var(--accent);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .nav-item:hover {
            background: rgba(210, 180, 140, 0.08);
            color: var(--cream-100);
        }

        .nav-item:hover::before {
            transform: scaleY(1);
        }

        .nav-item.active {
            background: rgba(210, 180, 140, 0.12);
            color: var(--accent);
        }

        .nav-item.active::before {
            transform: scaleY(1);
        }

        .nav-item svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
            stroke-width: 1.8;
            fill: none;
        }

        .nav-item span {
            font-size: 0.9rem;
            font-weight: 500;
        }

        .nav-badge {
            margin-left: auto;
            padding: 2px 8px;
            background: var(--accent);
            color: var(--green-900);
            border-radius: 10px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        /* Sidebar Footer */
        .sidebar-footer {
            flex-shrink: 0;
            margin-top: auto;
            padding: 20px;
            border-top: 1px solid rgba(210, 180, 140, 0.1);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 12px;
            background: rgba(231, 76, 60, 0.15);
            border: 1px solid rgba(231, 76, 60, 0.3);
            border-radius: 12px;
            color: #e74c3c;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: rgba(231, 76, 60, 0.25);
            border-color: rgba(231, 76, 60, 0.5);
        }

        .logout-btn svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            stroke-width: 2;
            fill: none;
        }

        /* === MAIN CONTENT === */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 30px;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        /* Top Bar */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            animation: fadeInUp 0.5s ease;
        }

        .page-title h1 {
            font-family: 'Playfair Display', Georgia, serif;
            font-style: italic;
            font-size: 2rem;
            font-weight: 600;
            color: var(--cream-100);
        }

        .page-title p {
            color: rgba(245, 245, 220, 0.6);
            font-size: 0.9rem;
            margin-top: 4px;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 18px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(210, 180, 140, 0.2);
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .search-box:focus-within {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(210, 180, 140, 0.1);
        }

        .search-box input {
            background: none;
            border: none;
            color: var(--cream-100);
            font-size: 0.9rem;
            width: 200px;
            outline: none;
        }

        .search-box input::placeholder {
            color: rgba(245, 245, 220, 0.4);
        }

        .search-box svg {
            width: 18px;
            height: 18px;
            stroke: rgba(245, 245, 220, 0.5);
            stroke-width: 2;
            fill: none;
        }

        .notification-btn {
            position: relative;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(210, 180, 140, 0.2);
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .notification-btn:hover {
            background: rgba(210, 180, 140, 0.1);
            border-color: var(--accent);
        }

        .notification-btn svg {
            width: 20px;
            height: 20px;
            stroke: var(--cream-100);
            stroke-width: 2;
            fill: none;
        }

        .notification-dot {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 8px;
            height: 8px;
            background: #e74c3c;
            border-radius: 50%;
            animation: pulse 2s ease infinite;
        }

        .notification-wrapper {
            position: relative;
        }

        .notification-count {
            position: absolute;
            top: 6px;
            right: 4px;
            min-width: 18px;
            height: 18px;
            padding: 0 4px;
            border-radius: 999px;
            background: #e74c3c;
            color: #fff;
            font-size: 0.68rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .notification-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: min(420px, 92vw);
            max-height: 70vh;
            overflow: hidden;
            border-radius: 16px;
            border: 1px solid rgba(210, 180, 140, 0.3);
            background: linear-gradient(160deg, rgba(32, 19, 10, 0.98), rgba(55, 36, 24, 0.97));
            backdrop-filter: blur(10px);
            box-shadow: 0 18px 44px rgba(0, 0, 0, 0.42);
            z-index: 1100;
        }

        .notification-dropdown[hidden] {
            display: none;
        }

        .notification-dropdown-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            border-bottom: 1px solid rgba(210, 180, 140, 0.2);
        }

        .notification-dropdown-title {
            color: var(--cream-100);
            font-size: 0.9rem;
            font-weight: 600;
            margin: 0;
        }

        .notification-action-btn {
            border: 1px solid rgba(210, 180, 140, 0.3);
            border-radius: 10px;
            background: rgba(210, 180, 140, 0.12);
            color: var(--cream-100);
            padding: 6px 10px;
            font-size: 0.75rem;
            cursor: pointer;
        }

        .notification-action-btn:hover {
            background: rgba(210, 180, 140, 0.22);
        }

        .notification-list {
            max-height: 58vh;
            overflow-y: auto;
            padding: 8px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .notification-item {
            border: 1px solid rgba(210, 180, 140, 0.2);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.03);
            padding: 10px;
            cursor: pointer;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .notification-item:hover {
            border-color: rgba(210, 180, 140, 0.5);
            background: rgba(210, 180, 140, 0.08);
        }

        .notification-item.unread {
            border-color: rgba(231, 76, 60, 0.55);
        }

        .notification-item-main {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            align-items: flex-start;
        }

        .notification-message {
            color: var(--cream-100);
            font-size: 0.86rem;
            line-height: 1.35;
            margin: 0;
        }

        .notification-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 6px;
            color: rgba(245, 245, 220, 0.68);
            font-size: 0.72rem;
        }

        .notification-type-pill {
            padding: 2px 8px;
            border-radius: 999px;
            border: 1px solid rgba(210, 180, 140, 0.35);
            background: rgba(210, 180, 140, 0.12);
            font-size: 0.68rem;
            text-transform: capitalize;
        }

        .notification-detail {
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px dashed rgba(210, 180, 140, 0.22);
            color: rgba(245, 245, 220, 0.8);
            font-size: 0.74rem;
            display: none;
        }

        .notification-item.expanded .notification-detail {
            display: block;
        }

        .notification-empty,
        .notification-loading {
            text-align: center;
            color: rgba(245, 245, 220, 0.74);
            padding: 18px 10px;
            font-size: 0.82rem;
        }

        /* === DASHBOARD STATS === */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
            animation: fadeInUp 0.6s ease;
        }

        .stat-card {
            padding: 24px;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.02));
            border: 1px solid rgba(210, 180, 140, 0.15);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            transition: all 0.4s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: rgba(210, 180, 140, 0.3);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(210, 180, 140, 0.2), rgba(210, 180, 140, 0.05));
            border: 1px solid rgba(210, 180, 140, 0.3);
            display: grid;
            place-items: center;
        }

        .stat-icon svg {
            width: 24px;
            height: 24px;
            stroke: var(--accent);
            stroke-width: 1.8;
            fill: none;
        }

        .stat-trend {
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 4px 8px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .stat-trend.up {
            background: rgba(46, 204, 113, 0.15);
            color: #2ecc71;
        }

        .stat-trend.down {
            background: rgba(231, 76, 60, 0.15);
            color: #e74c3c;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--cream-100);
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.85rem;
            color: rgba(245, 245, 220, 0.6);
        }

        /* === CONTENT SECTIONS === */
        .content-section {
            display: none;
            animation: fadeInUp 0.5s ease;
        }

        .content-section.active {
            display: block;
        }

        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
        }

        /* Cards */
        .content-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.02));
            border: 1px solid rgba(210, 180, 140, 0.15);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            overflow: hidden;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 24px;
            border-bottom: 1px solid rgba(210, 180, 140, 0.1);
        }

        .card-header h3 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--cream-100);
        }

        .card-header-action {
            padding: 6px 14px;
            background: rgba(210, 180, 140, 0.1);
            border: 1px solid rgba(210, 180, 140, 0.3);
            border-radius: 8px;
            color: var(--accent);
            font-size: 0.8rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .card-header-action:hover {
            background: rgba(210, 180, 140, 0.2);
        }

        .card-body {
            padding: 20px 24px;
        }

        /* Recent Listings */
        .listing-item {
            display: flex;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid rgba(210, 180, 140, 0.08);
        }

        .listing-item:last-child {
            border-bottom: none;
        }

        .listing-thumb {
            width: 80px;
            height: 60px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--green-700), var(--green-800));
            overflow: hidden;
        }

        .listing-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .listing-info {
            flex: 1;
        }

        .listing-info h4 {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--cream-100);
            margin-bottom: 4px;
        }

        .listing-meta {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 0.8rem;
            color: rgba(245, 245, 220, 0.5);
        }

        .listing-meta span {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .listing-price {
            font-size: 1rem;
            font-weight: 700;
            color: var(--accent);
        }

        .listing-status {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .listing-status.active {
            background: rgba(46, 204, 113, 0.15);
            color: #2ecc71;
        }

        .listing-status.pending {
            background: rgba(241, 196, 15, 0.15);
            color: #f1c40f;
        }

        .listing-status.sold {
            background: rgba(155, 89, 182, 0.15);
            color: #9b59b6;
        }

        .listing-status.available {
            background: rgba(46, 204, 113, 0.15);
            color: #2ecc71;
        }

        .listing-status.inquiry {
            background: rgba(52, 152, 219, 0.15);
            color: #5dade2;
        }

        .listing-status.reserved {
            background: rgba(241, 196, 15, 0.15);
            color: #f4d03f;
        }

        .listing-status.closed {
            background: rgba(231, 76, 60, 0.15);
            color: #ec7063;
        }

        .listing-status.rejected {
            background: rgba(231, 76, 60, 0.22);
            color: #ff9b8f;
        }

        .verification-status {
            position: static;
            display: inline-flex;
            align-items: center;
            width: fit-content;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.2);
        }

        .verification-status.verified {
            background: rgba(46, 204, 113, 0.2);
            color: #7ef0a3;
        }

        .verification-status.pending {
            background: rgba(241, 196, 15, 0.22);
            color: #ffe082;
        }

        .verification-status.rejected {
            background: rgba(231, 76, 60, 0.24);
            color: #ffb3a8;
        }

        /* Activity Feed */
        .activity-item {
            display: flex;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid rgba(210, 180, 140, 0.08);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(210, 180, 140, 0.1);
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .activity-icon svg {
            width: 16px;
            height: 16px;
            stroke: var(--accent);
            stroke-width: 2;
            fill: none;
        }

        .activity-content p {
            font-size: 0.85rem;
            color: var(--cream-100);
            margin-bottom: 2px;
        }

        .activity-content span {
            font-size: 0.75rem;
            color: rgba(245, 245, 220, 0.4);
        }

        /* === MY LISTINGS SECTION === */
        .listings-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .toolbar-filters {
            display: flex;
            gap: 10px;
        }

        .filter-btn {
            padding: 8px 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(210, 180, 140, 0.2);
            border-radius: 10px;
            color: rgba(245, 245, 220, 0.7);
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: rgba(210, 180, 140, 0.15);
            border-color: var(--accent);
            color: var(--accent);
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: linear-gradient(135deg, var(--accent) 0%, #c9a86c 100%);
            border: none;
            border-radius: 12px;
            color: var(--green-900);
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(210, 180, 140, 0.4);
        }

        .btn-primary svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            stroke-width: 2;
            fill: none;
        }

        .listings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }

        .listing-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.02));
            border: 1px solid rgba(210, 180, 140, 0.15);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .listing-card[data-verification-status="verified"] {
            border-color: rgba(46, 204, 113, 0.24);
        }

        .listing-card[data-verification-status="pending"] {
            border-color: rgba(241, 196, 15, 0.28);
        }

        .listing-card[data-verification-status="rejected"] {
            border-color: rgba(231, 76, 60, 0.32);
        }

        .listing-card:hover {
            transform: translateY(-8px);
            border-color: rgba(210, 180, 140, 0.3);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
        }

        .listing-card.is-hidden {
            display: none;
        }

        .listing-card-image {
            height: 180px;
            background: linear-gradient(135deg, var(--green-700), var(--green-800));
            position: relative;
            overflow: hidden;
        }

        .listing-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .listing-card-badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .listing-card-badges {
            position: absolute;
            top: 15px;
            left: 15px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            max-width: calc(100% - 90px);
        }

        .listing-card-actions {
            position: absolute;
            top: 15px;
            right: 15px;
            display: flex;
            gap: 8px;
        }

        .listing-card-action {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(15, 27, 27, 0.8);
            backdrop-filter: blur(10px);
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .listing-card-action:hover {
            background: var(--accent);
        }

        .listing-card-action svg {
            width: 16px;
            height: 16px;
            stroke: var(--cream-100);
            stroke-width: 2;
            fill: none;
        }

        .listing-card-action:hover svg {
            stroke: var(--green-900);
        }

        .seller-listing-modal {
            position: fixed;
            inset: 0;
            z-index: 2500;
            display: none;
            place-items: start center;
            padding: 32px 20px;
            overflow: hidden;
        }

        .seller-listing-modal.is-open {
            display: grid;
        }

        .seller-listing-modal-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(5, 18, 18, 0.72);
            backdrop-filter: blur(3px);
        }

        .seller-listing-modal-dialog {
            position: relative;
            width: min(920px, calc(100vw - 32px));
            max-height: min(88vh, 760px);
            overflow-y: auto;
            overscroll-behavior: contain;
            border-radius: 20px;
            border: 1px solid rgba(149, 213, 178, 0.28);
            background: linear-gradient(160deg, rgba(16, 34, 29, 0.98) 0%, rgba(10, 24, 22, 0.98) 100%);
            box-shadow: 0 24px 50px rgba(0, 0, 0, 0.45);
            padding: 22px;
            margin: 0 auto;
            transform: translateX(100px);
        }

        .seller-listing-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .seller-listing-modal-header h3 {
            margin: 0;
            color: var(--cream-100);
            font-size: 1.25rem;
            font-weight: 700;
        }

        .seller-listing-modal-close {
            border: 0;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(149, 213, 178, 0.14);
            color: var(--cream-100);
            font-size: 1.4rem;
            line-height: 1;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .seller-listing-modal-close:hover {
            background: rgba(149, 213, 178, 0.24);
            color: var(--accent);
        }

        .seller-listing-modal-status {
            border: 1px solid rgba(149, 213, 178, 0.24);
            border-radius: 12px;
            padding: 10px 12px;
            background: rgba(149, 213, 178, 0.08);
            color: var(--cream-100);
            font-size: 0.88rem;
            line-height: 1.45;
        }

        .seller-listing-modal-status.is-loading {
            border-color: rgba(93, 173, 226, 0.38);
            background: rgba(93, 173, 226, 0.12);
            color: #d6ecff;
        }

        .seller-listing-modal-status.is-success {
            border-color: rgba(46, 204, 113, 0.42);
            background: rgba(46, 204, 113, 0.12);
            color: #b7f7cf;
        }

        .seller-listing-modal-status.is-error {
            border-color: rgba(231, 76, 60, 0.45);
            background: rgba(231, 76, 60, 0.12);
            color: #ffd2cc;
        }

        .seller-listing-modal.is-busy .seller-listing-modal-close,
        .seller-listing-modal.is-busy [data-modal-close="edit"] {
            opacity: 0.55;
            pointer-events: none;
        }

        .seller-delete-dialog {
            width: min(540px, 100%);
        }

        .seller-delete-warning {
            margin-bottom: 20px;
            padding: 14px 16px;
            border-radius: 14px;
            border: 1px solid rgba(231, 76, 60, 0.36);
            background: rgba(231, 76, 60, 0.12);
            color: #ffd2cc;
        }

        .seller-delete-warning p {
            margin: 0;
            line-height: 1.5;
        }

        .seller-delete-warning p + p {
            margin-top: 6px;
            color: rgba(255, 232, 226, 0.9);
            font-size: 0.92rem;
        }

        .listing-card-content {
            padding: 20px;
        }

        .listing-card-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--cream-100);
            margin-bottom: 8px;
        }

        .listing-card-location {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            color: rgba(245, 245, 220, 0.6);
            margin-bottom: 12px;
        }

        .listing-card-location svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            stroke-width: 2;
            fill: none;
        }

        .listing-card-details {
            display: flex;
            gap: 20px;
            padding: 12px 0;
            border-top: 1px solid rgba(210, 180, 140, 0.1);
            border-bottom: 1px solid rgba(210, 180, 140, 0.1);
            margin-bottom: 12px;
        }

        .listing-card-detail {
            font-size: 0.8rem;
            color: rgba(245, 245, 220, 0.5);
        }

        .listing-card-detail strong {
            color: var(--cream-100);
            font-weight: 600;
        }

        .listing-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .listing-card-verification-note {
            margin-bottom: 14px;
            padding: 10px 12px;
            border-radius: 12px;
            font-size: 0.8rem;
            line-height: 1.5;
            border: 1px solid transparent;
        }

        .listing-card-verification-note strong {
            color: inherit;
        }

        .listing-card-verification-note.verified {
            background: rgba(46, 204, 113, 0.09);
            border-color: rgba(46, 204, 113, 0.3);
            color: #b8f1c6;
        }

        .listing-card-verification-note.pending {
            background: rgba(241, 196, 15, 0.1);
            border-color: rgba(241, 196, 15, 0.28);
            color: #ffe39b;
        }

        .listing-card-verification-note.rejected {
            background: rgba(231, 76, 60, 0.11);
            border-color: rgba(231, 76, 60, 0.28);
            color: #ffc4ba;
        }

        .listing-card-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--accent);
        }

        .listing-card-views {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.8rem;
            color: rgba(245, 245, 220, 0.5);
        }

        .listing-card-views svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            stroke-width: 2;
            fill: none;
        }

        .listings-empty-state {
            display: none;
            padding: 32px;
            border: 1px dashed rgba(210, 180, 140, 0.22);
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.03);
            text-align: center;
            color: rgba(245, 245, 220, 0.72);
        }

        .listings-empty-state.is-visible {
            display: block;
        }

        .listings-empty-state h3 {
            margin-bottom: 8px;
            color: var(--cream-100);
            font-size: 1.1rem;
        }

        .listings-empty-state p {
            font-size: 0.92rem;
            line-height: 1.6;
        }

        /* === ADD LISTING FORM === */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full-width {
            grid-column: span 2;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--cream-100);
        }

        .form-group label span {
            color: #e74c3c;
        }

        .form-control {
            width: 100%;
            padding: 14px 18px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(210, 180, 140, 0.2);
            border-radius: 12px;
            color: var(--cream-100);
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(210, 180, 140, 0.15);
        }

        .form-control::placeholder {
            color: rgba(245, 245, 220, 0.4);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg width='12' height='12' viewBox='0 0 12 12' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M2 4L6 8L10 4' stroke='%23d2b48c' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            cursor: pointer;
        }

        select.form-control option {
            background: var(--green-900);
            color: var(--cream-100);
        }

        .image-upload {
            border: 2px dashed rgba(210, 180, 140, 0.3);
            border-radius: 16px;
            padding: 40px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .image-upload:hover {
            border-color: var(--accent);
            background: rgba(210, 180, 140, 0.05);
        }

        .image-upload svg {
            width: 48px;
            height: 48px;
            stroke: var(--accent);
            stroke-width: 1.5;
            fill: none;
            margin-bottom: 15px;
        }

        .image-upload p {
            color: rgba(245, 245, 220, 0.7);
            font-size: 0.9rem;
        }

        .image-upload span {
            color: var(--accent);
            font-weight: 500;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
        }

        .btn-secondary {
            padding: 12px 24px;
            background: transparent;
            border: 1px solid rgba(210, 180, 140, 0.3);
            border-radius: 12px;
            color: var(--cream-100);
            font-weight: 500;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: rgba(210, 180, 140, 0.1);
            border-color: var(--accent);
        }

        /* === MESSAGES SECTION === */
        .messages-container {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 25px;
            height: calc(100vh - 200px);
        }

        .messages-list {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.02));
            border: 1px solid rgba(210, 180, 140, 0.15);
            border-radius: 20px;
            overflow: hidden;
        }

        .messages-list-header {
            padding: 20px;
            border-bottom: 1px solid rgba(210, 180, 140, 0.1);
        }

        .messages-list-header h3 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--cream-100);
        }

        .messages-list-body {
            overflow-y: auto;
            max-height: calc(100% - 70px);
        }

        .message-item {
            display: flex;
            gap: 12px;
            padding: 15px 20px;
            border-bottom: 1px solid rgba(210, 180, 140, 0.08);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .message-item:hover,
        .message-item.active {
            background: rgba(210, 180, 140, 0.08);
        }

        .message-item.unread {
            background: rgba(210, 180, 140, 0.05);
        }

        .message-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), #c9a86c);
            display: grid;
            place-items: center;
            font-weight: 600;
            color: var(--green-900);
            flex-shrink: 0;
        }

        .message-content {
            flex: 1;
            min-width: 0;
        }

        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 4px;
        }

        .message-sender {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--cream-100);
        }

        .message-time {
            font-size: 0.75rem;
            color: rgba(245, 245, 220, 0.4);
        }

        .message-preview {
            font-size: 0.8rem;
            color: rgba(245, 245, 220, 0.6);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .message-unread-dot {
            width: 8px;
            height: 8px;
            background: var(--accent);
            border-radius: 50%;
            margin-left: auto;
            flex-shrink: 0;
        }

        .message-chat {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.02));
            border: 1px solid rgba(210, 180, 140, 0.15);
            border-radius: 20px;
            display: flex;
            flex-direction: column;
        }

        .chat-header {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 20px;
            border-bottom: 1px solid rgba(210, 180, 140, 0.1);
        }

        .chat-user-info h4 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--cream-100);
        }

        .chat-user-info span {
            font-size: 0.8rem;
            color: rgba(245, 245, 220, 0.5);
        }

        .seller-inquiry-controls {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .seller-inquiry-status-pill {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            border: 1px solid rgba(210, 180, 140, 0.35);
            color: var(--cream-100);
            background: rgba(210, 180, 140, 0.12);
        }

        .seller-inquiry-status-pill.status-pending,
        .seller-inquiry-status-select.status-pending {
            border-color: rgba(52, 152, 219, 0.35);
            color: #9cd0ff;
            background: rgba(52, 152, 219, 0.12);
        }

        .seller-inquiry-status-pill.status-accepted,
        .seller-inquiry-status-select.status-accepted {
            border-color: rgba(149, 213, 178, 0.45);
            color: var(--accent);
            background: rgba(149, 213, 178, 0.12);
        }

        .seller-inquiry-status-pill.status-rejected,
        .seller-inquiry-status-select.status-rejected {
            border-color: rgba(231, 76, 60, 0.35);
            color: #ffaaa3;
            background: rgba(231, 76, 60, 0.12);
        }

        .seller-inquiry-status-pill.status-reserved,
        .seller-inquiry-status-select.status-reserved {
            border-color: rgba(243, 156, 18, 0.35);
            color: #f5c889;
            background: rgba(243, 156, 18, 0.12);
        }

        .seller-inquiry-status-pill.status-closed,
        .seller-inquiry-status-select.status-closed {
            border-color: rgba(149, 165, 166, 0.35);
            color: #d6dbdb;
            background: rgba(149, 165, 166, 0.12);
        }

        .seller-inquiry-status-select {
            min-width: 130px;
            padding: 8px 10px;
            border-radius: 10px;
            border: 1px solid rgba(210, 180, 140, 0.3);
            background: rgba(0, 0, 0, 0.25);
            color: var(--cream-100);
            font-size: 0.8rem;
            font-weight: 600;
            outline: none;
        }

        .seller-inquiry-status-btn {
            padding: 8px 14px;
            border-radius: 10px;
            border: none;
            background: linear-gradient(135deg, var(--accent), #c9a86c);
            color: var(--green-900);
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .seller-inquiry-status-btn:hover {
            box-shadow: 0 5px 15px rgba(210, 180, 140, 0.3);
        }

        .seller-inquiry-status-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            box-shadow: none;
        }

        .chat-body {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        .chat-message {
            max-width: 70%;
            margin-bottom: 15px;
        }

        .chat-message.received {
            margin-right: auto;
        }

        .chat-message.sent {
            margin-left: auto;
        }

        .chat-bubble {
            padding: 12px 18px;
            border-radius: 18px;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .chat-message.received .chat-bubble {
            background: rgba(255, 255, 255, 0.1);
            color: var(--cream-100);
            border-bottom-left-radius: 4px;
        }

        .chat-message.sent .chat-bubble {
            background: linear-gradient(135deg, var(--accent), #c9a86c);
            color: var(--green-900);
            border-bottom-right-radius: 4px;
        }

        .chat-time {
            font-size: 0.7rem;
            color: rgba(245, 245, 220, 0.4);
            margin-top: 5px;
        }

        .chat-message.sent .chat-time {
            text-align: right;
        }

        .chat-input {
            display: flex;
            gap: 12px;
            padding: 20px;
            border-top: 1px solid rgba(210, 180, 140, 0.1);
        }

        .chat-input input {
            flex: 1;
            padding: 14px 20px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(210, 180, 140, 0.2);
            border-radius: 30px;
            color: var(--cream-100);
            font-size: 0.9rem;
            outline: none;
        }

        .chat-input input:focus {
            border-color: var(--accent);
        }

        .chat-send-btn {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), #c9a86c);
            border: none;
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .chat-send-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(210, 180, 140, 0.4);
        }

        .chat-send-btn svg {
            width: 20px;
            height: 20px;
            stroke: var(--green-900);
            stroke-width: 2;
            fill: none;
        }

        /* === INQUIRIES SECTION === */
        .inquiries-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .inquiry-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.02));
            border: 1px solid rgba(210, 180, 140, 0.15);
            border-radius: 16px;
            padding: 20px;
            transition: all 0.3s ease;
        }

        .inquiry-card:hover {
            border-color: rgba(210, 180, 140, 0.3);
        }

        .inquiry-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .inquiry-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .inquiry-user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), #c9a86c);
            display: grid;
            place-items: center;
            font-weight: 600;
            color: var(--green-900);
        }

        .inquiry-user-info h4 {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--cream-100);
        }

        .inquiry-user-info span {
            font-size: 0.8rem;
            color: rgba(245, 245, 220, 0.5);
        }

        .inquiry-status {
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .inquiry-status.new,
        .inquiry-status.pending {
            background: rgba(52, 152, 219, 0.15);
            color: #3498db;
        }

        .inquiry-status.responded,
        .inquiry-status.accepted {
            background: rgba(46, 204, 113, 0.15);
            color: #2ecc71;
        }

        .inquiry-status.rejected {
            background: rgba(231, 76, 60, 0.15);
            color: #ff9d94;
        }

        .inquiry-status.reserved {
            background: rgba(243, 156, 18, 0.15);
            color: #f5c889;
        }

        .inquiry-status.closed {
            background: rgba(149, 165, 166, 0.18);
            color: #d6dbdb;
        }

        .inquiry-property {
            padding: 12px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            margin-bottom: 12px;
        }

        .inquiry-property-title {
            font-size: 0.85rem;
            color: var(--accent);
            margin-bottom: 4px;
        }

        .inquiry-property-detail {
            font-size: 0.8rem;
            color: rgba(245, 245, 220, 0.5);
        }

        .inquiry-message {
            font-size: 0.9rem;
            color: rgba(245, 245, 220, 0.8);
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .inquiry-actions {
            display: flex;
            gap: 10px;
        }

        .inquiry-btn {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .inquiry-btn.reply {
            background: linear-gradient(135deg, var(--accent), #c9a86c);
            border: none;
            color: var(--green-900);
        }

        .inquiry-btn.reply:hover {
            box-shadow: 0 5px 15px rgba(210, 180, 140, 0.3);
        }

        .inquiry-btn.dismiss {
            background: transparent;
            border: 1px solid rgba(210, 180, 140, 0.3);
            color: var(--cream-100);
        }

        .inquiry-btn.dismiss:hover {
            background: rgba(210, 180, 140, 0.1);
        }

        /* === ANALYTICS SECTION === */
        .analytics-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .chart-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.02));
            border: 1px solid rgba(210, 180, 140, 0.15);
            border-radius: 20px;
            padding: 24px;
        }

        .chart-card.full-width {
            grid-column: span 2;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .chart-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--cream-100);
        }

        .chart-period {
            display: flex;
            gap: 8px;
        }

        .period-btn {
            padding: 6px 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(210, 180, 140, 0.15);
            border-radius: 8px;
            color: rgba(245, 245, 220, 0.6);
            font-size: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .period-btn:hover,
        .period-btn.active {
            background: rgba(210, 180, 140, 0.15);
            border-color: var(--accent);
            color: var(--accent);
        }

        .chart-placeholder {
            height: 200px;
            background: linear-gradient(135deg, rgba(210, 180, 140, 0.05), rgba(210, 180, 140, 0.02));
            border-radius: 12px;
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            padding: 20px;
        }

        .chart-bar {
            width: 30px;
            background: linear-gradient(180deg, var(--accent), rgba(210, 180, 140, 0.3));
            border-radius: 6px 6px 0 0;
            transition: all 0.3s ease;
        }

        .chart-bar:hover {
            background: linear-gradient(180deg, #c9a86c, var(--accent));
        }

        .analytics-metrics {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        .metric-item {
            text-align: center;
            padding: 15px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 12px;
        }

        .metric-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 5px;
        }

        .metric-label {
            font-size: 0.8rem;
            color: rgba(245, 245, 220, 0.6);
        }

        /* === VERIFICATION SECTION === */
        .verification-container {
            max-width: 700px;
        }

        .verification-status-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.02));
            border: 1px solid rgba(210, 180, 140, 0.15);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 25px;
            text-align: center;
        }

        .verification-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(46, 204, 113, 0.15);
            display: grid;
            place-items: center;
            margin: 0 auto 20px;
        }

        .verification-icon.pending {
            background: rgba(241, 196, 15, 0.15);
        }

        .verification-icon.unverified {
            background: rgba(231, 76, 60, 0.15);
        }

        .verification-icon svg {
            width: 40px;
            height: 40px;
            stroke-width: 2;
            fill: none;
        }

        .verification-icon svg.verified {
            stroke: #2ecc71;
        }

        .verification-icon svg.pending {
            stroke: #f1c40f;
        }

        .verification-icon svg.unverified {
            stroke: #e74c3c;
        }

        .verification-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--cream-100);
            margin-bottom: 8px;
        }

        .verification-desc {
            color: rgba(245, 245, 220, 0.6);
            font-size: 0.9rem;
            max-width: 400px;
            margin: 0 auto;
        }

        .verification-steps {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.02));
            border: 1px solid rgba(210, 180, 140, 0.15);
            border-radius: 20px;
            padding: 30px;
        }

        .verification-steps h3 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--cream-100);
            margin-bottom: 25px;
        }

        .step-item {
            display: flex;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid rgba(210, 180, 140, 0.1);
        }

        .step-item:last-child {
            border-bottom: none;
        }

        .step-number {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(210, 180, 140, 0.15);
            display: grid;
            place-items: center;
            font-weight: 600;
            color: var(--accent);
            flex-shrink: 0;
        }

        .step-number.completed {
            background: rgba(46, 204, 113, 0.2);
            color: #2ecc71;
        }

        .step-content h4 {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--cream-100);
            margin-bottom: 4px;
        }

        .step-content p {
            font-size: 0.85rem;
            color: rgba(245, 245, 220, 0.6);
        }

        .step-action {
            margin-left: auto;
            align-self: center;
        }

        .step-btn {
            padding: 8px 16px;
            background: rgba(210, 180, 140, 0.15);
            border: 1px solid rgba(210, 180, 140, 0.3);
            border-radius: 8px;
            color: var(--accent);
            font-size: 0.8rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .step-btn:hover {
            background: rgba(210, 180, 140, 0.25);
        }

        .step-btn.completed {
            background: rgba(46, 204, 113, 0.15);
            border-color: rgba(46, 204, 113, 0.3);
            color: #2ecc71;
            cursor: default;
        }

        /* === RESPONSIVE === */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .analytics-grid {
                grid-template-columns: 1fr;
            }

            .chart-card.full-width {
                grid-column: span 1;
            }
        }

        @media (max-width: 1024px) {
            .messages-container {
                grid-template-columns: 1fr;
            }

            .messages-list {
                max-height: 400px;
            }

            .message-chat {
                height: 500px;
            }
        }

        @media (max-width: 991.98px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full-width {
                grid-column: span 1;
            }

            .top-bar {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .top-actions {
                width: 100%;
                justify-content: space-between;
            }

            .listings-toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .toolbar-filters {
                overflow-x: auto;
                padding-bottom: 10px;
            }
        }

        @media (min-width: 992px) {
            .sidebar {
                transform: translateX(0) !important;
                visibility: visible !important;
            }

            .main-content {
                margin-left: var(--sidebar-width) !important;
            }

            .mobile-menu-btn {
                display: none !important;
            }
        }

        .mobile-menu-btn {
            display: grid;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(149, 213, 178, 0.2);
            place-items: center;
            cursor: pointer;
        }

        .mobile-menu-btn svg {
            width: 24px;
            height: 24px;
            stroke: var(--cream-100);
            stroke-width: 2;
            fill: none;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state svg {
            width: 80px;
            height: 80px;
            stroke: rgba(210, 180, 140, 0.3);
            stroke-width: 1;
            fill: none;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 1.2rem;
            color: var(--cream-100);
            margin-bottom: 8px;
        }

        .empty-state p {
            color: rgba(245, 245, 220, 0.5);
            font-size: 0.9rem;
            margin-bottom: 20px;
        }
        /* === LANDLY LIGHT & EMERALD THEME OVERRIDE (Matches Landing Page & Buyer Portal) === */
        :root {
            --green-900: #134e35;
            --green-800: #165b3e;
            --green-700: #186a48;
            --green-600: #1f7a52;
            --cream-100: #111827;
            --cream-200: #374151;
            --accent: #186a48;
            --accent-dark: #134e35;
            --text-dark: #111827;
        }

        body {
            background-color: #f7f9f8 !important;
            color: #111827 !important;
        }

        body::before {
            display: none !important;
        }

        .sidebar {
            background: #ffffff !important;
            border-right: 1px solid #e5e7eb !important;
            color: #111827 !important;
            box-shadow: 2px 0 12px rgba(17, 24, 39, 0.03);
        }

        .sidebar.offcanvas {
            color: #111827 !important;
        }

        .sidebar .btn-close {
            filter: none !important;
        }

        .sidebar-header,
        .sidebar .offcanvas-header,
        .user-profile {
            border-bottom: 1px solid #e5e7eb !important;
        }

        .brand-logo-wrap {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 1.3rem;
            color: #111827;
            letter-spacing: -0.02em;
        }

        .brand-logo-svg {
            width: 28px;
            height: 28px;
            flex-shrink: 0;
        }

        .brand-subtitle {
            color: #186a48 !important;
            font-weight: 600;
            font-size: 0.68rem !important;
        }

        .user-avatar {
            width: 44px !important;
            height: 44px !important;
            min-width: 44px !important;
            flex-shrink: 0 !important;
            border-radius: 50% !important;
            background: #e7f3ec !important;
            color: #134e35 !important;
            border: 1px solid #b7dcc6;
        }

        .user-details {
            min-width: 0;
        }

        .user-details h4 {
            color: #111827 !important;
            margin-bottom: 4px;
        }

        .user-details span {
            color: #6b7280 !important;
        }

        .verification-badge {
            background: #f3f9f5 !important;
            color: #134e35 !important;
            border: 1px solid #b7dcc6 !important;
        }

        .nav-section-title {
            color: #6b7280 !important;
        }

        .nav-item {
            color: #374151 !important;
            border-radius: 10px !important;
            font-weight: 500;
        }

        .nav-item:hover {
            background: #f3f9f5 !important;
            color: #134e35 !important;
        }

        .nav-item.active {
            background: #e7f3ec !important;
            color: #134e35 !important;
            font-weight: 700 !important;
            border-left: 3px solid #186a48 !important;
        }

        .nav-item svg {
            stroke: currentColor !important;
        }

        .nav-badge {
            background: #186a48 !important;
            color: #ffffff !important;
        }

        .sidebar-footer {
            border-top: 1px solid #e5e7eb !important;
        }

        .logout-btn {
            background: #fef2f2 !important;
            color: #b91c1c !important;
            border: 1px solid #fecaca !important;
        }

        .logout-btn:hover {
            background: #fee2e2 !important;
        }

        .main-content {
            background: #f7f9f8 !important;
            color: #111827 !important;
        }

        .mobile-topbar {
            background: #ffffff !important;
            border-bottom: 1px solid #e5e7eb !important;
        }

        .mobile-topbar-brand,
        .mobile-menu-btn {
            color: #111827 !important;
        }

        .page-title h1 {
            font-family: "Inter", system-ui, sans-serif !important;
            font-style: normal !important;
            font-weight: 800 !important;
            color: #111827 !important;
            letter-spacing: -0.025em;
        }

        .page-title p {
            color: #6b7280 !important;
        }

        .notification-btn {
            background: #ffffff !important;
            border: 1px solid #e5e7eb !important;
            color: #374151 !important;
            box-shadow: 0 1px 3px rgba(17, 24, 39, 0.06);
        }

        .notification-dropdown {
            background: #ffffff !important;
            border: 1px solid #e5e7eb !important;
            color: #111827 !important;
            box-shadow: 0 14px 30px rgba(17, 24, 39, 0.14) !important;
        }

        .stat-card,
        .dashboard-card,
        .table-card,
        .listing-card,
        .inquiries-card,
        .verification-card,
        .upload-card,
        .form-card,
        .empty-state,
        .modal-content {
            background: #ffffff !important;
            border: 1px solid #e5e7eb !important;
            color: #111827 !important;
            box-shadow: 0 2px 10px rgba(17, 24, 39, 0.04) !important;
        }

        .stat-value,
        .listing-card-title,
        .listing-card-price,
        .card-header h3,
        .section-header h2,
        .section-header h3,
        .form-section-title {
            color: #111827 !important;
        }

        .stat-label,
        .listing-card-location,
        .listing-card-meta,
        .text-muted {
            color: #6b7280 !important;
        }

        .btn-primary {
            background: #186a48 !important;
            color: #ffffff !important;
            border-color: #186a48 !important;
        }

        .btn-primary:hover {
            background: #134e35 !important;
        }

        .btn-secondary {
            background: #ffffff !important;
            color: #374151 !important;
            border: 1px solid #d1d5db !important;
        }

        .main-content input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        .main-content select,
        .main-content textarea {
            background: #f9fafb !important;
            color: #111827 !important;
            border: 1px solid #d1d5db !important;
        }

        .main-content label {
            color: #374151 !important;
        }

        table th {
            color: #6b7280 !important;
            border-bottom: 1px solid #e5e7eb !important;
        }

        table td {
            color: #111827 !important;
            border-bottom: 1px solid #f1f5f9 !important;
        }

        /* === ALL SELLER BUTTONS & EMPTY STATES === */
        .filter-btn {
            background: #ffffff !important;
            border: 1px solid #d1d5db !important;
            color: #374151 !important;
            font-weight: 600 !important;
            border-radius: 999px !important;
        }

        .filter-btn:hover {
            background: #f3f9f5 !important;
            border-color: #186a48 !important;
            color: #134e35 !important;
        }

        .filter-btn.active {
            background: #186a48 !important;
            border-color: #186a48 !important;
            color: #ffffff !important;
        }

        .empty-state h3 {
            color: #111827 !important;
        }

        .empty-state p {
            color: #6b7280 !important;
        }

        .listing-card-action {
            background: rgba(255, 255, 255, 0.95) !important;
            border: 1px solid #d1d5db !important;
            color: #134e35 !important;
        }

        .listing-card-action svg {
            stroke: #134e35 !important;
        }

        .listing-card-action:hover {
            background: #186a48 !important;
            border-color: #186a48 !important;
            color: #ffffff !important;
        }

        .listing-card-action:hover svg {
            stroke: #ffffff !important;
        }

        .inquiry-btn {
            font-weight: 600 !important;
            border-radius: 9px !important;
        }

        .inquiry-btn.reply {
            background: #186a48 !important;
            color: #ffffff !important;
            border: 1px solid #186a48 !important;
        }

        .inquiry-btn.reply:hover {
            background: #134e35 !important;
        }

        .inquiry-btn.dismiss {
            background: #ffffff !important;
            color: #374151 !important;
            border: 1px solid #d1d5db !important;
        }

        .inquiry-btn.dismiss:hover {
            background: #f3f4f6 !important;
        }

        .seller-listing-modal-close,
        .modal-close {
            background: #f3f4f6 !important;
            color: #374151 !important;
            border: 1px solid #e5e7eb !important;
        }

        .seller-inquiry-status-btn {
            background: #ffffff !important;
            color: #134e35 !important;
            border: 1px solid #b7dcc6 !important;
            font-weight: 600 !important;
        }

        .seller-inquiry-status-btn:hover {
            background: #e7f3ec !important;
        }

        .seller-performance-table th {
            color: #6b7280 !important;
        }

        .seller-performance-table td {
            color: #111827 !important;
        }

        /* === MOBILE OVERFLOW & HEADER CONTAINMENT === */
        .dashboard-container,
        .main-content,
        .content-section {
            min-width: 0 !important;
            max-width: 100% !important;
            overflow-x: hidden !important;
        }

        @media (max-width: 991.98px) {
            .main-content {
                margin-left: 0 !important;
                width: 100% !important;
                padding: 18px 16px 28px !important;
            }
            .top-bar {
                flex-direction: column !important;
                align-items: stretch !important;
                text-align: left !important;
                gap: 12px !important;
            }
            .page-title {
                text-align: left !important;
                width: 100% !important;
            }
            .top-actions {
                width: 100% !important;
                justify-content: flex-start !important;
                flex-wrap: wrap !important;
            }
            #sellerDateRangeSelect {
                flex: 1 1 100%;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar offcanvas offcanvas-lg offcanvas-start" id="sellerSidebar" tabindex="-1" aria-labelledby="sellerSidebarLabel">
            <div class="offcanvas-header d-lg-none">
                <a href="<?= base_url('/') ?>" class="brand" id="sellerSidebarLabel">
                    <div class="brand-logo-wrap">
                        <svg class="brand-logo-svg" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4H13V25H30V32H6V4Z" fill="#134E35"/><path d="M15 4H21V18H30V23H15V4Z" fill="#228B5B"/></svg>
                        <span>Landly</span>
                    </div>
                    <div class="brand-subtitle">Seller Portal</div>
                </a>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" data-bs-target="#sellerSidebar" aria-label="Close"></button>
            </div>

            <div class="sidebar-header d-none d-lg-block">
                <a href="<?= base_url('/') ?>" class="brand">
                    <div class="brand-logo-wrap">
                        <svg class="brand-logo-svg" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4H13V25H30V32H6V4Z" fill="#134E35"/><path d="M15 4H21V18H30V23H15V4Z" fill="#228B5B"/></svg>
                        <span>Landly</span>
                    </div>
                    <div class="brand-subtitle">Seller Portal</div>
                </a>
            </div>

            <div class="offcanvas-body p-0 d-flex flex-column">
                <div class="user-profile">
                    <div class="user-info">
                        <div class="user-avatar" id="sellerSidebarAvatar">
                            <?php if (! empty($userProfile['avatar_url'])): ?>
                                <img src="<?= esc((string) $userProfile['avatar_url']) ?>" alt="<?= esc((string) $userProfile['full_name']) ?>">
                            <?php else: ?>
                                <?= esc((string) ($userProfile['initials'] ?? 'NA')) ?>
                            <?php endif; ?>
                        </div>
                        <div class="user-details">
                            <h4 id="sellerSidebarFullName"><?= esc((string) ($userProfile['full_name'] ?? 'Seller')) ?></h4>
                            <div class="verification-badge <?= esc((string) ($userProfile['verification_class'] ?? 'pending')) ?>">
                                <svg viewBox="0 0 24 24" width="12" height="12" stroke="currentColor" fill="none" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                                <?= esc((string) ($userProfile['verification_label'] ?? 'Not Verified')) ?>
                            </div>
                        </div>
                    </div>
                </div>

                <nav class="sidebar-nav">
                    <div class="nav-section">
                        <div class="nav-section-title">Main</div>
                        <a href="#" class="nav-item active" data-section="dashboard">
                            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                            <span>Dashboard</span>
                        </a>
                        <a href="#" class="nav-item" data-section="listings">
                            <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                            <span>My Listings</span>
                            <span class="nav-badge" id="seller-nav-listings-count"><?= (int) ($listingCounts['all'] ?? 0) ?></span>
                        </a>
                        <a href="#" class="nav-item" data-section="add-listing">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
                            <span>Add Listing</span>
                        </a>
                    </div>

                    <div class="nav-section">
                        <div class="nav-section-title">Communication</div>
                        <a href="#" class="nav-item" data-section="messages">
                            <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                            <span>Messages</span>
                            <span class="nav-badge" id="seller-nav-messages-count"><?= (int) ($sidebarCounts['unread_messages'] ?? 0) ?></span>
                        </a>
                        <a href="#" class="nav-item" data-section="inquiries">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                            <span>Inquiries</span>
                            <span class="nav-badge" id="seller-nav-inquiries-count"><?= (int) ($sidebarCounts['accepted_inquiries'] ?? 0) ?></span>
                        </a>
                    </div>

                    <div class="nav-section">
                        <div class="nav-section-title">Account</div>
                        <a href="#" class="nav-item" data-section="profile">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            <span>Profile Settings</span>
                        </a>
                    </div>
                  
                </nav>

                <div class="sidebar-footer">
                    <button class="logout-btn" type="button" onclick="confirmSellerLogout()">
                        <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                        Logout
                    </button>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content pt-6">
            <!-- Top Breadcrumb & Header -->
            <div class="text-xs font-medium text-gray-500 mb-3 flex items-center gap-2">
                <span>Seller Portal</span>
                <span>/</span>
                <span class="text-emerald-800 font-semibold" id="sellerBreadcrumbCurrent">Dashboard</span>
            </div>

            <div class="top-bar flex flex-wrap items-center justify-between gap-4 mb-6">
                <div class="page-title">
                    <h1 id="page-heading" class="text-2xl sm:text-3xl font-extrabold text-gray-900 m-0">Dashboard</h1>
                    <p id="page-subheading" class="text-sm text-gray-500 mt-1 mb-0">Welcome back! Here's what's happening with your listings.</p>
                </div>
                <div class="top-actions flex flex-wrap items-center gap-2.5">
                    <button class="mobile-menu-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sellerSidebar" aria-controls="sellerSidebar" aria-label="Open menu">
                        <svg viewBox="0 0 24 24"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
                    </button>

                    <div id="sellerDashboardHeaderControls" class="flex flex-wrap items-center gap-2.5">
                        <select id="sellerDateRangeSelect" aria-label="Date range" class="px-3 py-2 text-xs font-semibold rounded-lg border border-gray-200 bg-white text-gray-700 shadow-sm cursor-pointer">
                            <option value="7d" selected><?= date('M d', strtotime('-6 days')) ?> - <?= date('M d, Y') ?> (Last 7 Days)</option>
                            <option value="30d">Last 30 Days</option>
                        </select>

                        <div class="relative">
                            <button type="button" id="sellerHeaderFilterBtn" class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 shadow-sm cursor-pointer">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
                                <span id="sellerHeaderFilterLabel">Filter</span>
                            </button>
                            <div id="sellerDashboardFilterMenu" class="hidden absolute right-0 mt-2 w-52 bg-white border border-gray-200 rounded-xl shadow-lg p-2 z-50">
                                <div class="px-2 py-1 text-[11px] font-bold uppercase tracking-wider text-gray-400">Filter Dashboard</div>
                                <button type="button" class="seller-dash-filter-opt w-full text-left px-2.5 py-1.5 rounded-lg text-xs font-semibold text-emerald-800 bg-emerald-50 border-0 cursor-pointer" data-dash-filter="all">All Properties</button>
                                <button type="button" class="seller-dash-filter-opt w-full text-left px-2.5 py-1.5 rounded-lg text-xs font-medium text-gray-700 hover:bg-gray-50 bg-transparent border-0 cursor-pointer" data-dash-filter="available">Active / Available</button>
                                <button type="button" class="seller-dash-filter-opt w-full text-left px-2.5 py-1.5 rounded-lg text-xs font-medium text-gray-700 hover:bg-gray-50 bg-transparent border-0 cursor-pointer" data-dash-filter="reserved">Reserved (Earnest Locked)</button>
                                <button type="button" class="seller-dash-filter-opt w-full text-left px-2.5 py-1.5 rounded-lg text-xs font-medium text-gray-700 hover:bg-gray-50 bg-transparent border-0 cursor-pointer" data-dash-filter="sold">Sold / Closed</button>
                            </div>
                        </div>

                        <button type="button" id="sellerHeaderAddListingBtn"
                            onclick="<?= $isSellerVerified ? "document.querySelector('.nav-item[data-section=&quot;add-listing&quot;]')?.click()" : "showSellerVerificationRequiredModal()" ?>"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold rounded-lg bg-emerald-800 text-white border-0 shadow-sm transition-colors <?= $isSellerVerified ? 'hover:bg-emerald-900 cursor-pointer' : 'opacity-50 cursor-not-allowed' ?>"
                            <?= $isSellerVerified ? '' : 'aria-disabled="true" title="KYC verification required to post listings"' ?>>
                            <span>+</span> Add Listing
                        </button>
                    </div>

                    <div class="notification-wrapper">
                        <button class="notification-btn" id="header-notification-btn" type="button" aria-label="Open notifications" aria-expanded="false">
                            <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                            <span class="notification-dot" id="header-notification-dot" hidden></span>
                            <span class="notification-count" id="header-notification-count" hidden>0</span>
                        </button>
                        <div class="notification-dropdown" id="header-notification-dropdown" hidden>
                            <div class="notification-dropdown-header">
                                <p class="notification-dropdown-title">Notifications</p>
                                <button class="notification-action-btn" id="header-notification-read-all" type="button">Mark all as read</button>
                            </div>
                            <div class="notification-list" id="header-notification-list">
                                <div class="notification-loading">Loading notifications...</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (! $isSellerVerified): ?>
                <div id="sellerVerificationPendingBanner" class="bg-amber-50 border border-amber-200 text-amber-900 rounded-xl p-4 mb-5 flex items-start gap-3 shadow-xs">
                    <div class="w-9 h-9 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-bold text-amber-950">Account Verification Pending</div>
                        <p class="text-xs sm:text-sm text-amber-900 mt-0.5 mb-0">
                            <?= ! empty($verificationErrorFlash) ? esc((string) $verificationErrorFlash) : 'You can explore your dashboard and update your profile, but posting new land listings is locked until our Admin team verifies your submitted ID documents.' ?>
                        </p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Dashboard Section -->
            <?= view('Pages/Seller/Components/DashboardSection', ['sellerListings' => $sellerListings ?? [], 'sellerInquiries' => $sellerInquiries ?? [], 'userProfile' => $userProfile ?? [], 'sellerExtras' => $sellerExtras ?? []]) ?>

            <!-- My Listings Section -->
            <?= view('Pages/Seller/Components/ListingSection', ['sellerListings' => $sellerListings ?? [], 'listingCounts' => $listingCounts ?? [], 'listingPagination' => $listingPagination ?? [], 'listingFilters' => $listingFilters ?? []]) ?>

            <!-- Add Listing Section -->
            <?= view('Pages/Seller/Components/AddListingSection', ['geoapifyApiKey' => $geoapifyApiKey ?? '', 'userProfile' => $userProfile ?? []]) ?>

            <!-- Messages Section -->
            <?= view('Pages/Seller/Components/MessagesSection') ?>

            <!-- Inquiries Section -->
            <?= view('Pages/Seller/Components/InquiriesSection', ['sellerInquiries' => $sellerInquiries ?? []]) ?>

          

            <!-- Analytics Section -->
            <!-- <section id="section-analytics" class="content-section">
                <div class="analytics-grid">
                    <div class="chart-card full-width">
                        <div class="chart-header">
                            <h4 class="chart-title">Listing Views Overview</h4>
                            <div class="chart-period">
                                <button class="period-btn">7D</button>
                                <button class="period-btn active">30D</button>
                                <button class="period-btn">90D</button>
                            </div>
                        </div>
                        <div class="chart-placeholder">
                            <div class="chart-bar" style="height: 40%"></div>
                            <div class="chart-bar" style="height: 65%"></div>
                            <div class="chart-bar" style="height: 45%"></div>
                            <div class="chart-bar" style="height: 80%"></div>
                            <div class="chart-bar" style="height: 55%"></div>
                            <div class="chart-bar" style="height: 90%"></div>
                            <div class="chart-bar" style="height: 70%"></div>
                            <div class="chart-bar" style="height: 85%"></div>
                            <div class="chart-bar" style="height: 60%"></div>
                            <div class="chart-bar" style="height: 75%"></div>
                            <div class="chart-bar" style="height: 95%"></div>
                            <div class="chart-bar" style="height: 50%"></div>
                        </div>
                        <div class="analytics-metrics">
                            <div class="metric-item">
                                <div class="metric-value">2,847</div>
                                <div class="metric-label">Total Views</div>
                            </div>
                            <div class="metric-item">
                                <div class="metric-value">237</div>
                                <div class="metric-label">Avg. Daily Views</div>
                            </div>
                            <div class="metric-item">
                                <div class="metric-value">+18%</div>
                                <div class="metric-label">vs Last Month</div>
                            </div>
                        </div>
                    </div>

                    <div class="chart-card">
                        <div class="chart-header">
                            <h4 class="chart-title">Top Performing Listings</h4>
                        </div>
                        <div class="card-body" style="padding: 0;">
                            <div class="listing-item">
                                <div class="listing-thumb">
                                    <img src="https://images.unsplash.com/photo-1500076656116-558758c991c1?w=200" alt="Land">
                                </div>
                                <div class="listing-info">
                                    <h4>Residential Lot in Laguna</h4>
                                    <div class="listing-meta">
                                        <span>412 views</span>
                                    </div>
                                </div>
                            </div>
                            <div class="listing-item">
                                <div class="listing-thumb">
                                    <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=200" alt="Land">
                                </div>
                                <div class="listing-info">
                                    <h4>Agricultural Land in Batangas</h4>
                                    <div class="listing-meta">
                                        <span>245 views</span>
                                    </div>
                                </div>
                            </div>
                            <div class="listing-item">
                                <div class="listing-thumb">
                                    <img src="https://images.unsplash.com/photo-1628624747186-a941c476b7ef?w=200" alt="Land">
                                </div>
                                <div class="listing-info">
                                    <h4>Commercial Lot in Tagaytay</h4>
                                    <div class="listing-meta">
                                        <span>189 views</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="chart-card">
                        <div class="chart-header">
                            <h4 class="chart-title">Inquiry Sources</h4>
                        </div>
                        <div class="analytics-metrics" style="margin-top: 0;">
                            <div class="metric-item">
                                <div class="metric-value">65%</div>
                                <div class="metric-label">Direct Search</div>
                            </div>
                            <div class="metric-item">
                                <div class="metric-value">25%</div>
                                <div class="metric-label">Browse</div>
                            </div>
                            <div class="metric-item">
                                <div class="metric-value">10%</div>
                                <div class="metric-label">Referral</div>
                            </div>
                        </div>
                        <div style="margin-top: 20px;">
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                                <div style="flex: 1; height: 8px; background: rgba(0,0,0,0.2); border-radius: 4px; overflow: hidden;">
                                    <div style="width: 65%; height: 100%; background: linear-gradient(90deg, var(--accent), #c9a86c);"></div>
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                                <div style="flex: 1; height: 8px; background: rgba(0,0,0,0.2); border-radius: 4px; overflow: hidden;">
                                    <div style="width: 25%; height: 100%; background: linear-gradient(90deg, #2ecc71, #27ae60);"></div>
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="flex: 1; height: 8px; background: rgba(0,0,0,0.2); border-radius: 4px; overflow: hidden;">
                                    <div style="width: 10%; height: 100%; background: linear-gradient(90deg, #3498db, #2980b9);"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section> -->

          
            <?= view('Components/AccountProfileSection', [
                'sectionId' => 'section-profile',
                'sectionClass' => 'content-section',
                'portalLabel' => 'Seller Portal',
                'roleBadgeLabel' => (string) ($userProfile['verification_label'] ?? 'Seller'),
                'sidebarAvatarId' => 'sellerSidebarAvatar',
                'sidebarNameId' => 'sellerSidebarFullName',
            ]) ?>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        // Navigation functionality
        const navItems = document.querySelectorAll('.nav-item[data-section]');
        const sections = document.querySelectorAll('.content-section');
        const sellerSidebarElement = document.getElementById('sellerSidebar');
        const sellerSidebarOffcanvas = (sellerSidebarElement && window.bootstrap && window.bootstrap.Offcanvas)
            ? window.bootstrap.Offcanvas.getOrCreateInstance(sellerSidebarElement)
            : null;
        const pageHeading = document.getElementById('page-heading');
        const pageSubheading = document.getElementById('page-subheading');
        const SELLER_SECTION_STORAGE_KEY = 'sellerDashboardActiveSection';
        const notificationBtn = document.getElementById('header-notification-btn');
        const notificationDropdown = document.getElementById('header-notification-dropdown');
        const notificationList = document.getElementById('header-notification-list');
        const notificationReadAllBtn = document.getElementById('header-notification-read-all');
        const notificationDot = document.getElementById('header-notification-dot');
        const notificationCount = document.getElementById('header-notification-count');
        const notificationApiBase = '<?= base_url('notifications') ?>';
        const sellerSidebarCountsApi = '<?= base_url('seller/sidebar-counts') ?>';
        const sellerDashboardSectionApi = '<?= base_url('seller/dashboard-section') ?>';
        const sessionExpiredRedirectUrl = '<?= base_url('auth') ?>';
        let hasHandledSessionExpiry = false;

        async function confirmSellerLogout() {
            if (!window.LandlyModal) {
                if (window.confirm('Log out of Landly?')) {
                    window.location.href = '<?= base_url('logout') ?>';
                }
                return;
            }

            await window.LandlyModal.confirm({
                variant: 'danger',
                title: 'Log out of Landly?',
                message: 'You will need to sign in again to manage your listings and buyer inquiries.',
                confirmText: 'Log out',
                cancelText: 'Stay signed in',
                onConfirm: () => {
                    window.location.href = '<?= base_url('logout') ?>';
                },
            });
        }

        async function handleSessionExpired() {
            if (hasHandledSessionExpiry) {
                return;
            }

            hasHandledSessionExpiry = true;

            const message = 'Your session has expired due to inactivity. Please sign in again to continue.';

            if (window.LandlyModal) {
                await window.LandlyModal.alert({
                    variant: 'warning',
                    title: 'Session Expired',
                    message,
                    confirmText: 'Go to Sign In',
                });
            } else {
                window.alert(message);
            }

            window.location.href = sessionExpiredRedirectUrl;
        }

        const nativeFetch = window.fetch.bind(window);
        window.fetch = async (...args) => {
            const response = await nativeFetch(...args);
            if (response && response.status === 401) {
                handleSessionExpired();
            }

            return response;
        };

        const sectionInfo = {
            'dashboard': {
                title: 'Dashboard',
                subtitle: "Welcome back! Here's what's happening with your listings."
            },
            'listings': {
                title: 'My Listings',
                subtitle: 'Manage all your property listings in one place.'
            },
            'add-listing': {
                title: 'Add New Listing',
                subtitle: 'Create a new property listing to attract potential buyers.'
            },
            'messages': {
                title: 'Messages',
                subtitle: 'Communicate with potential buyers and answer their questions.'
            },
            'inquiries': {
                title: 'Inquiries',
                subtitle: 'View and respond to property inquiries from interested buyers.'
            },
            'analytics': {
                title: 'Analytics',
                subtitle: 'Track your listing performance and buyer engagement.'
            },
            'verification': {
                title: 'Verification',
                subtitle: 'Complete your seller verification to build trust with buyers.'
            },
            'profile': {
                title: 'Profile Settings',
                subtitle: 'Manage your personal details, avatar, password, and notification preferences.'
            }
        };

        const notificationState = {
            items: [],
            loading: false,
        };

        const notificationSyncState = {
            latestNotificationId: 0,
            unreadCount: 0,
        };

        const dashboardRefreshState = {
            inFlight: false,
            lastRefreshAt: 0,
            minIntervalMs: 2500,
        };

        function formatNotificationType(type) {
            return String(type || 'notification').replaceAll('_', ' ');
        }

        function formatNotificationDate(dateValue) {
            if (!dateValue) return 'Just now';
            const date = new window.Date(dateValue.replace(' ', 'T'));
            if (Number.isNaN(date.getTime())) return String(dateValue);
            return date.toLocaleString();
        }

        function setUnreadIndicator(unreadCount) {
            const hasUnread = unreadCount > 0;
            notificationDot.hidden = !hasUnread;
            notificationCount.hidden = !hasUnread;
            notificationCount.textContent = unreadCount > 99 ? '99+' : String(unreadCount);
        }

        function renderNotifications() {
            if (notificationState.loading) {
                notificationList.innerHTML = '<div class="notification-loading">Loading notifications...</div>';
                return;
            }

            if (!notificationState.items.length) {
                notificationList.innerHTML = '<div class="notification-empty">No notifications yet.</div>';
                setUnreadIndicator(0);
                return;
            }

            const unreadCount = notificationState.items.filter((item) => !Number(item.is_read)).length;
            setUnreadIndicator(unreadCount);

            notificationList.innerHTML = notificationState.items.map((item) => {
                const notificationId = Number(item.notification_id || 0);
                const unreadClass = Number(item.is_read) ? '' : 'unread';
                const detailParts = [];

                if (item.listing_id) detailParts.push(`Listing ID: ${item.listing_id}`);
                if (item.inquiry_id) detailParts.push(`Inquiry ID: ${item.inquiry_id}`);
                if (item.message_id) detailParts.push(`Message ID: ${item.message_id}`);

                return `
                    <div class="notification-item ${unreadClass}" data-id="${notificationId}" data-read="${Number(item.is_read) ? '1' : '0'}">
                        <div class="notification-item-main">
                            <p class="notification-message">${String(item.message || 'You have a new notification.')}</p>
                        </div>
                        <div class="notification-meta">
                            <span class="notification-type-pill">${formatNotificationType(item.notification_type)}</span>
                            <span>${formatNotificationDate(item.created_at)}</span>
                        </div>
                        <div class="notification-detail">${detailParts.length ? detailParts.join('<br>') : 'No additional details.'}</div>
                    </div>
                `;
            }).join('');
        }

        async function fetchNotifications() {
            notificationState.loading = true;
            renderNotifications();

            try {
                const response = await fetch(`${notificationApiBase}/`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();
                notificationState.items = Array.isArray(data.notifications) ? data.notifications : [];
                notificationSyncState.latestNotificationId = Number(notificationState.items[0]?.notification_id || 0);
                notificationSyncState.unreadCount = notificationState.items.filter((item) => !Number(item.is_read)).length;
            } catch (error) {
                notificationState.items = [];
                notificationSyncState.latestNotificationId = 0;
                notificationSyncState.unreadCount = 0;
            } finally {
                notificationState.loading = false;
                renderNotifications();
            }
        }

        async function checkNotificationChanges() {
            try {
                const lastNotificationId = encodeURIComponent(String(notificationSyncState.latestNotificationId || 0));
                const lastUnreadCount = encodeURIComponent(String(notificationSyncState.unreadCount ?? -1));
                const response = await fetch(`${notificationApiBase}/changes?last_notification_id=${lastNotificationId}&last_unread_count=${lastUnreadCount}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();
                if (!response.ok || data.status !== 'success') {
                    return false;
                }

                setUnreadIndicator(Number(data.unread_count || 0));
                notificationSyncState.latestNotificationId = Number(data.latest_notification_id || 0);
                notificationSyncState.unreadCount = Number(data.unread_count || 0);

                return Boolean(data.has_updates);
            } catch (error) {
                return false;
            }
        }

        function applySellerSidebarCounts(counts) {
            const listingsTotal = Number(counts.listings_total || 0);
            const inquiriesCount = Number(counts.accepted_inquiries || 0);
            const messagesCount = Number(counts.unread_messages || 0);

            const listingsBadge = document.getElementById('seller-nav-listings-count');
            const inquiriesBadge = document.getElementById('seller-nav-inquiries-count');
            const messagesBadge = document.getElementById('seller-nav-messages-count');

            if (listingsBadge) listingsBadge.textContent = String(listingsTotal);
            if (inquiriesBadge) inquiriesBadge.textContent = String(inquiriesCount);
            if (messagesBadge) messagesBadge.textContent = String(messagesCount);
        }

        async function pollNotificationsRealtime() {
            if (document.hidden) {
                return;
            }

            const hasUpdates = await checkNotificationChanges();
            if (!hasUpdates) {
                return;
            }

            await refreshSellerSidebarCounts();

            if (notificationDropdown && !notificationDropdown.hidden) {
                await fetchNotifications();
                return;
            }
        }

        async function markNotificationRead(notificationId) {
            try {
                await fetch(`${notificationApiBase}/${notificationId}/read`, {
                    method: 'PATCH',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
            } catch (error) {
            }
        }

        async function markAllNotificationsRead() {
            try {
                await fetch(`${notificationApiBase}/read-all`, {
                    method: 'PATCH',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                notificationState.items = notificationState.items.map((item) => ({ ...item, is_read: 1 }));
                renderNotifications();
            } catch (error) {
            }
        }

        async function refreshSellerSidebarCounts() {
            try {
                const response = await fetch(sellerSidebarCountsApi, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();
                if (!response.ok || data.status !== 'success' || !data.counts) {
                    return;
                }

                const listingsTotal = Number(data.counts.listings_total || 0);
                const inquiriesCount = Number(data.counts.accepted_inquiries || 0);
                const messagesCount = Number(data.counts.unread_messages || 0);

                const listingsBadge = document.getElementById('seller-nav-listings-count');
                const inquiriesBadge = document.getElementById('seller-nav-inquiries-count');
                const messagesBadge = document.getElementById('seller-nav-messages-count');

                if (listingsBadge) listingsBadge.textContent = String(listingsTotal);
                if (inquiriesBadge) inquiriesBadge.textContent = String(inquiriesCount);
                if (messagesBadge) messagesBadge.textContent = String(messagesCount);
            } catch (error) {
            }
        }

        function openNotificationsDropdown() {
            notificationDropdown.hidden = false;
            notificationBtn.setAttribute('aria-expanded', 'true');
        }

        function closeNotificationsDropdown() {
            notificationDropdown.hidden = true;
            notificationBtn.setAttribute('aria-expanded', 'false');
        }

        notificationBtn?.addEventListener('click', async (event) => {
            event.stopPropagation();
            const isHidden = notificationDropdown.hidden;
            if (isHidden) {
                openNotificationsDropdown();
                await fetchNotifications();
                return;
            }

            closeNotificationsDropdown();
        });

        notificationReadAllBtn?.addEventListener('click', async (event) => {
            event.stopPropagation();
            await markAllNotificationsRead();
        });

        notificationList?.addEventListener('click', async (event) => {
            const item = event.target.closest('.notification-item');
            if (!item) return;

            item.classList.toggle('expanded');

            if (item.dataset.read === '0') {
                item.dataset.read = '1';
                item.classList.remove('unread');
                const notificationId = Number(item.dataset.id || 0);
                if (notificationId > 0) {
                    await markNotificationRead(notificationId);
                    const target = notificationState.items.find((stateItem) => Number(stateItem.notification_id) === notificationId);
                    if (target) target.is_read = 1;
                    renderNotifications();
                }
            }
        });

        document.addEventListener('click', (event) => {
            if (!notificationDropdown || notificationDropdown.hidden) {
                return;
            }

            if (!event.target.closest('.notification-wrapper')) {
                closeNotificationsDropdown();
            }
        });

        async function refreshSellerDashboardSection(force = false) {
            const dashboardSection = document.getElementById('section-dashboard');
            if (!dashboardSection || dashboardRefreshState.inFlight) {
                return;
            }

            const now = window.Date.now();
            if (!force && (now - dashboardRefreshState.lastRefreshAt) < dashboardRefreshState.minIntervalMs) {
                return;
            }

            dashboardRefreshState.inFlight = true;
            try {
                const response = await fetch(sellerDashboardSectionApi, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    cache: 'no-store'
                });

                if (!response.ok) {
                    return;
                }

                const html = await response.text();
                const parser = new window.DOMParser();
                const nextDoc = parser.parseFromString(html, 'text/html');
                const nextSection = nextDoc.getElementById('section-dashboard');

                if (!nextSection) {
                    return;
                }

                dashboardSection.innerHTML = nextSection.innerHTML;
                dashboardRefreshState.lastRefreshAt = window.Date.now();
            } catch (error) {
            } finally {
                dashboardRefreshState.inFlight = false;
            }
        }

        async function refreshRealtimeOnSectionChange(sectionName) {
            await refreshSellerSidebarCounts();

            if (sectionName === 'dashboard') {
                await refreshSellerDashboardSection(true);
            }

            if (sectionName === 'inquiries' || sectionName === 'messages') {
                await checkNotificationChanges();
            }
        }

        fetchNotifications();
        refreshSellerSidebarCounts();

        function closeSellerSidebarOnMobile() {
            const isMobileViewport = window.matchMedia('(max-width: 991.98px)').matches;
            const isSidebarOpen = sellerSidebarElement?.classList.contains('show');
            const activeInstance = sellerSidebarOffcanvas
                || (window.bootstrap?.Offcanvas ? window.bootstrap.Offcanvas.getInstance(sellerSidebarElement) : null);

            if (!isMobileViewport || !isSidebarOpen || !activeInstance) {
                return;
            }

            activeInstance.hide();
        }

        function syncSellerSidebarForViewport() {
            if (!sellerSidebarElement) {
                return;
            }

            const isDesktopViewport = window.matchMedia('(min-width: 992px)').matches;
            if (!isDesktopViewport) {
                return;
            }

            sellerSidebarElement.classList.remove('show', 'hiding');
            sellerSidebarElement.removeAttribute('aria-modal');
            sellerSidebarElement.removeAttribute('role');
            sellerSidebarElement.style.removeProperty('visibility');
            sellerSidebarElement.style.removeProperty('transform');
            sellerSidebarElement.style.removeProperty('transition');

            document.querySelectorAll('.offcanvas-backdrop').forEach((backdrop) => backdrop.remove());
            document.body.classList.remove('offcanvas-open', 'modal-open');
            document.body.style.removeProperty('overflow');
            document.body.style.removeProperty('padding-right');
        }

        syncSellerSidebarForViewport();
        window.addEventListener('resize', syncSellerSidebarForViewport);
        window.addEventListener('pageshow', syncSellerSidebarForViewport);

        const IS_SELLER_VERIFIED = <?= $isSellerVerified ? 'true' : 'false' ?>;

        function showSellerVerificationRequiredModal() {
            if (window.LandlyModal && typeof window.LandlyModal.confirm === 'function') {
                window.LandlyModal.confirm({
                    variant: 'warning',
                    title: 'Verification Required to Post',
                    message: 'Your seller KYC documents are currently under Admin review. You will be able to post land listings once your account is verified.',
                    confirmText: 'Got It',
                    cancelText: 'Close',
                });
            } else {
                alert('Your seller KYC documents are currently under Admin review. You will be able to post land listings once your account is verified.');
            }
        }

        function showSection(sectionName) {
            if (!IS_SELLER_VERIFIED && sectionName === 'add-listing') {
                showSellerVerificationRequiredModal();
                return;
            }
            if (!sectionInfo[sectionName]) {
                sectionName = 'dashboard';
            }

            const targetSectionId = `section-${sectionName}`;
            const hasTargetSection = Boolean(document.getElementById(targetSectionId));
            if (!hasTargetSection) {
                sectionName = 'dashboard';
            }

            // Update navigation
            navItems.forEach(item => {
                if (item.dataset.section === sectionName) {
                    item.classList.add('active');
                } else {
                    item.classList.remove('active');
                }
            });

            // Update sections
            sections.forEach(section => {
                if (section.id === `section-${sectionName}`) {
                    section.classList.add('active');
                } else {
                    section.classList.remove('active');
                }
            });

            // Update page title & dashboard-only header controls
            if (sectionInfo[sectionName]) {
                pageHeading.textContent = sectionInfo[sectionName].title;
                pageSubheading.textContent = sectionInfo[sectionName].subtitle;
                const breadcrumb = document.getElementById('sellerBreadcrumbCurrent');
                if (breadcrumb) {
                    breadcrumb.textContent = sectionInfo[sectionName].title;
                }
            }

            const dashHeaderControls = document.getElementById('sellerDashboardHeaderControls');
            if (dashHeaderControls) {
                dashHeaderControls.style.display = sectionName === 'dashboard' ? 'flex' : 'none';
            }

            const topBarEl = document.querySelector('.main-content > .top-bar');
            const topBreadcrumbEl = document.getElementById('sellerBreadcrumbCurrent')?.parentElement;
            if (topBarEl) {
                topBarEl.style.display = sectionName === 'add-listing' ? 'none' : '';
            }
            if (topBreadcrumbEl) {
                topBreadcrumbEl.style.display = sectionName === 'add-listing' ? 'none' : '';
            }

            try {
                localStorage.setItem(SELLER_SECTION_STORAGE_KEY, sectionName);
            } catch (error) {
            }

            if (window.location.hash !== `#${sectionName}`) {
                history.replaceState(null, '', `#${sectionName}`);
            }

            window.dispatchEvent(new window.CustomEvent('seller:section-changed', {
                detail: { sectionName }
            }));

            refreshRealtimeOnSectionChange(sectionName);

            // Close mobile offcanvas sidebar
            closeSellerSidebarOnMobile();
        }

        window.showSection = showSection;

        // Dashboard Header Filter Popover (filters in-place without leaving Dashboard)
        const dashFilterBtn = document.getElementById('sellerHeaderFilterBtn');
        const dashFilterMenu = document.getElementById('sellerDashboardFilterMenu');
        const dashFilterLabel = document.getElementById('sellerHeaderFilterLabel');

        dashFilterBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            dashFilterMenu?.classList.toggle('hidden');
        });
        document.addEventListener('click', () => dashFilterMenu?.classList.add('hidden'));

        document.querySelectorAll('.seller-dash-filter-opt').forEach((opt) => {
            opt.addEventListener('click', () => {
                const filterVal = opt.getAttribute('data-dash-filter') || 'all';
                if (dashFilterLabel) {
                    dashFilterLabel.textContent = filterVal === 'all' ? 'Filter' : opt.textContent.trim();
                }
                document.querySelectorAll('.seller-dash-filter-opt').forEach((b) => {
                    b.classList.remove('text-emerald-800', 'bg-emerald-50', 'font-semibold');
                    b.classList.add('text-gray-700', 'font-medium');
                });
                opt.classList.add('text-emerald-800', 'bg-emerald-50', 'font-semibold');
                opt.classList.remove('text-gray-700', 'font-medium');

                document.querySelectorAll('#section-dashboard tbody tr[data-listing-status]').forEach((row) => {
                    const st = (row.getAttribute('data-listing-status') || '').toLowerCase();
                    const matches = filterVal === 'all'
                        || (filterVal === 'available' && (st === 'available' || st === 'in_inquiry'))
                        || (filterVal === 'reserved' && st === 'reserved')
                        || (filterVal === 'sold' && (st === 'sold' || st === 'closed'));
                    row.style.display = matches ? '' : 'none';
                });

                dashFilterMenu?.classList.add('hidden');
            });
        });

        navItems.forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                const sectionName = item.dataset.section;
                showSection(sectionName);
            });
        });

        const serverInitialSection = <?= json_encode((string) ($initialSection ?? ''), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const initialSectionFromHash = (window.location.hash || '').replace('#', '').trim();
        let initialSection = (serverInitialSection && sectionInfo[serverInitialSection])
            ? serverInitialSection
            : (sectionInfo[initialSectionFromHash] ? initialSectionFromHash : '');

        if (initialSection && !document.getElementById(`section-${initialSection}`)) {
            initialSection = '';
        }

        if (!initialSection) {
            try {
                const savedSection = localStorage.getItem(SELLER_SECTION_STORAGE_KEY) || '';
                initialSection = sectionInfo[savedSection] && document.getElementById(`section-${savedSection}`)
                    ? savedSection
                    : '';

                if (!initialSection && savedSection) {
                    localStorage.removeItem(SELLER_SECTION_STORAGE_KEY);
                }
            } catch (error) {
                initialSection = '';
            }
        }

        showSection(initialSection || 'dashboard');

        window.addEventListener('seller:inquiry-updated', () => {
            refreshSellerSidebarCounts();
            refreshSellerDashboardSection(true);
        });

        window.addEventListener('seller:listing-updated', () => {
            refreshSellerSidebarCounts();
            refreshSellerDashboardSection(true);
        });

        const listingFilterBtns = document.querySelectorAll('#section-listings .filter-btn[data-filter]');
        let listingCards = [];
        const listingEmptyState = document.getElementById('seller-listings-empty');
        const listingEmptyTitle = document.getElementById('seller-listings-empty-title');
        const listingEmptyDescription = document.getElementById('seller-listings-empty-description');
        const editModal = document.getElementById('seller-edit-listing-modal');
        const deleteModal = document.getElementById('seller-delete-listing-modal');
        const editForm = document.getElementById('seller-edit-listing-form');
        const editStatus = document.getElementById('seller-edit-status');
        const editSubmitBtn = document.getElementById('seller-edit-submit-btn');
        const deleteConfirmBtn = document.getElementById('seller-delete-confirm-btn');
        const csrfTokenValue = document.querySelector('#add-listing-form input[name="<?= csrf_token() ?>"]')?.value || '';
        const csrfTokenName = '<?= csrf_token() ?>';
        let activeListingFilter = 'all';
        let pendingDeleteListingId = null;

        function syncListingCards() {
            listingCards = Array.from(document.querySelectorAll('#section-listings .listing-card'));
        }

        syncListingCards();

        function updateListingEmptyState(visibleCount, hasQuery) {
            if (!listingEmptyState || !listingEmptyTitle || !listingEmptyDescription) {
                return;
            }

            const hasListings = listingCards.length > 0;
            const shouldShowEmpty = !hasListings || visibleCount === 0;

            listingEmptyState.hidden = !shouldShowEmpty;
            listingEmptyState.classList.toggle('is-visible', shouldShowEmpty);

            if (!shouldShowEmpty) {
                return;
            }

            if (!hasListings) {
                listingEmptyTitle.textContent = 'No listings yet';
                listingEmptyDescription.textContent = 'Your property listings for this account will appear here once they are created.';
                return;
            }

            listingEmptyTitle.textContent = 'No matching listings';
            listingEmptyDescription.textContent = activeListingFilter !== 'all'
                ? 'Try a different status filter.'
                : 'No listings are available for this view.';
        }

        function applyListingFilters() {
            syncListingCards();
            let visibleCount = 0;

            listingCards.forEach((card) => {
                const matchesFilter = activeListingFilter === 'all' || card.dataset.listingStatus === activeListingFilter;
                const isVisible = matchesFilter;

                card.hidden = !isVisible;
                card.classList.toggle('is-hidden', !isVisible);

                if (isVisible) {
                    visibleCount += 1;
                }
            });

            updateListingEmptyState(visibleCount, false);
        }

        function listingRequestHeaders() {
            const headers = {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            };

            if (csrfTokenValue) {
                headers[csrfTokenName] = csrfTokenValue;
            }

            return headers;
        }

        function openListingModal(modal) {
            if (!modal) return;
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('modal-open');
        }

        function closeListingModal(modal) {
            if (!modal) return;
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            if (modal === editModal) {
                resetEditModalFeedback();
            }
            if (!document.querySelector('.seller-listing-modal.is-open')) {
                document.body.classList.remove('modal-open');
            }
        }

        function setEditStatus(message = '', type = '') {
            if (!editStatus) return;
            editStatus.textContent = message;
            editStatus.hidden = message === '';
            editStatus.className = 'seller-listing-modal-status';
            if (type) {
                editStatus.classList.add(`is-${type}`);
            }
        }

        function setEditBusy(isBusy, message = '') {
            if (editModal) {
                editModal.classList.toggle('is-busy', isBusy);
            }
            if (editSubmitBtn) {
                editSubmitBtn.disabled = isBusy;
                editSubmitBtn.textContent = isBusy ? 'Saving...' : 'Save Changes';
            }
            if (message) {
                setEditStatus(message, isBusy ? 'loading' : '');
            }
        }

        function resetEditModalFeedback() {
            setEditBusy(false);
            setEditStatus('');
        }

        function deriveTitleStatusFromListing(listing) {
            if (Number(listing?.is_titled || 0) === 1) {
                return 'clean';
            }

            if (Number(listing?.has_tax_declaration || 0) === 1) {
                return 'tax-declaration';
            }

            return 'untitled';
        }

        let editOriginalPrice = 0;
        let editFavoritesCount = 0;

        function updateEditPricePreview() {
            const previewEl = document.getElementById('editPriceChangePreview');
            const priceField = editForm?.querySelector('#edit-price');
            if (!previewEl || !priceField) return;

            const newVal = parseFloat(priceField.value || '0');
            if (!editOriginalPrice || !newVal || Math.abs(newVal - editOriginalPrice) < 0.01) {
                previewEl.className = 'hidden mt-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold';
                previewEl.textContent = '';
                return;
            }

            const pct = Math.round(((newVal - editOriginalPrice) / editOriginalPrice) * 1000) / 10;
            const oldFmt = `₱${Math.round(editOriginalPrice).toLocaleString('en-US')}`;
            const newFmt = `₱${Math.round(newVal).toLocaleString('en-US')}`;
            const buyerNote = `Will notify ${editFavoritesCount} ${editFavoritesCount === 1 ? 'buyer' : 'buyers'} who favorited`;

            if (pct < 0) {
                previewEl.className = 'mt-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200';
                previewEl.textContent = `${Math.abs(pct)}% OFF (${oldFmt} → ${newFmt}) • ${buyerNote}`;
            } else {
                previewEl.className = 'mt-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200';
                previewEl.textContent = `Price Up +${pct}% (${oldFmt} → ${newFmt}) • ${buyerNote}`;
            }
        }

        function fillEditForm(listing) {
            if (!editForm || !listing) return;
            resetEditModalFeedback();

            editOriginalPrice = Number(listing.price || 0);
            editFavoritesCount = Number(listing.favorites_count || 0);

            editForm.querySelector('#edit-listing-id').value = String(listing.listing_id || '');
            editForm.querySelector('#edit-title').value = String(listing.title || '');
            editForm.querySelector('#edit-property-type').value = String(listing.property_type || '');
            editForm.querySelector('#edit-price').value = String(listing.price || '');
            if (editForm.querySelector('#edit-reservation-fee')) {
                editForm.querySelector('#edit-reservation-fee').value = String(listing.reservation_fee || 25000);
            }
            if (editForm.querySelector('#edit-complete-address')) {
                editForm.querySelector('#edit-complete-address').value = [listing.barangay, listing.city, listing.province].filter(Boolean).join(', ');
            }
            editForm.querySelector('#edit-province').value = String(listing.province || '');
            editForm.querySelector('#edit-city').value = String(listing.city || '');
            editForm.querySelector('#edit-barangay').value = String(listing.barangay || '');
            editForm.querySelector('#edit-title-status').value = deriveTitleStatusFromListing(listing);
            editForm.querySelector('#edit-road-access').value = String(listing.road_access_type || '');
            editForm.querySelector('#edit-view-type').value = String(listing.view_type || 'none');
            editForm.querySelector('#edit-developing-area').value = String(Number(listing.developing_area || 0));
            editForm.querySelector('#edit-investment-ready').value = String(Number(listing.investment_ready || 0));
            editForm.querySelector('#edit-description').value = String(listing.description || '');
            editForm.querySelector('#edit-latitude').value = String(listing.latitude || listing.Latitude || '');
            editForm.querySelector('#edit-longitude').value = String(listing.longitude || listing.Longitude || '');

            const lastModEl = document.getElementById('editLastModifiedText');
            if (lastModEl) {
                lastModEl.textContent = listing.updated_at ? `Last modified: ${listing.updated_at}` : 'Last modified: Just now';
            }

            const isVerified = ['true', '1'].includes(String(listing.is_verified_listing || '').toLowerCase().trim());
            const banner = document.getElementById('editVerifiedBanner');
            if (banner) banner.classList.toggle('hidden', !isVerified);

            ['#edit-title-status', '#edit-province', '#edit-city', '#edit-barangay'].forEach((sel) => {
                const el = editForm.querySelector(sel);
                if (!el) return;
                el.disabled = isVerified;
                if (el.tagName === 'INPUT') el.readOnly = isVerified;
                el.classList.toggle('cursor-not-allowed', isVerified);
                el.classList.toggle('bg-gray-100', isVerified);
                el.classList.toggle('bg-white', !isVerified);
            });
            editForm.querySelectorAll('.edit-lock-caption').forEach((cap) => {
                cap.style.display = isVerified ? 'block' : 'none';
            });

            updateEditPricePreview();
        }

        editForm?.querySelector('#edit-price')?.addEventListener('input', updateEditPricePreview);

        document.getElementById('editRequestReverifyBtn')?.addEventListener('click', async () => {
            const listingId = Number(editForm?.querySelector('#edit-listing-id')?.value || 0);
            if (!listingId) return;
            const res = await fetch(`<?= base_url('seller/listings/request-reverification') ?>/${listingId}`, {
                method: 'POST',
                headers: listingRequestHeaders(),
            });
            const data = await res.json().catch(() => ({}));
            setEditStatus(data.message || 'Re-verification requested.', res.ok ? 'success' : 'error');
        });

        async function openEditListingModal(listingId) {
            try {
                const response = await fetch(`<?= base_url('seller/listings') ?>/${Number(listingId)}`, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();
                if (!response.ok || data?.status !== 'success' || !data?.listing) {
                    throw new Error(data?.message || 'Unable to load listing details.');
                }

                fillEditForm(data.listing);
                openListingModal(editModal);
            } catch (error) {
                alert(error?.message || 'Unable to open edit modal.');
            }
        }

        async function submitEditListing(event) {
            event.preventDefault();
            if (!editForm) return;

            const listingId = Number(editForm.querySelector('#edit-listing-id')?.value || 0);
            if (listingId <= 0) {
                alert('Invalid listing selected.');
                return;
            }

            const payload = {};
            editForm.querySelectorAll('[name]').forEach((field) => {
                if (!field || typeof field.name !== 'string') {
                    return;
                }
                payload[field.name] = field.value;
            });

            setEditBusy(true, 'Updating listing...');

            try {
                const response = await fetch(`<?= base_url('seller/listings/update') ?>/${listingId}`, {
                    method: 'POST',
                    headers: listingRequestHeaders(),
                    body: JSON.stringify(payload)
                });

                const data = await response.json();
                if (!response.ok || data?.status !== 'success') {
                    throw new Error(data?.message || 'Failed to update listing.');
                }

                setEditStatus('Listing updated successfully. Refreshing...', 'success');
                if (editSubmitBtn) {
                    editSubmitBtn.textContent = 'Updated';
                }
                window.setTimeout(() => {
                    window.location.reload();
                }, 900);
            } catch (error) {
                setEditStatus(error?.message || 'Failed to update listing.', 'error');
                setEditBusy(false);
            }
        }

        async function confirmDeleteListing() {
            const listingId = Number(pendingDeleteListingId || 0);
            if (listingId <= 0) {
                closeListingModal(deleteModal);
                return;
            }

            try {
                const response = await fetch(`<?= base_url('seller/listings') ?>/${listingId}`, {
                    method: 'DELETE',
                    headers: listingRequestHeaders()
                });

                const data = await response.json();
                if (!response.ok || data?.status !== 'success') {
                    throw new Error(data?.message || 'Failed to delete listing.');
                }

                closeListingModal(deleteModal);
                pendingDeleteListingId = null;
                window.location.reload();
            } catch (error) {
                alert(error?.message || 'Failed to delete listing.');
            }
        }

        listingFilterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeListingFilter = btn.dataset.filter || 'all';
                listingFilterBtns.forEach((filterBtn) => filterBtn.classList.remove('active'));
                btn.classList.add('active');
                applyListingFilters();
            });
        });

        applyListingFilters();

        document.addEventListener('click', (event) => {
            const editBtn = event.target.closest('#section-listings .listing-edit-btn');
            if (editBtn) {
                const card = editBtn.closest('.listing-card');
                const listingId = Number(card?.dataset?.listingId || 0);
                if (listingId > 0) {
                    openEditListingModal(listingId);
                }
                return;
            }

            const deleteBtn = event.target.closest('#section-listings .listing-delete-btn');
            if (deleteBtn) {
                const card = deleteBtn.closest('.listing-card');
                const listingId = Number(card?.dataset?.listingId || 0);
                if (listingId > 0) {
                    if (window.LandlyModal) {
                        window.LandlyModal.confirm({
                            variant: 'danger',
                            title: 'Delete Property Listing?',
                            message: 'Are you sure you want to delete this listing? It will be removed from the Nasugbu marketplace.',
                            notice: 'Deleted listings and their associated verification records cannot be recovered.',
                            confirmText: 'Delete Listing',
                            cancelText: 'Cancel',
                            onConfirm: async () => {
                                pendingDeleteListingId = listingId;
                                await confirmDeleteListing();
                            },
                        });
                    } else {
                        pendingDeleteListingId = listingId;
                        openListingModal(deleteModal);
                    }
                }
                return;
            }

            const closeBtn = event.target.closest('[data-modal-close]');
            if (closeBtn) {
                const modalKey = closeBtn.getAttribute('data-modal-close');
                if (modalKey === 'edit') {
                    closeListingModal(editModal);
                }
                if (modalKey === 'delete') {
                    closeListingModal(deleteModal);
                    pendingDeleteListingId = null;
                }
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            closeListingModal(editModal);
            closeListingModal(deleteModal);
            pendingDeleteListingId = null;
        });

        if (editForm) {
            editForm.addEventListener('submit', submitEditListing);
        }

        if (deleteConfirmBtn) {
            deleteConfirmBtn.addEventListener('click', confirmDeleteListing);
        }

        // Period buttons functionality
        const periodBtns = document.querySelectorAll('.period-btn');
        periodBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                periodBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });

        // Message item click
        const messageItems = document.querySelectorAll('.message-item');
        messageItems.forEach(item => {
            item.addEventListener('click', () => {
                messageItems.forEach(m => m.classList.remove('active'));
                item.classList.add('active');
                item.classList.remove('unread');
                item.querySelector('.message-unread-dot')?.remove();
            });
        });
    </script>
</body>
</html>
