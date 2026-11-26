<?php

class AttendanceController extends Controller
{
    /**
     * Admin-only Attendance List page.
     */
    public function index(): void
    {
        requireRole('ADMIN');

        $status = trim($_GET['status'] ?? '');
        $date = trim($_GET['date'] ?? '');

        $records = (new Attendance())->getAllForAdmin($status, $date);

        $this->view('attendance/index', [
            'pageTitle' => 'Attendance List',
            'records' => $records,
            'filterStatus' => $status,
            'filterDate' => $date
        ]);
    }

    /**
     * Current user's own Attendance History (shows approval / rejection reason).
     */
    public function myAttendance(): void
    {
        requireLogin();

        $records = (new Attendance())->getByUser((int) currentUserId(), 60);

        $this->view('attendance/my', [
            'pageTitle' => 'My Attendance',
            'records' => $records
        ]);
    }

    /**
     * Admin approves an attendance record.
     */
    public function approve(): void
    {
        requireRole('ADMIN');

        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            Session::flash('error', 'Invalid attendance record.');
            redirectTo('attendance');
        }

        (new Attendance())->approve($id, (int) currentUserId());
        Session::flash('success', 'Attendance approved successfully.');
        redirectTo('attendance');
    }

    /**
     * Admin rejects an attendance record with a reason.
     */
    public function reject(): void
    {
        requireRole('ADMIN');

        $id = (int) ($_POST['id'] ?? 0);
        $reason = trim($_POST['rejection_reason'] ?? '');

        if ($id <= 0) {
            Session::flash('error', 'Invalid attendance record.');
            redirectTo('attendance');
        }

        if ($reason === '') {
            Session::flash('error', 'Please enter a reason for rejecting attendance.');
            redirectTo('attendance');
        }

        (new Attendance())->reject($id, (int) currentUserId(), $reason);
        Session::flash('success', 'Attendance rejected and reason recorded.');
        redirectTo('attendance');
    }

    /**
     * Admin bulk-approves or bulk-rejects selected attendance records.
     */
    public function bulkAction(): void
    {
        requireRole('ADMIN');

        $ids = array_values(array_unique(array_filter(array_map('intval', $_POST['ids'] ?? []))));
        $action = strtoupper(trim($_POST['bulk_action'] ?? ''));
        $reason = trim($_POST['rejection_reason'] ?? '');

        if (empty($ids)) {
            Session::flash('error', 'Please select at least one attendance record.');
            redirectTo('attendance');
        }

        if (!in_array($action, ['APPROVE', 'REJECT'], true)) {
            Session::flash('error', 'Invalid bulk action.');
            redirectTo('attendance');
        }

        if ($action === 'REJECT' && $reason === '') {
            Session::flash('error', 'Please enter a reason for rejecting selected attendance records.');
            redirectTo('attendance');
        }

        $model = new Attendance();
        $reviewerId = (int) currentUserId();
        $count = 0;

        foreach ($ids as $id) {
            if ($action === 'APPROVE') {
                $model->approve($id, $reviewerId);
            } else {
                $model->reject($id, $reviewerId, $reason);
            }
            $count++;
        }

        Session::flash('success', $count . ' attendance record(s) ' . ($action === 'APPROVE' ? 'approved' : 'rejected') . '.');
        redirectTo('attendance');
    }
}
