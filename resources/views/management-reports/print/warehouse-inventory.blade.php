@extends('management-reports.print.layout')

@section('content')
    @if($isLimited)
        <div class="print-note">
            {{ number_format($totalMatches) }} ردیف پیدا شد؛ فقط 1000 ردیف اول نمایش داده می‌شود.
        </div>
    @endif

    <section class="summary-grid cols-3">
        <div class="summary-card">
            <div class="summary-label">تعداد اقلام</div>
            <div class="summary-value">{{ number_format($summary['items_count']) }}</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">مانده تعدادی</div>
            <div class="summary-value">{{ number_format($summary['balance_quantity']) }}</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">ارزش مانده</div>
            <div class="summary-value">{{ number_format($summary['balance_value']) }} تومان</div>
        </div>
    </section>

    <table>
        <thead>
        <tr>
            <th>انبار</th>
            <th>کالا</th>
            <th>دسته</th>
            <th>پروژه</th>
            <th>ورود</th>
            <th>خروج</th>
            <th>موجودی</th>
            <th>میانگین قیمت</th>
            <th>ارزش موجودی</th>
        </tr>
        </thead>
        <tbody>
        @forelse($rows as $row)
            <tr>
                <td>{{ $row['warehouse']?->name }}</td>
                <td class="font-bold">{{ $row['item_name'] }}</td>
                <td>{{ $row['category'] }}</td>
                <td>{{ $row['project']?->name ?: '-' }}</td>
                <td>{{ number_format($row['quantity_in']) }}</td>
                <td>{{ number_format($row['quantity_out']) }}</td>
                <td class="font-bold">{{ number_format($row['balance_quantity']) }}</td>
                <td>{{ number_format($row['average_price']) }}</td>
                <td class="font-bold">{{ number_format($row['balance_value']) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9" style="text-align: center;">رکوردی یافت نشد.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
