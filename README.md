# Менеджер задач (PHP)

[![hexlet-check](https://github.com/ZappoQ/php-project-57/actions/workflows/hexlet-check.yml/badge.svg)](https://github.com/ZappoQ/php-project-57/actions)
[![CI](https://github.com/ZappoQ/php-project-57/actions/workflows/ci.yml/badge.svg)](https://github.com/ZappoQ/php-project-57/actions/workflows/ci.yml)
[![Quality gate status](https://sonarcloud.io/api/project_badges/measure?project=ZappoQ_php-project-57&metric=alert_status)](https://sonarcloud.io/summary/new_code?id=ZappoQ_php-project-57)

Менеджер задач на Laravel: задачи со статусами, метками, авторами и исполнителями. Смотреть список может любой посетитель, создавать и изменять — только зарегистрированный пользователь, удалить задачу может только её автор.

**Демо:** https://php-project-57-r43s.onrender.com

Учебный проект Хекслета: https://ru.hexlet.io/programs/php

## Возможности

- регистрация и вход;
- CRUD задач, статусов и меток;
- фильтрация задач по статусу, автору, исполнителю и метке;
- разграничение прав через политики Laravel;
- постраничный вывод списков с сохранением фильтра;
- профиль пользователя; аккаунт автора задач удалить нельзя, чтобы задачи команды не пропали;
- отслеживание ошибок в Sentry.

## Стек

- PHP 8.4+, Laravel 13
- PostgreSQL (продакшен), SQLite (локально и в тестах)
- Blade, Tailwind CSS, Alpine.js, Vite
- spatie/laravel-html, spatie/laravel-query-builder, laracasts/flash
- PHPUnit, Laravel Pint

## Требования

- PHP 8.4 или новее с расширениями `mbstring`, `xml`, `curl`, `intl`, `zip`, `pdo_sqlite` (или `pdo_pgsql`)
- Composer 2
- Node.js 22 и npm
- Make

## Установка

```bash
git clone https://github.com/ZappoQ/php-project-57.git
cd php-project-57
make setup
```

`make setup` устанавливает зависимости, создаёт `.env` и ключ приложения, собирает фронтенд, выполняет миграции и заполняет статусы.

## Настройка окружения

По умолчанию используется SQLite, дополнительных настроек не нужно. Для PostgreSQL и Sentry укажите в `.env`:

```dotenv
DB_CONNECTION=pgsql
DB_URL=postgresql://user:password@host:5432/database
SENTRY_LARAVEL_DSN=
```

После смены базы выполните `php artisan migrate --seed`.

## Использование

```bash
make start   # http://localhost:8000
make test    # тесты
make lint    # проверка стиля
```

---

<details>
<summary>Автоматические тесты Хекслета</summary>

Тесты запускаются на каждый коммит. За запуск отвечает файл `.github/workflows/hexlet-check.yml` — не удаляйте и не переименовывайте ни его, ни репозиторий.

</details>

## О Хекслете

[Хекслет](https://ru.hexlet.io/) — школа программирования: авторские программы обучения с практикой, поддержкой наставников и реальными проектами, которые остаются в резюме. Этот репозиторий — один из таких проектов.
