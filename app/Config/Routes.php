<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('auth', 'Home::auth');
$routes->get('listings/(:num)', 'Home::listingDetail/$1');
$routes->get('logout', 'Auth\AuthController::logout');
$routes->group('account', function ($routes) {
    $routes->get('profile', 'AccountProfileController::show');
    $routes->post('profile/update', 'AccountProfileController::update');
    $routes->post('profile/upload-photo', 'AccountProfileController::uploadPhoto');
    $routes->post('profile/delete-photo', 'AccountProfileController::deletePhoto');
});
$routes->get('media/profile', 'MediaController::profile');
$routes->get('listings/filter', 'Buyer\DashboardController::filterListings');

$routes->group('auth', function ($routes) {
    $routes->post('login', 'Auth\AuthController::login');
    $routes->post('signup/buyer', 'Auth\SignUpController::buyerSignUp');
    $routes->post('signup/seller', 'Auth\SignUpController::sellerSignUp');
});

// Seller land listing CRUD routes
$routes->group('seller', function ($routes) {

    // Dashboard route
    $routes->get('dashboard', 'Seller\DashboardController::index');
    $routes->get('listings', 'Seller\DashboardController::listings');
    $routes->get('messages', 'Seller\DashboardController::messages');
    $routes->get('listings/add', 'Seller\DashboardController::addListing');
    $routes->get('add-listing', 'Seller\DashboardController::addListing');
    $routes->get('sidebar-counts', 'Seller\DashboardController::sidebarCounts');
    $routes->get('dashboard-section', 'Seller\DashboardController::dashboardSection');

    // Seller Messages Deal Workflow endpoints
    $routes->post('messages/send-specs', 'Messages\SellerWorkflowController::sendSpecs');
    $routes->post('messages/propose-tripping', 'Messages\SellerWorkflowController::proposeTripping');
    $routes->post('messages/respond-tripping', 'Messages\SellerWorkflowController::respondTripping');
    $routes->post('messages/request-reservation', 'Messages\SellerWorkflowController::requestReservation');
    $routes->post('messages/confirm-reservation', 'Messages\SellerWorkflowController::confirmReservation');
    $routes->post('messages/mark-sold', 'Messages\SellerWorkflowController::markSold');
    $routes->post('messages/reject-lead', 'Messages\SellerWorkflowController::rejectLead');

    // Land listing CRUD routes for sellers
    $routes->post('listings', 'Seller\LandListingCRUDController::createLandListing');
    $routes->get('listings/(:num)', 'Seller\LandListingCRUDController::readLandListing/$1');
    $routes->put('listings/(:num)', 'Seller\LandListingCRUDController::updateLandListing/$1');
    $routes->post('listings/update/(:num)', 'Seller\LandListingCRUDController::updateLandListing/$1');
    $routes->post('listings/request-reverification/(:num)', 'Seller\LandListingCRUDController::requestReverification/$1');
    $routes->delete('listings/(:num)', 'Seller\LandListingCRUDController::deleteLandListing/$1');
});

// Buyer routes
$routes->group('buyer', function ($routes) {
    // Dashboard route
    $routes->get('dashboard', 'Buyer\DashboardController::index');
    $routes->get('sidebar-counts', 'Buyer\DashboardController::sidebarCounts');

    // Buyer profile CRUD routes
    $routes->get('profile', 'Buyer\BuyerProfileController::index');
    $routes->get('profile/(:num)', 'Buyer\BuyerProfileController::show/$1');
    $routes->post('profile', 'Buyer\BuyerProfileController::store');
    $routes->post('profile/update', 'Buyer\BuyerProfileController::update');
    $routes->post('profile/upload-photo', 'Buyer\BuyerProfileController::uploadPhoto');
    $routes->post('profile/delete-photo', 'Buyer\BuyerProfileController::deletePhoto');
    $routes->post('profile/upload-id', 'Buyer\BuyerProfileController::uploadId');
    $routes->put('profile/(:num)', 'Buyer\BuyerProfileController::update/$1');
    $routes->delete('profile/(:num)', 'Buyer\BuyerProfileController::delete/$1');
    $routes->post('profile/reset', 'Buyer\BuyerProfileController::delete');

    // Land listing routes for buyers
    $routes->get('listings', 'Buyer\DashboardController::index');
    $routes->get('listings/(:num)', 'Home::listingDetail/$1');
    $routes->post('listings/track-view', 'Buyer\DashboardController::trackListingView');
    
    // Favorites routes
    $routes->get('favorites', 'Buyer\Favorites::index');
    $routes->post('favorites/toggle', 'Buyer\Favorites::toggle');
    $routes->post('favorites/is-favorited', 'Buyer\Favorites::isFavorited');
    $routes->get('favorites/get-all', 'Buyer\Favorites::getBuyerFavorites');

    // Chatbot routes
    $routes->post('chatbot/send-message', 'Buyer\ChatbotController::sendMessage');
});

