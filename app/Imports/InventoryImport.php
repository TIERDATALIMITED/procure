<?php

namespace App\Imports;


use App\budget;
use App\budget_approvers;
use App\department;
use App\department_budget;
use App\employee_company;
use App\Http\Controllers\SessionController;
use App\inventory_items;
use App\inventory_skus;
use App\User;
use App\user_roles;
use Carbon\Carbon;
use function GuzzleHttp\Psr7\str;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;


class InventoryImport implements ToCollection, WithCalculatedFormulas, WithMultipleSheets
{


    public function __construct()
    {

    }

    // public function collection(Collection $rows)
    // {

    //     try{


    //         $i = 0;

    //         DB::beginTransaction();

    //         foreach ($rows as $row)
    //         {
    //             if($i > 0){

    //                 if(trim($row[0]) != ""){
    //                     $inventory_item_obj = new inventory_items();

    //                     $inventory_item_obj->item_name = $row[1];
    //                     $inventory_item_obj->opening_stock = $row[4];
    //                     $inventory_item_obj->product_code = $row[0];
    //                     $inventory_item_obj->available_balance = $row[4];
    //                     $inventory_item_obj->reorder_level = 0;
    //                     $inventory_item_obj->user_id = auth()->user()->id;
    //                     $inventory_item_obj->warehouse_id = 3;
    //                     $inventory_item_obj->inventory_group_id = $row[5];
    //                     $inventory_item_obj->has_skus = "no";
    //                     $inventory_item_obj->uom = $row[3];
    //                     $inventory_item_obj->pack_size = $row[2];
    //                     $inventory_item_obj->pieces = $row[3];
    //                     $inventory_item_obj->save();
    //                 }
    //             }

    //             $i++;
    //         }


    //         DB::commit();


    //         //return returnSuccess();


    //     }
    //     catch (\Exception $e){
    //         DB::rollBack();
    //         return returnFailure($e->getMessage());
    //     }

    // }

    // public function collection(Collection $rows)
    // {
    //     try {
    //         DB::beginTransaction();

    //         info('Transaction started for importing inventory data.');

    //         foreach ($rows as $index => $row) {
    //             // Skip the header row
    //             if ($index === 0) {
    //                 continue;
    //             }

    //             // Extract data from the row based on the headers
    //             $itemName = trim($row['item_name'] ?? null);
    //             $packSize = $row['pack_size'] ?? null;
    //             $pieces = isset($row['pieces']) ? $row['pieces'] : null;
    //             $productCode = $row['sku'] ?? null;
    //             $openingStock = $row['opening_stock'] ?? 0;
    //             $availableBalance = $row['available_balance'] ?? 0;
    //             $reorderLevel = $row['reorder_level'] ?? 0;
    //             $initialCost = $row['initial_cost'] ?? 0;
    //             $currency = $row['currency'] ?? null;
    //             $imageFilePath = $row['image_file_path'] ?? null;
    //             $description = $row['description'] ?? null;
    //             $expirationDate = $row['expiration_date'] ?? null;
    //             $userId = auth()->user()->id ?? null; // Assuming user is authenticated
    //             $warehouseId = $row['warehouse_id'] ?? 0;
    //             $inventoryGroupId = $row['inventory_group_id'] ?? 0;
    //             $uom = $row['uom'] ?? null;
    //             $hasSkus = $row['has_skus'] ?? null;

    //             info('Extracted Item Name: ' . $itemName);

    //             // Normalize item name for comparison
    //             $normalizedItemName = $this->normalizeItemName($itemName);

    //             // Find existing item by normalized name
    //             $existingItem = inventory_items::where('item_name', $normalizedItemName)->first();
    //             info('Existing Item: ' . json_encode($existingItem));

