<?php
declare(strict_types=1);

namespace Bitwire\PlainUrlShortener;

use Exception;
use mysqli;

/**
 * Basic Database Implementation specific for this Usecase
 *
 * @package Bitwire\PlainUrlShortener
 */
class Database
{
    private mysqli $connection;

    private readonly string $table;

    public function __construct(AppConfig $config)
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        $this->connection = new mysqli(
            $config->dbHost,
            $config->dbUser,
            $config->dbPassword,
            $config->dbName,
            $config->dbPort,
        );
    
        $this->connection->set_charset('utf8mb4');

        if ($this->connection->connect_errno) {
            throw new \RuntimeException('DB connection failed: ' . $this->connection->connect_error);
        }

        $this->table = $config->dbTable;
    }

    /**
     * Save the shortUrl id and the longUrl in the database
     * @param string $shortUrlId Id of the shortUrl
     * @param string $longUrl Full longUrl
     * @return null|string
     */
    public function save(string $shortUrlId, string $longUrl): ?string
    {
        $query = $this->connection->prepare('INSERT INTO ' . $this->table . '(shortUrl, longUrl) VALUES (?, ?)');
        $query->bind_param('ss', $shortUrlId, $longUrl);
        try {
            $query->execute();
        } catch (Exception $e) {
            //If longUrl already exists, show the saved shortUrl
            if ($e->getCode() === 1062) {
                return $this->findShortIdFromLong($longUrl);
            }
            return null;
        }
        
        $query->close();
        return $shortUrlId;
    }

    /**
     * Check if the shortUrl already exists to avoid code collisions
     *
     * @param string $shortUrlId Id of the shortUrl
     * @return bool
     */
    public function doesShortExist(string $shortUrlId): bool
    {
        $query = $this->connection->prepare('SELECT EXISTS(SELECT 1 FROM ' . $this->table . ' WHERE shortUrl = ?) AS value');
        $query->bind_param('s', $shortUrlId);
        $query->execute();
        $result = $query->get_result();
        $row = $result->fetch_assoc();
        $result->close();
        $query->close();
        return (bool)($row['value'] ?? false);
    }

    /**
     * Find the longUrl with the shortUrlId
     * @param string $shortUrlId Id of the shortUrl
     * @return null|string
     */
    public function findLongFromShortId(string $shortUrlId): ?string
    {
        return $this->find($shortUrlId, 'shortUrl', 'longUrl');
    }

    /**
     * Find the shortId from the LongUrl
     * @param string $longUrl Full LongUrl
     * @return null|string
     */
    public function findShortIdFromLong(string $longUrl): ?string
    {
        return $this->find($longUrl, 'longUrl', 'shortUrl');
    }

    /**
     * Generic Find function for this application table schema
     * @param string $search The longUrl or shortUrlId
     * @param string $searchColumn Which column you want to search, shortUrl or LongUrl
     * @return null|string
     */
    private function find(string $search, string $searchColumn = 'shortUrl', string $returnColumn = 'longUrl'): ?string
    {
        $query = $this->connection->prepare("SELECT $returnColumn FROM " . $this->table . " WHERE $searchColumn = ?");
        $query->bind_param('s', $search);
        $query->execute();
        $result = $query->get_result();
        $row = $result->fetch_assoc();
        $result->close();
        $query->close();
        return $row[$returnColumn] ?? null;
    }
}
