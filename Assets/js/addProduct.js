$(function () {

    function loadDatas() {
        //Affichage des categories
        $.ajax({
            url: 'Controller/ProduitController.php?action=findAll',
            type: 'get',
            success: function (response) {
                // console.log("Informations du produit \n"+response);
                let responseParsed = JSON.parse(response);
                alert
                if (responseParsed.success) {
                    let produits = responseParsed.produits;
                    // console.log(clients);
                    let tableBody = $('#tableauCorp');

                    tableBody.empty(); // Vide le corps du tableau avant d'ajouter les nouvelles lignes
                    let i = 0;
                    produits.forEach(function (produit) {
                        ++i;
                        tableBody.append(`
                            <tr>
                                <td>${i}</td>
                                <td>${produit.nom}</td>
                                <td>${produit.quantite_stock}</td>
                                <td>${produit.prix_unitaire}</td>
                                <td>${produit.categorieNom}</td>
                                <td>${produit.stock_alerte}</td>
                                <td>
                                    <button class="btn text-white bg-danger btn-sm" data-id="${produit.id}" data-nom="${produit.nom}" >
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    <button class="btn text-white btn-primary btn-sm" data-id="${produit.id}" data-nom="${produit.nom}">
                                        <i class="fa fa-edit"></i>
                                </td>
                            </tr>
                        `);
                    });
                }
            }
        });
    }
    loadCategories = () => {
        $.ajax({
            url: 'Controller/CategorieController.php?action=findAll',
            type: 'get',
            success: function (response) {
                console.log("Reponses:"+response);
                let responseParsed = JSON.parse(response);
                if (responseParsed.success) {
                    let categories = responseParsed.categories;
                    categories.forEach(categorie => {

                        //Creation des categories dynamiques
                        let option = document.createElement("option");
                        option.value = `${categorie.id}`;
                        option.innerHTML = `${categorie.nom}`;

                        $("#categorie_div").append(option);

                    });
                } else {
                    swal({
                        title: 'Erreur de fetch',
                        text: responseParsed.message,
                        icon: 'error',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#0a4afc'
                    });
                }
            },
            error: function (xhr) {
                alert("Erreur de reseau" + xhr);
            }

        });
    }
    loadCategories();
    // loadDatas();

    let form = $('#addProductForm');

    let table = $('#produitTable').DataTable();
    let tableBody=$("#tableauCorp");

    // Code JavaScript pour gérer l'ajout de catégorie
    form.submit(function (e) {
        e.preventDefault();
        let $btn = $("#btnAddProduct");

        let formData = new FormData(this);

        $btn.prop("disabled", true)
            .html('<span class="spinner-border spinner-border-sm me-2" role="status"></span>Envoi...');

        $.ajax({
            url: 'Controller/ProduitController.php?action=add',
            type: 'post',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                let responseParsed = JSON.parse(response);
                if (responseParsed.success) {
                    swal({
                        title: '☆ Succès',
                        text: responseParsed.message,
                        icon: 'success',
                        confirmButtonText: 'OK',
                        // confirmButtonColor: '#0a4afc',
                        button: {
                            text: "COMPRIS",
                            className: "btn-custom"
                        },
                        timer: 2000
                    });

                    $btn.prop("disabled", false)
                        .html('<i class="fa fa-plus-circle mx-2 text-white"></i>Enregistrer');
                    document.getElementById("addProductForm").reset();

                } else {
                    swal({
                        title: 'Erreur',
                        text: responseParsed.message,
                        icon: 'error',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#0a4afc',
                        timer: 2000
                    });
                }
            },
            error: function () {
                alert("Erreur lors de l'envoie");
            }
        });

    });

    loadDatas();

     function deleteCategorie(id, nom) {
        swal({
            title: 'Êtes-vous sûr ?',
            text: `Cette action supprimera le produit "${nom}" définitivement.`,
            icon: 'warning',
            buttons: [true, 'Supprimer'],
            dangerMode: true,
        }).then(function(willDelete) {
            if (willDelete) {
                $.ajax({
                    url: 'Controller/ProduitController.php?action=delete&id=' + id,
                    type: 'post',
                    success: function(response) {
                        console.log(response);
                        let responseParsed = JSON.parse(response);
                        if (responseParsed.status === 'success' || responseParsed.success) {
                            swal({
                                title: 'Supprimé !',
                                text: `Produit "${nom}" supprimé avec succès.`,
                                icon: 'success',
                                button: 'OK'
                            });
                            loadDatas();
                        } else {
                            swal({
                                title: 'Erreur',
                                text: responseParsed.message,
                                icon: 'error',
                                button: 'OK'
                            });
                        }
                    }
                });
            }
        });
    }



    // Fonction pour supprimer une catégorie

    tableBody.click(function (e) {
        // alert();
        if($(e.target).closest('button').hasClass('bg-danger')) {
            let button = $(e.target).closest('button');
            let id=button.data('id');
            let nom=button.data('nom');
            console.log(button);

            deleteCategorie(id, nom);
        }
    });

})