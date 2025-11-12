$(function () {
    // Autocomplétion pour le champ nom du client
    let nomInput = $('#nom');
    let suggestionsBox = $('<div id="nomSuggestions" class="autocomplete-suggestions"></div>').css({
        position: 'absolute',
        zIndex: 1000,
        background: '#fff',
        border: '1px solid #ccc',
        width: nomInput.outerWidth()
    }).hide();
    nomInput.after(suggestionsBox);

    nomInput.on('input', function () {
        let query = $(this).val();
        if (query.length < 2) {
            suggestionsBox.hide();
            return;
        }
        $.ajax({
            url: 'Controller/ClientController.php?action=search&name=' + encodeURIComponent(query),
            type: 'get',
            success: function (response) {
                let responseParsed = JSON.parse(response);
                if (responseParsed.success && responseParsed.clients.length > 0) {
                    suggestionsBox.empty();
                    responseParsed.clients.forEach(function (client) {
                        let item = $('<div class="suggestion-item"></div>').text(client.nom + ' ' + client.prenom);
                        item.data('client', client);
                        suggestionsBox.append(item);
                    });
                    suggestionsBox.show();
                } else {
                    suggestionsBox.hide();
                }
            }
        });
    });

    // Sélection d'une suggestion
    suggestionsBox.on('click', '.suggestion-item', function () {
        let client = $(this).data('client');
        nomInput.val(client.nom);
        $('#prenom').val(client.prenom);
        $('#tel').val(client.telephone);
        $('#email').val(client.email);
        $('#sexe').val(client.sexe);
        suggestionsBox.hide();
    });

    // Masquer les suggestions si on clique ailleurs
    $(document).on('click', function (e) {
        if (!$(e.target).closest('#nom, #nomSuggestions').length) {
            suggestionsBox.hide();
        }
    });
});

/* Ajoutez ce CSS dans votre fichier style.css :
.autocomplete-suggestions {
    max-height: 200px;
    overflow-y: auto;
    border-radius: 4px;
}
.suggestion-item {
    padding: 8px;
    cursor: pointer;
}
.suggestion-item:hover {
    background: #e9ecef;
}
*/
