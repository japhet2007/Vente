<div class="modal fade" data-bs-backdrop="static" style="height: 100vh;" id="modalcommande">
    <div class="modal-dialog modal-dialog-centered modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header btn-primary">
                <h1 class=" text-white"><i class="fa fa-shopping-cart"></i> Ajouter une
                    vente
                </h1> <button class="text-white btn-close bg-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="post" id="formAddVente">
                    <div class="row my-3">

                        <div class="col-lg-2 d-flex d-md-none">
                            <button disabled class="btn btn-primary">
                                <i class="fa fa-shopping-cart mx-2 text-white fa-2x"></i>
                                <div class="bagde badge-danger bg-white px-4 rounded-4" style="border-radius: 5px;">
                                    <span class="text-dark fw-bold">3</span>
                                </div>
                            </button>
                        </div>

                    </div>
                    <div class="addCommand">

                        <div class="row bg-light">
                            <div class="col-lg-6">
                                <div class="card border-0 shadow">
                                    <div class="card-header border-0 btn-primary text-white">
                                        <h5><i class="fa fa-user mx-2"></i>Choisir un client</h5>
                                    </div>
                                    <div class="card-body border-0">
                                        <div class="form-floating mb-2">

                                            <input type="text" name="client" id="client" class="form-control"
                                                placeholder="Choisir le client" autofocus>
                                            <label for="client">Client:</label>
                                        </div>
                                        <div id="autocomplete-nom"></div>
                                        <div class="other-client">
                                            <div class="form-group mb-2">
                                                <label for="idclient" class="form-label">Id:</label>
                                                <input type="number" name="idclient" id="idclient" class="form-control"
                                                    readonly>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label for="nomclient" class="form-label">Nom:</label>
                                                <input type="text" name="nomclient" id="nomclient" class="form-control"
                                                    readonly>
                                            </div>
                                            <div class="form-group pb-4">
                                                <label for="tel" class="form-label">Prenom:</label>
                                                <input type="prenom" name="prenom" id="prenom" class="form-control"
                                                    readonly>
                                            </div>
                                        </div>

                                        <!-- <div class="form-group">
                                                            <button class="btn btn-success"><i class="fa fa-plus-circle mx-2"></i></button>
                                                        </div> -->

                                    </div>
                                </div>

                            </div>
                            <div class="col-lg-6">
                                <div class="card border-0 shadow">
                                    <div class="card-header border-0 btn-primary text-white">
                                        <h5><i class="fa fa-shopping-cart mx-2"></i>Choisir un
                                            produit</h5>
                                    </div>
                                    <div class="card-body border-0">
                                        <div class="form-group mb-2">
                                            <div class="form-floating">

                                                <input class="form-control" type="text" id="produit" autofocus=""
                                                    placeholder="Nom du produit">

                                                <label for="produit">Produit:</label>
                                            </div>

                                        </div>
                                        <div id="autocomplete-produit"></div>
                                        <div class="other-produit">
                                            <div class="form-group mb-2">
                                                <label for="idproduit" class="form-label">Id:</label>
                                                <input type="number" name="idproduit" id="idproduit"
                                                    class="form-control" readonly>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label for="nomproduit" class="form-label">Nom:</label>
                                                <input type="text" name="nomproduit" id="nomproduit"
                                                    class="form-control" readonly>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label for="prix" class="form-label">Prix Unitaire:</label>
                                                <input type="number" name="prix" id="prix" class="form-control"
                                                    readonly>
                                            </div>
                                            <div class="form-group pb-4">
                                                <label for="qte" class="form-label">quantite:</label>
                                                <input type="number" name="qte" id="qte" class="form-control" readonly>
                                            </div>
                                            
                                            <div class="form-floating mb-2">

                                                <input type="number" name="qtecmd" id="qtecmd" class="form-control"
                                                    min="1" step="1" required placeholder="quantite" data-max="2">
                                                <label for="qtecmd" class="form-label">Quantite
                                                    vendue:</label>
                                            </div>
                                        </div>

                                        <!-- <div class="form-group">
                                                            <button class="btn btn-success"><i class="fa fa-plus-circle mx-2"></i></button>
                                                        </div> -->

                                    </div>
                                </div>
                            </div>

                            <div class="form-group text-center py-3">
                                <button class="btn btn-primary mx-auto" type="button" id="addToCart"><i
                                        class="fa fa-plus-circle mx-2"></i>Ajouter au
                                    panier</button>
                            </div>
                        </div>
                        <div class="row table-responsive">
                            <!-- <h2 class="text-center"><i class="fa fa-list mx-4"></i>Panier des commandes
                                            </h2> -->

                            <table class="table table-bordered table-striped">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center">
                                            <i class="fas fa-hashtag text-dark"></i>
                                        </th>
                                        <th class="fw-semibold">
                                            <i class="fas fa-barcode me-2 text-dark"></i>Numéro
                                        </th>
                                        <th class="fw-semibold">
                                            <i class="fas fa-box me-2 text-dark"></i>Produit
                                        </th>
                                        <th class="fw-semibold">
                                            <i class="fas fa-sort-numeric-up me-2 text-dark"></i>Quantité
                                        </th>
                                        <th class="fw-semibold">
                                            <i class="fas fa-dollar-sign me-2 text-dark"></i>Prix unitaire
                                        </th>
                                        <th class="fw-semibold">
                                            <i class="fas fa-calculator me-2 text-dark"></i>Total
                                        </th>
                                        <th class="text-center fw-semibold">
                                            <i class="fas fa-cogs me-2 text-dark"></i>Action
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="panierBody">
                                    <!-- <tr>
                                        <td><input type="checkbox" name="checkAll" id="checkAll"
                                                style="width: 20px; height: 20px;"></td>
                                        <td>1</td>
                                        <td>Carotte</td>
                                        <td>12</td>
                                        <td>4000</td>
                                        <td>48000</td>
                                        <td>
                                            <a href="" class="btn btn-primary text-white p-1"><i
                                                    class="fa fa-eye mx-2"></i>Details</a>
                                            <a href="" class="btn btn-danger p-1"><i
                                                    class="fa fa-trash mx-2"></i>Annuler</a>
                                        </td>
                                    </tr> -->
                                </tbody>
                                <tfoot>
                                    <th colspan="6" class="text-center fs-5">Total de la vente</td>
                                    <th id="totalVente">0</td>
                                </tfoot>
                            </table>
                            <div class="col-lg-4 text-center mx-auto">
                                <button class="btn btn-primary p-1 mx-auto" type="button" id="ValidateBtn"><i
                                        class="fa fa-plus-circle mx-2"></i>Valider la
                                    vente</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Commandes Content (hidden by default) -->
