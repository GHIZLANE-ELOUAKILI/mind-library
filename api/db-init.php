<?php
/**
 * MIND LIBRARY - Initialisation Base de Données SQLite
 */

$dbPath = __DIR__ . '/../data/library.db';
$dataDir = __DIR__ . '/../data';

// Créer le dossier data s'il n'existe pas
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
}

try {
    $db = new PDO('sqlite:' . $dbPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Vérifier si la table existe
    $tableExists = $db->query("
        SELECT name FROM sqlite_master 
        WHERE type='table' AND name='books'
    ")->fetch();
    
    if (!$tableExists) {
        // Créer la table des livres
        $db->exec("
            CREATE TABLE books (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                author TEXT,
                year TEXT,
                category TEXT,
                status TEXT DEFAULT 'to-read',
                emotion TEXT,
                description TEXT,
                pdf_filename TEXT,
                cover_url TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        // Créer la table des commentaires
        $db->exec("
            CREATE TABLE comments (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                book_id INTEGER NOT NULL,
                author TEXT,
                comment_type TEXT,
                text TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY(book_id) REFERENCES books(id) ON DELETE CASCADE
            )
        ");
        
        // Insérer des livres d'exemple
        $stmt = $db->prepare("
            INSERT INTO books (title, author, year, category, status, emotion, description, pdf_filename)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $booksData = [
            ["L'Alchimiste", "Paulo Coelho", "1988", "fiction", "reading", "moved", 
             "Un jeune berger andalou part à la recherche d'un trésor et découvre sa légende personnelle.", "alchimiste.pdf"],
            ["Le Seigneur des Anneaux", "J.R.R. Tolkien", "1954", "fiction", "reading", "inspired",
             "Une épopée fantastique suivant un hobbit dans sa quête pour détruire un anneau maléfique.", "seigneur-anneaux.pdf"],
            ["1984", "George Orwell", "1949", "fiction", "to-read", "disturbed",
             "Un roman dystopique sur un régime totalitaire cauchemardesque.", "1984.pdf"],
        ];
        
        foreach ($booksData as $book) {
            $stmt->execute($book);
        }
        
        echo "✅ Base de données initialisée avec succès!\n";
    } else {
        echo "✅ Base de données déjà existante.\n";
    }
    
} catch (Exception $e) {
    die("❌ Erreur: " . $e->getMessage());
}
?>
