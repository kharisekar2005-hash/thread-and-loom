<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TextileCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categoriesData = [
            [
                'name' => 'Sarees',
                'slug' => 'sarees',
                'description' => 'Handwoven silk, zari, and heritage regional sarees crafted by master weavers.',
                'sort_order' => 1,
                'accent' => '#8B1E24',
            ],
            [
                'name' => 'Cotton Fabrics',
                'slug' => 'cotton-fabrics',
                'description' => 'Breathable handblock mulmul, cambric, and organic kala cotton sold by the meter.',
                'sort_order' => 2,
                'accent' => '#1E3A5F',
            ],
            [
                'name' => 'Dress Materials',
                'slug' => 'dress-materials',
                'description' => 'Unstitched three-piece ensembles pairing handloom kurtas, bottoms, and woven dupattas.',
                'sort_order' => 3,
                'accent' => '#581C87',
            ],
            [
                'name' => 'Kurtis',
                'slug' => 'kurtis',
                'description' => 'Ready-to-wear Chikankari and handspun khadi kurtis tailored for everyday elegance.',
                'sort_order' => 4,
                'accent' => '#0F766E',
            ],
            [
                'name' => "Men's Wear",
                'slug' => 'mens-wear',
                'description' => 'Crisp Belgian linen and handspun khadi suiting textiles tailored for menswear.',
                'sort_order' => 5,
                'accent' => '#172554',
            ],
            [
                'name' => 'Home Textiles',
                'slug' => 'home-textiles',
                'description' => 'Artisanal ikat table runners and Himalayan woollen loom throws for warm interiors.',
                'sort_order' => 6,
                'accent' => '#9A3412',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $imagePath = "categories/{$cat['slug']}.svg";
            $this->writeTextileSvg($imagePath, $cat['name'], $cat['accent'], '#F7F3EB', 'weave');

            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                    'image_path' => $imagePath,
                    'is_active' => true,
                    'sort_order' => $cat['sort_order'],
                ]
            );
        }

        $productsData = [
            [
                'category' => 'sarees',
                'name' => 'Kanjeevaram Pure Mulberry Silk Saree',
                'sku' => 'SAR-KNJ-001',
                'short_description' => 'Handloom pure mulberry silk with traditional temple border and korvai zari pallu.',
                'description' => 'Woven on traditional pit looms in Kanchipuram using three-ply mulberry silk yarn and tested gold-toned zari. Features a rich temple border and contrasting pallu suitable for ceremonial occasions.',
                'fabric_type' => 'Mulberry Silk',
                'weave_pattern' => 'Korvai Zari',
                'gsm' => 145,
                'width_cm' => 118,
                'unit_type' => 'piece',
                'price' => 14800.00,
                'compare_at_price' => 16500.00,
                'care_instructions' => 'Dry clean only. Store wrapped in unbleached muslin away from direct sunlight.',
                'is_featured' => true,
                'variants' => [
                    ['color_name' => 'Temple Crimson', 'color_hex' => '#8B1E24', 'size_label' => '6.2m with Blouse', 'stock' => 8, 'default' => true],
                    ['color_name' => 'Royal Peacock', 'color_hex' => '#134E4A', 'size_label' => '6.2m with Blouse', 'stock' => 5, 'default' => false],
                    ['color_name' => 'Marigold Zari', 'color_hex' => '#B45309', 'size_label' => '6.2m with Blouse', 'stock' => 4, 'default' => false],
                ],
            ],
            [
                'category' => 'sarees',
                'name' => 'Banarasi Handloom Georgette Saree',
                'sku' => 'SAR-BNR-002',
                'short_description' => 'Fluid pure khaddi georgette drape adorned with delicate antique gold jaal motifs.',
                'description' => 'Crafted by Varanasi artisans, this khaddi georgette saree offers an airy drape paired with intricate kadhua floral jaal weaving throughout the body and scalloped borders.',
                'fabric_type' => 'Khaddi Georgette',
                'weave_pattern' => 'Kadhua Jaal',
                'gsm' => 95,
                'width_cm' => 114,
                'unit_type' => 'piece',
                'price' => 9600.00,
                'compare_at_price' => 11200.00,
                'care_instructions' => 'Dry clean only. Steam press on low silk setting.',
                'is_featured' => true,
                'variants' => [
                    ['color_name' => 'Midnight Indigo', 'color_hex' => '#1E293B', 'size_label' => '6.2m with Blouse', 'stock' => 6, 'default' => true],
                    ['color_name' => 'Rose Quartz', 'color_hex' => '#9D174D', 'size_label' => '6.2m with Blouse', 'stock' => 7, 'default' => false],
                ],
            ],
            [
                'category' => 'sarees',
                'name' => 'Chanderi Tissue Zari Saree',
                'sku' => 'SAR-CHN-003',
                'short_description' => 'Luminous silk-cotton tissue saree with minimalist coin butis and selvedge sheen.',
                'description' => 'An heirloom-grade Chanderi saree woven with fine silk warp and combed cotton weft, finished with subtle ashrafi motifs and a lightweight metallic sheen.',
                'fabric_type' => 'Chanderi Silk Cotton',
                'weave_pattern' => 'Ashrafi Buti',
                'gsm' => 82,
                'width_cm' => 115,
                'unit_type' => 'piece',
                'price' => 7200.00,
                'compare_at_price' => null,
                'care_instructions' => 'Dry clean recommended.',
                'is_featured' => false,
                'variants' => [
                    ['color_name' => 'Ivory Gold', 'color_hex' => '#C2A878', 'size_label' => '6.2m with Blouse', 'stock' => 10, 'default' => true],
                    ['color_name' => 'Sage Mist', 'color_hex' => '#4D7C5D', 'size_label' => '6.2m with Blouse', 'stock' => 6, 'default' => false],
                ],
            ],
            [
                'category' => 'cotton-fabrics',
                'name' => 'Handblock Bagru Mulmul Cotton',
                'sku' => 'FAB-MUL-004',
                'short_description' => 'Featherlight 100s count cotton mulmul stamped with natural indigo and madder blocks.',
                'description' => 'Hand-printed in Bagru, Rajasthan using carved teakwood blocks and natural mineral dyes. Ideal for summer kurtas, linings, scarves, and breathable apparel.',
                'fabric_type' => 'Mulmul Cotton',
                'weave_pattern' => 'Plain Voile',
                'gsm' => 75,
                'width_cm' => 112,
                'unit_type' => 'meter',
                'price' => 420.00,
                'compare_at_price' => 490.00,
                'care_instructions' => 'Gentle cold hand wash separately with mild detergent. Dry in shade.',
                'is_featured' => true,
                'variants' => [
                    ['color_name' => 'Indigo Dabu', 'color_hex' => '#1E3A5F', 'size_label' => 'Per Meter (44" Wide)', 'stock' => 85, 'default' => true],
                    ['color_name' => 'Terracotta Booti', 'color_hex' => '#9A3412', 'size_label' => 'Per Meter (44" Wide)', 'stock' => 60, 'default' => false],
                    ['color_name' => 'Forest Vine', 'color_hex' => '#14532D', 'size_label' => 'Per Meter (44" Wide)', 'stock' => 40, 'default' => false],
                ],
            ],
            [
                'category' => 'cotton-fabrics',
                'name' => 'Organic Unbleached Kala Cotton',
                'sku' => 'FAB-KAL-005',
                'short_description' => 'Rain-fed Kutch heritage cotton with rich slub texture and zero chemical bleach.',
                'description' => 'Spun and woven in Bhujodi from indigenous rain-fed Kala cotton. Offers remarkable durability, crisp drape, and authentic handloom slub character for jackets and dresses.',
                'fabric_type' => 'Kala Cotton',
                'weave_pattern' => 'Handloom Slub',
                'gsm' => 165,
                'width_cm' => 116,
                'unit_type' => 'meter',
                'price' => 360.00,
                'compare_at_price' => null,
                'care_instructions' => 'Machine wash cold gentle cycle. Warm iron while slightly damp.',
                'is_featured' => false,
                'variants' => [
                    ['color_name' => 'Natural Ecru', 'color_hex' => '#D6CFC2', 'size_label' => 'Per Meter (45" Wide)', 'stock' => 110, 'default' => true],
                    ['color_name' => 'Charcoal Slub', 'color_hex' => '#374151', 'size_label' => 'Per Meter (45" Wide)', 'stock' => 70, 'default' => false],
                ],
            ],
            [
                'category' => 'cotton-fabrics',
                'name' => 'Jaipur Sanganeri Cambric Cotton',
                'sku' => 'FAB-CAM-006',
                'short_description' => 'Tightly woven 60x60 cambric cotton featuring fine Sanganeri botanical motifs.',
                'description' => 'Crisp, opaque 60s cambric cotton printed with fine floral woodblocks. Pre-washed for minimal shrinkage and tailored fit across shirts, dresses, and children wear.',
                'fabric_type' => 'Cambric Cotton',
                'weave_pattern' => '60x60 Plain',
                'gsm' => 110,
                'width_cm' => 112,
                'unit_type' => 'meter',
                'price' => 310.00,
                'compare_at_price' => 350.00,
                'care_instructions' => 'Cold wash with like colors. Medium steam iron.',
                'is_featured' => false,
                'variants' => [
                    ['color_name' => 'Mustard Floral', 'color_hex' => '#CA8A04', 'size_label' => 'Per Meter (44" Wide)', 'stock' => 95, 'default' => true],
                    ['color_name' => 'Teal Paisley', 'color_hex' => '#0F766E', 'size_label' => 'Per Meter (44" Wide)', 'stock' => 55, 'default' => false],
                ],
            ],
            [
                'category' => 'dress-materials',
                'name' => 'Maheshwari Silk-Cotton Unstitched Suit Set',
                'sku' => 'DRS-MAH-007',
                'short_description' => 'Three-piece unstitched Maheshwari set with reversible Narmada wave border.',
                'description' => 'Includes 2.5m Maheshwari silk-cotton kurta fabric, 2.5m dyed cotton bottom fabric, and a 2.4m handloom zari dupatta finished with traditional bugdi borders.',
                'fabric_type' => 'Maheshwari Silk Cotton',
                'weave_pattern' => 'Narmada Leher',
                'gsm' => 105,
                'width_cm' => 114,
                'unit_type' => 'piece',
                'price' => 3450.00,
                'compare_at_price' => 3950.00,
                'care_instructions' => 'Dry clean first wash; gentle cold hand wash thereafter.',
                'is_featured' => true,
                'variants' => [
                    ['color_name' => 'Plum Berry', 'color_hex' => '#581C87', 'size_label' => '7.4m Unstitched Set', 'stock' => 14, 'default' => true],
                    ['color_name' => 'Emerald Zari', 'color_hex' => '#065F46', 'size_label' => '7.4m Unstitched Set', 'stock' => 11, 'default' => false],
                ],
            ],
            [
                'category' => 'dress-materials',
                'name' => 'Pochampally Ikat Cotton Dress Material',
                'sku' => 'DRS-IKT-008',
                'short_description' => 'Double-dyed resist ikat cotton kurta and matching woven cotton dupatta.',
                'description' => 'Woven in Telangana using yarn-resist Pochampally ikat technique where threads are tied and dyed prior to weaving, yielding characteristic feathered geometric patterns.',
                'fabric_type' => 'Mercerised Cotton',
                'weave_pattern' => 'Telia Ikat',
                'gsm' => 125,
                'width_cm' => 112,
                'unit_type' => 'piece',
                'price' => 2490.00,
                'compare_at_price' => null,
                'care_instructions' => 'Hand wash in cold water with mild soap. Dry flat in shade.',
                'is_featured' => false,
                'variants' => [
                    ['color_name' => 'Vermilion Black', 'color_hex' => '#991B1B', 'size_label' => '7.0m Unstitched Set', 'stock' => 18, 'default' => true],
                    ['color_name' => 'Cobalt Ivory', 'color_hex' => '#1D4ED8', 'size_label' => '7.0m Unstitched Set', 'stock' => 12, 'default' => false],
                ],
            ],
            [
                'category' => 'kurtis',
                'name' => 'Lucknowi Chikankari Mulmul Kurti',
                'sku' => 'KRT-CHK-009',
                'short_description' => 'Hand-embroidered shadow-work Chikankari straight kurti on soft cotton mulmul.',
                'description' => 'Featuring traditional bakhiya, phanda, and keel kangan hand stitches executed by Lucknow artisans on breathable, pre-shrunk combed cotton mulmul.',
                'fabric_type' => 'Mulmul Cotton',
                'weave_pattern' => 'Chikankari Embroidery',
                'gsm' => 90,
                'width_cm' => null,
                'unit_type' => 'piece',
                'price' => 1890.00,
                'compare_at_price' => 2250.00,
                'care_instructions' => 'Gentle hand wash inside out. Do not wring.',
                'is_featured' => true,
                'variants' => [
                    ['color_name' => 'Pearl Ivory', 'color_hex' => '#D6D3D1', 'size_label' => 'M (38")', 'stock' => 16, 'default' => true],
                    ['color_name' => 'Powder Rose', 'color_hex' => '#E11D48', 'size_label' => 'L (40")', 'stock' => 12, 'default' => false],
                    ['color_name' => 'Mint Leaf', 'color_hex' => '#059669', 'size_label' => 'XL (42")', 'stock' => 9, 'default' => false],
                ],
            ],
            [
                'category' => 'kurtis',
                'name' => 'Handwoven Khadi A-Line Kurti',
                'sku' => 'KRT-KHD-010',
                'short_description' => 'Structured handspun cotton khadi kurti with wooden buttons and side pockets.',
                'description' => 'Tailored from authentic ambar charkha handspun cotton khadi. Softens with every wash while maintaining a refined architectural silhouette.',
                'fabric_type' => 'Handspun Khadi',
                'weave_pattern' => 'Matka Slub',
                'gsm' => 150,
                'width_cm' => null,
                'unit_type' => 'piece',
                'price' => 1550.00,
                'compare_at_price' => null,
                'care_instructions' => 'Cold gentle wash. Dry in shade.',
                'is_featured' => false,
                'variants' => [
                    ['color_name' => 'Rust Ochre', 'color_hex' => '#C2410C', 'size_label' => 'M (38")', 'stock' => 20, 'default' => true],
                    ['color_name' => 'Slate Blue', 'color_hex' => '#334155', 'size_label' => 'L (40")', 'stock' => 15, 'default' => false],
                ],
            ],
            [
                'category' => 'mens-wear',
                'name' => 'Belgian Linen Handloom Kurta Fabric',
                'sku' => 'MEN-LIN-011',
                'short_description' => 'Pure 60-lea European flax linen woven for tailored menswear shirts and kurtas.',
                'description' => 'High-twist long-staple flax yarn woven for natural moisture wicking and crisp drape. Enzyme-washed for a supple handfeel ready for bespoke tailoring.',
                'fabric_type' => 'Pure Linen',
                'weave_pattern' => '60-Lea Plain',
                'gsm' => 155,
                'width_cm' => 148,
                'unit_type' => 'meter',
                'price' => 890.00,
                'compare_at_price' => 1050.00,
                'care_instructions' => 'Machine wash cold gentle cycle. Steam press while damp.',
                'is_featured' => true,
                'variants' => [
                    ['color_name' => 'Oatmeal Flax', 'color_hex' => '#C5B9A5', 'size_label' => 'Per Meter (58" Wide)', 'stock' => 64, 'default' => true],
                    ['color_name' => 'Deep Navy', 'color_hex' => '#172554', 'size_label' => 'Per Meter (58" Wide)', 'stock' => 48, 'default' => false],
                    ['color_name' => 'Olive Moss', 'color_hex' => '#3F6212', 'size_label' => 'Per Meter (58" Wide)', 'stock' => 36, 'default' => false],
                ],
            ],
            [
                'category' => 'mens-wear',
                'name' => 'Handspun Khadi Nehru Jacket Textile',
                'sku' => 'MEN-KHD-012',
                'short_description' => 'Medium-heavy herringbone khadi suiting fabric ideal for bandhgalas and waistcoats.',
                'description' => 'A structured herringbone weave combining two-ply handspun cotton yarns for tailored waistcoats, Nehru jackets, and heritage menswear outerwear.',
                'fabric_type' => 'Khadi Suiting',
                'weave_pattern' => 'Herringbone Twill',
                'gsm' => 240,
                'width_cm' => 145,
                'unit_type' => 'meter',
                'price' => 1150.00,
                'compare_at_price' => null,
                'care_instructions' => 'Dry clean only.',
                'is_featured' => false,
                'variants' => [
                    ['color_name' => 'Espresso Weave', 'color_hex' => '#451A03', 'size_label' => 'Per Meter (57" Wide)', 'stock' => 40, 'default' => true],
                    ['color_name' => 'Graphite Twill', 'color_hex' => '#1F2937', 'size_label' => 'Per Meter (57" Wide)', 'stock' => 52, 'default' => false],
                ],
            ],
            [
                'category' => 'home-textiles',
                'name' => 'Sambalpuri Ikat Handloom Table Runner',
                'sku' => 'HOM-RUN-013',
                'short_description' => 'Heavyweight double-cloth handloom cotton table runner with hand-knotted tassels.',
                'description' => 'Woven in Odisha with traditional shankha-chakra ikat motifs in earthy vat dyes, finished with hand-twisted fringe tassels for 6-to-8 seater dining tables.',
                'fabric_type' => 'Heavy Handloom Cotton',
                'weave_pattern' => 'Sambalpuri Ikat',
                'gsm' => 280,
                'width_cm' => 38,
                'unit_type' => 'piece',
                'price' => 1290.00,
                'compare_at_price' => 1490.00,
                'care_instructions' => 'Gentle cold machine wash. Line dry.',
                'is_featured' => true,
                'variants' => [
                    ['color_name' => 'Terracotta Sand', 'color_hex' => '#B45309', 'size_label' => '180cm x 38cm', 'stock' => 22, 'default' => true],
                    ['color_name' => 'Indigo Chalk', 'color_hex' => '#1E40AF', 'size_label' => '180cm x 38cm', 'stock' => 18, 'default' => false],
                ],
            ],
            [
                'category' => 'home-textiles',
                'name' => 'Kullu Woollen Loom Throw Blanket',
                'sku' => 'HOM-THR-014',
                'short_description' => 'Warm pure woollen sofa throw featuring geometric Kinnauri border motifs.',
                'description' => 'Handwoven in Himachal Pradesh from soft combed wool with traditional geometric borders along both ends. Naturally insulating and breathable for living spaces.',
                'fabric_type' => 'Pure Combed Wool',
                'weave_pattern' => 'Kullu Patti Border',
                'gsm' => 340,
                'width_cm' => 140,
                'unit_type' => 'piece',
                'price' => 3200.00,
                'compare_at_price' => 3600.00,
                'care_instructions' => 'Dry clean only. Air out periodically.',
                'is_featured' => false,
                'variants' => [
                    ['color_name' => 'Himalayan Crimson', 'color_hex' => '#7F1D1D', 'size_label' => '210cm x 140cm', 'stock' => 12, 'default' => true],
                    ['color_name' => 'Walnut Charcoal', 'color_hex' => '#44403C', 'size_label' => '210cm x 140cm', 'stock' => 9, 'default' => false],
                ],
            ],
        ];

        foreach ($productsData as $item) {
            $category = $categories[$item['category']];
            $slug = Str::slug($item['name']);
            $totalStock = array_sum(array_column($item['variants'], 'stock'));

            $product = Product::updateOrCreate(
                ['sku' => $item['sku']],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'slug' => $slug,
                    'short_description' => $item['short_description'],
                    'description' => $item['description'],
                    'fabric_type' => $item['fabric_type'],
                    'weave_pattern' => $item['weave_pattern'],
                    'gsm' => $item['gsm'],
                    'width_cm' => $item['width_cm'],
                    'unit_type' => $item['unit_type'],
                    'price' => $item['price'],
                    'compare_at_price' => $item['compare_at_price'],
                    'stock_quantity' => $totalStock,
                    'low_stock_threshold' => 5,
                    'care_instructions' => $item['care_instructions'],
                    'is_featured' => $item['is_featured'],
                    'is_active' => true,
                ]
            );

            foreach ($item['variants'] as $idx => $variantData) {
                $variantSku = $item['sku'].'-V'.($idx + 1);
                $variant = ProductVariant::updateOrCreate(
                    ['sku' => $variantSku],
                    [
                        'product_id' => $product->id,
                        'color_name' => $variantData['color_name'],
                        'color_hex' => $variantData['color_hex'],
                        'size_label' => $variantData['size_label'],
                        'price_override' => null,
                        'stock_quantity' => $variantData['stock'],
                        'is_default' => $variantData['default'],
                        'is_active' => true,
                    ]
                );

                $imagePath = "products/{$slug}-".Str::slug($variantData['color_name']).'.svg';
                $this->writeTextileSvg(
                    $imagePath,
                    $item['name'],
                    $variantData['color_hex'],
                    '#FAF7F2',
                    $item['weave_pattern'] ?? 'weave',
                    $variantData['color_name']
                );

                ProductImage::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'product_variant_id' => $variant->id,
                    ],
                    [
                        'path' => $imagePath,
                        'alt_text' => "{$item['name']} — {$variantData['color_name']}",
                        'is_primary' => $variantData['default'],
                        'sort_order' => $idx + 1,
                    ]
                );
            }
        }
    }

    private function writeTextileSvg(
        string $path,
        string $title,
        string $primaryHex,
        string $bgHex,
        string $patternLabel,
        ?string $subtitle = null
    ): void {
        $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        $safeSubtitle = htmlspecialchars($subtitle ?? $patternLabel, ENT_QUOTES, 'UTF-8');
        $safePattern = htmlspecialchars($patternLabel, ENT_QUOTES, 'UTF-8');

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 960" width="800" height="960">
  <defs>
    <pattern id="weave" width="24" height="24" patternUnits="userSpaceOnUse">
      <rect width="24" height="24" fill="{$primaryHex}"/>
      <path d="M0 12 H24 M12 0 V24" stroke="#ffffff" stroke-opacity="0.14" stroke-width="1.5"/>
      <path d="M0 0 L24 24 M24 0 L0 24" stroke="#000000" stroke-opacity="0.08" stroke-width="1"/>
    </pattern>
    <linearGradient id="sheen" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#ffffff" stop-opacity="0.18"/>
      <stop offset="50%" stop-color="#ffffff" stop-opacity="0"/>
      <stop offset="100%" stop-color="#000000" stop-opacity="0.22"/>
    </linearGradient>
  </defs>
  <rect width="800" height="960" fill="{$bgHex}"/>
  <rect x="48" y="48" width="704" height="680" rx="20" fill="url(#weave)"/>
  <rect x="48" y="48" width="704" height="680" rx="20" fill="url(#sheen)"/>
  <rect x="48" y="610" width="704" height="44" fill="#D4AF37" fill-opacity="0.32"/>
  <rect x="48" y="668" width="704" height="14" fill="#D4AF37" fill-opacity="0.45"/>
  <circle cx="400" cy="360" r="110" fill="none" stroke="#ffffff" stroke-opacity="0.24" stroke-width="2"/>
  <circle cx="400" cy="360" r="72" fill="none" stroke="#D4AF37" stroke-opacity="0.42" stroke-width="2"/>
  <text x="56" y="790" font-family="Georgia, serif" font-size="28" font-weight="600" fill="#1F2937">{$safeTitle}</text>
  <text x="56" y="832" font-family="system-ui, sans-serif" font-size="20" fill="#6B7280">{$safeSubtitle}</text>
  <text x="56" y="886" font-family="system-ui, sans-serif" font-size="14" letter-spacing="3" fill="{$primaryHex}">HANDLOOM · {$safePattern}</text>
</svg>
SVG;

        Storage::disk('public')->put($path, $svg);
    }
}
