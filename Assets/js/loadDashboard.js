$(function () {
    $.ajax({
        url: "Controller/VenteController.php?action=count",
        method: "get",
        success: function (response) {
            let responseParsed = JSON.parse(response);
            $("#orders-count").text(responseParsed.number.total);
            // console.log(responseParsed.number);
        },
        error: function (xhr) {
            alert("Erreur lors du chargement des ventes");
        }
    })
    $.ajax({
        url: "Controller/ProduitController.php?action=count",
        method: "get",
        success: function (response) {
            let responseParsed = JSON.parse(response);
            $("#products-count").text(responseParsed.number.total);
            // console.log(responseParsed.number);
        },
        error: function (xhr) {
            alert("Erreur lors du chargement des produits");
        }
    })
    $.ajax({
        url: "Controller/ClientController.php?action=count",
        method: "get",
        success: function (response) {
            let responseParsed = JSON.parse(response);
            $("#clients-count").text(responseParsed.number.total);
            // console.log(responseParsed.number);
        },
        error: function (xhr) {
            alert("Erreur lors du chargement des clients");
        }
    })
    $.ajax({
        url: "Controller/ProduitController.php?action=countLowStock",
        method: "get",
        success: function (response) {
            let responseParsed = JSON.parse(response);
            $("#alerts-count").text(responseParsed.number.total);
            // console.log(responseParsed.number);
        },
        error: function (xhr) {
            alert("Erreur lors du chargement des clients");
        }
    })
    $.ajax({
        url: "Controller/ProduitController.php?action=ProductsWithLowStock",
        method: "get",
        success: function (response) {
            console.log(response);
            let responseParsed = JSON.parse(response);
            let raw = responseParsed.productsLow;
            // let i = 0;
            // if (Array.isArray(raw)) {
                let tableBody = $('#tableLowStock');
                tableBody.empty();
                let i = 0;
                raw.forEach(function (v) {
                    ++i;
                    tableBody.append(`
                        <tr>
                            <td class="text-dark">${v.nom}</td>
                            <td class="text-danger">${v.quantite_stock}</td>
                        </tr>
                    `);
                });
            // }else{
            //     console.log("IT's not an array");
            // }

            // $("#alerts-count").text(responseParsed.number.total);
            // console.log("aaa" + typeof (tab));

        },
        error: function (xhr) {
            alert("Erreur lors du chargement des clients");
        }
    })
    $.ajax({
        url: "Controller/VenteController.php?action=getLastVente",
        method: "get",
        success: function (response) {
            console.log(response);
            let responseParsed = JSON.parse(response);
            let raw = responseParsed.lastSells;
            // let tableBody = $('#tableLastSells');
            let tab=[response];
            // tableBody.empty(); // Vide le corps du tableau avant d'ajouter les nouvelles lignes
            // let i = 0;
            // if (Array.isArray(raw)) {
                let tableBody = $('#tableLastSells');
                tableBody.empty();
                let i = 0;
                raw.forEach(function (v) {
                    console.log(v+i);
                    ++i;
                    tableBody.append(`
                        <tr>
                            <td>${i}</td>
                            <td>${v.nomclient}</td>
                            <td>${v.date_vente}</td>
                            <td>${v.total}</td>
                            <td><span class="badge bg-success">${v.statut}</span></td>
                        </tr>
                    `);
                });
            // }else{
            //     console.log("IT's not an array");
            // }

            // $("#alerts-count").text(responseParsed.number.total);
            // console.log("aaa" + typeof (tab));

        },
        error: function (xhr) {
            alert("Erreur lors du chargement des clients");
        }
    })
})