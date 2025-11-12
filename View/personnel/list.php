<div class="content-section" id="personnel-content">
    <div class="card border-0 shadow">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <i class="fas fa-users me-3" style="font-size: 2rem;"></i>
                <div>
                    <h1 class="mb-0 fw-bold">Gestion du Personnel</h1>
                    <small class="text-muted">Gérez votre équipe</small>
                </div>
            </div>
            <div>
                <a href="/gesVente/addpersonnel" class="btn btn-light text-dark">
                    <i class="fas fa-user-plus me-2"></i>
                    <span>Ajouter un personnel</span>
                </a>
            </div>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="tableau">
                    <tbody id="personnelBody"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
// Fonction pour afficher les données du personnel avec des icônes
function afficherPersonnel(personnel) {
    const tbody = document.getElementById('personnelBody');
    tbody.innerHTML = '';
    
    personnel.forEach((employe, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="text-center">
                <span class="badge bg-primary rounded-pill">${index + 1}</span>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="fw-semibold">${employe.nom}</span>
                </div>
            </td>
            <td>
                <span class="text-muted">${employe.prenom}</span>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <i class="fas fa-envelope text-warning me-2"></i>
                    <a href="mailto:${employe.email}" class="text-decoration-none">${employe.email}</a>
                </div>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <i class="fas fa-phone text-success me-2"></i>
                    <a href="tel:${employe.telephone}" class="text-decoration-none">${employe.telephone}</a>
                </div>
            </td>
            <td>
                <span class="badge bg-info text-white">${employe.poste || 'Non défini'}</span>
            </td>
            <td class="text-center">
                <div class="btn-group" role="group">
                    <button class="btn btn-sm btn-outline-primary" onclick="voirPersonnel(${employe.id})" title="Voir les détails">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-success" onclick="modifierPersonnel(${employe.id})" title="Modifier">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="supprimerPersonnel(${employe.id})" title="Supprimer">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Fonctions d'action
function voirPersonnel(id) {
    console.log('Voir personnel:', id);
    // Ajouter votre logique ici
}

function modifierPersonnel(id) {
    console.log('Modifier personnel:', id);
    // Ajouter votre logique ici
}

function supprimerPersonnel(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce membre du personnel ?')) {
        console.log('Supprimer personnel:', id);
        // Ajouter votre logique ici
    }
}

// Exemple de données pour tester (à remplacer par vos vraies données)
document.addEventListener('DOMContentLoaded', function() {
    // Exemple de données - remplacez par vos vraies données
    const exemplePersonnel = [
        {
            id: 1,
            nom: 'Dupont',
            prenom: 'Jean',
            email: 'jean.dupont@example.com',
            telephone: '0123456789',
            poste: 'Développeur'
        },
        {
            id: 2,
            nom: 'Martin',
            prenom: 'Marie',
            email: 'marie.martin@example.com',
            telephone: '0987654321',
            poste: 'Designer'
        }
    ];
    
    // Décommentez la ligne suivante pour tester avec les données d'exemple
    // afficherPersonnel(exemplePersonnel);
});
</script>

<script src="Assets/js/addPersonnel.js"></script>