<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">پروژه‌ها</h2>
    </x-slot>

    <div class="py-12">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold">لیست پروژه‌ها</h2>
                <a href="{{ route('projects.create') }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded transition duration-200">
                    پروژه جدید
                </a>
            </div>

            <form method="GET" action="{{ route('projects.index') }}" class="erp-filter-panel">
                <div class="erp-filter-row erp-filter-row-4">
                    <label class="erp-filter-field">
                        نام پروژه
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

                    <label class="erp-filter-field">
                        از تاریخ شروع
                        <input name="start_date" value="{{ request('start_date') ? jalaliDateInputValue(request('start_date')) : '' }}" inputmode="numeric" dir="ltr" placeholder="1403/01/01">
                    </label>

                    <label class="erp-filter-field">
                        تا تاریخ پایان
                        <input name="end_date" value="{{ request('end_date') ? jalaliDateInputValue(request('end_date')) : '' }}" inputmode="numeric" dir="ltr" placeholder="1403/12/29">
                    </label>
                </div>

                <div class="erp-filter-row erp-filter-row-4">
                    <x-filter-actions :reset-route="route('projects.index')" class="erp-filter-actions-full" />
                </div>
            </form>

            @foreach(array_filter($dateErrors ?? []) as $error)
                <div class="erp-filter-error">{{ $error }}</div>
            @endforeach

            @if($projects->count() > 0)
                <div class="overflow-x-auto">
                    <table class="erp-compact-table w-full border-collapse border border-gray-300">
                        <thead class="bg-gray-200">
                        <tr>
                            <th class="border border-gray-300 p-1.5">نام پروژه</th>
                            <th class="border border-gray-300 p-1.5">تاریخ شروع</th>
                            <th class="border border-gray-300 p-1.5">تاریخ پایان</th>
                            <th class="border border-gray-300 p-1.5">مدت</th>
                            <th class="border border-gray-300 p-1.5">وضعیت</th>
                            <th class="border border-gray-300 p-1.5">سود</th>
                            <th class="border border-gray-300 p-1.5">عملیات</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($projects as $project)
                            @php($profit = $project->gross_profit)
                            <tr class="hover:bg-gray-50 text-sm">
                                <td class="border border-gray-300 p-1.5">
                                    <div class="font-semibold">{{ $project->name }}</div>
                                </td>
                                <td class="border border-gray-300 p-1.5 whitespace-nowrap">
                                    {{ $project->start_date ? verta($project->start_date)->format('Y/m/d') : 'تعیین نشده' }}
                                </td>
                                <td class="border border-gray-300 p-1.5 whitespace-nowrap">
                                    {{ $project->end_date ? verta($project->end_date)->format('Y/m/d') : 'تعیین نشده' }}
                                </td>
                                <td class="border border-gray-300 p-1.5 whitespace-nowrap">
                                    {{ $project->duration }}
                                </td>
                                <td class="border border-gray-300 p-1.5">
                                    <span class="px-2 py-0.5 rounded text-xs {{ $project->date_status_color }}">
                                        {{ $project->date_status }}
                                    </span>
                                </td>
                                <td class="border border-gray-300 p-1.5 whitespace-nowrap">
                                    <div class="font-bold {{ $profit >= 0 ? 'text-emerald-700' : 'text-red-700' }}">
                                        {{ number_format($profit) }} تومان
                                    </div>
                                </td>
                                <td class="border border-gray-300 p-1.5">
                                    <div class="flex gap-1 flex-wrap">
                                        <a href="{{ route('projects.show', $project) }}"
                                           class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded text-xs transition duration-200">
                                            جزئیات
                                        </a>
                                        <a href="{{ route('projects.edit', $project) }}"
                                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded text-xs transition duration-200">
                                            ویرایش
                                        </a>
                                        <a href="{{ route('financial-transactions.project-report', $project) }}"
                                           class="bg-purple-500 hover:bg-purple-600 text-white px-2 py-1 rounded text-xs transition duration-200">
                                            مالی
                                        </a>
                                        <form action="{{ route('projects.destroy', $project) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs transition duration-200"
                                                    onclick="return confirm('آیا از حذف این پروژه مطمئن هستید؟')">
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
                    {{ $projects->links() }}
                </div>
            @else
                <div class="text-center py-8">
                    <p class="text-gray-500 text-lg">هنوز پروژه‌ای ایجاد نکرده‌اید.</p>
                    <a href="{{ route('projects.create') }}"
                       class="mt-4 inline-block bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded transition duration-200">
                        ایجاد اولین پروژه
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
