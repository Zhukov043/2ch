<?php

namespace App\Service;

use App\DTO\PostInputDTO;
use App\Entity\EntityType;
use App\Entity\Post;
use App\Factory\PostFactory;
use App\Repository\PostRepository;

class PostService {

    public function __construct(
        private PostRepository $postRepository, 
        private PostFactory $postFactory)
    {
    }

    public function newPost (PostInputDTO $postInputDTO, $isFlush = True): Post 
    {
        $post = new Post;
        $post = $this->postFactory->create($postInputDTO);

        return $this->postRepository->newPost($post, $isFlush);
    }

    public function findPostById(?int $id) : Post 
    {
        return $this->postRepository->find($id);   
    }

    public function findByEntity (EntityType $entity): array
    {
        return $this->postRepository->findByEntity($entity->getId());
    }
}