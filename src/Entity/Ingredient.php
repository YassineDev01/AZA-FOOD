<?php

namespace App\Entity;

use App\Repository\IngredientRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Vich\UploaderBundle\Mapping\Annotation as Vich;


#[ORM\Entity(repositoryClass: IngredientRepository::class)]
#[Vich\Uploadable]
class Ingredient
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;



    // Nom de l'ingrédient
    // Exemple : Fromage, Steak, Sauce
    #[ORM\Column(length: 100)]
    private ?string $name = null;



    // Stock disponible
    // Exemple : 50 unités
    #[ORM\Column]
    private ?int $stock = 0;



    // Image de l'ingrédient
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;



    // Fichier temporaire pour upload
    #[Vich\UploadableField(
        mapping: 'ingredient_images',
        fileNameProperty: 'image'
    )]
    private ?\Symfony\Component\HttpFoundation\File\File $imageFile = null;



    // Indique si c'est un supplément payant
    #[ORM\Column]
    private ?bool $isExtra = false;



    // Prix du supplément
    #[ORM\Column(
        type: 'decimal',
        precision: 10,
        scale: 2,
        nullable: true
    )]
    private ?string $extraPrice = '0.00';



    // Produits qui utilisent cet ingrédient
    #[ORM\ManyToMany(
        targetEntity: Product::class,
        mappedBy: 'ingredients'
    )]
    private Collection $products;



    public function __construct()
    {
        $this->products = new ArrayCollection();
    }



    public function getId(): ?int
    {
        return $this->id;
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



    public function getStock(): ?int
    {
        return $this->stock;
    }


    public function setStock(int $stock): static
    {
        $this->stock = $stock;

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


        return $this;
    }




    public function isExtra(): ?bool
    {
        return $this->isExtra;
    }


    public function setIsExtra(bool $isExtra): static
    {
        $this->isExtra = $isExtra;

        return $this;
    }



    public function getExtraPrice(): ?string
    {
        return $this->extraPrice;
    }


    public function setExtraPrice(?string $extraPrice): static
    {
        $this->extraPrice = $extraPrice;

        return $this;
    }



    /**
     * Produits associés
     */
    public function getProducts(): Collection
    {
        return $this->products;
    }



    public function addProduct(Product $product): static
    {
        if (!$this->products->contains($product)) {

            $this->products->add($product);
        }

        return $this;
    }



    public function removeProduct(Product $product): static
    {
        $this->products->removeElement($product);

        return $this;
    }



    // Permet à EasyAdmin d'afficher le nom
    public function __toString(): string
    {
        return $this->name ?? '';
    }
}