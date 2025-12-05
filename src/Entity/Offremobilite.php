<?php

namespace App\Entity;

use App\Repository\OffremobiliteRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OffremobiliteRepository::class)]
class Offremobilite
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(type: "text")]
    private ?string $description = null;

    #[ORM\ManyToOne(targetEntity: Universitepartenaire::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Universitepartenaire $universite_partenaire = null;

    #[ORM\Column(type: "date")]
    private ?\DateTimeInterface $date_limite = null;

    #[ORM\Column(length: 255)]
    private ?string $lien_formulaire = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getUniversitePartenaire(): ?Universitepartenaire
    {
        return $this->universite_partenaire;
    }

    public function setUniversitePartenaire(?Universitepartenaire $universite_partenaire): static
    {
        $this->universite_partenaire = $universite_partenaire;
        return $this;
    }

    public function getDateLimite(): ?\DateTimeInterface
    {
        return $this->date_limite;
    }

    public function setDateLimite(?\DateTimeInterface $date_limite): static
    {
        $this->date_limite = $date_limite;
        return $this;
    }

    public function getLienFormulaire(): ?string
    {
        return $this->lien_formulaire;
    }

    public function setLienFormulaire(string $lien_formulaire): static
    {
        $this->lien_formulaire = $lien_formulaire;
        return $this;
    }
}
