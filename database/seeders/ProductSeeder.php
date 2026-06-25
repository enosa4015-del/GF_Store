<?php
namespace Database\Seeders;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'كيكة الشوكولاتة الفاخرة', 'description' => 'كيكة شوكولاتة غنية بالحشوة الكريمية الطازجة، مزينة بقطع الشوكولاتة البلجيكية', 'price' => 350, 'sale_price' => 280, 'category_id' => 1, 'is_best_seller' => true, 'has_special_offer' => true, 'stock_quantity' => 20, 'main_image' => 'products/cake1.jpg'],
            ['name' => 'جاتوه الفواكه', 'description' => 'جاتوه طازج بالفواكه الموسمية والكريمة الخفيفة', 'price' => 420, 'sale_price' => null, 'category_id' => 2, 'is_best_seller' => true, 'has_special_offer' => false, 'stock_quantity' => 15, 'main_image' => 'products/torte1.jpg'],
            ['name' => 'بسكويت الشوفان', 'description' => 'بسكويت صحي بالشوفان والعسل الطبيعي', 'price' => 85, 'sale_price' => 65, 'category_id' => 3, 'is_best_seller' => false, 'has_special_offer' => true, 'stock_quantity' => 50, 'main_image' => 'products/cake2.jpg'],
            ['name' => 'كنافة بالقشطة', 'description' => 'كنافة ناعمة محشوة بالقشطة الطازجة والفستق الحلبي', 'price' => 180, 'sale_price' => null, 'category_id' => 4, 'is_best_seller' => true, 'has_special_offer' => false, 'stock_quantity' => 30, 'main_image' => 'products/torte2.jpg'],
            ['name' => 'أم علي', 'description' => 'أم علي تقليدية بالعجينة المقرمشة والمكسرات', 'price' => 120, 'sale_price' => 95, 'category_id' => 4, 'is_best_seller' => true, 'has_special_offer' => true, 'stock_quantity' => 25, 'main_image' => 'products/torte3.jpg'],
            ['name' => 'كيكة الفانيليا', 'description' => 'كيكة فانيليا هشة بالكريمة البيضاء الطازجة', 'price' => 280, 'sale_price' => null, 'category_id' => 1, 'is_best_seller' => false, 'has_special_offer' => false, 'stock_quantity' => 18, 'main_image' => 'products/cake3.jpg'],
            ['name' => 'ميني دونات', 'description' => 'دونات صغيرة مغطاة بالشوكولاتة والسكر الملون', 'price' => 75, 'sale_price' => null, 'category_id' => 5, 'is_best_seller' => true, 'has_special_offer' => false, 'stock_quantity' => 60, 'main_image' => 'products/cake4.jpg'],
            ['name' => 'كرواسون بالشوكولاتة', 'description' => 'كرواسون فرنسي هش محشو بشوكولاتة الحليب', 'price' => 45, 'sale_price' => 35, 'category_id' => 5, 'is_best_seller' => false, 'has_special_offer' => true, 'stock_quantity' => 40, 'main_image' => 'products/torte4.jpg'],
            ['name' => 'موس الشوكولاتة', 'description' => 'موس شوكولاتة فرنسي غني وناعم', 'price' => 95, 'sale_price' => null, 'category_id' => 2, 'is_best_seller' => false, 'has_special_offer' => false, 'stock_quantity' => 22, 'main_image' => 'products/torte5.jpg'],
            ['name' => 'بسبوسة بالقشطة', 'description' => 'بسبوسة طرية بالسميد والقشطة الطازجة', 'price' => 110, 'sale_price' => null, 'category_id' => 4, 'is_best_seller' => true, 'has_special_offer' => false, 'stock_quantity' => 35, 'main_image' => 'products/cake1.jpg'],
            ['name' => 'قهوة تركية', 'description' => 'قهوة تركية أصلية مع حبة الهال', 'price' => 25, 'sale_price' => null, 'category_id' => 6, 'is_best_seller' => false, 'has_special_offer' => false, 'stock_quantity' => 100, 'main_image' => 'products/cake2.jpg'],
            ['name' => 'شاي بالنعناع', 'description' => 'شاي أخضر طازج مع النعناع', 'price' => 20, 'sale_price' => null, 'category_id' => 6, 'is_best_seller' => false, 'has_special_offer' => false, 'stock_quantity' => 100, 'main_image' => 'products/cake3.jpg'],
        ];

        foreach ($products as $data) {
            $data['slug'] = Str::slug($data['name']) . '-' . uniqid();
            $data['is_active'] = true;
            $data['sort_order'] = 0;
            Product::create($data);
        }
    }
}