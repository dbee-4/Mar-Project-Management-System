<?php

class Attendance extends Model
{
    /**
     * Record the user's first login of the day if not already recorded.
     */
    public function recordFirstLogin(array $user): void
    {
        $userId = (int) ($user['id'] ?? 0);
        if ($userId <= 0) {
            return;
        }

        $today = date('Y-m-d');
        $nowTime = date('H:i:s');

        $existing = $this->fetch(
            "SELECT id FROM attendance WHERE user_id = :uid AND attendance_date = :dt LIMIT 1",
            [
                'uid' => $userId,
                'dt' => $today
            ]
        );

        if ($existing) {
            return;
        }

        $this->query(
            "INSERT INTO attendance (user_id, attendance_date, login_time, name, email, status)
             VALUES (:user_id, :attendance_date, :login_time, :name, :email, 'PENDING')",
            [
                'user_id' => $userId,
                'attendance_date' => $today,
                'login_time' => $nowTime,
                'name' => $user['name'] ?? '',
                'email' => $user['email'] ?? ''
            ]
        );
    }

    /**
     * Get all attendance records for Admin review, with optional filters.
     */
    public function getAllForAdmin(?string $status = null, ?string $date = null): array
    {
        $sql = "SELECT a.*, u.role AS user_role, r.name AS reviewer_name
                FROM attendance a
                LEFT JOIN users u ON u.id = a.user_id
                LEFT JOIN users r ON r.id = a.reviewed_by
                WHERE 1=1";
        $params = [];

        if ($status !== null && $status !== '' && in_array($status, ['PENDING', 'APPROVED', 'REJECTED'], true)) {
            $sql .= " AND a.status = :status";
            $params['status'] = $status;
        }

        if ($date !== null && $date !== '') {
            $sql .= " AND a.attendance_date = :dt";
            $params['dt'] = $date;
        }

        $sql .= " ORDER BY a.attendance_date DESC, a.login_time DESC, a.id DESC";

        return $this->fetchAll($sql, $params);
    }

    /**
     * Get attendance records for a specific user.
     */
    public function getByUser(int $userId, int $limit = 30): array
    {
        return $this->fetchAll(
            "SELECT a.*, r.name AS reviewer_name
             FROM attendance a
             LEFT JOIN users r ON r.id = a.reviewed_by
             WHERE a.user_id = :uid
             ORDER BY a.attendance_date DESC, a.id DESC
             LIMIT " . (int) $limit,
            ['uid' => $userId]
        );
    }

    /**
     * Get today's attendance record for a user.
     */
    public function getTodayForUser(int $userId): ?array
    {
        return $this->fetch(
            "SELECT a.*, r.name AS reviewer_name
             FROM attendance a
             LEFT JOIN users r ON r.id = a.reviewed_by
             WHERE a.user_id = :uid AND a.attendance_date = :dt
             LIMIT 1",
            [
                'uid' => $userId,
                'dt' => date('Y-m-d')
            ]
        );
    }

    /**
     * Approve an attendance record.
     */
    public function approve(int $id, int $reviewerId): bool
    {
        $stmt = $this->query(
            "UPDATE attendance
             SET status = 'APPROVED',
                 rejection_reason = NULL,
                 reviewed_by = :reviewer_id,
                 reviewed_at = NOW()
             WHERE id = :id",
            [
                'id' => $id,
                'reviewer_id' => $reviewerId
            ]
        );

        return $stmt->rowCount() > 0;
    }

    /**
     * Reject an attendance record with a mandatory reason.
     */
    public function reject(int $id, int $reviewerId, string $reason): bool
    {
        $stmt = $this->query(
            "UPDATE attendance
             SET status = 'REJECTED',
                 rejection_reason = :reason,
                 reviewed_by = :reviewer_id,
                 reviewed_at = NOW()
             WHERE id = :id",
            [
                'id' => $id,
                'reviewer_id' => $reviewerId,
                'reason' => $reason
            ]
        );

        return $stmt->rowCount() > 0;
    }
}
