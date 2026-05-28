<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function projectBasePath(): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $modules = ['customers', 'products', 'categories', 'suppliers', 'inventory', 'orders', 'order_items', 'payments'];
    foreach ($modules as $module) {
        $suffix = '/' . $module . '/';
        if (str_contains($script, $suffix)) {
            return dirname($script, 2);
        }
    }
    return rtrim(dirname($script), '/');
}

function isLoggedIn(): bool
{
    return !empty($_SESSION['user_id']);
}

function currentUser(): ?array
{
    if (!isLoggedIn()) {
        return null;
    }
    return [
        'user_id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'] ?? '',
        'full_name' => $_SESSION['full_name'] ?? '',
    ];
}

function loginUrl(?string $redirect = null): string
{
    $url = projectBasePath() . '/login.php';
    if ($redirect !== null && $redirect !== '') {
        $url .= '?redirect=' . urlencode($redirect);
    }
    return $url;
}

function requireLogin(): void
{
    if (isLoggedIn()) {
        return;
    }

    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
        && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    $acceptsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

    if ($isAjax || $acceptsJson) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Please log in to continue.']);
        exit;
    }

    $redirect = $_SERVER['REQUEST_URI'] ?? (projectBasePath() . '/index.php');
    header('Location: ' . loginUrl($redirect));
    exit;
}

function safeRedirect(string $target): string
{
    $base = projectBasePath();
    if ($target === '' || (!str_starts_with($target, $base . '/') && $target !== $base && $target !== $base . '/')) {
        return $base . '/index.php';
    }
    return $target;
}
