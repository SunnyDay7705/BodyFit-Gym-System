<?php
/**
 * Base Controller Class
 */

class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = ROOT . 'views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("View not found: $view");
        }
    }

    protected function redirect(string $path): void
    {
        header("Location: " . BASE_URL . "index.php?url=" . $path);
        exit();
    }

    protected function requireAdmin(): void
    {
        if (!isset($_SESSION['user']) || $_SESSION['role'] !== ROLE_ADMIN) {
            $this->redirect('auth/login');
        }
    }

    protected function requireMember(): void
    {
        if (!isset($_SESSION['user']) || $_SESSION['role'] !== ROLE_MEMBER) {
            $this->redirect('auth/login');
        }
        $this->enforcePasswordChange();
    }

    protected function requireLogin(): void
    {
        if (!isset($_SESSION['user'])) {
            $this->redirect('auth/login');
        }
        $this->enforcePasswordChange();
    }

    /** A member logging in for the first time must set a new password before using the system. */
    protected function enforcePasswordChange(): void
    {
        if (($_SESSION['role'] ?? '') === ROLE_MEMBER && !empty($_SESSION['user']['must_change_password'])) {
            $this->redirect('auth/changePassword');
        }
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function post(string $key, mixed $default = null): mixed
    {
        return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
    }

    protected function get(string $key, mixed $default = null): mixed
    {
        return isset($_GET[$key]) ? trim($_GET[$key]) : $default;
    }

    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function getFlash(): ?array
    {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
}