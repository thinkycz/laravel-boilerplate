# Application documentation

## Tech stack

- PHP 8.3
- Laravel 12
- Composer 2

## Software requirements

- Oracle MySQL 8
- Redis
- Cron
- Supervisor

## Required PHP extensions

- bcmath
- ctype
- fileinfo
- json
- mbstring
- openssl
- pdo
- tokenizer
- xml
- iconv
- pcre
- session
- simplexml
- curl
- dom
- filter
- libxml
- phar
- xmlwriter
- intl
- gd
- pcntl
- posix
- redis
- gmp
- uuid
- cli
- memcached
- amqp
- mongodb
- pgsql
- soap
- zip
- imagick
- imap
- mysql
- tidy
- exif

## Packages

| package                          | description  |
| -------------------------------- | ------------ |
| /packages/thinkycz/laravel-core | laravel core |

## Tooling

| tool                                    | description     |
| --------------------------------------- | --------------- |
| https://github.com/prettier/prettier    | code style      |
| https://github.com/stoplightio/spectral | static analysis |

## Locales

- en
- cs

## Cookies

| name                                                | description  |
| --------------------------------------------------- | ------------ |
| \_\_Host-{app_name}\_{env}\_database_token\_{table} | bearer token |
| \_\_Host-{app_name}\_{env}\_session                 | session      |

## Crontab

### Scheduler

Run every minute to trigger background processes.

`- - - - - bash /provision/crontab/scheduler.sh`

## Supervisor

### Default queue worker

Run in background to process background jobs.

`bash /provision/supervisor/default.sh`

## HTTP handling

Direct all HTTP requests to `/public/` folder first and fallback to `/public/index.php`.

## Env

- ENV_KEY

## Notifications

- TestNotification
