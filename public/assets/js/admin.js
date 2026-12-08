/* =====================================================================
   SRH - Scripts de l'administration
   Les contrôles importants sont TOUJOURS refaits côté serveur (PHP).
   ===================================================================== */
(function () {
    'use strict';

    document.documentElement.classList.add('js');

    document.addEventListener('DOMContentLoaded', function () {
        menuLateral();
        confirmations();
        soumissionAuto();
        afficherMotDePasse();
        copier();
        formulairePublication();
    });

    /* ---------- Menu latéral sur mobile ---------- */
    function menuLateral() {
        var barre = document.getElementById('barre-laterale');
        var voile = document.querySelector('.barre-voile');
        if (!barre) return;

        function basculer(ouvrir) {
            barre.classList.toggle('ouverte', ouvrir);
            if (voile) voile.classList.toggle('visible', ouvrir);
        }
        document.querySelectorAll('[data-ouvrir-menu]').forEach(function (b) {
            b.addEventListener('click', function () { basculer(true); });
        });
        document.querySelectorAll('[data-fermer-menu]').forEach(function (b) {
            b.addEventListener('click', function () { basculer(false); });
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') basculer(false);
        });
    }

    /* ---------- Confirmation avant suppression / désactivation ---------- */
    function confirmations() {
        document.querySelectorAll('form[data-confirmer]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                if (!window.confirm(form.getAttribute('data-confirmer'))) e.preventDefault();
            });
        });
    }

    function soumissionAuto() {
        document.querySelectorAll('[data-soumission-auto]').forEach(function (liste) {
            liste.addEventListener('change', function () { liste.form.submit(); });
        });
    }

    /* ---------- Bouton "œil" pour afficher le mot de passe ---------- */
    function afficherMotDePasse() {
        document.querySelectorAll('[data-afficher-mdp]').forEach(function (bouton) {
            var champ = document.getElementById(bouton.getAttribute('data-afficher-mdp'));
            bouton.addEventListener('click', function () {
                var visible = champ.type === 'text';
                champ.type = visible ? 'password' : 'text';
                bouton.setAttribute('aria-label', visible ? 'Afficher le mot de passe' : 'Masquer le mot de passe');
            });
        });
    }

    /* ---------- Copier le mot de passe temporaire ---------- */
    function copier() {
        document.querySelectorAll('[data-copier]').forEach(function (bouton) {
            bouton.addEventListener('click', function () {
                var texte = document.getElementById(bouton.getAttribute('data-copier')).textContent;
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(texte).then(function () {
                        bouton.textContent = 'Copié !';
                        setTimeout(function () { bouton.textContent = 'Copier'; }, 2000);
                    });
                }
            });
        });
    }

    /* ---------- Formulaire de publication ---------- */
    function formulairePublication() {
        var form = document.querySelector('[data-formulaire-publication]');
        if (!form) return;

        // 1. Afficher le champ "fichier" ou "lien" selon le type choisi
        var radios = form.querySelectorAll('[data-choix-type]');
        var blocFichier = form.querySelector('[data-type-bloc="fichier"]');
        var blocLien = form.querySelector('[data-type-bloc="lien"]');
        var champUrl = form.querySelector('#url');
        function majType() {
            var type = form.querySelector('[data-choix-type]:checked');
            type = type ? type.value : 'fichier';
            blocFichier.hidden = type !== 'fichier';
            blocLien.hidden = type === 'fichier';
            champUrl.placeholder = type === 'youtube' ? 'https://www.youtube.com/watch?v=…' : 'https://';
        }
        radios.forEach(function (r) { r.addEventListener('change', majType); });
        majType();

        // 2. Zone de dépôt du fichier : nom, taille, glisser-déposer
        var champFichier = form.querySelector('#fichier');
        var zone = form.querySelector('.zone-depot');
        var libelle = form.querySelector('[data-nom-fichier]');
        var tailleMax = parseInt(champFichier.getAttribute('data-taille-max'), 10);
        var extensions = ['pdf', 'doc', 'docx', 'ppt', 'pptx'];

        function majFichier() {
            var f = champFichier.files[0];
            zone.classList.remove('choisi');
            if (!f) return;
            var ext = f.name.split('.').pop().toLowerCase();
            if (extensions.indexOf(ext) === -1) {
                libelle.textContent = 'Format non autorisé : choisissez un PDF, DOC, DOCX, PPT ou PPTX.';
                champFichier.value = '';
                return;
            }
            if (f.size > tailleMax) {
                libelle.textContent = 'Fichier trop volumineux (' + (f.size / 1048576).toFixed(1) + ' Mo).';
                champFichier.value = '';
                return;
            }
            libelle.textContent = f.name + ' · ' + (f.size / 1048576).toFixed(1) + ' Mo';
            zone.classList.add('choisi');
        }
        champFichier.addEventListener('change', majFichier);
        ['dragenter', 'dragover'].forEach(function (ev) {
            zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.add('survol'); });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.remove('survol'); });
        });
        zone.addEventListener('drop', function (e) {
            if (e.dataTransfer.files.length) {
                champFichier.files = e.dataTransfer.files;
                majFichier();
            }
        });

        // 3. Listes Filière → Niveau → Semestre pour réduire la liste des matières
        var listeMatieres = form.querySelector('#matiere_id');
        var options = Array.prototype.slice.call(listeMatieres.querySelectorAll('option[data-filiere]'));
        var selFiliere = form.querySelector('[data-filtre-niveau="filiere"]');
        var selNiveau = form.querySelector('[data-filtre-niveau="niveau"]');
        var selSemestre = form.querySelector('[data-filtre-niveau="semestre"]');

        function remplir(select, valeurs, libelleTous) {
            var actuelle = select.value;
            select.innerHTML = '';
            var tous = document.createElement('option');
            tous.value = '';
            tous.textContent = libelleTous;
            select.appendChild(tous);
            valeurs.forEach(function (v) {
                var o = document.createElement('option');
                o.value = v;
                o.textContent = v;
                if (v === actuelle) o.selected = true;
                select.appendChild(o);
            });
        }
        function uniques(liste, cle) {
            var vus = [];
            liste.forEach(function (o) {
                var v = o.getAttribute('data-' + cle);
                if (vus.indexOf(v) === -1) vus.push(v);
            });
            return vus;
        }
        function correspond(o, cle, valeur) {
            return !valeur || o.getAttribute('data-' + cle) === valeur;
        }
        function filtrer() {
            var f = selFiliere.value;
            remplir(selNiveau, uniques(options.filter(function (o) { return correspond(o, 'filiere', f); }), 'niveau'), 'Tous');
            var n = selNiveau.value;
            remplir(selSemestre, uniques(options.filter(function (o) {
                return correspond(o, 'filiere', f) && correspond(o, 'niveau', n);
            }), 'semestre'), 'Tous');
            var s = selSemestre.value;

            options.forEach(function (o) {
                var visible = correspond(o, 'filiere', f) && correspond(o, 'niveau', n) && correspond(o, 'semestre', s);
                o.hidden = !visible;
                o.disabled = !visible;
                if (!visible && o.selected) listeMatieres.value = '';
            });
            listeMatieres.querySelectorAll('optgroup').forEach(function (g) {
                g.hidden = !g.querySelector('option:not([hidden])');
            });
        }
        // Si une matière est déjà choisie, on pré-remplit les filtres correspondants
        var choisie = listeMatieres.selectedOptions && listeMatieres.selectedOptions[0];
        if (choisie && choisie.getAttribute('data-filiere')) {
            selFiliere.value = choisie.getAttribute('data-filiere');
            filtrer();
            selNiveau.value = choisie.getAttribute('data-niveau');
            filtrer();
            selSemestre.value = choisie.getAttribute('data-semestre');
        }
        filtrer();
        [selFiliere, selNiveau, selSemestre].forEach(function (s) { s.addEventListener('change', filtrer); });

        // 4. Éviter le double envoi (gros fichiers)
        form.addEventListener('submit', function () {
            var bouton = form.querySelector('[data-bouton-envoi]');
            setTimeout(function () {
                bouton.disabled = true;
                bouton.textContent = 'Envoi en cours…';
            }, 0);
        });
    }
})();
