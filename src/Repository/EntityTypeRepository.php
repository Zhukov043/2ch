<?php

namespace App\Repository;

use App\Entity\EntityType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<EntityType>
 */
class EntityTypeRepository extends ServiceEntityRepository
{
    public function __construct(private EntityManagerInterface $em, ManagerRegistry $registry)
    {
        parent::__construct($registry, EntityType::class);
    }

    public function newEntity(EntityType $entity, $isFlush = True) : EntityType 
    {
        $this->em->persist($entity);

        if ($isFlush) $this->em->flush();

        return $entity;
    }

    public function findEntity (?int $id, string $type): EntityType
    {
        $entity = new EntityType;
        $entity = $this->findOneBy(['origId' => $id, 'type' => $type]);

        return $entity;
    }

    public function findById (?int $id): EntityType
    {
        $entity = new EntityType;
        $entity = $this->findOneBy(['id' => $id]);

        return $entity;
    }
    
}
