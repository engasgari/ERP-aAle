<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'national_code',
        'phone',
        'email',
        'position',
        'salary',
        'hourly_rate', // اضافه شده
        'address',
        'start_date',
        'end_date',
        'is_active',
        'notes'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'salary' => 'decimal:2',
        'hourly_rate' => 'decimal:2', // اضافه شده
        'is_active' => 'boolean'
    ];

    // رابطه با کارکردها
    public function workLogs(): HasMany
    {
        return $this->hasMany(WorkLog::class);
    }

    // محاسبه کل ساعت کار
    public function getTotalWorkHoursAttribute()
    {
        return $this->workLogs()->sum('hours');
    }

    // محاسبه کل حقوق کارکرد
    public function getTotalWorkAmountAttribute()
    {
        return $this->workLogs()->sum('total_amount');
    }

    // میانگین ساعت کار روزانه
    public function getAverageDailyHoursAttribute()
    {
        $totalDays = $this->workLogs()->distinct('work_date')->count('work_date');
        return $totalDays > 0 ? $this->total_work_hours / $totalDays : 0;
    }

    // کارکردهای ماه جاری
    public function getCurrentMonthWorkLogsAttribute()
    {
        return $this->workLogs()
            ->whereYear('work_date', now()->year)
            ->whereMonth('work_date', now()->month)
            ->get();
    }

    // مجموع حقوق ماه جاری
    public function getCurrentMonthSalaryAttribute()
    {
        return $this->workLogs()
            ->whereYear('work_date', now()->year)
            ->whereMonth('work_date', now()->month)
            ->sum('total_amount');
    }

    // بقیه متدها...
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getEmploymentDurationAttribute()
    {
        $endDate = $this->end_date ?? now();
        $duration = $this->start_date->diffInDays($endDate);

        if ($duration < 30) {
            return $duration . ' روز';
        } elseif ($duration < 365) {
            return floor($duration / 30) . ' ماه';
        } else {
            $years = floor($duration / 365);
            $months = floor(($duration % 365) / 30);
            return $years . ' سال و ' . $months . ' ماه';
        }
    }

    public function getEmploymentStatusAttribute()
    {
        if (!$this->is_active) {
            return 'غیرفعال';
        }

        if ($this->end_date && now()->gt($this->end_date)) {
            return 'پایان همکاری';
        }

        return 'فعال';
    }

    public function getStatusColorAttribute()
    {
        return match($this->employment_status) {
            'فعال' => 'bg-green-100 text-green-800',
            'غیرفعال' => 'bg-gray-100 text-gray-800',
            'پایان همکاری' => 'bg-red-100 text-red-800',
            default => 'bg-yellow-100 text-yellow-800'
        };
    }

    public function getIsCurrentlyEmployedAttribute()
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->end_date && now()->gt($this->end_date)) {
            return false;
        }

        return true;
    }

    public function salaries()
    {
        return $this->hasMany(Salary::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
    public function transactions()
    {
        return $this->hasMany(EmployeeTransaction::class);
    }

    // محاسبه مانده مالی پرسنل
    public function getFinancialBalanceAttribute()
    {
        $debit = $this->transactions()->where('type', 'debit')->sum('amount');
        $credit = $this->transactions()->where('type', 'credit')->sum('amount');
        return $credit - $debit;
    }
    public function getRecentTransactionsAttribute()
    {
        return $this->transactions()->orderBy('transaction_date', 'desc')->take(10)->get();
    }

}
