<?php
/**
 * Enregistre l'image envoyée dans images/ sous un nom aléatoire.
 * Le type est lu dans le contenu du fichier, pas dans son nom.
 * Retourne [nom_du_fichier, null] ou [null, message d'erreur].
 */
function save_uploaded_image(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return [null, "Il y a eu une erreur lors de l'upload"];
    }
    if ($file['size'] > 500000) {
        return [null, "Le fichier ne doit pas depasser les 500KB"];
    }
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];
    $info = @getimagesize($file['tmp_name']);
    $mime = $info['mime'] ?? '';
    if (!isset($types[$mime])) {
        return [null, "Les fichiers autorises sont: .jpg, .jpeg, .png, .gif"];
    }
    $name = bin2hex(random_bytes(8)) . '.' . $types[$mime];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../images/' . $name)) {
        return [null, "Il y a eu une erreur lors de l'upload"];
    }
    return [$name, null];
}
