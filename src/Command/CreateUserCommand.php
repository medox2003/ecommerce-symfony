<?php

namespace App\Command;

use App\Entity\User;
use App\Security\UserRegistrar;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:user:create', description: 'Creates a new user with a hashed password.')]
final class CreateUserCommand extends Command
{
    public function __construct(private readonly UserRegistrar $userRegistrar)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('email', InputArgument::REQUIRED)
            ->addArgument('fullName', InputArgument::REQUIRED)
            ->addArgument('password', InputArgument::REQUIRED);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $user = (new User())
            ->setEmail($input->getArgument('email'))
            ->setFullName($input->getArgument('fullName'));

        try {
            $this->userRegistrar->register($user, $input->getArgument('password'));
        } catch (\DomainException $e) {
            $io->error($e->getMessage());
            return Command::FAILURE;
        }

        $io->success(sprintf('Created user #%d <%s>', $user->getId(), $user->getEmail()));

        return Command::SUCCESS;
    }
}
