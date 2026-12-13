<?php

namespace App\DTO;

use App\BDD\entity\OptionEntity;

/**
 * Contrat public sérialisé par devis.php dans la page (voir
 * public/devis.php — balise <script type="application/json">).
 *
 * Expose `compteurParDefaut` (notion catalogue) et non `nbAttribut`,
 * qui ne porte de sens que pour une option déjà attachée à un devis
 * et n'a donc rien à faire dans le catalogue envoyé au front.
 */
final class OptionDTO implements \JsonSerializable
{
    public function __construct(
        private readonly int $idOption,
        private readonly string $nom,
        private readonly string $type,
        private readonly float $nbJourHomme,
        private readonly ?int $compteurParDefaut
    ) {
    }

    public static function fromEntity(OptionEntity $option): self
    {
        return new self(
            idOption: $option->getIdOption(),
            nom: $option->getNom(),
            type: $option->getType()->value,
            nbJourHomme: $option->getNbJourHomme(),
            compteurParDefaut: $option->getCompteurParDefaut()
        );
    }

    public function jsonSerialize(): array
    {
        return [
            'idOption' => $this->idOption,
            'nom' => $this->nom,
            'type' => $this->type,
            'nbJourHomme' => $this->nbJourHomme,
            'compteurParDefaut' => $this->compteurParDefaut,
        ];
    }
}
