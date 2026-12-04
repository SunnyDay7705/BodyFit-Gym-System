<?php
/**
 * Payment Model
 */

class PaymentModel extends Model
{
    public function getAll(): array
    {
        return $this->fetchAll("
            SELECT py.*, m.full_name, m.email, p.name AS plan_name
            FROM payments py
            JOIN members m ON py.member_id = m.member_id
            JOIN memberships ms ON py.membership_id = ms.membership_id
            JOIN plans p ON ms.plan_id = p.plan_id
            ORDER BY py.payment_date DESC
        ");
    }

    public function getByMember(int $memberId): array
    {
        return $this->fetchAll("
            SELECT py.*, p.name AS plan_name
            FROM payments py
            JOIN memberships ms ON py.membership_id = ms.membership_id
            JOIN plans p ON ms.plan_id = p.plan_id
            WHERE py.member_id = ?
            ORDER BY py.payment_date DESC
        ", [$memberId]);
    }

    public function getById(int $id): array|false
    {
        return $this->fetchOne("SELECT * FROM payments WHERE payment_id=?", [$id]);
    }

    public function create(array $data): string
    {
        $this->query(
            "INSERT INTO payments (membership_id, member_id, amount, payment_date, payment_status, payment_method)
             VALUES (?,?,?,?,?,?)",
            [
                $data['membership_id'],
                $data['member_id'],
                $data['amount'],
                $data['payment_date'] ?? date('Y-m-d'),
                $data['payment_status'] ?? PAYMENT_PAID,
                $data['payment_method'] ?? METHOD_CASH
            ]
        );
        return $this->lastInsertId();
    }

    public function totalRevenue(): float
    {
        $row = $this->fetchOne("SELECT SUM(amount) as total FROM payments WHERE payment_status='paid'");
        return (float)($row['total'] ?? 0);
    }

    public function yearlyRevenue(): float
    {
        $row = $this->fetchOne("
            SELECT SUM(amount) as total FROM payments
            WHERE payment_status='paid'
            AND YEAR(payment_date) = YEAR(CURDATE())
        ");
        return (float)($row['total'] ?? 0);
    }

    public function lastYearRevenue(): float
    {
        $row = $this->fetchOne("
            SELECT SUM(amount) as total FROM payments
            WHERE payment_status='paid'
            AND YEAR(payment_date) = YEAR(CURDATE()) - 1
        ");
        return (float)($row['total'] ?? 0);
    }

    public function currentMonthRevenue(): float
    {
        $row = $this->fetchOne("
            SELECT SUM(amount) as total FROM payments
            WHERE payment_status='paid'
            AND YEAR(payment_date) = YEAR(CURDATE())
            AND MONTH(payment_date) = MONTH(CURDATE())
        ");
        return (float)($row['total'] ?? 0);
    }

    public function lastMonthRevenue(): float
    {
        $row = $this->fetchOne("
            SELECT SUM(amount) as total FROM payments
            WHERE payment_status='paid'
            AND YEAR(payment_date) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH))
            AND MONTH(payment_date) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH))
        ");
        return (float)($row['total'] ?? 0);
    }

    public function monthlyRevenue(): array
    {
        return $this->fetchAll("
            SELECT DATE_FORMAT(payment_date, '%Y-%m') AS month, SUM(amount) AS total
            FROM payments WHERE payment_status='paid'
            GROUP BY month ORDER BY month DESC LIMIT 12
        ");
    }
}