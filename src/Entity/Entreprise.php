<?php

namespace App\Entity;

use App\Repository\EntrepriseRepository;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\ApiProperty;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EntrepriseRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['entreprise:read']],
    denormalizationContext: ['groups' => ['entreprise:write']],
    security: "is_granted('ROLE_ADMIN') or is_granted('ROLE_USER')"
)]
class Entreprise
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['entreprise:read', 'entreprise:write'])]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    private ?string $raisonSociale = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['entreprise:read', 'entreprise:write'])]
    private ?string $adresse = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Groups(['entreprise:read', 'entreprise:write'])]
    #[Assert\Email]
    private ?string $email = null;

    #[ORM\Column(length: 20, nullable: true)]
    #[Groups(['entreprise:read', 'entreprise:write'])]
    private ?string $telephone = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Groups(['entreprise:read', 'entreprise:write'])]
    private ?string $responsableNom = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Groups(['entreprise:read', 'entreprise:write'])]
    private ?string $responsablePrenom = null;

    #[ORM\Column(length: 20, nullable: true)]
    #[Groups(['entreprise:read', 'entreprise:write'])]
    private ?string $siret = null;

    #[ORM\Column(length: 50, nullable: true)]
    #[Groups(['entreprise:read', 'entreprise:write'])]
    private ?string $codeNif = null;

    #[ORM\Column(type: 'boolean', options: ['default' => true])]
    #[Groups(['entreprise:read', 'entreprise:write'])]
    private bool $estActive = true;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['entreprise:read'])]
    private ?\DateTimeInterface $dateCreation = null;

    #[ORM\OneToMany(mappedBy: 'entreprise', targetEntity: Exercice::class, cascade: ['persist', 'remove'])]
    #[Groups(['entreprise:read'])]
    private Collection $exercices;

    public function __construct()
    {
        $this->exercices = new ArrayCollection();
        $this->dateCreation = new \DateTime();
        $this->estActive = true;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRaisonSociale(): ?string
    {
        return $this->raisonSociale;
    }

    public function setRaisonSociale(string $raisonSociale): static
    {
        $this->raisonSociale = $raisonSociale;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(?string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(?string $telephone): static
    {
        $this->telephone = $telephone;

        return $this;
    }

    public function getResponsableNom(): ?string
    {
        return $this->responsableNom;
    }

    public function setResponsableNom(?string $responsableNom): static
    {
        $this->responsableNom = $responsableNom;

        return $this;
    }

    public function getResponsablePrenom(): ?string
    {
        return $this->responsablePrenom;
    }

    public function setResponsablePrenom(?string $responsablePrenom): static
    {
        $this->responsablePrenom = $responsablePrenom;

        return $this;
    }

    public function getSiret(): ?string
    {
        return $this->siret;
    }

    public function setSiret(?string $siret): static
    {
        $this->siret = $siret;

        return $this;
    }

    public function getCodeNif(): ?string
    {
        return $this->codeNif;
    }

    public function setCodeNif(?string $codeNif): static
    {
        $this->codeNif = $codeNif;

        return $this;
    }

    public function isEstActive(): ?bool
    {
        return $this->estActive;
    }

    public function setEstActive(bool $estActive): static
    {
        $this->estActive = $estActive;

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

    /**
     * @return Collection<int, Exercice>
     */
    public function getExercices(): Collection
    {
        return $this->exercices;
    }

    public function addExercice(Exercice $exercice): static
    {
        if (!$this->exercices->contains($exercice)) {
            $this->exercices->add($exercice);
            $exercice->setEntreprise($this);
        }

        return $this;
    }

    public function removeExercice(Exercice $exercice): static
    {
        if ($this->exercices->removeElement($exercice)) {
            // set the owning side to null (unless already changed)
            if ($exercice->getEntreprise() === $this) {
                $exercice->setEntreprise(null);
            }
        }

        return $this;
    }
}
