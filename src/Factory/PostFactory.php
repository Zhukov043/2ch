<?php

namespace App\Factory;

use App\DTO\PostInputDTO;
use App\Entity\EntityType;
use App\Entity\Post;
use App\Service\EntityTypeService;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\Expr\Func;
use PhpParser\Node\Expr\AssignOp\Pow;

class PostFactory
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    //Создание сущности по DTO
    public function create(PostInputDTO $postInputDTO): Post
    {
        $parent = $this->em->getReference(EntityType::class, $postInputDTO->parentId);
        $post = new Post;

        $post->setMessage($postInputDTO->message);
        $post->setPublishedAt($postInputDTO->publishedAt);
        $post->setReplyTo($postInputDTO->replyTo);
        $post->setParent($parent);

        return $post;
    }

    //Создание DTO по сущности
    public function createDTO (Post $post): PostInputDTO
    {
        $parent = $post->getParent()->getId();

        $postInputDTO = new PostInputDTO;

        $postInputDTO->message = $post->getMessage();
        $postInputDTO->publishedAt = $post->getPublishedAt();
        $postInputDTO->replyTo = $post->getReplyTo();
        $postInputDTO->parentId = $parent;
        
        return $postInputDTO;
    }

    //Создание списка DTO по списку сущностей
    public function createDTOs (array $posts): array
    {
        return array_map(fn($post) => $this->createDTO($post), $posts);
    }
    
    //Создание DTO по массиву
    public function createInputDTO (array $data): PostInputDTO
    {
        $postDTO = new PostInputDTO;

        $postDTO->message = $data['message'];
        $postDTO->publishedAt = new \DateTimeImmutable ('now');  
        $postDTO->parentId = $data['parent'];
        $postDTO->replyTo = $data['replyTo'];

        return $postDTO;
    }
}