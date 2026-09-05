<?php
namespace App\Entity;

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

#[ORM\Entity(repositoryClass: PieceRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['piece:read']],
    denormalizationContext: ['groups' => ['piece:write']],
    operations: [   
        new GetCollection(
            parameters: [
                'id' => new QueryParameter(filter: new ExactFilter()),
                'numero' => new QueryParameter(filter: new PartialSearchFilter()), // Recherche partielle
                'numeroExact' => new QueryParameter(
                    filter: new ExactFilter(),
                    property: 'numero',
                ),
                'exercice' => new QueryParameter(
                    filter: new IriFilter(),
                    property: 'exercice',
                ),
                'datePiece' => new QueryParameter(
                    filter: new DateFilter(),
                    property: 'datePiece',
                ),
            ],
            extraProperties: ['doctrine_mongodb' => ['enabled' => true]],
        ),
        new Get(
            security: "is_granted('ROLE_USER') and object.getDeletedAt() === null",
        ),
        new Delete(
            security: "is_granted('ROLE_USER')",
        ),
        // new Patch(
        //     uriTemplate: '/api/pieces/{id}/soft-delete',
        //     controller: SoftDeleteController::class . '::softDeletePiece',
        //     security: "is_granted('ROLE_USER')",
        //     name: 'soft_delete_piece',
        // ),
        new Post(),
    ],
)]
class Piece
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    #[Groups(['piece:read', 'piece:write'])]
    #[Assert\NotBlank]
    #[Assert\Length(max: 50)]
    private ?string $numero = null;

    #[ORM\Column(type: 'date')]
    #[Groups(['piece:read', 'piece:write'])]
    #[Assert\NotBlank]
    private ?\DateTimeInterface $datePiece = null;

    #[ORM\Column(type: 'float')]
    #[Groups(['piece:read', 'piece:write'])]
    #[Assert\NotBlank]
    #[Assert\Positive]
    private ?float $montantTotal = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['piece:read', 'piece:write'])]
    private ?string $cheminFichier = null;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['piece:read'])]
    private ?\DateTimeInterface $dateSaisie = null;

    #[ORM\Column(type: 'boolean', options: ['default' => false])]
    #[Groups(['piece:read', 'piece:write'])]
    private bool $valide = false;

    #[ORM\Column(type: 'boolean', options: ['default' => false])]
    #[Groups(['piece:read', 'piece:write'])]
    private bool $synchronise = false;

    #[ORM\ManyToOne(inversedBy: 'pieces')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['piece:read', 'piece:write'])]
    private ?Exercice $exercice = null;

    #[ORM\ManyToOne(inversedBy: 'pieces')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['piece:read', 'piece:write'])]
    private ?TypeJournal $typeJournal = null;

    #[ORM\OneToMany(mappedBy: 'piece', targetEntity: LigneOperation::class, cascade: ['persist', 'remove'])]
    #[Groups(['piece:read'])]
    private Collection $lignes;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    #[Groups(['piece:read', 'piece:write'])]
    private ?\DateTimeImmutable $deletedAt = null;


    public function __construct()
    {
        $this->lignes = new ArrayCollection();
        $this->dateSaisie = new \DateTime();
        $this->validee = false;
        $this->synchronise = false;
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

    public function getDatePiece(): ?\DateTime
    {
        return $this->datePiece;
    }

    public function setDatePiece(\DateTime $datePiece): static
    {
        $this->datePiece = $datePiece;

        return $this;
    }

    public function getMontantTotal(): ?float
    {
        return $this->montantTotal;
    }

    public function setMontantTotal(float $montantTotal): static
    {
        $this->montantTotal = $montantTotal;

        return $this;
    }

    public function getCheminFichier(): ?string
    {
        return $this->cheminFichier;
    }

    public function setCheminFichier(?string $cheminFichier): static
    {
        $this->cheminFichier = $cheminFichier;

        return $this;
    }

    public function getDateSaisie(): ?\DateTime
    {
        return $this->dateSaisie;
    }

    public function setDateSaisie(\DateTime $dateSaisie): static
    {
        $this->dateSaisie = $dateSaisie;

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

    public function isSynchronise(): ?bool
    {
        return $this->synchronise;
    }

    public function setSynchronise(bool $synchronise): static
    {
        $this->synchronise = $synchronise;

        return $this;
    }

    public function getExercice(): ?Exercice
    {
        return $this->exercice;
    }

    public function setExercice(?Exercice $exercice): static
    {
        $this->exercice = $exercice;

        return $this;
    }

    public function getTypeJournal(): ?TypeJournal
    {
        return $this->typeJournal;
    }

    public function setTypeJournal(?TypeJournal $typeJournal): static
    {
        $this->typeJournal = $typeJournal;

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
            $ligne->setPiece($this);
        }

        return $this;
    }

    public function removeLigne(LigneOperation $ligne): static
    {
        if ($this->lignes->removeElement($ligne)) {
            // set the owning side to null (unless already changed)
            if ($ligne->getPiece() === $this) {
                $ligne->setPiece(null);
            }
        }

        return $this;
    }

    // Getter/Setter
    public function getDeletedAt(): ?\DateTimeImmutable
    {
        return $this->deletedAt;
    }

    public function setDeletedAt(?\DateTimeImmutable $deletedAt): self
    {
        $this->deletedAt = $deletedAt;
        return $this;
    }

    public function isDeleted(): bool
    {
        return $this->deletedAt !== null;
    }
    

    

}
