<?php

namespace App\Entity;

use App\Repository\PostRepository;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PostRepository::class)]
class Post
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Assert\NotBlank(allowNull: null, normalizer: 'trim')]
    #[ORM\Column(length: 2048)]
    private ?string $message = null;

    #[Assert\Type(DateTimeImmutable::class)]
    #[ORM\Column]
    private ?\DateTimeImmutable $publishedAt = null;

    #[ORM\Column(nullable: true)]
    private ?int $replyTo = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?EntityType $parent = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(string $message): static
    {
        $this->message = $message;

        return $this;
    }

    public function getPublishedAt(): ?\DateTimeImmutable
    {
        return $this->publishedAt;
    }

    public function setPublishedAt(\DateTimeImmutable $publishedAt): static
    {
        $this->publishedAt = $publishedAt;

        return $this;
    }

    public function getParent(): EntityType
    {
        return $this->parent;
    }

    public function setParent(EntityType $Parent): static
    {
        $this->parent = $Parent;

        return $this;
    }

    public function getReplyTo(): ?int
    {
        return $this->replyTo;
    }

    public function setReplyTo(?int $replyTo): static
    {
        $this->replyTo = $replyTo;

        return $this;
    }
}
