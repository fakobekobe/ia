// Les variables locales
const P_URL = 'eleve',
    P_URL_REINSCRIRE = 'eleve/reinscrire',
    NOM_FORM_ELEVE = "form_type_eleve",
    NOM_FORM_CLASSE = "form_type_classe",
    BTN_CLASSE = "classe_eleve",
    BTN_REINSCRIRE = "reinscrire",
    CHECK = 'check',
    NOM_TABLE = "";


// Définition des fonctions d'action-------------
function action_affiche_liste(
    PREFIX_URL,
    NOM_FORMULAIRE,
    NOM_BTN_CLICK,
    NOM_BODY = 'bodyReinscrire',
    NOM_TABLEAU = 'dataTableReinscrire',
) {
    // Les variables globales
    const URL = "/" + PREFIX_URL;
    let loader = $('#bloc-loader');

    let btn = $('#' + NOM_BTN_CLICK);

    btn.on('click', function (e) {
        e.preventDefault();
        // Affichage du chargement
        imageChargement(loader, 'flex');

        let form = $('#' + NOM_FORMULAIRE);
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
                traitement_succes(data.data);
                break;

            case 'ECHEC':
                traitement_echec(data.erreurs);
                break;
        }
    };

    const traitement_succes = function (data) {

        // Les variables
        let body = $('#' + NOM_BODY);
        let corps = '';

        $.each(data, function (key, valeur) {
            corps += ` <tr>
                <td>
                    <div class="custom-control custom-checkbox small">
						<input type="checkbox" class="custom-control-input check" 
                        name="check${key}" id="check${key}" value="${valeur.id}">
                        <label class="custom-control-label" for="check${key}"></label>
					</div>
                </td>

                <td>
                    ${key + 1}
                </td>

                <td>
                    ${valeur.matricule}
                </td>

                <td>
                    ${valeur.nomComplet}
                </td>
            </tr>`;
        });

        body.html(corps);

        // On charge les nouvelles données avec la fonction de l'action liste
        //action_liste(URL_LISTE, NOM_TABLEAU);

    };

    const traitement_echec = function (erreurs) {
        Swal.fire({
            title: "Erreur",
            text: erreurs,
            icon: "error",
            timer: 3000
        });

    };

}

function action_reinscrire(
    PREFIX_URL,
    NOM_FORMULAIRE,
    NOM_BTN_CLICK,
    P_CHECK
) {
    // Les variables globales
    const URL = "/" + PREFIX_URL;
    let loader = $('#bloc-loader');

    let btn = $('#' + NOM_BTN_CLICK);

    btn.on('click', function (e) {
        e.preventDefault();
        // Affichage du chargement
        imageChargement(loader, 'flex');

        let form = $('#' + NOM_FORMULAIRE);
        let data = new FormData(form[0]);

        let liste_choix = getListeCheckbox(P_CHECK);
        // On ajoute les valeurs du tableau dans le tableau choix
        // pour éviter d'avoir une chaine en faisant data.append('choix', liste_choix);
        for (const valeur of liste_choix.values()) {
            data.append('choix[]', valeur);
        }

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
                traitement_succes(data.data);
                break;

            case 'ECHEC':
                traitement_echec(data.data);
                break;
        }
    };

    const traitement_succes = function (data) {
        Swal.fire({
            title: "Succès",
            text: data + " élève(s) inscrit(s) avec succès.",
            icon: "success",
            timer: 3000
        });
    };

    const traitement_echec = function (erreur) {
        Swal.fire({
            title: "Erreur",
            text: erreur,
            icon: "error",
            timer: 3000
        });
    };

}

function getListeCheckbox(check_groupe) {
    let groupes = $('.' + check_groupe);
    let liste = [];
    groupes.each(function (e) {
        if ($(this).is(':checked')) {
            liste.push($(this).val());
        }
    });

    return liste;
}

// Exécution de la fonction de l'action ajouter
action_affiche_liste(P_URL, NOM_FORM_ELEVE, BTN_CLASSE);
action_reinscrire(P_URL_REINSCRIRE, NOM_FORM_CLASSE, BTN_REINSCRIRE, CHECK);

check_box(CHECK);

// Ciblage onglet versement
function cible_onglet(P_BTN = "versement", NOM_TABLEAU = 'dataTableInscription') {
    // Les variables globales
    let table = $('#' + NOM_TABLEAU);

    table.on('click', '.' + P_BTN + 'Btn', function (e) {
        e.preventDefault();

        let inscription_tab = $('#inscription-tab'),
            versement_tab = $('#' + P_BTN + '-tab'),
            inscription = $('#inscription'),
            versement = $('#' + P_BTN),
            matricule = $('#' + P_BTN + '_type_form_matricule'),
            btn_matricule_versement = $('#btn_matricule_' + P_BTN);

        inscription_tab.removeClass('active');
        inscription_tab.attr('aria-selected', 'false');
        inscription.removeClass('show active');

        versement_tab.addClass('active');
        versement_tab.attr('aria-selected', 'true');
        versement.addClass('show active');

        // On initialise le champ
        matricule.val(this.dataset.matricule);
        btn_matricule_versement.trigger('click');
    });
}



// On lance les fonctions -------------------------
