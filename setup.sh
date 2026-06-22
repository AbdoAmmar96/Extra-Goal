#!/usr/bin/env bash
# اكسترا جول — سكربت التجهيز الكامل (Laravel 11 — لوحة تحكم Blade مخصّصة بدون Filament)
set -e
PROJECT="${1:-extra-goal}"

echo "==> (1/5) إنشاء مشروع Laravel 11..."
composer create-project laravel/laravel "$PROJECT"
cd "$PROJECT"

echo "==> (2/5) نسخ ملفات المشروع المخصصة..."
cp -R ../src/. .

echo "==> (3/5) ربط مجلد التخزين..."
php artisan storage:link || true
# قاعدة بيانات SQLite جاهزة فورًا (افتراضي Laravel 11). للـ MySQL عدّل .env.
touch database/database.sqlite || true

echo "==> (4/5) تشغيل الميجريشن وبذر البيانات..."
php artisan migrate:fresh --seed --force
php artisan optimize:clear

echo "==> (5/5) تم! ✅"
echo "------------------------------------------------------------"
echo " الموقع:        http://127.0.0.1:8000"
echo " لوحة التحكم:    http://127.0.0.1:8000/admin"
echo " الدخول:         admin@extragoal.com  /  password"
echo "------------------------------------------------------------"
php artisan serve
