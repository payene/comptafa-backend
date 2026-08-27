<?php

namespace App\Entity;

use App\Repository\LigneOperationRepository;
use ApiPlatform\Metadata\ApiResource;

use ApiPlatform\Metadata\ApiProperty;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: LigneOperationRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['ligne_operation:read']],
    denormalizationContext: ['groups' => ['ligne_operation:write']],
    security: "is_granted('ROLE_USER')"
)]
class LigneOperation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['ligne_operation:read', 'ligne_operation:write', 'piece:read'])]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    private ?string $designation = null;

    #[ORM\Column(type: 'float')]
    #[Groups(['ligne_operation:read', 'ligne_operation:write', 'piece:read'])]
    #[Assert\NotBlank]
    #[Assert\Positive]
    private ?float $montant = null;

    #[ORM\Column(type: 'integer')]
    #[Groups(['ligne_operation:read', 'ligne_operation:write', 'piece:read'])]
    private ?int $ordre = null;

    #[ORM\Column(type: 'boolean', options: ['default' => false])]
    #[Groups(['ligne_operation:read', 'ligne_operation:write'])]
    private bool $valide = false;

    #[ORM\ManyToOne(inversedBy: 'lignes')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['ligne_operation:write'])]
    private ?Piece $piece = null;

    #[ORM\ManyToOne(inversedBy: 'lignes')]
    #[Groups(['ligne_operation:read', 'ligne_operation:write'])]
    private ?TypeOperation $typeOperation = null;

    #[ORM\OneToMany(mappedBy: 'ligneOperation', targetEntity: Mouvement::class, cascade: ['persist', 'remove'])]
    #[Groups(['ligne_operation:read'])]
    private Collection $mouvements;

    public function __construct()
    {
        $this->mouvements = new ArrayCollection();
        $this->valide = false;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDesignation(): ?string
    {
        return $this->designation;
    }

    public function setDesignation(string $designation): static
    {
        $this->designation = $designation;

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

    public function getOrdre(): ?int
    {
        return $this->ordre;
    }

    public function setOrdre(int $ordre): static
    {
        $this->ordre = $ordre;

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

    public function getPiece(): ?Piece
    {
        return $this->piece;
    }

    public function setPiece(?Piece $piece): static
    {
        $this->piece = $piece;

        return $this;
    }

    public function getTypeOperation(): ?TypeOperation
    {
        return $this->typeOperation;
    }

    public function setTypeOperation(?TypeOperation $typeOperation): static
    {
        $this->typeOperation = $typeOperation;

        return $this;
    }

    /**
     * @return Collection<int, Mouvement>
     */
    public function getMouvements(): Collection
    {
        return $this->mouvements;
    }

    public function addMouvement(Mouvement $mouvement): static
    {
        if (!$this->mouvements->contains($mouvement)) {
            $this->mouvements->add($mouvement);
            $mouvement->setLigneOperation($this);
        }

        return $this;
    }

    public function removeMouvement(Mouvement $mouvement): static
    {
        if ($this->mouvements->removeElement($mouvement)) {
            // set the owning side to null (unless already changed)
            if ($mouvement->getLigneOperation() === $this) {
                $mouvement->setLigneOperation(null);
            }
        }

        return $this;
    }
}
