/* ==========================================================
   Menu "Apparence" : mémorise les choix dans le navigateur (localStorage)
   et les applique sur <html>.
   À charger dans le <head> (sans defer) pour appliquer le thème
   avant l'affichage de la page, sans "flash" blanc.
   ========================================================== */
(function () {
    'use strict';

    var CLE = 'gravitas-apparence';
    var DEFAUT = { theme: 'auto', taille: 'standard' };
    var THEMES = ['clair', 'sepia', 'sombre', 'auto'];
    var TAILLES = ['petit', 'standard', 'grand'];
    var sombreSysteme = window.matchMedia('(prefers-color-scheme: dark)');

    function lire() {
        var prefs = { theme: DEFAUT.theme, taille: DEFAUT.taille };
        try {
            var stocke = JSON.parse(localStorage.getItem(CLE));
            if (stocke && THEMES.indexOf(stocke.theme) !== -1) prefs.theme = stocke.theme;
            if (stocke && TAILLES.indexOf(stocke.taille) !== -1) prefs.taille = stocke.taille;
        } catch (e) { /* stockage indisponible ou JSON invalide : valeurs par défaut */ }
        return prefs;
    }

    function ecrire(prefs) {
        try { localStorage.setItem(CLE, JSON.stringify(prefs)); } catch (e) { /* ignoré */ }
    }

    function appliquer(prefs) {
        var racine = document.documentElement;
        var bs;
        if (prefs.theme === 'auto') {
            bs = sombreSysteme.matches ? 'dark' : 'light';
        } else {
            bs = prefs.theme === 'sombre' ? 'dark' : 'light'; // sépia = base claire
        }
        racine.setAttribute('data-bs-theme', bs);
        racine.setAttribute('data-apparence', prefs.theme === 'sepia' ? 'sepia' : '');
        racine.setAttribute('data-taille', prefs.taille);
    }

    var prefs = lire();
    appliquer(prefs);

    // En mode "automatique", on suit le changement de thème du système en direct
    function surChangementSysteme() {
        if (prefs.theme === 'auto') appliquer(prefs);
    }
    if (sombreSysteme.addEventListener) {
        sombreSysteme.addEventListener('change', surChangementSysteme);
    } else if (sombreSysteme.addListener) {
        sombreSysteme.addListener(surChangementSysteme); // anciens navigateurs
    }

    // Branchement du menu une fois le HTML chargé
    document.addEventListener('DOMContentLoaded', function () {
        var panneau = document.getElementById('apparence-panel');
        if (!panneau) return; // page sans menu Apparence

        function cocher() {
            var t = panneau.querySelector('input[name="apparence-theme"][value="' + prefs.theme + '"]');
            var s = panneau.querySelector('input[name="apparence-taille"][value="' + prefs.taille + '"]');
            if (t) t.checked = true;
            if (s) s.checked = true;
        }
        cocher();

        panneau.addEventListener('change', function (e) {
            if (e.target.name === 'apparence-theme') prefs.theme = e.target.value;
            if (e.target.name === 'apparence-taille') prefs.taille = e.target.value;
            ecrire(prefs);
            appliquer(prefs);
        });

        var reset = document.getElementById('apparence-reset');
        if (reset) {
            reset.addEventListener('click', function () {
                prefs = { theme: DEFAUT.theme, taille: DEFAUT.taille };
                ecrire(prefs);
                appliquer(prefs);
                cocher();
            });
        }
    });
})();