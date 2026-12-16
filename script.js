
const carte = document.getElementById("carte-celeste");

for (let i = 0; i < 25; i++) {

    const nuage = document.createElement("div");
    const espaceNuages = document.getElementById("nuages-nebuleuse");
    nuage.classList.add("nuage");

    // Position aléatoire
    nuage.style.left = (10 + Math.random() * 70) + "%";
    nuage.style.top = (10 + Math.random() * 70) + "%";

    // Taille aléatoire
    nuage.style.width = (25 + Math.random() * 25) + "vw";
    nuage.style.height = (15 + Math.random() * 20) + "vh";

    // Rotation et vitesse aléatoires
    nuage.style.setProperty("--angle", Math.random() * 360 + "deg");
    nuage.style.setProperty("--duree", (30 + Math.random() * 30) + "s");

    espaceNuages.appendChild(nuage);
}

/*const connaissances = [
    {
        titre: "Le fonctionnement des écosystèmes",
        domaine: "Nature",
        description: "Un écosystème est un ensemble composé d'êtres vivants et de leur environnement, qui interagissent constamment."
    },
    {
        titre: "Les mécanismes de la mémoire",
        domaine: "Esprit",
        description: "La mémoire permet au cerveau d'acquérir, de conserver et de récupérer des informations."
    },
    {
        titre: "La naissance des étoiles",
        domaine: "Cosmos",
        description: "Les étoiles naissent dans d'immenses nuages de gaz et de poussières appelés nébuleuses."
    },
    {
        titre: "Pourquoi rêvons-nous ?",
        domaine: "Sommeil & Rêves",
        description: "Les rêves sont des expériences vécues pendant le sommeil, qui mobilisent notamment notre mémoire et nos émotions."
    }
];
*/

// Nombre total d'étoiles sur la carte
const nombreEtoiles = 800;

// Création des étoiles
for (let i = 0; i < nombreEtoiles; i++) {

    const etoile = document.createElement("div");
    etoile.classList.add("etoile");

    // Position aléatoire
    etoile.style.left = Math.random() * 100 + "%";
    etoile.style.top = Math.random() * 100 + "%";

    // Les premières étoiles correspondent aux connaissances
    if (i < connaissances.length) {

        etoile.classList.add("remarquable");

        const connaissance = connaissances[i];

        etoile.addEventListener("click", function() {

            const fiche = document.getElementById("fiche-connaissance");

            document.getElementById("titre-connaissance").textContent =
                connaissance.titre;

            document.getElementById("domaine-connaissance").textContent =
                "Domaine : " + connaissance.domaine;

            document.getElementById("description-connaissance").textContent =
                connaissance.description;

            fiche.classList.remove("fiche-cachee");

            // Position de l'étoile
            const position = etoile.getBoundingClientRect();

            // Dimensions de la fiche
            const largeur = fiche.offsetWidth;
            const hauteur = fiche.offsetHeight;

            // Placer la fiche à droite ou à gauche
            let gauche = position.right + 15;

            if (gauche + largeur > window.innerWidth - 10) {
                gauche = position.left - largeur - 15;
            }

            // Garder la fiche dans l'écran
            gauche = Math.max(10, Math.min(gauche, window.innerWidth - largeur - 10));

            let haut = position.top + position.height / 2 - hauteur / 2;

            haut = Math.max(10, Math.min(haut, window.innerHeight - hauteur - 10));

            fiche.style.left = gauche + "px";
            fiche.style.top = haut + "px";
        });

    } else {

        // Étoiles décoratives
        if (Math.random() < 0.56) {
            etoile.classList.add("petite");
        } 

        else {
            etoile.classList.add("moyenne");
        }
    }

    // Scintillement aléatoire
    etoile.style.setProperty(
        "--duree",
        (2 + Math.random() * 4) + "s"
    );

    carte.appendChild(etoile);
}

// Fermeture de la fiche
document.getElementById("fermer-fiche").addEventListener("click", function() {
document.getElementById("fiche-connaissance").classList.add("fiche-cachee");
});

// Déplacement de la carte céleste

const monde = document.getElementById("monde-celeste");

let deplacementActif = false;

let positionX = 0;
let positionY = 0;

// Gestion du zoom

let zoom = 1;

const zoomMinimum = 0.5;
const zoomMaximum = 2.5;
const vitesseZoom = 0.1;

// Appliquer le zoom et le déplacement
function actualiserCarte() {

    monde.style.transform =`translate(${positionX}px, ${positionY}px) scale(${zoom})`;
}



// Zoomer
function zoomer() {
    zoom = Math.min(zoom + vitesseZoom, zoomMaximum);
    actualiserCarte();
}

// Dézoomer
function dezoomer() {
    zoom = Math.max(zoom - vitesseZoom, zoomMinimum);
    actualiserCarte()
}



// Bouton pour zoomer
document.getElementById("zoom-plus").addEventListener("click", function() {
    zoomer();
});

// Bouton pour dézoomer
document.getElementById("zoom-moins").addEventListener("click", function() {
    dezoomer();
});

// Zoom avec les touches du clavier
document.addEventListener("keydown", function(e) {

    if (e.key === "+" || e.key === "=") {
        zoomer();
    }

    if (e.key === "-") {
        dezoomer();
    }

});

// Zoom avec la molette de la souris
document.getElementById("vue-celeste").addEventListener("wheel", function(e) {

    e.preventDefault();

    if (e.deltaY < 0) {
        zoomer();
    } else {
        dezoomer();
    }

}, { passive: false });

let origineX = 0;
let origineY = 0;

// Début du déplacement
monde.addEventListener("mousedown", function(e) {

    // Ne pas déplacer la carte lorsqu'on clique sur une étoile
    if (e.target.classList.contains("etoile")) {
        return;
    }

    deplacementActif = true;

    origineX = e.clientX - positionX;
    origineY = e.clientY - positionY;

});

// Déplacement de la souris
document.addEventListener("mousemove", function(e) {

    if (!deplacementActif) return;

    positionX = e.clientX - origineX;
    positionY = e.clientY - origineY;

    actualiserCarte();

});

// Fin du déplacement
document.addEventListener("mouseup", function() {

    deplacementActif = false;

});
