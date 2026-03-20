# URL Shortener in plain PHP

## Dependencies

* php8.2
* php-json
* php-mysqli

## Dev Dependencies

* [phpmd](https://github.com/phpmd/phpmd) For Mess detection
* [phpstan](https://github.com/phpstan/phpstan) For static analysis
* [php_codesniffer](https://github.com/PHPCSStandards/PHP_CodeSniffer/) For adhering to coding standards
* [php-compatibility](https://github.com/PHPCompatibility/PHPCompatibility) For checking for php cross version compatibility

## Needed services

* Mysql-8 or compatible MariaDB version

## Setup

1. Use the [database.sql](./database.sql) file to create the database and the table required for this application by importing or copy/pasting the sql
2. Run `composer install`
3. Put the credentials for the database in the .env file
4. Start the internal php webserver via `php -S localhost:8000` or set it up behind nginx

## Documentation

See the [openapi.yaml](./openapi.yaml) file

## Technical Questions

### How to make sure to only work with valid URLs?

We're checking every incoming `/shorten` request if the url uses the baseURL from the provided `.env`, every other url gets an error 400

### How to circumvent possible Code collisions?

If the url from the `/shorten` request is already present, the Application returns the already existing `shortUrl` to keep consistency.
It also checks every generated `shortUrl` against the database to make sure it doesnt exist yet, and if it does, it generates new shortUrls until
it is a free `shortUrl`.

### What would you change if you had more Time?

I would add Unit and Functional tests to it, those sadly didn't fit in the timeframe anymore. Besides that, I would probably dive deeper into
the documentation to find more elegant solutions specifically for the "Request routing", Database and Response handling.
Those could get more sophisticated with more time.

### How to scale the System?

Minimizing Database calls could help scale the system, potential solution for that would be using UUIDv4 as shorturl ids, which are unique enough that the risk
of a code collision is minimal to not require the "does the `shortUrl` already exist" checks. Besides that, the service is already very small and should scale well.
