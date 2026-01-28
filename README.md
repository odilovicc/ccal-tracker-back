## Backend (Laravel API)

Бекенд на Laravel для аутентификации и работы с API.

### Технологии
- PHP 8+
- Laravel (REST API)

### Установка и запуск
- **Установка**: `composer install`
- **ENV**: скопировать `.env.example` в `.env` и настроить БД
- **Ключ**: `php artisan key:generate`
- **Миграции**: `php artisan migrate`
- **Сервер**: `php artisan serve`

### Основные маршруты
Смотри `routes/api.php`:
- `POST /api/register` — регистрация
- `POST /api/login` — вход
- `POST /api/logout` — выход

