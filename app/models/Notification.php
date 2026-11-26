<?php

class Notification extends Model
{
    /**
     * Create a notification for a user.
     */
    public function create(int $userId, string $title, string $message, ?string $link = null): string
    {
        $this->query(
            "INSERT INTO notifications (user_id, title, message, link)
             VALUES (:user_id, :title, :message, :link)",
            [
                'user_id' => $userId,
                'title' => $title,
                'message' => $message,
                'link' => $link
            ]
        );

        return $this->lastInsertId();
    }

    /**
     * Get recent notifications for a user.
     */
    public function getForUser(int $userId, int $limit = 15): array
    {
        return $this->fetchAll(
            "SELECT *
             FROM notifications
             WHERE user_id = :uid
             ORDER BY is_read ASC, created_at DESC, id DESC
             LIMIT " . (int) $limit,
            ['uid' => $userId]
        );
    }

    /**
     * Count unread notifications for a user.
     */
    public function getUnreadCount(int $userId): int
    {
        return (int) ($this->fetch(
            "SELECT COUNT(*) AS cnt FROM notifications WHERE user_id = :uid AND is_read = 0",
            ['uid' => $userId]
        )['cnt'] ?? 0);
    }

    /**
     * Mark a single notification as read for the user.
     */
    public function markRead(int $id, int $userId): bool
    {
        $stmt = $this->query(
            "UPDATE notifications SET is_read = 1 WHERE id = :id AND user_id = :uid",
            ['id' => $id, 'uid' => $userId]
        );

        return $stmt->rowCount() > 0;
    }

    /**
     * Mark all notifications as read for the user.
     */
    public function markAllRead(int $userId): bool
    {
        $stmt = $this->query(
            "UPDATE notifications SET is_read = 1 WHERE user_id = :uid AND is_read = 0",
            ['uid' => $userId]
        );

        return $stmt->rowCount() >= 0;
    }
}
