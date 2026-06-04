<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            'main' => [
                'name' => 'منوی اصلی',
                'items' => [
                    [
                        'name' => 'همه محصولات',
                        'type' => 'route',
                        'route' => 'products.index',
                    ],
                    ...$this->categoryItems([
                        'laptops',
                        'smartphones',
                        'headphones',
                        'earbuds',
                        'computer-accessories',
                        'tablets',
                        'monitors',
                        'software',
                    ]),
                ],
            ],
        ];

        foreach ($menus as $slug => $definition) {
            $menu = Menu::query()->updateOrCreate(
                ['slug' => $slug],
                ['name' => $definition['name']]
            );

            $menu->items()->delete();

            foreach ($definition['items'] as $menuData) {
                $this->createMenuItem($menu->id, $menuData);
            }
        }
    }

    private function categoryItems(array $slugs): array
    {
        return collect($slugs)
            ->map(function (string $slug) {
                $category = ProductCategory::query()->where('slug', $slug)->first();

                if (! $category) {
                    return null;
                }

                return [
                    'name' => $category->name,
                    'type' => 'model',
                    'menuable_type' => ProductCategory::class,
                    'menuable_id' => $category->id,
                    'use_menuable_name' => true,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    private function createMenuItem(int $menuId, array $data, ?int $parentId = null): void
    {
        $item = MenuItem::query()->create([
            'menu_id' => $menuId,
            'parent_id' => $parentId,
            'name' => $data['name'],
            'type' => $data['type'],
            'route' => $data['route'] ?? null,
            'route_parameters' => $data['route_parameters'] ?? [],
            'url' => $data['url'] ?? null,
            'menuable_type' => $data['menuable_type'] ?? null,
            'menuable_id' => $data['menuable_id'] ?? null,
            'use_menuable_name' => $data['use_menuable_name'] ?? false,
        ]);

        foreach ($data['children'] ?? [] as $child) {
            $this->createMenuItem($menuId, $child, $item->id);
        }
    }
}
