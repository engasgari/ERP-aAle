<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('پروژه ها') }}
        </h2>
    </x-slot>
    <div class="py-12">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">لیست انبارها</h2>
            <a href="{{ route('warehouses.create') }}"
               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded transition duration-200">
                انبار جدید
            </a>
        </div>

        <form method="GET" action="{{ route('warehouses.index') }}" class="erp-filter-panel">
            <div class="erp-filter-row erp-filter-row-3">
                <label class="erp-filter-field">
                    نام انبار
                    <input name="name" value="{{ request('name') }}" placeholder="نام یا توضیح">
                </label>

                <label class="erp-filter-field">
                    وضعیت
                    <select name="status">
                        <option value="">همه</option>
                        <option value="active" @selected(request('status') === 'active')>فعال</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>غیرفعال</option>
                    </select>
                </label>

                <x-filter-actions :reset-route="route('warehouses.index')" />
            </div>
        </form>

        @if($warehouses->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full border-collapse border border-gray-300">
                    <thead class="bg-gray-200">
                    <tr>
                        <th class="border border-gray-300 p-3">نام انبار</th>
                        <th class="border border-gray-300 p-3">تاریخ ایحاد</th>
                        <th class="border border-gray-300 p-3">وضعیت</th>
                        <th class="border border-gray-300 p-3">شرح</th>
                        <th class="border border-gray-300 p-3">عملیات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($warehouses as $warehouse)
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-300 p-3">
                                <div class="font-semibold">{{ $warehouse->name }}</div>
                                <div class="text-sm text-gray-600 mt-1">
                                    {{ $warehouse->description ?: 'بدون توضیحات' }}
                                </div>
                            </td>
                            <td class="border border-gray-300 p-3">
                                {{ $warehouse->created_at ? verta($warehouse->created_at)->format('Y/m/d') : 'تعیین نشده' }}
                            </td>
                            <td class="border border-gray-300 p-3">
                                {{ $warehouse->is_active ? 'فعال'  : 'غیرفعال' }}
                            </td>
                            <td class="border border-gray-300 p-3">
                                {{ $warehouse->description }}
                            </td>

                            {{-- و در بخش عملیات --}}

                            <td class="border border-gray-300 p-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('warehouses.edit', $warehouse) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm transition duration-200">
                                        ویرایش
                                    </a>
                                    <div class="flex gap-2">
                                        <a href="{{ route('warehouses.show', $warehouse) }}"
                                           class="bg-purple-500 hover:bg-purple-600 text-white px-3 py-1 rounded text-sm transition duration-200">
                                            گزارش کارکردانبار
                                        </a>
                                        {{-- بقیه دکمه‌ها --}}
                                    </div>
                                    <form action="{{ route('warehouses.destroy', $warehouse) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm transition duration-200"
                                                onclick="return confirm('آیا از حذف این انبار مطمئن هستید؟')">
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
                {{ $warehouses->links() }}
            </div>
        @else
            <div class="text-center py-8">
                <p class="text-gray-500 text-lg">هنوز پروژه‌ای ایجاد نکرده‌اید.</p>
                <a href="{{ route('warehouses.create') }}"
                   class="mt-4 inline-block bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded transition duration-200">
                    ایجاد اولین پروژه
                </a>
            </div>
        @endif
    </div>
    </div>
</x-app-layout>
