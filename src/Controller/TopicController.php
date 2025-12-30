<?php

namespace App\Controller;

use App\Entity\EntityType;
use App\Entity\Post;
use App\ResponseBuilder\TopicResponseBuilder;
use App\Service\TopicService;
use App\Entity\Topic;
use App\ResponseBuilder\PostResponseBuilder;
use App\Service\EntityTypeService;
use App\Service\PostService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class TopicController extends AbstractController
{
    public function __construct(
        private TopicService $topicService,
        private TopicResponseBuilder $topicResponse,
        private EntityTypeService $entityService,
        private PostService $postService,
        private PostResponseBuilder $postResponse)
    {
    }

    #[Route('/api/topics', name: 'topics_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $topics = $this->topicService->findAll();
    
        return $this->topicResponse->findAllTopicsResponse($topics);
    }

    #[Route('/api/topics/{name}', name: 'show_posts', methods: ['GET'])]
    public function showPosts($name): JsonResponse
    {
        $topic = $this->topicService->findByName($name);
        $entity = new EntityType;
        $entity = $this->entityService->findEntity($topic->getId(), 'topic');
        
        $posts = $this->postService->findByEntity($entity);

        return $this->postResponse->showPostsResponse($posts);
    }

    #[Route('/api/topics/{topicName}/{postId}', name: 'show_post', methods: ['GET'])]
    public function showPost($postId): JsonResponse
    {
        $entity = new EntityType;
        $entity = $this->entityService->findEntity($postId, 'post');
        
        $posts = $this->postService->findByEntity($entity);

        return $this->postResponse->showPostsResponse($posts);
    }
}
