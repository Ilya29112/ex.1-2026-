<?php

namespace App\Repository;

use App\Entity\Address;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Address>
 */
class AddressRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Address::class);
    }

    public function findAddressesWithCityAndCountry(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT a.id, a.address_line, u.email, ci.name as city_name, co.name as country_name
            FROM addresses a
            JOIN users u ON a.user_id = u.id
            JOIN cities ci ON a.city_id = ci.id
            JOIN countries co ON ci.country_id = co.id
            ORDER BY a.id
        ";

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }
}
