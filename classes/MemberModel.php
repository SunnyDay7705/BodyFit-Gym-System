<?php
/**
 * Member Model
 */

class MemberModel extends Model
{
    private static bool $schemaChecked = false;

    public function __construct()
    {
        parent::__construct();
        $this->ensureSchema();
    }

    /**
     * Makes sure the `must_change_password` column exists (first-login password change).
     * If your DB user cannot ALTER tables, run migration_must_change_password.sql manually.
     */
    private function ensureSchema(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;
        try {
            $col = $this->fetchOne("SHOW COLUMNS FROM members LIKE 'must_change_password'");
            if (!$col) {
                $this->db->exec("ALTER TABLE members ADD COLUMN must_change_password TINYINT(1) NOT NULL DEFAULT 0 AFTER status");
            }
        } catch (Throwable $e) {
            // ignore – see migration_must_change_password.sql
        }
    }

    public function getAll(): array
    {
        return $this->fetchAll("SELECT * FROM members ORDER BY created_at DESC");
    }

    public function getById(int $id): array|false
    {
        return $this->fetchOne("SELECT * FROM members WHERE member_id = ?", [$id]);
    }

    public function getByEmail(string $email): array|false
    {
        return $this->fetchOne("SELECT * FROM members WHERE email = ?", [$email]);
    }

    public function create(array $data): string
    {
        $this->query(
            "INSERT INTO members (full_name, email, password, status, must_change_password) VALUES (?, ?, ?, ?, ?)",
            [
                $data['full_name'],
                $data['email'],
                password_hash($data['password'], PASSWORD_BCRYPT),
                $data['status'] ?? STATUS_ACTIVE,
                !empty($data['must_change_password']) ? 1 : 0,
            ]
        );
        return $this->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $this->query(
            "UPDATE members SET full_name=?, email=?, status=? WHERE member_id=?",
            [$data['full_name'], $data['email'], $data['status'], $id]
        );
    }

    public function updatePassword(int $id, string $password): void
    {
        $this->query(
            "UPDATE members SET password=?, must_change_password=0 WHERE member_id=?",
            [password_hash($password, PASSWORD_BCRYPT), $id]
        );
    }

    public function delete(int $id): void
    {
        $this->query("DELETE FROM members WHERE member_id=?", [$id]);
    }

    public function countByStatus(string $status): int
    {
        $row = $this->fetchOne("SELECT COUNT(*) as cnt FROM members WHERE status=?", [$status]);
        return (int)($row['cnt'] ?? 0);
    }

    public function countAll(): int
    {
        $row = $this->fetchOne("SELECT COUNT(*) as cnt FROM members");
        return (int)($row['cnt'] ?? 0);
    }
}