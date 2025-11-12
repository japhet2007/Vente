<div class="content-section" id="produits-content">
    <div class="card border-0 shadow">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <i class="fas fa-box me-3" style="font-size: 2rem;"></i>
                <div>
                    <h1 class="mb-0 fw-bold">Gestion des Produits</h1>
                    <small class="text-muted">Gérez votre inventaire</small>
                </div>
            </div>
            <div>
                <a href="/gesVente/addproduit" class="btn btn-light text-dark">
                    <i class="fas fa-plus-circle me-2"></i>
                    <span>Ajouter un produit</span>
                </a>
            </div>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="produitTable">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 60px;">
                                <i class="fas fa-hashtag text-dark"></i>
                            </th>
                            <th class="fw-semibold">
                                <i class="fas fa-tag me-2 text-dark"></i>Désignation
                            </th>
                            <th class="fw-semibold">
                                <i class="fas fa-warehouse me-2 text-dark"></i>Stock
                            </th>
                            <th class="fw-semibold">
                                <i class="fas fa-dollar-sign me-2 text-dark"></i>Prix Unitaire
                            </th>
                            <th class="fw-semibold">
                                <i class="fas fa-folder me-2 text-dark"></i>Catégorie
                            </th>
                            <th class="fw-semibold">
                                <i class="fas fa-exclamation-triangle me-2 text-dark"></i>Stock d'alerte
                            </th>
                            <th class="text-center fw-semibold" style="width: 150px;">
                                <i class="fas fa-cogs me-2 text-dark"></i>Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody id="tableauCorp"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
// Fonction pour afficher les données des produits avec des icônes noires
function afficherProduits(produits) {
    const tbody = document.getElementById('tableauCorp');
    tbody.innerHTML = '';
    
    produits.forEach((produit, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="text-center">
                <span class="badge bg-dark text-white rounded-pill">${index + 1}</span>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                        <i class="fas fa-box text-white"></i>
                    </div>
                    <span class="fw-semibold">${produit.designation}</span>
                </div>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <i class="fas fa-warehouse text-dark me-2"></i>
                    <span class="badge ${produit.stock > 0 ? 'bg-success' : 'bg-danger'} text-white">${produit.stock}</span>
                </div>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <i class="fas fa-dollar-sign text-dark me-2"></i>
                    <span class="fw-bold text-success">${produit.prixUnitaire} €</span>
                </div>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <i class="fas fa-folder text-dark me-2"></i>
                    <span class="badge bg-info text-white">${produit.categorie || 'Non définie'}</span>
                </div>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle text-dark me-2"></i>
                    <span class="badge ${produit.stock <= produit.stockAlerte ? 'bg-warning' : 'bg-secondary'} text-white">${produit.stockAlerte}</span>
                </div>
            </td>
            <td class="text-center">
                <div class="btn-group" role="group">
                    <button class="btn btn-sm btn-outline-dark" onclick="voirProduit(${produit.id})" title="Voir les détails">
                        <i class="fas fa-eye text-dark"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-dark" onclick="modifierProduit(${produit.id})" title="Modifier">
                        <i class="fas fa-edit text-dark"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-dark" onclick="supprimerProduit(${produit.id})" title="Supprimer">
                        <i class="fas fa-trash text-dark"></i>
                    </button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Fonctions d'action
function voirProduit(id) {
    console.log('Voir produit:', id);
    // Ajouter votre logique ici
}

function modifierProduit(id) {
    console.log('Modifier produit:', id);
    // Ajouter votre logique ici
}

function supprimerProduit(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')) {
        console.log('Supprimer produit:', id);
        // Ajouter votre logique ici
    }
}

// Exemple de données pour tester (à remplacer par vos vraies données)
document.addEventListener('DOMContentLoaded', function() {
    // Exemple de données - remplacez par vos vraies données
    const exempleProduits = [
        {
            id: 1,
            designation: 'Ordinateur Portable',
            stock: 15,
            prixUnitaire: 899.99,
            categorie: 'Informatique',
            stockAlerte: 5
        },
        {
            id: 2,
            designation: 'Souris Sans Fil',
            stock: 2,
            prixUnitaire: 29.99,
            categorie: 'Accessoires',
            stockAlerte: 10
        }
    ];
    
    // Décommentez la ligne suivante pour tester avec les données d'exemple
    // afficherProduits(exempleProduits);
});
</script>

<script src="Assets/js/addProduct.js"></script>