<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: "App\Repository\ArticleRepository")]
class Article
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type:"integer")]
    private ?int $id = null;

    #[ORM\Column(type:"string", length:255)]
    #[Assert\Length(min:5, max:50)]
    private ?string $nom = null;

    #[ORM\Column(type:"decimal", precision:10, scale:0)]
    #[Assert\NotEqualTo(value:0)]
    private ?string $prix = null;

    #[ORM\ManyToOne(targetEntity: Category::class, inversedBy: "articles")]
    #[ORM\JoinColumn(nullable:false)]
    private ?Category $category = null;

    public function getId(): ?int { return $this->id; }
    public function getNom(): ?string { return $this->nom; }
    public function setNom(string $nom): self { $this->nom = $nom; return $this; }
    public function getPrix(): ?string { return $this->prix; }
    public function setPrix(string $prix): self { $this->prix = $prix; return $this; }
    public function getCategory(): ?Category { return $this->category; }
    public function setCategory(?Category $category): self { $this->category = $category; return $this; }
}
