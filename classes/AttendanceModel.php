<?php
/**
 * Attendance Model
 */

class AttendanceModel extends Model
{
    public function getAll(): array
    {
        return $this->fetchAll("
            SELECT a.*, m.full_name, m.email, adm.full_name AS admin_name
            FROM attendance a
            JOIN members m ON a.member_id = m.member_id
            LEFT JOIN admins adm ON a.admin_id = adm.admin_id
            ORDER BY a.checkin_time DESC
        ");
    }

    public function getByMember(int $memberId): array
    {
        return $this->fetchAll("
            SELECT * FROM attendance WHERE member_id=? ORDER BY checkin_time DESC
        ", [$memberId]);
    }

    public function getTodayByMember(int $memberId): array|false
    {
        return $this->fetchOne("
            SELECT * FROM attendance
            WHERE member_id=? AND DATE(checkin_time) = CURDATE()
            ORDER BY checkin_time DESC LIMIT 1
        ", [$memberId]);
    }

    public function checkIn(int $memberId, int $adminId): string|false
    {
        // Check if may existing check-in today na walang checkout
        $existing = $this->fetchOne("
            SELECT * FROM attendance
            WHERE member_id = ?
            AND DATE(checkin_time) = CURDATE()
            AND checkout_time IS NULL
            LIMIT 1
        ", [$memberId]);

        if ($existing) {
            return false; // already checked in
        }

        $this->query(
            "INSERT INTO attendance (checkin_time, member_id, admin_id)
            VALUES (NOW(), ?, ?)",
            [$memberId, $adminId]
        );

        return $this->lastInsertId();
    }

    public function checkOut(int $attendanceId): void
    {
        $this->query(
            "UPDATE attendance SET checkout_time=NOW() WHERE attendance_id=?",
            [$attendanceId]
        );
    }

    public function countToday(): int
    {
        $row = $this->fetchOne(
            "SELECT COUNT(*) as cnt FROM attendance WHERE DATE(checkin_time)=CURDATE()"
        );
        return (int)($row['cnt'] ?? 0);
    }

    public function getRecent(int $limit = 10): array
    {
        return $this->fetchAll("
            SELECT a.*, m.full_name
            FROM attendance a
            JOIN members m ON a.member_id = m.member_id
            ORDER BY a.checkin_time DESC
            LIMIT ?
        ", [$limit]);
    }

    // ─── Filtering / reports ────────────────────────────────────────────────

    /** Anchor dates taken from MySQL so they always match NOW()/CURDATE() used on check-in. */
    public function getDateAnchors(): array
    {
        return $this->fetchOne("
            SELECT CURDATE()                                                  AS today,
                   DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY)       AS week_start,
                   DATE_ADD(DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY), INTERVAL 6 DAY) AS week_end,
                   DATE_FORMAT(CURDATE(), '%Y-%m-01')                         AS month_start,
                   LAST_DAY(CURDATE())                                        AS month_end
        ");
    }

    public function getByRange(string $from, string $to): array
    {
        return $this->fetchAll("
            SELECT a.*, m.full_name, m.email, adm.full_name AS admin_name
            FROM attendance a
            JOIN members m ON a.member_id = m.member_id
            LEFT JOIN admins adm ON a.admin_id = adm.admin_id
            WHERE DATE(a.checkin_time) BETWEEN ? AND ?
            ORDER BY a.checkin_time DESC
        ", [$from, $to]);
    }

    /** total_checkins, unique_members (distinct gym members) and still_inside for a date range. */
    public function statsByRange(string $from, string $to): array
    {
        $row = $this->fetchOne("
            SELECT COUNT(*)                                   AS total_checkins,
                   COUNT(DISTINCT member_id)                  AS unique_members,
                   COALESCE(SUM(checkout_time IS NULL), 0)    AS still_inside
            FROM attendance
            WHERE DATE(checkin_time) BETWEEN ? AND ?
        ", [$from, $to]);

        return [
            'total_checkins' => (int)($row['total_checkins'] ?? 0),
            'unique_members' => (int)($row['unique_members'] ?? 0),
            'still_inside'   => (int)($row['still_inside'] ?? 0),
        ];
    }
}
