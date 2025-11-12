<div class="content-section" id="produits-content">
    <div class="card">
        <div class="card-header bg-dark bg-gradient text-white d-flex justify-content-between align-items-center">
            <div>
                <h1>Gestion des Produits</h1>
            </div>
            <div>
                <a href="/gesVente/produits" class="btn bg-light shadow-lg"><i class="fa fa-box mx-2"></i><span>Liste des produits </span></a>
            </div>
        </div>
        <div class="card-body shadow-lg">
            <div class="row">
                <div class="col-lg-12">
                    <div class="container bg-white p-2 shadow rounded-3">
                        <div class="row py-1 d-flex">
                            <div class="col-12 text-end text-dark">
                                <span class="text-end"><i class="fas fa-angle-down fs-4 text-dark"></i></span>
                                <span class="text-end"><i class="fas fa-minus text-dark mx-3"></i></span>
                            </div>
                        </div>

                        <h1 class="text-center text-dark"><i class="fa fa-shopping-cart mx-3"></i>Ajouter un
                            produit</h1>

                        <form class="card mt-2 border-0" id="addProductForm">

                            <div class="card-body">

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group my-2">
                                            <label for="des">Designation: <span
                                                    class="text-danger mx-0 pt-2">*</span></label>
                                            <input type="text" name="des" class="form-control" id="des"
                                                placeholder="Designation du produit" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="prix">Prix Unitaire: <span
                                                    class="text-danger mx-0 pt-2">*</span></label>
                                            <input type="number" name="prix" class="form-control" id="prix"
                                                placeholder="Prix unitaire du produit" min="0" step="1" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group my-2">
                                            <label for="qte">Quantite en stock: <span
                                                    class="text-danger mx-0 pt-2">*</span></label>
                                            <input type="number" name="qte" class="form-control" id="qte"
                                                placeholder="Quantite du produit" min="0" required>
                                        </div>
                                        <div class="form-group my-2">
                                            <label for="date_fab">Date Fabrication:</label>
                                            <input type="date" name="date_fab" class="form-control" id="date_fab"
                                                multiple placeholder="Telephone de l'utilisateur" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group my-2">
                                            <label for="date_exp">Date Expiration:</label>
                                            <input type="date" name="date_exp" class="form-control" id="date_exp"
                                                placeholder="Adresse Email" required>
                                        </div>

                                    </div>

                                    <div class="col-lg-6">
                                        <div class="form-group my-2">
                                            <label for="cat">Categorie: <span
                                                    class="text-danger mx-0 pt-2">*</span></label>
                                            <select name="cat" id="cat" class="form-select">
                                                <optgroup id="categorie_div">
                                                    <option value="#">Selectionner une Categorie</option>
                                                </optgroup>
                                            </select>
                                        </div>

                                    </div>

                                    <div class="col-lg-6">
                                        <div class="form-group my-2">
                                            <label for="alerte">Stock d'alerte:</label>
                                            <input type="number" name="alerte" class="form-control" id="alerte" min="1"
                                                placeholder="Entrer le stock d'alerte">
                                        </div>

                                    </div>

                                    <div class="col-lg-6">
                                        <div class="form-group my-2">
                                            <label for="image">Image: </label>
                                            <input type="file" name="image" class="form-control-file" id="image"
                                                accept=".png, .jpg, .gif">
                                        </div>

                                    </div>
                                    <div class="col-lg-12 p-2" id="previewImage">

                                    </div>
                                </div>
                                <div class="text-center mt-3">
                                    <button type="submit" class="btn bg-primary text-white rounded-pill mx-auto"><i
                                            class="fa fa-plus-circle mx-2 text-white" name="produit"
                                            id="btnAddProduct"></i>Enregistrer</button>
                                </div>
                            </div>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="Assets/js/addProduct.js"></script>