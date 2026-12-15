<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261211190339 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE austral_content_block_guideline DROP FOREIGN KEY `FK_6C7FC2ADD05A97B0`');
        $this->addSql('DROP TABLE austral_content_block_guideline');
        $this->addSql('ALTER TABLE austral_content_block_editor_component DROP is_guideline_view, DROP slots');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE austral_content_block_guideline (id VARCHAR(40) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, name VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, category VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT \'default\' NOT NULL COLLATE `utf8mb4_unicode_ci`, keyname VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, position INT DEFAULT 0, components_updated DATETIME DEFAULT NULL, domain_id VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, created DATETIME DEFAULT NULL, updated DATETIME DEFAULT NULL, editor_component_id VARCHAR(40) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, INDEX IDX_6C7FC2ADD05A97B0 (editor_component_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE austral_content_block_guideline ADD CONSTRAINT `FK_6C7FC2ADD05A97B0` FOREIGN KEY (editor_component_id) REFERENCES austral_content_block_editor_component (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE austral_content_block_editor_component ADD is_guideline_view TINYINT DEFAULT 1, ADD slots JSON NOT NULL');
    }
}
