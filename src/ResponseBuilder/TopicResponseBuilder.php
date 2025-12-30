<?php

namespace App\ResponseBuilder;

use App\Factory\TopicFactory;
use App\Resource\TopicResource;
use Symfony\Component\HttpFoundation\JsonResponse;

class TopicResponseBuilder
{
    public function __construct(
        private TopicFactory $topicFactory,
        private TopicResource $topicResource)
    {
    }

    public function findAllTopicsResponse (array $topics, $status = 200, $headers = [], $isJson = True)
    {
        $topicDTOs = $this->topicFactory->createDTOs($topics);
        $topicResource = $this->topicResource->topicCollection($topicDTOs);
        return new JsonResponse($topicResource, $status, $headers, $isJson);
    }
}