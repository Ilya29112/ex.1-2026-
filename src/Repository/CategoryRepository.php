<?php

namespace App\Repository;

use App\Entity\Category;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Category>
 */
class CategoryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Category::class);
    }

    public function findProductCountPerCategory(): array
    {
        return $this->createQueryBuilder('c')
            ->select('c.name as category_name, COUNT(p.id) as product_count')
            ->leftJoin('c.products', 'p')
            ->groupBy('c.id')
            ->orderBy('c.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findMaxPricePerCategory(): array
    {
        return $this->createQueryBuilder('c')
            ->select('c.name as category_name, MAX(p.price) as max_price')
            ->leftJoin('c.products', 'p')
            ->groupBy('c.id')
            ->orderBy('c.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findCategoriesWithoutProducts(): array
    {
        return $this->createQueryBuilder('c')
            ->select('c.id, c.name')
            ->leftJoin('c.products', 'p')
            ->where('p.id IS NULL')
            ->getQuery()
            ->getResult();
    }

    public function findCategoriesWithAboveAverageProducts(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT c.id, c.name, COUNT(p.id) as product_count
            FROM categories c
            LEFT JOIN products p ON c.id = p.category_id
            GROUP BY c.id, c.name
            HAVING product_count > (
                SELECT AVG(product_count) 
                FROM (
                    SELECT COUNT(p.id) as product_count 
                    FROM categories c 
                    LEFT JOIN products p ON c.id = p.category_id 
                    GROUP BY c.id
                ) as avg_counts
            )
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findRevenueByCategory(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT c.name as category_name, SUM(oi.price * oi.quantity) as total_revenue
            FROM categories c
            JOIN products p ON c.id = p.category_id
            JOIN order_items oi ON p.id = oi.product_id
            GROUP BY c.id, c.name
            ORDER BY total_revenue DESC
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findMostPopularProductPerCategory(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            WITH ProductSales AS (
                SELECT p.category_id, p.id as product_id, p.name, COUNT(oi.id) as sales_count
                FROM products p
                LEFT JOIN order_items oi ON p.id = oi.product_id
                GROUP BY p.category_id, p.id, p.name
            ),
            RankedProducts AS (
                SELECT category_id, product_id, name, sales_count,
                       ROW_NUMBER() OVER (PARTITION BY category_id ORDER BY sales_count DESC) as rn
                FROM ProductSales
            )
            SELECT c.name as category_name, rp.name as product_name, rp.sales_count
            FROM RankedProducts rp
            JOIN categories c ON rp.category_id = c.id
            WHERE rp.rn = 1 AND rp.sales_count > 0
            ORDER BY c.name
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }
}
