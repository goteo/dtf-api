<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261223185616 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Allow DTF production callback as redirect URI for the DTFCrowd OAuth2 client';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("
            UPDATE oauth2_client
            SET redirect_uris = CONCAT_WS(' ', redirect_uris, 'https://dtf.v4.goteo.org/login/callback')
            WHERE identifier = 'xbGDbuROKDycR31Y'
              AND (redirect_uris IS NULL OR NOT FIND_IN_SET('https://dtf.v4.goteo.org/login/callback', REPLACE(redirect_uris, ' ', ',')))
        ");
    }

    public function down(Schema $schema): void
    {
        $this->addSql("
            UPDATE oauth2_client
            SET redirect_uris = NULLIF(TRIM(REPLACE(REPLACE(redirect_uris, ' https://dtf.v4.goteo.org/login/callback', ''), 'https://dtf.v4.goteo.org/login/callback ', '')), '')
            WHERE identifier = 'xbGDbuROKDycR31Y'
        ");
    }
}
