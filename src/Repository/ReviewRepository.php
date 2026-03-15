<?php

namespace App\Repository;

use App\Entity\Review;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Review>
 */
class ReviewRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Review::class);
    }

    public function countFiveStarReviews(): array
    {
        return $this->createQueryBuilder('r')
            ->select('COUNT(r.id) as five_star_reviews')
            ->where('r.rating = 5')
            ->getQuery()
            ->getResult();
    }
}
