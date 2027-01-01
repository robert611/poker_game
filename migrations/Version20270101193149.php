<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20270101193149 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add case-insensitive unique indexes for username and email';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE UNIQUE INDEX UNIQ_USER_USERNAME_LOWER ON "user" (LOWER(username))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_USER_EMAIL_LOWER ON "user" (LOWER(email))');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX UNIQ_USER_USERNAME_LOWER');
        $this->addSql('DROP INDEX UNIQ_USER_EMAIL_LOWER');
    }
}
