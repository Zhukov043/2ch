<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;
use DateTimeImmutable;

class PostInputDTO
{
    #[Assert\NotBlank(allowNull: null, normalizer: 'trim')]
    public ?string $message = null;

    #[Assert\Type(DateTimeImmutable::class)]
    public ?\DateTimeImmutable $publishedAt = null;

    public ?int $replyTo = null;

    #[Assert\NotNull]
    public ?int $parentId = null;
}