<?php

namespace App\Entity;

use App\Repository\TypeOperationRepository;
use ApiPlatform\Metadata\ApiResource;

use ApiPlatform\Metadata\ApiProperty;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TypeOperationRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['type_operation:read']],
    denormalizationContext: ['groups' => ['type_operation:write']],
    security: "is_granted('ROLE_USER')"
)]
class TypeOperation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Groups(['type_operation:read', 'type_operation:write', 'ligne_operation:read'])]
    #[Assert\NotBlank]
    #[Assert\Length(max: 100)]
    private ?string $nom = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['type_operation:read', 'type_operation:write'])]
    private ?string $description = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['type_operation:read', 'type_operation:write'])]
    private ?CompteCompta $compteDebit = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['type_operation:read', 'type_operation:write'])]
    private ?CompteCompta $compteCredit = null;

    #[ORM\Column(type: 'boolean', options: ['default' => true])]
    #[Groups(['type_operation:read', 'type_operation:write'])]
    private bool $estActif = true;

    #[ORM\OneToMany(mappedBy: 'typeOperation', targetEntity: LigneOperation::class)]
    #[Groups(['type_operation:read'])]
    private Collection $lignes;

    public function __construct()
    {
        $this->lignes = new ArrayCollection();
        $this->estActif = true;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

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

    public function getCompteDebit(): ?CompteCompta
    {
        return $this->compteDebit;
    }

    public function setCompteDebit(?CompteCompta $compteDebit): static
    {
        $this->compteDebit = $compteDebit;

        return $this;
    }

    public function getCompteCredit(): ?CompteCompta
    {
        return $this->compteCredit;
    }

    public function setCompteCredit(?CompteCompta $compteCredit): static
    {
        $this->compteCredit = $compteCredit;

        return $this;
    }

    /**
     * @return Collection<int, LigneOperation>
     */
    public function getLignes(): Collection
    {
        return $this->lignes;
    }

    public function addLigne(LigneOperation $ligne): static
    {
        if (!$this->lignes->contains($ligne)) {
            $this->lignes->add($ligne);
            $ligne->setTypeOperation($this);
        }

        return $this;
    }

    public function removeLigne(LigneOperation $ligne): static
    {
        if ($this->lignes->removeElement($ligne)) {
            // set the owning side to null (unless already changed)
            if ($ligne->getTypeOperation() === $this) {
                $ligne->setTypeOperation(null);
            }
        }

        return $this;
    }
}
