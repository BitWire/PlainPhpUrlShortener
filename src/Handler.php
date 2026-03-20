<?php
declare(strict_types=1);

namespace Bitwire\PlainUrlShortener;

/**
 * Handler for the businesslogic
 *
 * @package Bitwire\PlainUrlShortener
 */
class Handler
{
    private Database $db;
    private readonly string $baseUrl;

    private readonly int $length;

    public function __construct(Database $database, AppConfig $config)
    {
        $this->db = $database;
        $this->baseUrl = $config->baseUrl;
        $this->length = $config->shortenedLength;
    }

    /**
     * Lookup a shortUrl and redirect to the longUrl
     *
     * @param string $id the numeric id of the shortUrl
     * @return void
     */
    public function lookupAndRedirect(string $id): void
    {
        $result = $this->db->findLongFromShortId($id);

        if ($result === null) {
            http_response_code(404) && exit('Not Found');
        }

        header('Location: ' . $result);
        http_response_code(302);
        exit;
    }

    /**
     * Store longUrl and return a shortUrl for it
     *
     * @param string $json
     * @return void
     */
    public function store(string $json): void
    {
        $input = json_decode($json, true);

        $longUrl = $this->validateUrl($input);

        $short = $this->getRandomString($this->length);

        while ($this->db->doesShortExist($short)) {
            $short = $this->getRandomString($this->length);
        }

        $result = $this->db->save($short, $longUrl);
        if ($result === null) {
            http_response_code(500) && exit('Something broke in the database');
        }
        http_response_code(200);
        exit(json_encode(['shortUrl' => $this->baseUrl . '/' . $result], JSON_UNESCAPED_SLASHES));
    }

    /**
     * Handle the redirect from the lookupAndRedirect function
     *
     * @param string $requestUri
     * @return void
     */
    public function handleRedirect(string $requestUri): void
    {
        http_response_code(202);
        exit('redirect happened to: ' . $this->baseUrl . $requestUri);
    }

    /**
     * Validate the user provided input
     *
     * @param array $input
     * @return string
     */
    private function validateUrl(array $input): string
    {
        if (!array_key_exists('url', $input)) {
            http_response_code(400) && exit('No url param present');
        }

        if (!filter_var($input['url'], FILTER_VALIDATE_URL, FILTER_FLAG_PATH_REQUIRED)) {
            http_response_code(400) && exit('No valid Url provided');
        }

        $url = filter_var($input['url'], FILTER_SANITIZE_URL);

        if (parse_url($this->baseUrl, PHP_URL_HOST) !== parse_url($url, PHP_URL_HOST)) {
            http_response_code(400) && exit('Invalid base domain');
        }

        return $url;
    }

    /**
     * Get a random string with a specified length
     *
     * @param int $length
     * @return string
     */
    private function getRandomString(int $length): string
    {
        $result = '';

        for ($i = 0; $i < $length; $i++) {
            $result .= random_int(0, 9);
        }

        return $result;
    }
}
