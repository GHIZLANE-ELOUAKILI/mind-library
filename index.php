<?php
/**
 * MIND LIBRARY - Index PHP
 * Routeur pour servir les fichiers et l'API
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Servir les fichiers statiques
$files = [
    '.html' => 'text/html; charset=utf-8',
    '.css' => 'text/css; charset=utf-8',
    '.js' => 'application/javascript; charset=utf-8',
    '.json' => 'application/json; charset=utf-8',
    '.png' => 'image/png',
    '.jpg' => 'image/jpeg',
    '.jpeg' => 'image/jpeg',
    '.gif' => 'image/gif',
    '.svg' => 'image/svg+xml',
    '.woff' => 'font/woff',
    '.woff2' => 'font/woff2',
    '.pdf' => 'application/pdf',
];

foreach ($files as $ext => $type) {
    if (str_ends_with($uri, $ext)) {
        $filePath = __DIR__ . $uri;
        if (file_exists($filePath) && is_file($filePath)) {
            header('Content-Type: ' . $type);
            readfile($filePath);
            exit;
        }
    }
}

// API routes
if (str_starts_with($uri, '/api/')) {
    $apiFile = __DIR__ . $uri . '.php';
    $apiFile = str_replace('.php.php', '.php', $apiFile);
    if (file_exists($apiFile)) {
        include $apiFile;
        exit;
    }
}

// Serveur PDF
if (str_starts_with($uri, '/api/serve-pdf.php')) {
    include __DIR__ . '/api/serve-pdf.php';
    exit;
}

// Par défaut, servir index.html
if ($uri === '/' || $uri === '' || $uri === '/index.html') {
    header('Content-Type: text/html; charset=utf-8');
    readfile(__DIR__ . '/MIND-LIBRARY-FINAL (1).html');
    exit;
}

// Fichier non trouvé
http_response_code(404);
echo '404 - Fichier non trouvé';
?>
