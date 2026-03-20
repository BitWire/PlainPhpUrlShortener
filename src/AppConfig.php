<?php
declare(strict_types=1);

namespace Bitwire\PlainUrlShortener;

/**
 * Rudamentary config Class which loads
 * all config values from an .env file
 * and holds them
 *
 */
readonly class AppConfig
{
    public string $baseUrl;

    public string $dbHost;
    public int $dbPort;
    public string $dbName;
    public string $dbUser;
    public string $dbPassword;
    public string $dbTable;

    public int $shortenedLength;

    public function __construct(string $envFile)
    {
        $env = parse_ini_file($envFile);
        $this->baseUrl          = $env['BASE_URL'] ?? 'https://maxenergy.de';
        
        $this->dbHost           = $env['DB_HOST'] ?? 'localhost';
        $this->dbPort           = (int)($env['DB_PORT'] ?? 3306);
        $this->dbName           = $env['DB_NAME'] ?? 'your db name';
        $this->dbUser           = $env['DB_USER'] ?? 'your db username';
        $this->dbPassword       = $env['DB_PASSWORD'] ?? 'your db password';
        $this->dbTable          = $env['DB_TABLE'] ?? 'shortenedUrls';

        $this->shortenedLength  = (int)($env['SHORTENED_LENGTH'] ?? 8);
    }
}