//testing controller for auth routes
$routes->group('test', function ($routes) {
    $routes->get('auth', 'Test\TestAuth::testLogin');
    $routes->post('signup/buyer', 'Test\TestAuth::testBuyerSignUp');
    $routes->post('signup/seller', 'Test\TestAuth::testSellerSignUp');
    $routes->get('seller/login', 'Test\TestAuth::sellertestLogin');
    $routes->get('buyer/login', 'Test\TestAuth::buyertestLogin');
    //test routes for land listing CRUD
    $routes->post('seller/listings', 'Test\TestLandListingCrud::testCreateLandListing');

    // test routes for message controller
    $routes->get('messages/set-user/(:num)', 'Test\MessageTest::testSetUser/$1');
    $routes->post('messages/set-user', 'Test\MessageTest::testSetUser');
    $routes->get('messages/sessions', 'Test\MessageTest::testGetSessions');
    $routes->post('messages/sessions/start', 'Test\MessageTest::testStartSession');
    $routes->get('messages/sessions/(:num)', 'Test\MessageTest::testGetMessages/$1');
    $routes->post('messages/send', 'Test\MessageTest::testSendMessage');
    $routes->post('messages/send-1-2', 'Test\MessageTest::testSendBetweenUsersOneAndTwo');

    // test routes for inquiries controller
    $routes->get('inquiries', 'Test\MessageTest::testListInquiries');
    $routes->get('inquiries/(:num)', 'Test\MessageTest::testViewInquiry/$1');
    $routes->post('inquiries', 'Test\MessageTest::testCreateInquiry');
    $routes->put('inquiries/(:num)/status', 'Test\MessageTest::testUpdateInquiryStatus/$1');
});


// Messaging routes
$routes->group('messages', function ($routes) {
    $routes->get('sessions', 'Messages\MessageController::getSessions');
    $routes->post('sessions/start', 'Messages\MessageController::startSession');
    $routes->get('sessions/(:num)', 'Messages\MessageController::getMessages/$1');
    $routes->post('send', 'Messages\MessageController::sendMessage');

    $routes->get('inquiries', 'Messages\InquriesController::listInquiries');
    $routes->get('inquiries/(:num)', 'Messages\InquriesController::viewInquiry/$1');
    $routes->post('inquiries', 'Messages\InquriesController::createInquiry');
    $routes->put('inquiries/(:num)/status', 'Messages\InquriesController::updateInquiryStatus/$1');
});

// Notifications routes (shared by buyer and seller)
$routes->group('notifications', function ($routes) {
    $routes->get('/', 'Notification\NotificationController::getNotifications');
    $routes->get('unread-count', 'Notification\NotificationController::getUnreadCount');
    $routes->get('changes', 'Notification\NotificationController::checkChanges');
    $routes->patch('read-all', 'Notification\NotificationController::markAllAsRead');
    $routes->patch('(:num)/read', 'Notification\NotificationController::markAsRead/$1');
    $routes->patch('(:num)/archive', 'Notification\NotificationController::archiveNotification/$1');
});

// Admin routes
$routes->group('admin', function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');
    $routes->get('users', 'Admin\AdminUsersController::index');
    $routes->get('users/show/(:num)', 'Admin\AdminUsersController::show/$1');
    $routes->post('users/create', 'Admin\AdminUsersController::create');
    $routes->post('users/verify/(:num)', 'Admin\AdminUsersController::verify/$1');
    $routes->post('users/toggle-status/(:num)', 'Admin\AdminUsersController::toggleStatus/$1');
    $routes->post('users/delete/(:num)', 'Admin\AdminUsersController::delete/$1');
    $routes->get('seller-approval', 'Admin\SellerApprovalController::index');
    $routes->post('seller-approval/approve', 'Admin\SellerApprovalController::approve');
    $routes->post('seller-approval/reject', 'Admin\SellerApprovalController::reject');
    $routes->get('listings', 'Admin\AdminListingsController::index');
    $routes->get('listings/inspect/(:num)', 'Admin\AdminListingsController::inspect/$1');
    $routes->post('listings/verify/(:num)', 'Admin\AdminListingsController::verify/$1');
    $routes->post('listings/reject/(:num)', 'Admin\AdminListingsController::reject/$1');
    $routes->get('listings/(:num)/view', 'Admin\DashboardController::viewListing/$1');
    $routes->post('users/(:num)/activate', 'Admin\DashboardController::activateUser/$1');
    $routes->post('users/(:num)/deactivate', 'Admin\DashboardController::deactivateUser/$1');
    $routes->post('users/(:num)/delete', 'Admin\DashboardController::deleteUser/$1');

    $routes->post('listings/(:num)/verify', 'Admin\DashboardController::verifyListing/$1');
    $routes->post('listings/(:num)/approve', 'Admin\DashboardController::approveListing/$1');
    $routes->post('listings/(:num)/reject', 'Admin\DashboardController::rejectListing/$1');
    $routes->post('listings/(:num)/delete', 'Admin\DashboardController::deleteListing/$1');

    $routes->post('approve-seller', 'Admin\DashboardController::approveSeller');
    $routes->post('reject-seller', 'Admin\DashboardController::rejectSeller');
    $routes->get('document/(:num)/view', 'Admin\DashboardController::getSellerDocument/$1');    
    // Reports management routes
    $routes->get('reports', 'Admin\ReportsController::listReports');
    $routes->get('reports/show/(:num)', 'Admin\ReportsController::show/$1');
    $routes->post('reports/resolve/(:num)', 'Admin\ReportsController::resolve/$1');
    $routes->get('reports/(:num)', 'Admin\ReportsController::getReportDetail/$1');
    $routes->post('reports/(:num)/status', 'Admin\ReportsController::updateReportStatus/$1');
    $routes->post('reports/(:num)/suspend', 'Admin\ReportsController::suspendReportAndTargets/$1');
    $routes->get('reports/statistics/overview', 'Admin\ReportsController::getStatistics');
});

// Report submission routes (for logged-in users)
$routes->group('reports', function ($routes) {
    $routes->post('listing', 'ReportController::submitListingReport');
    $routes->post('message', 'ReportController::submitMessageReport');});

