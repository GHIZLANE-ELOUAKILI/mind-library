<?php
/**
 * MIND LIBRARY - Serveur de PDF
 * Sert les fichiers PDF de manière sécurisée
 */

$filename = $_GET['file'] ?? '';

// Sécurité: éviter les traversées de répertoires
$filename = basename($filename);

if (empty($filename)) {
    http_response_code(400);
    die('Fichier non spécifié');
}

$pdfPath = __DIR__ . '/../pdfs/' . $filename;

// Vérifier que le fichier existe et est un PDF
if (!file_exists($pdfPath) || !is_file($pdfPath) || pathinfo($pdfPath, PATHINFO_EXTENSION) !== 'pdf') {
    http_response_code(404);
    die('Fichier PDF non trouvé');
}

// Servir le PDF
header('Content-Type: application/pdf');
header('Content-Length: ' . filesize($pdfPath));
header('Content-Disposition: inline; filename="' . $filename . '"');
header('Cache-Control: public, max-age=3600');

readfile($pdfPath);
exit;
?>
