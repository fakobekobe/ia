// Les variables locales
let P_URL = 'configuration';
let NOM_FORM = "type_form";

// Action ajouter
function action_ajouter(
    NOM_FORMULAIRE = 'form_type',
    NOM_BTN_AJOUTER = 'ajouter'
) {
    // Les variables globales
    let loader = $('#bloc-loader');

    let btn = $('#' + NOM_BTN_AJOUTER);

    btn.on('click', function (e) {
        e.preventDefault();
        // Affichage du chargement
        imageChargement(loader, 'flex');

        let form = $('#' + NOM_FORMULAIRE);
        let URL = form[0].action;
        let data = new FormData(form[0]);
        fetch(URL, {
            method: 'POST',
            body: data,
        })
            .then(reponse => reponse.json())
            .then(json => traitementJson(json));
    });

    // Fonction de gestion du traitement du retour des données json du fetch
    function traitementJson(data) {
        // Annulation du chargement
        imageChargement(loader, 'none');
        switch (data.code) {
            case 'SUCCES':
                traitement_succes();
                break;
        }
    };

    const traitement_succes = function () {

        let title = 'Enregistrement !';
        let text = 'Votre enregistrement a été effectué avec succès.';

        Swal.fire({
            title: title,
            text: text,
            icon: "success",
            timer: 1500
        });

    };
}

// Action check
function action_check(URL) {

    let $form = new FormData();
    const URL_FETCH = "/" + URL + "/check";
    fetch(URL_FETCH, {
        method: 'POST',
        body: $form
    })
        .then(reponse => reponse.json())
        .then(json => traitementJson(json))
        ;

    const traitementJson = function (data) {
        switch (data.code) {
            case 'SUCCES':
                traitement_succes(data.data);
                break;
        }
    };

    // Définition des fonctions
    const traitement_succes = function (objet) {
        let champ = null;

        // On initialise les champs avec la données
        $.each(objet, function (label, valeur) {

            champ = document.getElementById(label);
            if (champ.nodeName.toLowerCase() == 'input') {
                if (champ.getAttribute('type') == 'checkbox') {
                    if (valeur) {
                        champ.setAttribute('checked', 'checked');
                    }
                } else {
                    champ.value = valeur;
                }
            }
        });
    };
}

action_ajouter();

action_check(P_URL);



