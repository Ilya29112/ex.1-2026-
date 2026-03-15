<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function findUsersWithOrderCount(): array
    {
        return $this->createQueryBuilder('u')
            ->select('u.id, u.email, COUNT(o.id) as order_count')
            ->leftJoin('u.orders', 'o')
            ->groupBy('u.id')
            ->orderBy('u.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findUsersWithOrders(): array
    {
        return $this->createQueryBuilder('u')
            ->select('DISTINCT u.id, u.email')
            ->join('u.orders', 'o')
            ->orderBy('u.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findUsersWithoutOrders(): array
    {
        return $this->createQueryBuilder('u')
            ->select('u.id, u.email')
            ->leftJoin('u.orders', 'o')
            ->where('o.id IS NULL')
            ->getQuery()
            ->getResult();
    }

    public function findUsersWithRoles(): array
    {
        return $this->createQueryBuilder('u')
            ->select('u.id, u.email, r.name as role_name')
            ->leftJoin('u.roles', 'r')
            ->orderBy('u.id', 'ASC')
            ->addOrderBy('r.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findUsersWithoutRoles(): array
    {
        return $this->createQueryBuilder('u')
            ->select('u.id, u.email')
            ->leftJoin('u.roles', 'r')
            ->where('r.id IS NULL')
            ->getQuery()
            ->getResult();
    }

    public function findUsersWithoutAddresses(): array
    {
        return $this->createQueryBuilder('u')
            ->select('u.id, u.email')
            ->leftJoin('u.addresses', 'a')
            ->where('a.id IS NULL')
            ->getQuery()
            ->getResult();
    }

    public function findUsersWithMoreThanTwoOrders(): array
    {
        return $this->createQueryBuilder('u')
            ->select('u.id, u.email, COUNT(o.id) as order_count')
            ->join('u.orders', 'o')
            ->groupBy('u.id')
            ->having('order_count > 2')
            ->getQuery()
            ->getResult();
    }

    public function findUsersWithAboveAverageOrders(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT u.id, u.email, COUNT(o.id) as order_count
            FROM users u
            LEFT JOIN orders o ON u.id = o.user_id
            GROUP BY u.id, u.email
            HAVING order_count > (
                SELECT AVG(order_count) 
                FROM (
                    SELECT COUNT(o.id) as order_count 
                    FROM users u 
                    LEFT JOIN orders o ON u.id = o.user_id 
                    GROUP BY u.id
                ) as avg_orders
            )
            ORDER BY order_count DESC
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findUsersWithSpentMoreThan(float $amount = 1000): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT u.id, u.email, SUM(oi.price * oi.quantity) as total_spent
            FROM users u
            JOIN orders o ON u.id = o.user_id
            JOIN order_items oi ON o.id = oi.order_id
            GROUP BY u.id, u.email
            HAVING total_spent > :amount
            ORDER BY total_spent DESC
        ";

        return $conn->executeQuery($sql, ['amount' => $amount])->fetchAllAssociative();
    }

    public function findUsersWithBothOrdersAndReviews(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT u.id, u.email
            FROM users u
            WHERE u.id IN (SELECT DISTINCT user_id FROM orders)
              AND u.id IN (SELECT DISTINCT user_id FROM reviews)
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findUsersWithReviewsOnPurchasedProducts(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT DISTINCT u.id, u.email
            FROM users u
            JOIN reviews r ON u.id = r.user_id
            JOIN order_items oi ON r.product_id = oi.product_id
            JOIN orders o ON oi.order_id = o.id AND o.user_id = u.id
            ORDER BY u.id
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findUsersSubscribedToNewsletters(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT u.id, u.email, n.title as newsletter_title
            FROM users u
            JOIN newsletter_subscribers ns ON u.id = ns.user_id
            JOIN newsletters n ON ns.newsletter_id = n.id
            ORDER BY u.id
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findUsersPurchasedFromMinCategories(int $minCategories = 2): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT u.id, u.email, COUNT(DISTINCT p.category_id) as categories_purchased
            FROM users u
            JOIN orders o ON u.id = o.user_id
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            GROUP BY u.id, u.email
            HAVING categories_purchased >= :min
            ORDER BY categories_purchased DESC
        ";

        return $conn->executeQuery($sql, ['min' => $minCategories])->fetchAllAssociative();
    }

    public function countTotalUsers(): array
    {
        return $this->createQueryBuilder('u')
            ->select('COUNT(u.id) as total_users')
            ->getQuery()
            ->getResult();
    }

    public function findTop3UsersBySpent(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT u.id, u.email, SUM(oi.price * oi.quantity) as total_spent
            FROM users u
            JOIN orders o ON u.id = o.user_id
            JOIN order_items oi ON o.id = oi.order_id
            GROUP BY u.id, u.email
            ORDER BY total_spent DESC
            LIMIT 3
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }
}
