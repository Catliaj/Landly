<?php

namespace App\Controllers\Messages;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class SellerWorkflowController extends BaseController
{
    private function getAuthorizedSession(int $sessionId, int $userId, bool $requireSeller = true): ?array
    {
        if ($sessionId <= 0 || $userId <= 0) {
            return null;
        }

        $db = Database::connect();
        $builder = $db->table('message_sessions ms')
            ->select('ms.*, l.title AS listing_title, l.barangay, l.city, l.province, l.price, l.developing_area, l.property_type, l.is_titled, l.has_lra_approved_plan, l.has_tax_declaration, l.reservation_fee, l.lot_lock_status, l.locked_by_buyer_id, l.listing_status, i.deal_stage, i.inquiry_status, i.tripping_datetime, i.tripping_location, i.reservation_fee_amount')
            ->join('land_listings l', 'l.listing_id = ms.listing_id', 'left')
            ->join('inquiries i', 'i.inquiry_id = ms.inquiry_id', 'left')
            ->where('ms.session_id', $sessionId);

        if ($requireSeller) {
            $builder->where('ms.seller_id', $userId);
        } else {
            $builder->groupStart()
                ->where('ms.seller_id', $userId)
                ->orWhere('ms.buyer_id', $userId)
                ->groupEnd();
        }

        return $builder->get()->getRowArray() ?: null;
    }

    private function insertStructuredMessage(int $sessionId, int $senderId, string $text, string $type, array $metadata): int
    {
        $db = Database::connect();
        $now = date('Y-m-d H:i:s');

        $db->table('messages')->insert([
            'session_id'    => $sessionId,
            'sender_id'     => $senderId,
            'message_text'  => $text,
            'message_type'  => $type,
            'metadata_json' => json_encode($metadata, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'is_auto_reply' => 0,
            'is_read'       => 0,
            'sent_at'       => $now,
        ]);

        $messageId = (int) $db->insertID();
        $db->table('message_sessions')
            ->where('session_id', $sessionId)
            ->update(['last_message_at' => $now]);

        return $messageId;
    }

    public function sendSpecs(): ResponseInterface
    {
        $userId = $this->getCurrentUserId();
        $sessionId = (int) $this->request->getPost('session_id');
        $session = $this->getAuthorizedSession($sessionId, $userId, true);

        if ($session === null) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Unauthorized session.']);
        }

        $area = (float) ($session['developing_area'] ?? 0);
        $price = (float) ($session['price'] ?? 0);
        $pricePerSqm = ($area > 0 && $price > 0) ? round($price / $area, 2) : 0;

        $badges = [];
        if (! empty($session['is_titled'])) {
            $badges[] = 'Clean Title';
        }
        if (! empty($session['has_lra_approved_plan'])) {
            $badges[] = 'LRA Approved Plan';
        }
        if (! empty($session['has_tax_declaration'])) {
            $badges[] = 'Tax Dec Verified';
        }
        if ($badges === []) {
            $badges[] = 'Verified Listing';
        }

        $location = implode(', ', array_filter([
            trim((string) ($session['barangay'] ?? '')),
            trim((string) ($session['city'] ?? '')),
            trim((string) ($session['province'] ?? '')),
        ])) ?: 'Nasugbu, Batangas';

        $metadata = [
            'listing_id'    => (int) ($session['listing_id'] ?? 0),
            'title'         => (string) ($session['listing_title'] ?? 'Property Listing'),
            'location'      => $location,
            'area_sqm'      => $area,
            'total_price'   => $price,
            'price_per_sqm' => $pricePerSqm,
            'badges'        => $badges,
            'map_query'     => urlencode($location),
        ];

        $messageId = $this->insertStructuredMessage(
            $sessionId,
            $userId,
            'Shared Property Quick Info for ' . $metadata['title'],
            'property_specs',
            $metadata
        );

        return $this->response->setJSON([
            'status'     => 'success',
            'message_id' => $messageId,
            'metadata'   => $metadata,
        ]);
    }

    public function proposeTripping(): ResponseInterface
    {
        $userId = $this->getCurrentUserId();
        $sessionId = (int) $this->request->getPost('session_id');
        $scheduledAt = trim((string) $this->request->getPost('scheduled_at'));
        $meetupLocation = trim((string) $this->request->getPost('meetup_location'));

        $session = $this->getAuthorizedSession($sessionId, $userId, true);
        if ($session === null) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Unauthorized session.']);
        }

