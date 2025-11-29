<?php

namespace App\Command;

use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'db:setup',
    description: 'Create database schema'
)]
class SetupDatabaseCommand extends Command
{
    public function __construct(
        private EntityManager $em
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln('Creating database schema...');

        $metadata = $this->em->getMetadataFactory()->getAllMetadata();
        $schemaTool = new SchemaTool($this->em);

        try {
            $schemaTool->dropSchema($metadata);
        } catch (\Exception $e) {
            // Ignore if schema doesn't exist
        }

        $schemaTool->createSchema($metadata);

        $output->writeln('Database schema created successfully!');

        return Command::SUCCESS;
    }
}