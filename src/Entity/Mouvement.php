<?php

namespace App\Entity;

use App\Repository\MouvementRepository;
use ApiPlatform\Metadata\ApiResource;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: MouvementRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['mouvement:read']],
    denormalizationContext: ['groups' => ['mouvement:write']],
    security: "is_granted('ROLE_USER')"
)]
class Mouvement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20)]
    #[Groups(['mouvement:read', 'mouvement:write'])]
    #[Assert\NotBlank]
    #[Assert\Choice(['debit', 'credit'])]
    private ?string $sens = null;

    #[ORM\Column(type: 'float')]
    #[Groups(['mouvement:read', 'mouvement:write'])]
    #[Assert\NotBlank]
    #[Assert\Positive]
    private ?float $montant = null;

    // #[ORM\Column(length: 20)]
    // #[Groups(['mouvement:read', 'mouvement:write'])]
    // #[Assert\NotBlank]
    // #[Assert\Length(max: 20)]
    // private ?string $compte = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['compte_compta:read', 'compte_compta:write'])]
    private ?CompteCompta $compteCompta = null;

    #[ORM\Column(type: 'boolean', options: ['default' => false])]
    #[Groups(['mouvement:read', 'mouvement:write'])]
    private bool $valide = false;

    #[ORM\ManyToOne(inversedBy: 'mouvements')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['mouvement:write'])]
    private ?LigneOperation $ligneOperation = null;

    public function __construct()
    {
        $this->valide = false;
    }
    
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSens(): ?string
    {
        return $this->sens;
    }

    public function setSens(string $sens): static
    {
        $this->sens = $sens;

        return $this;
    }

    public function getMontant(): ?float
    {
        return $this->montant;
    }

    public function setMontant(float $montant): static
    {
        $this->montant = $montant;

        return $this;
    }

    public function isValide(): ?bool
    {
        return $this->valide;
    }

    public function setValide(bool $valide): static
    {
        $this->valide = $valide;

        return $this;
    }

    public function getCompteCompta(): ?CompteCompta
    {
        return $this->compteCompta;
    }

    public function setCompteCompta(?CompteCompta $compteCompta): static
    {
        $this->compteCompta = $compteCompta;

        return $this;
    }

    public function getLigneOperation(): ?LigneOperation
    {
        return $this->ligneOperation;
    }

    public function setLigneOperation(?LigneOperation $ligneOperation): static
    {
        $this->ligneOperation = $ligneOperation;

        return $this;
    }
}
