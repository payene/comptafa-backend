<?php

namespace App\Entity;

use App\Repository\CompteComptaRepository;

use ApiPlatform\Metadata\ApiProperty;

use ApiPlatform\Doctrine\Orm\Filter\ComparisonFilter;
use ApiPlatform\Doctrine\Orm\Filter\DateFilter;
use ApiPlatform\Doctrine\Orm\Filter\ExactFilter;
use ApiPlatform\Doctrine\Orm\Filter\PartialSearchFilter;
use ApiPlatform\Doctrine\Orm\Filter\OrderFilter;
use ApiPlatform\Doctrine\Orm\Filter\RangeFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\Metadata\Delete;

use Doctrine\DBAL\Types\Types;

use ApiPlatform\Doctrine\Orm\Filter\IriFilter; // ← Pense à importer le filtre


use ApiPlatform\Metadata\QueryParameter;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use App\Repository\PieceRepository;

#[ORM\Entity(repositoryClass: CompteComptaRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['compte_compta:read']],
    denormalizationContext: ['groups' => ['compte_compta:write']],
    security: "is_granted('ROLE_USER')",
    operations: [
        new GetCollection(),
        new Get(),
        new Post(security: "is_granted('ROLE_USER')"),
    ],
)]
class CompteCompta
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20, unique: true)]
    #[Groups(['compte_compta:read', 'compte_compta:write', 'type_operation:read', 'mouvement:read'])]
    #[Assert\NotBlank]
    #[Assert\Length(max: 20)]
    private ?string $numero = null;

    #[ORM\Column(length: 255)]
    #[Groups(['compte_compta:read', 'compte_compta:write', 'type_operation:read'])]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    private ?string $libelle = null;

    #[ORM\Column(length: 50, nullable: true)]
    #[Groups(['compte_compta:read', 'compte_compta:write'])]
    private ?string $natureCompte = null;

    #[ORM\Column(length: 20, nullable: true)]
    #[Groups(['compte_compta:read', 'compte_compta:write'])]
    private ?string $typeCompte = null;

    #[ORM\Column(type: 'boolean', options: ['default' => true])]
    #[Groups(['compte_compta:read', 'compte_compta:write'])]
    private bool $estActif = true;

    #[ORM\ManyToOne(inversedBy: 'comptes')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['compte_compta:read', 'compte_compta:write'])]
    private ?ClasseCompta $classeCompta = null;

    #[ORM\ManyToOne(inversedBy: 'sousComptes')]
    #[Groups(['compte_compta:read', 'compte_compta:write'])]
    private ?CompteCompta $compteParent = null; // pour les sous-comptes

    #[ORM\OneToMany(mappedBy: 'compteParent', targetEntity: CompteCompta::class)]
    #[Groups(['classe_compta:read'])]
    private Collection $sousComptes;

    public function __construct()
    {
        $this->estActif = true;
        $this->sousComptes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumero(): ?string
    {
        return $this->numero;
    }

    public function setNumero(string $numero): static
    {
        $this->numero = $numero;

        return $this;
    }

    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    public function setLibelle(string $libelle): static
    {
        $this->libelle = $libelle;

        return $this;
    }

    public function getNatureCompte(): ?string
    {
        return $this->natureCompte;
    }

    public function setNatureCompte(?string $natureCompte): static
    {
        $this->natureCompte = $natureCompte;

        return $this;
    }

    public function getTypeCompte(): ?string
    {
        return $this->typeCompte;
    }

    public function setTypeCompte(?string $typeCompte): static
    {
        $this->typeCompte = $typeCompte;

        return $this;
    }

    public function isEstActif(): ?bool
    {
        return $this->estActif;
    }

    public function setEstActif(bool $estActif): static
    {
        $this->estActif = $estActif;

        return $this;
    }

    public function getClasseCompta(): ?ClasseCompta
    {
        return $this->classeCompta;
    }

    public function setClasseCompta(?ClasseCompta $classeCompta): static
    {
        $this->classeCompta = $classeCompta;

        return $this;
    }

    public function getCompteParent(): ?self
    {
        return $this->compteParent;
    }

    public function setCompteParent(?self $compteParent): static
    {
        $this->compteParent = $compteParent;

        return $this;
    }

    /**
     * @return Collection<int, CompteCompta>
     */
    public function getSousComptes(): Collection
    {
        return $this->sousComptes;
    }

    public function addSousCompte(CompteCompta $sousCompte): static
    {
        if (!$this->sousComptes->contains($sousCompte)) {
            $this->sousComptes->add($sousCompte);
            $sousCompte->setCompteParent($this);
        }

        return $this;
    }

    public function removeSousCompte(CompteCompta $sousCompte): static
    {
        if ($this->sousComptes->removeElement($sousCompte)) {
            // set the owning side to null (unless already changed)
            if ($sousCompte->getCompteParent() === $this) {
                $sousCompte->setCompteParent(null);
            }
        }

        return $this;
    }

    


    

}
