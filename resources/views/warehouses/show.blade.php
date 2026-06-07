<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('پروژه ها') }}
        </h2>
    </x-slot>
    <div class="py-12">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold">جزئیات انبار</h2>
                <h3 class="text-xl text-gray-700 mt-2">{{ $warehouse->name }}</h3>
            </div>
            <div class="flex gap-4">
                <a href="{{ route('warehouse-transactions.create') }}?warehouse_id={{ $warehouse->id }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded transition duration-200">
                    تراکنش جدید
                </a>
                <a href="{{ route('warehouses.edit', $warehouse) }}"
                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded transition duration-200">
                    ویرایش انبار
                </a>
                <a href="{{ route('warehouses.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded transition duration-200">
                    بازگشت به لیست
                </a>
            </div>
        </div>

        <!-- اطلاعات انبار -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                <h3 class="font-semibold mb-3">اطلاعات انبار</h3>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">نام:</span>
                        <span class="font-semibold">{{ $warehouse->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">وضعیت:</span>
                        <span class="px-2 py-1 rounded text-xs {{ $warehouse->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $warehouse->is_active ? 'فعال' : 'غیرفعال' }}
                    </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">تاریخ ایجاد:</span>
                        <span class="font-semibold">{{ verta($warehouse->created_at)->format('Y/m/d') }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="font-semibold mb-3">آمار انبار</h3>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">تعداد کالاهای موجود:</span>
                        <span class="font-semibold">{{ count($warehouse->available_items) }} کالا</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">تعداد تراکنش‌ها:</span>
                        <span class="font-semibold">{{ $warehouse->transactions->count() }} تراکنش</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">ارزش کل موجودی:</span>
                        <span class="font-semibold text-green-600">
                        @php
                            $totalValue = 0;
                            foreach($warehouse->available_items as $item) {
                                $totalValue += $item['total_value'];
                            }
                        @endphp
                            {{ number_format($totalValue) }} تومان
                    </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- موجودی کالاها -->
        <div class="bg-white border border-gray-200 rounded-lg p-4 mb-6">
            <h3 class="font-semibold mb-4">موجودی کالاها</h3>

            @if(count($warehouse->available_items) > 0)
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300">
                        <thead class="bg-gray-200">
                        <tr>
                            <th class="border border-gray-300 p-3">نام کالا</th>
                            <th class="border border-gray-300 p-3">دسته‌بندی</th>
                            <th class="border border-gray-300 p-3">موجودی</th>
                            <th class="border border-gray-300 p-3">قیمت متوسط</th>
                            <th class="border border-gray-300 p-3">ارزش کل</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($warehouse->available_items as $itemName => $itemData)
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-3 font-semibold">{{ $itemName }}</td>
                                <td class="border border-gray-300 p-3">
                                    {{ $warehouse->transactions->where('item_name', $itemName)->first()->category ?? '-' }}
                                </td>
                                <td class="border border-gray-300 p-3">{{ number_format($itemData['quantity']) }}</td>
                                <td class="border border-gray-300 p-3">{{ number_format($itemData['average_price']) }} تومان</td>
                                <td class="border border-gray-300 p-3 font-semibold text-green-600">
                                    {{ number_format($itemData['total_value']) }} تومان
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center py-4">هیچ کالایی در انبار موجود نیست</p>
            @endif
        </div>

        <!-- آخرین تراکنش‌ها -->
        <div class="bg-white border border-gray-200 rounded-lg p-4">
            <h3 class="font-semibold mb-4">آخرین تراکنش‌ها</h3>

            @if($warehouse->transactions->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300">
                        <thead class="bg-gray-200">
                        <tr>
                            <th class="border border-gray-300 p-3">تاریخ</th>
                            <th class="border border-gray-300 p-3">نوع</th>
                            <th class="border border-gray-300 p-3">کالا</th>
                            <th class="border border-gray-300 p-3">تعداد</th>
                            <th class="border border-gray-300 p-3">مبلغ</th>
                            <th class="border border-gray-300 p-3">پروژه</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($warehouse->transactions->take(10) as $transaction)
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-3">
                                    {{ verta($transaction->transaction_date)->format('Y/m/d') }}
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
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                @if($warehouse->transactions->count() > 10)
                    <div class="mt-4 text-center">
                        <a href="{{ route('warehouse-transactions.index') }}?warehouse_id={{ $warehouse->id }}"
                           class="text-blue-600 hover:underline">
                            مشاهده تمام تراکنش‌ها
                        </a>
                    </div>
                @endif
            @else
                <p class="text-gray-500 text-center py-4">هیچ تراکنشی برای این انبار ثبت نشده است</p>
            @endif
        </div>
    </div>
    </div>
</x-app-layout>
