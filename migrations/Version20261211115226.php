<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261211115226 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE austral_content_block_component (id VARCHAR(40) NOT NULL, object_classname VARCHAR(255) DEFAULT NULL, object_id VARCHAR(255) DEFAULT NULL, area VARCHAR(255) DEFAULT \'master\' NOT NULL, slot VARCHAR(255) DEFAULT NULL, position INT DEFAULT 0, variant VARCHAR(255) DEFAULT NULL, styles JSON NOT NULL, anchor VARCHAR(255) DEFAULT NULL, css_class VARCHAR(255) DEFAULT NULL, is_enabled TINYINT DEFAULT 1 NOT NULL, created DATETIME DEFAULT NULL, updated DATETIME DEFAULT NULL, parent_id VARCHAR(40) DEFAULT NULL, editor_component_id VARCHAR(40) DEFAULT NULL, library_id VARCHAR(40) DEFAULT NULL, INDEX austral_content_block_component_owner (object_classname, object_id, area), INDEX IDX_33F3D360727ACA70 (parent_id), INDEX IDX_33F3D360D05A97B0 (editor_component_id), INDEX IDX_33F3D360FE2541D7 (library_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE austral_content_block_component_value (id VARCHAR(40) NOT NULL, row_index INT DEFAULT 0 NOT NULL, position INT DEFAULT 0, content LONGTEXT DEFAULT NULL, date DATETIME DEFAULT NULL, image VARCHAR(255) DEFAULT NULL, file VARCHAR(255) DEFAULT NULL, link_type VARCHAR(255) DEFAULT NULL, link_url VARCHAR(255) DEFAULT NULL, link_email VARCHAR(255) DEFAULT NULL, link_phone VARCHAR(255) DEFAULT NULL, link_picto VARCHAR(255) DEFAULT NULL, link_entity_key VARCHAR(255) DEFAULT NULL, data JSON NOT NULL, cropper_data JSON DEFAULT NULL, created DATETIME DEFAULT NULL, updated DATETIME DEFAULT NULL, component_id VARCHAR(40) NOT NULL, parent_id VARCHAR(40) DEFAULT NULL, editor_component_type_id VARCHAR(40) DEFAULT NULL, INDEX IDX_E3105CFBE2ABAFFF (component_id), INDEX IDX_E3105CFB727ACA70 (parent_id), INDEX IDX_E3105CFBC30A5FFA (editor_component_type_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE austral_content_block_editor_component (id VARCHAR(40) NOT NULL, keyname VARCHAR(255) DEFAULT NULL, name VARCHAR(255) NOT NULL, category VARCHAR(255) DEFAULT \'default\' NOT NULL, image VARCHAR(255) DEFAULT NULL, graphicItem VARCHAR(255) DEFAULT NULL, is_container TINYINT DEFAULT 0, is_guideline_view TINYINT DEFAULT 1, is_enabled TINYINT DEFAULT 1, position INT DEFAULT 0, templates JSON NOT NULL, variants JSON NOT NULL, style_axes JSON NOT NULL, slots JSON NOT NULL, accepts JSON NOT NULL, restrictions JSON NOT NULL, data_provider VARCHAR(255) DEFAULT NULL, render_cache TINYINT DEFAULT 0 NOT NULL, created DATETIME DEFAULT NULL, updated DATETIME DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE austral_content_block_editor_component_type (id VARCHAR(40) NOT NULL, keyname VARCHAR(255) NOT NULL, name VARCHAR(255) NOT NULL, type VARCHAR(255) NOT NULL, options JSON NOT NULL, variants JSON NOT NULL, position INT DEFAULT 0, is_required TINYINT DEFAULT 0 NOT NULL, created DATETIME DEFAULT NULL, updated DATETIME DEFAULT NULL, editor_component_id VARCHAR(40) DEFAULT NULL, parent_id VARCHAR(40) DEFAULT NULL, INDEX IDX_3991CFF8D05A97B0 (editor_component_id), INDEX IDX_3991CFF8727ACA70 (parent_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE austral_content_block_guideline (id VARCHAR(40) NOT NULL, name VARCHAR(255) DEFAULT NULL, category VARCHAR(255) DEFAULT \'default\' NOT NULL, keyname VARCHAR(255) DEFAULT NULL, position INT DEFAULT 0, components_updated DATETIME DEFAULT NULL, domain_id VARCHAR(255) DEFAULT NULL, created DATETIME DEFAULT NULL, updated DATETIME DEFAULT NULL, editor_component_id VARCHAR(40) DEFAULT NULL, INDEX IDX_6C7FC2ADD05A97B0 (editor_component_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE austral_content_block_library (id VARCHAR(40) NOT NULL, keyname VARCHAR(255) NOT NULL, graphicItem VARCHAR(255) DEFAULT NULL, accessible_in_content TINYINT DEFAULT 0 NOT NULL, template_path VARCHAR(255) DEFAULT NULL, restrictions JSON NOT NULL, css_class VARCHAR(255) DEFAULT NULL, render_cache TINYINT DEFAULT 0 NOT NULL, domain_id VARCHAR(255) DEFAULT NULL, created DATETIME DEFAULT NULL, updated DATETIME DEFAULT NULL, UNIQUE INDEX austral_content_block_library_keyname (keyname, domain_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE austral_content_block_library_translate (id VARCHAR(40) NOT NULL, name VARCHAR(255) NOT NULL, is_enabled TINYINT DEFAULT 1, image VARCHAR(255) DEFAULT NULL, language VARCHAR(4) NOT NULL, is_referent TINYINT DEFAULT 0 NOT NULL, components_updated DATETIME DEFAULT NULL, created DATETIME DEFAULT NULL, updated DATETIME DEFAULT NULL, master_id VARCHAR(40) DEFAULT NULL, INDEX IDX_ABEF642D13B3DB11 (master_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE austral_content_block_navigation (id VARCHAR(40) NOT NULL, keyname VARCHAR(255) NOT NULL, template_path VARCHAR(255) DEFAULT NULL, css_class VARCHAR(255) DEFAULT NULL, domain_id VARCHAR(255) DEFAULT NULL, created DATETIME DEFAULT NULL, updated DATETIME DEFAULT NULL, UNIQUE INDEX austral_content_block_navigation_keyname (keyname, domain_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE austral_content_block_navigation_translate (id VARCHAR(40) NOT NULL, name VARCHAR(255) NOT NULL, is_enabled TINYINT DEFAULT 1, language VARCHAR(4) NOT NULL, is_referent TINYINT DEFAULT 0 NOT NULL, components_updated DATETIME DEFAULT NULL, created DATETIME DEFAULT NULL, updated DATETIME DEFAULT NULL, master_id VARCHAR(40) DEFAULT NULL, INDEX IDX_968843F213B3DB11 (master_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE austral_content_block_component ADD CONSTRAINT FK_33F3D360727ACA70 FOREIGN KEY (parent_id) REFERENCES austral_content_block_component (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE austral_content_block_component ADD CONSTRAINT FK_33F3D360D05A97B0 FOREIGN KEY (editor_component_id) REFERENCES austral_content_block_editor_component (id) ON DELETE RESTRICT');
        $this->addSql('ALTER TABLE austral_content_block_component ADD CONSTRAINT FK_33F3D360FE2541D7 FOREIGN KEY (library_id) REFERENCES austral_content_block_library (id) ON DELETE RESTRICT');
        $this->addSql('ALTER TABLE austral_content_block_component_value ADD CONSTRAINT FK_E3105CFBE2ABAFFF FOREIGN KEY (component_id) REFERENCES austral_content_block_component (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE austral_content_block_component_value ADD CONSTRAINT FK_E3105CFB727ACA70 FOREIGN KEY (parent_id) REFERENCES austral_content_block_component_value (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE austral_content_block_component_value ADD CONSTRAINT FK_E3105CFBC30A5FFA FOREIGN KEY (editor_component_type_id) REFERENCES austral_content_block_editor_component_type (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE austral_content_block_editor_component_type ADD CONSTRAINT FK_3991CFF8D05A97B0 FOREIGN KEY (editor_component_id) REFERENCES austral_content_block_editor_component (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE austral_content_block_editor_component_type ADD CONSTRAINT FK_3991CFF8727ACA70 FOREIGN KEY (parent_id) REFERENCES austral_content_block_editor_component_type (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE austral_content_block_guideline ADD CONSTRAINT FK_6C7FC2ADD05A97B0 FOREIGN KEY (editor_component_id) REFERENCES austral_content_block_editor_component (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE austral_content_block_library_translate ADD CONSTRAINT FK_ABEF642D13B3DB11 FOREIGN KEY (master_id) REFERENCES austral_content_block_library (id)');
        $this->addSql('ALTER TABLE austral_content_block_navigation_translate ADD CONSTRAINT FK_968843F213B3DB11 FOREIGN KEY (master_id) REFERENCES austral_content_block_navigation (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE austral_content_block_component DROP FOREIGN KEY FK_33F3D360727ACA70');
        $this->addSql('ALTER TABLE austral_content_block_component DROP FOREIGN KEY FK_33F3D360D05A97B0');
        $this->addSql('ALTER TABLE austral_content_block_component DROP FOREIGN KEY FK_33F3D360FE2541D7');
        $this->addSql('ALTER TABLE austral_content_block_component_value DROP FOREIGN KEY FK_E3105CFBE2ABAFFF');
        $this->addSql('ALTER TABLE austral_content_block_component_value DROP FOREIGN KEY FK_E3105CFB727ACA70');
        $this->addSql('ALTER TABLE austral_content_block_component_value DROP FOREIGN KEY FK_E3105CFBC30A5FFA');
        $this->addSql('ALTER TABLE austral_content_block_editor_component_type DROP FOREIGN KEY FK_3991CFF8D05A97B0');
        $this->addSql('ALTER TABLE austral_content_block_editor_component_type DROP FOREIGN KEY FK_3991CFF8727ACA70');
        $this->addSql('ALTER TABLE austral_content_block_guideline DROP FOREIGN KEY FK_6C7FC2ADD05A97B0');
        $this->addSql('ALTER TABLE austral_content_block_library_translate DROP FOREIGN KEY FK_ABEF642D13B3DB11');
        $this->addSql('ALTER TABLE austral_content_block_navigation_translate DROP FOREIGN KEY FK_968843F213B3DB11');
        $this->addSql('DROP TABLE austral_content_block_component');
        $this->addSql('DROP TABLE austral_content_block_component_value');
        $this->addSql('DROP TABLE austral_content_block_editor_component');
        $this->addSql('DROP TABLE austral_content_block_editor_component_type');
        $this->addSql('DROP TABLE austral_content_block_guideline');
        $this->addSql('DROP TABLE austral_content_block_library');
        $this->addSql('DROP TABLE austral_content_block_library_translate');
        $this->addSql('DROP TABLE austral_content_block_navigation');
        $this->addSql('DROP TABLE austral_content_block_navigation_translate');
    }
}
