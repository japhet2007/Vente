$(function () {
    let form = $('#formAddPersonnel');
    let tableBody = $('#personnelBody');
    // let intituleInput=document.querySelector('#intitule');
    // let btn=document.querySelector("#btnAddCategory");

    // $("#tableau").DataTable();

    function loadDatas() {
        //Affichage des categories
        $.ajax({
            url: 'Controller/PersonnelController.php?action=findAll',
            type: 'get',
            success: function (response) {
                console.log(response);
                let responseParsed = JSON.parse(response);
                if (responseParsed.success) {
                    let personnels = responseParsed.personnels;
                    let tableBody = $('#personnelBody');
                    tableBody.empty();
                    let i = 0;
                    // Ajout dynamique du thead
                    let userRole = window.userRole || 'user';
                    let theadHtml = `<tr><thead>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Prenom</th>
                        <th>Email</th>
                        <th>Sexe</th>
                        <th>Role</th>
                        <th>Telephone</th>`;
                    if (userRole === 'admin' || userRole === 'personnel') {
                        theadHtml += `<th class="action-col">Action</th>`;
                    }
                    theadHtml += `</thead></tr>`;
                    tableBody.prepend(theadHtml);

                    personnels.forEach(function (personnel) {
                        ++i;
                        let rowHtml = `<tr>
                            <td>${i}</td>
                            <td>${personnel.nom}</td>
                            <td>${personnel.prenom}</td>
                            <td>${personnel.email}</td>
                            <td>${personnel.sexe}</td>
                            <td>${personnel.role}</td>
                            <td>${personnel.telephone}</td>`;
                        if (userRole === 'admin' || userRole === 'personnel') {
                            rowHtml += `<td>
                                <button class="btn btn-danger btn-sm" data-id="${personnel.id}" data-nom="${personnel.nom}" >
                                    <i class="fa fa-trash"></i>
                                </button>
                                <button class="btn btn-primary btn-sm" data-id="${personnel.id}" data-nom="${personnel.nom}">
                                    <i class="fa fa-edit"></i>
                                </button>
                            </td>`;
                        }
                        rowHtml += `</tr>`;
                        tableBody.append(rowHtml);
                    });
                }
            }
        });
    }

    //  let table = $('#categoriesTable').DataTable();


    // Code JavaScript pour gérer l'ajout de catégorie
    form.submit(function (e) {
        e.preventDefault();

        let $btn = $("#btnAddPersonnel");

        // 1️⃣ Désactiver et mettre l'icône de chargement
        // $btn.prop("disabled", true)
        //     .html('<span class="spinner-border spinner-border-sm me-2" role="status"></span>Envoi...');

                    // Supposons que le rôle est stocké dans une variable JS, par exemple:
                    let userRole = window.userRole || 'user'; // À adapter selon ton contexte

                    let thead = $('#personnelTable thead tr');
                    if (userRole === 'admin' || userRole === 'personnel') {
                        if (thead.find('th.action-col').length === 0) {
                            thead.append('<th class="action-col">Action</th>');
                        }
                    }
        let formData = new FormData(this);

        $.ajax({
            url: 'Controller/PersonnelController.php?action=add',
            type: 'post',
            data: formData,
            contentType: false,
            processData: false,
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
                    // loadDatas();
                    // $("#mon_modal").modal("hide");
                    // $btn.prop("disabled", false)
                    // .html('<i class="fa fa-plus-circle mx-2 text-white"></i>Enregistrer');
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


                document.getElementById("formAddPersonnel").reset();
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
            text: `Cette action supprimera le personnel "${nom}" définitivement.`,
            icon: 'warning',
            buttons: [true, 'Supprimer'],
            dangerMode: true,
        }).then(function (willDelete) {
            if (willDelete) {
                $.ajax({
                    url: 'Controller/PersonnelController.php?action=delete&id=' + id,
                    type: 'post',
                    success: function (response) {
                        let responseParsed = JSON.parse(response);
                        console.log(response);
                        if (responseParsed.status === 'success' || responseParsed.success) {
                            swal({
                                title: 'Supprimé !',
                                text: `Personnel "${nom}" supprimé avec succès.`,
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
        if ($(e.target).closest('button').hasClass('btn-danger')) {
            let button = $(e.target).closest('button');
            let id = button.data('id');
            let nom = button.data('nom');

            deleteCategorie(id, nom);
        }
    });
})