
$(function () {
    // alert();
    let form = $('#addCategorieForm');
    let tableBody = $('#categoriesTable tbody');

    $('#categoriesTable').DataTable();

    // // Code JavaScript pour gérer l'ajout de catégorie
    form.submit(function (e) {
        e.preventDefault();

        let intitule = $("#intitule").val();


        let categorie = {
            intitule: intitule
        }

        $.ajax({
            url: 'Controller/CategorieController.php?action=add',
            type: 'post',
            data: categorie,
            success: function (response) {
                let responseParsed = JSON.parse(response);
                if (responseParsed.success) {

                    swal({
                        title: '☆ Succès',
                        text: `Catégorie "${categorie.intitule}" ajoutée avec succès`,
                        icon: 'success',
                        confirmButtonText: 'OK',
                        // confirmButtonColor: '#0a4afc',
                        button: {
                            text: "COMPRIS",
                            className: "btn-custom"
                        },
                        timer: 2000
                    });
                    loadDatas();
                    $("#mon_modal").modal("hide");
                } else {
                    swal({
                        title: 'Erreur',
                        text: responseParsed.message,
                        icon: 'error',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#0a4afc',
                        timer: 3000
                    });
                }
            }
        });

    });

    loadDatas();

     function deleteCategorie(id, nom) {
        swal({
            title: 'Êtes-vous sûr ?',
            text: `Cette action supprimera la catégorie ${nom} définitivement.`,
            icon: 'warning',
            buttons: [true, 'Supprimer'],
            dangerMode: true,
        }).then(function(willDelete) {
            if (willDelete) {
                $.ajax({
                    url: 'Controller/CategorieController.php?action=delete&id=' + id,
                    type: 'post',
                    success: function(response) {
                        let responseParsed = JSON.parse(response);
                        if (responseParsed.status === 'success' || responseParsed.success) {
                            swal({
                                title: 'Supprimé !',
                                text: `Catégorie ${nom} supprimée avec succès.`,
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

    function loadDatas() {
        //Affichage des categories
        $.ajax({
            url: 'Controller/CategorieController.php?action=findAll',
            type: 'get',
            // dataType: "application/json",
            success: function (response) {
                let responseParsed=JSON.parse(response);
                console.log(responseParsed);
                if (responseParsed.success) {
                    let categories = responseParsed.categories;
                    // console.log(categories);
                    let tableBody = $('#categoriesTable tbody');

                    tableBody.empty(); // Vide le corps du tableau avant d'ajouter les nouvelles lignes
                    let i=0;
                    categories.forEach(function (categorie) {
                        ++i;
                        tableBody.append(`
                            <tr>
                                <td>${i}</td>
                                <td>${categorie.nom}</td>
                                <td>
                                    <button class="btn btn-danger btn-sm" data-id="${categorie.id}" data-nom="${categorie.nom}" >
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    <button class="btn btn-primary btn-sm" data-id="${categorie.id}" data-nom="${categorie.nom}">
                                        <i class="fa fa-edit"></i>
                                </td>
                            </tr>
                        `);
                    });
                }else{
                    alert("mauvais");
                }
            }
        });
    }


    // Fonction pour supprimer une catégorie
   
    tableBody.click(function (e) {
        if($(e.target).closest('button').hasClass('btn-danger')) {
            let button = $(e.target).closest('button');
            let id=button.data('id');
            let nom=button.data('nom');

            deleteCategorie(id, nom);
        }
    });


})