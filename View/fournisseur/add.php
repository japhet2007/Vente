<div class="content-section" id="fournisseurs-content">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h1 class="">Gestion des Fournisseurs</h1>
            </div>
            <div>
                <a href="/gesVente/fournisseurs" class="btn btn-dark"><i class="fa fa-users mx-2"></i>Liste des
                    fournisseurs</a>
            </div>
        </div>
        <div class="card-body">
            <form class="card shadow mt-2 border-0" id="formAddFournisseur">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group my-2">
                                <label for="nom">Nom:</label>
                                <input type="text" name="nom" class="form-control" id="nom"
                                    placeholder="Nom de l'utilisateur">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group my-2">
                                <label for="prenom">Prenom:</label>
                                <input type="text" name="prenom" class="form-control" id="prenom"
                                    placeholder="Prenom de l'utilisateur">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group my-2">
                                <label for="tel">Telephone:</label>
                                <input type="number" name="tel" class="form-control" id="tel" multiple
                                    placeholder="Telephone de l'utilisateur">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group my-2">
                                <label for="email">Email:</label>
                                <input type="email" name="email" class="form-control" id="email"
                                    placeholder="Adresse Email">
                            </div>
                        </div>


                    </div>
                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-primary text-white rounded-pill mx-auto" id="btnAddFournisseur"><i
                                class="fa fa-plus-circle mx-2 text-white"
                              ></i>Enregistrer</button>
                    </div>
                </div>

            </form>
        </div>

    </div>

</div>
<script src="Assets/js/addFournisseur.js"></script>
