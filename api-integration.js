/**
 * MIND LIBRARY - Intégration Base de Données
 * Charge les livres depuis l'API PHP et les affiche
 */

// Charger les livres depuis l'API
async function loadBooksFromAPI() {
  try {
    const response = await fetch('/api/books.php?action=getBooks');
    if (!response.ok) throw new Error('Erreur API');
    
    const books = await response.json();
    window.booksData = books;
    
    console.log('✅ Livres chargés depuis la BD:', books.length);
    
    // Initialiser l'app avec les données
    initializeApp();
    
  } catch (error) {
    console.error('❌ Erreur chargement:', error);
    // Fallback sur les données par défaut
    initializeApp();
  }
}

// Fonction pour récupérer une URL de lecteur PDF
function getPDFViewerUrl(pdfFilename) {
  if (!pdfFilename) return null;
  // Utilise la bibliothèque PDF.js pour afficher les PDFs
  return `/pdf-viewer.html?file=${encodeURIComponent(pdfFilename)}`;
}

// Fonction pour ouvrir le lecteur PDF
function openPDFReader(pdfFilename) {
  if (!pdfFilename) {
    alert('⚠️ Aucun fichier PDF disponible pour ce livre');
    return;
  }
  
  const url = getPDFViewerUrl(pdfFilename);
  window.open(url, 'pdf-viewer', 'width=1200,height=800,menubar=no,toolbar=yes');
}

// Ajouter un livre via l'API
async function addBookToDatabase(bookData) {
  try {
    const response = await fetch('/api/books.php?action=addBook', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(bookData)
    });
    
    if (!response.ok) throw new Error('Erreur ajout livre');
    const result = await response.json();
    
    console.log('✅ Livre ajouté:', result.id);
    
    // Recharger les livres
    await loadBooksFromAPI();
    
    return result;
    
  } catch (error) {
    console.error('❌ Erreur:', error);
  }
}

// Charger au démarrage
document.addEventListener('DOMContentLoaded', () => {
  // Attendre 500ms pour que la page soit prête
  setTimeout(() => {
    loadBooksFromAPI();
  }, 500);
});
