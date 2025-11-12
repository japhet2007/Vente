$(function () {
    let tableBody = $('#tableauCorp');
    function loadDatas() {
        //Affichage des categories
        $.ajax({
            url: 'Controller/FournisseurController.php?action=findAll',
            type: 'get',
            success: function (response) {
                console.log(response);
                let responseParsed = JSON.parse(response);
                // alert
                if (responseParsed.success) {
                    let fournisseurs = responseParsed.fournisseurs;
                    // console.log(clients);
                    let tableBody = $('#tableauCorp');

                    tableBody.empty(); // Vide le corps du tableau avant d'ajouter les nouvelles lignes
                    let i = 0;
                    fournisseurs.forEach(function (fournisseur) {
                        ++i;
                        tableBody.append(`
                            <tr>
                                <td>${i}</td>
                                <td>${fournisseur.nom}</td>
                                <td>${fournisseur.prenom}</td>
                                <td>${fournisseur.email}</td>
                                <td>${fournisseur.telephone}</td>
                                <td>
                                    <button class="btn text-white bg-danger btn-sm" data-id="${fournisseur.id}" data-nom="${fournisseur.nom}" >
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    <button class="btn text-white btn-primary btn-sm" data-id="${fournisseur.id}" data-nom="${fournisseur.nom}">
                                        <i class="fa fa-edit"></i>
                                </td>
                            </tr>
                        `);
                    });
                }
            }
        });
    }
    let form = $('#formAddFournisseur');

     $('#fournisseurTable').DataTable();

    // Code JavaScript pour gérer l'ajout de catégorie
    form.submit(function (e) {

        e.preventDefault();

        let $btn = $("#btnAddFournisseur");

        // 1️⃣ Désactiver et mettre l'icône de chargement
        $btn.prop("disabled", true)
            .html('<span class="spinner-border spinner-border-sm me-2" role="status"></span>Envoi...');

        let fournisseur = {
            nom: $("#nom").val(),
            prenom: $("#prenom").val(),
            tel: $("#tel").val(),
            email: $("#email").val()
        };
        console.log(fournisseur);

        $.ajax({
            url: 'Controller/FournisseurController.php?action=add',
            type: 'post',
            data: fournisseur,
            success: function (response) {
                console.log(response);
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
                // 1️⃣ Désactiver et mettre l'icône de chargement
                $btn.prop("disabled", false)
                    .html('<i class="fa fa-plus-circle mx-2 text-white"></i>Enregistrer');
                document.getElementById("formAddFournisseur").reset();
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
            text: `Cette action supprimera le fournisseur "${nom}" définitivement.`,
            icon: 'warning',
            buttons: [true, 'Supprimer'],
            dangerMode: true,
        }).then(function (willDelete) {
            if (willDelete) {
                $.ajax({
                    url: 'Controller/FournisseurController.php?action=delete&id=' + id,
                    type: 'post',
                    success: function (response) {
                        let responseParsed = JSON.parse(response);
                        if (responseParsed.success) {
                            swal({
                                title: 'Supprimé !',
                                text: `Fournisseur ${nom} supprimé avec succès.`,
                                icon: 'success',
                                button: 'OK',
                                timer: 1500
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
        if ($(e.target).closest('button').hasClass('bg-danger')) {
            console.log(this);
            let button = $(e.target).closest('button');
            let id = button.data('id');
            let nom = button.data('nom');
            console.log(nom);
            deleteCategorie(id, nom);
        }
    });

})