    //             if ($existingItem) {
    //                 // Update existing item
    //                 $existingItem->update([
    //                     'pack_size' => $packSize,
    //                     'pieces' => $pieces,
    //                     'product_code' => $productCode,
    //                     'opening_stock' => $openingStock,
    //                     'available_balance' => $availableBalance,
    //                     'reorder_level' => $reorderLevel,
    //                     'initial_cost' => $initialCost,
    //                     'currency' => $currency,
    //                     'image_file_path' => $imageFilePath,
    //                     'description' => $description,
    //                     'expiration_date' => $expirationDate,
    //                     'user_id' => $userId,
    //                     'warehouse_id' => $warehouseId,
    //                     'inventory_group_id' => $inventoryGroupId,
    //                     'uom' => $uom,
    //                     'has_skus' => $hasSkus,
    //                 ]);
    //             } else {
    //                 // Create new item if not found
    //                 inventory_items::create([
    //                     'item_name' => $itemName,
    //                     'pack_size' => $packSize,
    //                     'pieces' => $pieces,
    //                     'product_code' => $productCode,
    //                     'opening_stock' => $openingStock,
    //                     'available_balance' => $availableBalance,
    //                     'reorder_level' => $reorderLevel,
    //                     'initial_cost' => $initialCost,
    //                     'currency' => $currency,
    //                     'image_file_path' => $imageFilePath,
    //                     'description' => $description,
    //                     'expiration_date' => $expirationDate,
    //                     'user_id' => $userId,
    //                     'warehouse_id' => $warehouseId,
    //                     'inventory_group_id' => $inventoryGroupId,
    //                     'uom' => $uom,
    //                     'has_skus' => $hasSkus,
    //                 ]);
    //             }
    //         }

    //         DB::commit();

    //         info('Transaction committed successfully.');

    //         //return returnSuccess();
    //     } catch (\Exception $e) {
    //         info($e->getMessage());
    //         DB::rollBack();
    //         return returnFailure($e->getMessage());
    //     }
    // }

    // public function collection(Collection $rows)
    // {
    //     try {
    //         DB::beginTransaction();
    
    //         info('Transaction started for importing inventory data.');
    
    //         foreach ($rows as $index => $row) {
    //             // Skip the header row
    //             if ($index === 0) {
    //                 continue;
    //             }
    
    //             // Extract data from the row based on column positions
    //             $itemName = trim($row[0] ?? null); // First column
    //             $pieces = $row[count($row) - 1] ?? null; // Last column
    
    //             info('Extracted Item Name: ' . $itemName);
    
    //             // Normalize item name for comparison
    //             $normalizedItemName = $this->normalizeItemName($itemName);
    
    //             info('Normalized Item Name: ' . $normalizedItemName);
    
                
    //             $existingItemQuery = inventory_items::where('item_name', $itemName);
    //             $info = $existingItemQuery->toSql();
    //             info('Query Info: ' . $info);
                
    //             $existingItem = $existingItemQuery->first();
    //             info('Existing Item: ' . json_encode($existingItem));
    
    //             if ($existingItem) {
    //                 // Update existing item's pieces column
    //                 $existingItem->update([
    //                     'pieces' => $pieces,
    //                 ]);
    //             }
    //         }
    
    //         DB::commit();
    
    //         info('Transaction committed successfully.');
    //     } catch (\Exception $e) {
    //         info($e->getMessage());
    //         DB::rollBack();
    //         return returnFailure($e->getMessage());
    //     }
    // }


    // public function collection(Collection $rows) {
    //     try {
    //         DB::beginTransaction();

    //         info('Transaction has started for updating inventory data');

    //         foreach ($rows as $index => $row) {
    //             if ($index === 0) {
    //                 continue;
    //             }

    //             info('Row: ' . json_encode($row));
    //             info('Row Item Name: ' . $row[0]);
    //             info('Row Opening Stock: ' . $row[1]);
    //             info('Row Pack Size: ' . $row[2]);
    //             info('Row Code: ' . $row[3]);

    //             $itemName = trim($row[0] ?? null);
    //             $openingStock = trim($row[1] ?? null);
    //             $packSize = trim($row[2] ?? null);
    //             $code = trim($row[3] ?? null);
    //             $userId = auth()->user()->id ?? null;


