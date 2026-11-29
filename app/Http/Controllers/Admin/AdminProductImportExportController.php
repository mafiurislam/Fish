<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminProductImportExportController extends Controller
{
    public function showImport()
    {
        return view('admin.products.import');
    }

    public function downloadTemplate(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="products_import_template.csv"',
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'name',
                'sku',
                'category_slug',
                'product_type',
                'base_unit',
                'base_price',
                'compare_price',
                'stock_quantity',
                'is_loose_weight',
                'weight_increment_kg',
                'short_description',
            ]);
            fputcsv($handle, [
                'Red Onions (Sample)',
                'VEG-ONI-SAMPLE',
                'fresh-vegetables',
                'loose',
                'kg',
                '32.00',
                '40.00',
                '100',
                '1',
                '0.500',
                'Fresh red onions for bulk cooking',
            ]);
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $file = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');

        $header = fgetcsv($handle);
        if (!$header) {
            return back()->with('error', 'CSV file appears to be empty.');
        }

        $imported = 0;
        $errors = [];
        $rowNum = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $rowNum++;
            if (count($row) < 6) {
                $errors[] = "Row {$rowNum}: Insufficient columns.";
                continue;
            }

            $name = trim($row[0] ?? '');
            $sku = trim($row[1] ?? '');
            $catSlug = trim($row[2] ?? '');
            $productType = trim($row[3] ?? 'packaged');
            $baseUnit = trim($row[4] ?? 'packet');
            $basePrice = (float) ($row[5] ?? 0);
            $comparePrice = !empty($row[6]) ? (float) $row[6] : null;
            $stock = (float) ($row[7] ?? 0);
            $isLoose = !empty($row[8]) && in_array(strtolower($row[8]), ['1', 'true', 'yes']);
            $weightInc = !empty($row[9]) ? (float) $row[9] : 0.250;
            $shortDesc = trim($row[10] ?? '');

            if (empty($name)) {
                $errors[] = "Row {$rowNum}: Product name is required.";
                continue;
            }

            if (empty($sku)) {
                $errors[] = "Row {$rowNum}: Product SKU is required.";
                continue;
            }

            if (Product::where('sku', $sku)->exists()) {
                $errors[] = "Row {$rowNum}: SKU '{$sku}' already exists in database.";
                continue;
            }

            $category = Category::where('slug', $catSlug)->first();
            if (!$category) {
                // Fallback to first available category
                $category = Category::first();
            }

            Product::create([
                'name' => $name,
                'slug' => Str::slug($name) . '-' . strtolower(Str::random(4)),
                'sku' => $sku,
                'category_id' => $category->id,
                'product_type' => in_array($productType, ['loose', 'packaged', 'countable']) ? $productType : 'packaged',
                'base_unit' => $baseUnit,
                'base_price' => $basePrice,
                'compare_price' => $comparePrice,
                'stock_quantity' => $stock,
                'is_loose_weight' => $isLoose,
                'weight_increment_kg' => $weightInc,
                'short_description' => $shortDesc,
                'in_stock' => ($stock > 0),
                'is_active' => true,
            ]);

            $imported++;
        }

        fclose($handle);

        ActivityLog::record('products_bulk_imported', null, "Imported {$imported} products from CSV");

        return back()->with([
            'success' => "Successfully imported {$imported} products.",
            'import_errors' => $errors,
        ]);
    }
}
