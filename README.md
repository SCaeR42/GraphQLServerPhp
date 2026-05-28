# Тестовый сервер GraphQL на PHP

Простой пример реализации GraphQL сервера на PHP с использованием библиотеки [webonyx/graphql-php](https://github.com/webonyx/graphql-php).

## Требования

- PHP 7.1 или выше
- Composer

## Установка

1. Клонируйте репозиторий или скопируйте файлы в рабочую директорию
2. Установите зависимости:

```bash
composer install
```

## Запуск

Сервер запускается через встроенный PHP сервер:

```bash
php -S localhost:8000
```

Или разместите файлы на веб-сервере с поддержкой PHP.

## Пример использования

Отправьте POST-запрос на эндпоинт `graphql.php`:

```bash
curl -X POST http://localhost:8000/graphql.php \
  -H "Content-Type: application/json" \
  -d '{"query": "{ user(id: 1) { name email } }"}'
```

### Пример ответа

```json
{
  "data": {
    "user": {
      "name": "Иван",
      "email": "ivan@example.com"
    }
  }
}
```

## Схема данных

Сервер реализует простую схему с типом `User`:

```graphql
type User {
  id: Int
  name: String
  email: String
}

type Query {
  user(id: Int!): User
}
```

## Доступные пользователи

Для тестирования доступны следующие пользователи:

| ID | Имя   | Email              |
|----|-------|--------------------|
| 1  | Иван  | ivan@example.com   |
| 2  | Мария | maria@example.com  |

## Файлы проекта

- [`graphql.php`](graphql.php) — основной файл сервера с GraphQL схемой и резолверами
- [`composer.json`](composer.json) — конфигурация зависимостей
- [`requests.http`](requests.http) — пример HTTP-запроса для тестирования

## Стек технологий

- [PHP](https://www.php.net/)
- [webonyx/graphql-php](https://github.com/webonyx/graphql-php) — GraphQL реализация для PHP

## Лицензия

MIT