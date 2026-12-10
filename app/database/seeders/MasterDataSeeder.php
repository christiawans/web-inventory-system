<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\Supplier;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Units
        $units = [
            ['code' => 'kg', 'symbol' => 'kg', 'name' => 'Kilogram', 'unit_type' => 'weight'],
            ['code' => 'gr', 'symbol' => 'gr', 'name' => 'Gram', 'unit_type' => 'weight'],
            ['code' => 'L', 'symbol' => 'L', 'name' => 'Liter', 'unit_type' => 'volume'],
            ['code' => 'ml', 'symbol' => 'ml', 'name' => 'Mililiter', 'unit_type' => 'volume'],
            ['code' => 'pcs', 'symbol' => 'pcs', 'name' => 'Pieces', 'unit_type' => 'count'],
            ['code' => 'box', 'symbol' => 'box', 'name' => 'Box / Karton', 'unit_type' => 'packaging'],
        ];

        $unitMap = [];
        foreach ($units as $u) {
            $unitMap[$u['code']] = Unit::updateOrCreate(['code' => $u['code']], $u);
        }

        // 2. Categories (Parent & Subcategories)
        $catDry = Category::updateOrCreate(
            ['code' => 'CAT-DRY'],
            ['name' => 'Bahan Kering & Tepung', 'parent_id' => null, 'description' => 'Bahan baku kering yang disimpan pada suhu ruang']
        );
        $catDairy = Category::updateOrCreate(
            ['code' => 'CAT-DAIRY'],
            ['name' => 'Dairy & Olahan Susu', 'parent_id' => null, 'description' => 'Produk susu, krim, dan keju']
        );
        $catProtein = Category::updateOrCreate(
            ['code' => 'CAT-PROT'],
            ['name' => 'Protein & Daging', 'parent_id' => null, 'description' => 'Daging sapi, ayam, dan hasil laut']
        );
        $catProduce = Category::updateOrCreate(
            ['code' => 'CAT-PROD'],
            ['name' => 'Sayuran & Buah Segar', 'parent_id' => null, 'description' => 'Bahan segar harian untuk dapur']
        );
        $catBeverage = Category::updateOrCreate(
            ['code' => 'CAT-BEV'],
            ['name' => 'Kopi, Teh & Sirup', 'parent_id' => null, 'description' => 'Bahan baku minuman dan bar']
        );

        // Subcategories
        $subFlour = Category::updateOrCreate(
            ['code' => 'CAT-DRY-FLR'],
            ['name' => 'Tepung & Biji-bijian', 'parent_id' => $catDry->id, 'description' => 'Tepung terigu, beras, maizena']
        );
        $subSpice = Category::updateOrCreate(
            ['code' => 'CAT-DRY-SPC'],
            ['name' => 'Bumbu & Rempah Kering', 'parent_id' => $catDry->id, 'description' => 'Garam, gula, lada, kaldu']
        );
        $subCheese = Category::updateOrCreate(
            ['code' => 'CAT-DAIRY-CHS'],
            ['name' => 'Keju & Mentega', 'parent_id' => $catDairy->id, 'description' => 'Mozzarella, cheddar, unsalted butter']
        );

        // 3. Suppliers
        $suppliers = [
            [
                'code' => 'SUP-001',
                'name' => 'PT Bogasari Prima Pangan',
                'contact_person' => 'Budi Santoso',
                'phone' => '021-4401122',
                'email' => 'order@bogasari-prima.test',
                'address' => 'Jl. Raya Cilincing No. 12, Jakarta Utara',
                'permit_number' => 'BPOM-MD-228809001',
                'is_active' => true,
            ],
            [
                'code' => 'SUP-002',
                'name' => 'CV Dairy Segar Sentosa',
                'contact_person' => 'Siti Aminah',
                'phone' => '022-7788990',
                'email' => 'sales@dairysegar.test',
                'address' => 'Jl. Lembang Asri No. 45, Bandung',
                'permit_number' => 'NKV-3217-0045',
                'is_active' => true,
            ],
            [
                'code' => 'SUP-003',
                'name' => 'PT Protein Nusantara Coldchain',
                'contact_person' => 'Hendra Wijaya',
                'phone' => '021-8899001',
                'email' => 'supply@proteinnusantara.test',
                'address' => 'Kawasan Industri Jababeka Blok C-5, Bekasi',
                'permit_number' => 'NKV-3216-0112',
                'is_active' => true,
            ],
            [
                'code' => 'SUP-004',
                'name' => 'UD Kopi & Rempah Mandiri',
                'contact_person' => 'Andi Pratama',
                'phone' => '0812-3456-7890',
                'email' => 'andi@kopirempah.test',
                'address' => 'Jl. Kebon Jeruk Raya No. 19, Jakarta Barat',
                'permit_number' => 'PIRT-31730101234',
                'is_active' => true,
            ],
        ];

        foreach ($suppliers as $s) {
            Supplier::updateOrCreate(['code' => $s['code']], $s);
        }

        // 4. Locations
        $locDryA = Location::updateOrCreate(
            ['code' => 'LOC-DRY-A1'],
            [
                'warehouse_name' => 'Gudang Utama',
                'rack_code' => 'DRY-A1',
                'zone_type' => 'dry',
                'capacity' => 1000,
                'current_usage' => 0,
                'description' => 'Rak bahan kering tepung, gula, dan beras',
            ]
        );
        $locDryB = Location::updateOrCreate(
            ['code' => 'LOC-DRY-B1'],
            [
                'warehouse_name' => 'Gudang Utama',
                'rack_code' => 'DRY-B1',
                'zone_type' => 'dry',
                'capacity' => 600,
                'current_usage' => 0,
                'description' => 'Rak kopi, sirup, dan bumbu kering',
            ]
        );
        $locChiller = Location::updateOrCreate(
            ['code' => 'LOC-CHL-01'],
            [
                'warehouse_name' => 'Cold Storage',
                'rack_code' => 'CHL-01',
                'zone_type' => 'chiller',
                'capacity' => 500,
                'current_usage' => 0,
                'description' => 'Chiller suhu 2°C untuk dairy, susu UHT terbuka, dan sayuran',
            ]
        );
        $locFreezer = Location::updateOrCreate(
            ['code' => 'LOC-FRZ-01'],
            [
                'warehouse_name' => 'Cold Storage',
                'rack_code' => 'FRZ-01',
                'zone_type' => 'freezer',
                'capacity' => 800,
                'current_usage' => 0,
                'description' => 'Freezer suhu -20°C untuk daging sapi, ayam, dan seafood',
            ]
        );

        // 5. Items (Master Bahan Baku)
        $items = [
            [
                'sku' => 'RM-FLR-001',
                'name' => 'Tepung Terigu Protein Tinggi',
                'category_id' => $subFlour->id,
                'unit_id' => $unitMap['kg']->id,
                'default_location_id' => $locDryA->id,
                'shelf_life_days' => 180,
                'min_stock' => 25,
                'description' => 'Tepung terigu untuk roti dan pastry',
            ],
            [
                'sku' => 'RM-SPC-001',
                'name' => 'Gula Pasir Kristal Putih',
                'category_id' => $subSpice->id,
                'unit_id' => $unitMap['kg']->id,
                'default_location_id' => $locDryA->id,
                'shelf_life_days' => 365,
                'min_stock' => 20,
                'description' => 'Gula pasir standar dapur & bar',
            ],
            [
                'sku' => 'RM-DRY-001',
                'name' => 'Minyak Goreng Sawit Refill',
                'category_id' => $catDry->id,
                'unit_id' => $unitMap['L']->id,
                'default_location_id' => $locDryA->id,
                'shelf_life_days' => 365,
                'min_stock' => 30,
                'description' => 'Minyak goreng untuk deep frying',
            ],
            [
                'sku' => 'RM-DRY-002',
                'name' => 'Beras Pandan Wangi Premium',
                'category_id' => $subFlour->id,
                'unit_id' => $unitMap['kg']->id,
                'default_location_id' => $locDryA->id,
                'shelf_life_days' => 180,
                'min_stock' => 50,
                'description' => 'Beras utama menu nasi',
            ],
            [
                'sku' => 'RM-DAI-001',
                'name' => 'Susu Segar Full Cream Fresh Milk',
                'category_id' => $catDairy->id,
                'unit_id' => $unitMap['L']->id,
                'default_location_id' => $locChiller->id,
                'shelf_life_days' => 14,
                'min_stock' => 24,
                'description' => 'Susu segar untuk minuman kopi & dessert',
            ],
            [
                'sku' => 'RM-DAI-002',
                'name' => 'Unsalted Butter Anchor',
                'category_id' => $subCheese->id,
                'unit_id' => $unitMap['kg']->id,
                'default_location_id' => $locChiller->id,
                'shelf_life_days' => 90,
                'min_stock' => 10,
                'description' => 'Mentega tawar untuk saus dan baking',
            ],
            [
                'sku' => 'RM-DAI-003',
                'name' => 'Keju Mozzarella Block',
                'category_id' => $subCheese->id,
                'unit_id' => $unitMap['kg']->id,
                'default_location_id' => $locChiller->id,
                'shelf_life_days' => 60,
                'min_stock' => 8,
                'description' => 'Keju mozzarella untuk topping',
            ],
            [
                'sku' => 'RM-PRT-001',
                'name' => 'Daging Dada Ayam Fillet',
                'category_id' => $catProtein->id,
                'unit_id' => $unitMap['kg']->id,
                'default_location_id' => $locFreezer->id,
                'shelf_life_days' => 90,
                'min_stock' => 20,
                'description' => 'Fillet dada ayam tanpa tulang & kulit',
            ],
            [
                'sku' => 'RM-PRT-002',
                'name' => 'Daging Sapi Sirloin Slice',
                'category_id' => $catProtein->id,
                'unit_id' => $unitMap['kg']->id,
                'default_location_id' => $locFreezer->id,
                'shelf_life_days' => 120,
                'min_stock' => 15,
                'description' => 'Beef slice untuk grill & rice bowl',
            ],
            [
                'sku' => 'RM-BEV-001',
                'name' => 'Biji Kopi Arabika House Blend',
                'category_id' => $catBeverage->id,
                'unit_id' => $unitMap['kg']->id,
                'default_location_id' => $locDryB->id,
                'shelf_life_days' => 120,
                'min_stock' => 10,
                'description' => 'Roasted coffee beans untuk espresso',
            ],
            [
                'sku' => 'RM-BEV-002',
                'name' => 'Sirup Gula Aren Cair',
                'category_id' => $catBeverage->id,
                'unit_id' => $unitMap['L']->id,
                'default_location_id' => $locDryB->id,
                'shelf_life_days' => 90,
                'min_stock' => 12,
                'description' => 'Gula aren cair untuk kopi susu',
            ],
            [
                'sku' => 'RM-PRD-001',
                'name' => 'Selada Romaine Hidroponik',
                'category_id' => $catProduce->id,
                'unit_id' => $unitMap['kg']->id,
                'default_location_id' => $locChiller->id,
                'shelf_life_days' => 5,
                'min_stock' => 5,
                'description' => 'Sayuran segar untuk salad & burger',
            ],
        ];

        foreach ($items as $item) {
            Item::updateOrCreate(['sku' => $item['sku']], array_merge($item, ['is_active' => true]));
        }
    }
}
