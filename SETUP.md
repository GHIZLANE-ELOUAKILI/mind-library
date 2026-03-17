# 📚 MIND LIBRARY - Configuration Complète

## 🎯 Vous avez maintenant:

✅ **Base de données JSON** - Stocke les livres et commentaires
✅ **API PHP** - Gère les livres et commentaires  
✅ **Lecteur PDF intégré** - Avec navigation et zoom
✅ **Serveur PHP** - Déjà en marche (localhost:8000)

---

## 🚀 Démarrage Rapide

### 1️⃣ Le serveur PHP est déjà en marche!

✔️ Ouvrez votre navigateur: **http://localhost:8000**

Vous verrez le site avec les livres chargés depuis la base de données.

---

## 📄 Ajouter vos fichiers PDF

### Étape 1: Placer les PDFs
1. Créez/utilisez le dossier `pdfs/` 
2. Placez vos fichiers `.pdf` dedans

**Exemple:**
```
pdfs/
├── mon-livre.pdf
├── autre-livre.pdf
└── alchimiste.pdf
```

### Étape 2: Ajouter le livre à la BD
Visitez la page d'administration (à implémenter) ou utilisez l'API:

```bash
curl -X POST http://localhost:8000/api/books.php?action=addBook \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Mon Livre",
    "author": "L Auteur",
    "year": "2024",
    "category": "fiction",
    "status": "to-read",
    "emotion": "inspired",
    "description": "Une description",
    "pdf_filename": "mon-livre.pdf"
  }'
```

---

## 🔌 API Endpoints

### 📖 Récupérer les livres
```
GET /api/books.php?action=getBooks
```

### 📕 Un livre spécifique
```
GET /api/books.php?action=getBook&id=1
```

### ➕ Ajouter un livre
```
POST /api/books.php?action=addBook
```

### 💬 Ajouter un commentaire
```
POST /api/books.php?action=addComment
```
```json
{
  "book_id": 1,
  "author": "Vous",
  "comment_type": "note",
  "text": "Mon commentaire"
}
```

---

## 📂 Structure des Fichiers

```
MIND-LIBRARY/
├── pdfs/                          # 📄 Vos fichiers PDF
│   ├── alchimiste.pdf
│   ├── seigneur-anneaux.pdf
│   └── 1984.pdf
│
├── data/                          # 🗄️ Base de données JSON
│   └── books.json                 # ← Créé automatiquement
│
├── api/
│   ├── books.php                  # API REST
│   ├── serve-pdf.php              # Serveur PDF
│   └── db-init.php                # (non utilisé actuellement)
│
├── index.php                      # Routeur PHP
├── api-integration.js             # Intégration API au site
├── pdf-viewer.html                # Lecteur PDF
├── MIND-LIBRARY-FINAL (1).html   # Votre site
└── README.md                      # Ce fichier
```

---

## 🛠️ Commandes Utiles

### Voir les livres dans la BD
```bash
cd "c:\Users\ghizl\OneDrive\Desktop\MIND-LIBRARY"
type data\books.json
```

### Tester l'API directement
```bash
powershell -Command "Invoke-WebRequest -Uri 'http://localhost:8000/api/books.php?action=getBooks' -UseBasicParsing | Select-Object -ExpandProperty Content"
```

### Redémarrer le serveur
1. Arrêtez le terminal actuel (Ctrl+C)
2. Lancez à nouveau:
```bash
cd "c:\Users\ghizl\OneDrive\Desktop\MIND-LIBRARY"
php -S localhost:8000
```

---

## 🔗 Intégrer l'API au HTML

Votre fichier HTML utilise actuellement les données en dur dans le JavaScript.

**Pour charger les vraies données de la BD:**

1. Ouvrez `MIND-LIBRARY-FINAL (1).html`
2. Avant `</body>`, ajoutez:

```html
<script src="api-integration.js"></script>
```

Cela chargera les livres depuis la BD automatiquement.

---

## 📖 Lecteur PDF

Quand vous cliquez sur un livre avec un PDF:
- ✅ Le lecteur PDF s'ouvre
- ✅ Navigation page par page
- ✅ Zoom + et -
- ✅ Aller directement à une page

---

## ⚠️ Troubleshooting

### Le serveur ne démarre pas
```bash
php -v
```
Si ça ne fonctionne pas, installez PHP.

### Les PDFs ne s'ouvrent pas
- ✅ Vérifiez que le fichier `.pdf` est dans le dossier `pdfs/`
- ✅ Vérifiez le nom exact du fichier (case-sensitive)

### Les livres ne se chargent pas
- Ouvrez la console du navigateur (F12)
- Vérifiez les erreurs
- Testez l'API: http://localhost:8000/api/books.php?action=getBooks

---

## 🎨 Prochaines améliorations

- [ ] Page d'administration pour ajouter/éditer les livres
- [ ] Upload de PDF depuis le site
- [ ] Base de données SQL pour plus de puissance
- [ ] Authentification utilisateur
- [ ] Suggestions de livres basées sur l'IA

---

## 💡 Questions?

Consultez les fichiers:
- [api-integration.js](api-integration.js) - Comment charger l'API
- [pdf-viewer.html](pdf-viewer.html) - Lecteur PDF en détail
- [api/books.php](api/books.php) - Endpoints disponibles
