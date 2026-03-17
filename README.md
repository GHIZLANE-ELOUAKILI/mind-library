# MIND LIBRARY - Configuration Base de Données

## 📋 Setup

### 1. Initialiser la base de données
Ouvrez un terminal dans le dossier `MIND-LIBRARY` et exécutez:

```bash
php api/db-init.php
```

Cela créera:
- ✅ Dossier `data/` avec `library.db`
- ✅ Tables: `books` et `comments`

### 2. Lancer le serveur PHP

Ouvrez un terminal dans le projet et exécutez:

#### Windows (PowerShell):
```powershell
cd "c:\Users\ghizl\OneDrive\Desktop\MIND-LIBRARY"
php -S localhost:8000
```

#### macOS/Linux:
```bash
php -S localhost:8000
```

Puis ouvrez dans le navigateur: **http://localhost:8000**

### 3. Ajouter des fichiers PDF

1. Placez vos fichiers `.pdf` dans le dossier `pdfs/`
2. Les noms doivent correspondre aux enregistrements dans la base de données

**Exemple:**
```
pdfs/
├── alchimiste.pdf
├── seigneur-anneaux.pdf
└── 1984.pdf
```

## 🗂️ Structure des dossiers

```
MIND-LIBRARY/
├── pdfs/                          # 📄 Vos fichiers PDF
├── data/                          # 🗄️ Base de données (auto-créé)
│   └── library.db
├── api/
│   ├── db-init.php               # Initialiser la BD
│   ├── books.php                 # API REST
│   └── serve-pdf.php             # Serveur de PDF
├── index.php                     # Point d'entrée (quand PHP en marche)
└── MIND-LIBRARY-FINAL (1).html  # Votre site
```

## 🔌 API Endpoints

### Récupérer tous les livres
```
GET /api/books.php?action=getBooks
```

**Réponse:**
```json
[
  {
    "id": 1,
    "title": "L'Alchimiste",
    "author": "Paulo Coelho",
    "pdf_filename": "alchimiste.pdf",
    "comments": [...]
  }
]
```

### Récupérer un livre spécifique
```
GET /api/books.php?action=getBook&id=1
```

### Ajouter un livre
```
POST /api/books.php?action=addBook
Content-Type: application/json

{
  "title": "Nouveau livre",
  "author": "Auteur",
  "pdf_filename": "fichier.pdf",
  "category": "fiction",
  "status": "to-read"
}
```

### Ajouter un commentaire
```
POST /api/books.php?action=addComment
Content-Type: application/json

{
  "book_id": 1,
  "author": "Moi",
  "comment_type": "quote",
  "text": "Texte du commentaire"
}
```

## 🎯 Prochaines étapes

Pour intégrer au site HTML, modifiez le JavaScript pour charger depuis la BD:

```javascript
// AVANT: Données en dur dans le JS
const books = [...]

// APRÈS: Charger depuis l'API
fetch('/api/books.php?action=getBooks')
  .then(r => r.json())
  .then(data => {
    window.booksData = data;
    // Reste du code...
  });
```

## ⚠️ Important

- Gardez le serveur PHP en marche pendant l'utilisation
- Les PDFs doivent être dans le dossier `pdfs/`
- La BD SQLite est automatiqueent créée au 1er lancement
