<?php

namespace App\Entity;

use App\Entity\Ingredient;
use App\Entity\OrderItem;
use App\Entity\Review;
use App\Repository\ProductRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
#[Vich\Uploadable]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;


    // Catégorie du produit
    #[ORM\ManyToOne(inversedBy: 'products')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Category $category = null;


    // Nom du produit
    #[ORM\Column(length: 255)]
    private ?string $name = null;


    // Description
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;


    // Prix
    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private ?string $price = null;


    // Nom du fichier image enregistré en base
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;


    // Fichier uploadé (pas dans la BDD)
    #[Vich\UploadableField(
        mapping: 'product_images',
        fileNameProperty: 'image'
    )]
    private ?\Symfony\Component\HttpFoundation\File\File $imageFile = null;


    // Disponible ou non
    #[ORM\Column]
    private ?bool $isAvailable = true;


    // Date création
    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;



    /**
     * Plusieurs produits peuvent avoir plusieurs ingrédients
     *
     * Exemple :
     * Burger => Steak, Fromage, Sauce
     * Pizza => Fromage, Sauce
     */
    #[ORM\ManyToMany(targetEntity: Ingredient::class)]
    #[ORM\JoinTable(name: 'product_ingredient')]
    private Collection $ingredients;



    // Articles de commande
    #[ORM\OneToMany(
        mappedBy: 'product',
        targetEntity: OrderItem::class
    )]
    private Collection $orderItems;



    // Avis clients
    #[ORM\OneToMany(
        mappedBy: 'product',
        targetEntity: Review::class
    )]
    private Collection $reviews;



    public function __construct()
    {
        $this->ingredients = new ArrayCollection();
        $this->orderItems = new ArrayCollection();
        $this->reviews = new ArrayCollection();

        $this->createdAt = new \DateTimeImmutable();
    }



    public function getId(): ?int
    {
        return $this->id;
    }



    public function getCategory(): ?Category
    {
        return $this->category;
    }


    public function setCategory(?Category $category): static
    {
        $this->category = $category;

        return $this;
    }



    public function getName(): ?string
    {
        return $this->name;
    }


    public function setName(string $name): static
    {
        $this->name = $name;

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



    public function getPrice(): ?string
    {
        return $this->price;
    }


    public function setPrice(string $price): static
    {
        $this->price = $price;

        return $this;
    }



    public function getImage(): ?string
    {
        return $this->image;
    }


    public function setImage(?string $image): static
    {
        $this->image = $image;

        return $this;
    }



    public function getImageFile(): ?\Symfony\Component\HttpFoundation\File\File
    {
        return $this->imageFile;
    }



    public function setImageFile(
        ?\Symfony\Component\HttpFoundation\File\File $imageFile = null
    ): static {

        $this->imageFile = $imageFile;


        // Permet à Doctrine de détecter le changement
        if ($imageFile) {
            $this->createdAt = new \DateTimeImmutable();
        }


        return $this;
    }




    public function isAvailable(): ?bool
    {
        return $this->isAvailable;
    }


    public function setIsAvailable(bool $isAvailable): static
    {
        $this->isAvailable = $isAvailable;

        return $this;
    }




    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }


    public function setCreatedAt(
        \DateTimeImmutable $createdAt
    ): static {

        $this->createdAt = $createdAt;

        return $this;
    }





    /**
     * Retourne les ingrédients associés
     */
    public function getIngredients(): Collection
    {
        return $this->ingredients;
    }



    /**
     * Ajoute un ingrédient existant
     */
    public function addIngredient(Ingredient $ingredient): static
    {
        if (!$this->ingredients->contains($ingredient)) {

            $this->ingredients->add($ingredient);
        }


        return $this;
    }



    /**
     * Retire un ingrédient
     */
    public function removeIngredient(Ingredient $ingredient): static
    {
        $this->ingredients->removeElement($ingredient);

        return $this;
    }



    public function getOrderItems(): Collection
    {
        return $this->orderItems;
    }



    public function getReviews(): Collection
    {
        return $this->reviews;
    }
}