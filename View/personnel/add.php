
<div class="content-section" id="personnel-content">
    <div class="card border-3 border-dark">
        <div class="card-header rounded-0 d-flex justify-content-between align-items-center bg-gradient bg-black text-white">
            <div>
                <h1 class="">Gestion du Personnel</h1>
            </div>
            <div>
                <a href="/gesVente/personnels" class="btn bg-white text-dark" style="box-shadow: 0  -1px 2px 2px #fff"><i class="fa fa-users mx-2"></i><span>Liste du
                        personnel</span></a>
            </div>


        </div>
        <div class="card-body">
            <form class="card shadow mt-2 border-0" id="formAddPersonnel">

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
                            <div class="form-group mt-4">
                                <label for="photo">Photo:</label>
                                <input type="file" name="photo" class="form-control-file" id="photo">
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
                        <div class="col-lg-6">
                            <div class="form-group my-2">
                                <label for="sexe">Sexe:</label>
                                <select name="sexe" id="sexe" class="form-select">
                                    <optgroup>
                                        <option value="M">Masculin</option>
                                        <option value="F">Feminin</option>
                                    </optgroup>
                                </select>
                            </div>

                        </div>
                        <div class="col-lg-6">
                            <div class="form-group my-2">
                                <label for="mdp">Mot de passe:</label>
                                <input type="password" name="mdp" class="form-control" id="mdp"
                                    placeholder="Mot de passe">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group my-2">
                                <label for="role">Role:</label>
                                <select name="role" id="role" class="form-select">
                                    <optgroup>
                                        <!-- <option value="superadmin">Super Administrateur</option> -->
                                        <option value="admin">Administrateur</option>
                                        <option value="vendeur">Vendeur</option>
                                    </optgroup>
                                </select>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="text-center m-3">
                    <button type="submit" class="btn bg-primary text-white rounded-pill mx-auto" id="btnAddPersonnel"><i
                            class="fa fa-plus-circle mx-2 text-white"></i>Enregistrer</button>
                </div>
        </div>

        </form>
    </div>
</div>


<!-- Contenu du personnel -->
</div>

<script src="Assets/js/addPersonnel.js"></script>