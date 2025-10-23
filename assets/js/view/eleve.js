// Les variables locales
let P_URL = 'admin/eleve', 
NOM_FORM = "eleve_";

// Fonction redéfinies
function action_check_direct(PARM_URL, NOM_CHAMP, P_TABLE = "dataTable", NOM_BTN = 'ajouter') {
    let table = $('#' + P_TABLE);

    table.on('click', '.editBtn', function (e) {
        let $form = new FormData();
        const id = this.dataset.id;
        $form.append('id', id);
        let URL_FETCH = "/" + PARM_URL + "/check/" + id;

        // On sauvegarde et on modifie le bouton du formulaire
        let Btn = $('#' + NOM_BTN);
        texteBtn = Btn.html();
        Btn.html('<i class="typcn typcn-edit"></i> Modifier');

        fetch(URL_FETCH, {
            method: 'POST',
            body: $form
        })
            .then(reponse => reponse.json())
            .then(json => traitementJson(json));

        const traitementJson = function (data) {
            switch (data.code) {
                case 'SUCCES':
                    traitement_succes_check(data.objet, NOM_CHAMP);
                    break;
            }
        };
    });
}

//-----------------------------------

// Appel des fonctions d'action-------------

// Exécution de la fonction de l'action ajouter
action_ajouter(NOM_FORM, P_URL); 

// Exécution de la fonction de l'action liste
action_liste(P_URL);

// Exécution de la fonction de l'action supprimer
action_supprimer(P_URL);

// Exécution de la fonction de l'action check
action_check_direct(P_URL, NOM_FORM); 

