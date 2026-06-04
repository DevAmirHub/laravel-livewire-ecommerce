<?php

namespace Database\Seeders\DummyData;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    /**
     * دسته‌بندی‌های فروشگاه دیجیتال آسان‌کالا
     */
    private array $categories = [
        [
            'name' => 'لپ‌تاپ',
            'slug' => 'laptops',
            'description' => 'لپ‌تاپ‌های اداری، دانشجویی و گیمینگ با گارانتی معتبر.',
        ],
        [
            'name' => 'گوشی موبایل',
            'slug' => 'smartphones',
            'description' => 'گوشی‌های هوشمند اندروید و iOS با ارسال سریع.',
        ],
        [
            'name' => 'هدفون',
            'slug' => 'headphones',
            'description' => 'هدفون wired و wireless با نویزکنسلینگ و کیفیت صدای بالا.',
        ],
        [
            'name' => 'هندزفری و ایرباد',
            'slug' => 'earbuds',
            'description' => 'ایرباد و هندزفری بلوتوثی سبک برای استفاده روزمره.',
        ],
        [
            'name' => 'لوازم جانبی کامپیوتر',
            'slug' => 'computer-accessories',
            'description' => 'ماوس، کیبورد، هاب، کابل و لوازم جانبی میز کار.',
        ],
        [
            'name' => 'تبلت',
            'slug' => 'tablets',
            'description' => 'تبلت‌های اندروید و iPad برای کار و سرگرمی.',
        ],
        [
            'name' => 'مانیتور',
            'slug' => 'monitors',
            'description' => 'مانیتورهای اداری و گیمینگ با پنل IPS و نرخ تازه‌سازی بالا.',
        ],
        [
            'name' => 'نرم‌افزار و اشتراک',
            'slug' => 'software',
            'description' => 'لایسنس آنتی‌ویروس، آفیس، ویندوز و اشتراک‌های دیجیتال.',
        ],
    ];

    public function run(): void
    {
        foreach ($this->categories as $category) {
            ProductCategory::factory()->create($category);
        }
    }
}
