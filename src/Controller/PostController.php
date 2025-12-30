<?php

namespace App\Controller;

use App\Entity\Post;
use App\Entity\Topic;
use App\Entity\EntityType;
use App\Factory\PostFactory;
use App\ResponseBuilder\PostResponseBuilder;
use App\Service\EntityTypeService;
use App\Service\PostService;
use App\Service\TopicService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class PostController extends AbstractController
{
    public function __construct(
        private PostService $postService,
        private PostFactory $postFactory,
        private PostResponseBuilder $postResponce)
    {
    }

    #[Route('/api/{topicName}/newpost', name: 'post_create', methods: ['POST'])]
    public function createPost(
        $topicName,
        Request $request,
        EntityTypeService $entityService,
        TopicService $topicService): JsonResponse
    {
        $topic = $topicService->findByName($topicName);

        $data = json_decode($request->getContent(), true);
        $data['parent'] = $topic->getId();
        
        $postDTO = $this->postFactory->createInputDTO($data);

        $post = $this->postService->newPost($postDTO);

        $entity = new EntityType;
        $entity->setOrigId($post->getId());
        $entity->setType('post');
        $entity = $entityService->newEntity($entity);

        return $this->postResponce->createPostResponse($post);
    }

    #[Route('/api/{postId}/comment', name: 'new_comment_create', methods: ['POST'])]
    public function createFirstComment(
        $postId,
        Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $data['parent'] = $postId;

        $postDTO = $this->postFactory->createInputDTO($data);

        $post = $this->postService->newPost($postDTO);

        return $this->postResponce->createPostResponse($post);
    }

    #[Route('/api/{postId}/{replyTo}/comment', name: 'comment_create', methods: ['POST'])]
    public function createComment(
        $postId,
        $replyTo,
        Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $data['parent'] = $postId;
        $data['replyTo'] = $replyTo;

        $postDTO = $this->postFactory->createInputDTO($data);

        $post = $this->postService->newPost($postDTO);

        return $this->postResponce->createPostResponse($post);
    }
}
