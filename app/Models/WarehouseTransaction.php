<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WarehouseTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'warehouse_id',
        'type',
        'item_name',
        'category',
        'quantity',
        'unit_price_irr',
        'unit_price_usd',
        'exchange_rate',
        'transaction_date',
        'project_id',
        'reference_number',
        'description',
        'total_amount',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'transaction_date' => 'date'
    ];

    // رابطه با انبار
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    // رابطه با پروژه
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    // عنوان نوع تراکنش
    public function getTypeLabelAttribute()
    {
        return $this->type == 'in' ? 'ورود' : 'خروج';
    }

    // رنگ نوع تراکنش
    public function getTypeColorAttribute()
    {
        return $this->type == 'in' ? 'text-green-600' : 'text-red-600';
    }

    // آیکون نوع تراکنش
    public function getTypeIconAttribute()
    {
        return $this->type == 'in' ? '📥' : '📤';
    }

    // فرمت مبلغ
    public function getFormattedTotalAmountAttribute()
    {
        return number_format($this->total_amount) . ' تومان';
    }

    // فرمت قیمت واحد
    public function getFormattedUnitPriceAttribute()
    {
        return number_format($this->unit_price) . ' تومان';
    }

    // محاسبه خودکار مبلغ کل
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $model->total_amount = $model->quantity * $model->unit_price_irr;
        });
    }
    // محاسبه مبلغ کل به ریال
    public function getTotalAmountIrrAttribute()
    {
        if ($this->unit_price_irr) {
            return $this->quantity * $this->unit_price_irr;
        }
        return null;
    }

    // محاسبه مبلغ کل به دلار
    public function getTotalAmountUsdAttribute()
    {
        if ($this->unit_price_usd) {
            return $this->quantity * $this->unit_price_usd;
        }
        return null;
    }
}
