$(function () {
let tableBody = $('#tableauCorp');
     function loadDatas() {
        //Affichage des categories
        $.ajax({
            url: 'Controller/ClientController.php?action=findAll',
            type: 'get',
            success: function (response) {
                // console.log(response);
                let responseParsed = JSON.parse(response);
                // alert
                if (responseParsed.success) {
                    let clients = responseParsed.clients;
                    // console.log(clients);
                    let tableBody = $('#tableauCorp');

                    tableBody.empty(); // Vide le corps du tableau avant d'ajouter les nouvelles lignes
                    let i=0;
                    clients.forEach(function (client) {
                        ++i;
                        tableBody.append(`
                            <tr>
                                <td>${i}</td>
                                <td>${client.nom}</td>
                                <td>${client.prenom}</td>
                                <td>${client.email}</td>
                                <td>${client.sexe}</td>
                                <td>${client.telephone}</td>
                                <td>
                                    <button class="btn text-white bg-danger btn-sm" data-id="${client.id}" data-nom="${client.nom}" >
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    <button class="btn text-white btn-primary btn-sm" data-id="${client.id}" data-nom="${client.nom}">
                                        <i class="fa fa-edit"></i>
                                </td>
                            </tr>
                        `);
                    });
                }
            }
        });
    }
    let form = $('#formAddClient');
    // let tableBody = $('#categoriesTable tbody');
    // let intituleInput=document.querySelector('#intitule');
    // let btn=document.querySelector("#btnAddCategory");


     let table = $('#clientTable').DataTable();


    // Code JavaScript pour gérer l'ajout de catégorie
    form.submit(function (e) {
        e.preventDefault();

        let $btn = $("#btnAddClient");

        // 1️⃣ Désactiver et mettre l'icône de chargement
        // $btn.prop("disabled", true)
        //     .html('<span class="spinner-border spinner-border-sm me-2" role="status"></span>Envoi...');

        let client = {
            nom: $("#nom").val(),
            prenom: $("#prenom").val(),
            tel: $("#tel").val(),
            email: $("#email").val(),
            sexe: $("#sexe").val()
        };

        $.ajax({
            url: 'Controller/ClientController.php?action=add',
            type: 'post',
            data: client,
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
                // $btn.prop("disabled", false)
                //     .html('<i class="fa fa-plus-circle mx-2 text-white"></i>Enregistrer');
                // document.getElementById("formAddClient").reset();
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
            text: `Cette action supprimera le client "${nom}" définitivement.`,
            icon: 'warning',
            buttons: [true, 'Supprimer'],
            dangerMode: true,
        }).then(function(willDelete) {
            if (willDelete) {
                $.ajax({
                    url: 'Controller/ClientController.php?action=delete&id=' + id,
                    type: 'post',
                    success: function(response) {
                        // alert(response);
                        let responseParsed = JSON.parse(response);
                        if (responseParsed.success) {
                            swal({
                                title: 'Supprimé !',
                                text: `Client ${nom} supprimé avec succès.`,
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
        if($(e.target).closest('button').hasClass('bg-danger')) {
            let button = $(e.target).closest('button');
            let id=button.data('id');
            let nom=button.data('nom');

            deleteCategorie(id, nom);
        }
    });
})