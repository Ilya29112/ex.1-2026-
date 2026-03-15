<?php

namespace App\Repository;

use App\Entity\Order;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Order>
 */
class OrderRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Order::class);
    }

    public function findOrdersWithUserEmail(): array
    {
        return $this->createQueryBuilder('o')
            ->select('o.id as order_id, o.status, o.createdAt, u.email')
            ->join('o.user', 'u')
            ->orderBy('o.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findOrdersWithMultipleItems(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT oi.order_id, COUNT(oi.id) as items_count, o.status, u.email
            FROM order_items oi
            JOIN orders o ON oi.order_id = o.id
            JOIN users u ON o.user_id = u.id
            GROUP BY oi.order_id
            HAVING items_count > 1
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findOrderTotals(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT oi.order_id, SUM(oi.price * oi.quantity) as total_amount
            FROM order_items oi
            GROUP BY oi.order_id
            ORDER BY oi.order_id
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findOrdersWithoutShipments(): array
    {
        return $this->createQueryBuilder('o')
            ->select('o.id, o.status, o.user')
            ->leftJoin('o.shipment', 's')
            ->where('s.id IS NULL')
            ->getQuery()
            ->getResult();
    }

    public function findOrdersAboveAverageTotal(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT order_id, total_amount
            FROM (
                SELECT oi.order_id, SUM(oi.price * oi.quantity) as total_amount
                FROM order_items oi
                GROUP BY oi.order_id
            ) as order_totals
            WHERE total_amount > (
                SELECT AVG(total_amount) 
                FROM (
                    SELECT SUM(price * quantity) as total_amount 
                    FROM order_items 
                    GROUP BY order_id
                ) as avg_totals
            )
            ORDER BY total_amount DESC
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findOrdersWithDiscountedProducts(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT DISTINCT o.id, o.status, o.user_id, u.email
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN product_discounts pd ON oi.product_id = pd.product_id
            JOIN users u ON o.user_id = u.id
            ORDER BY o.id
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }
}
