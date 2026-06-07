<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">ورود کارکرد از دستگاه تردد</h2>
    </x-slot>

    <div class="py-12">
        <div class="bg-white rounded-lg shadow-md p-6 max-w-3xl mx-auto">
            <div class="mb-6 flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-2xl font-bold">Import Attendance</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        خروجی دستگاه تردد را به صورت CSV آپلود کنید. سیستم برای هر نفر و هر روز، اولین تردد را شروع و آخرین تردد را پایان کار در نظر می‌گیرد.
                    </p>
                </div>
                <a href="{{ route('work-logs.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                    بازگشت
                </a>
            </div>

            @if(session('success'))
                <div class="mb-4 rounded-lg bg-green-50 p-4 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 rounded-lg bg-red-50 p-4 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 p-4 text-sm text-red-800">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('worklog.import') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div>
                    <label for="file" class="block text-sm font-semibold text-slate-700 mb-2">فایل CSV دستگاه تردد</label>
                    <input type="file" id="file" name="file" accept=".csv,.txt" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <p class="mt-2 text-xs text-slate-500">
                        هدر پیشنهادی فایل: user_id, user_name, jalali_datetime, gregorian_datetime
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded">
                        آپلود و ورود
                    </button>
                    <a href="{{ route('worklog.template') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded text-center">
                        فایل نمونه
                    </a>
                    <a href="{{ route('worklog.export') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded text-center">
                        خروجی کارکردها
                    </a>
                </div>
            </form>

            <div class="mt-6 rounded-lg bg-gray-50 p-4 text-sm text-slate-700">
                <h3 class="mb-2 font-bold">رفتار import</h3>
                <ul class="list-disc space-y-2 pr-5">
                    <li>پرسنل با شناسه کاربر، کد ملی یا نام کامل پیدا می‌شود.</li>
                    <li>پروژه همه رکوردها به صورت پیش‌فرض «اداری-داخل سازمانی» ثبت می‌شود.</li>
                    <li>نرخ ساعتی از اطلاعات پرسنل خوانده می‌شود و مبلغ کل در دیتابیس ذخیره می‌شود.</li>
                    <li>بعد از ورود، می‌توانید از لیست کارکرد پروژه هر رکورد را ویرایش کنید.</li>
                </ul>
            </div>

            <div class="mt-6 rounded-lg bg-gray-50 p-4 text-sm text-slate-700">
                <h3 class="mb-2 font-bold">ستون‌های خروجی دستگاه</h3>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                        <tr>
                            <th>user_id</th>
                            <th>user_name</th>
                            <th>jalali_datetime</th>
                            <th>gregorian_datetime</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>1</td>
                            <td>Employee Name</td>
                            <td>1403/03/17 08:00</td>
                            <td>2024-06-06 08:00</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
