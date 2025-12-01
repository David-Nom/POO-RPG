<?php
namespace Rpg;

use Rpg\Interfaces\ArmeInterface;
use Rpg\Interfaces\CompetenceInterface;
use Rpg\Interfaces\RaceInterface;
class Personnage
{
    private string $nom;

    private RaceInterface $race;
    private ArmeInterface $arme;

    /** @var CompetenceInterface[] */
    private array $competence = [];

    private int $niveau = 0;
    private int $experience = 0;
    private int $pvMax = 100;
    private int $pvActuels = 20;
    private int $manaMax = 50;
    private int $manaActuels = 5;
    private array $statsBase = [];

    public function __construct(string $nom, RaceInterface $race)
    {
        $this->race = $race;
        $this->nom = $nom;
    }
    public function getNom(): string
    {
        return $this->nom;
    }
    public function getRace(): RaceInterface
    {
        return $this->race;
    }


    public function getNiveau(): int
    {
        return $this->niveau;
    }
    public function getStats(): array
    {
        return $this->statsBase;
    }
    public function getPvMax()
    {
        return $this->pvMax;
    }
    public function getManaMax(): int
    {
        return $this->manaMax;
    }
    public function equiperArme(ArmeInterface $arme): void
    {
        $this->arme = $arme;
    }
    public function apprendreCompetence(CompetenceInterface $competence): bool
    {
        $this->competence[] = $competence;
        return true;
    }

    public function utiliserCompetence(int $index, ?Personnage $cible = null): string
    {
        if (!isset($this->competence[$index])) {
            return "Compétence inconnue.";
        }

        if ($cible === null) {
            $cible = $this; // par défaut : sur soi (Soin, bouclier, etc.)
        }

        return $this->competence[$index]->utiliser($cible);
    }

    public function utiliserCapaciteRaciale(): string
    {
        return $this->race->utiliserCapacite();

    }
    public function attaquer(?Personnage $cible = null): string
    {
        if ($this->arme === null) {
            return "{$this->nom} n'a pas d'arme équipée.";
        }

        // Dégâts aléatoires en fonction de l'arme
        $degats = random_int($this->arme->getdegatsMin(), $this->arme->getdegatsMax());

        // Si on a une cible → vrai combat
        if ($cible !== null) {
            $cible->recevoirDegats($degats);
            return "{$this->nom} attaque {$cible->getNom()} avec {$this->arme->getNom()} et lui inflige $degats points de dégâts.";
        }

        // Ancien comportement (aucune cible, juste le texte de l'arme)
        return $this->arme->attaquer();
    }


    public function gagnerExperience(int $xp): void
    {
        $this->experience += $xp;
    }
    public function recevoirDegats(int $degats): void
    {
        $this->pvActuels -= $degats;

        if ($this->pvActuels < 0) {
            $this->pvActuels = 0;
        }
    }
    public function estVivant(): bool
    {
        return $this->pvActuels > 0;
    }

    public function getPvActuels(): int
    {
        return $this->pvActuels;
    }

    public function afficherFiche(): void
    {
        echo "===== Fiche de {$this->nom} =====" . PHP_EOL; // EOL = End Of Line => retour a la ligne
        echo "Nom    : " . $this->race->getNom() . PHP_EOL;
        echo "Niveau : {$this->niveau} (XP : {$this->experience})" . PHP_EOL;
        echo "PV     : {$this->pvActuels} / {$this->pvMax}" . PHP_EOL;
        echo "Mana   : {$this->manaActuels} / {$this->manaMax}" . PHP_EOL;

        echo "Arme   : ";
        if ($this->arme === null) {
            echo "aucune" . PHP_EOL;
        } else {
            echo $this->arme->getNom() . PHP_EOL;
            echo "Desc   : ";
            echo $this->arme->getDescription() . PHP_EOL;
        }
    }
}

?>