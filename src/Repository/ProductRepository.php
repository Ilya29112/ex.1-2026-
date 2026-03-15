<?php

namespace App\Repository;

use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Product>
 */
class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    public function findProductsWithCategory(): array
    {
        return $this->createQueryBuilder('p')
            ->select('p.id, p.name as product_name, c.name as category_name, p.price')
            ->join('p.category', 'c')
            ->orderBy('p.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findProductsWithReviewCount(): array
    {
        return $this->createQueryBuilder('p')
            ->select('p.id, p.name as product_name, COUNT(r.id) as review_count')
            ->leftJoin('p.reviews', 'r')
            ->groupBy('p.id')
            ->orderBy('p.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findProductsWithoutReviews(): array
    {
        return $this->createQueryBuilder('p')
            ->select('p.id, p.name as product_name')
            ->leftJoin('p.reviews', 'r')
            ->where('r.id IS NULL')
            ->getQuery()
            ->getResult();
    }

    public function findProductsWithBrands(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT p.id, p.name as product_name, b.name as brand_name
            FROM products p
            LEFT JOIN product_brands pb ON p.id = pb.product_id
            LEFT JOIN brands b ON pb.brand_id = b.id
            ORDER BY p.id, b.name
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findProductsNeverOrdered(): array
    {
        return $this->createQueryBuilder('p')
            ->select('p.id, p.name')
            ->leftJoin('p.orderItems', 'oi')
            ->where('oi.id IS NULL')
            ->getQuery()
            ->getResult();
    }

    public function findProductsWithoutDiscounts(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT p.id, p.name
            FROM products p
            LEFT JOIN product_discounts pd ON p.id = pd.product_id
            WHERE pd.discount_id IS NULL
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findProductsOutOfStock(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT p.id, p.name
            FROM products p
            LEFT JOIN stocks s ON p.id = s.product_id
            WHERE s.id IS NULL OR s.quantity <= 0
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findProductsWithoutImages(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT p.id, p.name
            FROM products p
            LEFT JOIN product_images pi ON p.id = pi.product_id
            WHERE pi.id IS NULL
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findAveragePrice(): array
    {
        return $this->createQueryBuilder('p')
            ->select('AVG(p.price) as average_price')
            ->getQuery()
            ->getResult();
    }

    public function findAverageRatingPerProduct(): array
    {
        return $this->createQueryBuilder('p')
            ->select('p.id, p.name as product_name, AVG(r.rating) as average_rating')
            ->leftJoin('p.reviews', 'r')
            ->groupBy('p.id')
            ->orderBy('p.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findProductsAboveAveragePrice(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT id, name, price
            FROM products
            WHERE price > (SELECT AVG(price) FROM products)
            ORDER BY price DESC
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findProductsAboveAverageRating(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT p.id, p.name, AVG(r.rating) as avg_rating
            FROM products p
            JOIN reviews r ON p.id = r.product_id
            GROUP BY p.id, p.name
            HAVING avg_rating > (SELECT AVG(rating) FROM reviews)
            ORDER BY avg_rating DESC
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findProductsOrderedAboveAverage(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT p.id, p.name, COUNT(oi.id) as purchase_count
            FROM products p
            LEFT JOIN order_items oi ON p.id = oi.product_id
            GROUP BY p.id, p.name
            HAVING purchase_count > (
                SELECT AVG(purchase_count) 
                FROM (
                    SELECT COUNT(oi.id) as purchase_count 
                    FROM products p 
                    LEFT JOIN order_items oi ON p.id = oi.product_id 
                    GROUP BY p.id
                ) as avg_counts
            )
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findTop5BestSelling(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT p.id, p.name, COUNT(oi.id) as purchase_count
            FROM products p
            JOIN order_items oi ON p.id = oi.product_id
            GROUP BY p.id, p.name
            ORDER BY purchase_count DESC
            LIMIT 5
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findProductsWithDiscountsAndReviews(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT DISTINCT p.id, p.name
            FROM products p
            JOIN product_discounts pd ON p.id = pd.product_id
            JOIN reviews r ON p.id = r.product_id
            ORDER BY p.id
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }
}
