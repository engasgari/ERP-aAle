<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('پرسنل') }}
        </h2>
    </x-slot>
    <div class="py-12">
    <div class="bg-white rounded-lg shadow-md p-6 max-w-4xl mx-auto">
        <h2 class="text-2xl font-bold mb-6">افزودن پرسنل جدید</h2>

        <form method="POST" action="{{ route('employees.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">نام *</label>
                    <input type="text" id="first_name" name="first_name" required
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">نام خانوادگی *</label>
                    <input type="text" id="last_name" name="last_name" required
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="national_code" class="block text-sm font-medium text-gray-700 mb-2">کد ملی</label>
                    <input type="text" id="national_code" name="national_code" maxlength="10"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="position" class="block text-sm font-medium text-gray-700 mb-2">سمت *</label>
                    <input type="text" id="position" name="position" required
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="مثال: برنامه‌نویس، مدیر پروژه، ...">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">تلفن</label>
                    <input type="tel" id="phone" name="phone"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">ایمیل</label>
                    <input type="email" id="email" name="email"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="salary" class="block text-sm font-medium text-gray-700 mb-2">حقوق ماهیانه (تومان)</label>
                    <input type="number" id="salary" name="salary" step="1000"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="حقوق ثابت ماهیانه">
                </div>

                <div>
                    <label for="hourly_rate" class="block text-sm font-medium text-gray-700 mb-2">حقوق ساعتی (تومان) *</label>
                    <input type="number" id="hourly_rate" name="hourly_rate" required step="1000"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="برای محاسبه کارکرد ساعتی">
                    <p class="text-xs text-gray-500 mt-1">این نرخ برای محاسبه حقوق کارکرد ساعتی استفاده می‌شود</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">تاریخ شروع همکاری *</label>
                    <input type="text" id="start_date" name="start_date" inputmode="numeric" dir="ltr" placeholder="1403/03/17" value="{{ old('start_date') ? jalaliDateInputValue(old('start_date')) : todayJalaliDate() }}" required
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">تاریخ پایان همکاری</label>
                    <input type="text" id="end_date" name="end_date" inputmode="numeric" dir="ltr" placeholder="1403/03/17" value="{{ old('end_date') ? jalaliDateInputValue(old('end_date')) : '' }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="mb-4">
                <label for="address" class="block text-sm font-medium text-gray-700 mb-2">آدرس</label>
                <textarea id="address" name="address" rows="3"
                          class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <div class="mb-4">
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">توضیحات</label>
                <textarea id="notes" name="notes" rows="3"
                          class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <div class="flex items-center mb-4">
                <input type="checkbox" id="is_active" name="is_active" value="1" checked
                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <label for="is_active" class="mr-2 text-sm text-gray-700">فعال</label>
            </div>

            <!-- اطلاعات محاسباتی -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <h3 class="font-semibold text-blue-800 mb-2">راهنمای حقوق ساعتی:</h3>
                <div class="text-sm text-blue-700 space-y-1">
                    <div>• حقوق ساعتی برای محاسبه کارکرد روزانه استفاده می‌شود</div>
                    <div>• مثال: اگر نرخ ساعتی ۵۰,۰۰۰ تومان باشد و پرسنل ۸ ساعت کار کند = ۴۰۰,۰۰۰ تومان</div>
                    <div>• این مبلغ در بخش کارکرد و گزارش‌های مالی محاسبه می‌شود</div>
                </div>
            </div>

            <div class="flex gap-4">
                <a href="{{ route('employees.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded transition duration-200">
                    انصراف
                </a>
                <button type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded transition duration-200">
                    ذخیره پرسنل
                </button>
            </div>
        </form>
    </div>

    <script>
        // تنظیم تاریخ حداقل برای تاریخ پایان
        document.getElementById('start_date').addEventListener('change', function() {
            const endDate = document.getElementById('end_date');
            if (this.value) {
                endDate.min = this.value;
            }
        });

        // تنظیم تاریخ امروز به صورت پیش‌فرض برای تاریخ شروع
        if (!document.getElementById('start_date').value) {
            document.getElementById('start_date').value = '{{ todayJalaliDate() }}';
        }

        // پیشنهاد حقوق ساعتی بر اساس حقوق ماهیانه
        document.getElementById('salary').addEventListener('input', function() {
            const salary = parseFloat(this.value);
            const hourlyRateInput = document.getElementById('hourly_rate');

            if (salary && !hourlyRateInput.value) {
                // محاسبه تقریبی حقوق ساعتی (بر اساس 220 ساعت کار در ماه)
                const suggestedHourlyRate = Math.round(salary / 220 / 1000) * 1000;
                hourlyRateInput.placeholder = `پیشنهاد: ${suggestedHourlyRate.toLocaleString()} تومان`;
            }
        });
    </script>
    </div>
</x-app-layout>
