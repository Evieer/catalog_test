# Каталог товаров

Тестовое задание: простое веб-приложение - каталог товаров с админ панелью.

**Стек:** Laravel 13 (REST API + Inertia) + Vue 3 (Composition API) + PostgreSQL + Tailwind CSS + Docker

---

## Быстрый старт

### Локально (Laragon / XAMPP)

Требования: PHP 8.3+, Composer, Node.js 18+, PostgreSQL 18+

```bash
cp .env.example .env
# Настроить DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD

composer install
npm install
php artisan key:generate
php artisan migrate --seed
npm run dev
php artisan serve
```

Приложение будет доступно на `http://localhost:8000`

### Docker

```bash
docker-compose up -d --build
docker-compose exec php php artisan migrate --seed
```

Приложение будет доступно на `http://localhost:8080`.

---

## Данные для входа

`admin@example.com` & `password`

---

## База данных

### Docker (по умолчанию)

СУБД: PostgreSQL 18
Хост: `localhost`
Порт: `5433`
База: `catalog`
Пользователь: `catalog_user`
Пароль: `secret`

---

## Сидеры

При миграции с флагом `--seed` создаются:

- **5 категорий:** Электроника, Одежда, Книги, Спорт, Товары для дома
- **50 товаров** — равномерно распределены по категориям, сгенерированы через Factory
- **1 администратор** — `admin@example.com`

---

## API

Базовый URL: `http://localhost:8080/api` (Docker) или `http://localhost:8000/api` (локально).

### Публичные эндпоинты

`GET`: `/api/products` - Список товаров (пагинация 12 шт.)
`GET`: `/api/products?category_id=1` - Фильтр по категории
`GET`: `/api/products/{id}` - Один товар с категорией
`GET`: `/api/categories` - Все категории (без пагинации)
`POST`: `/api/login` - Аутентификация, возвращает токен

### Защищённые эндпоинты (Sanctum)

Требуют заголовок `Authorization: Bearer <token>`.

`POST`: `/api/products` - Создать товар
`PUT`: `/api/products/{id}` - Обновить товар
`DELETE`: `/api/products/{id}` - Удалить товар (soft delete)
`POST`: `/api/logout` - Выйти (отозвать токен)

### Пример: получение токена

```bash
curl -X POST http://localhost:8080/api/login \
  -H "Content-Type: application/json" \
  -d '{"email": "admin@example.com", "password": "password"}'
```

Ответ:
```json
{"token": "1|abc123..."}
```

---

## Валидация

На сервере (Form Request) и на клиенте (HTML5 + Inertia `useForm`):

- **name** — обязательно, строка
- **price** — обязательно, число, минимум `0.01`
- **category_id** — обязательно, категория должна существовать в БД
