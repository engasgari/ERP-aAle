<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('انبار ها') }}
        </h2>
    </x-slot>
    <div class="py-12">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">تراکنش‌های انبار</h2>
            <div class="flex gap-4">
                <a href="{{ route('warehouse-transactions.create') }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded transition duration-200">
                    تراکنش جدید
                </a>
                <a href="{{ route('warehouses.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded transition duration-200">
                    مدیریت انبارها
                </a>
            </div>
        </div>

        <!-- خلاصه -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="text-green-600 text-sm">کل ورودی‌ها</div>
                <div class="text-2xl font-bold text-green-700">{{ number_format($summary['total_in']) }} تومان</div>
            </div>
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="text-red-600 text-sm">کل خروجی‌ها</div>
                <div class="text-2xl font-bold text-red-700">{{ number_format($summary['total_out']) }} تومان</div>
            </div>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="text-blue-600 text-sm">تعداد تراکنش‌ها</div>
                <div class="text-2xl font-bold text-blue-700">{{ $summary['total_transactions'] }}</div>
            </div>
        </div>

        <form method="GET" action="{{ route('warehouse-transactions.index') }}" class="erp-filter-panel">
            <div class="erp-filter-row erp-filter-row-5">
                <label class="erp-filter-field">
                    انبار
                    <select name="warehouse_id">
                        <option value="">همه</option>
                        @foreach($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}" @selected(request('warehouse_id') == $warehouse->id)>
                                {{ $warehouse->name }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label class="erp-filter-field">
                    کالا
                    <input name="item_name" value="{{ request('item_name') }}" placeholder="نام کالا">
                </label>

                <label class="erp-filter-field">
                    دسته
                    <input name="category" value="{{ request('category') }}" list="warehouse-transaction-categories" placeholder="دسته">
                </label>
                <datalist id="warehouse-transaction-categories">
                    @foreach($categories as $category)
                        <option value="{{ $category }}"></option>
                    @endforeach
                </datalist>

                <label class="erp-filter-field">
                    پروژه
                    <select name="project_id">
                        <option value="">همه</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" @selected(request('project_id') == $project->id)>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label class="erp-filter-field">
                    نوع
                    <select name="type">
                        <option value="">همه</option>
                        <option value="in" @selected(request('type') === 'in')>ورود</option>
                        <option value="out" @selected(request('type') === 'out')>خروج</option>
                    </select>
                </label>
            </div>

            <div class="erp-filter-row erp-filter-row-5">
                <label class="erp-filter-field">
                    از تاریخ
                    <input name="start_date" value="{{ request('start_date') ? jalaliDateInputValue(request('start_date')) : '' }}" inputmode="numeric" dir="ltr" placeholder="1403/01/01">
                </label>

                <label class="erp-filter-field">
                    تا تاریخ
                    <input name="end_date" value="{{ request('end_date') ? jalaliDateInputValue(request('end_date')) : '' }}" inputmode="numeric" dir="ltr" placeholder="1403/12/29">
                </label>

                <label class="erp-filter-field">
                    مرجع
                    <input name="reference_number" value="{{ request('reference_number') }}" placeholder="شماره مرجع">
                </label>

                <label class="erp-filter-field">
                    توضیحات
                    <input name="description" value="{{ request('description') }}" placeholder="جستجو">
                </label>

                <x-filter-actions :reset-route="route('warehouse-transactions.index')" />
            </div>
        </form>

        @foreach(array_filter($dateErrors ?? []) as $error)
            <div class="erp-filter-error">{{ $error }}</div>
        @endforeach

        @if($transactions->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full border-collapse border border-gray-300">
                    <thead class="bg-gray-200">
                    <tr>
                        <th class="border border-gray-300 p-3">تاریخ</th>
                        <th class="border border-gray-300 p-3">انبار</th>
                        <th class="border border-gray-300 p-3">نوع</th>
                        <th class="border border-gray-300 p-3">کالا</th>
                        <th class="border border-gray-300 p-3">تعداد</th>
                        <th class="border border-gray-300 p-3">قیمت واحد</th>
                        <th class="border border-gray-300 p-3">مبلغ کل</th>
                        <th class="border border-gray-300 p-3">پروژه</th>
                        <th class="border border-gray-300 p-3">عملیات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($transactions as $transaction)
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-300 p-3">
                                {{ verta($transaction->transaction_date)->format('Y/m/d') }}
                            </td>
                            <td class="border border-gray-300 p-3">
                                <a href="{{ route('warehouses.show', $transaction->warehouse_id) }}"
                                   class="text-blue-600 hover:underline">
                                    {{ $transaction->warehouse->name }}
                                </a>
                            </td>
                            <td class="border border-gray-300 p-3">
                            <span class="{{ $transaction->type_color }} font-semibold">
                                {{ $transaction->type_icon }} {{ $transaction->type_label }}
                            </span>
                            </td>
                            <td class="border border-gray-300 p-3">
                                <div class="font-semibold">{{ $transaction->item_name }}</div>
                                <div class="text-sm text-gray-600">{{ $transaction->category }}</div>
                            </td>
                            <td class="border border-gray-300 p-3">
                                {{ number_format($transaction->quantity) }}
                            </td>
                            <td class="border border-gray-300 p-3">
                                {{ $transaction->unit_price_irr }}
                            </td>
                            <td class="border border-gray-300 p-3 font-semibold {{ $transaction->type_color }}">
                                {{ $transaction->formatted_total_amount }}
                            </td>
                            <td class="border border-gray-300 p-3">
                                @if($transaction->project)
                                    <a href="{{ route('financial-transactions.project-report', $transaction->project_id) }}"
                                       class="text-blue-600 hover:underline">
                                        {{ $transaction->project->name }}
                                    </a>
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </td>
                            <td class="border border-gray-300 p-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('warehouse-transactions.show', $transaction) }}"
                                       class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm transition duration-200">
                                        جزئیات
                                    </a>
                                    <a href="{{ route('warehouse-transactions.edit', $transaction) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm transition duration-200">
                                        ویرایش
                                    </a>
                                    <form action="{{ route('warehouse-transactions.destroy', $transaction) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm transition duration-200"
                                                onclick="return confirm('آیا از حذف این تراکنش مطمئن هستید؟')">
                                            حذف
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $transactions->links() }}
            </div>
        @else
            <div class="text-center py-8">
                <p class="text-gray-500 text-lg">هنوز تراکنش انبار ثبت نکرده‌اید.</p>
                <a href="{{ route('warehouse-transactions.create') }}"
                   class="mt-4 inline-block bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded transition duration-200">
                    ثبت اولین تراکنش
                </a>
            </div>
        @endif
    </div>
    </div>
</x-app-layout>
