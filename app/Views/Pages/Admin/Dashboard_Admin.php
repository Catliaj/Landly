<?php helper('html'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard | Landly</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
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
            --sidebar-width: 280px;
            --chart-teal: #1D9E75;
            --chart-amber: #EF9F27;
            --chart-red: #E24B4A;
            --chart-gray: #888780;
            --chart-green: #639922;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: "Inter", system-ui, sans-serif; }

        body { background-color: var(--green-900); color: var(--cream-100); min-height: 100vh; overflow-x: hidden; line-height: 1.6; }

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

        .dashboard-container { display: flex; min-height: 100vh; position: relative; z-index: 1; }
        .sidebar {
            width: var(--sidebar-width);
            background: var(--green-900);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(149, 213, 178, 0.15);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 100;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
        }
        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(149, 213, 178, 0.1);
        }
        .brand { display: flex; align-items: center; gap: 12px; text-decoration: none; color: inherit; }
        .brand-badge { display: inline-flex; align-items: center; justify-content: center; width: 100px; max-width: 100px; height: auto; max-height: 100px; overflow: hidden; animation: pulse 3s ease-in-out infinite; }
        .brand-badge .brand-logo { width: 100px; height: 100%; max-height: 100px; object-fit: contain; display: block; }
        .brand-text { font-weight: 700; font-size: 1.3rem; letter-spacing: -0.5px; }
        .brand-subtitle { font-size: 0.7rem; color: var(--accent); text-transform: uppercase; letter-spacing: 1.5px; margin-top: 2px; }
        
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
            flex-shrink: 0;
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
            margin: 0;
        }
        
        .user-details span {
            font-size: 0.75rem;
            color: rgba(254, 250, 224, 0.6);
            margin: 0;
        }
        
        .member-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 8px;
            background: rgba(149, 213, 178, 0.2);
            border: 1px solid rgba(149, 213, 178, 0.4);
            border-radius: 12px;
            font-size: 0.65rem;
            color: var(--accent);
            margin-top: 6px;
        }
        
        .member-badge.inactive {
            background: rgba(229, 57, 53, 0.2);
            border-color: rgba(229, 57, 53, 0.4);
            color: #ffb4a9;
        }
        
        .sidebar-nav {
            flex: 1;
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
            color: rgba(254, 250, 224, 0.4);
            margin-bottom: 10px;
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 20px;
            color: rgba(254, 250, 224, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 500;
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
            background: rgba(149, 213, 178, 0.08);
            color: var(--cream-100);
        }
        
        .nav-item:hover::before {
            transform: scaleY(1);
        }
        
        .nav-item.active {
            background: rgba(149, 213, 178, 0.12);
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
            flex-shrink: 0;
        }
        .main-content { margin-left: var(--sidebar-width); padding: 32px; width: calc(100% - var(--sidebar-width)); }
        .section-content { display: none; }
        .section-content.active { display: block; }
        .top-bar { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 24px; }
        .page-title h1 { font-family: 'Playfair Display', serif; font-size: 26px; font-style: italic; color: #ffffff; font-weight: 700; }
        .page-title p { color: rgba(254, 250, 224, 0.85); margin-top: 6px; }
        .section-links { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .section-links a { text-decoration: none; padding: 8px 14px; border-radius: 999px; background: rgba(210, 180, 140, 0.25); color: var(--green-900); font-weight: 600; border: 1px solid rgba(210,180,140,.4); }
        .section-links a:hover { background: rgba(210, 180, 140, 0.4); }
        .stats-grid { display: grid; gap: 12px; }
        .stats-row-1 { grid-template-columns: repeat(4, 1fr); }
        .stats-row-2 { grid-template-columns: repeat(4, 1fr); margin-bottom: 24px; }
        .stats-row-label { font-size: 10px; color: rgba(255, 255, 255, 0.4); text-transform: uppercase; letter-spacing: 1px; font-weight: 600; margin-bottom: 8px; display: block; }
        .stat-card { background: #1e3a1e; border-radius: 10px; padding: 20px; border: none; border-left: 4px solid #4a7a4a; transition: all 0.2s ease; }
        .stat-card:hover { box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2); }
        .stat-card h3 { font-size: 12px; color: rgba(255, 255, 255, 0.55); margin-bottom: 12px; font-weight: 400; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-card .stat-value { font-size: 28px; font-weight: 600; color: #ffffff; display: block; margin-top: 8px; }
        .content-card { background: #1e3a1e; border-radius: 12px; padding: 28px; border: 1px solid rgba(255,255,255,0.06); margin-bottom: 20px; }
        .content-card h3 { font-size: 20px; font-weight: 600; color: #ffffff; margin-bottom: 20px; border-left: 3px solid #4a7a4a; padding-left: 12px; }
        table { width: 100%; border-collapse: collapse; }
        table thead { background: rgba(0,0,0,0.2); }
        table thead th { font-size: 12px; text-transform: uppercase; letter-spacing: 0.8px; color: rgba(255,255,255,0.45); padding: 12px 16px; font-weight: 600; text-align: left; }
        table tbody tr { border-bottom: 1px solid rgba(255,255,255,0.05); }
        table tbody tr:hover { background: rgba(255,255,255,0.03); }
        table tbody td { font-size: 14px; color: rgba(255,255,255,0.85); padding: 14px 16px; }
        .badge { display: inline-block; font-size: 11px; font-weight: 500; padding: 3px 10px; border-radius: 20px; letter-spacing: 0.3px; border: 1px solid; }
        .badge.active { background: #0d3d1f; color: #4ade80; border-color: #1a6b38; }
        .badge.pending { background: #3d2e00; color: #fbbf24; border-color: #6b4f00; }
        .badge.verified { background: #0d3d1f; color: #4ade80; border-color: #1a6b38; }
        .badge.rejected { background: #3d0d0d; color: #f87171; border-color: #6b1a1a; }
        .badge.suspended { background: #3d0d0d; color: #f87171; border-color: #6b1a1a; }
        .badge.available { background: #0d3d1f; color: #4ade80; border-color: #1a6b38; }
        .badge.closed { background: #3d0d0d; color: #f87171; border-color: #6b1a1a; }
        .badge.reserved { background: #3d2e00; color: #fbbf24; border-color: #6b4f00; }
        .btn { border: none; padding: 7px 16px; border-radius: 7px; font-size: 13px; font-weight: 500; cursor: pointer; transition: all 0.15s ease; color: #fff; }
        .btn:hover { transform: none; box-shadow: 0 4px 12px rgba(0,0,0,0.2); }
        .btn-primary, .btn-approve { background: #1a6b38; color: #fff; }
        .btn-primary:hover, .btn-approve:hover { background: #22883f; }
        .btn-danger, .btn-reject { background: #6b1a1a; color: #fff; }
        .btn-danger:hover, .btn-reject:hover { background: #8b2020; }
        .btn-neutral, .btn-view, .btn-deactivate { background: transparent; color: rgba(255,255,255,0.7); border: 1px solid rgba(255,255,255,0.2); }
        .btn-neutral:hover, .btn-view:hover, .btn-deactivate:hover { background: rgba(255,255,255,0.07); }
        .btn-sm { padding: 6px 12px; font-size: 12px; }
        .btn-success { background: #1a6b38; color: #fff; }
        .btn-success:hover { background: #22883f; }
        .btn-warning { background: #6b6b1a; color: #fff; }
        .btn-warning:hover { background: #888820; }
        .listings-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(400px, 1fr)); gap: 20px; margin-top: 20px; }
        .listing-card { background: #162e16; border-radius: 12px; padding: 0; overflow: hidden; display: flex; flex-direction: column; transition: all 0.2s ease; border: 1px solid rgba(255,255,255,0.07); }
        .listing-card:hover { border-color: rgba(255,255,255,0.14); box-shadow: 0 8px 16px rgba(0,0,0,0.3); }
        .listing-card-image { width: 100%; aspect-ratio: 1 / 1; background: #2a7a6a; object-fit: cover; display: flex; align-items: center; justify-content: center; color: rgba(254,250,224,0.5); font-size: 40px; position: relative; border-radius: 12px 12px 0 0; overflow: hidden; }
        .listing-card-image img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .listing-card-carousel { width: 100%; height: 100%; position: relative; }
        .listing-card-carousel button { transition: background 0.15s ease, transform 0.15s ease; }
        .listing-card-carousel button:hover { background: rgba(0,0,0,0.65); transform: translateY(-50%) scale(1.05); }
        .listing-card-content { padding: 16px 20px 20px; flex: 1; display: flex; flex-direction: column; }
        .listing-card-title { font-size: 17px; font-weight: 600; color: #ffffff; margin-bottom: 4px; }
        .listing-card-seller { font-size: 12px; color: rgba(255,255,255,0.4); margin-bottom: 8px; }
        .listing-card-description { font-size: 13px; color: rgba(255,255,255,0.55); margin-bottom: 10px; line-height: 1.4; flex: 1; max-height: 2.8em; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
        .listing-card-actions { display: flex; gap: 8px; margin-top: 14px; padding-top: 12px; border-top: 1px solid rgba(255,255,255,0.05); }
        .btn-sm { padding: 8px 16px; font-size: 13px; margin-right: 0; flex: 1; text-align: center; border-radius: 7px; }
        .btn-neutral.btn-sm { background: transparent; border: 1px solid rgba(255,255,255,0.2); color: rgba(255,255,255,0.7); }
        .btn-neutral.btn-sm:hover { background: rgba(255,255,255,0.07); }
        .btn-primary.btn-sm { background: #1a6b38; border: none; color: #fff; }
        .btn-primary.btn-sm:hover { background: #22883f; }
        .btn-danger.btn-sm { background: #6b1a1a; border: none; color: #fff; }
        .btn-danger.btn-sm:hover { background: #8b2020; }
        .btn-approved { background: #0d3d1f; color: #4ade80; border: 1px solid #1a6b38; }
        .btn-approved:hover { background: #124a27; }
        .btn-rejected { background: #3d0d0d; color: #f87171; border: 1px solid #6b1a1a; }
        .btn-rejected:hover { background: #521010; }
        .btn-incomplete { background: #3d2e00; color: #fbbf24; border: 1px solid #6b4f00; }
        .btn-incomplete:hover { background: #524000; }
        .sellers-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(380px, 1fr)); gap: 20px; margin-top: 20px; }
        .seller-card { background: #162e16; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; transition: all 0.2s ease; border: 1px solid rgba(255,255,255,0.07); }
        .seller-card:hover { border-color: rgba(255,255,255,0.14); box-shadow: 0 8px 16px rgba(0,0,0,0.3); }
        .seller-profile-pic { width: 80px; height: 100px; border-radius: 8px; background: #2a7a6a; color: #fff; font-size: 32px; font-weight: 600; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .seller-card-info { flex: 1; }
        .seller-card-header { display: flex; align-items: flex-start; gap: 16px; margin-bottom: 16px; }
        .seller-card-header > div:first-child { flex: 1; }
        .seller-card-name { font-size: 18px; font-weight: 600; color: #ffffff; margin-bottom: 4px; }
        .seller-card-id { font-size: 12px; color: rgba(255,255,255,0.45); margin-bottom: 8px; }
        .seller-card-details { font-size: 13px; color: rgba(255,255,255,0.8); margin-bottom: 12px; }
        .seller-card-details strong { color: rgba(255,255,255,0.45); font-weight: 600; }
        .seller-documents { border-top: 1px solid rgba(255,255,255,0.07); padding-top: 12px; margin-top: 12px; }
        .seller-documents-title { font-size: 10px; color: rgba(255,255,255,0.35); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; display: block; }
        .btn-files { background: transparent; color: rgba(255,255,255,0.7); border: 1px solid rgba(255,255,255,0.2); padding: 7px 16px; font-weight: 500; cursor: pointer; border-radius: 7px; transition: all 0.15s ease; display: inline-block; font-size: 13px; }
        .btn-files:hover { background: rgba(255,255,255,0.07); }
        .seller-card-actions { display: flex; gap: 8px; margin-left: auto; }
        .btn-approve { background: #1a6b38; color: #fff; padding: 7px 16px; border: none; font-weight: 500; cursor: pointer; border-radius: 7px; transition: all 0.15s ease; display: inline-flex; font-size: 13px; }
        .btn-approve:hover { background: #22883f; }
        .btn-reject { background: #6b1a1a; color: #fff; padding: 7px 16px; border: none; font-weight: 500; cursor: pointer; border-radius: 7px; transition: all 0.15s ease; display: inline-flex; font-size: 13px; }
        .btn-reject:hover { background: #8b2020; }
        .gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px; margin-top: 16px; }
        .gallery-thumbnail { width: 100%; aspect-ratio: 1; border-radius: 12px; object-fit: cover; cursor: pointer; transition: all .2s ease; border: 1px solid rgba(149,213,178,.15); }
        .gallery-thumbnail:hover { transform: scale(1.05); border-color: rgba(149,213,178,.35); }
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.65); backdrop-filter: blur(2px); align-items: center; justify-content: center; animation: fadeIn 0.3s ease; }
        .modal.active { display: flex; }
        .modal-content { background: #1a3a1a; border-radius: 14px; padding: 28px 32px; border: 1px solid rgba(255,255,255,0.1); max-width: 520px; width: 90%; box-shadow: 0 24px 48px rgba(0,0,0,0.4); max-height: 90vh; overflow-y: auto; position: relative; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .modal-header h2 { font-size: 18px; font-weight: 600; color: #ffffff; margin: 0; }
        .modal-close { position: absolute; top: 12px; right: 12px; color: rgba(255,255,255,0.5); font-size: 28px; font-weight: bold; cursor: pointer; background: rgba(255,255,255,0.07); border: none; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.15s ease; padding: 0; }
        .modal-close:hover { background: rgba(255,255,255,0.12); color: rgba(255,255,255,0.7); }
        .modal-body { margin-bottom: 20px; }
        .modal-body label { font-size: 12px; color: rgba(255,255,255,0.45); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; display: block; }
        .modal-body p { font-size: 14px; color: rgba(255,255,255,0.85); }
        .modal-footer { display: flex; justify-content: flex-end; gap: 10px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
        .confirmation-icon { width: 48px; height: 48px; background: rgba(239,68,68,0.15); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 16px; }
        .modal-gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 16px; }
        .modal-gallery-item { cursor: pointer; border-radius: 12px; overflow: hidden; border: 1px solid rgba(149,213,178,.2); transition: all .2s ease; }
        .modal-gallery-item:hover { border-color: rgba(149,213,178,.5); transform: scale(1.03); }
        .modal-gallery-image { width: 100%; aspect-ratio: 1; object-fit: cover; }
        .modal-title { color: var(--cream-100); margin-bottom: 16px; font-size: 1.2rem; font-weight: 700; }
        
        /* Listing Details Modal Styles */
        #listingDetailsModal .modal-content {
            max-width: 780px;
            width: 100%;
            padding: 0;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            max-height: 90vh;
        }
        
        .listing-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            background: #162e16;
            flex-shrink: 0;
        }
        
        .listing-modal-header h2 {
            font-size: 18px;
            font-weight: 600;
            color: #ffffff;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .listing-modal-body {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            flex: 1;
            overflow: hidden;
        }
        
        .listing-modal-left {
            padding: 20px 20px 20px 24px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            border-right: 1px solid rgba(255,255,255,0.07);
            overflow-y: auto;
        }
        
        .listing-modal-image {
            width: 100%;
            aspect-ratio: 1 / 1;
            height: auto;
            background: #2a7a6a;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }
        
        .listing-modal-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .listing-modal-image--empty {
            color: rgba(255,255,255,0.3);
            font-size: 36px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-direction: row;
        }
        
        .listing-modal-image--empty span {
            font-size: 14px;
        }
        
        .listing-modal-description {
            background: rgba(0,0,0,0.15);
            border-radius: 8px;
            padding: 12px 14px;
        }
        
        .listing-modal-description-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.35);
            margin-bottom: 6px;
            display: block;
        }
        
        .listing-modal-description-text {
            font-size: 13px;
            color: rgba(255,255,255,0.7);
            line-height: 1.6;
            max-height: 100px;
            overflow-y: auto;
        }
        
        .listing-modal-location-price {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .listing-modal-field-label {
            font-size: 10px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.35);
            display: block;
            margin-bottom: 2px;
        }
        
        .listing-modal-field-value {
            font-size: 14px;
            color: #ffffff;
            font-weight: 500;
        }
        
        .listing-modal-right {
            padding: 20px 24px 20px 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            overflow-y: auto;
        }
        
        .listing-modal-details-title {
            font-size: 15px;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 4px;
        }
        
        .listing-modal-details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        
        .listing-modal-detail-item {
            display: flex;
            flex-direction: column;
        }
        
        .listing-modal-detail-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: rgba(255,255,255,0.35);
            margin-bottom: 3px;
        }
        
        .listing-modal-detail-value {
            font-size: 14px;
            color: rgba(255,255,255,0.85);
            font-weight: 500;
        }
        
        .listing-modal-footer {
            padding: 14px 24px;
            border-top: 1px solid rgba(255,255,255,0.07);
            background: #162e16;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            flex-shrink: 0;
        }
        
        .listing-modal-footer button {
            padding: 8px 20px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: all 0.2s ease;
        }
        
        .listing-modal-footer .btn-close {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.2);
            color: rgba(255,255,255,0.7);
        }
        
        .listing-modal-footer .btn-close:hover {
            background: rgba(255,255,255,0.05);
            color: rgba(255,255,255,0.9);
        }
        
        .listing-modal-footer .btn-approve {
            background: #1a6b38;
            color: #fff;
        }
        
        .listing-modal-footer .btn-approve:hover {
            background: #22883f;
        }
        
        .listing-modal-footer .btn-reject {
            background: #6b1a1a;
            color: #fff;
        }
        
        .listing-modal-footer .btn-reject:hover {
            background: #8b2020;
        }
        
        /* Modal close button positioning */
        #listingDetailsModal .modal-close {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 30px;
            height: 30px;
            font-size: 16px;
        }
        
        .report-reason { background: rgba(241,196,15,.15); color: #f1c40f; padding: 4px 10px; border-radius: 6px; font-size: .8rem; font-weight: 500; display: inline-block; }
        .report-badge { padding: 4px 8px; border-radius: 6px; font-weight: 600; display: inline-block; cursor: pointer; transition: all .2s ease; }
        .report-badge.filed { background: rgba(46,204,113,.15); color: #2ecc71; }
        .report-badge.against { background: rgba(231, 76, 60,.15); color: #e74c3c; }
        .report-badge:hover { transform: scale(1.05); }
        .user-row { cursor: pointer; transition: all .2s ease; }
        .user-row:hover { background: rgba(149, 213, 178, 0.08); }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        
        /* User Filter Styles */
        #filterStatus, #filterRole, #filterVerification { 
            min-width: 120px;
        }
        
        #filterStatus:hover, #filterRole:hover, #filterVerification:hover {
            background: rgba(0,0,0,.4);
            border-color: rgba(149,213,178,.5);
        }
        
        /* Filter Bar Global Styles */
        .filter-bar { display: flex; gap: 12px; margin-bottom: 20px; padding: 16px; background: rgba(0,0,0,0.15); border-radius: 8px; flex-wrap: wrap; align-items: center; }
        .filter-bar label { font-size: 12px; color: rgba(255,255,255,0.45); margin-right: 6px; text-transform: uppercase; letter-spacing: 0.5px; }
        .filter-bar select, .filter-bar input { background: #1a3a1a; color: #fff; border: 1px solid rgba(255,255,255,0.15); border-radius: 7px; padding: 7px 12px; font-size: 13px; outline: none; font-family: inherit; }
        .filter-bar select:focus, .filter-bar input:focus { border-color: rgba(255,255,255,0.35); }
        .filter-bar option { background: #0f1f0f; color: #fff; }
        
        /* Report badge styles */
        .report-badge { padding: 4px 8px; border-radius: 6px; font-weight: 600; display: inline-block; cursor: pointer; transition: all 0.2s ease; font-size: 12px; }
        .report-badge.filed { background: rgba(46,204,113,0.15); color: #2ecc71; }
        .report-badge.against { background: rgba(231, 76, 60,0.15); color: #e74c3c; }
        .report-badge:hover { transform: scale(1.05); }
        
        /* Table utility classes */
        .table-empty-state { text-align: center; padding: 48px; color: rgba(255,255,255,0.35); font-size: 14px; font-style: italic; }
        .user-row { cursor: pointer; transition: all 0.2s ease; }
        .user-row:hover { background: rgba(255, 255, 255, 0.03); }
        
        /* Gallery styles */
        .gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px; margin-top: 16px; }
        .gallery-thumbnail { width: 100%; aspect-ratio: 1; border-radius: 12px; object-fit: cover; cursor: pointer; transition: all 0.2s ease; border: 1px solid rgba(255,255,255,0.1); }
        .gallery-thumbnail:hover { transform: scale(1.05); border-color: rgba(255,255,255,0.3); }
        
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        @media (max-width: 980px) {
            .dashboard-container { display: block; }
            .sidebar { position: relative; width: 100%; height: auto; }
            .main-content { margin-left: 0; width: 100%; padding: 16px; }
            .top-bar { flex-direction: column; align-items: flex-start; gap: 8px; }
            .page-title h1 { font-size: 1.6rem; }
            .section-links { width: 100%; justify-content: center; flex-wrap: wrap; }
            .section-links a { padding: 8px 10px; font-size: 0.82rem; }
            .stats-grid { grid-template-columns: 1fr; }
            .stats-row-1 { grid-template-columns: 1fr; }
            .stats-row-2 { grid-template-columns: 1fr; margin-bottom: 32px; }
            .listings-grid { grid-template-columns: 1fr; }
            table { font-size: 0.78rem; }
            .table-wrapper, .content-card { overflow-x: auto; }
            table th, table td { white-space: nowrap; }
            .badge { font-size: 0.72rem; }
            .listing-card-description { max-height: 80px; overflow: hidden; }
            .listing-card-actions { flex-wrap: wrap; }
            .btn-sm { flex: 1; min-width: calc(50% - 4px); }
            .sellers-grid { grid-template-columns: 1fr; }
            .seller-card { flex-direction: column; }
            .seller-card-header { flex-direction: column; }
            .seller-profile-pic { width: 100%; }
            .seller-card-actions { margin-left: 0; margin-top: 12px; width: 100%; }
            .chatbot { right: 12px; bottom: 12px; width: 260px; }
            .chatbot-content { height: 340px; }
            
            /* Responsive modal styles */
            #listingDetailsModal .modal-content {
                max-width: 95vw;
                width: 95vw;
                max-height: 95vh;
            }
            
            .listing-modal-body {
                grid-template-columns: 1fr;
            }
            
            .listing-modal-left {
                border-right: none;
                border-bottom: 1px solid rgba(255,255,255,0.07);
                padding: 20px;
            }
            
            .listing-modal-right {
                padding: 20px;
            }
            
            .listing-modal-image {
                aspect-ratio: 1 / 1;
                height: auto;
            }
            
            .listing-modal-details-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 640px) {
            #listingDetailsModal .modal-content {
                max-width: 98vw;
                width: 98vw;
                max-height: 98vh;
                border-radius: 10px;
            }
            
            .listing-modal-header {
                padding: 14px 16px;
            }
            
            .listing-modal-header h2 {
                font-size: 16px;
            }
            
            .listing-modal-footer {
                padding: 12px 16px;
                flex-wrap: wrap;
            }
            
            .listing-modal-footer button {
                flex: 1;
                min-width: 80px;
                padding: 6px 12px;
                font-size: 12px;
            }
            
            .listing-modal-image {
                aspect-ratio: 1 / 1;
                height: auto;
            }
            
            .listing-modal-left,
            .listing-modal-right {
                padding: 16px;
            }
            
            .listing-modal-details-title {
                font-size: 14px;
            }
            
            .listing-modal-description-label,
            .listing-modal-detail-label {
                font-size: 9px;
            }
            
            .listing-modal-field-value,
            .listing-modal-detail-value {
                font-size: 13px;
            }
            
            .listing-modal-description-text {
                font-size: 12px;
            }
        }

        /* Analytics Dashboard Styles */
        .analytics-section { margin-bottom: 32px; }
        .section-header { font-size: 16px; font-weight: 500; color: rgba(255, 255, 255, 0.9); margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
        .analytics-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px; margin-bottom: 32px; }
        .chart-card { background: #1e3a1e; border-radius: 12px; padding: 24px; position: relative; border: none; }
        .chart-card h3 { color: rgba(255, 255, 255, 0.9); margin-bottom: 16px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px; }
        .chart-container { position: relative; height: 320px; width: 100%; }
        .gauge-container { display: flex; justify-content: center; align-items: center; }
        .gauge-chart { max-width: 300px; margin: 0 auto; }
        .chart-legend { margin-top: 16px; padding-top: 16px; border-top: 1px solid rgba(255, 255, 255, 0.08); }
        .legend-item { display: flex; align-items: center; gap: 8px; margin-top: 8px; font-size: 14px; color: rgba(255, 255, 255, 0.8); }
        .legend-color { width: 12px; height: 12px; border-radius: 3px; }

        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            margin-top: auto;
        }

        .sidebar-footer {
            flex-shrink: 0;
            margin-top: auto;
            padding: 20px;
            border-top: 1px solid rgba(149, 213, 178, 0.1);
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

        @media (max-width: 1200px) {
            .analytics-grid { grid-template-columns: 1fr; }
            .chart-container { height: 280px; }
        }

        /* Unified SweetAlert theme aligned with system Auth style */
        .swal2-popup.landly-swal {
            background: var(--green-900);
            color: var(--cream-100);
            border: 1px solid rgba(149, 213, 178, 0.35);
            border-radius: 18px;
            box-shadow: 0 20px 45px rgba(5, 18, 18, 0.45);
        }

        .swal2-popup.landly-swal .swal2-title,
        .swal2-popup.landly-swal .swal2-html-container {
            color: var(--cream-100);
        }

        .swal2-popup.landly-swal .swal2-loader {
            border-color: var(--accent) transparent var(--accent) transparent;
        }

        .swal2-popup.landly-swal .swal2-confirm {
            background: linear-gradient(135deg, var(--green-700) 0%, var(--green-800) 100%);
            color: var(--cream-100);
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(15, 27, 27, 0.25);
        }

        .swal2-popup.landly-swal .swal2-cancel {
            background: rgba(245, 240, 214, 0.14);
            color: var(--cream-100);
            border: 1px solid rgba(245, 240, 214, 0.25);
            border-radius: 10px;
        }

        .swal2-popup.landly-swal .swal2-deny {
            background: rgba(217, 111, 91, 0.3);
            color: #e74c3c;
            border: 1px solid rgba(217, 111, 91, 0.4);
            border-radius: 10px;
        }

        .swal2-popup.landly-swal .swal2-confirm:hover,
        .swal2-popup.landly-swal .swal2-cancel:hover,
        .swal2-popup.landly-swal .swal2-deny:hover {
            transform: scale(1.02);
        }

        .swal2-popup.landly-swal .swal2-confirm:focus,
        .swal2-popup.landly-swal .swal2-cancel:focus,
        .swal2-popup.landly-swal .swal2-deny:focus {
            box-shadow: 0 0 0 3px rgba(149, 213, 178, 0.35);
        }

        /* Styled backdrop with gradient design */
        .swal2-backdrop.swal2-shown {
            background: radial-gradient(circle at center, rgba(15, 27, 27, 0.85) 0%, rgba(5, 12, 12, 0.95) 70%, rgba(2, 6, 6, 0.98) 100%);
            backdrop-filter: blur(2px);
        }

        /* Add subtle pattern overlay to backdrop */
        .swal2-backdrop.swal2-shown::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image:
                linear-gradient(45deg, transparent 48%, rgba(149, 213, 178, 0.02) 49%, rgba(149, 213, 178, 0.02) 51%, transparent 52%),
                linear-gradient(-45deg, transparent 48%, rgba(149, 213, 178, 0.02) 49%, rgba(149, 213, 178, 0.02) 51%, transparent 52%);
            background-size: 60px 60px;
            background-position: 0 0;
            pointer-events: none;
            z-index: -1;
        }

        @keyframes landlyFadeInUp {
            from { opacity: 0; transform: translateY(16px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        @keyframes landlyFadeOutDown {
            from { opacity: 1; transform: translateY(0) scale(1); }
            to { opacity: 0; transform: translateY(12px) scale(0.98); }
        }

        .landly-swal-show { animation: landlyFadeInUp 0.28s ease-out; }
        .landly-swal-hide { animation: landlyFadeOutDown 0.2s ease-in; }

        .swal2-popup.landly-swal .swal2-confirm:hover,
        .swal2-popup.landly-swal .swal2-cancel:hover,
        .swal2-popup.landly-swal .swal2-deny:hover {
            transform: scale(1.02);
        }

        .swal2-popup.landly-swal .swal2-confirm:focus,
        .swal2-popup.landly-swal .swal2-cancel:focus,
        .swal2-popup.landly-swal .swal2-deny:focus {
            box-shadow: 0 0 0 3px rgba(149, 213, 178, 0.35);
        }

        /* Styled backdrop with gradient design */
        .swal2-backdrop.swal2-shown {
            background: radial-gradient(circle at center, rgba(15, 27, 27, 0.85) 0%, rgba(5, 12, 12, 0.95) 70%, rgba(2, 6, 6, 0.98) 100%);
            backdrop-filter: blur(2px);
        }
        
        /* Add subtle pattern overlay to backdrop */
        .swal2-backdrop.swal2-shown::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                linear-gradient(45deg, transparent 48%, rgba(149, 213, 178, 0.02) 49%, rgba(149, 213, 178, 0.02) 51%, transparent 52%),
                linear-gradient(-45deg, transparent 48%, rgba(149, 213, 178, 0.02) 49%, rgba(149, 213, 178, 0.02) 51%, transparent 52%);
            background-size: 60px 60px;
            background-position: 0 0;
            pointer-events: none;
            z-index: -1;
        }

        @keyframes landlyFadeInUp {
            from {
                opacity: 0;
                transform: translateY(16px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes landlyFadeOutDown {
            from {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
            to {
                opacity: 0;
                transform: translateY(12px) scale(0.98);
            }
        }

        .landly-swal-show {
            animation: landlyFadeInUp 0.28s ease-out;
        }

        .landly-swal-hide {
            animation: landlyFadeOutDown 0.2s ease-in;
        }
        /* === LANDLY LIGHT & EMERALD ADMIN THEME (MATCHING SELLER & BUYER SIDEBAR) === */
        :root {
            --sidebar-width: 260px;
            --green-900: #134e35;
            --green-800: #155c3f;
            --green-700: #186a48;
            --green-600: #1f7a52;
            --cream-100: #111827;
            --cream-200: #374151;
            --accent: #186a48;
            --accent-dark: #134e35;
        }

        body {
            background-color: #f7f9f8 !important;
            color: #111827 !important;
        }

        body::before {
            display: none !important;
        }

        .sidebar {
            width: var(--sidebar-width) !important;
            background: #ffffff !important;
            border-right: 1px solid #e5e7eb !important;
            color: #111827 !important;
            box-shadow: 2px 0 12px rgba(17, 24, 39, 0.03) !important;
            backdrop-filter: none !important;
        }

        .sidebar-header {
            padding: 20px !important;
            border-bottom: 1px solid #e5e7eb !important;
        }

        .brand {
            display: flex !important;
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 2px !important;
            text-decoration: none !important;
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
            font-weight: 600 !important;
            font-size: 0.68rem !important;
            letter-spacing: 1.5px !important;
            text-transform: uppercase !important;
            margin-top: 2px !important;
        }

        .user-profile {
            padding: 16px 20px !important;
            border-bottom: 1px solid #e5e7eb !important;
        }

        .user-avatar {
            width: 44px !important;
            height: 44px !important;
            min-width: 44px !important;
            border-radius: 50% !important;
            background: #e7f3ec !important;
            color: #134e35 !important;
            border: 1px solid #b7dcc6 !important;
            font-size: 0.95rem !important;
            font-weight: 700 !important;
        }

        .user-details {
            min-width: 0;
        }

        .user-details h4 {
            color: #111827 !important;
            font-size: 0.95rem !important;
            font-weight: 600 !important;
            margin-bottom: 4px !important;
        }

        .member-badge {
            background: #f3f9f5 !important;
            color: #134e35 !important;
            border: 1px solid #b7dcc6 !important;
            font-weight: 600 !important;
            margin-top: 2px !important;
        }

        .sidebar-nav {
            padding: 14px 0 !important;
        }

        .nav-section {
            margin-bottom: 18px !important;
        }

        .nav-section-title {
            padding: 0 20px !important;
            font-size: 0.68rem !important;
            font-weight: 700 !important;
            color: #6b7280 !important;
            margin-bottom: 6px !important;
        }

        .nav-item {
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
            margin: 2px 12px !important;
            padding: 11px 14px !important;
            color: #374151 !important;
            border-radius: 10px !important;
            font-size: 0.9rem !important;
            font-weight: 500 !important;
            border-left: 3px solid transparent !important;
        }

        .nav-item::before {
            display: none !important;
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
            width: 18px !important;
            height: 18px !important;
            stroke: currentColor !important;
            fill: none !important;
            stroke-width: 2 !important;
            flex-shrink: 0;
        }

        .nav-badge {
            margin-left: auto;
            background: #186a48;
            color: #ffffff;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 2px 8px;
            line-height: 1.3;
        }

        .sidebar-footer {
            padding: 16px 20px !important;
            border-top: 1px solid #e5e7eb !important;
        }

        .logout-btn {
            background: #fef2f2 !important;
            color: #b91c1c !important;
            border: 1px solid #fecaca !important;
            border-radius: 10px !important;
            font-weight: 600 !important;
        }

        .logout-btn:hover {
            background: #fee2e2 !important;
            border-color: #fca5a5 !important;
        }

        .main-content {
            margin-left: var(--sidebar-width) !important;
            width: calc(100% - var(--sidebar-width)) !important;
            background: #f7f9f8 !important;
            color: #111827 !important;
        }

        .page-title h1,
        .content-card h2,
        .content-card h3,
        .section-header h2,
        .chart-card h3,
        .chart-header h3,
        .stat-value {
            color: #111827 !important;
        }

        .page-title p,
        .stat-label,
        .stat-meta,
        .section-header p,
        .chart-card p,
        .chart-header p,
        .chart-subtitle {
            color: #6b7280 !important;
        }

        .stats-row-label {
            color: #4b5563 !important;
            font-weight: 700 !important;
        }

        .stat-card h3 {
            color: #4b5563 !important;
            font-weight: 600 !important;
        }

        .analytics-grid > *,
        .chart-card,
        .chart-container {
            min-width: 0 !important;
            max-width: 100% !important;
            overflow: hidden !important;
        }

        .chart-container canvas {
            max-width: 100% !important;
        }

        .stat-card,
        .content-card,
        .chart-card,
        .listing-card,
        .seller-card,
        .report-card {
            background: #ffffff !important;
            border: 1px solid #e5e7eb !important;
            box-shadow: 0 2px 10px rgba(17, 24, 39, 0.04) !important;
            color: #111827 !important;
        }

        .stat-card {
            border-left: 4px solid #186a48 !important;
        }

        .filter-bar {
            background: #f9fafb !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 12px !important;
            padding: 14px 16px !important;
        }

        .filter-bar label,
        .filter-group label {
            color: #374151 !important;
            font-weight: 600 !important;
        }

        .filter-bar select,
        .filter-bar input {
            background: #ffffff !important;
            color: #111827 !important;
            border: 1px solid #d1d5db !important;
            border-radius: 8px !important;
        }

        .filter-bar input::placeholder {
            color: #9ca3af !important;
        }

        .btn-reset,
        .btn-neutral,
        .btn-view,
        .btn-deactivate,
        .btn-files {
            background: #ffffff !important;
            color: #374151 !important;
            border: 1px solid #d1d5db !important;
            border-radius: 8px !important;
            font-weight: 600 !important;
        }

        .btn-reset:hover,
        .btn-neutral:hover,
        .btn-view:hover,
        .btn-deactivate:hover,
        .btn-files:hover {
            background: #f3f4f6 !important;
            color: #111827 !important;
            border-color: #9ca3af !important;
        }

        .listing-filter-btn,
        .seller-filter-btn {
            background: #f3f4f6 !important;
            color: #374151 !important;
            border: 1px solid #e5e7eb !important;
        }

        .listing-filter-btn.active,
        .seller-filter-btn.active {
            background: #e7f3ec !important;
            color: #134e35 !important;
            border-color: #b7dcc6 !important;
        }

        .seller-card-name,
        .seller-card-title,
        .listing-card-title {
            color: #111827 !important;
            font-weight: 700 !important;
        }

        .seller-card-id,
        .seller-card-details,
        .listing-card-seller,
        .listing-card-description,
        .listing-card-body div {
            color: #4b5563 !important;
        }

        .seller-card-details strong {
            color: #111827 !important;
        }

        .seller-documents {
            border-top: 1px solid #e5e7eb !important;
        }

        .seller-documents-title {
            color: #6b7280 !important;
            font-weight: 700 !important;
        }

        .listing-card-actions {
            border-top: 1px solid #e5e7eb !important;
        }

        .badge-reason,
        .badge {
            color: #1f2937 !important;
            background: #f3f4f6 !important;
            border: 1px solid #e5e7eb !important;
        }

        .badge.pending,
        .badge.warning {
            background: #fef3c7 !important;
            color: #92400e !important;
            border-color: #fde68a !important;
        }

        .badge.verified,
        .badge.approved,
        .badge.active,
        .badge.success {
            background: #dcfce7 !important;
            color: #166534 !important;
            border-color: #bbf7d0 !important;
        }

        .badge.rejected,
        .badge.suspended,
        .badge.danger {
            background: #fee2e2 !important;
            color: #991b1b !important;
            border-color: #fecaca !important;
        }

        .modal-content {
            background: #ffffff !important;
            color: #111827 !important;
            border: 1px solid #e5e7eb !important;
        }

        .modal-header h2,
        .modal-body p {
            color: #111827 !important;
        }

        .modal-body label {
            color: #6b7280 !important;
        }

        .modal-close {
            background: #f3f4f6 !important;
            color: #374151 !important;
        }

        table th {
            background: #f9fafb !important;
            color: #374151 !important;
            border-bottom: 1px solid #e5e7eb !important;
        }

        table td {
            color: #1f2937 !important;
            border-bottom: 1px solid #f3f4f6 !important;
        }

        .user-row:hover {
            background: #f9fafb !important;
        }

        .table-empty-state {
            color: #6b7280 !important;
        }

        @media (max-width: 980px) {
            .sidebar {
                width: 100% !important;
                height: auto !important;
                position: relative !important;
            }
            .main-content {
                margin-left: 0 !important;
                width: 100% !important;
            }
        }
        /* === ADMIN DASHBOARD REDESIGN (KPIs, CHARTS & VERIFICATION QUEUES) === */
        .ad-breadcrumb {
            font-size: 0.78rem;
            font-weight: 500;
            color: #6b7280;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .ad-header-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 22px;
        }

        .ad-header-title {
            margin: 0;
            font-size: 1.75rem;
            font-weight: 800;
            color: #14532d;
            line-height: 1.2;
        }

        .ad-header-sub {
            margin: 4px 0 0;
            font-size: 0.9rem;
            color: #6b7280;
        }

        .ad-header-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .ad-btn-outline {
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
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .ad-btn-outline:hover {
            background: #f9fafb;
            border-color: #9ca3af;
        }

        .ad-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        @media (max-width: 1180px) {
            .ad-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .ad-kpi-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        .ad-kpi-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 18px 20px;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .ad-kpi-title {
            font-size: 0.82rem;
            font-weight: 600;
            color: #4b5563;
        }

        .ad-kpi-value-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .ad-kpi-value {
            font-size: 1.75rem;
            font-weight: 800;
            color: #111827;
            line-height: 1;
        }

        .ad-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 9999px;
            font-size: 0.72rem;
            font-weight: 700;
        }

        .ad-pill-amber {
            background: #fef3c7;
            color: #92400e;
        }

        .ad-pill-emerald {
            background: #dcfce7;
            color: #166534;
        }

        .ad-pill-red {
            background: #fee2e2;
            color: #991b1b;
        }

        .ad-kpi-meta {
            font-size: 0.78rem;
            color: #6b7280;
        }

        .ad-kpi-link {
            margin-top: auto;
            padding-top: 4px;
            font-size: 0.8rem;
            font-weight: 700;
            color: #186a48;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            cursor: pointer;
            background: none;
            border: none;
            padding-left: 0;
        }

        .ad-kpi-link:hover {
            color: #134e35;
            text-decoration: underline;
        }

        .ad-analytics-row {
            display: grid;
            grid-template-columns: minmax(0, 5fr) minmax(0, 7fr);
            gap: 20px;
            margin-bottom: 22px;
        }

        .ad-queues-row {
            display: grid;
            grid-template-columns: minmax(0, 7fr) minmax(0, 5fr);
            gap: 20px;
        }

        @media (max-width: 1100px) {
            .ad-analytics-row,
            .ad-queues-row {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        .ad-panel {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 20px 22px;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
            min-width: 0;
            overflow: hidden;
        }

        .ad-panel-title {
            margin: 0;
            font-size: 1rem;
            font-weight: 700;
            color: #111827;
        }

        .ad-panel-sub {
            margin: 3px 0 16px;
            font-size: 0.8rem;
            color: #6b7280;
        }

        .ad-donut-wrap {
            display: grid;
            grid-template-columns: minmax(150px, 190px) minmax(0, 1fr);
            align-items: center;
            gap: 18px;
        }

        @media (max-width: 540px) {
            .ad-donut-wrap {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        .ad-donut-canvas-box {
            position: relative;
            width: 175px;
            height: 175px;
            margin: 0 auto;
        }

        .ad-donut-center {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        .ad-donut-center strong {
            font-size: 1.5rem;
            font-weight: 800;
            color: #111827;
            line-height: 1.1;
        }

        .ad-donut-center span {
            font-size: 0.74rem;
            color: #6b7280;
            font-weight: 600;
        }

        .ad-legend-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .ad-legend-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 0.84rem;
        }

        .ad-legend-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #374151;
            font-weight: 500;
        }

        .ad-legend-dot {
            width: 9px;
            height: 9px;
            border-radius: 9999px;
            flex-shrink: 0;
        }

        .ad-legend-val {
            color: #111827;
            font-weight: 700;
        }

        .ad-legend-pct {
            color: #6b7280;
            font-weight: 500;
            font-size: 0.78rem;
        }

        .ad-queue-list {
            display: flex;
            flex-direction: column;
            divide-y: 1px solid #f3f4f6;
        }

        .ad-queue-item {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .ad-queue-item:last-child {
            border-bottom: none;
            padding-bottom: 4px;
        }

        .ad-queue-main {
            min-width: 160px;
            flex: 1;
        }

        .ad-queue-title {
            font-size: 0.88rem;
            font-weight: 700;
            color: #111827;
        }

        .ad-queue-sub {
            font-size: 0.76rem;
            color: #6b7280;
            margin-top: 2px;
        }

        .ad-doc-tag {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 6px;
            background: #f3f4f6;
            color: #374151;
            font-size: 0.72rem;
            font-weight: 600;
            border: 1px solid #e5e7eb;
        }

        .ad-btn-verify {
            padding: 7px 14px;
            border-radius: 8px;
            border: none;
            background: #186a48;
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .ad-btn-verify:hover {
            background: #134e35;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <!-- Dashboard Data Configuration -->
    <script type="application/json" id="dashboardData">
    {
        "totalBuyers": <?php echo isset($totalBuyers) ? intval($totalBuyers) : 0; ?>,
        "totalSellers": <?php echo isset($totalSellers) ? intval($totalSellers) : 0; ?>,
        "totalAdmins": <?php echo isset($totalAdmins) ? intval($totalAdmins) : 0; ?>,
        "listingPending": <?php echo isset($listingStats['pending']) ? intval($listingStats['pending']) : 0; ?>,
        "listingVerified": <?php echo isset($listingStats['verified']) ? intval($listingStats['verified']) : 0; ?>,
        "listingRejected": <?php echo isset($listingStats['rejected']) ? intval($listingStats['rejected']) : 0; ?>,
        "reportPending": <?php echo isset($reportStats['pending']) ? intval($reportStats['pending']) : 0; ?>,
        "reportResolved": <?php echo isset($reportStats['resolved']) ? intval($reportStats['resolved']) : 0; ?>,
        "reportSuspended": <?php echo isset($reportStats['suspended']) ? intval($reportStats['suspended']) : 0; ?>,
        "verificationVerified": <?php echo isset($verificationStats['verified']) ? intval($verificationStats['verified']) : 0; ?>,
        "verificationPending": <?php echo isset($verificationStats['pending']) ? intval($verificationStats['pending']) : 0; ?>,
        "verificationUnverified": <?php echo isset($verificationStats['unverified']) ? intval($verificationStats['unverified']) : 0; ?>,
        "activityTrendLabels": <?php echo json_encode($activityTrendLabels ?? [], JSON_HEX_TAG); ?>,
        "activityTrendNewUsers": <?php echo json_encode($activityTrendNewUsers ?? [], JSON_NUMERIC_CHECK | JSON_HEX_TAG); ?>,
        "activityTrendNewListings": <?php echo json_encode($activityTrendNewListings ?? [], JSON_NUMERIC_CHECK | JSON_HEX_TAG); ?>,
        "activityTrendReportsFiled": <?php echo json_encode($activityTrendReportsFiled ?? [], JSON_NUMERIC_CHECK | JSON_HEX_TAG); ?>
    }
    </script>
</head>
<body>
    <div class="dashboard-container">
        <?php
            $adminAccountProfile = (new \App\Controllers\AccountProfileController())->buildProfilePayload((int) (session()->get('user_id') ?? 0));
            $adminName = trim((string) ($adminAccountProfile['full_name'] ?? $fullname ?? 'Admin'));
            $adminName = $adminName !== '' ? $adminName : 'Admin';
            $adminInitials = (string) ($adminAccountProfile['initials'] ?? '');
            if ($adminInitials === '') {
                $adminParts = array_values(array_filter(preg_split('/\s+/', $adminName) ?: []));
                foreach (array_slice($adminParts, 0, 2) as $part) {
                    $adminInitials .= strtoupper(substr($part, 0, 1));
                }
                $adminInitials = $adminInitials !== '' ? $adminInitials : 'AD';
            }
            $adminAvatarUrl = trim((string) ($adminAccountProfile['avatar_url'] ?? ''));
            $pendingSellersCount = (int) ($verificationStats['pending'] ?? 0);
            $pendingListingsCount = (int) ($listingStats['pending'] ?? 0);
            $pendingReportsCount = (int) ($reportStats['pending'] ?? 0);
        ?>
        <aside class="sidebar">
            <div class="sidebar-header">
                <a class="brand" href="<?= base_url('admin/dashboard') ?>">
                    <div class="brand-logo-wrap">
                        <svg class="brand-logo-svg" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4H13V25H30V32H6V4Z" fill="#134E35"/><path d="M15 4H21V18H30V23H15V4Z" fill="#228B5B"/></svg>
                        <span>Landly</span>
                    </div>
                    <div class="brand-subtitle">Admin Portal</div>
                </a>
            </div>

            <div class="user-profile">
                <div class="user-info">
                    <div class="user-avatar" id="adminSidebarAvatar" style="overflow: hidden;">
                        <?php if ($adminAvatarUrl !== ''): ?>
                            <img src="<?= esc($adminAvatarUrl) ?>" alt="<?= esc($adminName) ?>" style="width:100%;height:100%;object-fit:cover;">
                        <?php else: ?>
                            <?= esc($adminInitials) ?>
                        <?php endif; ?>
                    </div>
                    <div class="user-details">
                        <h4 id="adminSidebarFullName"><?= esc($adminName) ?></h4>
                        <div class="member-badge">
                            <svg viewBox="0 0 24 24" width="12" height="12" stroke="currentColor" fill="none" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                            Platform Admin
                        </div>
                    </div>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-section-title">Main</div>
                    <a class="nav-item active" href="#" data-section="dashboard">
                        <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                        <span>Dashboard</span>
                    </a>
                </div>

                <div class="nav-section">
                    <div class="nav-section-title">Management</div>
                    <a class="nav-item" href="#" data-section="users">
                        <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        <span>Users</span>
                        <span class="nav-badge"><?= (int) ($totalUsers ?? 0) ?></span>
                    </a>
                    <a class="nav-item" href="#" data-section="sellers">
                        <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><polyline points="17 11 19 13 23 9"></polyline></svg>
                        <span>Seller Approval</span>
                        <?php if ($pendingSellersCount > 0): ?>
                            <span class="nav-badge"><?= $pendingSellersCount ?></span>
                        <?php endif; ?>
                    </a>
                    <a class="nav-item" href="#" data-section="listings">
                        <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        <span>Land Listings</span>
                        <?php if ($pendingListingsCount > 0): ?>
                            <span class="nav-badge"><?= $pendingListingsCount ?></span>
                        <?php endif; ?>
                    </a>
                    <a class="nav-item" href="#" data-section="reports">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                        <span>Reports &amp; Disputes</span>
                        <?php if ($pendingReportsCount > 0): ?>
                            <span class="nav-badge"><?= $pendingReportsCount ?></span>
                        <?php endif; ?>
                    </a>
                </div>

                <div class="nav-section">
                    <div class="nav-section-title">Account</div>
                    <a class="nav-item" href="#" data-section="profile">
                        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        <span>Profile Settings</span>
                    </a>
                </div>
            </nav>

            <div class="sidebar-footer">
                <button class="logout-btn" id="adminLogoutBtn" type="button">
                    <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                    Logout
                </button>
            </div>
        </aside>

        <main class="main-content">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="content-card" style="border-color:#a7f3d0;background:#ecfdf5;color:#065f46;padding:12px 16px;margin-bottom:16px;"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('warning')): ?>
                <div class="content-card" style="border-color:#fde68a;background:#fffbeb;color:#92400e;padding:12px 16px;margin-bottom:16px;"><?= esc(session()->getFlashdata('warning')) ?></div>
            <?php endif; ?>

            <?php
                $totalUsersInt = (int) ($totalUsers ?? 0);
                $verVerified = (int) ($verificationStats['verified'] ?? 0);
                $verPending = (int) ($verificationStats['pending'] ?? 0);
                $verUnverified = (int) ($verificationStats['unverified'] ?? 0);
                $verTotal = max(1, $verVerified + $verPending + $verUnverified);
                $verVerifiedPct = round(($verVerified / $verTotal) * 100);
                $verPendingPct = round(($verPending / $verTotal) * 100);
                $verUnverifiedPct = max(0, 100 - $verVerifiedPct - $verPendingPct);

                $pendingListingsQueue = array_values(array_filter($listings ?? [], static function ($item) {
                    return strtolower((string) ($item['is_verified_listing'] ?? '')) === 'pending';
                }));
                $pendingSellersQueue = array_values(array_filter($sellers ?? [], static function ($seller) {
                    $docs = is_array($seller['documents'] ?? null) ? $seller['documents'] : [];
                    if ($docs === []) {
                        return false;
                    }
                    foreach ($docs as $doc) {
                        if (empty($doc['reviewed_at']) && (int) ($doc['is_verified'] ?? 0) === 0) {
                            return true;
                        }
                    }
                    return false;
                }));
                $pendingReportsQueue = array_values(array_filter($reports ?? [], static function ($rep) {
                    return strtolower((string) ($rep['status'] ?? '')) === 'pending';
                }));
            ?>

            <section id="dashboard-section" class="section-content active">
                <div class="ad-breadcrumb">
                    <span>Admin Panel</span>
                    <span>/</span>
                    <span style="color:#186a48;font-weight:600;">Dashboard</span>
                </div>

                <div class="ad-header-row" id="dashboard">
                    <div>
                        <h1 class="ad-header-title">Admin Dashboard</h1>
                        <p class="ad-header-sub">Platform governance, title verification queue, and marketplace analytics.</p>
                    </div>
                    <div class="ad-header-actions">
                        <span class="ad-btn-outline" style="cursor:default;">
                            &#128197; Last 30 Days (<?= date('M j', strtotime('-30 days')) ?> &ndash; <?= date('M j, Y') ?>)
                        </span>
                        <button type="button" class="ad-btn-outline" onclick="switchToAdminSection('listings'); filterListingsByStatus('pending');">
                            &#9698; Filters
                        </button>
                        <button type="button" class="ad-btn-outline" id="adminExportReportBtn">
                            + Export Report
                        </button>
                    </div>
                </div>
                <!-- Top 4-Column KPI Summary Row -->
                <div class="ad-kpi-grid">
                    <div class="ad-kpi-card">
                        <div class="ad-kpi-title">Pending Listing Verifications</div>
                        <div class="ad-kpi-value-row">
                            <span class="ad-kpi-value"><?= (int) ($listingStats['pending'] ?? 0) ?></span>
                            <span class="ad-pill ad-pill-amber">Requires Title Review</span>
                        </div>
                        <div class="ad-kpi-meta"><?= (int) ($totalListings ?? 0) ?> total listings in Nasugbu</div>
                        <button type="button" class="ad-kpi-link" onclick="switchToAdminSection('listings'); filterListingsByStatus('pending');">
                            Review Queue &rarr;
                        </button>
                    </div>

                    <div class="ad-kpi-card">
                        <div class="ad-kpi-title">Verified Active Listings</div>
                        <div class="ad-kpi-value-row">
                            <span class="ad-kpi-value"><?= (int) ($listingStats['verified'] ?? 0) ?></span>
                            <span class="ad-pill ad-pill-emerald">&#10003; <?= (int) ($listingStats['verified'] ?? 0) ?> Verified</span>
                        </div>
                        <div class="ad-kpi-meta">
                            <?= (int) ($totalListings ?? 0) ?> Total (<?= (int) ($listingStats['rejected'] ?? 0) ?> Rejected, <?= (int) ($listingStats['pending'] ?? 0) ?> Pending)
                        </div>
                    </div>

                    <div class="ad-kpi-card">
                        <div class="ad-kpi-title">Pending Seller KYC</div>
                        <div class="ad-kpi-value-row">
                            <span class="ad-kpi-value"><?= $verPending ?></span>
                            <span class="ad-pill ad-pill-amber">Pending ID &amp; Selfie Review</span>
                        </div>
                        <div class="ad-kpi-meta"><?= $verVerified ?> Verified Sellers &bull; <?= $verUnverified ?> Unverified</div>
                        <button type="button" class="ad-kpi-link" onclick="switchToAdminSection('sellers'); filterSellersByStatus('pending');">
                            Verify Sellers &rarr;
                        </button>
                    </div>

                    <div class="ad-kpi-card">
                        <div class="ad-kpi-title">Active Reports &amp; Disputes</div>
                        <div class="ad-kpi-value-row">
                            <span class="ad-kpi-value"><?= (int) ($reportStats['pending'] ?? 0) ?></span>
                            <span class="ad-pill ad-pill-red"><?= (int) ($reportStats['pending'] ?? 0) ?> Open Cases</span>
                        </div>
                        <div class="ad-kpi-meta"><?= (int) ($reportStats['resolved'] ?? 0) ?> Resolved &bull; <?= (int) ($reportStats['suspended'] ?? 0) ?> Suspended</div>
                    </div>
                </div>

                <!-- 2-Column Analytics Row -->
                <div class="ad-analytics-row">
                    <div class="ad-panel">
                        <h3 class="ad-panel-title">User Verification &amp; Distribution</h3>
                        <p class="ad-panel-sub">Overview of user status and KYC completion</p>
                        <div class="ad-donut-wrap">
                            <div class="ad-donut-canvas-box">
                                <canvas id="verificationChart"></canvas>
                                <div class="ad-donut-center">
                                    <strong><?= $totalUsersInt ?></strong>
                                    <span>Users</span>
                                </div>
                            </div>
                            <div class="ad-legend-list">
                                <div class="ad-legend-item">
                                    <span class="ad-legend-label"><span class="ad-legend-dot" style="background:#16a34a;"></span>Verified Users</span>
                                    <span><span class="ad-legend-val"><?= $verVerified ?></span> <span class="ad-legend-pct">(<?= $verVerifiedPct ?>%)</span></span>
                                </div>
                                <div class="ad-legend-item">
                                    <span class="ad-legend-label"><span class="ad-legend-dot" style="background:#eab308;"></span>Pending KYC</span>
                                    <span><span class="ad-legend-val"><?= $verPending ?></span> <span class="ad-legend-pct">(<?= $verPendingPct ?>%)</span></span>
                                </div>
                                <div class="ad-legend-item">
                                    <span class="ad-legend-label"><span class="ad-legend-dot" style="background:#9ca3af;"></span>Unverified / New</span>
                                    <span><span class="ad-legend-val"><?= $verUnverified ?></span> <span class="ad-legend-pct">(<?= $verUnverifiedPct ?>%)</span></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="ad-panel">
                        <h3 class="ad-panel-title">Monthly Activity &amp; Listing Trends</h3>
                        <p class="ad-panel-sub">Monthly volume of new users, new listings, and reports filed</p>
                        <div class="chart-container" style="position: relative; height: 220px;">
                            <canvas id="activityTrendChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Bottom 2-Column Immediate Verification Queues Row -->
                <div class="ad-queues-row">
                    <div class="ad-panel">
                        <h3 class="ad-panel-title" style="margin-bottom: 6px;">Pending Title &amp; Document Verifications</h3>
                        <div class="ad-queue-list">
                            <?php if ($pendingListingsQueue === []): ?>
                                <div style="padding: 20px 0; color: #6b7280; font-size: 0.85rem;">All listings have been verified.</div>
                            <?php else: ?>
                                <?php foreach (array_slice($pendingListingsQueue, 0, 4) as $pListing):
                                    $pTitle = (string) ($pListing['title'] ?? 'Untitled Listing');
                                    $pLoc = trim((string) ($pListing['listing_location'] ?? 'Nasugbu, Batangas'));
                                    $pSeller = (string) ($pListing['seller_name'] ?? 'Seller');
                                    $pDoc = trim((string) ($pListing['document_status'] ?? 'TCT / Tax Dec'));
                                    $pId = (int) ($pListing['listing_id'] ?? 0);
                                ?>
                                    <div class="ad-queue-item">
                                        <div class="ad-queue-main">
                                            <div class="ad-queue-title"><?= esc($pTitle) ?></div>
                                            <div class="ad-queue-sub"><?= esc($pLoc) ?> &bull; Seller: <?= esc($pSeller) ?></div>
                                        </div>
                                        <span class="ad-doc-tag"><?= esc($pDoc) ?></span>
                                        <span class="ad-pill ad-pill-amber">Pending</span>
                                        <button type="button" class="ad-btn-verify" onclick="approveListing(<?= $pId ?>, <?= htmlspecialchars(json_encode($pTitle), ENT_QUOTES, 'UTF-8') ?>)">
                                            Review &amp; Verify
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="ad-kpi-link" style="margin-top: 10px;" onclick="switchToAdminSection('listings'); filterListingsByStatus('pending');">
                            View all <?= count($pendingListingsQueue) ?> pending verifications &rarr;
                        </button>
                    </div>

                    <div class="ad-panel">
                        <h3 class="ad-panel-title" style="margin-bottom: 6px;">Pending Seller KYC &amp; Recent Reports</h3>
                        <div class="ad-queue-list">
                            <?php if ($pendingSellersQueue === [] && $pendingReportsQueue === []): ?>
                                <div style="padding: 20px 0; color: #6b7280; font-size: 0.85rem;">No pending KYC applications or open reports.</div>
                            <?php else: ?>
                                <?php foreach (array_slice($pendingSellersQueue, 0, 2) as $pSellerItem):
                                    $sName = trim((string) ($pSellerItem['fullname'] ?? 'Seller Applicant'));
                                    $docCount = count($pSellerItem['documents'] ?? []);
                                ?>
                                    <div class="ad-queue-item">
                                        <div class="ad-queue-main">
                                            <div class="ad-queue-title"><?= esc($sName) ?></div>
                                            <div class="ad-queue-sub">Seller Application &bull; <?= $docCount ?> KYC doc<?= $docCount === 1 ? '' : 's' ?> uploaded</div>
                                        </div>
                                        <button type="button" class="ad-btn-outline" style="padding: 6px 12px; font-size: 0.78rem;" onclick="switchToAdminSection('sellers'); filterSellersByStatus('pending');">
                                            Review KYC
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                                <?php foreach (array_slice($pendingReportsQueue, 0, 2) as $pReport):
                                    $rSubject = trim((string) ($pReport['subject'] ?? 'Reported Listing / User'));
                                    $rId = (int) ($pReport['report_id'] ?? 0);
                                ?>
                                    <div class="ad-queue-item">
                                        <div class="ad-queue-main">
                                            <div class="ad-queue-title">Report: <?= esc($rSubject) ?></div>
                                            <div class="ad-queue-sub">Reason: <?= esc((string) ($pReport['reason'] ?? 'Flagged')) ?></div>
                                        </div>
                                        <a href="<?= base_url('admin/reports/' . $rId) ?>" class="ad-btn-outline" style="padding: 6px 12px; font-size: 0.78rem; text-decoration: none;">
                                            Inspect
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>

            <?= view('Pages/Admin/Components/UserSection') ?>

            <?= view('Pages/Admin/Components/ListingSection') ?>

            <?= view('Pages/Admin/Components/SellerSection') ?>

            <!-- Reports & Disputes Section -->
            <?= view('Pages/Admin/Components/ReportSection') ?>
            
            <!-- User Report History Modal -->
            <div id="userReportHistoryModal" class="modal">
                <div class="modal-content" style="max-width: 900px;">
                    <button class="modal-close" onclick="closeUserReportHistoryModal()">&times;</button>
                    <div class="modal-title">Report History for <span id="reportHistoryUserName"></span></div>
                    
                    <div id="reportHistoryTabs" style="display: flex; gap: 12px; margin-bottom: 16px; border-bottom: 1px solid rgba(149,213,178,.2); padding-bottom: 12px;">
                        <button id="filedTab" onclick="switchReportTab('filed')" style="padding: 6px 14px; border: none; background: rgba(46,204,113,.2); color: #2ecc71; font-weight: 600; cursor: pointer; border-radius: 6px; transition: all .2s ease;">📤 Reports Filed</button>
                        <button id="againstTab" onclick="switchReportTab('against')" style="padding: 6px 14px; border: none; background: transparent; color: rgba(254,250,224,.6); font-weight: 600; cursor: pointer; border-radius: 6px; transition: all .2s ease;">📥 Reports Against</button>
                    </div>
                    
                    <div id="reportHistoryContent" style="color: var(--cream-100); max-height: 60vh; overflow-y: auto;">
                        <!-- Report items will be populated here -->
                    </div>
                </div>
            </div>

            <!-- Files Gallery Modal -->
            <div id="filesModal" class="modal">
                <div class="modal-content">
                    <button class="modal-close" onclick="closeFilesGallery()">&times;</button>
                    <div class="modal-title" id="modalGalleryTitle">Documents from Seller</div>
                    <div class="modal-gallery" id="modalGalleryGrid"></div>
                </div>
            </div>

            <!-- Listing Details Modal -->
            <div id="listingDetailsModal" class="modal">
                <div class="modal-content">
                    <button class="modal-close" onclick="closeListingDetailsModal()">&times;</button>
                    
                    <!-- Header -->
                    <div class="listing-modal-header">
                        <h2>
                            <span id="detailListingTitle"></span>
                            <span id="detailListingStatus"></span>
                        </h2>
                    </div>
                    
                    <!-- Body: Two-column layout -->
                    <div class="listing-modal-body">
                        <!-- Left Column: Image + Description -->
                        <div class="listing-modal-left">
                            <!-- Image -->
                            <div class="listing-modal-image" id="detailListingImage">
                                <div class="listing-modal-image--empty">
                                    <span>🏞️</span>
                                    <span>Property Image</span>
                                </div>
                            </div>
                            
                            <!-- Description -->
                            <div class="listing-modal-description">
                                <label class="listing-modal-description-label">Full Description</label>
                                <p class="listing-modal-description-text" id="detailListingDescription"></p>
                            </div>
                            
                            <!-- Location & Price -->
                            <div class="listing-modal-location-price">
                                <div>
                                    <span class="listing-modal-field-label">📍 Location</span>
                                    <span class="listing-modal-field-value" id="detailListingLocation"></span>
                                </div>
                                <div>
                                    <span class="listing-modal-field-label">💰 Price</span>
                                    <span class="listing-modal-field-value" id="detailListingPrice"></span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Right Column: Details Panel -->
                        <div class="listing-modal-right">
                            <h3 class="listing-modal-details-title">Details</h3>
                            
                            <div class="listing-modal-details-grid">
                                <!-- Listing ID -->
                                <div class="listing-modal-detail-item">
                                    <span class="listing-modal-detail-label">Listing ID</span>
                                    <span class="listing-modal-detail-value" id="detailListingId"></span>
                                </div>
                                
                                <!-- Status -->
                                <div class="listing-modal-detail-item">
                                    <span class="listing-modal-detail-label">Status</span>
                                    <span class="listing-modal-detail-value" id="detailListingStatusDetail"></span>
                                </div>
                                
                                <!-- Seller -->
                                <div class="listing-modal-detail-item">
                                    <span class="listing-modal-detail-label">Seller</span>
                                    <span class="listing-modal-detail-value" id="detailListingSeller"></span>
                                </div>
                                
                                <!-- Created Date -->
                                <div class="listing-modal-detail-item">
                                    <span class="listing-modal-detail-label">Created Date</span>
                                    <span class="listing-modal-detail-value" id="detailListingDate"></span>
                                </div>
                                
                                <!-- Land Area (if available) -->
                                <div class="listing-modal-detail-item">
                                    <span class="listing-modal-detail-label">Land Area</span>
                                    <span class="listing-modal-detail-value" id="detailListingArea">N/A</span>
                                </div>
                                
                                <!-- Land Type (if available) -->
                                <div class="listing-modal-detail-item">
                                    <span class="listing-modal-detail-label">Land Type</span>
                                    <span class="listing-modal-detail-value" id="detailListingType">N/A</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Footer -->
                    <div class="listing-modal-footer">
                        <button class="listing-modal-footer-btn btn-close" onclick="closeListingDetailsModal()">Close</button>
                        <button id="listingApproveBtn" class="listing-modal-footer-btn btn-approve" onclick="approveListing(currentListingId, currentListingTitle)">Approve</button>
                        <button id="listingRejectBtn" class="listing-modal-footer-btn btn-reject" onclick="rejectListing(currentListingId, currentListingTitle)">Reject</button>
                    </div>
                </div>
            </div>

            <!-- Report Details Modal -->
            <div id="reportDetailsModal" class="modal">
                <div class="modal-content">
                    <button class="modal-close" onclick="closeReportModal()">&times;</button>
                    <div class="modal-title">Report Details</div>
                    <div id="reportDetailsContent" style="color: var(--cream-100); line-height: 1.6;">
                        <p><strong>Report ID:</strong> <span id="detailReportId"></span></p>
                        <p><strong>Subject:</strong> <span id="detailSubject"></span></p>
                        <p><strong>Reported By:</strong> <span id="detailReporter"></span></p>
                        <p><strong>Against:</strong> <span id="detailTarget"></span></p>
                        <p><strong>Reason:</strong> <span id="detailReason"></span></p>
                        <p><strong>Description:</strong> <span id="detailDescription"></span></p>
                        <p><strong>Status:</strong> <span id="detailStatus"></span></p>
                        <p><strong>Date Filed:</strong> <span id="detailDate"></span></p>
                    </div>
                </div>
            </div>


            
            <!-- Reply Modal -->
            <div id="replyModal" class="modal">
                <div class="modal-content">
                    <button class="modal-close" onclick="closeReplyModal()">&times;</button>
                    <div class="modal-title">Send Reply to Report</div>
                    <form onsubmit="submitReply(event)" style="color: var(--cream-100);">
                        <div style="margin-bottom: 12px;">
                            <label for="replyText" style="display: block; margin-bottom: 6px; font-weight: 600;">Your Reply:</label>
                            <textarea id="replyText" name="reply" required style="width: 100%; min-height: 120px; padding: 10px; border-radius: 8px; border: 1px solid rgba(149,213,178,.3); background: rgba(0,0,0,.3); color: var(--cream-100); font-family: inherit; font-size: .9rem;" placeholder="Enter your response to this report..."></textarea>
                        </div>
                        <div style="display: flex; gap: 10px; justify-content: flex-end;">
                            <button type="button" class="btn btn-warning" onclick="closeReplyModal()">Cancel</button>
                            <button type="submit" class="btn btn-success">Send Reply</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- User Details Modal -->
            <div id="userDetailsModal" class="modal">
                <div class="modal-content" style="max-width: 1000px; max-height: 90vh; overflow-y: auto;">
                    <button class="modal-close" onclick="closeUserDetailsModal()">&times;</button>
                    <div style="color: var(--cream-100);">
                        <!-- User Header Section -->
                        <div style="display: grid; grid-template-columns: 200px 1fr; gap: 32px; margin-bottom: 32px; padding-bottom: 24px; border-bottom: 1px solid rgba(149,213,178,.2);">
                            <!-- Profile Picture -->
                            <div style="display: flex; flex-direction: column; align-items: center; gap: 12px;">
                                <div id="userProfilePic" style="width: 180px; height: 180px; border-radius: 50%; background: linear-gradient(135deg, #2a6c62, #1f4f48); display: flex; align-items: center; justify-content: center; font-size: 4rem; border: 3px solid rgba(149,213,178,.3);"></div>
                                <p id="userRole" style="padding: 4px 12px; border-radius: 6px; background: rgba(46,204,113,.2); color: #2ecc71; font-weight: 600; font-size: 0.9rem;"></p>
                            </div>
                            <!-- User Info -->
                            <div style="display: flex; flex-direction: column; gap: 16px;">
                                <div>
                                    <h2 id="userFullName" style="font-size: 2rem; font-weight: 700; margin-bottom: 4px; color: var(--cream-100);"></h2>
                                    <p id="userEmail" style="color: rgba(254,250,224,.7); font-size: 1rem;"></p>
                                </div>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                                    <div>
                                        <p style="color: rgba(254,250,224,.6); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">User ID</p>
                                        <p id="userID" style="color: var(--cream-100); font-weight: 600;"></p>
                                    </div>
                                    <div>
                                        <p style="color: rgba(254,250,224,.6); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Account Status</p>
                                        <p id="userStatus" style="color: #2ecc71; font-weight: 600;"></p>
                                    </div>
                                    <div>
                                        <p style="color: rgba(254,250,224,.6); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Member Since</p>
                                        <p id="userJoinDate" style="color: var(--cream-100); font-weight: 600;"></p>
                                    </div>
                                    <div>
                                        <p style="color: rgba(254,250,224,.6); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Verification</p>
                                        <p id="userVerification" style="color: #f1c40f; font-weight: 600;"></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Details Section -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 32px;">
                            <div style="background: rgba(149,213,178,.08); border: 1px solid rgba(149,213,178,.2); border-radius: 12px; padding: 20px;">
                                <h3 style="color: rgba(254,250,224,.9); margin-bottom: 16px; font-weight: 600; font-size: 1.1rem;">Contact Information</h3>
                                <div style="display: flex; flex-direction: column; gap: 12px;">
                                    <div>
                                        <p style="color: rgba(254,250,224,.6); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Phone</p>
                                        <p id="userPhone" style="color: var(--cream-100); font-weight: 500;">+63 917 123 4567</p>
                                    </div>
                                    <div>
                                        <p style="color: rgba(254,250,224,.6); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Location</p>
                                        <p id="userLocation" style="color: var(--cream-100); font-weight: 500;">Metro Manila, Philippines</p>
                                    </div>
                                </div>
                            </div>

                            <div style="background: rgba(149,213,178,.08); border: 1px solid rgba(149,213,178,.2); border-radius: 12px; padding: 20px;">
                                <h3 style="color: rgba(254,250,224,.9); margin-bottom: 16px; font-weight: 600; font-size: 1.1rem;">Account Statistics</h3>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                                    <div>
                                        <p style="color: rgba(254,250,224,.6); font-size: 0.85rem; margin-bottom: 4px;">📤 Reports Filed</p>
                                        <p id="userReportsFiled" style="color: var(--cream-100); font-size: 1.4rem; font-weight: 700;">0</p>
                                    </div>
                                    <div>
                                        <p style="color: rgba(254,250,224,.6); font-size: 0.85rem; margin-bottom: 4px;">📥 Reports Against</p>
                                        <p id="userReportsAgainst" style="color: #e74c3c; font-size: 1.4rem; font-weight: 700;">0</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Listing History Section -->
                        <div style="background: rgba(149,213,178,.08); border: 1px solid rgba(149,213,178,.2); border-radius: 12px; padding: 20px;">
                            <h3 style="color: rgba(254,250,224,.9); margin-bottom: 16px; font-weight: 600; font-size: 1.1rem;">📍 Land Listings History</h3>
                            <div id="userListingsContainer" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px;">
                                <!-- Listings will be populated here -->
                            </div>
                            <div id="noListingsMessage" style="text-align: center; padding: 24px; color: rgba(254,250,224,.6);">
                                <p>No listings found for this user.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?= view('Components/AccountProfileSection', [
                'accountProfile' => $adminAccountProfile,
                'sectionId' => 'profile-section',
                'sectionClass' => 'section-content',
                'portalLabel' => 'Admin Portal',
                'roleBadgeLabel' => 'Platform Admin',
                'sidebarAvatarId' => 'adminSidebarAvatar',
                'sidebarNameId' => 'adminSidebarFullName',
            ]) ?>
        </main>
    </div>

    <script>
        // === SweetAlert Configuration ===
        const defaultAlertConfig = {
            confirmButtonText: 'OK',
            customClass: {
                popup: 'landly-swal',
                confirmButton: 'landly-swal-confirm',
                cancelButton: 'landly-swal-cancel',
                denyButton: 'landly-swal-deny'
            },
            showClass: {
                popup: 'landly-swal-show'
            },
            hideClass: {
                popup: 'landly-swal-hide'
            }
        }; 

        function hasSwal() {
            return Boolean(window.LandlyModal);
        }

        async function fireAppAlert(options = {}) {
            if (!window.LandlyModal) {
                return null;
            }

            const icon = String(options.icon || '').toLowerCase();
            const variant = icon === 'error'
                ? 'danger'
                : (icon === 'warning' ? 'warning' : 'verify');

            if (options.showCancelButton) {
                const confirmed = await window.LandlyModal.confirm({
                    variant,
                    title: options.title || 'Confirm Action',
                    message: options.text || options.html || '',
                    notice: options.notice || '',
                    confirmText: options.confirmButtonText || 'Confirm',
                    cancelText: options.cancelButtonText || 'Cancel',
                });
                return { isConfirmed: Boolean(confirmed) };
            }

            if (options.showConfirmButton === false) {
                return null;
            }

            await window.LandlyModal.alert({
                variant,
                title: options.title || 'Notice',
                message: options.text || options.html || '',
                confirmText: options.confirmButtonText || 'OK',
            });
            return { isConfirmed: true };
        }

        const logoutRedirectUrl = <?= json_encode(base_url('logout'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;

        async function confirmAdminLogout() {
            if (!window.LandlyModal) {
                if (window.confirm('Log out of Landly?')) {
                    window.location.href = logoutRedirectUrl;
                }
                return;
            }

            await window.LandlyModal.confirm({
                variant: 'danger',
                title: 'Log out of Landly?',
                message: 'You will need to sign in again to access the Admin Portal.',
                confirmText: 'Log out',
                cancelText: 'Stay signed in',
                onConfirm: () => {
                    window.location.href = logoutRedirectUrl;
                },
            });
        }

        const adminSectionStorageKey = 'adminDashboardActiveSection';

        function normalizeAdminSectionName(value) {
            return String(value || '').replace('#', '').trim().toLowerCase();
        }

        function getAdminSectionKey(link) {
            return normalizeAdminSectionName(link?.dataset?.section || link?.getAttribute('href') || '');
        }

        function setSection(sectionId) {
            sectionId = normalizeAdminSectionName(sectionId) || 'dashboard';

            document.querySelectorAll('.section-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.section-links a, .sidebar-nav a').forEach(el => el.classList.remove('active'));

            const section = document.getElementById(sectionId + '-section');
            if (section) {
                section.classList.add('active');
            }

            document.querySelectorAll('.section-links a, .sidebar-nav a').forEach(el => {
                if (getAdminSectionKey(el) === sectionId) {
                    el.classList.add('active');
                }
            });

            try {
                localStorage.setItem(adminSectionStorageKey, sectionId);
                sessionStorage.setItem(adminSectionStorageKey, sectionId);
            } catch (error) {
            }

            if (window.location.hash !== `#${sectionId}`) {
                history.replaceState(null, '', `#${sectionId}`);
            }
        }

        window.switchToAdminSection = setSection;

        document.querySelectorAll('.section-links a, .sidebar-nav a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                setSection(getAdminSectionKey(this));
            });
        });

        const adminLogoutBtn = document.getElementById('adminLogoutBtn');
        adminLogoutBtn?.addEventListener('click', () => {
            confirmAdminLogout();
        });

        const initialFromPath = window.location.pathname.toLowerCase().endsWith('/admin/users')
            ? 'users'
            : (window.location.pathname.toLowerCase().endsWith('/admin/seller-approval')
                ? 'sellers'
                : (window.location.pathname.toLowerCase().endsWith('/admin/listings')
                    ? 'listings'
                    : (window.location.pathname.toLowerCase().endsWith('/admin/reports') ? 'reports' : '')));
        const initialFromHash = normalizeAdminSectionName(window.location.hash || '');
        let initial = initialFromPath
            || (['dashboard', 'users', 'sellers', 'listings', 'reports', 'profile'].includes(initialFromHash) ? initialFromHash : '');

        if (!initial) {
            try {
                const savedSection = normalizeAdminSectionName(
                    sessionStorage.getItem(adminSectionStorageKey)
                    || localStorage.getItem(adminSectionStorageKey)
                    || ''
                );
                if (['dashboard', 'users', 'sellers', 'listings', 'reports', 'profile'].includes(savedSection)) {
                    initial = savedSection;
                }
            } catch (error) {
                initial = '';
            }
        }

        setSection(initial || 'dashboard');

        // Modal Functions for Files Gallery
        function openDocumentsGallery(sellerName, documents) {
            const modal = document.getElementById('filesModal');
            const modalTitle = document.getElementById('modalGalleryTitle');
            const galleryGrid = document.getElementById('modalGalleryGrid');
            
            if (!modal) {
                return;
            }
            
            modalTitle.textContent = 'Documents from ' + sellerName;
            galleryGrid.innerHTML = '';
            
            // Ensure documents is an array
            let docsArray = documents;
            if (typeof documents === 'string') {
                try {
                    docsArray = JSON.parse(documents);
                } catch (e) {
                    docsArray = [];
                }
            }
            
            if (!docsArray || docsArray.length === 0) {
                galleryGrid.innerHTML = '<p style="color: rgba(254,250,224,.65); text-align: center; padding: 40px; grid-column: 1/-1;">No documents available</p>';
                modal.classList.add('active');
                return;
            }
            
            // Extract URLs for fullscreen viewer
            window.currentDocuments = docsArray;
            
            docsArray.forEach((doc, index) => {
                const galleryItem = document.createElement('div');
                galleryItem.className = 'modal-gallery-item';
                galleryItem.style.cursor = 'pointer';
                galleryItem.style.position = 'relative';
                galleryItem.title = doc.type || 'Document ' + (index + 1);
                
                galleryItem.onclick = function() {
                    showFullImage(docsArray, index);
                };
                
                const img = document.createElement('img');
                img.className = 'modal-gallery-image';
                img.src = doc.url;
                img.alt = doc.type || 'Document ' + (index + 1);
                img.style.cursor = 'pointer';
                img.style.display = 'block';
                
                // Handle image load errors
                img.onerror = function() {
                    galleryItem.style.background = 'rgba(231, 76, 60, 0.2)';
                    galleryItem.innerHTML = '<div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center;"><p style="font-size: 2rem; margin: 0;">📄</p><p style="color: #e74c3c; margin-top: 8px; font-size: 0.8rem;">' + (doc.type || 'Document') + '</p></div>';
                };
                
                img.onload = function() {
                };
                
                galleryItem.appendChild(img);
                
                // Add document type label
                const typeLabel = document.createElement('div');
                typeLabel.style.cssText = 'position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.7); color: rgba(254,250,224,.9); padding: 6px; font-size: 0.75rem; text-align: center; border-radius: 0 0 12px 12px; word-wrap: break-word;';
                typeLabel.textContent = doc.type || 'Document ' + (index + 1);
                galleryItem.appendChild(typeLabel);
                
                galleryGrid.appendChild(galleryItem);
            });
            
            modal.classList.add('active');
        }

        function showFullImage(documents, index) {
            // Create fullscreen image viewer
            const currentDoc = documents[index];
            const viewer = document.createElement('div');
            viewer.className = 'modal';
            viewer.style.zIndex = '1001';
            viewer.innerHTML = `
                <div class="modal-content" style="max-width: 95%; max-height: 95%; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                    <button class="modal-close" onclick="this.closest('.modal').remove()">&times;</button>
                    <div style="text-align: center; margin-bottom: 12px; color: rgba(254,250,224,.75); width: 100%;">
                        <p style="margin: 0; font-weight: 600;">${currentDoc.type || 'Document'}</p>
                    </div>
                    <img src="${currentDoc.url}" style="max-width: 100%; max-height: 75vh; object-fit: contain; border-radius: 12px;" onerror="this.style.display='none'; this.parentElement.innerHTML+='<p style=\"color: #e74c3c; text-align: center;\">Failed to load document. The file may have been deleted.</p>'">
                    <div style="text-align: center; margin-top: 12px; color: rgba(254,250,224,.75); width: 100%;">
                        <p style="margin-bottom: 12px;">${index + 1} / ${documents.length}</p>
                        <div>
                            ${index > 0 ? `<button class="btn btn-files" onclick="showFullImage(window.currentDocuments, ${index - 1}); event.stopPropagation();" style="margin-left: 8px;">← Previous</button>` : ''}
                            ${index < documents.length - 1 ? `<button class="btn btn-files" onclick="showFullImage(window.currentDocuments, ${index + 1}); event.stopPropagation();" style="margin-left: 8px;">Next →</button>` : ''}
                        </div>
                    </div>
                </div>
            `;
            viewer.classList.add('active');
            viewer.onclick = function(e) {
                if (e.target === this) {
                    this.remove();
                }
            };
            document.body.appendChild(viewer);
        }

        function closeFilesGallery() {
            const modal = document.getElementById('filesModal');
            modal.classList.remove('active');
        }

        // Close modal when clicking outside the modal content
        document.getElementById('filesModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeFilesGallery();
            }
        });

        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeFilesGallery();
                // Also close fullscreen images
                document.querySelectorAll('.modal').forEach(m => {
                    if (m.style.zIndex === '1001') {
                        m.remove();
                    }
                });
            }
        });

        // Report Management Functions
        function viewReportDetails(reportId) {
            // Fetch report data from the server
            fetch(`/admin/reports/${reportId}`)
                .then(response => response.json())
                .then(data => {
                    const report = data && (data.report || data.data) ? (data.report || data.data) : null;

                    if (data && (data.success || data.status === 'success') && report) {
                        document.getElementById('detailReportId').textContent = report.report_id || reportId;
                        document.getElementById('detailSubject').textContent = report.subject || '';
                        document.getElementById('detailReporter').textContent = report.reported_by_name || report.reporter_name || '';
                        document.getElementById('detailTarget').textContent = report.reported_against_name || report.target_name || '';
                        document.getElementById('detailReason').textContent = report.reason || '';
                        document.getElementById('detailDescription').textContent = report.description || '';
                        document.getElementById('detailStatus').textContent = report.status ? report.status.charAt(0).toUpperCase() + report.status.slice(1) : '';
                        document.getElementById('detailDate').textContent = report.created_at ? new Date(report.created_at).toLocaleDateString() : '';
                    } else {
                        document.getElementById('detailReportId').textContent = reportId;
                        document.getElementById('detailSubject').textContent = 'Report not found';
                        document.getElementById('detailReporter').textContent = '';
                        document.getElementById('detailTarget').textContent = '';
                        document.getElementById('detailReason').textContent = '';
                        document.getElementById('detailDescription').textContent = 'The report data could not be loaded from the database.';
                        document.getElementById('detailStatus').textContent = '';
                        document.getElementById('detailDate').textContent = '';
                    }
                    const modal = document.getElementById('reportDetailsModal');
                    modal.classList.add('active');
                })
                .catch(error => {
                    document.getElementById('detailReportId').textContent = reportId;
                    document.getElementById('detailSubject').textContent = 'Error Loading Report';
                    document.getElementById('detailDescription').textContent = 'An error occurred while loading the report details. Please try again.';
                    const modal = document.getElementById('reportDetailsModal');
                    modal.classList.add('active');
                });
        }

        function closeReportModal() {
            const modal = document.getElementById('reportDetailsModal');
            modal.classList.remove('active');
        }

        function showReplyModal(reportId) {
            document.getElementById('replyModal').currentReportId = reportId;
            document.getElementById('replyText').value = '';
            const modal = document.getElementById('replyModal');
            modal.classList.add('active');
        }

        function closeReplyModal() {
            const modal = document.getElementById('replyModal');
            modal.classList.remove('active');
        }

        function updateListingCarousel(container, nextIndex) {
            if (!container) return;

            let images = [];
            try {
                images = JSON.parse(container.dataset.images || '[]');
            } catch (error) {
                images = [];
            }

            if (!images.length) return;

            const normalizedIndex = ((nextIndex % images.length) + images.length) % images.length;
            container.dataset.index = String(normalizedIndex);

            const imageElement = container.querySelector('[data-carousel-image]');
            if (imageElement) {
                imageElement.src = images[normalizedIndex];
            }

            container.querySelectorAll('[data-carousel-dot]').forEach((dot) => {
                const dotIndex = Number(dot.getAttribute('data-carousel-dot') || 0);
                dot.style.background = dotIndex === normalizedIndex ? '#95d5b2' : 'rgba(255,255,255,0.35)';
            });
        }

        function shiftListingCardImage(button, direction) {
            const carousel = button.closest('[data-listing-carousel]');
            if (!carousel) return;

            const currentIndex = Number(carousel.dataset.index || 0);
            updateListingCarousel(carousel, currentIndex + direction);
        }

        // === Listing Details Modal Functions ===
        let currentListingId = null;
        let currentListingTitle = null;
        let currentListingStatus = 'pending';
        
        function viewListingDetails(listingId, title, sellerName) {
            // Store for footer buttons
            currentListingId = listingId;
            currentListingTitle = title;
            currentListingStatus = 'pending';
            
            // Clear all fields
            document.getElementById('detailListingId').textContent = listingId;
            document.getElementById('detailListingTitle').textContent = title;
            document.getElementById('detailListingSeller').textContent = sellerName;
            document.getElementById('detailListingDescription').textContent = 'Loading...';
            document.getElementById('detailListingStatusDetail').textContent = 'Loading...';
            document.getElementById('detailListingDate').textContent = 'Loading...';
            document.getElementById('detailListingLocation').textContent = 'Loading...';
            document.getElementById('detailListingPrice').textContent = 'Loading...';
            document.getElementById('detailListingStatus').innerHTML = '<span class="badge pending">Loading...</span>';
            
            // Set image placeholder
            const imageDiv = document.getElementById('detailListingImage');
            imageDiv.innerHTML = '<div class="listing-modal-image--empty"><span>🏞️</span><span>Property Image</span></div>';
            
            // Fetch listing details from the server
            fetch(`/admin/listings/${listingId}/view`)
                .then(response => response.json())
                .then(data => {
                    if (data && data.success && data.listing) {
                        const listing = data.listing;
                        const listingImages = Array.isArray(data.images) ? data.images.filter(Boolean) : [];

                        if (data.seller && String(data.seller).trim() !== '') {
                            document.getElementById('detailListingSeller').textContent = data.seller;
                        }

                        if (listingImages.length > 0) {
                            const carouselDots = listingImages.map(function(_, index) {
                                const dotColor = index === 0 ? '#95d5b2' : 'rgba(255,255,255,0.35)';
                                return '<span data-carousel-dot="' + index + '" style="width: 6px; height: 6px; border-radius: 50%; background: ' + dotColor + ';"></span>';
                            }).join('');

                            const carouselControls = listingImages.length > 1
                                ? '<button type="button" onclick="event.stopPropagation(); shiftListingCardImage(this, -1)" style="position: absolute; left: 8px; top: 50%; transform: translateY(-50%); border: none; width: 30px; height: 30px; border-radius: 50%; background: rgba(0,0,0,0.45); color: #fff; cursor: pointer;">‹</button>' +
                                  '<button type="button" onclick="event.stopPropagation(); shiftListingCardImage(this, 1)" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); border: none; width: 30px; height: 30px; border-radius: 50%; background: rgba(0,0,0,0.45); color: #fff; cursor: pointer;">›</button>' +
                                  '<div style="position: absolute; left: 50%; bottom: 10px; transform: translateX(-50%); display: flex; gap: 5px; pointer-events: none;">' + carouselDots + '</div>'
                                : '';

                            imageDiv.innerHTML = '<div class="listing-card-carousel" data-listing-carousel="modal-' + listingId + '" data-images="' + JSON.stringify(listingImages).replaceAll('"', '&quot;') + '" data-index="0" style="width: 100%; height: 100%; position: relative; overflow: hidden; background: #183127;">' +
                                '<img src="' + listingImages[0] + '" alt="' + String(title || 'Property Image').replaceAll('"', '&quot;') + '" data-carousel-image style="width: 100%; height: 100%; object-fit: cover; display: block;">' +
                                carouselControls +
                                '</div>';
                        }
                        
                        // Populate description
                        document.getElementById('detailListingDescription').textContent = listing.description || 'No description provided';
                        
                        // Populate location
                        const location = [listing.barangay, listing.city, listing.province].filter(Boolean).join(', ');
                        document.getElementById('detailListingLocation').textContent = location || 'No location provided';
                        
                        // Populate price
                        if (listing.price) {
                            document.getElementById('detailListingPrice').textContent = '₱' + Number(listing.price).toLocaleString();
                        } else {
                            document.getElementById('detailListingPrice').textContent = 'N/A';
                        }
                        
                        // Populate date
                        if (listing.created_at) {
                            try {
                                const date = new Date(listing.created_at);
                                document.getElementById('detailListingDate').textContent = date.toLocaleDateString('en-US', {
                                    year: 'numeric',
                                    month: 'short',
                                    day: 'numeric'
                                });
                            } catch (e) {
                                document.getElementById('detailListingDate').textContent = listing.created_at;
                            }
                        } else {
                            document.getElementById('detailListingDate').textContent = 'N/A';
                        }
                        
                        // Determine status
                        currentListingStatus = 'pending';
                        if (listing.is_verified_listing === 'true' || listing.listing_status === 'approved') {
                            statusClass = 'available';
                            statusText = 'Approved';
                            currentListingStatus = 'verified';
                        } else if (listing.listing_status === 'rejected' || listing.is_verified_listing === 'rejected') {
                            statusClass = 'closed';
                            statusText = 'Rejected';
                            currentListingStatus = 'rejected';
                        }
                        
                        document.getElementById('detailListingStatus').innerHTML = `<span class="badge ${statusClass}">${statusText}</span>`;
                        document.getElementById('detailListingStatusDetail').textContent = statusText;
                        updateListingActionButtons()
                        document.getElementById('detailListingStatus').innerHTML = `<span class="badge ${statusClass}">${statusText}</span>`;
                        document.getElementById('detailListingStatusDetail').textContent = statusText;
                        
                        // Populate land area if available
                        const areaElement = document.getElementById('detailListingArea');
                        if (listing.land_area || listing.developing_area) {
                            const areaValue = listing.land_area || listing.developing_area;
                            areaElement.textContent = areaValue + ' sq.m';
                        } else {
                            areaElement.textContent = 'N/A';
                        }
                        
                        // Populate land type if available
                        const typeElement = document.getElementById('detailListingType');
                        if (data.property_type_label || listing.property_type) {
                            typeElement.textContent = data.property_type_label || listing.property_type;
                        } else {
                            typeElement.textContent = 'N/A';
                        }
                    } else {
                        document.getElementById('detailListingDescription').textContent = 'Unable to load listing details.';
                    }
                })
                .catch(error => {
                    document.getElementById('detailListingDescription').textContent = 'Unable to load listing details.';
                });
            
            const modal = document.getElementById('listingDetailsModal');
            modal.classList.add('active');
        }


        function updateListingActionButtons() {
            const approveButton = document.getElementById('listingApproveBtn');
            const rejectButton = document.getElementById('listingRejectBtn');
            const isFinalized = currentListingStatus === 'verified';

            if (approveButton) {
                approveButton.style.display = isFinalized ? 'none' : 'inline-flex';
            }

            if (rejectButton) {
                rejectButton.style.display = isFinalized ? 'none' : 'inline-flex';
            }
        }
        function closeListingDetailsModal() {
            const modal = document.getElementById('listingDetailsModal');
            modal.classList.remove('active');
        }

        // Approve Listing Function
        async function approveListing(listingId, listingTitle) {
            if (!window.LandlyModal) {
                return;
            }

            await window.LandlyModal.confirm({
                variant: 'verify',
                title: 'Verify Property Listing?',
                message: `Are you sure you want to verify the legal documents for ${listingTitle}? Once verified, the title status will be locked and made visible to all buyers on the marketplace.`,
                notice: 'Once verified, Title Status and Location cannot be edited without admin re-approval.',
                confirmText: 'Verify & Publish',
                cancelText: 'Cancel',
                onConfirm: async () => {
                    const response = await fetch(`/admin/listings/${listingId}/approve`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': '<?php echo csrf_hash(); ?>'
                        }
                    });
                    const data = await response.json();
                    if (data.success) {
                        await window.LandlyModal.alert({
                            variant: 'verify',
                            title: 'Listing Verified',
                            message: 'Listing has been verified and published to the marketplace.',
                        });
                        location.reload();
                    } else {
                        await window.LandlyModal.alert({
                            variant: 'danger',
                            title: 'Error',
                            message: data.message || 'Failed to approve listing.',
                        });
                    }
                },
            });
        }

        // Reject Listing Function
        async function rejectListing(listingId, listingTitle) {
            if (!window.LandlyModal) {
                return;
            }

            await window.LandlyModal.confirm({
                variant: 'danger',
                title: 'Reject Listing?',
                message: `Are you sure you want to reject ${listingTitle}? The seller will be notified to resubmit corrected documents.`,
                confirmText: 'Yes, Reject',
                cancelText: 'Cancel',
                onConfirm: async () => {
                    const response = await fetch(`/admin/listings/${listingId}/reject`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': '<?php echo csrf_hash(); ?>'
                        },
                        body: JSON.stringify({ reason: '' })
                    });
                    const data = await response.json();
                    if (data.success) {
                        await window.LandlyModal.alert({
                            variant: 'verify',
                            title: 'Listing Rejected',
                            message: 'Listing has been rejected successfully.',
                        });
                        location.reload();
                    } else {
                        await window.LandlyModal.alert({
                            variant: 'danger',
                            title: 'Error',
                            message: data.message || 'Failed to reject listing.',
                        });
                    }
                },
            });
        }

        // Close listing modal when clicking outside
        document.getElementById('listingDetailsModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeListingDetailsModal();
            }
        });

        function submitReply(event) {
            event.preventDefault();
            const reportId = document.getElementById('replyModal').currentReportId;
            const replyText = document.getElementById('replyText').value;

            if (!replyText.trim()) {
                fireAppAlert({
                    icon: 'warning',
                    title: 'Empty Reply',
                    text: 'Please enter a reply message.'
                });
                return;
            }

            fetch(`/admin/reports/${reportId}/status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams({
                    status: 'reviewed',
                    admin_notes: replyText
                })
            })
            .then(response => response.json().then(data => ({ ok: response.ok, data })))
            .then(({ ok, data }) => {
                if (!ok || !data || data.status !== 'success') {
                    throw new Error(data && data.message ? data.message : 'Failed to update report status');
                }

                fireAppAlert({
                    icon: 'success',
                    title: 'Report Resolved',
                    html: `Report <strong>${reportId}</strong> was marked as reviewed.<br><br><em>${replyText}</em>`,
                    confirmButtonText: 'OK'
                }).then(() => {
                    location.reload();
                });
                closeReplyModal();
            })
            .catch(error => {
                fireAppAlert({
                    icon: 'error',
                    title: 'Update Failed',
                    text: error.message || 'Unable to update the report status.'
                });
            });
        }

        // === User Details Modal Functions ===
        function viewUserDetailsModal(userId, fullName, email, role, accountStatus, joinDate, verification, reportsFiled, reportsAgainst) {
            // Populate user info
            document.getElementById('userID').textContent = userId;
            document.getElementById('userFullName').textContent = fullName;
            document.getElementById('userEmail').textContent = email;
            document.getElementById('userRole').textContent = role.toUpperCase();
            document.getElementById('userStatus').textContent = accountStatus;
            document.getElementById('userJoinDate').textContent = joinDate;
            document.getElementById('userVerification').textContent = verification;
            document.getElementById('userReportsFiled').textContent = reportsFiled;
            document.getElementById('userReportsAgainst').textContent = reportsAgainst;
            
            // Set profile picture emoji based on role
            const profileEmoji = role === 'Seller' ? '🏢' : (role === 'Admin' ? '👨‍💼' : '👤');
            document.getElementById('userProfilePic').textContent = profileEmoji;
            
            // Fetch user listings from the server if seller
            const listingsContainer = document.getElementById('userListingsContainer');
            const noListingsMessage = document.getElementById('noListingsMessage');
            
            // Only show listings if user is a seller
            if (role === 'Seller' || role === 'seller') {
                // Fetch listings for this seller
                fetch(`/admin/user/${userId}/listings`)
                    .then(response => response.json())
                    .then(data => {
                        if (data && data.listings && data.listings.length > 0) {
                            listingsContainer.innerHTML = data.listings.map(listing => `
                                <div style="background: rgba(149,213,178,.08); border: 1px solid rgba(149,213,178,.2); border-radius: 12px; padding: 16px; cursor: pointer; transition: all .2s ease;" onmouseover="this.style.borderColor='rgba(149,213,178,.5)'" onmouseout="this.style.borderColor='rgba(149,213,178,.2)'">
                                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px;">
                                        <h4 style="color: var(--cream-100); font-weight: 600; margin: 0; font-size: 1rem;">${listing.title || 'Untitled'}</h4>
                                        <span style="padding: 2px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; background: ${listing.is_verified_listing === 'true' || listing.listing_status === 'approved' ? 'rgba(46,204,113,.2); color: #2ecc71;' : (listing.listing_status === 'rejected' ? 'rgba(231, 76, 60,.2); color: #e74c3c;' : 'rgba(241,196,15,.2); color: #f1c40f;')}">${listing.is_verified_listing === 'true' || listing.listing_status === 'approved' ? 'Verified' : (listing.listing_status === 'rejected' ? 'Rejected' : 'Pending')}</span>
                                    </div>
                                    <p style="color: rgba(254,250,224,.7); font-size: 0.9rem; margin: 8px 0;">📍 ${listing.barangay}, ${listing.city}, ${listing.province}</p>
                                    <p style="color: var(--accent); font-weight: 700; font-size: 1.1rem; margin: 8px 0;">₱${Number(listing.price).toLocaleString()}</p>
                                    <p style="color: rgba(254,250,224,.5); font-size: 0.85rem; margin: 0;">Posted: ${new Date(listing.created_at).toLocaleDateString()}</p>
                                </div>
                            `).join('');
                            noListingsMessage.style.display = 'none';
                        } else {
                            listingsContainer.innerHTML = '';
                            noListingsMessage.style.display = 'block';
                        }
                    })
                    .catch(error => {
                        listingsContainer.innerHTML = '';
                        noListingsMessage.textContent = 'Unable to load listings.';
                        noListingsMessage.style.display = 'block';
                    });
            } else {
                listingsContainer.innerHTML = '';
                noListingsMessage.style.display = 'block';
            }
            
            // Open modal
            const modal = document.getElementById('userDetailsModal');
            modal.classList.add('active');
        }

        function closeUserDetailsModal() {
            const modal = document.getElementById('userDetailsModal');
            modal.classList.remove('active');
        }

        // Close user details modal when clicking outside
        document.getElementById('userDetailsModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeUserDetailsModal();
            }
        });

        function suspendAccount(userName, reportId) {
            return confirmSuspendAccount(userName, reportId);
        }

        // Close modals when clicking outside
        ['reportDetailsModal', 'replyModal'].forEach(modalId => {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        this.classList.remove('active');
                    }
                });
            }
        });

        // User Filtering Functions
        function filterUsersTable() {
            applyUserFiltersAndSearch();
        }

        function searchUsersTable() {
            applyUserFiltersAndSearch();
        }

        function applyUserFiltersAndSearch() {
            const statusFilter = document.getElementById('filterStatus').value;
            const roleFilter = document.getElementById('filterRole').value;
            const verificationFilter = document.getElementById('filterVerification').value;
            const searchTerm = document.getElementById('searchUsers').value.toLowerCase();
            
            const rows = document.querySelectorAll('#usersTable .user-row');
            let visibleCount = 0;

            rows.forEach(row => {
                const rowStatus = row.getAttribute('data-status');
                const rowRole = row.getAttribute('data-role');
                const rowVerification = row.getAttribute('data-verification');
                
                // Get text content from cells for search
                const cells = row.querySelectorAll('td');
                const rowText = Array.from(cells).map(cell => cell.textContent.toLowerCase()).join(' ');

                let showRow = true;

                // Apply filter checks
                if (statusFilter && rowStatus !== statusFilter) {
                    showRow = false;
                }
                if (roleFilter && rowRole !== roleFilter) {
                    showRow = false;
                }
                if (verificationFilter && rowVerification !== verificationFilter) {
                    showRow = false;
                }
                
                // Apply search check
                if (searchTerm && !rowText.includes(searchTerm)) {
                    showRow = false;
                }

                if (showRow) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Show "no results" message if needed
            if (visibleCount === 0) {
                const table = document.getElementById('usersTable');
                let noResultsRow = table.querySelector('tr.no-results');
                if (!noResultsRow) {
                    noResultsRow = document.createElement('tr');
                    noResultsRow.className = 'no-results';
                    noResultsRow.innerHTML = '<td colspan="9" style="text-align: center; padding: 20px; color: rgba(254,250,224,.6);">No users match your search or filters.</td>';
                    table.querySelector('tbody').appendChild(noResultsRow);
                }
            } else {
                const noResultsRow = document.querySelector('#usersTable .no-results');
                if (noResultsRow) {
                    noResultsRow.remove();
                }
            }
        }

        function resetUsersFilter() {
            document.getElementById('filterStatus').value = '';
            document.getElementById('filterRole').value = '';
            document.getElementById('filterVerification').value = '';
            document.getElementById('searchUsers').value = '';
            
            document.querySelectorAll('#usersTable .user-row').forEach(row => {
                row.style.display = '';
            });

            const noResultsRow = document.querySelector('#usersTable .no-results');
            if (noResultsRow) {
                noResultsRow.remove();
            }
        }

        // User Report History Data
        const userReportData = <?php echo json_encode($userReportData ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;

        // Event Delegation for Data Action Attributes
        document.addEventListener('click', function(e) {
            const action = e.target.dataset.action || e.target.closest('[data-action]')?.dataset.action;
            if (!action) return;
            
            const element = e.target.dataset.action ? e.target : e.target.closest('[data-action]');
            
            switch(action) {
                case 'viewUserReportHistory':
                    viewUserReportHistory(
                        element.dataset.userId,
                        element.dataset.userName,
                        element.dataset.reportType
                    );
                    break;
                case 'viewReportDetails':
                    viewReportDetails(element.dataset.reportId);
                    break;
                case 'showReplyModal':
                    showReplyModal(element.dataset.reportId);
                    break;
                case 'suspendAccount':
                    suspendAccount(element.dataset.userName, element.dataset.reportId);
                    break;
                case 'viewListingDetails':
                    viewListingDetails(element.dataset.listingId, element.dataset.listingTitle, element.dataset.listingSeller);
                    break;
            }
        });

        // Report History Modal Functions
        function openUserReportHistory(userId, userName, type) {
            viewUserReportHistory(userId, userName, type);
        }

        function viewUserReportHistory(userId, userName, type) {
            const userData = userReportData[userId] || { name: userName, filed: [], against: [] };
            document.getElementById('reportHistoryUserName').textContent = userData.name;
            
            // Reset tabs
            document.getElementById('filedTab').style.background = (type === 'filed') ? 'rgba(46,204,113,.2)' : 'transparent';
            document.getElementById('filedTab').style.color = (type === 'filed') ? '#2ecc71' : 'rgba(254,250,224,.6)';
            document.getElementById('againstTab').style.background = (type === 'against') ? 'rgba(46,204,113,.2)' : 'transparent';
            document.getElementById('againstTab').style.color = (type === 'against') ? '#2ecc71' : 'rgba(254,250,224,.6)';
            
            window.currentReportUserId = userId;
            window.currentReportType = type;
            
            displayReportHistory(type, userData);
            document.getElementById('userReportHistoryModal').classList.add('active');
        }

        function switchReportTab(type) {
            const userData = userReportData[window.currentReportUserId] || { filed: [], against: [] };
            
            // Update tab appearance
            document.getElementById('filedTab').style.background = (type === 'filed') ? 'rgba(46,204,113,.2)' : 'transparent';
            document.getElementById('filedTab').style.color = (type === 'filed') ? '#2ecc71' : 'rgba(254,250,224,.6)';
            document.getElementById('againstTab').style.background = (type === 'against') ? 'rgba(46,204,113,.2)' : 'transparent';
            document.getElementById('againstTab').style.color = (type === 'against') ? '#2ecc71' : 'rgba(254,250,224,.6)';
            
            window.currentReportType = type;
            displayReportHistory(type, userData);
        }

        function displayReportHistory(type, userData) {
            const contentDiv = document.getElementById('reportHistoryContent');
            const reports = type === 'filed' ? userData.filed : userData.against;
            
            if (reports.length === 0) {
                contentDiv.innerHTML = `<div style="text-align: center; padding: 32px; color: rgba(254,250,224,.6);">No ${type === 'filed' ? 'reports filed' : 'reports against'} for this user.</div>`;
                return;
            }
            
            contentDiv.innerHTML = reports.map((report, index) => `
                <div style="background: rgba(149,213,178,.05); border: 1px solid rgba(149,213,178,.2); border-radius: 12px; padding: 16px; margin-bottom: 12px;">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px;">
                        <div>
                            <div style="font-weight: 700; font-size: 1.1rem;">${report.subject}</div>
                            <div style="color: rgba(254,250,224,.7); font-size: .85rem; margin-top: 4px;">
                                ${type === 'filed' ? 'Against: ' + report.filed_against : 'Filed by: ' + report.filed_by}
                            </div>
                        </div>
                        <span class="badge ${report.status.toLowerCase() === 'pending' ? 'pending' : 'available'}">
                            ${report.status}
                        </span>
                    </div>
                    <div style="margin-bottom: 12px; font-size: .9rem; line-height: 1.6;">
                        <p><strong>Reason:</strong> ${report.reason}</p>
                        <p><strong>Details:</strong> ${report.description}</p>
                        <p style="color: rgba(254,250,224,.6); font-size: .85rem;"><strong>Date:</strong> ${report.date} | <strong>Report ID:</strong> ${report.report_id}</p>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <button class="btn btn-sm btn-view" type="button" onclick="showReportFullView('${report.report_id}', '${report.subject}')">View Full Report</button>
                        <button class="btn btn-sm btn-success" type="button" onclick="showReplyForm('${report.report_id}')">Reply</button>
                    </div>
                </div>
            `).join('');
        }

        function showReportFullView(reportId, subject) {
            fireAppAlert({
                icon: 'info',
                title: 'Report Details',
                html: `<strong>${subject}</strong><br><br><small style="color: rgba(254,250,224,.7);">Report ID: ${reportId}</small><br><br><small style="color: rgba(254,250,224,.7);">Full report details and attachments would be displayed here.</small>`,
                confirmButtonText: 'Close'
            });
        }

        function showReplyForm(reportId) {
            fireAppAlert({
                icon: 'info',
                title: 'Reply to Report',
                html: `<textarea id="replyTextAlert" placeholder="Enter your reply..." style="width: 100%; min-height: 100px; padding: 10px; border-radius: 8px; border: 1px solid rgba(149,213,178,.3); background: rgba(0,0,0,.3); color: var(--cream-100); font-family: inherit; font-size: .9rem; resize: vertical;"></textarea>`,
                confirmButtonText: 'Send Reply',
                showCancelButton: true,
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                preConfirm: () => {
                    const replyText = document.getElementById('replyTextAlert')?.value || '';
                    if (!replyText.trim()) {
                        Swal.showValidationMessage('Please enter a reply message');
                        return false;
                    }
                    return replyText;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    fireAppAlert({
                        icon: 'success',
                        title: 'Reply Sent',
                        html: `Reply sent to report <strong>${reportId}</strong>`,
                        confirmButtonText: 'OK'
                    });
                }
            });
        }

        function closeUserReportHistoryModal() {
            document.getElementById('userReportHistoryModal').classList.remove('active');
        }

        // Close modal when clicking outside
        document.getElementById('userReportHistoryModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeUserReportHistoryModal();
            }
        });

        // ============================================
        // CHART.JS INITIALIZATION FOR ANALYTICS
        // ============================================
        
        const chartColors = {
            primary: '#95d5b2',
            accent: '#d2b48c',
            warning: '#f1c40f',
            success: '#2ecc71',
            danger: '#e74c3c',
            info: '#3498db',
            secondary: '#95a5a6'
        };

        const chartOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: '#374151',
                        font: { family: 'Inter, system-ui, sans-serif', size: 12, weight: '600' }
                    }
                },
                tooltip: {
                    backgroundColor: '#111827',
                    titleColor: '#ffffff',
                    bodyColor: '#f3f4f6',
                    borderColor: '#374151',
                    borderWidth: 1
                }
            }
        };

        // Initialize chart data from database variables passed by the controller
        let dashboardData = {};
        try {
            const dataElement = document.getElementById('dashboardData');
            if (dataElement && dataElement.textContent) {
                dashboardData = JSON.parse(dataElement.textContent);
            }
        } catch (e) {
            // Use zeros if parsing fails
            dashboardData = {
                totalBuyers: 0,
                totalSellers: 0,
                totalAdmins: 0,
                listingPending: 0,
                listingVerified: 0,
                listingRejected: 0,
                reportPending: 0,
                reportResolved: 0,
                reportSuspended: 0,
                verificationVerified: 0,
                verificationPending: 0,
                verificationUnverified: 0
            };
        }

        const totalBuyers = dashboardData.totalBuyers || 0;
        const totalSellers = dashboardData.totalSellers || 0;
        const totalAdmins = dashboardData.totalAdmins || 0;
        const listingPending = dashboardData.listingPending || 0;
        const listingVerified = dashboardData.listingVerified || 0;
        const listingRejected = dashboardData.listingRejected || 0;
        const reportPending = dashboardData.reportPending || 0;
        const reportResolved = dashboardData.reportResolved || 0;
        const reportSuspended = dashboardData.reportSuspended || 0;
        const verificationVerified = dashboardData.verificationVerified || 0;
        const verificationPending = dashboardData.verificationPending || 0;
        const verificationUnverified = dashboardData.verificationUnverified || 0;
        const activityTrendLabels = Array.isArray(dashboardData.activityTrendLabels) && dashboardData.activityTrendLabels.length > 0 ? dashboardData.activityTrendLabels : ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6', 'Week 7'];
        const activityTrendNewUsers = Array.isArray(dashboardData.activityTrendNewUsers) ? dashboardData.activityTrendNewUsers : [];
        const activityTrendNewListings = Array.isArray(dashboardData.activityTrendNewListings) ? dashboardData.activityTrendNewListings : [];
        const activityTrendReportsFiled = Array.isArray(dashboardData.activityTrendReportsFiled) ? dashboardData.activityTrendReportsFiled : [];

        // 1. USER CATEGORY PIE CHART
        const userCategoryCtx = document.getElementById('userCategoryChart');
        if (userCategoryCtx) {
            new Chart(userCategoryCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Buyers', 'Sellers', 'Admins'],
                    datasets: [{
                        data: [totalBuyers, totalSellers, totalAdmins],
                        backgroundColor: [
                            'rgba(149,213,178,.8)',
                            'rgba(210,180,140,.8)',
                            'rgba(241,196,15,.8)'
                        ],
                        borderColor: [
                            'rgba(149,213,178,.3)',
                            'rgba(210,180,140,.3)',
                            'rgba(241,196,15,.3)'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    ...chartOptions,
                    plugins: {
                        ...chartOptions.plugins,
                        legend: {
                            ...chartOptions.plugins.legend,
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // 2. LISTING STATUS BAR CHART
        const listingStatusCtx = document.getElementById('listingStatusChart');
        if (listingStatusCtx) {
            new Chart(listingStatusCtx, {
                type: 'bar',
                data: {
                    labels: ['Pending', 'Verified', 'Rejected'],
                    datasets: [{
                        label: 'Listings',
                        data: [listingPending, listingVerified, listingRejected],
                        backgroundColor: [
                            'rgba(241,196,15,.8)',
                            'rgba(46,204,113,.8)',
                            'rgba(231,76,60,.8)'
                        ],
                        borderColor: [
                            'rgba(241,196,15,.3)',
                            'rgba(46,204,113,.3)',
                            'rgba(231,76,60,.3)'
                        ],
                        borderWidth: 1,
                        borderRadius: 8
                    }]
                },
                options: {
                    ...chartOptions,
                    indexAxis: 'y',
                    scales: {
                        x: {
                            ticks: { color: '#4b5563' },
                            grid: { color: 'rgba(17, 24, 39, 0.08)' }
                        },
                        y: {
                            ticks: { color: '#374151', font: { weight: '600' } },
                            grid: { color: 'rgba(17, 24, 39, 0.08)' }
                        }
                    },
                    plugins: {
                        ...chartOptions.plugins,
                        legend: { display: false }
                    }
                }
            });
        }

        // 3. REPORT STATUS CHART
        const reportStatusCtx = document.getElementById('reportStatusChart');
        if (reportStatusCtx) {
            new Chart(reportStatusCtx, {
                type: 'pie',
                data: {
                    labels: ['Pending', 'Resolved', 'Suspended'],
                    datasets: [{
                        data: [reportPending, reportResolved, reportSuspended],
                        backgroundColor: [
                            'rgba(241,196,15,.8)',
                            'rgba(46,204,113,.8)',
                            'rgba(231,76,60,.8)'
                        ],
                        borderColor: [
                            'rgba(241,196,15,.3)',
                            'rgba(46,204,113,.3)',
                            'rgba(231,76,60,.3)'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    ...chartOptions,
                    plugins: {
                        ...chartOptions.plugins,
                        legend: {
                            ...chartOptions.plugins.legend,
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // 4. VERIFICATION STATUS DOUGHNUT CHART (no cartesian axes)
        const verificationCtx = document.getElementById('verificationChart');
        if (verificationCtx) {
            new Chart(verificationCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Verified Users', 'Pending KYC', 'Unverified / New'],
                    datasets: [{
                        data: [verificationVerified, verificationPending, verificationUnverified],
                        backgroundColor: ['#16a34a', '#eab308', '#9ca3af'],
                        borderColor: '#ffffff',
                        borderWidth: 3,
                        hoverOffset: 4
                    }]
                },
                options: {
                    ...chartOptions,
                    cutout: '70%',
                    plugins: {
                        ...chartOptions.plugins,
                        legend: { display: false }
                    }
                }
            });
        }

        // 5. ACTIVITY TREND LINE CHART
        const activityTrendCtx = document.getElementById('activityTrendChart');
        if (activityTrendCtx) {
            new Chart(activityTrendCtx, {
                type: 'line',
                data: {
                    labels: activityTrendLabels,
                    datasets: [
                        {
                            label: 'New Listings',
                            data: activityTrendNewListings,
                            borderColor: '#16a34a',
                            backgroundColor: 'rgba(22, 163, 74, 0.10)',
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.38,
                            pointRadius: 3.5,
                            pointBackgroundColor: '#16a34a',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2
                        },
                        {
                            label: 'New Users',
                            data: activityTrendNewUsers,
                            borderColor: '#0d9488',
                            backgroundColor: 'rgba(13, 148, 136, 0.08)',
                            borderWidth: 2.5,
                            fill: false,
                            tension: 0.38,
                            pointRadius: 3.5,
                            pointBackgroundColor: '#0d9488',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2
                        },
                        {
                            label: 'Reports Filed',
                            data: activityTrendReportsFiled,
                            borderColor: '#eab308',
                            backgroundColor: 'rgba(234, 179, 8, 0.08)',
                            borderWidth: 2.5,
                            fill: false,
                            tension: 0.38,
                            pointRadius: 3.5,
                            pointBackgroundColor: '#eab308',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2
                        }
                    ]
                },
                options: {
                    ...chartOptions,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { color: '#6b7280', precision: 0 },
                            grid: { color: 'rgba(17, 24, 39, 0.07)' }
                        },
                        x: {
                            ticks: { color: '#6b7280' },
                            grid: { display: false }
                        }
                    },
                    plugins: {
                        ...chartOptions.plugins,
                        legend: {
                            ...chartOptions.plugins.legend,
                            position: 'top',
                            align: 'end',
                            labels: {
                                color: '#374151',
                                boxWidth: 10,
                                boxHeight: 10,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                font: { family: 'Inter, system-ui, sans-serif', size: 11, weight: '600' }
                            }
                        }
                    }
                }
            });
        }

        document.getElementById('adminExportReportBtn')?.addEventListener('click', () => {
            const rows = [
                ['Metric', 'Value'],
                ['Total Users', String(totalBuyers + totalSellers + totalAdmins)],
                ['Pending Listing Verifications', String(listingPending)],
                ['Verified Active Listings', String(listingVerified)],
                ['Rejected Listings', String(listingRejected)],
                ['Pending Seller KYC', String(verificationPending)],
                ['Verified Sellers', String(verificationVerified)],
                ['Open Reports & Disputes', String(reportPending)]
            ];
            const csv = rows.map(r => r.map(v => `"${String(v).replace(/"/g, '""')}"`).join(',')).join('\n');
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `landly-admin-report-${new Date().toISOString().slice(0, 10)}.csv`;
            document.body.appendChild(a);
            a.click();
            a.remove();
            URL.revokeObjectURL(url);
        });

        // === Form Confirmation Handler with SweetAlert ===
        document.addEventListener('DOMContentLoaded', function() {
            // Intercept forms that would show confirm dialogs
            const forms = document.querySelectorAll('form[onsubmit*="confirm"]');
            forms.forEach(form => {
                const onsubmitAttr = form.getAttribute('onsubmit');
                form.removeAttribute('onsubmit');
                
                form.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    
                    // Extract action and confirm message
                    const action = form.action;
                    let confirmMessage = "Are you sure?";
                    
                    if (onsubmitAttr.includes('Delete user')) {
                        confirmMessage = "Are you sure you want to delete this user? This action cannot be undone.";
                    }
                    
                    // Show SweetAlert confirmation
                    const result = await fireAppAlert({
                        icon: 'warning',
                        title: 'Confirm Action',
                        text: confirmMessage,
                        showCancelButton: true,
                        confirmButtonText: 'Yes, Delete',
                        cancelButtonText: 'Cancel',
                        reverseButtons: true,
                        customClass: {
                            confirmButton: 'landly-swal-confirm',
                            cancelButton: 'landly-swal-cancel'
                        }
                    });
                    
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // Setup document gallery button listeners
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('documents-gallery-btn')) {
                const sellerName = e.target.dataset.sellerName;
                const documentsJson = e.target.dataset.documents;
                
                try {
                    const documents = JSON.parse(documentsJson);
                    openDocumentsGallery(sellerName, documents);
                } catch (error) {
                    alert('Error loading documents. Check browser console for details.');
                }
            }
        });

        // Seller Approval Functions
        async function approveSeller(sellerId) {
            const result = await fireAppAlert({
                title: 'Approve Seller',
                text: 'Are you sure you want to approve this seller?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Approve',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            });

            if (result.isConfirmed) {
                fetch(`<?php echo base_url('admin/approve-seller'); ?>`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ seller_id: sellerId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        fireAppAlert({
                            title: 'Success',
                            text: 'Seller approved successfully!',
                            icon: 'success',
                            timer: 2000
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        fireAppAlert({
                            title: 'Error',
                            text: data.message || 'Failed to approve seller',
                            icon: 'error'
                        });
                    }
                })
                .catch(error => {
                    fireAppAlert({
                        title: 'Error',
                        text: 'An error occurred while approving the seller',
                        icon: 'error'
                    });
                });
            }
        }

        async function rejectSeller(sellerId) {
            const result = await fireAppAlert({
                title: 'Reject Seller',
                text: 'Are you sure you want to reject this seller?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Reject',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            });

            if (result.isConfirmed) {
                fetch(`<?php echo base_url('admin/reject-seller'); ?>`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ seller_id: sellerId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        fireAppAlert({
                            title: 'Success',
                            text: 'Seller rejected successfully!',
                            icon: 'success',
                            timer: 2000
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        fireAppAlert({
                            title: 'Error',
                            text: data.message || 'Failed to reject seller',
                            icon: 'error'
                        });
                    }
                })
                .catch(error => {
                    fireAppAlert({
                        title: 'Error',
                        text: 'An error occurred while rejecting the seller',
                        icon: 'error'
                    });
                });
            }
        }

        // Seller Status Filtering Function
        function filterSellersByStatus(status) {
            if (typeof window.saSelectStatus === 'function') {
                window.saSelectStatus(status);
            }
        }

        // Listing Status Filtering Function
        function filterListingsByStatus(status) {
            if (typeof window.alSelectStatus === 'function') {
                window.alSelectStatus(status);
            }
        }

        // User Management Confirmation Functions
        async function confirmActivateUser(userId, userName) {
            const result = await fireAppAlert({
                title: 'Activate User',
                text: `Are you sure you want to activate ${userName}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Activate',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            });

            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `<?php echo base_url('admin/users'); ?>/${userId}/activate`;
                
                const csrfField = document.createElement('input');
                csrfField.type = 'hidden';
                csrfField.name = '<?php echo csrf_token(); ?>';
                csrfField.value = '<?php echo csrf_hash(); ?>';
                form.appendChild(csrfField);
                
                document.body.appendChild(form);
                form.submit();
            }
        }

        async function confirmDeactivateUser(userId, userName) {
            const result = await fireAppAlert({
                title: 'Deactivate User',
                text: `Are you sure you want to deactivate ${userName}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Deactivate',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            });

            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `<?php echo base_url('admin/users'); ?>/${userId}/deactivate`;
                
                const csrfField = document.createElement('input');
                csrfField.type = 'hidden';
                csrfField.name = '<?php echo csrf_token(); ?>';
                csrfField.value = '<?php echo csrf_hash(); ?>';
                form.appendChild(csrfField);
                
                document.body.appendChild(form);
                form.submit();
            }
        }

        async function confirmDeleteUser(userId, userName) {
            const result = await fireAppAlert({
                title: 'Delete User',
                text: `Are you sure you want to permanently delete ${userName}? This action cannot be undone.`,
                icon: 'error',
                showCancelButton: true,
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                confirmButtonColor: '#dc3545'
            });

            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `<?php echo base_url('admin/users'); ?>/${userId}/delete`;
                
                const csrfField = document.createElement('input');
                csrfField.type = 'hidden';
                csrfField.name = '<?php echo csrf_token(); ?>';
                csrfField.value = '<?php echo csrf_hash(); ?>';
                form.appendChild(csrfField);
                
                document.body.appendChild(form);
                form.submit();
            }
        }

        async function confirmSuspendAccount(userName, reportId) {
            const result = await fireAppAlert({
                title: 'Suspend Account',
                text: `Are you sure you want to suspend the account of ${userName}? They will be unable to access the platform.`,
                icon: 'error',
                showCancelButton: true,
                confirmButtonText: 'Yes, Suspend',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                confirmButtonColor: '#dc3545'
            });

            if (result.isConfirmed) {
                try {
                    const response = await fetch(`/admin/reports/${reportId}/suspend`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: new URLSearchParams({
                            '<?= csrf_token(); ?>': '<?= csrf_hash(); ?>',
                            admin_notes: `Suspended from admin dashboard for report #${reportId}`
                        })
                    });

                    const data = await response.json();
                    if (!response.ok || !data || data.status !== 'success') {
                        throw new Error(data && data.message ? data.message : 'Failed to suspend account.');
                    }

                    fireAppAlert({
                        title: 'Account Suspended',
                        text: `${userName}'s account has been suspended.`,
                        icon: 'success',
                        timer: 2000
                    }).then(() => {
                        location.reload();
                    });
                } catch (error) {
                    fireAppAlert({
                        title: 'Suspend Failed',
                        text: error.message || 'Unable to suspend this account right now.',
                        icon: 'error'
                    });
                }
            }
        }
    </script>
</body>
</html>