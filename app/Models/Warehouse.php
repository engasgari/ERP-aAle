<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    // رابطه با تراکنش‌های انبار
    public function transactions(): HasMany
    {
        return $this->hasMany(WarehouseTransaction::class);
    }

    // محاسبه موجودی هر کالا
    public function getInventoryAttribute()
    {
        $transactions = $this->transactions;
        $inventory = [];

        foreach ($transactions as $transaction) {
            $itemName = $transaction->item_name;

            if (!isset($inventory[$itemName])) {
                $inventory[$itemName] = [
                    'quantity' => 0,
                    'total_value' => 0,
                    'average_price' => 0
                ];
            }

            if ($transaction->type === 'in') {
                $inventory[$itemName]['quantity'] += $transaction->quantity;
                $inventory[$itemName]['total_value'] += $transaction->total_amount;
            } else {
                $inventory[$itemName]['quantity'] -= $transaction->quantity;
                $inventory[$itemName]['total_value'] -= $transaction->total_amount;
            }

            // محاسبه قیمت متوسط
            if ($inventory[$itemName]['quantity'] > 0) {
                $inventory[$itemName]['average_price'] =
                    $inventory[$itemName]['total_value'] / $inventory[$itemName]['quantity'];
            }
        }

        return $inventory;
    }

    // لیست کالاهای موجود
    public function getAvailableItemsAttribute()
    {
        $inventory = $this->inventory;
        $availableItems = [];

        foreach ($inventory as $itemName => $data) {
            if ($data['quantity'] > 0) {
                $availableItems[$itemName] = $data;
            }
        }

        return $availableItems;
    }

    // متد برای دریافت کالاهای موجود
    public function getAvailableItemsWithQuantityAttribute()
    {
        $inventory = $this->inventory ?? [];
        $availableItems = [];

        foreach ($inventory as $itemName => $data) {
            if (($data['quantity'] ?? 0) > 0) {
                $availableItems[$itemName] = [
                    'quantity' => $data['quantity'],
                    'category' => $data['category'] ?? 'عمومی'
                ];
            }
        }

        return $availableItems;
    }

    // این متد کمکی را هم اضافه کنید
    public function getInventoryCountAttribute()
    {
        return count($this->inventory ?? []);
    }



}
