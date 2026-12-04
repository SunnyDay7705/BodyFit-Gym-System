<?php
/**
 * Admin Model
 */

class AdminModel extends Model
{
    public function getAll(): array
    {
        return $this->fetchAll("SELECT admin_id, full_name, email, created_at FROM admins ORDER BY created_at DESC");
    }

    public function getById(int $id): array|false
    {
        return $this->fetchOne("SELECT * FROM admins WHERE admin_id=?", [$id]);
    }

    public function getByEmail(string $email): array|false
    {
        return $this->fetchOne("SELECT * FROM admins WHERE email=?", [$email]);
    }

    public function create(array $data): string
    {
        $this->query(
            "INSERT INTO admins (full_name, email, password) VALUES (?,?,?)",
            [$data['full_name'], $data['email'], password_hash($data['password'], PASSWORD_BCRYPT)]
        );
        return $this->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $this->query(
            "UPDATE admins SET full_name=?, email=? WHERE admin_id=?",
            [$data['full_name'], $data['email'], $id]
        );
    }

    public function updatePassword(int $id, string $password): void
    {
        $this->query(
            "UPDATE admins SET password=? WHERE admin_id=?",
            [password_hash($password, PASSWORD_BCRYPT), $id]
        );
    }
}