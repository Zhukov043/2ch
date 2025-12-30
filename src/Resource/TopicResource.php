<?php

namespace App\Resource;

use Symfony\Component\Serializer\SerializerInterface;
use App\Entity\Topic;

class TopicResource 
{
    public function __construct(private SerializerInterface $serializer)
    {
    }

    public function topicItem (Topic $topic): string
    {
        return $this->serializer->serialize($topic, 'json');
    }

    public function topicCollection (array $topics): string
    {
        return $this->serializer->serialize($topics, 'json');
    }
}