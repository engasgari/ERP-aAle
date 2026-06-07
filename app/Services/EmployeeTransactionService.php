<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\EmployeeTransaction;
use App\Models\Salary;
use App\Models\Payment;
use Carbon\Carbon;

class EmployeeTransactionService
{
    // ثبت تراکنش برای محاسبه حقوق
    public static function createSalaryTransaction(Salary $salary)
    {
        EmployeeTransaction::create([
            'employee_id' => $salary->employee_id,
            'type' => 'credit', // حقوق بستانکار هست
            'amount' => $salary->net_salary,
            'transaction_date' => Carbon::today()->toDateString(),
            'description' => 'حقوق ' . getPersianMonthName($salary->month) . ' ' . $salary->year,
            'reference_type' => 'salary',
            'reference_id' => $salary->id,
        ]);
    }

    // ثبت تراکنش برای پرداخت
    public static function createPaymentTransaction(Payment $payment)
    {
        EmployeeTransaction::create([
            'employee_id' => $payment->employee_id,
            'type' => 'debit', // پرداخت بدهکار هست
            'amount' => $payment->amount,
            'transaction_date' => $payment->payment_date,
            'description' => 'پرداخت ' . ($payment->payment_method == 'cash' ? 'نقدی' :
                    ($payment->payment_method == 'bank' ? 'حساب بانکی' : 'کارت')),
            'reference_type' => 'payment',
            'reference_id' => $payment->id,
        ]);
    }

    // ثبت تراکنش برای پیش پرداخت
    public static function createAdvanceTransaction(Salary $salary)
    {
        if ($salary->advance_payment > 0) {
            EmployeeTransaction::create([
                'employee_id' => $salary->employee_id,
                'type' => 'debit',
                'amount' => $salary->advance_payment,
                'transaction_date' => Carbon::today()->toDateString(),
                'description' => 'پیش پرداخت حقوق ' . getPersianMonthName($salary->month) . ' ' . $salary->year,
                'reference_type' => 'advance',
                'reference_id' => $salary->id,
            ]);
        }
    }

    // ثبت تراکنش برای پاداش
    public static function createBonusTransaction(Salary $salary)
    {
        if ($salary->bonus > 0) {
            EmployeeTransaction::create([
                'employee_id' => $salary->employee_id,
                'type' => 'credit',
                'amount' => $salary->bonus,
                'transaction_date' => Carbon::today()->toDateString(),
                'description' => 'پاداش ' . getPersianMonthName($salary->month) . ' ' . $salary->year,
                'reference_type' => 'bonus',
                'reference_id' => $salary->id,
            ]);
        }
    }

    // ثبت تراکنش برای کسورات
    public static function createDeductionTransaction(Salary $salary)
    {
        if ($salary->deduction > 0) {
            EmployeeTransaction::create([
                'employee_id' => $salary->employee_id,
                'type' => 'debit',
                'amount' => $salary->deduction,
                'transaction_date' => Carbon::today()->toDateString(),
                'description' => 'کسورات ' . getPersianMonthName($salary->month) . ' ' . $salary->year,
                'reference_type' => 'deduction',
                'reference_id' => $salary->id,
            ]);
        }
    }

    // محاسبه مانده حساب یک پرسنل
    public static function calculateBalance($employeeId)
    {
        $credit = EmployeeTransaction::where('employee_id', $employeeId)
            ->where('type', 'credit')
            ->sum('amount');

        $debit = EmployeeTransaction::where('employee_id', $employeeId)
            ->where('type', 'debit')
            ->sum('amount');

        return $credit - $debit;
    }
}
