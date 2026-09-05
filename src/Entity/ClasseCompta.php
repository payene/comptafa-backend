<?php

namespace App\Entity;

use App\Repository\ClasseComptaRepository;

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

#[ORM\Entity(repositoryClass: ClasseComptaRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['classe_compta:read']],
    denormalizationContext: ['groups' => ['classe_compta:write']],
    security: "is_granted('ROLE_USER')",
    operations: [
        new GetCollection(),
        new Get(),
    ],
)]
class ClasseCompta
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 10, unique: true)]
    #[Groups(['classe_compta:read', 'classe_compta:write', 'compte_compta:read'])]
    #[Assert\NotBlank]
    #[Assert\Length(max: 10)]
    private ?string $numero = null;

    #[ORM\Column(length: 255)]
    #[Groups(['classe_compta:read', 'classe_compta:write', 'compte_compta:read'])]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    private ?string $libelle = null;

    #[ORM\Column(length: 50, nullable: true)]
    #[Groups(['classe_compta:read', 'classe_compta:write'])]
    private ?string $nature = null;

    #[ORM\Column(type: 'boolean', options: ['default' => true])]
    #[Groups(['classe_compta:read', 'classe_compta:write'])]
    private bool $estActif = true;


    #[ORM\OneToMany(mappedBy: 'classeCompta', targetEntity: CompteCompta::class)]
    #[Groups(['classe_compta:read'])]
    private Collection $comptes;

    public function __construct()
    {
        $this->comptes = new ArrayCollection();
        $this->estActif = true;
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

    public function getNature(): ?string
    {
        return $this->nature;
    }

    public function setNature(?string $nature): static
    {
        $this->nature = $nature;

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

    /**
     * @return Collection<int, CompteCompta>
     */
    public function getComptes(): Collection
    {
        return $this->comptes;
    }

    public function addCompte(CompteCompta $compte): static
    {
        if (!$this->comptes->contains($compte)) {
            $this->comptes->add($compte);
            $compte->setClasseCompta($this);
        }

        return $this;
    }

    public function removeCompte(CompteCompta $compte): static
    {
        if ($this->comptes->removeElement($compte)) {
            // set the owning side to null (unless already changed)
            if ($compte->getClasseCompta() === $this) {
                $compte->setClasseCompta(null);
            }
        }

        return $this;
    }

    
    

}
