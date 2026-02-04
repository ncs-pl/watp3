<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260204134922 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE course (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL, credits INTEGER NOT NULL, description VARCHAR(255) NOT NULL, semester INTEGER NOT NULL, lectures INTEGER NOT NULL, practices INTEGER NOT NULL, labs INTEGER NOT NULL, mandatory BOOLEAN NOT NULL, responsible_id INTEGER DEFAULT NULL, CONSTRAINT FK_169E6FB9602AD315 FOREIGN KEY (responsible_id) REFERENCES instructor (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_169E6FB9602AD315 ON course (responsible_id)');
        $this->addSql('CREATE TABLE course_reference (course_id INTEGER NOT NULL, reference_id INTEGER NOT NULL, PRIMARY KEY (course_id, reference_id), CONSTRAINT FK_2C0209BF591CC992 FOREIGN KEY (course_id) REFERENCES course (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_2C0209BF1645DEA9 FOREIGN KEY (reference_id) REFERENCES reference (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_2C0209BF591CC992 ON course_reference (course_id)');
        $this->addSql('CREATE INDEX IDX_2C0209BF1645DEA9 ON course_reference (reference_id)');
        $this->addSql('CREATE TABLE instructor (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, firstname VARCHAR(255) NOT NULL, lastname VARCHAR(255) NOT NULL, position VARCHAR(255) NOT NULL)');
        $this->addSql('CREATE TABLE instructor_course (instructor_id INTEGER NOT NULL, course_id INTEGER NOT NULL, PRIMARY KEY (instructor_id, course_id), CONSTRAINT FK_6926B0E58C4FC193 FOREIGN KEY (instructor_id) REFERENCES instructor (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_6926B0E5591CC992 FOREIGN KEY (course_id) REFERENCES course (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_6926B0E58C4FC193 ON instructor_course (instructor_id)');
        $this->addSql('CREATE INDEX IDX_6926B0E5591CC992 ON instructor_course (course_id)');
        $this->addSql('CREATE TABLE program (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, subtitle VARCHAR(255) DEFAULT NULL, description VARCHAR(255) NOT NULL, semesters INTEGER NOT NULL, credits INTEGER NOT NULL, head_id INTEGER DEFAULT NULL, CONSTRAINT FK_92ED7784F41A619E FOREIGN KEY (head_id) REFERENCES instructor (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_92ED7784F41A619E ON program (head_id)');
        $this->addSql('CREATE TABLE program_course (program_id INTEGER NOT NULL, course_id INTEGER NOT NULL, PRIMARY KEY (program_id, course_id), CONSTRAINT FK_42DE51E33EB8070A FOREIGN KEY (program_id) REFERENCES program (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_42DE51E3591CC992 FOREIGN KEY (course_id) REFERENCES course (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_42DE51E33EB8070A ON program_course (program_id)');
        $this->addSql('CREATE INDEX IDX_42DE51E3591CC992 ON program_course (course_id)');
        $this->addSql('CREATE TABLE reference (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, publisher VARCHAR(255) DEFAULT NULL, date INTEGER NOT NULL, type VARCHAR(255) NOT NULL, identifier VARCHAR(255) NOT NULL, authors VARCHAR(255) NOT NULL)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE course');
        $this->addSql('DROP TABLE course_reference');
        $this->addSql('DROP TABLE instructor');
        $this->addSql('DROP TABLE instructor_course');
        $this->addSql('DROP TABLE program');
        $this->addSql('DROP TABLE program_course');
        $this->addSql('DROP TABLE reference');
    }
}