<div class="content-section" id="commandes-content">
    <div class="card border-0 shadow">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <i class="fas fa-chart-line me-3" style="font-size: 2rem;"></i>
                <div>
                    <h1 class="mb-0 fw-bold">Gestion des ventes</h1>
                    <small class="text-muted">Suivez vos transactions commerciales</small>
                </div>
            </div>
            <div>
                <button class="btn btn-light text-dark" id="new-order-btn">
                    <i class="fas fa-shopping-cart me-2"></i>
                    <span>Nouvelle vente</span>
                </button>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="orders-table" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">
                                <i class="fas fa-hashtag text-dark"></i>
                            </th>
                            <th class="fw-semibold">
                                <i class="fas fa-user me-2 text-dark"></i>Client
                            </th>
                            <th class="fw-semibold">
                                <i class="fas fa-calendar me-2 text-dark"></i>Date
                            </th>
                            <th class="fw-semibold">
                                <i class="fas fa-dollar-sign me-2 text-dark"></i>Total
                            </th>
                            <th class="fw-semibold">
                                <i class="fas fa-info-circle me-2 text-dark"></i>Statut
                            </th>
                            <th class="text-center fw-semibold">
                                <i class="fas fa-cogs me-2 text-dark"></i>Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody id="listeVentes">
                        <!-- Rempli dynamiquement -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Fonction pour afficher les données des ventes avec des icônes noires
    function afficherVentes(ventes) {
        const tbody = document.getElementById('listeVentes');
        tbody.innerHTML = '';

        ventes.forEach((vente, index) => {
            const row = document.createElement('tr');
            row.innerHTML = `
            <td class="text-center">
                <span class="badge bg-dark text-white rounded-pill">${index + 1}</span>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div>
                        <span class="fw-semibold">${vente.client}</span>
                        <br>
                        <small class="text-muted">${vente.clientInfo || ''}</small>
                    </div>
                </div>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <i class="fas fa-calendar text-dark me-2"></i>
                    <span>${vente.date}</span>
                </div>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <i class="fas fa-dollar-sign text-dark me-2"></i>
                    <span class="fw-bold text-success">${vente.total} €</span>
                </div>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <i class="fas fa-info-circle text-dark me-2"></i>
                    <span class="badge ${getStatusBadgeClass(vente.statut)} text-white">${vente.statut}</span>
                </div>
            </td>
            <td class="text-center">
                <div class="btn-group" role="group">
                    <button class="btn btn-sm btn-outline-dark" onclick="voirVente(${vente.id})" title="Voir les détails">
                        <i class="fas fa-eye text-dark"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-dark" onclick="imprimerVente(${vente.id})" title="Imprimer">
                        <i class="fas fa-print text-dark"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-dark" onclick="annulerVente(${vente.id})" title="Annuler">
                        <i class="fas fa-times text-dark"></i>
                    </button>
                </div>
            </td>
        `;
            tbody.appendChild(row);
        });
    }

    // Fonction pour obtenir la classe de badge selon le statut
    function getStatusBadgeClass(statut) {
        switch (statut.toLowerCase()) {
            case 'validé':
            case 'validée':
            case 'complété':
            case 'complétée':
                return 'bg-success';
            case 'en attente':
            case 'en cours':
                return 'bg-warning';
            case 'annulé':
            case 'annulée':
                return 'bg-danger';
            default:
                return 'bg-secondary';
        }
    }

    // Fonction pour afficher les données du panier avec des icônes
    function afficherPanier(panier) {
        const tbody = document.getElementById('panierBody');
        tbody.innerHTML = '';

        panier.forEach((item, index) => {
            const row = document.createElement('tr');
            row.innerHTML = `
            <td class="text-center">
                <span class="badge bg-dark text-white rounded-pill">${index + 1}</span>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <i class="fas fa-barcode text-dark me-2"></i>
                    <span>${item.numero}</span>
                </div>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <i class="fas fa-box text-dark me-2"></i>
                    <span class="fw-semibold">${item.produit}</span>
                </div>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <i class="fas fa-sort-numeric-up text-dark me-2"></i>
                    <span class="badge bg-info text-white">${item.quantite}</span>
                </div>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <i class="fas fa-dollar-sign text-dark me-2"></i>
                    <span class="fw-bold">${item.prixUnitaire} €</span>
                </div>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <i class="fas fa-calculator text-dark me-2"></i>
                    <span class="fw-bold text-success">${item.total} €</span>
                </div>
            </td>
            <td class="text-center">
                <div class="btn-group" role="group">
                    <button class="btn btn-sm btn-outline-dark" onclick="voirDetailsPanier(${item.id})" title="Voir les détails">
                        <i class="fas fa-eye text-dark"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-dark" onclick="modifierQuantite(${item.id})" title="Modifier quantité">
                        <i class="fas fa-edit text-dark"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-dark" onclick="supprimerDuPanier(${item.id})" title="Supprimer">
                        <i class="fas fa-trash text-dark"></i>
                    </button>
                </div>
            </td>
        `;
            tbody.appendChild(row);
        });
    }

    // Fonctions d'action pour les ventes
    function voirVente(id) {
        console.log('Voir vente:', id);
        // Ajouter votre logique ici
    }

    function imprimerVente(id) {
        console.log('Imprimer vente:', id);
        // Ajouter votre logique ici
    }

    function annulerVente(id) {
        if (confirm('Êtes-vous sûr de vouloir annuler cette vente ?')) {
            console.log('Annuler vente:', id);
            // Ajouter votre logique ici
        }
    }

    // Fonctions d'action pour le panier
    function voirDetailsPanier(id) {
        console.log('Voir détails panier:', id);
        // Ajouter votre logique ici
    }

    function modifierQuantite(id) {
        console.log('Modifier quantité:', id);
        // Ajouter votre logique ici
    }

    function supprimerDuPanier(id) {
        if (confirm('Êtes-vous sûr de vouloir supprimer cet article du panier ?')) {
            console.log('Supprimer du panier:', id);
            // Ajouter votre logique ici
        }
    }

    // Exemple de données pour tester (à remplacer par vos vraies données)
    document.addEventListener('DOMContentLoaded', function () {
        // Exemple de données ventes - remplacez par vos vraies données
        const exempleVentes = [
            {
                id: 1,
                client: 'Jean Dupont',
                clientInfo: 'Client VIP',
                date: '2024-01-15',
                total: 299.99,
                statut: 'Validée'
            },
            {
                id: 2,
                client: 'Marie Martin',
                clientInfo: 'Nouveau client',
                date: '2024-01-14',
                total: 149.50,
                statut: 'En attente'
            }
        ];

        // Exemple de données panier - remplacez par vos vraies données
        const exemplePanier = [
            {
                id: 1,
                numero: 'PROD001',
                produit: 'Ordinateur Portable',
                quantite: 2,
                prixUnitaire: 899.99,
                total: 1799.98
            },
            {
                id: 2,
                numero: 'PROD002',
                produit: 'Souris Sans Fil',
                quantite: 1,
                prixUnitaire: 29.99,
                total: 29.99
            }
        ];

        // Décommentez les lignes suivantes pour tester avec les données d'exemple
        // afficherVentes(exempleVentes);
        // afficherPanier(exemplePanier);
    });
</script>

<script src="Assets/js/addVente.js"></script>