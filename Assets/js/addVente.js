$(function () {
    $("#qtecmd").on("input", function(){
        
    })
    let total = 0;
    let btn = $("#ValidateBtn");

    // $("#orders-table").DataTable();

    function loadDatas() {
        //Affichage des categories
        $.ajax({
            url: 'Controller/VenteController.php?action=findAll',
            type: 'get',
            success: function (response) {
                // console.log("Informations du produit \n"+response);
                let responseParsed = JSON.parse(response);
                if (responseParsed.success) {

                    let ventes = responseParsed.ventes;
                    console.log(ventes);

                    let tableBody = $('#listeVentes');

                    tableBody.empty(); // Vide le corps du tableau avant d'ajouter les nouvelles lignes
                    let i = 0;
                    ventes.forEach(function (vente) {
                        let inactif = (vente.isfactured == 1) ? 'disabled' : '';
                        let texte = (vente.isfactured == 1) ? '📄 Facturé' : '📄 Facture';
                        console.log("etat" + inactif);
                        ++i;
                        tableBody.append(`
                            <tr>
                                <td>${i}</td>
                                <td>${vente.nomclient}</td>
                                <td>${vente.date_vente}</td>
                                <td>${vente.total}</td>
                                <td><span class="badge bg-success">${vente.statut}</span></td>
                                <td class="text-center">
                                    <button class="btn text-white border-dark bg-danger btn-sm"  data-actif="${inactif}" data-id="${vente.id}">
                                        <i class="fa fa-trash mx-1"></i> Annuler
                                    </button>
                                    <button class="btn text-white btn-primary text-white btn-sm" data-id="${vente.id}" data-actif="${inactif}">
                                        <i class="fa fa-pen mx-1"></i>Modifier</button>
                                    <button class="btn text-white bg-dark btn-print text-white btn-sm" ${inactif} data-id="${vente.id}" data-actif="${inactif}">
                                        ${texte}</button>
                                </td>
                            </tr>
                        `);
                    });
                }
            }
        });
    }

    loadDatas();
    //Initialisation du panier avec les donnees deja existantes
    const ventes = JSON.parse(localStorage.getItem("ventes")) || [];

    let afficherVentes = (ventes) => {
        //Vide le tableau
        $("#panierBody").empty();
        let i = 0;
        ventes.forEach((element, index) => {
            ++i;
            let ligne = `<tr>
                <td>
                    <div class="form-switch">
                        <input type="checkbox" name="ligne" value="ligne" class="form-check-input" style="width: 2.3em;" height: 6em;>
                    </div>
                </td>
                <td>${i}</td>
                <td>${element.nom}</td>
                <td>${element.qtecmd}</td>
                <td>${element.prix}</td>
                <td>${element.totalligne}</td>
                <td>
                    <button class="btn btn-danger btnVente" type="button" data-index="${index}" data-id="${element.id}"><i class="fa fa-trash text-white"></i></button>
                </td>
            </tr>`;

            $("#panierBody").append(ligne);

        });
    }

    let tableauRecupere = JSON.parse(localStorage.getItem("ventes")) || null;
    if (tableauRecupere != null) {
        afficherVentes(tableauRecupere);
    }

    $("#new-order-btn").click(function () {
        $("#modalcommande").modal("show");
    });

    let suggestion_nom = $("#autocomplete-nom");
    let suggestion_produit = $("#autocomplete-produit");

    //Autocompletion du client
    $("#client").on("keyup", function () {

        let nom = $(this).val().trim().toLowerCase();

        suggestion_nom.empty();

        if (nom.length > 0) {
            suggestion_nom.show();
            $.ajax({
                url: "Controller/ClientController.php?action=findClientByName",
                type: "post",
                data: { typed: nom },
                success: function (response) {

                    let responseParsed = JSON.parse(response);

                    if (responseParsed.success) {

                        let clients = responseParsed.clients;
                        console.log(clients.length);

                        clients.forEach(element => {
                            suggestion_nom.append(`<div class="autocomplete-item" data-nom="${element.nom}" data-id="${element.id}" data-prenom="${element.prenom}">${element.nom} || ${element.prenom} || ${element.prenom} || ${element.sexe}</div>`);
                        });
                    } else {
                        suggestion_nom.append(`<div class="autocomplete-item">Aucun client trouve</div>`);
                        console.log(responseParsed.message)
                    }
                }
            })
        } else {
            suggestion_nom.hide();
        }

    })

    //Autocompletion du produit
    $("#produit").on("keyup", function () {


        let nom = $(this).val().trim().toLowerCase();

        suggestion_produit.empty();

        if (nom.length > 0) {
            suggestion_produit.show();
            $.ajax({
                url: "Controller/ProduitController.php?action=findByName",
                type: "post",
                data: { typed: nom },
                success: function (response) {

                    let responseParsed = JSON.parse(response);

                    if (responseParsed.success) {

                        let produits = responseParsed.produits;
                        console.log(produits.produits);

                        produits.forEach(element => {
                            suggestion_produit.append(`<div class="autocomplete-produit-item" data-id="${element.id}" data-nom="${element.nom}" data-prix="${element.prix_unitaire}" data-qte="${element.quantite_stock}">${element.nom} || ${element.prix_unitaire} || ${element.quantite_stock} || ${element.date_fabrication}</div>`);
                        });
                    } else {
                        suggestion_produit.append(`<div class="autocomplete-produit-item">Aucun produit trouve</div>`);
                        console.log(responseParsed.message)
                    }
                }
            })
        } else {
            suggestion_produit.hide();
        }

    })

    $(document).on("click", ".autocomplete-item", function () {
        let nom = $(this).data('nom');
        let id = $(this).data('id');
        let prenom = $(this).data('prenom');

        let client = {
            id: $(this).data('id'),
            nom: $(this).data('nom'),
            prenom: $(this).data('prenom')
        };

        $("#idclient").val(id);
        $("#nomclient").val(nom);
        $("#prenom").val(prenom);

        suggestion_nom.hide();
        $("#client").val("");

    })

    $(document).on("click", ".autocomplete-produit-item", function () {
        let nom = $(this).data('nom');
        let id = $(this).data('id');
        let qte = $(this).data('qte');
        let prix = $(this).data('prix');

        $("#idproduit").val(id);
        $("#prix").val(prix);
        $("#qte").val(qte);
        $("#nomproduit").val(nom);
        // $("#qte").val(qte);

        suggestion_produit.hide();
        $("#produit").val("");

    })

    //Gestion du panier
    $("#addToCart").click(function () {
        let produit = {
            client: $("#idclient").val(),
            id: $("#idproduit").val(),
            nom: $("#nomproduit").val(),
            qtecmd: $("#qtecmd").val(),
            prix: $("#prix").val(),
            total: function () {
                return parseInt(this.qtecmd) * parseInt(this.prix)
            },
            totalligne: 0

        };
        //Ajout de la ligne de vente
        produit.totalligne = produit.total();

        ventes.push(produit);
        localStorage.setItem("ventes", JSON.stringify(ventes));

        let client = {
            id: $("#idclient").val(),
            nom: $("#nomclient").val(),
        };
        //Total de la commande
        total += produit.total();

        $("#totalVente").text(total);

        console.log("Mon Produit: " + total);
        console.log("total de la ligne: " + produit.totalligne);

        // $("#totalVentes").text(total);

        //RReinitialisation du formulaire


        let tableauRecupere = JSON.parse(localStorage.getItem("ventes")) || null;
        if (tableauRecupere != null) {
            afficherVentes(tableauRecupere);
        }
    })

    $("#panierBody").click(function (e) {

        let tr = $(e.target).closest("button");
        let index = tr.data("index");
        ventes.splice(index, 1);
        localStorage.setItem("ventes", JSON.stringify(ventes));
        let tableauRecupere = JSON.parse(localStorage.getItem("ventes")) || null;

        afficherVentes(tableauRecupere);

    })

    //Soumission de la vente
    $("#ValidateBtn").click(function () {

        console.log(ventes);

        let paniers = {
            panier: ventes,
            total: total,
            personnel: 3,
            client: 1
        };

        paniers.client = paniers.panier[0].client;

        $.ajax({
            url: 'Controller/VenteController.php?action=add',
            method: 'post',
            data: paniers,
            beforeSend: function () {
                btn.prop("disabled", true).html(`<span class="spinner-border spinner-border-sm me-2" role="status"></span>Envoi...`)
            },
            success: function (response) {
                console.log(response);
                let responseParsed = JSON.parse(response);
                if (responseParsed.success) {
                    swal({
                        title: '☆ Succès',
                        text: responseParsed.message,
                        icon: 'success',
                        confirmButtonText: 'OK',
                        button: {
                            text: "COMPRIS",
                            className: "btn-custom"
                        },
                        timer: 2000
                    });

                    localStorage.clear();

                    ventes = [];

                    $("#panierBody").empty();

                    loadDatas();
                    window.location.reload();

                    btn.prop("disabled", false).html(`<i class="fa fa-plus-circle mx-2"></i>Valider la vente`)

                } else {
                    swal({
                        title: 'Erreur',
                        text: responseParsed.message,
                        icon: 'error',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#0a4afc',
                        timer: 1500
                    });
                }
            },
            error: function () {
                swal({
                    title: 'Erreur',
                    text: "Erreur lors de l'envoie",
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#0a4afc',
                    timer: 2000
                });
            }
        })
        loadDatas();
        //Rafraichissement des donnees
        // setTimeout(() => {
        //     loadDatas();
        // }, 1000);

    })

    //Impression
    let tableBody = $('#listeVentes')
    tableBody.on("click", function (e) {
        let button = $(e.target).closest("button");
        let id = button.data("id");
        let actif = button.data("actif");
        // let actif = button.data("actif")

        console.log(button);

        if (button.hasClass("disabled") && button.hasClass("bg-danger")) {
            // Cas suppression impossible car vente déjà facturée
            swal({
                title: 'Suppression impossible',
                text: "Impossible de supprimer la vente car elle a déjà été facturée.",
                icon: 'error',
                confirmButtonText: 'OK',
                confirmButtonColor: '#151a27ff',
                timer: 2500
            });
        } else
            if (button.hasClass("bg-dark") && !button.prop("disabled")) {
                //Si le bouton a la classe bg-dark et n'est pas inactif ou disabled, on ouvre la facture
                window.open("View/statistiques/facture.php?id=" + id);
                setTimeout(function () {
                    loadDatas();
                }, 1000);
                button.addClass("inactif").prop("disabled", true);
            } else
                if (button.hasClass("bg-danger")) {
                    if (actif == 'disabled') {
                        swal({
                            title: 'Suppression impossible',
                            text: "Vente déjà facturée.",
                            icon: 'warning',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#151a27ff',
                            timer: 2500
                        });
                    }else{
                        deleteVente(id);
                    }
                     
                }
        

    })
    // tableBody.click(function (e) {
    //     if ($(e.target).closest('button').hasClass('bg-danger')) {
    //         let button = $(e.target).closest('button');
    //         let id = button.data('id');
    //         let nom = button.data('nom');
    //         console.log(button);

    //         deleteCategorie(id, nom);
    //     }
    // });

    function deleteVente(id) {
        swal({
            title: 'Êtes-vous sûr ?',
            text: `Cette action supprimera la vente  définitivement.`,
            icon: 'warning',
            buttons: [true, 'Supprimer'],
            dangerMode: true,
        }).then(function (willDelete) {
            if (willDelete) {
                $.ajax({
                    url: 'Controller/VenteController.php?action=delete&id=' + id,
                    type: 'post',
                    success: function (response) {
                        console.log(response);
                        let responseParsed = JSON.parse(response);
                        if (responseParsed.status === 'success' || responseParsed.success) {
                            swal({
                                title: 'Supprimé !',
                                text: `Vente supprimée avec succès.`,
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

})