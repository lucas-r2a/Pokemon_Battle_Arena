<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251112112104 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE battle (id INT AUTO_INCREMENT NOT NULL, player1_equipe_id INT NOT NULL, player2_equipe_id INT NOT NULL, winner_equipe_id INT DEFAULT NULL, status VARCHAR(255) NOT NULL, battle_data JSON NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', finished_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_139917347D1D8397 (player1_equipe_id), INDEX IDX_13991734E4FFE596 (player2_equipe_id), INDEX IDX_139917349C147C3A (winner_equipe_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE pokemon_team (id INT AUTO_INCREMENT NOT NULL, equipe_id INT NOT NULL, pokemon_api_id INT NOT NULL, nickname VARCHAR(30) DEFAULT NULL, level INT NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_F849D85C6D861B89 (equipe_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE battle ADD CONSTRAINT FK_139917347D1D8397 FOREIGN KEY (player1_equipe_id) REFERENCES teams (id)');
        $this->addSql('ALTER TABLE battle ADD CONSTRAINT FK_13991734E4FFE596 FOREIGN KEY (player2_equipe_id) REFERENCES teams (id)');
        $this->addSql('ALTER TABLE battle ADD CONSTRAINT FK_139917349C147C3A FOREIGN KEY (winner_equipe_id) REFERENCES teams (id)');
        $this->addSql('ALTER TABLE pokemon_team ADD CONSTRAINT FK_F849D85C6D861B89 FOREIGN KEY (equipe_id) REFERENCES teams (id)');
        $this->addSql('ALTER TABLE teams ADD user_id INT NOT NULL');
        $this->addSql('ALTER TABLE teams ADD CONSTRAINT FK_96C22258A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_96C22258A76ED395 ON teams (user_id)');
        $this->addSql('ALTER TABLE user DROP id_user');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE battle DROP FOREIGN KEY FK_139917347D1D8397');
        $this->addSql('ALTER TABLE battle DROP FOREIGN KEY FK_13991734E4FFE596');
        $this->addSql('ALTER TABLE battle DROP FOREIGN KEY FK_139917349C147C3A');
        $this->addSql('ALTER TABLE pokemon_team DROP FOREIGN KEY FK_F849D85C6D861B89');
        $this->addSql('DROP TABLE battle');
        $this->addSql('DROP TABLE pokemon_team');
        $this->addSql('ALTER TABLE teams DROP FOREIGN KEY FK_96C22258A76ED395');
        $this->addSql('DROP INDEX IDX_96C22258A76ED395 ON teams');
        $this->addSql('ALTER TABLE teams DROP user_id');
        $this->addSql('ALTER TABLE user ADD id_user INT NOT NULL');
    }
}
