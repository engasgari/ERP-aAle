<header class="print-header">
    <img class="print-logo" src="{{ asset('logo-aale.png') }}" alt="{{ config('app.name', 'ERP') }}">
    <div>
        <h1 class="company-name">{{ config('app.name', 'ERP') }}</h1>
        <p class="report-title">{{ $reportTitle }}</p>
    </div>
    <div class="report-meta">
        <div>تاریخ گزارش: <strong>{{ todayJalaliDate() }}</strong></div>
        <div>نام گزارش: <strong>{{ $reportTitle }}</strong></div>
    </div>
</header>
