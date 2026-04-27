# Тестовое задание — поиск по товарам

## Стек

- PHP 8.2+
- Laravel 11
- MySQL 8 / MariaDB

## Установка

```bash
git clone <repo-url>
cd <repo>

composer install

cp .env.example .env
php artisan key:generate
```

Настройте подключение к БД в `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vovo_shop
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate
php artisan db:seed
php artisan serve
```

## API

### GET /api/products

Возвращает список товаров с пагинацией.

**Query-параметры:**

| Параметр      | Тип     | Описание                                      |
|---------------|---------|-----------------------------------------------|
| `q`           | string  | Поиск по подстроке в названии                 |
| `price_from`  | numeric | Минимальная цена                              |
| `price_to`    | numeric | Максимальная цена                             |
| `category_id` | integer | ID категории                                  |
| `in_stock`    | boolean | Наличие на складе (`true` / `false`)          |
| `rating_from` | numeric | Минимальный рейтинг (0–5)                     |
| `sort`        | string  | Сортировка: `price_asc`, `price_desc`, `rating_desc`, `newest` |
| `per_page`    | integer | Количество записей на странице (по умолчанию 15, макс. 100) |

**Примеры:**

```
GET /api/products
GET /api/products?q=nike&in_stock=true&sort=price_asc
GET /api/products?price_from=1000&price_to=50000&sort=rating_desc
GET /api/products?category_id=1&sort=newest&per_page=20&page=2
GET /api/products?rating_from=4.5
```

**Ответ:**

```json
{
    "current_page": 1,
    "data": [
        {
            "id": 1,
            "name": "iPhone 15 Pro",
            "price": "89999.00",
            "category_id": 1,
            "in_stock": true,
            "rating": 4.8,
            "created_at": "2024-01-10T10:00:00.000000Z",
            "updated_at": "2024-01-10T10:00:00.000000Z",
            "category": {
                "id": 1,
                "name": "Электроника"
            }
        }
    ],
    "first_page_url": "http://localhost/api/products?page=1",
    "from": 1,
    "last_page": 5,
    "last_page_url": "http://localhost/api/products?page=5",
    "next_page_url": "http://localhost/api/products?page=2",
    "path": "http://localhost/api/products",
    "per_page": 15,
    "prev_page_url": null,
    "to": 15,
    "total": 65
}
```
