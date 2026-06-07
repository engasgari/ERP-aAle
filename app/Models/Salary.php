<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Hekmatinasser\Verta\Verta;

class Salary extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'year', 'month', 'total_hours', 'hourly_rate',
        'base_salary', 'overtime_hours', 'overtime_rate', 'overtime_salary',
        'bonus', 'deduction', 'net_salary', 'advance_payment', 'final_salary',
        'status', 'notes'
    ];

    protected $casts = [
        'total_hours' => 'decimal:2',
        'hourly_rate' => 'decimal:2',
        'base_salary' => 'decimal:2',
        'overtime_hours' => 'decimal:2',
        'overtime_rate' => 'decimal:2',
        'overtime_salary' => 'decimal:2',
        'bonus' => 'decimal:2',
        'deduction' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'advance_payment' => 'decimal:2',
        'final_salary' => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // دسترسی برای نام ماه شمسی
    public function getMonthNameAttribute()
    {
        return getPersianMonthName($this->month);
    }

    // دسترسی برای تاریخ شمسی کامل
    public function getPersianDateAttribute()
    {
        return $this->monthName . ' ' . $this->year;
    }

    // محاسبه مانده پرداخت نشده
    public function getRemainingAmountAttribute()
    {
        $paid = $this->payments->sum('amount');
        return $this->final_salary - $paid;
    }

    // بررسی آیا کامل پرداخت شده
    public function getIsFullyPaidAttribute()
    {
        return $this->remaining_amount <= 0;
    }

    // تاریخ ایجاد به شمسی
    public function getPersianCreatedAtAttribute()
    {
        return Verta::instance($this->created_at)->format('Y/m/d H:i');
    }


}
