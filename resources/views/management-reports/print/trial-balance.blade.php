@extends('management-reports.print.layout')

@section('content')
    <section class="summary-grid">
        <div class="summary-card">
            <div class="summary-label">درآمد ثبت شده</div>
            <div class="summary-value">{{ number_format($summary['income']) }} تومان</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">هزینه‌های مالی</div>
            <div class="summary-value">{{ number_format($summary['financial_expense']) }} تومان</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">حقوق و دستمزد</div>
            <div class="summary-value">{{ number_format($summary['salary_expense']) }} تومان</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">سود/زیان مدیریتی</div>
            <div class="summary-value">{{ number_format($summary['net_profit']) }} تومان</div>
        </div>
    </section>

    <div class="print-note">
        وضعیت تراز: <strong>{{ $summary['is_balanced'] ? 'متعادل' : 'نامتعادل' }}</strong>
    </div>

    <table>
        <thead>
        <tr>
            <th>کد حساب</th>
            <th>شرح حساب</th>
            <th>بدهکار</th>
            <th>بستانکار</th>
        </tr>
        </thead>
        <tbody>
        @forelse($rows as $row)
            <tr>
                <td>{{ $row['code'] }}</td>
                <td class="font-bold">{{ $row['title'] }}</td>
                <td class="text-left" dir="ltr">{{ $row['debit'] ? number_format($row['debit']) : '-' }}</td>
                <td class="text-left" dir="ltr">{{ $row['credit'] ? number_format($row['credit']) : '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" style="text-align: center;">هنوز داده مالی برای گزارش وجود ندارد.</td>
            </tr>
        @endforelse
        </tbody>
        <tfoot>
        <tr>
            <td colspan="2">جمع کل</td>
            <td class="text-left" dir="ltr">{{ number_format($totals['debit']) }}</td>
            <td class="text-left" dir="ltr">{{ number_format($totals['credit']) }}</td>
        </tr>
        </tfoot>
    </table>
@endsection
