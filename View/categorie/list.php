<?php 
    $page="categorie";
?>

<style>
    .btn-custom {
        background-color: #0a4afc !important;
        color: #fff !important;
    }
    .btn-custom::before{
        content: "\2600"; 
        font-weight: 900; 
        margin-right: 0.5rem; /* Space between icon and text */
        font-size: 1.3rem; /* Adjust size as needed */
    }
</style>
<div class="content-section" id="categories-content">
    <h1 class="mt-4"><i class="fa fa-tags text-dark me-2"></i>Gestion des Categories</h1>
    <div class="card shadow mb-4 mt-4">
        <div class="card-header py-3 bg-dark d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-white fs-4"><i class="fa fa-list-alt me-2"></i>Liste des Categories</h6>
            <div>
                <button class="btn btn-primary text-center" data-bs-toggle="modal" data-bs-target="#mon_modal">
                    <i class="fa fa-plus-circle mx-2"></i>Ajouter une categorie
                </button>
            </div>

            <div class="modal fade" id="mon_modal">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header btn-primary text-white">
                            <h3>Ajouter une categorie</h3>
                            <button class="btn-close bg-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form id="addCategorieForm">
                                <div class="form-group">
                                    <label for="intitule">Intitule de la categorie: </label>
                                    <input type="text" name="intitule" id="intitule" class="form-control p-2 mb-3"
                                        required>

                                </div>
                                <button type="submit" class="btn btn-primary text-white float-end" 
                                    id="btnAddCategory" ><i
                                        class="fa fa-plus-circle mx-2"></i>Enregistrer</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered nowrap align-middle" id="categoriesTable" width="100%" cellspacing="0">
                    <thead class=" btn-primary text-dark">
                        <tr>
                            <th><i class="fa fa-hashtag"></i> N°</th>
                            <th><i class="fa fa-tag"></i> Intitule</th>
                            <th><i class="fa fa-cogs"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Exemple d'item stylisé :
                        <tr>
                            <td>1</td>
                            <td><span class="fw-bold"><i class="fa fa-tag text-primary"></i> Fruits</span></td>
                            <td>
                                <button class="btn btn-outline-info btn-sm mx-1" title="Voir"><i class="fa fa-eye"></i></button>
                                <button class="btn btn-outline-primary btn-sm mx-1" title="Modifier"><i class="fa fa-edit"></i></button>
                                <button class="btn btn-outline-danger btn-sm mx-1" title="Supprimer"><i class="fa fa-trash"></i></button>
                            </td>
                        </tr>
                        -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

    <script src="Assets/js/addCategorie.js"></script>