    //             info('Extracted Item Name: ' . $itemName);
                
    //             $normalizedItemName = $this->normalizeItemName($itemName);
    //             info('Normalized Item Name: ' . $normalizedItemName);
    //             $existingItem = inventory_items::where('item_name', $itemName)->first();
    //             info('Existing Item: ' . json_encode($existingItem));

    //             if ($existingItem) {
    //                 $existingItem->update([
    //                     'available_balance' => $openingStock,
    //                     'pack_size' => $packSize
    //                 ]);
    //             } else {
    //                 info('Item does not exist. Creating new item.'. $itemName);
    //                 inventory_items::create([
    //                     'item_name' => $itemName,
    //                     'pack_size' => $packSize,
    //                     'product_code' => $code,
    //                     'opening_stock' => $openingStock,
    //                     'available_balance' => $openingStock,
    //                     'reorder_level' => 0,
    //                     'user_id' => $userId,
    //                     'inventory_group_id' => 2,
    //                     'has_skus' => 'no',
    //                     'description' => 'auto-import',
    //                 ]);
    //             }
    //         }

    //         DB::commit();
    //         info('Transaction committed successfully.');
    //     } catch (\Exception $e) {
    //         info($e->getMessage());
    //         DB::rollBack();
    //         return returnFailure($e->getMessage());
    //     }
    // }
    

    public function collection(Collection $rows){
        try {
            DB::beginTransaction();

            info('Transaction has started for updating inventory data');

            foreach($rows as $index => $row) {
                if ($index === 0) {
                    continue;
                }

                info('Row'.json_encode($row));
                info('Row: Item name'.$row[0]);
                info('Row: SKU/item code'.$row[1]);
                info('Row: Availale Stock'. $row[6]);

                $itemName = trim($row[0] ?? null);
                $itemCode = trim($row[1] ?? null);
                $availableStock = trim($row[1] ?? null);


                info('Extracted Item Name: ' . $itemName);
                
                $normalizedItemName = $this->normalizeItemName($itemName);
                info('Normalized Item Name: ' . $normalizedItemName);
                $existingItem = inventory_items::where('item_name', $itemName)->first();
                info('Existing Item: ' . json_encode($existingItem));


                if ($existinItem) {
                    $existingItem->update([
                        'available_balance' => $availableStock
                    ]);
                }
                 else {
                    break;
                }


            }
        } catch (\Exception $e) {
                    info($e->getMessage());
                    DB::rollBack();
                    return returnFailure($e->getMessage());
                }
    }


   
    // Function to normalize item names
    private function normalizeItemName($itemName)
    {
        // Log the original item name
        info('Original Item Name: ' . $itemName);
    
        // Check if item name is empty
        if (empty($itemName)) {
            return '';
        }
    
        // Convert to lowercase
        $normalizedItemName = strtolower($itemName);
    
        // Remove special characters except spaces, numbers, and letters
        $normalizedItemName = preg_replace('/[^a-zA-Z0-9\s]/', '', $normalizedItemName);
    
        // Replace spaces with dashes
        $normalizedItemName = str_replace(' ', '-', $normalizedItemName);
    
        // Remove redundant words
        $redundantWords = ['SAE', 'API', 'GL', 'WK', 'EP', 'WB', 'LL', 'OAT', 'WBB'];
        $normalizedItemName = str_replace($redundantWords, '', $normalizedItemName);
    
        // Trim whitespace
        $normalizedItemName = trim($normalizedItemName);
    
        // Log the normalized item name
        info('Normalized Item Name: ' . $normalizedItemName);
    
        return $normalizedItemName;
    }
    


    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }

    public function transformDate($value, $format = 'Y-m-d')
    {
        try {
            return Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value))->toDateString();
        } catch (\ErrorException $e) {
            return Carbon::createFromFormat($format, $value)->toDateString();
        }
    }
}


