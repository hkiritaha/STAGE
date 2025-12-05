<?php

namespace App\Entity;

use App\Repository\NominationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: NominationRepository::class)]
class Nomination
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Candidature::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Candidature $candidature = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $date_nomination = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCandidature(): ?Candidature
    {
        return $this->candidature;
    }

    public function setCandidature(?Candidature $candidature): static
    {
        $this->candidature = $candidature;

        return $this;
    }

    public function getDateNomination(): ?\DateTimeInterface
    {
        return $this->date_nomination;
    }

    public function setDateNomination(\DateTimeInterface $date_nomination): static
    {
        $this->date_nomination = $date_nomination;

        return $this;
    }
}
