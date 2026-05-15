# 🎫 سیستم مدیریت تیکت (Ticket Management System)

## 📋 دستورات نصب و راه‌اندازی

برای نصب و راه‌اندازی پروژه، دستورات زیر را به ترتیب اجرا کنید:

```bash
composer install
npm install
php artisan storage:link
php artisan migrate
php artisan db:seed --class=AdminUserSeeder
composer run dev
php artisan schedule:run
php artisan queue:work

```

## 🏗️ معماری پروژه

در این پروژه از **الگوی Repository + Service** استفاده شده است که باعث جداسازی لایه‌ها، افزایش تست‌پذیری و قابلیت
نگهداری کد می‌شود.

برای الگوریتم تایید یا رد تیکت توسط ادمین از الگوی strategy استفاده شد

برای انتقال داده ها بین لایه ها از DTO استفاده شد

برای ارسال اعلان از Notification لاراول استفاده شد

برای ارسال به وب سرویس و دخیره لاگ از Event Listener استفاده شد

## 🏗️ اطلاعات ادمین ها

ادمین لول 1 : ورود با شماره 09111111111 و رمز admin
ادمین لول 2 : ورود با شماره 09122222222 و رمز admin
