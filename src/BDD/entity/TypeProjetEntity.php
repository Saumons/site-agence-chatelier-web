<?php

namespace App\BDD\entity;

use App\enums\DevisFormTypeEnum;
use InvalidArgumentException;

/**
 * Paramètres de tarification d'un type de projet (vitrine, commerce,
 * webApp).
 *
 */
class TypeProjetEntity
{
    #region Properties
    private const LIBELLE_LENGTH = 50;

    private DevisFormTypeEnum $code;        // 'vitrine' | 'commerce' | 'webApp' / varchar(20) et clé primaire
    private string $libelle;                // libellé affiché / varchar(50)
    private float $poidsBase;               // jours/homme de base, avant options / decimal(15,2)
    private float $tauxJournalier;          // TJM moyen du type / decimal(10,2)
    private ?int $pagesIncluses;            // null si pas de pagination pour ce type / smallint
    private ?float $poidsParPage;           // jours/homme facturés par page rajouté / decimal
    #endregion

    #region Constructor

    /**
     * Instancie un objet de type TypeProjet avec un code (clé primaire),
     *   un libellé, un poid de base (en jour/homme), un taux journalier
     *   (TFM), un nombre de pages incluses (ou null si le projet n'est pas
     *   facturé en fonction du nombre de pages), un poid par page (en jour/homme,
     *   et null pour la même raison que pagesIncluses)
     *
     * @param DevisFormTypeEnum $code code du type de projet ('vitrine','commerce','webApp')
     * @param string $libelle libelle du type de projet
     * @param float $poidsBase poids de base du type de projet (en jour/homme)
     * @param float $tauxJournalier taux journalier TJM du type de projet
     * @param int|null $pagesIncluses nombre de pages incluses dans le type de projet ou null
     * @param float|null $poidsParPage poids (en jour/homme) par pages dans le type de projet ou null
     */
    public function __construct(
        DevisFormTypeEnum $code,
        string $libelle,
        float $poidsBase,
        float $tauxJournalier,
        ?int $pagesIncluses = null,
        ?float $poidsParPage = null
    ) {
        // $code est un DevisFormTypeEnum : PHP garantit déjà qu'il ne
        // peut valoir que webApp/commerce/vitrine, aucune validation
        // manuelle supplémentaire n'est donc nécessaire sur ce champ.
        self::assertLibelleIsValid($libelle);
        self::assertStrictlyPositive($poidsBase, 'poidsBase');
        self::assertStrictlyPositive($tauxJournalier, 'tauxJournalier');
        self::assertPaginationIsCoherent($pagesIncluses, $poidsParPage);

        $this->code = $code;
        $this->libelle = $libelle;
        $this->poidsBase = $poidsBase;
        $this->tauxJournalier = $tauxJournalier;
        $this->pagesIncluses = $pagesIncluses;
        $this->poidsParPage = $poidsParPage;
    }



    #endregion

    #region Getters and Setters

    /**
     * Récupère le code du type de projet
     * @return DevisFormTypeEnum
     */
    public function getCode(): DevisFormTypeEnum
    {
        return $this->code;
    }

    /**
     * Définit le code du type de projet
     * @param DevisFormTypeEnum $code
     */
    public function setCode(DevisFormTypeEnum $code): void
    {
        $this->code = $code;
    }

    /**
     * Récupère le libellé du type de projet
     * @return string
     */
    public function getLibelle(): string
    {
        return $this->libelle;
    }

    /**
     * Définit le libellé du type de projet
     * @param string $libelle
     */
    public function setLibelle(string $libelle): void
    {
        $this->libelle = $libelle;
    }

    /**
     * Récupère le poid de base du type de projet
     * @return float le poid de base (en jour/homme)
     */
    public function getPoidsBase(): float
    {
        return $this->poidsBase;
    }

    /**
     * Définit le poid de base du type de projet
     * @param float $poidsBase le poid de base du type de projet
     */
    public function setPoidsBase(float $poidsBase): void
    {
        $this->poidsBase = $poidsBase;
    }

    /**
     * Récupère le taux journalier (TJM) du type de projet
     * @return float le taux journalier (TJM)
     */
    public function getTauxJournalier(): float
    {
        return $this->tauxJournalier;
    }

    /**
     * Définit le taux journalier (TJM) du type de projet
     * @param float $tauxJournalier le taux journalier (TJM) du type de projet
     */
    public function setTauxJournalier(float $tauxJournalier): void
    {
        $this->tauxJournalier = $tauxJournalier;
    }

    /**
     * Récupère le nombre de pages incluses du type de projet
     * ou null si le type n'est pas facturé à la page
     * @return int|null le nombre de pages incluses ou null
     */
    public function getPagesIncluses(): ?int
    {
        return $this->pagesIncluses;
    }

    /**
     * @return bool true si ce type de projet est pas facturé à la page
     */
    public function hasPagination(): bool
    {
        return $this->pagesIncluses !== null;
    }

    /**
     * Définit le nombre de pages incluses du type de projet
     * @param int|null $pagesIncluses le nombre de pages incluses du type de projet
     *  ou null si le type n'est pas facturé à la page
     */
    public function setPagesIncluses(?int $pagesIncluses): void
    {
        $this->pagesIncluses = $pagesIncluses;
    }

    /**
     * Récupère le poids par pages du type de projet
     * ou null si le type n'est pas facturé à la page
     * @return float|null le poids par pages (en jour/homme)
     */
    public function getPoidsParPage(): ?float
    {
        return $this->poidsParPage;
    }

    /**
     * Définit le poids par pages du type de projet ou null
     * @param float|null $poidsParPage le poids par pages (en jour/homme)
     *  ou null si le type n'est pas facturé à la page
     */
    public function setPoidsParPage(?float $poidsParPage): void
    {
        $this->poidsParPage = $poidsParPage;
    }

    #endregion

    #region PRIVATE METHOD

    private static function assertLibelleIsValid(string $libelle): void
    {
        if (trim($libelle) === '' || mb_strlen($libelle, 'UTF-8') > self::LIBELLE_LENGTH) {
            throw new InvalidArgumentException(sprintf(
                'Libellé invalide, vide ou supérieur à %d caractères.',
                self::LIBELLE_LENGTH
            ));
        }
    }

    private static function assertStrictlyPositive(float $valeur, string $champ): void
    {
        if ($valeur <= 0) {
            throw new InvalidArgumentException(
                sprintf('Le champ %s doit être strictement positif.', $champ)
            );
        }
    }

    private static function assertPaginationIsCoherent(
        ?int $pagesIncluses,
        ?float $poidsParPage
    ): void {
        $values = [$pagesIncluses, $poidsParPage];
        $nullCount = count(array_filter($values, static fn ($value) => $value === null));

        if ($nullCount !== 0 && $nullCount !== count($values)) {
            throw new InvalidArgumentException(
                'Les champs de pagination (pagesIncluses, poidsParPage) '
                . 'doivent être tous renseignés ou tous null.'
            );
        }
    }

    #endregion
}
