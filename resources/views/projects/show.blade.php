<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">جزئیات پروژه</h2>
    </x-slot>

    <div class="py-12">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-2xl font-bold">{{ $project->name }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $project->description ?: 'بدون توضیحات' }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('projects.edit', $project) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">ویرایش</a>
                    <a href="{{ route('projects.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">بازگشت</a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4"><div class="text-sm text-blue-700">درآمد</div><div class="text-2xl font-bold text-blue-800">{{ number_format($project->total_income) }}</div></div>
                <div class="bg-red-50 border border-red-200 rounded-lg p-4"><div class="text-sm text-red-700">هزینه</div><div class="text-2xl font-bold text-red-800">{{ number_format($project->total_expense) }}</div></div>
                <div class="bg-green-50 border border-green-200 rounded-lg p-4"><div class="text-sm text-green-700">ساعت کار</div><div class="text-2xl font-bold text-green-800">{{ number_format($project->total_work_hours, 1) }}</div></div>
                <div class="bg-slate-50 border border-slate-200 rounded-lg p-4"><div class="text-sm text-slate-700">وضعیت</div><div class="text-2xl font-bold text-slate-800">{{ $project->date_status }}</div></div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse border border-gray-300">
                    <tbody>
                        <tr><th class="border border-gray-300 p-3">شروع</th><td class="border border-gray-300 p-3">{{ $project->start_date ? verta($project->start_date)->format('Y/m/d') : '-' }}</td></tr>
                        <tr><th class="border border-gray-300 p-3">پایان</th><td class="border border-gray-300 p-3">{{ $project->end_date ? verta($project->end_date)->format('Y/m/d') : '-' }}</td></tr>
                        <tr><th class="border border-gray-300 p-3">تراکنش مالی</th><td class="border border-gray-300 p-3">{{ $project->financialTransactions->count() }}</td></tr>
                        <tr><th class="border border-gray-300 p-3">کارکرد</th><td class="border border-gray-300 p-3">{{ $project->workLogs->count() }}</td></tr>
                        <tr><th class="border border-gray-300 p-3">تراکنش انبار</th><td class="border border-gray-300 p-3">{{ $project->warehouseTransactions->count() }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
