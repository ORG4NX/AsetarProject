<?php
// Réserve la page aux administrateurs (type_acces = 1).
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (($_SESSION['type_acces'] ?? null) != 1) {
    http_response_code(403);
    exit('Accès réservé aux administrateurs.');
}
