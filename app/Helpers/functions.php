<?php
function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}
function now(): string {
    return date('Y-m-d H:i:s');
}
function query(array $overrides = []): string {
    $params = array_merge($_GET, $overrides);
    return http_build_query(array_filter($params, fn($v) => $v !== null && $v !== ''));
}
function page_title(string $suffix): string {
    return 'Event Borrowing - ' . $suffix;
}
