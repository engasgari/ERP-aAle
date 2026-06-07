<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'project_id',
        'work_date',
        'start_time',
        'end_time',
        'hours',
        'description',
        'hourly_rate',
        'total_amount'
    ];

    protected $casts = [
        'work_date' => 'date',
        'hours' => 'decimal:2',
        'hourly_rate' => 'decimal:2',
        'total_amount' => 'decimal:2'
    ];

    // رابطه با پرسنل
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    // رابطه با پروژه
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    // محاسبه ساعت کار به صورت صحیح (حل مشکل ساعت منفی)
    public function calculateHours()
    {
        $start = \Carbon\Carbon::parse($this->start_time);
        $end = \Carbon\Carbon::parse($this->end_time);

        // اگر ساعت پایان قبل از ساعت شروع باشد، یعنی کار به روز بعد کشیده شده
        if ($end->lt($start)) {
            $end->addDay(); // اضافه کردن یک روز به ساعت پایان
        }

        return $end->diffInMinutes($start) / 60;
    }

    // محاسبه مبلغ کل
    public function calculateTotalAmount()
    {
        return $this->hours * $this->hourly_rate;
    }

    // فرمت ساعت شروع و پایان
    public function getTimeRangeAttribute()
    {
        return $this->start_time . ' - ' . $this->end_time;
    }

    // فرمت مبلغ
    public function getFormattedTotalAmountAttribute()
    {
        return number_format($this->total_amount) . ' تومان';
    }

    // فرمت نرخ ساعتی
    public function getFormattedHourlyRateAttribute()
    {
        return number_format($this->hourly_rate) . ' تومان';
    }
}
