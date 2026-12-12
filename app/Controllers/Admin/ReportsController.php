<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ReportsModel;
use App\Models\UserModel;
use App\Models\LandListings;
use CodeIgniter\HTTP\ResponseInterface;

class ReportsController extends BaseController
{
    protected $reportModel;
    protected $userModel;
    protected $landListingsModel;

    public function __construct()
    {
        $this->reportModel = new ReportsModel();
        $this->userModel = new UserModel();
        $this->landListingsModel = new LandListings();
    }

    /**
     * List all reports with filtering
     */
    public function listReports(): ResponseInterface|string
    {
        if (! $this->isAdmin()) {
            if ($this->wantsJsonResponse()) {
                return $this->response->setStatusCode(403)->setJSON([
                    'status' => 'error',
                    'message' => 'Unauthorized',
                ]);
            }
            return redirect()->to(base_url('auth'));
        }

        if (! $this->wantsJsonResponse()) {
            $dashboardController = new DashboardController();
            $dashboardController->initController($this->request, $this->response, $this->logger);
            return $dashboardController->index();
        }

        $perPage = (int) ($this->request->getGet('per_page') ?? 10);
        if (! in_array($perPage, [10, 25, 50], true)) {
            $perPage = 10;
        }
        $page = max(1, (int) ($this->request->getGet('page') ?? 1));
        $status = strtolower(trim((string) ($this->request->getGet('status') ?? 'all')));
        $targetType = strtolower(trim((string) ($this->request->getGet('target_type') ?? 'all')));
        $reason = strtolower(trim((string) ($this->request->getGet('reason') ?? 'all')));
        $q = trim((string) ($this->request->getGet('q') ?? ''));

        $db = \Config\Database::connect();
        $counts = $this->computeReportStatusCounts($db);

        $model = new ReportsModel();
        $model->select('reports.*, r_user.first_name AS rep_first, r_user.last_name AS rep_last, t_user.first_name AS tgt_first, t_user.last_name AS tgt_last, l.title AS listing_title, l.barangay AS listing_barangay')
            ->join('users r_user', 'r_user.user_id = reports.reporter_user_id', 'left')
            ->join('users t_user', 't_user.user_id = reports.reported_user_id', 'left')
            ->join('land_listings l', 'l.listing_id = reports.listing_id', 'left');

        if (in_array($status, ['pending', 'reviewed', 'action_taken', 'dismissed'], true)) {
            $model->where('reports.status', $status);
        }

        if (in_array($targetType, ['listing', 'message', 'user'], true)) {
            $model->where('reports.report_type', $targetType);
        }

        if ($reason !== '' && $reason !== 'all') {
            $model->where('reports.reason', $reason);
        }

        if ($q !== '') {
            $model->groupStart();
            if (ctype_digit($q)) {
                $model->where('reports.report_id', (int) $q)
                    ->orLike('l.title', $q);
            } else {
                $model->like('l.title', $q)
                    ->orLike('reports.description', $q)
                    ->orLike('r_user.first_name', $q)
                    ->orLike('r_user.last_name', $q)
                    ->orLike('t_user.first_name', $q)
                    ->orLike('t_user.last_name', $q);
            }
            $model->groupEnd();
        }

        $model->orderBy('reports.report_id', 'DESC');
        $rows = $model->paginate($perPage, 'reports', $page);
        $pager = $model->pager;
        $total = (int) $pager->getTotal('reports');
        $totalPages = max(1, (int) $pager->getPageCount('reports'));
        $currentPage = min(max(1, (int) $pager->getCurrentPage('reports')), $totalPages);
        $from = $total === 0 ? 0 : (($currentPage - 1) * $perPage) + 1;
        $to = $total === 0 ? 0 : min($currentPage * $perPage, $total);

        $formatted = array_map(fn(array $r): array => $this->formatReportRow($r), $rows);

        return $this->response->setJSON([
            'status' => 'success',
            'reports' => $formatted,
            'counts' => $counts,
            'pagination' => [
                'page' => $currentPage,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => $totalPages,
                'from' => $from,
                'to' => $to,
            ],
        ]);
    }

    public function show(int $reportId = 0): ResponseInterface
    {
        if (! $this->isAdmin()) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
        }

