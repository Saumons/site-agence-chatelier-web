<?php

namespace App\DTO;

use App\BDD\entity\TypeProjetEntity;

/**
 * Contrat public sérialisé par devis.php dans la page (voir
 * public/devis.php — balise <script type="application/json"
 * id="quote-projet-types-data">), lu par
 * assets/js/devis/projetTypeService.js.
 */
final class ProjetTypeDTO implements \JsonSerializable
{
    public function __construct(
        private readonly string $code,
        private readonly string $libelle,
        private readonly float $poidsBase,
        private readonly float $tauxJournalier,
        private readonly ?int $pagesIncluses,
        private readonly ?float $poidsParPage
    ) {
    }

    public static function fromEntity(TypeProjetEntity $type): self
    {
        return new self(
        // getCode() renvoie un DevisFormTypeEnum : ->value pour
        // obtenir la chaîne attendue côté JSON/JS.
            code: $type->getCode()->value,
            libelle: $type->getLibelle(),
            poidsBase: $type->getPoidsBase(),
            tauxJournalier: $type->getTauxJournalier(),
            pagesIncluses: $type->getPagesIncluses(),
            poidsParPage: $type->getPoidsParPage()
        );
    }

    public function jsonSerialize(): array
    {
        return [
            'code' => $this->code,
            'libelle' => $this->libelle,
            'poidsBase' => $this->poidsBase,
            'tauxJournalier' => $this->tauxJournalier,
            'pagesIncluses' => $this->pagesIncluses,
            'poidsParPage' => $this->poidsParPage,
        ];
    }
}
