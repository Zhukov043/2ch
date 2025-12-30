<?php

namespace App\Service;

use App\Entity\EntityType;
use App\Repository\EntityTypeRepository;
use Doctrine\ORM\EntityManager;

class EntityTypeService {

    public function __construct(private EntityTypeRepository $entityRepository)
    {
    }

    public function newEntity (EntityType $entity, $isFlush = True): EntityType 
    {
        return $this->entityRepository->newEntity($entity, $isFlush);
    }

    public function findEntity (?int $id, string $type): EntityType
    {
        return $this->entityRepository->findEntity($id, $type);
    }

        public function findById (?int $id): EntityType
    {
        return $this->entityRepository->findById($id);
    }
}