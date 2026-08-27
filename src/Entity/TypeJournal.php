<?php

namespace App\Entity;

use App\Repository\TypeJournalRepository;

use ApiPlatform\Metadata\ApiResource;

use ApiPlatform\Metadata\ApiProperty;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TypeJournalRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['type_journal:read']],
    denormalizationContext: ['groups' => ['type_journal:write']],
    security: "is_granted('ROLE_USER')"
)]
class TypeJournal
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Groups(['type_journal:read', 'type_journal:write', 'piece:read'])]
    #[Assert\NotBlank]
    #[Assert\Length(max: 100)]
    private ?string $nom = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['type_journal:read', 'type_journal:write'])]
    private ?string $description = null;

    #[ORM\Column(length: 20, nullable: true)]
    #[Groups(['type_journal:read', 'type_journal:write'])]
    private ?string $code = null;

    #[ORM\Column(type: 'boolean', options: ['default' => true])]
    #[Groups(['type_journal:read', 'type_journal:write'])]
    private bool $estActif = true;

    #[ORM\OneToMany(mappedBy: 'typeJournal', targetEntity: Piece::class)]
    #[Groups(['type_journal:read'])]
    private Collection $pieces;

    public function __construct()
    {
        $this->pieces = new ArrayCollection();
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

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(?string $code): static
    {
        $this->code = $code;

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
     * @return Collection<int, Piece>
     */
    public function getPieces(): Collection
    {
        return $this->pieces;
    }

    public function addPiece(Piece $piece): static
    {
        if (!$this->pieces->contains($piece)) {
            $this->pieces->add($piece);
            $piece->setTypeJournal($this);
        }

        return $this;
    }

    public function removePiece(Piece $piece): static
    {
        if ($this->pieces->removeElement($piece)) {
            // set the owning side to null (unless already changed)
            if ($piece->getTypeJournal() === $this) {
                $piece->setTypeJournal(null);
            }
        }

        return $this;
    }
}
