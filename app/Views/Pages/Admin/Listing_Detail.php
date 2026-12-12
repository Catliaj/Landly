<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Listing Details | Landly Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&display=swap" rel="stylesheet">
    <script src="<?= base_url('js/landly-modal.js') ?>"></script>
    <style>
        :root {
            --green-900: #0f1b1b;
            --green-800: #14312c;
            --green-900: #134e35;
            --green-800: #155c3f;
            --green-700: #186a48;
            --green-600: #1f7a52;
            --cream-100: #111827;
            --cream-200: #374151;
            --accent: #186a48;
            --accent-dark: #134e35;
            --sidebar-width: 260px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: "Inter", system-ui, sans-serif; }
        body { background-color: #f7f9f8; color: #111827; min-height: 100vh; overflow-x: hidden; }
        .dashboard-container { display: flex; min-height: 100vh; }
        .sidebar { width: var(--sidebar-width); background: #ffffff; border-right: 1px solid #e5e7eb; box-shadow: 2px 0 12px rgba(17, 24, 39, 0.03); position: fixed; top: 0; left: 0; height: 100vh; display: flex; flex-direction: column; }
        .sidebar-header { padding: 20px; border-bottom: 1px solid #e5e7eb; }
        .sidebar .brand { display: flex; flex-direction: column; align-items: flex-start; gap: 2px; text-decoration: none; color: #111827; }
        .brand-logo-wrap { display: inline-flex; align-items: center; gap: 10px; font-weight: 800; font-size: 1.3rem; color: #111827; letter-spacing: -0.02em; }
        .brand-logo-svg { width: 28px; height: 28px; flex-shrink: 0; }
        .brand-subtitle { color: #186a48; font-weight: 600; font-size: 0.68rem; letter-spacing: 1.5px; text-transform: uppercase; margin-top: 2px; }
        .sidebar-nav { padding: 14px 0; flex: 1; overflow-y: auto; }
        .nav-section-title { padding: 0 20px; font-size: 0.68rem; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 6px; }
        .nav-item { display: flex; align-items: center; gap: 12px; margin: 2px 12px; padding: 11px 14px; color: #374151; text-decoration: none; border-radius: 10px; font-size: 0.9rem; font-weight: 500; border-left: 3px solid transparent; transition: all 0.2s ease; }
        .nav-item:hover { background: #f3f9f5; color: #134e35; }
        .nav-item.active { background: #e7f3ec; color: #134e35; font-weight: 700; border-left: 3px solid #186a48; }
        .main-content { margin-left: var(--sidebar-width); padding: 28px; width: calc(100% - var(--sidebar-width)); background: #f7f9f8; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 24px; }
        .page-title h1 { font-size: 1.75rem; font-weight: 800; color: #111827; }
        .page-title p { color: #6b7280; margin-top: 4px; font-size: 0.9rem; }
        .content-card { background: #ffffff; border: 1px solid #e5e7eb; border-radius: 16px; padding: 24px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(17, 24, 39, 0.04); }
        .content-card h2 { margin-bottom: 16px; color: #111827; }
        .back-btn { padding: 10px 16px; border: 1px solid #d1d5db; border-radius: 10px; color: #374151; background: #ffffff; cursor: pointer; text-decoration: none; font-weight: 600; transition: all .2s ease; }
        .back-btn:hover { background: #f9fafb; border-color: #9ca3af; }
        .listing-header { display: flex; gap: 20px; margin-bottom: 24px; }
        .listing-image { width: 300px; height: 300px; border-radius: 12px; object-fit: cover; background: #f3f4f6; }
        .listing-basic-info h1 { font-size: 1.65rem; margin-bottom: 12px; color: #111827; }
        .listing-basic-info p { color: #4b5563; margin-bottom: 8px; line-height: 1.6; }
        .info-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px; }
        .info-item { background: #f9fafb; padding: 12px; border-radius: 10px; border: 1px solid #e5e7eb; }
        .info-label { font-size: .78rem; color: #6b7280; text-transform: uppercase; letter-spacing: .5px; font-weight: 600; }
        .info-value { font-size: 1.05rem; font-weight: 700; color: #111827; margin-top: 4px; }
        .gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px; margin-bottom: 24px; }
        .gallery-item { width: 100%; aspect-ratio: 1; border-radius: 12px; object-fit: cover; background: #f3f4f6; cursor: pointer; transition: transform .2s ease; }
        .gallery-item:hover { transform: scale(1.03); }
        .documents { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 12px; margin-top: 12px; }
        .doc-item { background: #f9fafb; padding: 12px; border-radius: 10px; border: 1px solid #e5e7eb; text-align: center; }
        .doc-link { color: #186a48; font-weight: 600; text-decoration: none; word-break: break-all; padding: 6px; display: block; transition: color .2s ease; }
        .doc-link:hover { color: #134e35; }
        .seller-info { background: #f9fafb; padding: 16px; border-radius: 12px; border: 1px solid #e5e7eb; }
        .seller-info h3 { margin-bottom: 12px; color: #111827; }
        .action-buttons { display: flex; gap: 12px; flex-wrap: wrap; }
        .btn { border: none; padding: 10px 16px; border-radius: 10px; font-weight: 600; cursor: pointer; transition: all .2s ease; }
        .btn:hover { transform: translateY(-1px); }
        .btn-success { background: #065f46; color: #ffffff; }
        .btn-danger { background: #dc2626; color: #ffffff; }
        .btn-warning { background: #d97706; color: #ffffff; }

        @media (max-width: 980px) {
            .dashboard-container { display: block; }
            .sidebar { position: relative; width: 100%; height: auto; }
            .main-content { margin-left: 0; width: 100%; padding: 16px; }
            .page-title h1 { font-size: 1.5rem; }
            .listing-header { flex-direction: column; }
            .listing-image { width: 100%; height: auto; }
            .info-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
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
            <nav class="sidebar-nav">
                <a class="nav-item" href="/admin/dashboard">Dashboard</a>
                <a class="nav-item" href="/admin/dashboard/#users">Users</a>
                <a class="nav-item active" href="/admin/dashboard/#listings">Land Listings</a>
            </nav>
        </aside>

        <main class="main-content">
            <div class="top-bar">
                <div class="page-title">
                    <h1>Listing Details</h1>
                    <p>Complete property information and documents</p>
                </div>
                <a href="/admin/dashboard/#listings" class="back-btn">← Back to Listings</a>
            </div>

            <?php if (! empty($listing)): ?>
                <div class="content-card">
                    <div class="listing-header">
                        <?php 
                            if (! empty($images)): 
                                $firstImage = $images[0];
                        ?>
                            <img src="<?= esc($firstImage['image_path']) ?>" alt="<?= esc($listing['title']) ?>" class="listing-image"/>
                        <?php else: ?>
                            <div class="listing-image">No Image Available</div>
                        <?php endif; ?>
                        
                        <div class="listing-basic-info">
                            <h1><?= esc($listing['title']) ?></h1>
                            <p><?= esc($listing['description'] ?? 'No description provided') ?></p>
                            <div style="margin-top: 20px;">
                                <div style="font-size: 1.5rem; color: #2ecc71; font-weight: 700;">₱<?= number_format((float) ($listing['price'] ?? 0), 0) ?></div>
                            </div>
                        </div>
                    </div>

                    <h2>Basic Information</h2>
                    <div class="info-row">
                        <div class="info-item">
                            <div class="info-label">Listing ID</div>
                            <div class="info-value"><?= esc($listing['listing_id']) ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Status</div>
                            <div class="info-value"><?= esc(ucfirst($listing['listing_status'] ?? 'pending')) ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Verification Status</div>
                            <div class="info-value"><?= esc(ucfirst($listing['is_verified_listing'] ?? 'pending')) ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Land Area</div>
                            <div class="info-value"><?= esc($listing['land_area'] ?? 'Not provided') ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">City</div>
                            <div class="info-value"><?= esc($listing['city'] ?? 'Not provided') ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Province</div>
                            <div class="info-value"><?= esc($listing['province'] ?? 'Not provided') ?></div>
                        </div>
                    </div>

                    <?php if (! empty($images) && count($images) > 1): ?>
                        <h2>Gallery</h2>
                        <div class="gallery">
                            <?php foreach ($images as $image): ?>
                                <img src="<?= esc($image['image_path']) ?>" alt="Listing image" class="gallery-item"/>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (! empty($documents)): ?>
                        <h2>Supporting Documents</h2>
                        <div class="documents">
                            <?php foreach ($documents as $doc): ?>
                                <div class="doc-item">
                                    <a href="<?= esc($doc['document_path']) ?>" target="_blank" class="doc-link" download>
                                        📄 <?= basename($doc['document_path']) ?>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (! empty($seller)): ?>
                        <h2>Seller Information</h2>
                        <div class="seller-info">
                            <h3><?= esc(trim(($seller['first_name'] ?? '') . ' ' . ($seller['last_name'] ?? ''))) ?></h3>
                            <p><strong>Email:</strong> <?= esc($seller['email']) ?></p>
                            <p><strong>Role:</strong> <?= esc(ucfirst($seller['roles'] ?? 'seller')) ?></p>
                        </div>
                    <?php endif; ?>

                    <h2 style="margin-top: 24px;">Actions</h2>
                    <div class="action-buttons">
                        <form action="/admin/listings/<?= esc($listing['listing_id']) ?>/verify" method="post" style="display:inline">
                            <?= csrf_field() ?>
                            <button class="btn btn-success" type="submit">✓ Approve</button>
                        </form>
                        <form action="/admin/listings/<?= esc($listing['listing_id']) ?>/reject" method="post" style="display:inline">
                            <?= csrf_field() ?>
                            <button class="btn btn-danger" type="submit">✗ Reject</button>
                        </form>
                        <form action="/admin/listings/<?= esc($listing['listing_id']) ?>/delete" method="post" style="display:inline" onsubmit="event.preventDefault(); const form = this; window.LandlyModal ? window.LandlyModal.confirm({ variant: 'danger', title: 'Delete Property Listing?', message: 'Are you sure you want to delete this listing?', notice: 'This action cannot be undone.', confirmText: 'Delete Listing', cancelText: 'Cancel', onConfirm: () => form.submit() }) : (confirm('Are you sure you want to delete this listing?') && form.submit());">
                            <?= csrf_field() ?>
                            <button class="btn btn-warning" type="submit">🗑 Delete</button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <div class="content-card" style="text-align: center;">
                    <p>Listing not found.</p>
                    <a href="/admin/dashboard/#listings" class="back-btn">← Back to Listings</a>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
