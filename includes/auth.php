<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function logout_all_roles(): void
{
    unset(
        $_SESSION['role'],
        $_SESSION['user_name'],
        $_SESSION['user_identifier'],
        $_SESSION['user_email']
    );
}

function login_user(string $role, array $user): void
{
    logout_all_roles();

    $_SESSION['role'] = $role;
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_identifier'] = $role === 'admin' ? (string) $user['id'] : (string) ($user['reg_no'] ?? $user['lecturer_id'] ?? '');
    $_SESSION['user_email'] = $user['email'] ?? '';
}

function current_role(): ?string
{
    return $_SESSION['role'] ?? null;
}

function current_user_name(): string
{
    return $_SESSION['user_name'] ?? 'Library User';
}

function current_user_identifier(): ?string
{
    return $_SESSION['user_identifier'] ?? null;
}

function is_logged_in(?string $role = null): bool
{
    if (!isset($_SESSION['role'], $_SESSION['user_identifier'])) {
        return false;
    }

    if ($role === null) {
        return true;
    }

    return $_SESSION['role'] === $role;
}

function require_role(string $role): void
{
    if (!is_logged_in($role)) {
        set_flash('warning', 'Please log in to continue.');
        redirect($role . '/login.php');
    }
}

function redirect_authenticated_user(?string $role = null): void
{
    if ($role !== null) {
        if (is_logged_in($role)) {
            redirect(dashboard_path_for_role($role));
        }

        return;
    }

    if (is_logged_in()) {
        redirect(dashboard_path_for_role(current_role()));
    }
}
