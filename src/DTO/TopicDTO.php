<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class TopicDTO
{
    #[Assert\NotBlank(allowNull: null, normalizer: 'trim')]
    public ?string $name = null;
}