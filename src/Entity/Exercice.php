<?php

namespace App\Entity;

use App\Repository\ExerciceRepository;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\ApiProperty;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ExerciceRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['exercice:read']],
    denormalizationContext: ['groups' => ['exercice:write']],
    security: "is_granted('ROLE_USER')"
)]
class Exercice
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    #[Groups(['exercice:read', 'exercice:write', 'piece:read'])]
    #[Assert\NotBlank]
    #[Assert\Length(max: 50)]
    private ?string $nom = null;

    #[ORM\Column(type: 'date')]
    #[Groups(['exercice:read', 'exercice:write'])]
    #[Assert\NotBlank]
    private ?\DateTimeInterface $dateDebut = null;

    #[ORM\Column(type: 'date')]
    #[Groups(['exercice:read', 'exercice:write'])]
    #[Assert\NotBlank]
    #[Assert\GreaterThan(propertyPath: 'dateDebut')]
    private ?\DateTimeInterface $dateFin = null;

    #[ORM\Column(type: 'boolean', options: ['default' => false])]
    #[Groups(['exercice:read', 'exercice:write'])]
    private bool $estActif = false;

    #[ORM\Column(type: 'boolean', options: ['default' => false])]
    #[Groups(['exercice:read', 'exercice:write'])]
    private bool $estClos = false;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['exercice:read'])]
    private ?\DateTimeInterface $dateCreation = null;

    #[ORM\Column(type: 'datetime', nullable: true)]
    #[Groups(['exercice:read'])]
    private ?\DateTimeInterface $dateCloture = null;

    #[ORM\ManyToOne(inversedBy: 'exercices')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['exercice:read', 'exercice:write'])]
    private ?Entreprise $entreprise = null;

    #[ORM\OneToMany(mappedBy: 'exercice', targetEntity: Piece::class)]
    #[Groups(['exercice:read'])]
    private Collection $pieces;

    public function __construct()
    {
        $this->pieces = new ArrayCollection();
        $this->dateCreation = new \DateTime();
        $this->estActif = false;
        $this->estClos = false;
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

    public function getDateDebut(): ?\DateTime
    {
        return $this->dateDebut;
    }

    public function setDateDebut(\DateTime $dateDebut): static
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }

    public function getDateFin(): ?\DateTime
    {
        return $this->dateFin;
    }

    public function setDateFin(\DateTime $dateFin): static
    {
        $this->dateFin = $dateFin;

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

    public function isEstClos(): ?bool
    {
        return $this->estClos;
    }

    public function setEstClos(bool $estClos): static
    {
        $this->estClos = $estClos;

        return $this;
    }

    public function getDateCreation(): ?\DateTime
    {
        return $this->dateCreation;
    }

    public function setDateCreation(\DateTime $dateCreation): static
    {
        $this->dateCreation = $dateCreation;

        return $this;
    }

    public function getDateCloture(): ?\DateTime
    {
        return $this->dateCloture;
    }

    public function setDateCloture(?\DateTime $dateCloture): static
    {
        $this->dateCloture = $dateCloture;

        return $this;
    }

    public function getEntreprise(): ?Entreprise
    {
        return $this->entreprise;
    }

    public function setEntreprise(?Entreprise $entreprise): static
    {
        $this->entreprise = $entreprise;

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
            $piece->setExercice($this);
        }

        return $this;
    }

    public function removePiece(Piece $piece): static
    {
        if ($this->pieces->removeElement($piece)) {
            // set the owning side to null (unless already changed)
            if ($piece->getExercice() === $this) {
                $piece->setExercice(null);
            }
        }

        return $this;
    }
}
