<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261218050830 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE austral_website_config (id VARCHAR(40) NOT NULL, name VARCHAR(255) NOT NULL, with_domain TINYINT DEFAULT 0, keyname VARCHAR(255) NOT NULL, type VARCHAR(255) NOT NULL, function_name VARCHAR(255) DEFAULT NULL, created DATETIME DEFAULT NULL, updated DATETIME DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE austral_website_config_translate (id VARCHAR(40) NOT NULL, image VARCHAR(255) DEFAULT NULL, file VARCHAR(255) DEFAULT NULL, content_text LONGTEXT DEFAULT NULL, content_boolean TINYINT DEFAULT NULL, internal_link VARCHAR(255) DEFAULT NULL, language VARCHAR(4) NOT NULL, is_referent TINYINT DEFAULT 0 NOT NULL, created DATETIME DEFAULT NULL, updated DATETIME DEFAULT NULL, master_id VARCHAR(40) DEFAULT NULL, INDEX IDX_F53B42C513B3DB11 (master_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE austral_website_config_value_by_domain (id VARCHAR(40) NOT NULL, image VARCHAR(255) DEFAULT NULL, file VARCHAR(255) DEFAULT NULL, content_text LONGTEXT DEFAULT NULL, content_boolean TINYINT DEFAULT NULL, internal_link VARCHAR(255) DEFAULT NULL, domain_id VARCHAR(255) DEFAULT NULL, created DATETIME DEFAULT NULL, updated DATETIME DEFAULT NULL, config_id VARCHAR(40) DEFAULT NULL, INDEX IDX_B37531AF24DB0683 (config_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE austral_website_page (id VARCHAR(40) NOT NULL, keyname VARCHAR(128) NOT NULL, position INT NOT NULL, is_homepage TINYINT DEFAULT 0, austral_picto_class VARCHAR(50) DEFAULT NULL, entity_extends VARCHAR(128) DEFAULT NULL, created DATETIME DEFAULT NULL, updated DATETIME DEFAULT NULL, template VARCHAR(128) DEFAULT NULL, domain_id VARCHAR(255) DEFAULT NULL, parent_id VARCHAR(40) DEFAULT NULL, INDEX IDX_71ABB1C6727ACA70 (parent_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE austral_website_page_translate (id VARCHAR(40) NOT NULL, name VARCHAR(255) NOT NULL, ref_h1 VARCHAR(255) DEFAULT NULL, summary LONGTEXT DEFAULT NULL, image VARCHAR(255) DEFAULT NULL, image_reelname VARCHAR(255) DEFAULT NULL, image_alt VARCHAR(255) DEFAULT NULL, created DATETIME DEFAULT NULL, updated DATETIME DEFAULT NULL, language VARCHAR(4) NOT NULL, is_referent TINYINT DEFAULT 0 NOT NULL, cropper_data JSON DEFAULT NULL, components_updated DATETIME DEFAULT NULL, master_id VARCHAR(40) DEFAULT NULL, INDEX IDX_900A481713B3DB11 (master_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE austral_website_config_translate ADD CONSTRAINT FK_F53B42C513B3DB11 FOREIGN KEY (master_id) REFERENCES austral_website_config (id)');
        $this->addSql('ALTER TABLE austral_website_config_value_by_domain ADD CONSTRAINT FK_B37531AF24DB0683 FOREIGN KEY (config_id) REFERENCES austral_website_config_translate (id)');
        $this->addSql('ALTER TABLE austral_website_page ADD CONSTRAINT FK_71ABB1C6727ACA70 FOREIGN KEY (parent_id) REFERENCES austral_website_page (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE austral_website_page_translate ADD CONSTRAINT FK_900A481713B3DB11 FOREIGN KEY (master_id) REFERENCES austral_website_page (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE austral_website_config_translate DROP FOREIGN KEY FK_F53B42C513B3DB11');
        $this->addSql('ALTER TABLE austral_website_config_value_by_domain DROP FOREIGN KEY FK_B37531AF24DB0683');
        $this->addSql('ALTER TABLE austral_website_page DROP FOREIGN KEY FK_71ABB1C6727ACA70');
        $this->addSql('ALTER TABLE austral_website_page_translate DROP FOREIGN KEY FK_900A481713B3DB11');
        $this->addSql('DROP TABLE austral_website_config');
        $this->addSql('DROP TABLE austral_website_config_translate');
        $this->addSql('DROP TABLE austral_website_config_value_by_domain');
        $this->addSql('DROP TABLE austral_website_page');
        $this->addSql('DROP TABLE austral_website_page_translate');
    }
}
