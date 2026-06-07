<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'status',
        'start_date',
        'end_date'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    // رابطه با تراکنش‌های مالی
    public function financialTransactions(): HasMany
    {
        return $this->hasMany(FinancialTransaction::class);
    }

    // رابطه با کارکردها
    public function workLogs(): HasMany
    {
        return $this->hasMany(WorkLog::class);
    }

    // رابطه با تراکنش‌های انبار
    public function warehouseTransactions(): HasMany
    {
        return $this->hasMany(WarehouseTransaction::class);
    }

    // محاسبه کل هزینه‌های انبار برای این پروژه
    public function getTotalWarehouseCostAttribute()
    {
        return (float) $this->warehouseTransactions()
            ->where('type', 'out')
            ->sum('total_amount');
    }

// آپدیت متد سود خالص برای شامل کردن هزینه‌های انبار
//    public function getNetProfitAttribute()
//    {
//        return $this->gross_profit - $this->total_labor_cost - $this->total_warehouse_cost;
//    }

    // محاسبه کل درآمدها - روش درست
    public function getTotalIncomeAttribute()
    {
        return (float) $this->financialTransactions()
            ->where('type', 'income')
            ->sum('amount');
    }

    // محاسبه کل هزینه‌ها (شامل هزینه‌های مالی + حقوق و دستمزد)
    public function getTotalExpenseAttribute()
    {
        $financialExpenses = (float) $this->financialTransactions()
            ->where('type', 'expense')
            ->sum('amount');

        $laborCosts = (float) $this->workLogs()->sum('total_amount');

        $warehouseCost =  (float) $this->warehouseTransactions()
            ->where('type', 'out')
            ->sum('total_amount');

        return $financialExpenses + $laborCosts + $warehouseCost;
    }

    // محاسبه کل هزینه حقوق پرسنل
    public function getTotalLaborCostAttribute()
    {
        return (float) $this->workLogs()->sum('total_amount');
    }

    // محاسبه کل ساعت کار روی پروژه
    public function getTotalWorkHoursAttribute()
    {
        return (float) $this->workLogs()->sum('hours');
    }

    // لیست پرسنل فعال در پروژه
    public function getActiveEmployeesAttribute()
    {
        return $this->workLogs()
            ->with('employee')
            ->get()
            ->pluck('employee')
            ->unique('id');
    }

    // محاسبه سود خالص (درآمد - هزینه‌ها - حقوق پرسنل)
    public function getNetProfitAttribute()
    {
        return $this->total_income - $this->total_expense - $this->total_labor_cost;
    }

// درصد سود/زیان
    public function getProfitPercentageAttribute()
    {
        if ($this->total_income > 0) {
            return ($this->net_profit / $this->total_income) * 100;
        }
        return 0;
    }

// سود ناخالص (فقط درآمد - هزینه‌ها، بدون کسر حقوق)
    public function getGrossProfitAttribute()
    {
        return $this->total_income - $this->total_expense;
    }

    // وضعیت مالی
    public function getFinancialStatusAttribute()
    {
        if ($this->net_profit > 0) {
            return 'سودده';
        } elseif ($this->net_profit < 0) {
            return 'زیانده';
        } else {
            return 'متوازن';
        }
    }


    public function getDurationAttribute()
    {
        if ($this->start_date && $this->end_date) {
            return $this->start_date->diffInDays($this->end_date) . ' روز';
        }
        return 'تعیین نشده';
    }

    public function getDateStatusAttribute()
    {
        if (!$this->start_date || !$this->end_date) {
            return 'بدون تاریخ';
        }

        $now = now();
        if ($now->lt($this->start_date)) {
            return 'آینده';
        } elseif ($now->gt($this->end_date)) {
            return 'پایان یافته';
        } else {
            return 'در جریان';
        }
    }

    public function getDateStatusColorAttribute()
    {
        return match($this->date_status) {
            'آینده' => 'bg-blue-100 text-blue-800',
            'در جریان' => 'bg-green-100 text-green-800',
            'پایان یافته' => 'bg-gray-100 text-gray-800',
            default => 'bg-yellow-100 text-yellow-800'
        };
    }


}
