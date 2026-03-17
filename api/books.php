<?php
/**
 * MIND LIBRARY - API REST (Version JSON)
 * Gère les livres avec des fichiers JSON
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');

$dataDir = __DIR__ . '/../data';
$booksFile = $dataDir . '/books.json';

// Créer le dossier data s'il n'existe pas
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
}

// Initialiser avec des données par défaut si le fichier n'existe pas
if (!file_exists($booksFile)) {
    $defaultBooks = [
        [
            "id" => 1,
            "title" => "L'Alchimiste",
            "author" => "Paulo Coelho",
            "year" => "1988",
            "category" => "fiction",
            "status" => "reading",
            "emotion" => "moved",
            "description" => "Un jeune berger andalou part à la recherche d'un trésor et découvre sa légende personnelle.",
            "pdf_filename" => "alchimiste.pdf",
            "cover_url" => "",
            "comments" => []
        ],
        [
            "id" => 2,
            "title" => "Le Seigneur des Anneaux",
            "author" => "J.R.R. Tolkien",
            "year" => "1954",
            "category" => "fiction",
            "status" => "reading",
            "emotion" => "inspired",
            "description" => "Une épopée fantastique suivant un hobbit dans sa quête pour détruire un anneau maléfique.",
            "pdf_filename" => "seigneur-anneaux.pdf",
            "cover_url" => "",
            "comments" => []
        ],
        [
            "id" => 3,
            "title" => "1984",
            "author" => "George Orwell",
            "year" => "1949",
            "category" => "fiction",
            "status" => "to-read",
            "emotion" => "disturbed",
            "description" => "Un roman dystopique sur un régime totalitaire cauchemardesque.",
            "pdf_filename" => "1984.pdf",
            "cover_url" => "",
            "comments" => []
        ]
    ];
    file_put_contents($booksFile, json_encode($defaultBooks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// Charger les données
function getBooks() {
    global $booksFile;
    $json = file_get_contents($booksFile);
    return json_decode($json, true) ?: [];
}

// Sauvegarder les données
function saveBooks($books) {
    global $booksFile;
    file_put_contents($booksFile, json_encode($books, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$action = $_GET['action'] ?? 'getBooks';

try {
    // GET - Récupérer tous les livres
    if ($action === 'getBooks') {
        $books = getBooks();
        echo json_encode($books, JSON_UNESCAPED_UNICODE);
    }
    
    // GET - Récupérer un livre spécifique
    elseif ($action === 'getBook') {
        $id = intval($_GET['id'] ?? 0);
        $books = getBooks();
        $book = array_values(array_filter($books, fn($b) => $b['id'] === $id))[0] ?? null;
        
        if ($book) {
            echo json_encode($book, JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Livre non trouvé']);
        }
    }
    
    // POST - Ajouter un nouveau livre
    elseif ($action === 'addBook' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        $books = getBooks();
        
        $newBook = [
            'id' => count($books) > 0 ? max(array_column($books, 'id')) + 1 : 1,
            'title' => $data['title'] ?? '',
            'author' => $data['author'] ?? '',
            'year' => $data['year'] ?? '',
            'category' => $data['category'] ?? '',
            'status' => $data['status'] ?? 'to-read',
            'emotion' => $data['emotion'] ?? '',
            'description' => $data['description'] ?? '',
            'pdf_filename' => $data['pdf_filename'] ?? '',
            'cover_url' => $data['cover_url'] ?? '',
            'comments' => []
        ];
        
        $books[] = $newBook;
        saveBooks($books);
        
        echo json_encode(['id' => $newBook['id'], 'success' => true], JSON_UNESCAPED_UNICODE);
    }
    
    // PUT - Mettre à jour un livre
    elseif ($action === 'updateBook' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        $id = intval($data['id'] ?? 0);
        
        $books = getBooks();
        foreach ($books as &$book) {
            if ($book['id'] === $id) {
                $book['title'] = $data['title'] ?? $book['title'];
                $book['author'] = $data['author'] ?? $book['author'];
                $book['year'] = $data['year'] ?? $book['year'];
                $book['category'] = $data['category'] ?? $book['category'];
                $book['status'] = $data['status'] ?? $book['status'];
                $book['emotion'] = $data['emotion'] ?? $book['emotion'];
                $book['description'] = $data['description'] ?? $book['description'];
                break;
            }
        }
        
        saveBooks($books);
        echo json_encode(['success' => true], JSON_UNESCAPED_UNICODE);
    }
    
    // POST - Ajouter un commentaire
    elseif ($action === 'addComment' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        $bookId = intval($data['book_id'] ?? 0);
        
        $books = getBooks();
        foreach ($books as &$book) {
            if ($book['id'] === $bookId) {
                $comment = [
                    'id' => substr(md5(mt_rand()), 0, 8),
                    'author' => $data['author'] ?? 'Anonyme',
                    'comment_type' => $data['comment_type'] ?? 'note',
                    'text' => $data['text'] ?? '',
                    'date' => date('Y-m-d H:i:s')
                ];
                
                $book['comments'][] = $comment;
                break;
            }
        }
        
        saveBooks($books);
        echo json_encode(['success' => true], JSON_UNESCAPED_UNICODE);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
