<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    session_start();
}
require_once __DIR__ . '/../config/database.php';

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function redirect(string $path): never {
    header('Location: ' . $path);
    exit;
}
function require_login(): void {
    if (empty($_SESSION['user_id'])) redirect('../index.php');
}
function require_role(string ...$roles): void {
    require_login();
    if (!in_array($_SESSION['role'] ?? '', $roles, true)) {
        http_response_code(403);
        exit('Access denied. You do not have permission to view this page.');
    }
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
        http_response_code(419);
        exit('Invalid request token. Please go back, refresh, and try again.');
    }
}
function log_action(PDO $pdo, int $userId, string $action): void {
    $stmt = $pdo->prepare('INSERT INTO audit_logs (user_id, action, created_at) VALUES (?, ?, NOW())');
    $stmt->execute([$userId, $action]);
}
function current_user(): array {
    return [
        'id' => (int)($_SESSION['user_id'] ?? 0),
        'name' => $_SESSION['full_name'] ?? '',
        'email' => $_SESSION['email'] ?? '',
        'role' => $_SESSION['role'] ?? '',
    ];
}
function format_date(?string $date): string {
    return $date ? date('M d, Y · H:i', strtotime($date)) : '—';
}
