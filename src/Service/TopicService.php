<?php

namespace App\Service;

use App\Entity\Topic;
use App\Repository\TopicRepository;
use PhpParser\Node\Scalar\Int_;

class TopicService {

    public function __construct(private TopicRepository $topicRepository)
    {
    }

    public function newTopic (Topic $topic, $isFlush = True): Topic {

        return $this->topicRepository->newTopic($topic, $isFlush);
    }

    public function findTopicById(?int $id) 
    {
        return $this->topicRepository->find($id);   
    }

    public function findAll()
    {
        return $this->topicRepository->findAll();
    }

    public function findByName(string $name) : Topic 
    {
        return $this->topicRepository->findByName($name);
    }
}