<?php
/**
 * Plan Model
 */

class PlanModel extends Model
{
    public function getAll(): array
    {
        return $this->fetchAll("SELECT * FROM plans ORDER BY price ASC");
    }

    public function getById(int $id): array|false
    {
        return $this->fetchOne("SELECT * FROM plans WHERE plan_id=?", [$id]);
    }

    public function create(array $data): string
    {
        $this->query(
            "INSERT INTO plans (name, price, duration_days, description) VALUES (?,?,?,?)",
            [$data['name'], $data['price'], $data['duration_days'], $data['description']]
        );
        return $this->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $this->query(
            "UPDATE plans SET name=?, price=?, duration_days=?, description=? WHERE plan_id=?",
            [$data['name'], $data['price'], $data['duration_days'], $data['description'], $id]
        );
    }

    public function delete(int $id): void
    {
        $this->query("DELETE FROM plans WHERE plan_id=?", [$id]);
    }
    public function isInUse(int $id): bool
{
    $row = $this->fetchOne(
        "SELECT COUNT(*) as cnt FROM memberships WHERE plan_id = ?",
        [$id]
    );
    return (int)($row['cnt'] ?? 0) > 0;
}
}