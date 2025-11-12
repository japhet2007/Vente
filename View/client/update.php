<div class="content-section" id="clients-content">
    <div class="card border-3 border-dark">
        <div class="card-header rounded-0 d-flex justify-content-between align-items-center bg-dark bg-gradient text-white">
            <div><h1 class="mt-2">Gestion des Clients</h1></div>
            <div>
                <a href="index.php?page=clients" class="btn bg-white text-dark"
                    style="box-shadow: 0  -1px 2px 2px #fff"><i class="fa fa-bars mx-2"></i><span>Liste un
                        client</span></a>
            </div>
        </div>
        <div class="card-body">
  <div class="row">
        <div class="col-lg-12">

            <div class="container bg-white p-2 shadow  mt-3 rounded-3">
                <div class="row py-1 d-flex">
                    <div class="col-12 text-end text-dark">
                        <span class="text-end"><i class="fas fa-angle-down fs-4 text-dark"></i></span>
                        <span class="text-end"><i class="fas fa-minus text-dark mx-3"></i></span>
                    </div>
                </div>

                <h1 class="text-center text-dark"><i class="fa fa-user-circle mx-3"></i>Ajouter un
                    client</h1>

                <form class="card shadow mt-2 border-0" id="formAddClient">

                    <div class="card-body">

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group my-2">
                                    <label for="nom">Nom:</label>
                                    <input type="text" name="nom" class="form-control" id="nom" placeholder="Nom">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group my-2">
                                    <label for="prenom">Prenom:</label>
                                    <input type="text" name="prenom" class="form-control" id="prenom"
                                        placeholder="Prenom">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group my-2">
                                    <label for="tel">Telephone:</label>
                                    <input type="number" name="tel" class="form-control" id="tel"
                                        placeholder="Telephone">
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
                        </div>

                        <div class="text-center mt-3">
                            <button type="submit" class="btn bg-primary text-white rounded-pill mx-auto"
                                id="btnAddClient"><i class="fa fa-plus-circle mx-2 text-white"></i>Enregistrer</button>
                        </div>

                    </div>

                    <!-- /.card-body -->

                </form>
            </div>

        </div>
    </div>
        </div>
    </div>
    
  
    <!-- Contenu des clients -->
</div>
<script src="Assets/js/addClient.js"></script>