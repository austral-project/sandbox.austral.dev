<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261217173625 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE austral_seo_password (id VARCHAR(40) NOT NULL, label VARCHAR(255) NOT NULL, hash VARCHAR(255) DEFAULT NULL, is_active TINYINT DEFAULT 1 NOT NULL, expires_at DATETIME DEFAULT NULL, created DATETIME DEFAULT NULL, updated DATETIME DEFAULT NULL, password_list_id VARCHAR(40) NOT NULL, INDEX IDX_B3C1096515214784 (password_list_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE austral_seo_password_list (id VARCHAR(40) NOT NULL, name VARCHAR(255) NOT NULL, created DATETIME DEFAULT NULL, updated DATETIME DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE austral_seo_redirection (id VARCHAR(40) NOT NULL, url_source VARCHAR(255) DEFAULT NULL, url_destination VARCHAR(255) DEFAULT NULL, status_code INT DEFAULT 301 NOT NULL, domain_id VARCHAR(40) DEFAULT NULL, language VARCHAR(255) NOT NULL, is_active TINYINT DEFAULT 0 NOT NULL, is_auto_generate TINYINT DEFAULT 0 NOT NULL, created DATETIME DEFAULT NULL, updated DATETIME DEFAULT NULL, url_parameter_id VARCHAR(40) DEFAULT NULL, INDEX austral_seo_redirection_source (domain_id, language, url_source, is_active), INDEX IDX_9F2AC11680FAF9E (url_parameter_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE austral_seo_url_parameter (id VARCHAR(40) NOT NULL, object_class VARCHAR(255) NOT NULL, object_id VARCHAR(64) NOT NULL, domain_id VARCHAR(40) DEFAULT NULL, language VARCHAR(255) NOT NULL, path VARCHAR(255) NOT NULL, path_last VARCHAR(255) NOT NULL, name VARCHAR(255) DEFAULT NULL, status VARCHAR(50) NOT NULL, seo_title VARCHAR(255) DEFAULT NULL, seo_description LONGTEXT DEFAULT NULL, seo_canonical VARCHAR(255) DEFAULT NULL, is_index TINYINT DEFAULT 1 NOT NULL, is_follow TINYINT DEFAULT 1 NOT NULL, in_sitemap TINYINT DEFAULT 1 NOT NULL, social_title VARCHAR(255) DEFAULT NULL, social_description LONGTEXT DEFAULT NULL, social_image VARCHAR(255) DEFAULT NULL, is_tree_view TINYINT DEFAULT 1 NOT NULL, access VARCHAR(20) DEFAULT \'public\' NOT NULL, cropper_data JSON DEFAULT NULL, created DATETIME DEFAULT NULL, updated DATETIME DEFAULT NULL, INDEX austral_seo_url_parameter_object_class_id (object_class, object_id), UNIQUE INDEX austral_seo_url_parameter_object (domain_id, language, object_class, object_id), UNIQUE INDEX austral_seo_url_parameter_path (domain_id, language, path), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE austral_seo_url_parameter_password_list (url_parameter_id VARCHAR(40) NOT NULL, password_list_id VARCHAR(40) NOT NULL, INDEX IDX_A00AEEFF680FAF9E (url_parameter_id), INDEX IDX_A00AEEFF15214784 (password_list_id), PRIMARY KEY (url_parameter_id, password_list_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE austral_seo_password ADD CONSTRAINT FK_B3C1096515214784 FOREIGN KEY (password_list_id) REFERENCES austral_seo_password_list (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE austral_seo_redirection ADD CONSTRAINT FK_9F2AC11680FAF9E FOREIGN KEY (url_parameter_id) REFERENCES austral_seo_url_parameter (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE austral_seo_url_parameter_password_list ADD CONSTRAINT FK_A00AEEFF680FAF9E FOREIGN KEY (url_parameter_id) REFERENCES austral_seo_url_parameter (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE austral_seo_url_parameter_password_list ADD CONSTRAINT FK_A00AEEFF15214784 FOREIGN KEY (password_list_id) REFERENCES austral_seo_password_list (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE austral_seo_password DROP FOREIGN KEY FK_B3C1096515214784');
        $this->addSql('ALTER TABLE austral_seo_redirection DROP FOREIGN KEY FK_9F2AC11680FAF9E');
        $this->addSql('ALTER TABLE austral_seo_url_parameter_password_list DROP FOREIGN KEY FK_A00AEEFF680FAF9E');
        $this->addSql('ALTER TABLE austral_seo_url_parameter_password_list DROP FOREIGN KEY FK_A00AEEFF15214784');
        $this->addSql('DROP TABLE austral_seo_password');
        $this->addSql('DROP TABLE austral_seo_password_list');
        $this->addSql('DROP TABLE austral_seo_redirection');
        $this->addSql('DROP TABLE austral_seo_url_parameter');
        $this->addSql('DROP TABLE austral_seo_url_parameter_password_list');
    }
}
