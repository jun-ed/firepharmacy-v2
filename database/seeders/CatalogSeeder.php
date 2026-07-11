<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\DrugSchedule;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Sample catalog so the storefront has content to render. Replace via the admin
 * CSV importer with the real product list.
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $laCategories = [
            'Pain Relief', 'Cold & Flu', 'Vitamins & Supplements',
            'Diabetes Care', 'Skin Care', 'First Aid', 'Antibiotics',
        ];
        $laCategoryModels = [];
        foreach ($laCategories as $lnIndex => $lsName) {
            $laCategoryModels[$lsName] = Category::firstOrCreate(
                ['sSlug' => Str::slug($lsName)],
                ['sName' => $lsName, 'bIsActive' => true, 'nSortOrder' => $lnIndex]
            );
        }

        $laManufacturers = ['Cipla', 'Sun Pharma', "Dr. Reddy's", 'Himalaya', 'Abbott'];
        $laManufacturerModels = [];
        foreach ($laManufacturers as $lsName) {
            $laManufacturerModels[$lsName] = Manufacturer::firstOrCreate(
                ['sSlug' => Str::slug($lsName)],
                ['sName' => $lsName]
            );
        }

        // [name, category, manufacturer, composition, form, pack, mrp, price, rx, schedule, stock]
        $laProducts = [
            ['Paracetamol 500mg', 'Pain Relief', 'Cipla', 'Paracetamol 500mg', 'Tablet', '10 tablets', 30, 25, false, DrugSchedule::None, 500],
            ['Ibuprofen 400mg', 'Pain Relief', 'Sun Pharma', 'Ibuprofen 400mg', 'Tablet', '15 tablets', 55, 48, false, DrugSchedule::None, 300],
            ['Cough Syrup 100ml', 'Cold & Flu', "Dr. Reddy's", 'Dextromethorphan', 'Syrup', '100 ml', 95, 82, false, DrugSchedule::None, 200],
            ['Cetirizine 10mg', 'Cold & Flu', 'Cipla', 'Cetirizine 10mg', 'Tablet', '10 tablets', 40, 34, false, DrugSchedule::None, 400],
            ['Vitamin C 1000mg', 'Vitamins & Supplements', 'Himalaya', 'Ascorbic Acid 1000mg', 'Tablet', '30 tablets', 250, 199, false, DrugSchedule::None, 150],
            ['Multivitamin Daily', 'Vitamins & Supplements', 'Abbott', 'Multivitamin blend', 'Capsule', '60 capsules', 480, 420, false, DrugSchedule::None, 120],
            ['Metformin 500mg', 'Diabetes Care', 'Sun Pharma', 'Metformin HCl 500mg', 'Tablet', '15 tablets', 65, 55, true, DrugSchedule::H, 180],
            ['Insulin Glargine', 'Diabetes Care', 'Abbott', 'Insulin Glargine 100IU/ml', 'Injection', '1 vial', 850, 780, true, DrugSchedule::H, 60],
            ['Antiseptic Cream 20g', 'Skin Care', 'Himalaya', 'Povidone Iodine', 'Cream', '20 g', 70, 60, false, DrugSchedule::None, 220],
            ['Adhesive Bandages', 'First Aid', 'Cipla', 'Sterile bandage', 'Strip', '20 pieces', 45, 39, false, DrugSchedule::None, 500],
            ['Amoxicillin 500mg', 'Antibiotics', "Dr. Reddy's", 'Amoxicillin 500mg', 'Capsule', '10 capsules', 90, 78, true, DrugSchedule::H, 140],
            ['Azithromycin 500mg', 'Antibiotics', 'Sun Pharma', 'Azithromycin 500mg', 'Tablet', '5 tablets', 120, 105, true, DrugSchedule::H1, 100],
        ];

        foreach ($laProducts as $la) {
            [$lsName, $lsCategory, $lsMfr, $lsComposition, $lsForm, $lsPack, $lnMrp, $lnPrice, $lbRx, $loSchedule, $lnStock] = $la;

            Product::firstOrCreate(
                ['sSKU' => 'FP-'.Str::upper(Str::slug($lsName))],
                [
                    'nCategoryID'           => $laCategoryModels[$lsCategory]->id,
                    'nManufacturerID'       => $laManufacturerModels[$lsMfr]->id,
                    'sName'                 => $lsName,
                    'sSlug'                 => Str::slug($lsName),
                    'sShortDescription'     => $lsComposition.' · '.$lsPack,
                    'sComposition'          => $lsComposition,
                    'sDosageForm'           => $lsForm,
                    'sPackSize'             => $lsPack,
                    'dMRP'                  => $lnMrp,
                    'dSellingPrice'         => $lnPrice,
                    'dTaxRate'              => 12,
                    'bRequiresPrescription' => $lbRx,
                    'sDrugSchedule'         => $loSchedule->value,
                    'nStockQuantity'        => $lnStock,
                    'bIsActive'             => true,
                ]
            );
        }
    }
}
