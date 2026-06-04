# آسان کالا — فروشگاه دیجیتال (فارسی / RTL)

نسخهٔ فارسی‌شدهٔ این پروژه برای **نمونه‌کار فروشگاه آنلاین** آماده شده است.

## پیش‌نیاز

- PHP 8.5+
- Composer
- Node.js 20+
- MySQL

## راه‌اندازی سریع

```powershell
composer install --ignore-platform-req=ext-pcntl --ignore-platform-req=ext-posix
copy .env.example .env
php85 artisan key:generate
php85 artisan migrate --seed
npm install && npm run build
php85 artisan serve
# یا: .\serve.bat
```

## آدرس‌ها

| بخش | URL |
|-----|-----|
| فروشگاه | http://127.0.0.1:8000 |
| پنل مدیریت | http://127.0.0.1:8000/admin |
| سفارش‌ها (Filament App) | http://127.0.0.1:8000/app |

## ورود دمو

- **ایمیل:** `admin@example.com`
- **رمز:** پس از `migrate --seed` در ترمینال چاپ می‌شود (یا دوباره seed بزنید)

## ویژگی‌های فارسی‌سازی

- Locale پیش‌فرض: `fa`
- چیدمان RTL در فروشگاه
- فونت **IRANSans** از `public/fonts/iranSans/`
- دادهٔ نمونهٔ فارسی (دسته و محصول)
- قیمت با `format_price()` و واحد **تومان**
- پنل ادمین: `locale('fa')` + برچسب‌های فارسی برای محصولات، دسته‌ها، سفارش‌ها و ویجت‌ها

## شاخه

تغییرات روی `feature/fa-rtl`.

## یادداشت

- Laravel Horizon روی ویندوز اجرا نمی‌شود؛ `QUEUE_CONNECTION=sync` در `.env` کافی است.
- ویجت چت برای دمو غیرفعال شده است.
