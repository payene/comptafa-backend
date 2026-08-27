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
    //     new GetCollection(
    //         parameters: [
    //             // Filtre exact sur le numéro
    //             'numero' => new QueryParameter(
    //                 filter: new ComparisonFilter(new ExactFilter()),
    //                 property: 'numero',
    //             ),
    //             // // Filtre sur la date (after/before)
    //             // 'datePiece' => new QueryParameter(
    //             //     filter: new ComparisonFilter(new DateFilter()),
    //             //     property: 'datePiece',
    //             // ),
    //             // // Filtre sur le montant (between, gt, lt)
    //             // 'montantTotal' => new QueryParameter(
    //             //     filter: new ComparisonFilter(new RangeFilter()),
    //             //     property: 'montantTotal',
    //             // ),
    //             // // Filtre exact sur l'exercice
    //             'exercice' => new QueryParameter(
    //                 filter: new ComparisonFilter(new ExactFilter()),
    //                 property: 'exercice',
    //             ),
    //             // // Filtre exact sur le type de journal
    //             // 'typeJournal' => new QueryParameter(
    //             //     filter: new ComparisonFilter(new ExactFilter()),
    //             //     property: 'typeJournal',
    //             // ),
    //             // // Tri
    //             // 'order' => new QueryParameter(
    //             //     filter: new ComparisonFilter(new OrderFilter()),
    //             //     property: 'order',
    //             // ),
    //         ],
    //         // Pagination
    //         paginationEnabled: true,
    //         paginationItemsPerPage: 10,
    //     ),
        // new Get(), // GET /api/pieces/{id}
        new Post(), // POST /api/pieces
    //     new Put(), // PUT /api/pieces/{id}
    //     new Patch(), // PATCH /api/pieces/{id}
        new Delete(), // DELETE /api/pieces/{id}
    ],
    security: "is_granted('ROLE_USER')"
)]

#[GetCollection(
    parameters: [
        'id' => new QueryParameter(filter: new ExactFilter()),
        'numero' => new QueryParameter(filter: new ExactFilter()),
        'numero' => new QueryParameter(filter: new PartialSearchFilter()),
        'exercice' => new QueryParameter(
            filter: new IriFilter(), // ✅ Le bon filtre pour une relation
            property: 'exercice',    // Le nom de la propriété dans ton entité Piece
        ),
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


    

}
