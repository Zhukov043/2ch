<?php

namespace App\Command;

use App\Entity\EntityType;
use App\Entity\Post;
use App\Entity\Topic;
use App\DTO\PostInputDTO;
use App\ResponseBuilder\PostResponseBuilder;
use App\Service\EntityTypeService;
use App\Service\TopicService;
use App\Service\PostService;
use DateTimeImmutable;
use PhpParser\Node\Expr\AssignOp\Pow;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'Test',
    description: 'Add a short description for your command',
)]
class TestCommand extends Command
{
    public function __construct(
        private PostService $postService,
        private TopicService $topicService,
        private EntityTypeService $entityService,
        private PostResponseBuilder $postResponse)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $data = [
            'message' => 'Есть ли у вас новогоднее настроение?',
            'publishedAt' => '2025-12-20',
            'parent' => 2
        ];

        // $topic = New Topic;
        // $topic->setName('Бред');
        // $this->topicService->newTopic($topic);
        // dd($topic);

        $postDTO = new PostInputDTO;

        $postDTO->message = $data['message'];
        $postDTO->publishedAt = new \DateTimeImmutable($data['publishedAt']);
        $postDTO->parentId = $data['parent'];
        //$this->postService->newPost($postDTO, false);

        $entity = new EntityType;
        $entity = $this->entityService->findEntity(1, 'topic');
        //$this->entityService->newEntity($entity);
        $array = $this->postService->findByEntity($entity);
        dd($this->postResponse->showPostsResponse($array));

        return Command::SUCCESS;
    }
}
