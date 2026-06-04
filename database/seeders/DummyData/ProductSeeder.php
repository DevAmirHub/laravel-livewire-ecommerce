<?php

namespace Database\Seeders\DummyData;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ProductCategory::query()->pluck('id', 'slug');

        $products = [
            // لپ‌تاپ
            ['slug' => 'asus-vivobook-15', 'name' => 'لپ‌تاپ ایسوس Vivobook 15', 'category' => 'laptops', 'price' => 38500000, 'short_description' => 'پردازنده i5 نسل ۱۳، ۱۶ گیگ رم، SSD ۵۱۲ گیگ.', 'is_featured' => true],
            ['slug' => 'lenovo-ideapad-slim', 'name' => 'لپ‌تاپ لنوو IdeaPad Slim 5', 'category' => 'laptops', 'price' => 42800000, 'short_description' => 'نمایشگر ۱۵.۶ اینچ FHD، مناسب کار و تحصیل.', 'is_featured' => true],
            ['slug' => 'hp-15s-fhd', 'name' => 'لپ‌تاپ اچ‌پی 15s', 'category' => 'laptops', 'price' => 31200000, 'short_description' => 'سبک و اقتصادی با باتری طولانی.'],

            // گوشی
            ['slug' => 'samsung-galaxy-a55', 'name' => 'گوشی سامسونگ Galaxy A55', 'category' => 'smartphones', 'price' => 22400000, 'short_description' => 'صفحه ۶.۶ اینچ، دوربین ۵۰ مگاپیکسل، ۵G.', 'is_featured' => true],
            ['slug' => 'xiaomi-redmi-note-13', 'name' => 'گوشی شیائومی Redmi Note 13', 'category' => 'smartphones', 'price' => 15800000, 'short_description' => 'شارژ سریع ۶۷ وات، حافظه ۲۵۶ گیگ.'],
            ['slug' => 'iphone-13-renewed', 'name' => 'گوشی آیفون 13 (بازسازی‌شده)', 'category' => 'smartphones', 'price' => 35600000, 'short_description' => 'گرید A، گارانتی ۶ ماهه آسان‌کالا.'],

            // هدفون
            ['slug' => 'sony-wh-ch520', 'name' => 'هدفون سونی WH-CH520', 'category' => 'headphones', 'price' => 3200000, 'short_description' => 'بلوتوث ۵.۳، تا ۵۰ ساعت پخش موسیقی.'],
            ['slug' => 'jbl-tune-770nc', 'name' => 'هدفون JBL Tune 770NC', 'category' => 'headphones', 'price' => 8900000, 'short_description' => 'نویزکنسلینگ فعال، باس قوی.'],
            ['slug' => 'audio-technica-m20x', 'name' => 'هدفون Audio-Technica M20x', 'category' => 'headphones', 'price' => 4500000, 'short_description' => 'مانیتورینگ استودیویی، سیمی.'],

            // هندزفری
            ['slug' => 'samsung-galaxy-buds-fe', 'name' => 'ایرباد سامسونگ Galaxy Buds FE', 'category' => 'earbuds', 'price' => 4200000, 'short_description' => 'نویزکنسلینگ، مناسب اندروید.'],
            ['slug' => 'apple-airpods-3', 'name' => 'ایرباد اپل AirPods نسل ۳', 'category' => 'earbuds', 'price' => 7800000, 'short_description' => 'فضای صوتی شخصی‌سازی‌شده، مقاوم در برابر عرق.'],
            ['slug' => 'xiaomi-redmi-buds-5', 'name' => 'هندزفری شیائومی Redmi Buds 5', 'category' => 'earbuds', 'price' => 1850000, 'short_description' => 'کیفیت صدای HD، باتری ۳۰ ساعته با کیس.'],

            // لوازم جانبی
            ['slug' => 'logitech-mx-master-3s', 'name' => 'ماوس Logitech MX Master 3S', 'category' => 'computer-accessories', 'price' => 5200000, 'short_description' => 'ارگونومیک، مناسب طراحی و برنامه‌نویسی.'],
            ['slug' => 'keychron-k2-keyboard', 'name' => 'کیبورد Keychron K2', 'category' => 'computer-accessories', 'price' => 4100000, 'short_description' => 'مکانیکال، سوییچ Gateron، بی‌سیم.'],
            ['slug' => 'ugreen-usb-c-hub', 'name' => 'هاب USB-C یوگرین ۷ پورت', 'category' => 'computer-accessories', 'price' => 1650000, 'short_description' => 'HDMI، USB 3.0 و کارت‌خوان SD.'],
            ['slug' => 'baseus-65w-charger', 'name' => 'شارژر ۶۵ وات Baseus GaN', 'category' => 'computer-accessories', 'price' => 1280000, 'short_description' => 'شارژ سریع لپ‌تاپ و موبایل همزمان.'],

            // تبلت
            ['slug' => 'samsung-tab-a9', 'name' => 'تبلت سامسونگ Galaxy Tab A9', 'category' => 'tablets', 'price' => 9800000, 'short_description' => 'صفحه ۸.۷ اینچ، مناسب مطالعه و ویدیو.'],
            ['slug' => 'ipad-10th-gen', 'name' => 'تبلت آیپد نسل ۱۰', 'category' => 'tablets', 'price' => 24500000, 'short_description' => 'چیپ A14، پشتیبانی از Apple Pencil.'],

            // مانیتور
            ['slug' => 'lg-24mp400', 'name' => 'مانیتور LG 24MP400 ۲۴ اینچ', 'category' => 'monitors', 'price' => 7200000, 'short_description' => 'Full HD، فریم باریک، IPS.'],
            ['slug' => 'msi-g2412', 'name' => 'مانیتور گیمینگ MSI G2412', 'category' => 'monitors', 'price' => 11500000, 'short_description' => '۱۴۴ هرتز، ۱ میلی‌ثانیه پاسخ.'],

            // نرم‌افزار
            ['slug' => 'microsoft-365-personal', 'name' => 'اشتراک Microsoft 365 Personal', 'category' => 'software', 'price' => 2400000, 'short_description' => '۱ ساله، ورد، اکسل، پاورپوینت و ۱ ترابایت OneDrive.', 'is_featured' => true],
            ['slug' => 'kaspersky-total-security', 'name' => 'آنتی‌ویروس Kaspersky Total Security', 'category' => 'software', 'price' => 890000, 'short_description' => 'لایسنس ۱ ساله، ۳ دستگاه.'],
            ['slug' => 'windows-11-pro-oem', 'name' => 'لایسنس Windows 11 Pro OEM', 'category' => 'software', 'price' => 4500000, 'short_description' => 'فعال‌سازی آنلاین، مخصوص ساخت سیستم جدید.'],
            ['slug' => 'adobe-photoshop-1y', 'name' => 'اشتراک Adobe Photoshop یک‌ساله', 'category' => 'software', 'price' => 6200000, 'short_description' => 'نسخه ابری با به‌روزرسانی خودکار.'],
        ];

        foreach ($products as $data) {
            $categoryId = $categories[$data['category']] ?? null;
            if (! $categoryId) {
                continue;
            }

            Product::factory()->create([
                'name' => $data['name'],
                'slug' => $data['slug'],
                'category_id' => $categoryId,
                'price' => $data['price'],
                'short_description' => $data['short_description'],
                'long_description' => $data['short_description'].' محصول فروشگاه دیجیتال آسان‌کالا با پشتیبانی فارسی و ارسال به سراسر کشور.',
                'is_featured' => $data['is_featured'] ?? false,
                'inventory_count' => fake()->numberBetween(5, 50),
            ]);
        }
    }
}
