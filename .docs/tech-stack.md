# Tech Stack & Dependency Security Inventory

> **Last Scan:** 2026-12-02T17:57:14+07:00 | **OSV Source:** live OSV.dev | **Lockfile Fingerprint:** `c92d4b099d8afb8d`

## 1. Runtime & Core Stack
| Layer / Manifest | Component / Package | Count | Source |
|---|---|---|---|
| Node.js | `backend` | 0 direct deps | manifest |
| PHP/Composer | `laravel/laravel` | 3 direct deps | manifest |
| Node.js | `frontend` | 5 direct deps | manifest |

## 2. Production Dependencies (`prod` = 76, `dev` = 33)
| Scope | Ecosystem | Package | Version | Lockfile |
|---|---|---|---|---|
| `prod` | `Packagist` | `brick/math` | `1.0.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `carbonphp/carbon-doctrine-types` | `3.2.1` | `backend\composer.lock` |
| `prod` | `Packagist` | `dflydev/dot-access-data` | `3.0.3` | `backend\composer.lock` |
| `prod` | `Packagist` | `doctrine/inflector` | `2.1.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `doctrine/lexer` | `3.0.3` | `backend\composer.lock` |
| `prod` | `Packagist` | `dragonmantank/cron-expression` | `3.6.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `egulias/email-validator` | `4.0.4` | `backend\composer.lock` |
| `prod` | `Packagist` | `fruitcake/php-cors` | `1.4.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `graham-campbell/result-type` | `1.2.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `guzzlehttp/guzzle` | `8.2.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `guzzlehttp/promises` | `3.0.2` | `backend\composer.lock` |
| `prod` | `Packagist` | `guzzlehttp/psr7` | `3.1.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `guzzlehttp/uri-template` | `2.0.1` | `backend\composer.lock` |
| `prod` | `Packagist` | `laravel/framework` | `13.34.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `laravel/prompts` | `0.3.24` | `backend\composer.lock` |
| `prod` | `Packagist` | `laravel/serializable-closure` | `2.1.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `laravel/tinker` | `3.0.2` | `backend\composer.lock` |
| `prod` | `Packagist` | `league/commonmark` | `2.10.3` | `backend\composer.lock` |
| `prod` | `Packagist` | `league/config` | `1.2.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `league/flysystem` | `3.36.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `league/flysystem-local` | `3.35.3` | `backend\composer.lock` |
| `prod` | `Packagist` | `league/mime-type-detection` | `1.17.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `league/uri` | `7.8.1` | `backend\composer.lock` |
| `prod` | `Packagist` | `league/uri-interfaces` | `7.8.1` | `backend\composer.lock` |
| `prod` | `Packagist` | `monolog/monolog` | `3.12.1` | `backend\composer.lock` |
| `prod` | `Packagist` | `nesbot/carbon` | `3.14.2` | `backend\composer.lock` |
| `prod` | `Packagist` | `nette/schema` | `1.3.6` | `backend\composer.lock` |
| `prod` | `Packagist` | `nette/utils` | `4.1.5` | `backend\composer.lock` |
| `prod` | `Packagist` | `nikic/php-parser` | `5.9.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `nunomaduro/termwind` | `2.4.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `phpoption/phpoption` | `1.10.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `psr/clock` | `1.0.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `psr/container` | `2.0.2` | `backend\composer.lock` |
| `prod` | `Packagist` | `psr/event-dispatcher` | `1.0.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `psr/http-client` | `1.0.3` | `backend\composer.lock` |
| `prod` | `Packagist` | `psr/http-factory` | `1.1.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `psr/http-message` | `2.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `psr/log` | `3.0.2` | `backend\composer.lock` |
| `prod` | `Packagist` | `psr/simple-cache` | `3.0.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `psy/psysh` | `0.12.24` | `backend\composer.lock` |
| `prod` | `Packagist` | `ramsey/collection` | `2.1.1` | `backend\composer.lock` |
| `prod` | `Packagist` | `ramsey/uuid` | `4.9.4` | `backend\composer.lock` |
| `prod` | `Packagist` | `symfony/clock` | `8.1.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `symfony/console` | `8.1.8` | `backend\composer.lock` |
| `prod` | `Packagist` | `symfony/css-selector` | `8.1.6` | `backend\composer.lock` |
| `prod` | `Packagist` | `symfony/deprecation-contracts` | `3.7.1` | `backend\composer.lock` |
| `prod` | `Packagist` | `symfony/error-handler` | `8.1.8` | `backend\composer.lock` |
| `prod` | `Packagist` | `symfony/event-dispatcher` | `8.1.5` | `backend\composer.lock` |
| `prod` | `Packagist` | `symfony/event-dispatcher-contracts` | `3.7.1` | `backend\composer.lock` |
| `prod` | `Packagist` | `symfony/finder` | `8.1.8` | `backend\composer.lock` |
| `prod` | `Packagist` | `symfony/http-foundation` | `8.1.8` | `backend\composer.lock` |
| `prod` | `Packagist` | `symfony/http-kernel` | `8.1.8` | `backend\composer.lock` |
| `prod` | `Packagist` | `symfony/mailer` | `8.1.7` | `backend\composer.lock` |
| `prod` | `Packagist` | `symfony/mime` | `8.1.7` | `backend\composer.lock` |
| `prod` | `Packagist` | `symfony/polyfill-ctype` | `1.37.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `symfony/polyfill-intl-grapheme` | `1.43.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `symfony/polyfill-intl-idn` | `1.43.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `symfony/polyfill-intl-normalizer` | `1.43.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `symfony/polyfill-mbstring` | `1.43.0` | `backend\composer.lock` |
| `prod` | `Packagist` | `symfony/polyfill-php80` | `1.43.0` | `backend\composer.lock` |
| `prod` | ... | *(16 more transitive packages omitted for conciseness)* | - | lockfile |

## 3. Active CVE / Patched Floor Findings
| Advisory / CVE | Package | Scope | Severity | Remediation / Safe-Patch |
|---|---|---|---|---|
| - | - | - | `OK` | 0 malicious/critical/high CVE findings |

## 4. Mitigated-In-Code Exceptions (`[MITIGATED-IN-CODE: <ADVID>]`)
<!-- Catat ID CVE/advisory yang dimitigasi via kode/config agar tidak memicu false-block deploy -->
- *Tidak ada pengecualian mitigasi aktif*
