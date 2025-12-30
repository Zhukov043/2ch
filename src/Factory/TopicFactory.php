<?php

namespace App\Factory;

use App\DTO\TopicDTO;
use App\Entity\Topic;
use Doctrine\ORM\EntityManagerInterface;

class TopicFactory
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    //Создание сущности по DTO
    public function create(TopicDTO $topicDTO): Topic
    {
        $topic = new Topic;

        $topic->setName($topicDTO->name);

        return $topic;
    }

    //Создание DTO из сущности
    public function createDTO (Topic $topic): TopicDTO
    {
        $topicDTO = new TopicDTO;

        $topicDTO->name = $topic->getName();

        return $topicDTO;
    }

    //Создание списка DTO из списка сущностей
    public function createDTOs (array $topics): array
    {
        return array_map(fn($topic) => $this->createDTO($topic), $topics);
    }
}