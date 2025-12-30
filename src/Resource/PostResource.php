<?php

namespace App\Resource;

use Symfony\Component\Serializer\SerializerInterface;
use App\Entity\Post;

class PostResource 
{
    public function __construct(private SerializerInterface $serializer)
    {
    }

    public function postItem (Post $post): string
    {
        return $this->serializer->serialize($post, 'json');
    }

    public function postCollection (array $posts): string
    {
        return $this->serializer->serialize($posts, 'json');
    }
}