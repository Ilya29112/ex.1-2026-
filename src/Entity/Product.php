<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
#[ORM\Table(name: 'products')]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Category::class, inversedBy: 'products')]
    #[ORM\JoinColumn(name: 'category_id', referencedColumnName: 'id')]
    private ?Category $category = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private ?string $price = null;

    #[ORM\OneToOne(targetEntity: ProductDescription::class, mappedBy: 'product', cascade: ['persist', 'remove'])]
    private ?ProductDescription $description = null;

    #[ORM\OneToMany(targetEntity: ProductImage::class, mappedBy: 'product')]
    private Collection $images;

    #[ORM\ManyToMany(targetEntity: Brand::class, inversedBy: 'products')]
    #[ORM\JoinTable(name: 'product_brands')]
    private Collection $brands;

    #[ORM\OneToMany(targetEntity: Stock::class, mappedBy: 'product')]
    private Collection $stocks;

    #[ORM\ManyToMany(targetEntity: Discount::class, inversedBy: 'products')]
    #[ORM\JoinTable(name: 'product_discounts')]
    private Collection $discounts;

    #[ORM\OneToMany(targetEntity: OrderItem::class, mappedBy: 'product')]
    private Collection $orderItems;

    #[ORM\OneToMany(targetEntity: Review::class, mappedBy: 'product')]
    private Collection $reviews;

    public function __construct()
    {
        $this->images = new ArrayCollection();
        $this->brands = new ArrayCollection();
        $this->stocks = new ArrayCollection();
        $this->discounts = new ArrayCollection();
        $this->orderItems = new ArrayCollection();
        $this->reviews = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): self
    {
        $this->category = $category;
        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getPrice(): ?string
    {
        return $this->price;
    }

    public function setPrice(string $price): self
    {
        $this->price = $price;
        return $this;
    }

    public function getDescription(): ?ProductDescription
    {
        return $this->description;
    }

    public function setDescription(?ProductDescription $description): self
    {
        if ($description === null && $this->description !== null) {
            $this->description->setProduct(null);
        }

        if ($description !== null && $description->getProduct() !== $this) {
            $description->setProduct($this);
        }

        $this->description = $description;
        return $this;
    }

    public function getImages(): Collection
    {
        return $this->images;
    }

    public function getBrands(): Collection
    {
        return $this->brands;
    }

    public function getStocks(): Collection
    {
        return $this->stocks;
    }

    public function getDiscounts(): Collection
    {
        return $this->discounts;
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
