
<div class="content-section" id="personnel-content">
    <div class="card border-3 border-dark">
        <div class="card-header rounded-0 d-flex justify-content-between align-items-center bg-gradient bg-black text-white">
            <div>
                <h1 class=""><i class="fa fa-users me-2"></i>Gestion des clients</h1>
            </div>
            <div>
                <a href="/gesVente/addclient" class="btn bg-white text-dark btn-action" style="box-shadow: 0  -1px 2px 2px #fff" data-bs-toggle="tooltip" title="Ajouter un client">
                    <i class="fa fa-plus-circle mx-2"></i><span>Ajouter un client</span>
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle shadow-lg rounded-3" id="clientTable">
                    <thead>
                        <tr>
                            <th><i class="fa fa-hashtag"></i></th>
                            <th><i class="fa fa-user"></i> Nom</th>
                            <th><i class="fa fa-user-tag"></i> Prenom</th>
                            <th><i class="fa fa-envelope"></i> Email</th>
                            <th><i class="fa fa-venus-mars"></i> Sexe</th>
                            <th><i class="fa fa-phone"></i> Telephone</th>
                            <th><i class="fa fa-cogs"></i> Action</th>
                        </tr>
                    </thead>
                    <tbody id="tableauCorp">
                        <!-- Exemple d'item stylisé :
                        <tr>
                            <td>1</td>
                            <td><span class="fw-bold"><i class="fa fa-user-circle text-primary"></i> Jean</span></td>
                            <td><span class="badge bg-info text-dark">Dupont</span></td>
                            <td><span class="badge bg-light text-dark"><i class="fa fa-envelope"></i> jean@mail.com</span></td>
                            <td><span class="badge bg-warning text-dark">M</span></td>
                            <td><span class="badge bg-success">+33 6 12 34 56 78</span></td>
                            <td>
                                <button class="btn btn-outline-info btn-sm btn-action mx-1" title="Voir"><i class="fa fa-eye"></i></button>
                                <button class="btn btn-outline-primary btn-sm btn-action mx-1" title="Modifier"><i class="fa fa-edit"></i></button>
                                <button class="btn btn-outline-danger btn-sm btn-action mx-1" title="Supprimer"><i class="fa fa-trash"></i></button>
                            </td>
                        </tr>
                        -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="Assets/js/addClient.js"></script>