@extends('management-reports.print.layout')

@section('content')
    @if($isLimited)
        <div class="print-note">
            {{ number_format($totalMatches) }} رکورد پیدا شد؛ فقط 500 رکورد اول نمایش داده می‌شود.
        </div>
    @endif

    <section class="summary-grid">
        <div class="summary-card">
            <div class="summary-label">ورود</div>
            <div class="summary-value">{{ number_format($summary['quantity_in']) }}</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">خروج</div>
            <div class="summary-value">{{ number_format($summary['quantity_out']) }}</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">مانده</div>
            <div class="summary-value">{{ number_format($summary['balance_quantity']) }}</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">مانده ریالی</div>
            <div class="summary-value">{{ number_format($summary['balance_value']) }}</div>
        </div>
    </section>

    <table>
        <thead>
        <tr>
            <th>تاریخ</th>
            <th>انبار</th>
            <th>کالا</th>
            <th>دسته</th>
            <th>پروژه</th>
            <th>ورود</th>
            <th>خروج</th>
            <th>مانده</th>
            <th>مانده ریالی</th>
            <th>مرجع</th>
        </tr>
        </thead>
        <tbody>
        @forelse($rows as $row)
            @php($transaction = $row['transaction'])
            <tr>
                <td>{{ verta($transaction->transaction_date)->format('Y/m/d') }}</td>
                <td>{{ $transaction->warehouse?->name }}</td>
                <td class="font-bold">{{ $transaction->item_name }}</td>
                <td>{{ $transaction->category }}</td>
                <td>{{ $transaction->project?->name ?: '-' }}</td>
                <td>{{ $row['quantity_in'] ? number_format($row['quantity_in']) : '-' }}</td>
                <td>{{ $row['quantity_out'] ? number_format($row['quantity_out']) : '-' }}</td>
                <td class="font-bold">{{ number_format($row['balance_quantity']) }}</td>
                <td class="font-bold">{{ number_format($row['balance_value']) }}</td>
                <td>{{ $transaction->reference_number ?: '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="10" style="text-align: center;">رکوردی یافت نشد.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
