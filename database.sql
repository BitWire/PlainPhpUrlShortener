CREATE DATABASE `shortener`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE TABLE `shortener`.`shortenedUrls` (
    `longUrl` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL , 
    `shortUrl` VARCHAR(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL , 
    PRIMARY KEY (`longUrl`), 
    INDEX(`shortUrl`)
) ENGINE = InnoDB;