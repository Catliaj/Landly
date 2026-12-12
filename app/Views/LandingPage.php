<?php
$availableListings = array_values(array_filter(
    is_array($availableListings ?? null) ? $availableListings : [],
    static fn(array $listing): bool => strtolower(trim((string) ($listing['listing_status'] ?? ''))) === 'available'
));
$listingMapPins = array_values(array_filter(
    array_map(static function (array $listing): ?array {
        $lat = isset($listing['latitude']) && is_numeric($listing['latitude']) ? (float) $listing['latitude'] : null;
        $lng = isset($listing['longitude']) && is_numeric($listing['longitude']) ? (float) $listing['longitude'] : null;
        if ($lat === null || $lng === null) {
            return null;
        }

        return [
            'id' => (int) ($listing['listing_id'] ?? 0),
            'title' => (string) ($listing['title'] ?? 'Untitled Listing'),
            'location' => (string) ($listing['location_label'] ?? 'Nasugbu, Batangas'),
            'price' => (float) ($listing['price_value'] ?? 0),
            'area' => (float) ($listing['area_value'] ?? 0),
            'type' => (string) ($listing['property_type_label'] ?? 'Land'),
            'image' => (string) ($listing['image_url'] ?? base_url('default1.png')),
            'lat' => $lat,
            'lng' => $lng,
        ];
    }, $availableListings),
    static fn(?array $pin): bool => is_array($pin)
));
$availableResultCount = count($availableListings);
$jsonFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Landly | Find and Secure Premium Land in Nasugbu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <style>
        :root {
            --emerald-900: #134e35;
            --emerald-800: #165b3e;
            --emerald-700: #186a48;
            --emerald-600: #1f7a52;
            --emerald-100: #e7f3ec;
            --emerald-50: #f3f9f5;
            --bg-page: #f7f9f8;
            --surface: #ffffff;
            --border: #e5e7eb;
            --border-strong: #d1d5db;
            --text-primary: #111827;
            --text-secondary: #4b5563;
            --text-muted: #6b7280;
            --shadow-sm: 0 1px 2px rgba(17, 24, 39, 0.05);
            --shadow-md: 0 6px 20px rgba(17, 24, 39, 0.08);
            --shadow-lg: 0 18px 40px rgba(17, 24, 39, 0.14);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Inter", system-ui, -apple-system, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--bg-page);
            color: var(--text-primary);
            line-height: 1.5;
            overflow-x: hidden;
        }

        img {
            max-width: 100%;
            display: block;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            width: min(1240px, 100% - 40px);
            margin: 0 auto;
        }

        /* === HEADER / NAVBAR (Matches Screenshot 1) === */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
        }

        .nav-bar {
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 1.35rem;
            color: var(--text-primary);
            letter-spacing: -0.02em;
        }

        .brand-mark {
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brand-mark svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links a {
            font-size: 0.92rem;
            font-weight: 500;
            color: var(--text-secondary);
            padding: 22px 2px;
            position: relative;
            transition: color 0.2s ease;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--emerald-800);
            font-weight: 600;
        }

        .nav-links a.active::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 3px;
            border-radius: 3px 3px 0 0;
            background: var(--emerald-700);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .btn-text {
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--text-primary);
            padding: 9px 14px;
            border-radius: 8px;
            transition: background 0.2s ease;
        }

        .btn-text:hover {
            background: var(--emerald-50);
            color: var(--emerald-800);
        }

        .btn-emerald {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--emerald-800);
            color: #ffffff;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 10px 18px;
            border-radius: 8px;
            border: 1px solid var(--emerald-800);
            cursor: pointer;
            transition: background 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
        }

        .btn-emerald:hover {
            background: var(--emerald-900);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(19, 78, 53, 0.22);
        }

        /* === HERO BANNER (Matches Screenshot 1) === */
        .hero-wrapper {
            padding: 24px 0 12px;
            background: var(--surface);
        }

        .hero-banner {
            position: relative;
            border-radius: 18px;
            overflow: hidden;
            min-height: 440px;
            display: flex;
            align-items: center;
            box-shadow: var(--shadow-md);
            background: #134e35;
        }

        .hero-slides {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        .hero-slide {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 0.8s ease;
        }

        .hero-slide.active {
            opacity: 1;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            z-index: 1;
            background: linear-gradient(90deg, rgba(11, 36, 25, 0.78) 0%, rgba(11, 36, 25, 0.45) 55%, rgba(11, 36, 25, 0.15) 100%);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 620px;
            padding: 56px 52px;
            color: #ffffff;
        }

        .hero-content h1 {
            font-size: clamp(2rem, 3.8vw, 3.05rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.025em;
            margin-bottom: 14px;
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.25);
        }

        .hero-content p {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.9);
            max-width: 490px;
            margin-bottom: 28px;
            line-height: 1.6;
        }

        .hero-ctas {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            align-items: center;
        }

        .btn-pill-white {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            color: var(--text-primary);
            font-size: 0.92rem;
            font-weight: 600;
            padding: 12px 22px;
            border-radius: 999px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.14);
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .btn-pill-white:hover {
            transform: translateY(-2px);
            background: #f3f4f6;
        }

        .btn-pill-outline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(19, 78, 53, 0.45);
            backdrop-filter: blur(6px);
            color: #ffffff;
            border: 1.5px solid rgba(255, 255, 255, 0.85);
            font-size: 0.92rem;
            font-weight: 600;
            padding: 11px 22px;
            border-radius: 999px;
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .btn-pill-outline:hover {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.16);
        }

        .hero-dots {
            position: absolute;
            bottom: 18px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 3;
            display: flex;
            gap: 8px;
        }

        .hero-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.45);
            border: none;
            cursor: pointer;
            transition: width 0.25s ease, background 0.25s ease;
        }

        .hero-dot.active {
            width: 22px;
            background: #ffffff;
        }

        /* === OPPORTUNITY / FEATURES SECTION (Matches Screenshot 1) === */
        .opportunity-section {
            background: var(--surface);
            padding: 44px 0 56px;
            border-bottom: 1px solid var(--border);
        }

        .section-title-center {
            text-align: center;
            margin-bottom: 32px;
        }

        .section-title-center h2 {
            font-size: clamp(1.5rem, 2.5vw, 2rem);
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.02em;
        }

        .section-title-center p {
            margin-top: 8px;
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .opportunity-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }

        .opportunity-card {
            background: var(--bg-page);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .opportunity-card:hover {
            transform: translateY(-3px);
            background: var(--surface);
            border-color: #b7dcc6;
            box-shadow: var(--shadow-md);
        }

        .opportunity-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--emerald-100);
            color: var(--emerald-800);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
        }

        .opportunity-icon svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
        }

        .opportunity-card h3 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 6px;
        }

        .opportunity-card p {
            font-size: 0.86rem;
            color: var(--text-secondary);
            line-height: 1.55;
        }

        /* === SPLIT MARKETPLACE & MAP VIEW (Matches Screenshot 3) === */
        .marketplace-section {
            padding: 52px 0;
        }

        .marketplace-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .marketplace-header h2 {
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .marketplace-header p {
            color: var(--text-muted);
            font-size: 0.92rem;
            margin-top: 4px;
        }

        .split-marketplace {
            display: grid;
            grid-template-columns: 380px 1fr;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            height: 620px;
        }

        .split-sidebar {
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--border);
            background: var(--surface);
            height: 100%;
            overflow: hidden;
        }

        .split-search-box {
            padding: 14px 16px 10px;
            border-bottom: 1px solid var(--border);
        }

        .search-input-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f3f4f6;
            border: 1px solid transparent;
            border-radius: 10px;
            padding: 9px 12px;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .search-input-wrap:focus-within {
            background: #ffffff;
            border-color: var(--emerald-700);
        }

        .search-input-wrap svg {
            width: 16px;
            height: 16px;
            color: var(--text-muted);
            flex-shrink: 0;
        }

        .search-input-wrap input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            font-size: 0.88rem;
            color: var(--text-primary);
        }

        .filter-chips-row {
            display: flex;
            gap: 6px;
            padding: 10px 16px;
            overflow-x: auto;
            border-bottom: 1px solid var(--border);
        }

        .filter-chip {
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--text-secondary);
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.15s ease;
        }

        .filter-chip.active,
        .filter-chip:hover {
            background: var(--emerald-800);
            color: #ffffff;
            border-color: var(--emerald-800);
        }

        .split-cards-list {
            flex: 1;
            overflow-y: auto;
            padding: 12px 14px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .split-card {
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            background: var(--surface);
            cursor: pointer;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            flex-shrink: 0;
        }

        .split-card:hover,
        .split-card.active {
            border-color: var(--emerald-700);
            box-shadow: 0 4px 14px rgba(22, 91, 62, 0.12);
        }

        .split-card-img-wrap {
            position: relative;
            height: 132px;
            background: #e5e7eb;
        }

        .split-card-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .split-card-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: #fef08a;
            color: #854d0e;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .split-card-body {
            padding: 12px 14px;
        }

        .split-card-title {
            font-size: 0.94rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .split-card-meta {
            font-size: 0.78rem;
            color: var(--text-muted);
            margin-bottom: 10px;
        }

        .split-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .split-card-price {
            font-size: 0.98rem;
            font-weight: 800;
            color: var(--text-primary);
        }

        .btn-card-action {
            background: var(--emerald-800);
            color: #ffffff;
            border: none;
            border-radius: 7px;
            padding: 6px 12px;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .btn-card-action:hover {
            background: var(--emerald-900);
        }

        .split-map-panel {
            position: relative;
            height: 100%;
            background: #dce8e0;
        }

        #landingListingsMap {
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .map-layer-toggle {
            position: absolute;
            top: 14px;
            right: 14px;
            z-index: 400;
            display: flex;
            gap: 6px;
            background: rgba(255, 255, 255, 0.94);
            padding: 5px;
            border-radius: 10px;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border);
        }

        .map-layer-btn {
            border: none;
            background: transparent;
            padding: 6px 11px;
            border-radius: 7px;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--text-secondary);
            cursor: pointer;
        }

        .map-layer-btn.active {
            background: var(--emerald-800);
            color: #ffffff;
        }

        /* Custom pulsing map pin */
        .landly-map-pin {
            position: relative;
            width: 30px;
            height: 30px;
        }

        .landly-map-pin-core {
            width: 24px;
            height: 24px;
            border-radius: 50% 50% 50% 0;
            background: var(--emerald-700);
            border: 3px solid #ffffff;
            transform: rotate(-45deg);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.35);
            position: relative;
            z-index: 2;
        }

        .landly-map-pin.is-active .landly-map-pin-core {
            background: #16a34a;
            transform: rotate(-45deg) scale(1.15);
        }

        .landly-map-pin.is-active::after {
            content: "";
            position: absolute;
            top: 14px;
            left: 12px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 2px solid rgba(22, 163, 74, 0.55);
            background: rgba(22, 163, 74, 0.18);
            transform: translate(-50%, -50%);
            animation: pinPulse 1.8s infinite ease-out;
        }

        @keyframes pinPulse {
            0% { transform: translate(-50%, -50%) scale(0.6); opacity: 0.9; }
            100% { transform: translate(-50%, -50%) scale(1.8); opacity: 0; }
        }

        /* === FOOTER === */
        .site-footer {
            background: var(--surface);
            border-top: 1px solid var(--border);
            padding: 48px 0 28px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.6fr 1fr 1fr 1.2fr;
            gap: 32px;
            padding-bottom: 32px;
            border-bottom: 1px solid var(--border);
        }

        .footer-desc {
            margin-top: 12px;
            font-size: 0.88rem;
            color: var(--text-muted);
            max-width: 300px;
        }

        .footer-col h4 {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 12px;
        }

        .footer-col a {
            display: block;
            font-size: 0.86rem;
            color: var(--text-secondary);
            margin-bottom: 8px;
            transition: color 0.15s ease;
        }

        .footer-col a:hover {
            color: var(--emerald-800);
        }

        .footer-bottom {
            padding-top: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.82rem;
            color: var(--text-muted);
        }

        /* === FLOATING LANDLYBOT LAUNCHER & PREVIEW (Matches Screenshots 1 & 4) === */
        .bot-fab {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 900;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--emerald-800);
            color: #ffffff;
            border: 3px solid #ffffff;
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .bot-fab:hover {
            transform: scale(1.06);
            background: var(--emerald-900);
        }

        .bot-fab-badge {
            position: absolute;
            top: -3px;
            right: -3px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #ef4444;
            color: #ffffff;
            font-size: 0.72rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ffffff;
        }

        .bot-popup {
            position: fixed;
            bottom: 92px;
            right: 24px;
            z-index: 900;
            width: 340px;
            background: var(--surface);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border);
            display: none;
            flex-direction: column;
        }

        .bot-popup.open {
            display: flex;
        }

        .bot-popup-header {
            background: var(--emerald-900);
            color: #ffffff;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .bot-popup-identity {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .bot-avatar {
            position: relative;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.16);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .bot-online-dot {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #22c55e;
            border: 2px solid var(--emerald-900);
        }

        .bot-popup-identity strong {
            display: block;
            font-size: 0.94rem;
            line-height: 1.2;
        }

        .bot-popup-identity span {
            font-size: 0.74rem;
            color: rgba(255, 255, 255, 0.78);
        }

        .bot-close-btn {
            background: transparent;
            border: none;
            color: #ffffff;
            font-size: 1.2rem;
            cursor: pointer;
            line-height: 1;
        }

        .bot-popup-body {
            background: #f5f7f6;
            padding: 14px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-height: 290px;
            overflow-y: auto;
        }

        .bot-msg {
            max-width: 85%;
            padding: 10px 13px;
            border-radius: 14px;
            font-size: 0.85rem;
            line-height: 1.45;
        }

        .bot-msg.assistant {
            background: #ffffff;
            color: var(--text-primary);
            border: 1px solid var(--border);
            align-self: flex-start;
            border-bottom-left-radius: 4px;
        }

        .bot-msg.user {
            background: var(--emerald-700);
            color: #ffffff;
            align-self: flex-end;
            border-bottom-right-radius: 4px;
        }

        .bot-popup-footer {
            padding: 10px 12px;
            background: #ffffff;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .bot-popup-footer a {
            flex: 1;
            text-align: center;
        }

        /* === LANDING AUTH POPUP MODAL === */
        .landing-auth-overlay {
            position: fixed;
            inset: 0;
            z-index: 1200;
            background: rgba(17, 24, 39, 0.62);
            backdrop-filter: blur(6px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .landing-auth-overlay.open {
            display: flex;
        }

        .landing-auth-card {
            position: relative;
            width: min(896px, 100%);
            max-height: 90vh;
            border-radius: 16px;
            overflow: hidden;
            background: #ffffff;
            display: grid;
            grid-template-columns: 5fr 7fr;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
        }

        .landing-auth-left {
            background:
                linear-gradient(155deg, rgba(6, 78, 59, 0.96) 0%, rgba(6, 95, 70, 0.92) 100%),
                url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat;
            color: #ffffff;
            padding: 32px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 24px;
        }

        .landing-auth-left h2 {
            font-size: 1.65rem;
            font-weight: 800;
            line-height: 1.22;
            margin-bottom: 10px;
        }

        .landing-auth-left p {
            font-size: 0.88rem;
            color: rgba(255, 255, 255, 0.86);
            margin-bottom: 20px;
            line-height: 1.55;
        }

        .landing-auth-checks {
            display: flex;
            flex-direction: column;
            gap: 11px;
            font-size: 0.86rem;
        }

        .landing-auth-check {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255, 255, 255, 0.95);
            font-weight: 500;
        }

        .landing-auth-left-toggle {
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.16);
            font-size: 0.83rem;
            color: rgba(255, 255, 255, 0.85);
            display: flex;
            flex-direction: column;
            gap: 8px;
            align-items: flex-start;
        }

        .landing-auth-left-toggle button {
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 8px;
            padding: 7px 14px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .landing-auth-left-toggle button:hover {
            background: rgba(255, 255, 255, 0.24);
        }

        .landing-auth-right {
            overflow-y: auto;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            background: #ffffff;
        }

        .landing-auth-sticky-head {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #ffffff;
            border-bottom: 1px solid #f3f4f6;
            padding: 18px 28px 14px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .landing-auth-sticky-head h3 {
            font-size: 1.35rem;
            font-weight: 800;
            color: #111827;
            margin: 0 0 2px;
        }

        .landing-auth-sub {
            font-size: 0.84rem;
            color: #6b7280;
            margin: 0;
        }

        .landing-auth-body {
            padding: 18px 28px 24px;
        }

        .landing-auth-field {
            margin-bottom: 12px;
        }

        .landing-auth-field label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 5px;
        }

        .landing-auth-field input[type="text"],
        .landing-auth-field input[type="email"],
        .landing-auth-field input[type="tel"],
        .landing-auth-field input[type="password"] {
            width: 100%;
            padding: 10px 13px;
            border-radius: 10px;
            border: 1px solid #d1d5db;
            background: #f9fafb;
            color: #111827;
            font-size: 0.88rem;
            outline: none;
            box-sizing: border-box;
        }

        .landing-auth-field input:focus {
            background: #ffffff;
            border-color: #047857;
            box-shadow: 0 0 0 3px rgba(4, 120, 87, 0.14);
        }

        .landing-pw-wrap {
            position: relative;
        }

        .landing-pw-wrap input {
            padding-right: 42px !important;
        }

        .landing-pw-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6b7280;
            cursor: pointer;
            padding: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .landing-pw-toggle:hover {
            color: #111827;
        }

        .landing-auth-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .landing-auth-pills {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
            padding: 4px;
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 14px;
        }

        .landing-auth-pill {
            padding: 9px 10px;
            border-radius: 8px;
            border: none;
            background: transparent;
            color: #374151;
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .landing-auth-pill.active {
            background: #065f46;
            color: #ffffff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
        }

        .landing-dropzone {
            position: relative;
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            padding: 12px 10px;
            background: #f9fafb;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
        }

        .landing-dropzone:hover {
            border-color: #047857;
            background: #ecfdf5;
        }

        .landing-dropzone.has-file {
            border-color: #047857;
            background: #f0fdf4;
        }

        .landing-dropzone input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .landing-dropzone-title {
            font-size: 0.78rem;
            font-weight: 700;
            color: #111827;
        }

        .landing-dropzone-hint {
            font-size: 0.71rem;
            color: #6b7280;
            word-break: break-word;
        }

        .landing-seller-kyc-box {
            padding: 12px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            margin-bottom: 12px;
        }

        .landing-seller-kyc-title {
            font-size: 0.78rem;
            font-weight: 700;
            color: #065f46;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .landing-auth-alert {
            display: none;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .landing-auth-alert.error {
            display: block;
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .landing-auth-alert.success {
            display: block;
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .landing-auth-switch {
            margin-top: 14px;
            text-align: center;
            font-size: 0.84rem;
            color: #6b7280;
        }

        .landing-auth-switch button {
            background: none;
            border: none;
            color: #065f46;
            font-weight: 700;
            cursor: pointer;
        }

        @media (max-width: 767px) {
            .landing-auth-card {
                grid-template-columns: 1fr;
            }
            .landing-auth-left {
                display: none;
            }
            .landing-auth-row {
                grid-template-columns: 1fr;
            }
            .landing-auth-sticky-head,
            .landing-auth-body {
                padding-left: 18px;
                padding-right: 18px;
            }
        }

        .landing-auth-close {
            flex-shrink: 0;
            width: 34px;
            height: 34px;
            border-radius: 9999px;
            border: 1px solid #e5e7eb;
            background: #ffffff;
            color: #111827;
            font-size: 1.2rem;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .landing-auth-close:hover {
            background: #f3f4f6;
        }

        /* === RESPONSIVE === */
        @media (max-width: 980px) {
            .opportunity-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .split-marketplace {
                grid-template-columns: 1fr;
                height: auto;
            }
            .split-sidebar {
                max-height: 380px;
                border-right: none;
                border-bottom: 1px solid var(--border);
            }
            .split-map-panel {
                height: 360px;
            }
            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 640px) {
            .nav-links {
                display: none;
            }
            .hero-content {
                padding: 36px 24px;
            }
            .opportunity-grid,
            .footer-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <header class="site-header">
        <div class="container nav-bar">
            <a href="<?= base_url('/') ?>" class="brand-link">
                <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4H13V25H30V32H6V4Z" fill="#134E35"/><path d="M15 4H21V18H30V23H15V4Z" fill="#228B5B"/></svg></span>
                <span>Landly</span>
            </a>

            <nav class="nav-links">
                <a href="#" class="active">Home</a>
                <a href="#marketplace">Properties</a>
                <a href="#features">Features</a>
                <a href="#marketplace">Map</a>
                <a href="#contact">About</a>
            </nav>

            <div class="nav-actions">
                <a href="<?= base_url('auth') ?>" class="btn-text" data-auth-modal="login">Log in</a>
                <a href="<?= base_url('auth') ?>?mode=signup" class="btn-emerald" data-auth-modal="signup">Sign Up &rarr;</a>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="hero-wrapper">
            <div class="container">
                <div class="hero-banner">
                    <div class="hero-slides" id="heroSlides">
                        <div class="hero-slide active" style="background-image: url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1600&q=85');"></div>
                        <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1600&q=85');"></div>
                        <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1600&q=85');"></div>
                    </div>
                    <div class="hero-overlay"></div>

                    <div class="hero-content">
                        <h1>Find and secure premium land in Nasugbu</h1>
                        <p>Explore verified lots in Nasugbu, Batangas and discover the right property for your next residential, agricultural, or commercial investment.</p>
                        <div class="hero-ctas">
                            <a href="#marketplace" class="btn-pill-white">Explore properties &rarr;</a>
                            <a href="<?= base_url('auth') ?>" class="btn-pill-outline">Get started &rarr;</a>
                        </div>
                    </div>

                    <div class="hero-dots" id="heroDots">
                        <button type="button" class="hero-dot active" data-slide="0" aria-label="Slide 1"></button>
                        <button type="button" class="hero-dot" data-slide="1" aria-label="Slide 2"></button>
                        <button type="button" class="hero-dot" data-slide="2" aria-label="Slide 3"></button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features / Opportunity Section -->
        <section class="opportunity-section" id="features">
            <div class="container">
                <div class="section-title-center">
                    <h2>Your Next Land Opportunity</h2>
                    <p>Verified land listings, transparent documentation, and direct buyer-to-seller communication.</p>
                </div>

                <div class="opportunity-grid">
                    <div class="opportunity-card">
                        <div class="opportunity-icon">
                            <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <h3>Verified Lots</h3>
                        <p>Admin-reviewed seller profiles and land title documents help buyers browse with confidence.</p>
                    </div>

                    <div class="opportunity-card">
                        <div class="opportunity-icon">
                            <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <h3>Nasugbu Focused</h3>
                        <p>Interactive satellite mapping pinpoints barangay, road access, and exact property coordinates.</p>
                    </div>

                    <div class="opportunity-card">
                        <div class="opportunity-icon">
                            <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        </div>
                        <h3>Direct Inquiries</h3>
                        <p>Send inquiries directly to verified sellers and continue conversations in real-time messaging.</p>
                    </div>

                    <div class="opportunity-card">
                        <div class="opportunity-icon">
                            <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        </div>
                        <h3>Safe &amp; Moderated</h3>
                        <p>Built-in listing and message reporting keeps the Nasugbu marketplace transparent and secure.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Split Marketplace & Map Section (Matches Screenshot 3) -->
        <section class="marketplace-section" id="marketplace">
            <div class="container">
                <div class="marketplace-header">
                    <div>
                        <h2>Explore Verified Lots in Nasugbu</h2>
                        <p><?= $availableResultCount ?> available <?= $availableResultCount === 1 ? 'property' : 'properties' ?> ready for inquiry and inspection</p>
                    </div>
                    <a href="<?= base_url('auth') ?>" class="btn-emerald">Open Full Marketplace &rarr;</a>
                </div>

                <div class="split-marketplace">
                    <aside class="split-sidebar">
                        <div class="split-search-box">
                            <div class="search-input-wrap">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                                <input type="text" id="landingSearchInput" placeholder="Search for marketplace..." />
                            </div>
                        </div>

                        <div class="filter-chips-row" id="landingFilterChips">
                            <button type="button" class="filter-chip active" data-type="all">All</button>
                            <button type="button" class="filter-chip" data-type="agricultural">Agricultural</button>
                            <button type="button" class="filter-chip" data-type="residential">Residential</button>
                            <button type="button" class="filter-chip" data-type="commercial">Commercial</button>
                            <button type="button" class="filter-chip" data-type="beach">Beach Lot</button>
                        </div>

                        <div class="split-cards-list" id="landingCardsList">
                            <?php if ($availableListings === []): ?>
                                <div style="padding: 24px; text-align: center; color: var(--text-muted); font-size: 0.9rem;">
                                    No available listings found yet. Sign up to check new properties!
                                </div>
                            <?php else: ?>
                                <?php foreach ($availableListings as $idx => $listing): ?>
                                    <?php
                                        $lid = (int) ($listing['listing_id'] ?? 0);
                                        $title = (string) ($listing['title'] ?? 'Untitled Listing');
                                        $loc = (string) ($listing['location_label'] ?? 'Nasugbu, Batangas');
                                        $price = (float) ($listing['price_value'] ?? 0);
                                        $area = (float) ($listing['area_value'] ?? 0);
                                        $typeLabel = (string) ($listing['property_type_label'] ?? 'Land');
                                        $imgUrl = (string) ($listing['image_url'] ?? base_url('default1.png'));
                                        $lat = $listing['latitude'] ?? '';
                                        $lng = $listing['longitude'] ?? '';
                                    ?>
                                    <div class="split-card <?= $idx === 0 ? 'active' : '' ?>"
                                         data-listing-id="<?= $lid ?>"
                                         data-type="<?= esc(strtolower($typeLabel)) ?>"
                                         data-search="<?= esc(strtolower($title . ' ' . $loc . ' ' . $typeLabel)) ?>"
                                         data-lat="<?= esc((string) $lat) ?>"
                                         data-lng="<?= esc((string) $lng) ?>">
                                        <div class="split-card-img-wrap">
                                            <img src="<?= esc($imgUrl) ?>" alt="<?= esc($title) ?>" onerror="this.onerror=null;this.src='<?= base_url('default1.png') ?>';">
                                            <span class="split-card-badge" style="background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;">&#10003; Verified Title &amp; Lot</span>
                                        </div>
                                        <div class="split-card-body">
                                            <div class="split-card-title"><?= esc($title) ?></div>
                                            <div class="split-card-meta"><?= number_format($area) ?> sqm &bull; <?= esc($typeLabel) ?> &bull; <?= esc($loc) ?></div>
                                            <div class="split-card-footer">
                                                <span class="split-card-price">&#8369;<?= number_format($price, 0) ?></span>
                                                <a href="<?= base_url('auth') ?>" class="btn-card-action">Inquire Now</a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </aside>

                    <div class="split-map-panel">
                        <div class="map-layer-toggle">
                            <button type="button" class="map-layer-btn active" id="btnSatelliteLayer">Satellite</button>
                            <button type="button" class="map-layer-btn" id="btnStreetLayer">Street</button>
                        </div>
                        <div id="landingListingsMap"></div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer" id="contact">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <a href="<?= base_url('/') ?>" class="brand-link">
                        <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4H13V25H30V32H6V4Z" fill="#134E35"/><path d="M15 4H21V18H30V23H15V4Z" fill="#228B5B"/></svg></span>
                        <span>Landly</span>
                    </a>
                    <p class="footer-desc">A verified land marketplace connecting buyers, sellers, and administrators across Nasugbu, Batangas.</p>
                </div>

                <div class="footer-col">
                    <h4>Marketplace</h4>
                    <a href="<?= base_url('auth') ?>">Browse Verified Lots</a>
                    <a href="<?= base_url('auth') ?>">Saved Properties</a>
                    <a href="<?= base_url('auth') ?>">Send Inquiries</a>
                    <a href="<?= base_url('auth') ?>">Message Sellers</a>
                </div>

                <div class="footer-col">
                    <h4>Platform</h4>
                    <a href="<?= base_url('auth') ?>">Seller Verification</a>
                    <a href="<?= base_url('auth') ?>">Document Review</a>
                    <a href="<?= base_url('auth') ?>">Interactive Map</a>
                    <a href="<?= base_url('auth') ?>">LandlyBot Assistant</a>
                </div>

                <div class="footer-col">
                    <h4>Get Started</h4>
                    <p style="font-size: 0.86rem; color: var(--text-muted); margin-bottom: 14px;">Create a buyer or seller account to access full listing details and messaging.</p>
                    <a href="<?= base_url('auth') ?>" class="btn-emerald" style="display: inline-flex;">Open Landly App &rarr;</a>
                </div>
            </div>

            <div class="footer-bottom">
                <span>&copy; <?= date('Y') ?> Landly. All rights reserved.</span>
                <span>Nasugbu, Batangas, Philippines</span>
            </div>
        </div>
    </footer>

    <!-- Floating LandlyBot Widget (Matches Screenshots 1 & 4) -->
    <div class="bot-popup" id="landingBotPopup">
        <div class="bot-popup-header">
            <div class="bot-popup-identity">
                <div class="bot-avatar">
                    &#129302;
                    <span class="bot-online-dot"></span>
                </div>
                <div>
                    <strong>LandlyBot</strong>
                    <span>Real Estate Assistant</span>
                </div>
            </div>
            <button type="button" class="bot-close-btn" id="closeLandingBot" aria-label="Close chat">&times;</button>
        </div>
        <div class="bot-popup-body">
            <div class="bot-msg assistant">
                Hello! Need help finding verified land in Nasugbu or tracking your inquiry?
            </div>
            <div class="bot-msg user">
                Show me available lots in Nasugbu!
            </div>
            <div class="bot-msg assistant">
                We currently have <?= $availableResultCount ?> verified <?= $availableResultCount === 1 ? 'listing' : 'listings' ?> available. Sign in as a buyer to chat with me live and get tailored property matches!
            </div>
        </div>
        <div class="bot-popup-footer">
            <a href="<?= base_url('auth') ?>" class="btn-emerald" style="justify-content: center;">Sign in to Chat Live &rarr;</a>
        </div>
    </div>

    <button type="button" class="bot-fab" id="landingBotFab" aria-label="Open LandlyBot">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        <span class="bot-fab-badge">1</span>
    </button>

    <div class="landing-auth-overlay" id="landingAuthModalOverlay" aria-hidden="true">
        <div class="landing-auth-card" role="dialog" aria-modal="true" aria-label="Sign in or create account">
            <div class="landing-auth-left">
                <div style="display:inline-flex;align-items:center;gap:10px;font-weight:800;font-size:1.25rem;">
                    <svg width="28" height="28" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4H13V25H30V32H6V4Z" fill="#FFFFFF"/><path d="M15 4H21V18H30V23H15V4Z" fill="#95D5B2"/></svg>
                    <span>Landly</span>
                </div>

                <div>
                    <h2 id="landingAuthLeftTitle">Join the Nasugbu Land Marketplace</h2>
                    <p id="landingAuthLeftSub">Access verified agricultural, residential, and coastal properties in Batangas.</p>
                    <div class="landing-auth-checks">
                        <div class="landing-auth-check">&#10003; Verified Land Titles &amp; Mapping</div>
                        <div class="landing-auth-check">&#10003; Direct Buyer&ndash;Seller Transactions</div>
                        <div class="landing-auth-check">&#10003; Secure Document Vault &amp; KYC</div>
                    </div>
                </div>

                <div class="landing-auth-left-toggle">
                    <span id="landingLeftToggleHint">Already have an account?</span>
                    <button type="button" id="landingLeftToggleBtn">Sign In</button>
                </div>
            </div>

            <div class="landing-auth-right">
                <div class="landing-auth-sticky-head">
                    <div>
                        <h3 id="landingAuthHeadTitle">Welcome back</h3>
                        <p class="landing-auth-sub" id="landingAuthHeadSub">Enter your credentials to access your account</p>
                    </div>
                    <button type="button" class="landing-auth-close" id="landingAuthClose" aria-label="Close">&times;</button>
                </div>

                <div class="landing-auth-body">
                    <div class="landing-auth-alert" id="landingAuthAlert"></div>

                    <!-- Login Panel -->
                    <div id="landingLoginPanel">
                        <form id="landingLoginForm" action="<?= base_url('auth/login') ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="landing-auth-field">
                                <label for="landing-login-email">Email Address</label>
                                <input id="landing-login-email" name="email" type="email" placeholder="you@example.com" required />
                            </div>
                            <div class="landing-auth-field">
                                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px;">
                                    <label for="landing-login-password" style="margin:0;">Password</label>
                                    <a href="<?= base_url('auth') ?>" style="font-size:0.75rem;font-weight:600;color:#065f46;text-decoration:none;">Forgot password?</a>
                                </div>
                                <div class="landing-pw-wrap">
                                    <input id="landing-login-password" name="password" type="password" placeholder="Enter your password" required />
                                    <button type="button" class="landing-pw-toggle" data-toggle-pw="landing-login-password" aria-label="Toggle password visibility">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    </button>
                                </div>
                            </div>
                            <label style="display:inline-flex;align-items:center;gap:8px;font-size:0.82rem;color:#4b5563;margin:4px 0 14px;cursor:pointer;">
                                <input type="checkbox" name="remember_me" value="1" style="accent-color:#065f46;">
                                <span>Remember me</span>
                            </label>
                            <button type="submit" class="btn-emerald" id="landingLoginSubmit" style="width:100%;justify-content:center;padding:12px;">Sign In</button>
                        </form>
                        <div class="landing-auth-switch">
                            Don't have an account? <button type="button" id="landingSwitchToSignup">Create one</button>
                        </div>
                    </div>

                    <!-- Signup Panel -->
                    <div id="landingSignupPanel" style="display:none;">
                        <div class="landing-auth-pills">
                            <button type="button" class="landing-auth-pill active" id="landingRoleBuyer">Buyer (Browse &amp; Inquire)</button>
                            <button type="button" class="landing-auth-pill" id="landingRoleSeller">Seller (List &amp; Verify Land)</button>
                        </div>

                        <form id="landingSignupForm" action="<?= base_url('auth/signup/buyer') ?>" method="post" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            <input type="hidden" name="role" id="landingSignupRole" value="buyer" />

                            <div class="landing-auth-row">
                                <div class="landing-auth-field">
                                    <label for="landing-fn">First Name *</label>
                                    <input id="landing-fn" name="first_name" type="text" placeholder="Juan" required />
                                </div>
                                <div class="landing-auth-field">
                                    <label for="landing-ln">Last Name *</label>
                                    <input id="landing-ln" name="last_name" type="text" placeholder="Dela Cruz" required />
                                </div>
                            </div>

                            <div class="landing-auth-row">
                                <div class="landing-auth-field">
                                    <label for="landing-em">Email Address *</label>
                                    <input id="landing-em" name="email" type="email" placeholder="you@example.com" required />
                                </div>
                                <div class="landing-auth-field">
                                    <label for="landing-ph">Phone Number (+63) *</label>
                                    <input id="landing-ph" name="phone" type="tel" placeholder="+63 917 123 4567" required />
                                </div>
                            </div>

                            <div class="landing-auth-field">
                                <label for="landing-pw">Password *</label>
                                <div class="landing-pw-wrap">
                                    <input id="landing-pw" name="password" type="password" placeholder="At least 8 characters" required />
                                    <button type="button" class="landing-pw-toggle" data-toggle-pw="landing-pw" aria-label="Toggle password visibility">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Buyer Upload Dropzones -->
                            <div id="landingBuyerUploadsWrap" class="landing-auth-row" style="margin-bottom:12px;">
                                <div class="landing-dropzone" data-dropzone>
                                    <input id="landing-id" name="valid_id" type="file" accept="image/*,.pdf" required />
                                    <span class="landing-dropzone-title">Valid Government ID *</span>
                                    <span class="landing-dropzone-hint" data-dz-hint>Click or drop JPG, PNG, PDF</span>
                                </div>
                                <div class="landing-dropzone" data-dropzone>
                                    <input id="landing-photo" name="profile_image" type="file" accept="image/*" />
                                    <span class="landing-dropzone-title">Profile Photo (Optional)</span>
                                    <span class="landing-dropzone-hint" data-dz-hint>Click or drop JPG, PNG</span>
                                </div>
                            </div>

                            <!-- Seller KYC Verification Box -->
                            <div id="landingSellerSelfieWrap" class="landing-seller-kyc-box" style="display:none;">
                                <div class="landing-seller-kyc-title">&#128737;&#65039; Seller Verification Requirement (KYC)</div>
                                <div class="landing-auth-row">
                                    <div class="landing-dropzone" data-dropzone>
                                        <input id="landing-seller-id" name="valid_id" type="file" accept="image/*,.pdf" disabled />
                                        <span class="landing-dropzone-title">Valid Government ID *</span>
                                        <span class="landing-dropzone-hint" data-dz-hint>Click or drop JPG, PNG, PDF</span>
                                    </div>
                                    <div class="landing-dropzone" data-dropzone>
                                        <input id="landing-selfie" name="selfie_with_id" type="file" accept="image/*,.pdf" disabled />
                                        <span class="landing-dropzone-title">Selfie With Valid ID *</span>
                                        <span class="landing-dropzone-hint" data-dz-hint>Click or drop clear selfie</span>
                                    </div>
                                </div>
                                <div style="margin-top:8px;">
                                    <div class="landing-dropzone" data-dropzone style="padding:10px;">
                                        <input id="landing-seller-photo" name="profile_image" type="file" accept="image/*" disabled />
                                        <span class="landing-dropzone-title">Profile Photo (Optional)</span>
                                        <span class="landing-dropzone-hint" data-dz-hint>Click or drop JPG, PNG</span>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn-emerald" id="landingSignupSubmit" style="width:100%;justify-content:center;padding:12px;margin-top:4px;">Create Buyer Account</button>
                        </form>

                        <div class="landing-auth-switch">
                            Already have an account? <button type="button" id="landingSwitchToLogin">Sign In</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        (function () {
            // Hero Slideshow
            const slides = document.querySelectorAll('#heroSlides .hero-slide');
            const dots = document.querySelectorAll('#heroDots .hero-dot');
            let currentSlide = 0;

            function goToSlide(index) {
                slides.forEach((s, i) => s.classList.toggle('active', i === index));
                dots.forEach((d, i) => d.classList.toggle('active', i === index));
                currentSlide = index;
            }

            dots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    goToSlide(Number(dot.dataset.slide || 0));
                });
            });

            if (slides.length > 1) {
                setInterval(() => {
                    goToSlide((currentSlide + 1) % slides.length);
                }, 5500);
            }

            // LandlyBot Popup Toggle
            const botFab = document.getElementById('landingBotFab');
            const botPopup = document.getElementById('landingBotPopup');
            const closeBot = document.getElementById('closeLandingBot');

            botFab?.addEventListener('click', () => {
                botPopup?.classList.toggle('open');
            });

            closeBot?.addEventListener('click', () => {
                botPopup?.classList.remove('open');
            });

            // Split Marketplace Filtering
            const searchInput = document.getElementById('landingSearchInput');
            const filterChips = document.querySelectorAll('#landingFilterChips .filter-chip');
            const cards = document.querySelectorAll('#landingCardsList .split-card');
            let activeType = 'all';

            function applyLandingFilters() {
                const q = (searchInput?.value || '').trim().toLowerCase();
                cards.forEach((card) => {
                    const type = (card.dataset.type || '').toLowerCase();
                    const hay = (card.dataset.search || '').toLowerCase();
                    const matchesType = activeType === 'all' || type.includes(activeType);
                    const matchesQuery = q === '' || hay.includes(q);
                    card.style.display = matchesType && matchesQuery ? 'block' : 'none';
                });
            }

            searchInput?.addEventListener('input', applyLandingFilters);
            filterChips.forEach((chip) => {
                chip.addEventListener('click', () => {
                    filterChips.forEach((c) => c.classList.remove('active'));
                    chip.classList.add('active');
                    activeType = chip.dataset.type || 'all';
                    applyLandingFilters();
                });
            });

            // Interactive Leaflet Map
            const mapContainer = document.getElementById('landingListingsMap');
            if (mapContainer && typeof L !== 'undefined') {
                const pins = <?= json_encode($listingMapPins, $jsonFlags) ?>;
                const defaultCenter = [14.0728, 120.6322]; // Nasugbu, Batangas
                const map = L.map('landingListingsMap', { zoomControl: false }).setView(defaultCenter, 12);
                L.control.zoom({ position: 'bottomright' }).addTo(map);

                const satelliteLayer = L.tileLayer(
                    'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
                    { maxZoom: 19, attribution: 'Tiles &copy; Esri' }
                ).addTo(map);

                const streetLayer = L.tileLayer(
                    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
                    { maxZoom: 19, attribution: '&copy; OpenStreetMap' }
                );

                const btnSat = document.getElementById('btnSatelliteLayer');
                const btnStr = document.getElementById('btnStreetLayer');

                btnSat?.addEventListener('click', () => {
                    if (!map.hasLayer(satelliteLayer)) map.addLayer(satelliteLayer);
                    if (map.hasLayer(streetLayer)) map.removeLayer(streetLayer);
                    btnSat.classList.add('active');
                    btnStr?.classList.remove('active');
                });

                btnStr?.addEventListener('click', () => {
                    if (!map.hasLayer(streetLayer)) map.addLayer(streetLayer);
                    if (map.hasLayer(satelliteLayer)) map.removeLayer(satelliteLayer);
                    btnStr.classList.add('active');
                    btnSat?.classList.remove('active');
                });

                const markersById = {};

                function createPinIcon(isActive) {
                    return L.divIcon({
                        className: '',
                        html: `<div class="landly-map-pin ${isActive ? 'is-active' : ''}"><div class="landly-map-pin-core"></div></div>`,
                        iconSize: [30, 30],
                        iconAnchor: [15, 28],
                        popupAnchor: [0, -26]
                    });
                }

                pins.forEach((pin, index) => {
                    const marker = L.marker([pin.lat, pin.lng], { icon: createPinIcon(index === 0) }).addTo(map);
                    marker.bindPopup(`
                        <div style="min-width:190px;font-family:Inter,sans-serif;">
                            <strong style="display:block;font-size:13px;margin-bottom:3px;">${pin.title}</strong>
                            <div style="font-size:11px;color:#6b7280;margin-bottom:6px;">${pin.location}</div>
                            <div style="font-weight:700;color:#134e35;font-size:13px;">&#8369;${Number(pin.price).toLocaleString()}</div>
                        </div>
                    `);
                    markersById[pin.id] = marker;

                    marker.on('click', () => {
                        setActiveListing(pin.id);
                    });
                });

                if (pins.length > 0) {
                    const bounds = L.latLngBounds(pins.map((p) => [p.lat, p.lng]));
                    map.fitBounds(bounds, { padding: [50, 50], maxZoom: 14 });
                }

                function setActiveListing(listingId) {
                    cards.forEach((c) => {
                        c.classList.toggle('active', Number(c.dataset.listingId) === Number(listingId));
                    });
                    Object.entries(markersById).forEach(([id, marker]) => {
                        marker.setIcon(createPinIcon(Number(id) === Number(listingId)));
                    });
                }

                cards.forEach((card) => {
                    card.addEventListener('click', () => {
                        const id = Number(card.dataset.listingId || 0);
                        const lat = parseFloat(card.dataset.lat || '');
                        const lng = parseFloat(card.dataset.lng || '');
                        setActiveListing(id);
                        if (!Number.isNaN(lat) && !Number.isNaN(lng)) {
                            map.flyTo([lat, lng], 15, { duration: 0.7 });
                            markersById[id]?.openPopup();
                        }
                    });
                });
            }

            // Native Auth Popup Modal on Landing Page (No iframe)
            const authOverlay = document.getElementById('landingAuthModalOverlay');
            const authClose = document.getElementById('landingAuthClose');
            const authAlert = document.getElementById('landingAuthAlert');
            const loginPanel = document.getElementById('landingLoginPanel');
            const signupPanel = document.getElementById('landingSignupPanel');
            const switchToSignup = document.getElementById('landingSwitchToSignup');
            const switchToLogin = document.getElementById('landingSwitchToLogin');
            const roleBuyerBtn = document.getElementById('landingRoleBuyer');
            const roleSellerBtn = document.getElementById('landingRoleSeller');
            const signupRoleInput = document.getElementById('landingSignupRole');
            const sellerSelfieWrap = document.getElementById('landingSellerSelfieWrap');
            const buyerUploadsWrap = document.getElementById('landingBuyerUploadsWrap');
            const buyerIdInput = document.getElementById('landing-id');
            const buyerPhotoInput = document.getElementById('landing-photo');
            const sellerIdInput = document.getElementById('landing-seller-id');
            const sellerSelfieInput = document.getElementById('landing-selfie');
            const sellerPhotoInput = document.getElementById('landing-seller-photo');
            const headTitleEl = document.getElementById('landingAuthHeadTitle');
            const headSubEl = document.getElementById('landingAuthHeadSub');
            const leftToggleHint = document.getElementById('landingLeftToggleHint');
            const leftToggleBtn = document.getElementById('landingLeftToggleBtn');
            const signupSubmitBtn = document.getElementById('landingSignupSubmit');
            const loginForm = document.getElementById('landingLoginForm');
            const signupForm = document.getElementById('landingSignupForm');

            function showAuthAlert(type, message) {
                if (!authAlert) return;
                authAlert.className = `landing-auth-alert ${type}`;
                authAlert.textContent = message;
            }

            function clearAuthAlert() {
                if (!authAlert) return;
                authAlert.className = 'landing-auth-alert';
                authAlert.textContent = '';
            }

            function setModalMode(mode) {
                clearAuthAlert();
                const isSignup = mode === 'signup';
                if (loginPanel) loginPanel.style.display = isSignup ? 'none' : 'block';
                if (signupPanel) signupPanel.style.display = isSignup ? 'block' : 'none';
                if (headTitleEl) headTitleEl.textContent = isSignup ? 'Create account' : 'Welcome back';
                if (headSubEl) headSubEl.textContent = isSignup ? 'Join the Nasugbu land marketplace' : 'Enter your credentials to access your account';
                if (leftToggleHint) leftToggleHint.textContent = isSignup ? 'Already have an account?' : "Don't have an account yet?";
                if (leftToggleBtn) leftToggleBtn.textContent = isSignup ? 'Sign In' : 'Create Account';
            }

            function setSignupRole(role) {
                const isSeller = role === 'seller';
                roleBuyerBtn?.classList.toggle('active', !isSeller);
                roleSellerBtn?.classList.toggle('active', isSeller);
                if (signupRoleInput) signupRoleInput.value = isSeller ? 'seller' : 'buyer';
                if (signupForm) signupForm.action = isSeller ? '<?= base_url('auth/signup/seller') ?>' : '<?= base_url('auth/signup/buyer') ?>';

                if (buyerUploadsWrap) buyerUploadsWrap.style.display = isSeller ? 'none' : 'grid';
                if (buyerIdInput) { buyerIdInput.disabled = isSeller; buyerIdInput.required = !isSeller; }
                if (buyerPhotoInput) { buyerPhotoInput.disabled = isSeller; }

                if (sellerSelfieWrap) sellerSelfieWrap.style.display = isSeller ? 'block' : 'none';
                if (sellerIdInput) { sellerIdInput.disabled = !isSeller; sellerIdInput.required = isSeller; }
                if (sellerSelfieInput) { sellerSelfieInput.disabled = !isSeller; sellerSelfieInput.required = isSeller; }
                if (sellerPhotoInput) { sellerPhotoInput.disabled = !isSeller; }

                if (signupSubmitBtn) signupSubmitBtn.textContent = isSeller ? 'Create Seller Account' : 'Create Buyer Account';
            }

            document.querySelectorAll('[data-toggle-pw]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const input = document.getElementById(btn.getAttribute('data-toggle-pw') || '');
                    if (!input) return;
                    input.type = input.type === 'password' ? 'text' : 'password';
                });
            });

            document.querySelectorAll('[data-dropzone] input[type="file"]').forEach((fileInput) => {
                fileInput.addEventListener('change', () => {
                    const dz = fileInput.closest('[data-dropzone]');
                    const hint = dz?.querySelector('[data-dz-hint]');
                    const file = fileInput.files && fileInput.files[0];
                    if (dz) dz.classList.toggle('has-file', Boolean(file));
                    if (hint) {
                        hint.textContent = file ? file.name : 'Click or drop file';
                    }
                });
            });

            leftToggleBtn?.addEventListener('click', () => {
                const isSignupVisible = signupPanel && signupPanel.style.display !== 'none';
                setModalMode(isSignupVisible ? 'login' : 'signup');
            });

            function openLandingAuthModal(mode) {
                if (!authOverlay) return;
                setModalMode(mode === 'signup' ? 'signup' : 'login');
                authOverlay.classList.add('open');
                authOverlay.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }

            function closeLandingAuthModal() {
                if (!authOverlay) return;
                authOverlay.classList.remove('open');
                authOverlay.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            switchToSignup?.addEventListener('click', () => setModalMode('signup'));
            switchToLogin?.addEventListener('click', () => setModalMode('login'));
            roleBuyerBtn?.addEventListener('click', () => setSignupRole('buyer'));
            roleSellerBtn?.addEventListener('click', () => setSignupRole('seller'));

            loginForm?.addEventListener('submit', async (e) => {
                e.preventDefault();
                clearAuthAlert();
                const btn = document.getElementById('landingLoginSubmit');
                if (btn) { btn.disabled = true; btn.textContent = 'Signing in...'; }
                try {
                    const res = await fetch(loginForm.action, {
                        method: 'POST',
                        body: new FormData(loginForm),
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (res.ok) {
                        showAuthAlert('success', 'Login successful! Redirecting...');
                        window.location.href = (res.redirected && res.url) ? res.url : '<?= base_url('/') ?>';
                        return;
                    }
                    let msg = 'Invalid email or password.';
                    try { const data = await res.json(); if (data?.message) msg = data.message; } catch (_) {}
                    showAuthAlert('error', msg);
                } catch (_) {
                    showAuthAlert('error', 'Unable to sign in. Please try again.');
                } finally {
                    if (btn) { btn.disabled = false; btn.textContent = 'Sign In'; }
                }
            });

            signupForm?.addEventListener('submit', async (e) => {
                e.preventDefault();
                clearAuthAlert();
                if (signupSubmitBtn) signupSubmitBtn.disabled = true;
                try {
                    const res = await fetch(signupForm.action, {
                        method: 'POST',
                        body: new FormData(signupForm),
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (res.ok) {
                        const wasSeller = (signupRoleInput?.value || 'buyer') === 'seller';
                        signupForm.reset();
                        document.querySelectorAll('[data-dropzone]').forEach((dz) => {
                            dz.classList.remove('has-file');
                            const hint = dz.querySelector('[data-dz-hint]');
                            if (hint) hint.textContent = 'Click or drop file';
                        });
                        setSignupRole('buyer');
                        setModalMode('login');
                        showAuthAlert('success', wasSeller
                            ? 'Registration submitted! Your Seller KYC documents are under review.'
                            : 'Account created! You can now sign in.');
                        return;
                    }
                    let msg = 'Registration failed. Please check your details.';
                    try { const data = await res.json(); if (data?.message) msg = data.message; } catch (_) {}
                    showAuthAlert('error', msg);
                } catch (_) {
                    showAuthAlert('error', 'Unable to register. Please try again.');
                } finally {
                    if (signupSubmitBtn) signupSubmitBtn.disabled = false;
                }
            });

            document.querySelectorAll('[data-auth-modal], a[href*="/auth"], a[href="auth"]').forEach((link) => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const explicitMode = link.getAttribute('data-auth-modal');
                    const text = (link.textContent || '').toLowerCase();
                    const mode = explicitMode || ((text.includes('sign up') || text.includes('get started')) ? 'signup' : 'login');
                    openLandingAuthModal(mode);
                });
            });

            authClose?.addEventListener('click', closeLandingAuthModal);
            authOverlay?.addEventListener('click', (e) => {
                if (e.target === authOverlay) closeLandingAuthModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && authOverlay?.classList.contains('open')) {
                    closeLandingAuthModal();
                }
            });
        })();
    </script>
</body>
</html>
