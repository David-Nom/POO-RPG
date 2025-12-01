<?php
require __DIR__ . '/../vendor/autoload.php';

use Rpg\Armes\ArcLong;
use Rpg\Armes\DaguesJumelles;
use Rpg\Armes\Epee;
use Rpg\Armes\HacheDeGuerre;
use Rpg\Races\Elfe;
use Rpg\Races\Orc;
use Rpg\Personnage;

// 1. Armes (une pour chacun)
$arcElfe = new ArcLong(
    "Arc de Tapette",
    "l'arc dune tapette.www.fr",
    "Charisme.fr",
    2,
    5,
    34,
);

$hacheOrc = new HacheDeGuerre(
    "Hache de Guerre Triple Kebab",
    "Hache orc couverte de sauce piquante douteuse.",
    "hache de guerre",
    4,
    10,
    0.8
);

// 2. Races
$raceElfe = new Elfe(
    "Elfe du vide",//nom
    "danse comme un arbre",
    ['force' => +4, 'constitution' => +2],
    "Coton tige",

);

$raceOrc = new Orc(
    "Le Tueur 🪓",
    "Crie, boit, et frappe… pas forcément dans cet ordre.",
    ['force' => +4, 'constitution' => +2],
    "Rugissement sauvage"
);

// 3. Personnages
$elfe = new Personnage("Légolax le Sans-Gluten", $raceElfe);
$orc  = new Personnage("Gorgash Casse-Banquise", $raceOrc);

// 4. Équipement des armes
$elfe->equiperArme($arcElfe);
$orc->equiperArme($hacheOrc);

// 5. Un peu d'XP (facultatif)
$elfe->gagnerExperience(30);
$orc->gagnerExperience(20);

// 6. Affichage des fiches de départ
echo "=== DÉBUT DU COMBAT ===" . PHP_EOL;
$elfe->afficherFiche();
$orc->afficherFiche();

$tour = 1;
$maxTours = 10;

// 7. Combat simple, uniquement avec les armes
while ($elfe->estVivant() && $orc->estVivant() && $tour <= $maxTours) {
    echo PHP_EOL . "----- Tour $tour -----" . PHP_EOL;

    if ($tour % 2 === 1) {
        // Tour de l'elfe
        echo "[Légolax] " . $elfe->attaquer(cible: $orc) . PHP_EOL;
    } else {
        // Tour de l'orc
        echo "[Gorgash] " . $orc->attaquer(cible: $elfe) . PHP_EOL;
    }

    // Affichage des PV après chaque tour
    echo "PV {$elfe->getNom()} : {$elfe->getPvActuels()} / {$elfe->getPvMax()}" . PHP_EOL;
    echo "PV {$orc->getNom()}  : {$orc->getPvActuels()} / {$orc->getPvMax()}" . PHP_EOL;

    if (!$elfe->estVivant() || !$orc->estVivant()) {
        break;
    }

    $tour++;
}

// 8. Résultat du combat
echo PHP_EOL . "=== FIN DU COMBAT ===" . PHP_EOL;

if (!$elfe->estVivant() && !$orc->estVivant()) {
    echo "Match nul : ils se sont mis KO mutuellement." . PHP_EOL;
} elseif (!$elfe->estVivant()) {
    echo "{$orc->getNom()} gagne le combat !" . PHP_EOL;
} elseif (!$orc->estVivant()) {
    echo "{$elfe->getNom()} gagne le combat !" . PHP_EOL;
} else {
    echo "Personne n'est KO, ils décident d'aller boire un coup." . PHP_EOL;
}