        $db = \Config\Database::connect();
        $row = $db->table('reports r')
            ->select('r.*, r_user.first_name AS rep_first, r_user.last_name AS rep_last, r_user.id_verification_status AS rep_kyc, t_user.first_name AS tgt_first, t_user.last_name AS tgt_last, t_user.id_verification_status AS tgt_kyc, t_user.created_at AS tgt_created_at, l.title AS listing_title, l.barangay AS listing_barangay, l.city AS listing_city')
            ->join('users r_user', 'r_user.user_id = r.reporter_user_id', 'left')
            ->join('users t_user', 't_user.user_id = r.reported_user_id', 'left')
            ->join('land_listings l', 'l.listing_id = r.listing_id', 'left')
            ->where('r.report_id', $reportId)
            ->get()
            ->getRowArray();

        if (! is_array($row)) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Report not found']);
        }

        $base = $this->formatReportRow($row);
        $listingCover = base_url('default1.png');
        if (! empty($row['listing_id'])) {
            $img = $db->table('listing_images')
                ->where('listing_id', (int) $row['listing_id'])
                ->orderBy('is_primary', 'DESC')
                ->orderBy('image_id', 'ASC')
                ->get()
                ->getRowArray();
            if ($img && ! empty($img['image_path'])) {
                $p = trim((string) $img['image_path']);
                $listingCover = preg_match('#^(?:https?:)?//#i', $p) === 1 ? $p : base_url(ltrim(str_replace('\\', '/', $p), '/'));
            }
        }

        $evidencePath = trim((string) ($row['evidence_path'] ?? ''));
        $evidenceUrl = '';
        if ($evidencePath !== '') {
            $evidenceUrl = preg_match('#^(?:https?:)?//#i', $evidencePath) === 1
                ? $evidencePath
                : base_url(ltrim(str_replace('\\', '/', $evidencePath), '/'));
        }

        $priorViolations = 0;
        if (! empty($row['reported_user_id'])) {
            $priorViolations = (int) $db->table('reports')
                ->where('reported_user_id', (int) $row['reported_user_id'])
                ->whereIn('status', ['action_taken', 'suspended'])
                ->where('report_id !=', $reportId)
                ->countAllResults();
        }

        $accountAge = 'N/A';
        if (! empty($row['tgt_created_at'])) {
            $created = new \DateTime((string) $row['tgt_created_at']);
            $diff = $created->diff(new \DateTime());
            $accountAge = $diff->y > 0
                ? $diff->y . ' yr' . ($diff->y > 1 ? 's' : '')
                : ($diff->m > 0 ? $diff->m . ' month' . ($diff->m > 1 ? 's' : '') : max(1, $diff->d) . ' days');
        }

        $messageTranscript = null;
        if (! empty($row['message_id'])) {
            $msg = $db->table('messages')
                ->where('message_id', (int) $row['message_id'])
                ->get()
                ->getRowArray();
            if ($msg) {
                $messageTranscript = (string) ($msg['message_text'] ?? $msg['content'] ?? '');
            }
        }

        return $this->response->setJSON([
            'status' => 'success',
            'report' => array_merge($base, [
                'complaint_details' => trim((string) ($row['description'] ?? '')) ?: 'No additional complaint details provided.',
                'created_full_label' => ! empty($row['created_at']) ? date('M d, Y, h:i A', strtotime((string) $row['created_at'])) : 'N/A',
                'reporter_id' => (int) ($row['reporter_user_id'] ?? 0),
                'reporter_verified' => strtolower((string) ($row['rep_kyc'] ?? 'verified')) === 'verified',
                'reported_user_id' => (int) ($row['reported_user_id'] ?? 0),
                'reported_user_verified' => strtolower((string) ($row['tgt_kyc'] ?? 'verified')) === 'verified',
                'prior_violations_count' => $priorViolations,
                'account_age' => $accountAge,
                'listing_id' => ! empty($row['listing_id']) ? (int) $row['listing_id'] : null,
                'listing_title' => trim((string) ($row['listing_title'] ?? '')) ?: null,
                'barangay' => trim((string) ($row['listing_barangay'] ?? 'Balaytigue')),
                'municipality' => 'Nasugbu',
                'listing_cover_photo' => $listingCover,
                'evidence_url' => $evidenceUrl !== '' ? $evidenceUrl : $listingCover,
                'has_buyer_evidence' => $evidenceUrl !== '',
                'message_transcript' => $messageTranscript,
                'admin_notes' => trim((string) ($row['admin_notes'] ?? '')),
            ]),
        ]);
    }

    public function resolve(int $reportId = 0): ResponseInterface
    {
        if (! $this->isAdmin()) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
        }

        $report = $this->reportModel->find($reportId);
        if (! is_array($report)) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Report not found']);
        }

        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $action = strtolower(trim((string) ($payload['resolution_action'] ?? 'dismiss_report')));
        $notes = trim((string) ($payload['resolution_notes'] ?? ''));
        $notifySeller = ! isset($payload['notify_seller']) || filter_var($payload['notify_seller'], FILTER_VALIDATE_BOOLEAN);

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $newReportStatus = match ($action) {
                'suspend_listing', 'issue_warning', 'suspend_account' => 'action_taken',
                'dismiss_report' => 'dismissed',
                default => 'reviewed',
            };

            $this->reportModel->update($reportId, [
                'status' => $newReportStatus,
                'admin_notes' => $notes !== '' ? substr($notes, 0, 5000) : null,
                'reviewed_by' => $this->getCurrentUserId(),
                'reviewed_at' => date('Y-m-d H:i:s'),
            ]);

            $listingId = (int) ($report['listing_id'] ?? 0);
            $reportedUserId = (int) ($report['reported_user_id'] ?? 0);

            if ($action === 'suspend_listing' && $listingId > 0) {
                $this->landListingsModel->update($listingId, [
                    'is_verified_listing' => 'suspended',
                    'listing_status' => 'closed',
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            } elseif ($action === 'issue_warning' && $listingId > 0) {
                $this->landListingsModel->update($listingId, [
                    'is_verified_listing' => 'pending',
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            } elseif ($action === 'suspend_account' && $reportedUserId > 0) {
                $targetUser = $this->userModel->find($reportedUserId);
                if ($targetUser && strtolower((string) ($targetUser['roles'] ?? '')) !== 'admin') {
                    $this->userModel->update($reportedUserId, ['is_active' => 0]);
                }
                if ($listingId > 0) {
                    $this->landListingsModel->update($listingId, [
                        'is_verified_listing' => 'suspended',
                        'listing_status' => 'closed',
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
                }
            }

            if ($notifySeller && $reportedUserId > 0 && $db->tableExists('notifications') && $action !== 'dismiss_report') {
                $db->table('notifications')->insert([
                    'user_id' => $reportedUserId,
                    'listing_id' => $listingId > 0 ? $listingId : null,
                    'type' => 'moderation_notice',
                    'title' => 'Admin Moderation Notice (Report #' . $reportId . ')',
                    'message' => $notes !== '' ? $notes : 'Action taken on your account/listing following Report #' . $reportId . '.',
                    'is_read' => 0,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaction failed while resolving report.');
            }
            $db->transCommit();

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Report resolved successfully.',
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => $e->getMessage(),
            ]);
        }
    }

    private function computeReportStatusCounts($db): array
    {
        $rows = $db->table('reports')->select('status')->get()->getResultArray();
        $counts = ['all' => count($rows), 'pending' => 0, 'reviewed' => 0, 'action_taken' => 0, 'dismissed' => 0];
        foreach ($rows as $r) {
            $s = strtolower((string) ($r['status'] ?? 'pending'));
            if (isset($counts[$s])) {
                $counts[$s]++;
            } elseif ($s === 'suspended') {
                $counts['action_taken']++;
            }
        }
        return $counts;
    }

    private function formatReportRow(array $row): array
    {
        $reasonRaw = strtolower(trim((string) ($row['reason'] ?? 'other')));
        [$formattedReason, $reasonTone] = match ($reasonRaw) {
            'misleading_photos' => ['Misleading Photos', 'amber'],
            'incorrect_location' => ['Incorrect Location', 'blue'],
            'spam' => ['Spam / Fake Agent', 'purple'],
            'inappropriate_message' => ['Inappropriate Message', 'rose'],
            default => [ucwords(str_replace('_', ' ', $reasonRaw)) ?: 'Other Issue', 'gray'],
        };

        $statusRaw = strtolower(trim((string) ($row['status'] ?? 'pending')));
        [$statusKey, $statusLabel] = match ($statusRaw) {
            'reviewed' => ['reviewed', 'Reviewed'],
            'action_taken', 'suspended' => ['action_taken', 'Action Taken'],
            'dismissed' => ['dismissed', 'Dismissed'],
            default => ['pending', 'Pending Review'],
        };

        $reportType = strtolower(trim((string) ($row['report_type'] ?? 'listing')));
        $targetTitle = $reportType === 'listing'
            ? (trim((string) ($row['listing_title'] ?? '')) ?: ('Listing #' . (int) ($row['listing_id'] ?? 0)))
            : ($reportType === 'message'
                ? ('Chat Thread #' . (int) ($row['session_id'] ?? $row['message_id'] ?? $row['report_id'] ?? 0))
                : ('User Account #' . (int) ($row['reported_user_id'] ?? 0)));

        $desc = trim((string) ($row['description'] ?? ''));
        $snippet = mb_strlen($desc) > 64 ? mb_substr($desc, 0, 61) . '...' : ($desc !== '' ? $desc : 'Flagged for admin review');

        $repName = trim((string) (($row['rep_first'] ?? '') . ' ' . ($row['rep_last'] ?? ''))) ?: 'Buyer';
        $tgtName = trim((string) (($row['tgt_first'] ?? '') . ' ' . ($row['tgt_last'] ?? ''))) ?: 'Seller';

        return [
            'report_id' => (int) ($row['report_id'] ?? 0),
            'report_type' => $reportType,
            'target_title' => $targetTitle,
            'target_snippet' => $snippet,
            'reason_raw' => $reasonRaw,
            'formatted_reason' => $formattedReason,
            'reason_tone' => $reasonTone,
            'reported_by_name' => $repName,
            'reported_against_name' => $tgtName,
            'status_key' => $statusKey,
            'status_label' => $statusLabel,
            'date_label' => ! empty($row['created_at']) ? date('M d, Y', strtotime((string) $row['created_at'])) : 'N/A',
        ];
    }

    private function wantsJsonResponse(): bool
    {
        return $this->request->isAJAX() || str_contains(strtolower($this->request->getHeaderLine('Accept')), 'application/json');
    }

    /**
     * Get report details
     */
    public function getReportDetail(int $reportId): ResponseInterface
    {
        // Check admin authorization
        if (!$this->isAdmin()) {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized'
            ]);
        }

        $report = $this->reportModel->getReportDetail($reportId);

        if (!$report) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'status' => 'error',
                'message' => 'Report not found'
            ]);
        }

        $report = $this->enrichReportDetail($report);

        return $this->response->setJSON([
            'success' => true,
            'status' => 'success',
            'data'   => $report,
            'report' => $report
        ]);
    }

    /**
     * Update report status and add admin notes
     */
    public function updateReportStatus(int $reportId): ResponseInterface
    {
        // Check admin authorization
        if (!$this->isAdmin()) {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized'
            ]);
        }

        // Check report exists
        $report = $this->reportModel->find($reportId);
        if (!$report) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Report not found'
            ]);
        }

        // Get request data
        $status = $this->request->getPost('status');
        $adminNotes = $this->request->getPost('admin_notes');

        // Validate status
        $validStatuses = ['pending', 'reviewed', 'dismissed', 'action_taken', 'suspended'];
        if (!in_array($status, $validStatuses)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'Invalid status'
            ]);
        }

        // Update report
        $updateData = [
            'status'      => $status,
            'admin_notes' => $adminNotes ? substr($adminNotes, 0, 5000) : null,
            'reviewed_by' => $this->getCurrentUserId(),
            'reviewed_at' => date('Y-m-d H:i:s'),
        ];

        if (!$this->reportModel->update($reportId, $updateData)) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to update report'
            ]);
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Report updated successfully'
        ]);
    }

    /**
     * Suspend report and related targets (user and/or listing)
     */
    public function suspendReportAndTargets(int $reportId): ResponseInterface
    {
        // Check admin authorization
        if (!$this->isAdmin()) {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized'
            ]);
        }

        // Check report exists
        $report = $this->reportModel->find($reportId);
        if (!$report) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Report not found'
            ]);
        }

        $adminNotes = $this->request->getPost('admin_notes');

        // Update report status to suspended
        $updateData = [
            'status'      => 'suspended',
            'admin_notes' => $adminNotes ? substr($adminNotes, 0, 5000) : null,
            'reviewed_by' => $this->getCurrentUserId(),
            'reviewed_at' => date('Y-m-d H:i:s'),
        ];

        if (!$this->reportModel->update($reportId, $updateData)) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to update report'
            ]);
        }

        // Suspend the reported user (if exists)
        if (!empty($report['reported_user_id'])) {
            $this->userModel->update($report['reported_user_id'], ['is_active' => 0]);
        }

        // If listing report, suspend the listing verification state
        if ($report['report_type'] === 'listing' && !empty($report['listing_id'])) {
            $this->landListingsModel->update($report['listing_id'], [
                'is_verified_listing' => 'suspended',
                'listing_status' => 'closed',
            ]);
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Report suspended and targets have been suspended'
        ]);
    }

    /**
     * Get report statistics
     */
    public function getStatistics(): ResponseInterface
    {
        // Check admin authorization
        if (!$this->isAdmin()) {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized'
            ]);
        }

        $db = \Config\Database::connect();

        $stats = [
            'total_pending'        => $this->reportModel->where('status', 'pending')->countAllResults(),
            'total_reviewed'       => $this->reportModel->where('status', 'reviewed')->countAllResults(),
            'total_dismissed'      => $this->reportModel->where('status', 'dismissed')->countAllResults(),
            'total_action_taken'   => $this->reportModel->where('status', 'action_taken')->countAllResults(),
            'total_suspended'      => $this->reportModel->where('status', 'suspended')->countAllResults(),
            'listing_reports'      => $this->reportModel->where('report_type', 'listing')->countAllResults(),
            'message_reports'      => $this->reportModel->where('report_type', 'message')->countAllResults(),
            'pending_by_reason'    => $db->table('reports')
                ->select(['reason', 'COUNT(*) as count'])
                ->where('status', 'pending')
                ->groupBy('reason')
                ->get()
                ->getResultArray(),
        ];

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $stats
        ]);
    }

    /**
     * Normalize a report detail payload for admin views.
     */
    protected function enrichReportDetail(array $report): array
    {
        $reporterName = trim((string) ($report['reporter_first_name'] ?? '') . ' ' . (string) ($report['reporter_last_name'] ?? ''));
        if ($reporterName === '') {
            $reporterName = 'Unknown User';
        }

        $reportedName = trim((string) ($report['reported_first_name'] ?? '') . ' ' . (string) ($report['reported_last_name'] ?? ''));
        $targetName = $reportedName;

        if (($report['report_type'] ?? '') === 'listing') {
            $targetName = trim((string) ($report['listing_title'] ?? ''));
            if ($targetName === '' && $reportedName !== '') {
                $targetName = $reportedName;
            }
        } elseif (($report['report_type'] ?? '') === 'message') {
            $targetName = $reportedName !== '' ? $reportedName : 'Message #' . (string) ($report['message_id'] ?? '');
        }

        if ($targetName === '') {
            $targetName = 'Unknown Target';
        }

        $report['reported_by_name'] = $reporterName;
        $report['reported_against_name'] = $targetName;
        $report['subject'] = $this->formatReportSubject($report);

        return $report;
    }

    /**
     * Build a human-readable report subject from the stored fields.
     */
    protected function formatReportSubject(array $report): string
    {
        $type = ucfirst((string) ($report['report_type'] ?? 'Report'));
        $reason = trim((string) ($report['reason'] ?? ''));
        $otherReason = trim((string) ($report['other_reason'] ?? ''));

        if ($reason === 'Other' && $otherReason !== '') {
            $reason = $otherReason;
        }

        return trim($type . ($reason !== '' ? ': ' . $reason : ' Report'));
    }

    /**
     * Check if current user is admin
     */
    protected function isAdmin(): bool
    {
        $userId = $this->getCurrentUserId();
        if ($userId <= 0) {
            return false;
        }

        $user = $this->userModel->find($userId);
        return $user && isset($user['roles']) && strpos($user['roles'], 'admin') !== false;
    }
}
