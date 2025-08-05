# Система управления событиями

## Запуск

(В проекте используется Laravel Sail, поэтому желательно иметь Docker, если его нету нужен php >=8.2 и MySQL, Node.js >= 14)

### Настройка окружения

Скопировать файл `.env.example` в `.env` и заполнить необходимые переменные.

Установить зависимости:

```bash
composer install --optimize-autoloader && npm install
```

### Запуск (используя докер)

```bash
vendor/bin/sail up -d
```

### Запуск (без докера)

```bash
php artisan serve
```

### Миграции через докер:

```bash
vendor/bin/sail artisan migrate
```

### Миграции без докера:

```bash
php artisan migrate
```