        if ($scheduledAt === '' || $meetupLocation === '') {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'Please provide both date/time and meetup location.']);
        }

        $parsedTs = strtotime($scheduledAt);
        $dbDatetime = $parsedTs !== false ? date('Y-m-d H:i:s', $parsedTs) : null;

        $db = Database::connect();
        $inquiryId = (int) ($session['inquiry_id'] ?? 0);
        if ($inquiryId > 0) {
            $db->table('inquiries')
                ->where('inquiry_id', $inquiryId)
                ->update([
                    'tripping_datetime' => $dbDatetime,
                    'tripping_location' => $meetupLocation,
                    'updated_at'        => date('Y-m-d H:i:s'),
                ]);
        }

        $metadata = [
            'scheduled_at'    => $scheduledAt,
            'meetup_location' => $meetupLocation,
            'status'          => 'awaiting_buyer',
            'listing_title'   => (string) ($session['listing_title'] ?? 'Property'),
        ];

        $messageId = $this->insertStructuredMessage(
            $sessionId,
            $userId,
            "Proposed Site Tripping: {$scheduledAt} at {$meetupLocation}",
            'tripping_proposal',
            $metadata
        );

        return $this->response->setJSON([
            'status'     => 'success',
            'message_id' => $messageId,
            'metadata'   => $metadata,
        ]);
    }

    public function respondTripping(): ResponseInterface
    {
        $userId = $this->getCurrentUserId();
        $sessionId = (int) $this->request->getPost('session_id');
        $messageId = (int) $this->request->getPost('message_id');
        $action = strtolower(trim((string) $this->request->getPost('action')));
        $newDatetime = trim((string) $this->request->getPost('new_datetime'));

        $session = $this->getAuthorizedSession($sessionId, $userId, false);
        if ($session === null) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Unauthorized session.']);
        }

        if (! in_array($action, ['accept', 'reschedule'], true)) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'Invalid tripping action.']);
        }

        $db = Database::connect();
        $inquiryId = (int) ($session['inquiry_id'] ?? 0);

        if ($messageId > 0) {
            $msgRow = $db->table('messages')->where('message_id', $messageId)->where('session_id', $sessionId)->get()->getRowArray();
            if ($msgRow) {
                $meta = json_decode((string) ($msgRow['metadata_json'] ?? '{}'), true) ?: [];
                $meta['status'] = $action === 'accept' ? 'accepted' : 'reschedule_requested';
                if ($action === 'reschedule' && $newDatetime !== '') {
                    $meta['reschedule_note'] = $newDatetime;
                }
                $db->table('messages')
                    ->where('message_id', $messageId)
                    ->update(['metadata_json' => json_encode($meta, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
            }
        }

        $newStage = (string) ($session['deal_stage'] ?? 'inquiry');
        if ($action === 'accept' && $inquiryId > 0) {
            $newStage = 'tripping';
            $db->table('inquiries')
                ->where('inquiry_id', $inquiryId)
                ->update([
                    'deal_stage'     => 'tripping',
                    'inquiry_status' => 'accepted',
                    'updated_at'     => date('Y-m-d H:i:s'),
                ]);
        }

        return $this->response->setJSON([
            'status'     => 'success',
            'action'     => $action,
            'deal_stage' => $newStage,
        ]);
    }

    public function requestReservation(): ResponseInterface
    {
        $userId = $this->getCurrentUserId();
        $sessionId = (int) $this->request->getPost('session_id');
        $session = $this->getAuthorizedSession($sessionId, $userId, true);

        if ($session === null) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Unauthorized session.']);
        }

        $fee = (float) ($session['reservation_fee'] ?? 25000);
        if ($fee <= 0) {
            $fee = 25000.00;
        }

        $metadata = [
            'listing_title' => (string) ($session['listing_title'] ?? 'Property'),
            'fee_amount'    => $fee,
            'policy'        => '100% refundable if title verification fails; 20% cancellation fee applies if buyer backs out after lock.',
            'status'        => 'awaiting_payment',
        ];

        $messageId = $this->insertStructuredMessage(
            $sessionId,
            $userId,
            'Reservation Lock Request (₱' . number_format($fee, 0) . ' Earnest Money)',
            'reservation_request',
            $metadata
        );

        return $this->response->setJSON([
            'status'     => 'success',
            'message_id' => $messageId,
            'metadata'   => $metadata,
        ]);
    }

    public function confirmReservation(): ResponseInterface
    {
        $userId = $this->getCurrentUserId();
        $sessionId = (int) $this->request->getPost('session_id');
        $messageId = (int) $this->request->getPost('message_id');
        $session = $this->getAuthorizedSession($sessionId, $userId, true);

        if ($session === null) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Unauthorized session.']);
        }

        $db = Database::connect();
        $listingId = (int) ($session['listing_id'] ?? 0);
        $buyerId = (int) ($session['buyer_id'] ?? 0);
        $inquiryId = (int) ($session['inquiry_id'] ?? 0);
        $fee = (float) ($session['reservation_fee'] ?? 25000);
        if ($fee <= 0) {
            $fee = 25000.00;
        }

        $receiptPath = 'verified_earnest_receipt_' . time() . '.pdf';
        $uploadedFile = $this->request->getFile('earnest_receipt');
        if ($uploadedFile && $uploadedFile->isValid() && ! $uploadedFile->hasMoved()) {
            $newName = $uploadedFile->getRandomName();
            $uploadedFile->move(FCPATH . 'seller/documents', $newName);
            $receiptPath = 'seller/documents/' . $newName;
        }

        if ($inquiryId > 0) {
            $db->table('inquiries')
                ->where('inquiry_id', $inquiryId)
                ->update([
                    'deal_stage'             => 'reserved',
                    'inquiry_status'         => 'reserved',
                    'reservation_fee_amount' => $fee,
                    'earnest_receipt_path'   => $receiptPath,
                    'updated_at'             => date('Y-m-d H:i:s'),
                ]);
        }

        if ($listingId > 0) {
            $db->table('land_listings')
                ->where('listing_id', $listingId)
                ->update([
                    'listing_status'     => 'reserved',
                    'lot_lock_status'    => 'reserved',
                    'locked_by_buyer_id' => $buyerId,
                    'updated_at'         => date('Y-m-d H:i:s'),
                ]);
        }

        if ($messageId > 0) {
            $msgRow = $db->table('messages')->where('message_id', $messageId)->where('session_id', $sessionId)->get()->getRowArray();
            if ($msgRow) {
                $meta = json_decode((string) ($msgRow['metadata_json'] ?? '{}'), true) ?: [];
                $meta['status'] = 'confirmed';
                $meta['receipt_path'] = $receiptPath;
                $db->table('messages')
                    ->where('message_id', $messageId)
                    ->update(['metadata_json' => json_encode($meta, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
            }
        }

        $confirmMeta = [
            'listing_title' => (string) ($session['listing_title'] ?? 'Property'),
            'fee_amount'    => $fee,
            'receipt_path'  => $receiptPath,
            'status'        => 'confirmed',
        ];

        $this->insertStructuredMessage(
            $sessionId,
            $userId,
            'Earnest Money Confirmed (₱' . number_format($fee, 0) . ') — Lot is now Reserved & Locked',
            'reservation_confirmed',
            $confirmMeta
        );

        return $this->response->setJSON([
            'status'     => 'success',
            'deal_stage' => 'reserved',
            'lot_lock_status' => 'reserved',
            'locked_by_buyer_id' => $buyerId,
        ]);
    }

    public function markSold(): ResponseInterface
    {
        $userId = $this->getCurrentUserId();
        $sessionId = (int) $this->request->getPost('session_id');
        $session = $this->getAuthorizedSession($sessionId, $userId, true);

        if ($session === null) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Unauthorized session.']);
        }

        $db = Database::connect();
        $listingId = (int) ($session['listing_id'] ?? 0);
        $inquiryId = (int) ($session['inquiry_id'] ?? 0);

        if ($inquiryId > 0) {
            $db->table('inquiries')
                ->where('inquiry_id', $inquiryId)
                ->update([
                    'deal_stage'     => 'sold',
                    'inquiry_status' => 'closed',
                    'updated_at'     => date('Y-m-d H:i:s'),
                ]);
        }

        if ($listingId > 0) {
            $db->table('land_listings')
                ->where('listing_id', $listingId)
                ->update([
                    'listing_status' => 'sold',
                    'updated_at'     => date('Y-m-d H:i:s'),
                ]);
        }

        $this->insertStructuredMessage(
            $sessionId,
            $userId,
            'Deal Closed — Property marked as Sold!',
            'deal_sold',
            ['listing_title' => (string) ($session['listing_title'] ?? 'Property')]
        );

        return $this->response->setJSON([
            'status'     => 'success',
            'deal_stage' => 'sold',
        ]);
    }

    public function rejectLead(): ResponseInterface
    {
        $userId = $this->getCurrentUserId();
        $sessionId = (int) $this->request->getPost('session_id');
        $session = $this->getAuthorizedSession($sessionId, $userId, true);

        if ($session === null) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Unauthorized session.']);
        }

        $db = Database::connect();
        $inquiryId = (int) ($session['inquiry_id'] ?? 0);
        if ($inquiryId > 0) {
            $db->table('inquiries')
                ->where('inquiry_id', $inquiryId)
                ->update([
                    'deal_stage'     => 'rejected',
                    'inquiry_status' => 'rejected',
                    'updated_at'     => date('Y-m-d H:i:s'),
                ]);
        }

        return $this->response->setJSON([
            'status'     => 'success',
            'deal_stage' => 'rejected',
        ]);
    }
}
