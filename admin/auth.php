<?php
// Réserve la page aux administrateurs (type_acces = 1) et fournit les outils communs de l'admin.
require_once __DIR__ . '/../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (($_SESSION['type_acces'] ?? null) != 1) {
    http_response_code(403);
    exit('Accès réservé aux administrateurs.');
}

// Échappe une valeur pour l'afficher dans du HTML.
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Jeton anti-CSRF, un par session.
function csrf_field(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function csrf_check(): void
{
    $expected = $_SESSION['csrf'] ?? '';
    $sent = $_POST['csrf'] ?? '';
    // Jeton vide refusé : sans lui, deux chaînes vides seraient « égales ».
    if ($expected === '' || !is_string($sent) || !hash_equals($expected, $sent)) {
        http_response_code(400);
        exit('Formulaire expiré, rechargez la page.');
    }
}
