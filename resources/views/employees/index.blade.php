<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('پرسنل') }}
        </h2>
    </x-slot>
    <div class="py-12">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">لیست پرسنل</h2>
            <a href="{{ route('employees.create') }}"
               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded transition duration-200">
                پرسنل جدید
            </a>
        </div>

        <form method="GET" action="{{ route('employees.index') }}" class="erp-filter-panel">
            <div class="erp-filter-row erp-filter-row-4">
                <label class="erp-filter-field">
                    ID
                    <input name="employee_id" value="{{ request('employee_id') }}" inputmode="numeric" dir="ltr" placeholder="شناسه">
                </label>

                <label class="erp-filter-field">
                    نام یا ایمیل
                    <input name="name" value="{{ request('name') }}" placeholder="نام، نام خانوادگی، ایمیل">
                </label>

                <label class="erp-filter-field">
                    کد ملی
                    <input name="national_code" value="{{ request('national_code') }}" inputmode="numeric" dir="ltr" placeholder="کد ملی">
                </label>

                <label class="erp-filter-field">
                    سمت
                    <input name="position" value="{{ request('position') }}" placeholder="سمت">
                </label>
            </div>

            <div class="erp-filter-row erp-filter-row-4">
                <label class="erp-filter-field">
                    تلفن
                    <input name="phone" value="{{ request('phone') }}" inputmode="tel" dir="ltr" placeholder="شماره تماس">
                </label>

                <label class="erp-filter-field">
                    وضعیت
                    <select name="status">
                        <option value="">همه</option>
                        <option value="active" @selected(request('status') === 'active')>فعال</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>غیرفعال</option>
                        <option value="ended" @selected(request('status') === 'ended')>پایان همکاری</option>
                    </select>
                </label>

                <label class="erp-filter-field">
                    از تاریخ شروع
                    <input name="start_date" value="{{ request('start_date') ? jalaliDateInputValue(request('start_date')) : '' }}" inputmode="numeric" dir="ltr" placeholder="1403/01/01">
                </label>

                <x-filter-actions :reset-route="route('employees.index')" />
            </div>
        </form>

        @foreach(array_filter($dateErrors ?? []) as $error)
            <div class="erp-filter-error">{{ $error }}</div>
        @endforeach

        @if($employees->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full border-collapse border border-gray-300">
                    <thead class="bg-gray-200">
                    <tr>
                        <th class="border border-gray-300 p-3">ID</th>
                        <th class="border border-gray-300 p-3">نام و نام خانوادگی</th>
                        <th class="border border-gray-300 p-3">کد ملی</th>
                        <th class="border border-gray-300 p-3">سمت</th>
                        <th class="border border-gray-300 p-3">تلفن</th>
                        <th class="border border-gray-300 p-3">تاریخ شروع</th>
                        <th class="border border-gray-300 p-3">مدت همکاری</th>
                        <th class="border border-gray-300 p-3">وضعیت</th>
                        <th class="border border-gray-300 p-3">عملیات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($employees as $employee)
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-300 p-3 font-semibold">
                                {{ $employee->id }}
                            </td>
                            <td class="border border-gray-300 p-3">
                                <div class="font-semibold">{{ $employee->full_name }}</div>
                                <div class="text-sm text-gray-600">{{ $employee->email }}</div>
                            </td>
                            <td class="border border-gray-300 p-3">
                                {{ $employee->national_code ?: '-' }}
                            </td>
                            <td class="border border-gray-300 p-3">
                                {{ $employee->position }}
                            </td>
                            <td class="border border-gray-300 p-3">
                                {{ $employee->phone ?: '-' }}
                            </td>
                            <td class="border border-gray-300 p-3">
                                {{ verta($employee->start_date)->format('Y/m/d') }}
                            </td>
                            <td class="border border-gray-300 p-3">
                                {{ $employee->employment_duration }}
                            </td>
                            <td class="border border-gray-300 p-3">
                            <span class="px-2 py-1 rounded text-xs {{ $employee->status_color }}">
                                {{ $employee->employment_status }}
                            </span>
                            </td>
                            <td class="border border-gray-300 p-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('employees.show', $employee) }}"
                                       class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm transition duration-200">
                                        جزئیات
                                    </a>
                                    <a href="{{ route('employees.edit', $employee) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm transition duration-200">
                                        ویرایش
                                    </a>
                                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm transition duration-200"
                                                onclick="return confirm('آیا از حذف این پرسنل مطمئن هستید؟')">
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
                {{ $employees->links() }}
            </div>
        @else
            <div class="text-center py-8">
                <p class="text-gray-500 text-lg">هنوز پرسنلی اضافه نکرده‌اید.</p>
                <a href="{{ route('employees.create') }}"
                   class="mt-4 inline-block bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded transition duration-200">
                    افزودن اولین پرسنل
                </a>
            </div>
        @endif
    </div>
    </div>
</x-app-layout>
