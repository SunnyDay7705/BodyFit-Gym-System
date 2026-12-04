<?php
/**
 * Membership Model
 */

class MembershipModel extends Model
{
    public function getAll(): array
    {
        return $this->fetchAll("
            SELECT ms.*, m.full_name, m.email, p.name AS plan_name, p.price,
                   a.full_name AS admin_name
            FROM memberships ms
            JOIN members m ON ms.member_id = m.member_id
            JOIN plans p ON ms.plan_id = p.plan_id
            LEFT JOIN admins a ON ms.admin_id = a.admin_id
            ORDER BY ms.created_at DESC
        ");
    }

    public function getByMember(int $memberId): array
    {
        return $this->fetchAll("
            SELECT ms.*, p.name AS plan_name, p.price, p.duration_days
            FROM memberships ms
            JOIN plans p ON ms.plan_id = p.plan_id
            WHERE ms.member_id = ?
            ORDER BY ms.created_at DESC
        ", [$memberId]);
    }

    public function getActiveMembership(int $memberId): array|false
    {
        return $this->fetchOne("
            SELECT ms.*, p.name AS plan_name, p.price, p.duration_days
            FROM memberships ms
            JOIN plans p ON ms.plan_id = p.plan_id
            WHERE ms.member_id = ? AND ms.status = 'active'
            ORDER BY ms.created_at DESC
            LIMIT 1
        ", [$memberId]);
    }

    public function getById(int $id): array|false
    {
        return $this->fetchOne("
            SELECT ms.*, m.full_name, m.email, p.name AS plan_name
            FROM memberships ms
            JOIN members m ON ms.member_id = m.member_id
            JOIN plans p ON ms.plan_id = p.plan_id
            WHERE ms.membership_id = ?
        ", [$id]);
    }

    public function create(array $data): string
    {
        $this->query(
            "INSERT INTO memberships (plan_id, member_id, admin_id, start_date, expiry_date, end_date, status)
             VALUES (?,?,?,?,?,?,?)",
            [
                $data['plan_id'],
                $data['member_id'],
                $data['admin_id'],
                $data['start_date'],
                $data['expiry_date'],
                $data['end_date'] ?? $data['expiry_date'],
                $data['status'] ?? STATUS_ACTIVE
            ]
        );
        return $this->lastInsertId();
    }

    public function updateStatus(int $id, string $status): void
    {
        $this->query("UPDATE memberships SET status=? WHERE membership_id=?", [$status, $id]);
    }

    public function autoExpire(): void
    {
        $this->query(
            "UPDATE memberships SET status='expired' WHERE expiry_date < CURDATE() AND status='active'"
        );
    }

    public function countByStatus(string $status): int
    {
        $row = $this->fetchOne("SELECT COUNT(*) as cnt FROM memberships WHERE status=?", [$status]);
        return (int)($row['cnt'] ?? 0);
    }

    public function getExpiringWithinDays(int $days): array
    {
        return $this->fetchAll("
            SELECT ms.*, m.full_name, m.email, p.name AS plan_name
            FROM memberships ms
            JOIN members m ON ms.member_id = m.member_id
            JOIN plans p ON ms.plan_id = p.plan_id
            WHERE ms.status = 'active'
              AND ms.expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
            ORDER BY ms.expiry_date ASC
        ", [$days]);
    }
}