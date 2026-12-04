<?php
/**
 * Authentication Helpers
 */

function isLoggedIn(): bool
{
    return isset($_SESSION['user']);
}

function isAdmin(): bool
{
    return isset($_SESSION['role']) && $_SESSION['role'] === ROLE_ADMIN;
}

function isMember(): bool
{
    return isset($_SESSION['role']) && $_SESSION['role'] === ROLE_MEMBER;
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function currentUserId(): ?int
{
    return $_SESSION['user_id'] ?? null;
}

function logout(): void
{
    session_destroy();
    header("Location: " . BASE_URL . "index.php?url=auth/login");
    exit();
}