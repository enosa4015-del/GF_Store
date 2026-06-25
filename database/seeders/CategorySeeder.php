<?php
namespace Database\Seeders;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'كيك', 'description' => 'تشكيلة مميزة من الكيك الطازج'],
            ['name' => 'جاتوه', 'description' => 'أشهى أنواع الجاتوه الفاخر'],
            ['name' => 'بسكويت', 'description' => 'بسكويت مقرمش لذيذ'],
            ['name' => 'حلويات شرقية', 'description' => 'أشهى الحلويات الشرقية التقليدية'],
            ['name' => 'معجنات', 'description' => 'معجنات طازجة وحلوة'],
            ['name' => 'مشروبات', 'description' => 'مشروبات ساخنة وباردة'],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'description' => $cat['description'],
                'is_active' => true,
            ]);
        }
    }
}