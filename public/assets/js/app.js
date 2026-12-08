/* =====================================================================
   SRH - Scripts de l'espace public
   Tout fonctionne aussi sans JavaScript : ces scripts ne font
   qu'améliorer le confort (menu mobile, recherche instantanée, filtres).
   ===================================================================== */
(function () {
    'use strict';

    document.documentElement.classList.add('js');

    document.addEventListener('DOMContentLoaded', function () {
        menuMobile();
        apparitions();
        rechercheInstantanee();
        filtresMatiere();
        soumissionAuto();
    });

    /* ---------- Menu mobile ---------- */
    function menuMobile() {
        var bouton = document.querySelector('.nav-bascule');
        var nav = document.getElementById('nav-principale');
        if (!bouton || !nav) return;

        bouton.addEventListener('click', function () {
            var ouvert = nav.classList.toggle('ouverte');
            bouton.setAttribute('aria-expanded', ouvert ? 'true' : 'false');
            bouton.setAttribute('aria-label', ouvert ? 'Fermer le menu' : 'Ouvrir le menu');
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && nav.classList.contains('ouverte')) {
                nav.classList.remove('ouverte');
                bouton.setAttribute('aria-expanded', 'false');
                bouton.focus();
            }
        });
    }

    /* ---------- Apparition douce des cartes au défilement ---------- */
    function apparitions() {
        var elements = document.querySelectorAll('.apparition');
        if (!('IntersectionObserver' in window)) {
            elements.forEach(function (el) { el.classList.add('visible'); });
            return;
        }
        var observateur = new IntersectionObserver(function (entrees) {
            entrees.forEach(function (entree) {
                if (entree.isIntersecting) {
                    entree.target.classList.add('visible');
                    observateur.unobserve(entree.target);
                }
            });
        }, { rootMargin: '0px 0px -40px 0px' });
        elements.forEach(function (el, i) {
            el.style.transitionDelay = Math.min(i % 4, 3) * 60 + 'ms';
            observateur.observe(el);
        });
    }

    /* ---------- Recherche instantanée ---------- */
    function rechercheInstantanee() {
        document.querySelectorAll('[data-recherche-instantanee]').forEach(function (form) {
            var champ = form.querySelector('input[type="search"]');
            var boite = form.querySelector('.suggestions');
            var adresse = form.getAttribute('data-recherche-instantanee');
            var minuteur = null;
            var controleur = null;
            var index = -1;

            function fermer() {
                boite.hidden = true;
                boite.innerHTML = '';
                index = -1;
            }

            function element(balise, classe, texte) {
                var el = document.createElement(balise);
                if (classe) el.className = classe;
                if (texte !== undefined) el.textContent = texte; // textContent : protection XSS
                return el;
            }

            function afficher(donnees) {
                boite.innerHTML = '';
                index = -1;
                if (!donnees.resultats.length) {
                    boite.appendChild(element('div', 'suggestion-vide', 'Aucun résultat pour « ' + donnees.q + ' »'));
                } else {
                    donnees.resultats.forEach(function (r) {
                        var lien = element('a', 'suggestion');
                        lien.href = r.url;
                        lien.setAttribute('role', 'option');
                        var texte = element('span', 'suggestion-texte');
                        texte.appendChild(element('strong', '', r.titre));
                        texte.appendChild(element('small', '', r.sousTitre));
                        lien.appendChild(texte);
                        lien.appendChild(element('span', 'badge badge-neutre', r.categorie));
                        boite.appendChild(lien);
                    });
                    var tout = element('a', 'suggestion-tout', 'Voir tous les résultats');
                    tout.href = donnees.toutVoir;
                    boite.appendChild(tout);
                }
                boite.hidden = false;
            }

            champ.addEventListener('input', function () {
                var q = champ.value.trim();
                clearTimeout(minuteur);
                if (q.length < 2) { fermer(); return; }

                minuteur = setTimeout(function () {
                    if (controleur) controleur.abort();
                    controleur = 'AbortController' in window ? new AbortController() : null;
                    fetch(adresse + '?format=json&q=' + encodeURIComponent(q), {
                        headers: { 'Accept': 'application/json' },
                        signal: controleur ? controleur.signal : undefined
                    })
                        .then(function (r) { return r.ok ? r.json() : null; })
                        .then(function (d) { if (d && champ.value.trim() === q) afficher(d); })
                        .catch(function () { /* requête annulée ou hors ligne : on ignore */ });
                }, 220);
            });

            champ.addEventListener('keydown', function (e) {
                var liens = boite.querySelectorAll('.suggestion');
                if (boite.hidden || !liens.length) {
                    if (e.key === 'Escape') fermer();
                    return;
                }
                if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                    e.preventDefault();
                    index = (index + (e.key === 'ArrowDown' ? 1 : -1) + liens.length) % liens.length;
                    liens.forEach(function (l, i) { l.setAttribute('aria-selected', i === index ? 'true' : 'false'); });
                } else if (e.key === 'Enter' && index >= 0) {
                    e.preventDefault();
                    window.location.href = liens[index].href;
                } else if (e.key === 'Escape') {
                    fermer();
                }
            });

            document.addEventListener('click', function (e) {
                if (!form.contains(e.target)) fermer();
            });
        });
    }

    /* ---------- Filtres par catégorie (page matière) ---------- */
    function filtresMatiere() {
        var barre = document.querySelector('[data-filtres]');
        if (!barre) return;
        var blocs = document.querySelectorAll('[data-bloc]');

        barre.addEventListener('click', function (e) {
            var filtre = e.target.closest('[data-filtre]');
            if (!filtre) return;
            e.preventDefault();
            var choix = filtre.getAttribute('data-filtre');

            barre.querySelectorAll('[data-filtre]').forEach(function (f) {
                f.setAttribute('aria-selected', f === filtre ? 'true' : 'false');
            });
            blocs.forEach(function (bloc) {
                bloc.hidden = !(choix === 'toutes' || bloc.getAttribute('data-bloc') === choix);
            });
            if (window.history && history.replaceState) {
                history.replaceState(null, '', filtre.href);
            }
        });
    }

    /* ---------- Listes déroulantes qui filtrent dès le changement ---------- */
    function soumissionAuto() {
        document.querySelectorAll('[data-soumission-auto]').forEach(function (liste) {
            liste.addEventListener('change', function () { liste.form.submit(); });
        });
    }
})();
