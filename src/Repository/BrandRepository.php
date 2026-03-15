<?php

namespace App\Repository;

use App\Entity\Brand;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Brand>
 */
class BrandRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Brand::class);
    }

    public function findProductCountPerBrand(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT b.name as brand_name, COUNT(pb.product_id) as product_count
            FROM brands b
            LEFT JOIN product_brands pb ON b.id = pb.brand_id
            GROUP BY b.id, b.name
            ORDER BY b.name
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findBrandsWithoutProducts(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT b.id, b.name
            FROM brands b
            LEFT JOIN product_brands pb ON b.id = pb.brand_id
            WHERE pb.product_id IS NULL
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findBrandsWithPurchasedProducts(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT DISTINCT b.id, b.name
            FROM brands b
            JOIN product_brands pb ON b.id = pb.brand_id
            JOIN order_items oi ON pb.product_id = oi.product_id
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findRevenueByBrand(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT b.name as brand_name, SUM(oi.price * oi.quantity) as total_revenue
            FROM brands b
            JOIN product_brands pb ON b.id = pb.brand_id
            JOIN products p ON pb.product_id = p.id
            JOIN order_items oi ON p.id = oi.product_id
            GROUP BY b.id, b.name
            ORDER BY total_revenue DESC
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }
}
