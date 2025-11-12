<div class="content-section" id="personnel-content">
    <div class="card border-0 shadow-lg" style="border-radius: 15px; overflow: hidden;">
        <div class="card-header bg-dark text-white" >
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <i class="fas fa-truck me-3" style="font-size: 2rem; opacity: 0.9;"></i>
                    <div>
                        <h1 class="mb-0 fw-bold">Gestion des fournisseurs</h1>
                        <p class="mb-0 opacity-75">Gérez vos partenaires commerciaux</p>
                    </div>
                </div>
                <div>
                    <a href="/gesVente/addfournisseur" class="btn btn-light shadow-sm hover-lift"
                        >
                        <i class="fas fa-plus-circle me-2 text-dark"></i>
                        <span class="fw-semibold">Ajouter un fournisseur</span>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="fournisseurTable">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 60px;">
                                <i class="fas fa-hashtag text-muted"></i>
                            </th>
                            <th class="fw-semibold">
                                <i class="fas fa-user me-2 "></i>Nom
                            </th>
                            <th class="fw-semibold">
                                <i class="fas fa-user-tag me-2 "></i>Prénom
                            </th>
                            <th class="fw-semibold">
                                <i class="fas fa-envelope me-2 "></i>Email
                            </th>
                            <th class="fw-semibold">
                                <i class="fas fa-phone me-2"></i>Téléphone
                            </th>
                            <th class="text-center fw-semibold" style="width: 150px;">
                                <i class="fas fa-cogs me-2"></i>Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody id="tableauCorp" class="table-body">
                        <!-- Les données seront chargées ici -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<script>
// Exemple de fonction pour afficher les données avec des icônes et des éléments visuels
function afficherFournisseurs(fournisseurs) {
    const tbody = document.getElementById('tableauCorp');
    tbody.innerHTML = '';
    
    fournisseurs.forEach((fournisseur, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="text-center">
                <span class="badge bg-primary rounded-pill">${index + 1}</span>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="fw-semibold">${fournisseur.nom}</span>
                </div>
            </td>
            <td>
                <span class="text-muted">${fournisseur.prenom}</span>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <i class="fas fa-envelope text-warning me-2"></i>
                    <a href="mailto:${fournisseur.email}" class="text-decoration-none">${fournisseur.email}</a>
                </div>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <i class="fas fa-phone text-success me-2"></i>
                    <a href="tel:${fournisseur.telephone}" class="text-decoration-none">${fournisseur.telephone}</a>
                </div>
            </td>
            <td class="text-center">
                <div class="btn-group" role="group">
                    <button class="btn btn-sm action-btn btn-view" onclick="voirFournisseur(${fournisseur.id})" title="Voir les détails">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="btn btn-sm action-btn btn-edit" onclick="modifierFournisseur(${fournisseur.id})" title="Modifier">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm action-btn btn-delete" onclick="supprimerFournisseur(${fournisseur.id})" title="Supprimer">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Fonctions d'action (à adapter selon vos besoins)
function voirFournisseur(id) {
    // Logique pour voir les détails du fournisseur
    console.log('Voir fournisseur:', id);
}

function modifierFournisseur(id) {
    // Logique pour modifier le fournisseur
    console.log('Modifier fournisseur:', id);
}

function supprimerFournisseur(id) {
    // Logique pour supprimer le fournisseur
    if (confirm('Êtes-vous sûr de vouloir supprimer ce fournisseur ?')) {
        console.log('Supprimer fournisseur:', id);
    }
}

// Animation d'entrée pour les lignes du tableau
document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('.table-body tr');
    rows.forEach((row, index) => {
        row.style.animationDelay = `${index * 0.1}s`;
    });
});
</script>

<script src="Assets/js/addFournisseur.js"></script>

