<?php

namespace App\Entity;

use App\Repository\CompteComptaRepository;
use ApiPlatform\Metadata\ApiResource;

use ApiPlatform\Metadata\ApiProperty;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;


#[ORM\Entity(repositoryClass: CompteComptaRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['compte_compta:read']],
    denormalizationContext: ['groups' => ['compte_compta:write']],
    security: "is_granted('ROLE_USER')"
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

    public function __construct()
    {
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


    

}
