# Быстрый старт

## 1. Настройка окружения

```bash
# Копируем конфигурацию
cp .env.example .env

# Генерируем ключ приложения
php artisan key:generate

# Настраиваем базу данных в .env
# DB_CONNECTION=mysql
# DB_DATABASE=balance_app
# DB_USERNAME=your_username
# DB_PASSWORD=your_password
```

## 2. Установка зависимостей и миграции

```bash
# PHP зависимости
composer install

# Node.js зависимости
npm install

# Миграции базы данных
php artisan migrate

# Сборка фронтенда
npm run build
```

## 3. Запуск приложения

```bash
# Запуск сервера
php artisan serve

# В другом терминале - обработка очередей (опционально)
php artisan queue:work
```

## 4. Демонстрация

```bash
# Запуск демо-скрипта
./demo.sh
```

## 5. Веб-интерфейс

Откройте http://localhost:8000 и войдите с данными:
- Email: test@example.com
- Пароль: password123

## Команды для тестирования

```bash
# Создание пользователя
php artisan user:add "Имя" "email@example.com" "password"

# Операции
php artisan transaction:process "email@example.com" "credit" "1000.00" "Начисление"
php artisan transaction:process "email@example.com" "debit" "500.00" "Списание"

# Через очереди
php artisan transaction:queue "email@example.com" "credit" "100.00" "Бонус"
```
