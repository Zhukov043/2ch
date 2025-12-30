<?php

namespace App\Repository;

use App\Entity\Topic;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Topic>
 */
class TopicRepository extends ServiceEntityRepository
{
    public function __construct(private EntityManagerInterface $em, ManagerRegistry $registry)
    {
        parent::__construct($registry, Topic::class);
    }

    public function newTopic(Topic $topic, $isFlush = True) : Topic 
    {
        $this->em->persist($topic);

        if ($isFlush) $this->em->flush();

        return $topic;
    }

    public function findByName (string $name): Topic
    {
        return $this->findOneBy(['name' => $name]);
    }
}
