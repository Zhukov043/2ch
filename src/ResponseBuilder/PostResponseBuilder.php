<?php

namespace App\ResponseBuilder;

use App\Factory\PostFactory;
use App\Resource\PostResource;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Entity\Post;

class PostResponseBuilder
{
    public function __construct(
        private PostFactory $postFactory,
        private PostResource $postResuorce)
    {
    }

    public function showPostsResponse (array $posts, $status = 200, $headers = [], $isJson = True)
    {
        $postDTOs = $this->postFactory->createDTOs($posts);
        $postDTOsResourse = $this->postResuorce->postCollection($postDTOs);

        return new JsonResponse($postDTOsResourse, $status, $headers, $isJson);
    }

    public function createPostResponse (Post $post, $status = 200, $headers = [], $isJson = True)
    {
        $postResourse = $this->postResuorce->postItem($post);
        return new JsonResponse($postResourse, $status, $headers, $isJson);
    }
}