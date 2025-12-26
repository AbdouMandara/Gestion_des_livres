document.addEventListener('DOMContentLoaded', () => {
    // Sélection des éléments du DOM nécessaires pour le carrousel
    const caroussel = document.querySelector('.caroussel'); // Le conteneur des diapositives
    const diapositives = document.querySelectorAll('.cart'); // Toutes les diapositives (cartes)
    const boutonPrecedent = document.querySelector('.prev-btn'); 
    const boutonSuivant = document.querySelector('.next-btn'); 
    const barreProgression = document.querySelector('.progress-bar'); 
    const texteProgression = document.querySelector('.progress-text'); 

    let indexActuel = 0; // L'index de la diapositive actuellement affichée (commence à 0)
    const nombreTotalDiapositives = diapositives.length; // Le nombre total de diapositives
    let intervalleAutoPlay; // Variable pour stocker l'intervalle de lecture automatique

    /**
     * Fonction pour mettre à jour l'affichage du carrousel
     * Cette fonction déplace le carrousel, met à jour la barre de progression et le texte.
     */
    function mettreAJourCaroussel() {
        // Déplace le carrousel horizontalement pour afficher la diapositive actuelle
        caroussel.style.transform = `translateX(-${indexActuel * 100}%)`;
        
        // Calcule le pourcentage de progression
        const progression = ((indexActuel + 1) / nombreTotalDiapositives) * 100;
        // Met à jour la largeur de la barre de progression via une variable CSS
        barreProgression.style.setProperty('--progress-width', `${progression}%`);
        
        // Met à jour le texte de progression (ex: "1 / 3")
        texteProgression.textContent = `${indexActuel + 1} / ${nombreTotalDiapositives}`;

        // Réinitialise les animations pour la diapositive actuelle afin qu'elles se rejouent
        const diapositiveActuelle = diapositives[indexActuel];
        // Sélectionne les éléments animés dans la diapositive actuelle
        const elementsAnimes = diapositiveActuelle.querySelectorAll('.titre_du_livre, .detail_du_livre, .description_du_livre');
        
        elementsAnimes.forEach(el => {
            el.style.animation = 'none'; // Supprime l'animation
            el.offsetHeight; /* Déclenche un "reflow" pour forcer le navigateur à recalculer le style */
            el.style.animation = null; // Réapplique l'animation définie dans le CSS
        });
    }

    /**
     * Fonction pour passer à la diapositive suivante
     */
    function diapositiveSuivante() {
        // Calcule l'index suivant (boucle au début si on est à la fin)
        indexActuel = (indexActuel + 1) % nombreTotalDiapositives;
        mettreAJourCaroussel();
    }

    /**
     * Fonction pour passer à la diapositive précédente
     */
    function diapositivePrecedente() {
        // Calcule l'index précédent (boucle à la fin si on est au début)
        indexActuel = (indexActuel - 1 + nombreTotalDiapositives) % nombreTotalDiapositives;
        mettreAJourCaroussel();
    }

    /**
     * Fonction pour démarrer la lecture automatique
     * Change de diapositive toutes les 4 secondes (1000 ms)
     */
    function demarrerAutoPlay() {
        intervalleAutoPlay = setInterval(diapositiveSuivante, 4000);
    }

    /**
     * Fonction pour réinitialiser la lecture automatique
     * Utile quand l'utilisateur interagit manuellement avec les boutons
     */
    function reinitialiserAutoPlay() {
        clearInterval(intervalleAutoPlay); // Arrête l'intervalle en cours
        demarrerAutoPlay(); // Redémarre un nouvel intervalle
    }

    // Écouteurs d'événements pour les boutons
    boutonSuivant.addEventListener('click', () => {
        diapositiveSuivante();
        reinitialiserAutoPlay(); // Relance le minuteur après une action manuelle
    });

    boutonPrecedent.addEventListener('click', () => {
        diapositivePrecedente();
        reinitialiserAutoPlay(); // Relance le minuteur après une action manuelle
    });

    // Initialisation du carrousel au chargement de la page
    mettreAJourCaroussel();
    demarrerAutoPlay();

    // Gestion du menu contextuel (3 points)
    const menusContextuels = document.querySelectorAll('.menu-contextuel-container');

    menusContextuels.forEach(container => {
        const boutonTroisPoints = container.querySelector('.trois-points');
        const menuOptions = container.querySelector('.menu-options');

        boutonTroisPoints.addEventListener('click', (e) => {
            e.stopPropagation(); // Empêche la propagation pour ne pas fermer immédiatement
            
            // Fermer tous les autres menus ouverts
            document.querySelectorAll('.menu-options.active').forEach(menu => {
                if (menu !== menuOptions) {
                    menu.classList.remove('active');
                }
            });

            // Basculer l'état du menu actuel
            menuOptions.classList.toggle('active');
        });
    });

    // Fermer le menu si on clique ailleurs sur la page
    document.addEventListener('click', () => {
        document.querySelectorAll('.menu-options.active').forEach(menu => {
            menu.classList.remove('active');
        });
    });

    // Gestion du Modal A Propos
    const lienAPropos = document.getElementById('apropos');
    const overlayAPropos = document.getElementById('overlay-apropos');
    const closeBtn = document.querySelector('.close-btn');

    if (lienAPropos && overlayAPropos && closeBtn) {
        // Ouvrir le modal
        lienAPropos.addEventListener('click', (e) => {
            e.preventDefault(); // Empêche le comportement par défaut si c'était un lien
            overlayAPropos.classList.add('active');
            document.body.style.overflow = 'hidden'; // Empêche le défilement du body
        });

        // Fermer le modal avec le bouton croix
        closeBtn.addEventListener('click', () => {
            overlayAPropos.classList.remove('active');
            document.body.style.overflow = ''; // Réactive le défilement
        });

        // Fermer le modal en cliquant en dehors du contenu
        overlayAPropos.addEventListener('click', (e) => {
            if (e.target === overlayAPropos) {
                overlayAPropos.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    }
});
