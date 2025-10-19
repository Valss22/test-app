#!/bin/bash

echo "=== Демонстрация приложения 'Балансы пользователей' ==="
echo ""

# Проверяем, что мы в правильной директории
if [ ! -f "artisan" ]; then
    echo "Ошибка: Запустите скрипт из корневой директории Laravel проекта"
    exit 1
fi

echo "1. Создание тестового пользователя..."
php artisan user:add "Тестовый Пользователь" "test@example.com" "password123"

echo ""
echo "2. Начисление 1000 рублей на баланс..."
php artisan transaction:process "test@example.com" "credit" "1000.00" "Начальное пополнение баланса"

echo ""
echo "3. Списание 300 рублей с баланса..."
php artisan transaction:process "test@example.com" "debit" "300.00" "Оплата услуг"

echo ""
echo "4. Попытка списать больше, чем есть на балансе (должна завершиться ошибкой)..."
php artisan transaction:process "test@example.com" "debit" "1000.00" "Попытка списать больше баланса"

echo ""
echo "5. Начисление через очередь..."
php artisan transaction:queue "test@example.com" "credit" "500.00" "Бонус через очередь"

echo ""
echo "=== Демонстрация завершена ==="
echo ""
echo "Для просмотра результатов:"
echo "1. Запустите сервер: php artisan serve"
echo "2. Откройте браузер: http://localhost:8000"
echo "3. Войдите с данными: test@example.com / password123"
echo ""
echo "Для обработки операций из очереди запустите: php artisan queue:work"
