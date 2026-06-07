<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('پرسنل') }}
        </h2>
    </x-slot>
    <div class="py-12">
    <div class="bg-white rounded-lg shadow-md p-6 max-w-4xl mx-auto">
        <h2 class="text-2xl font-bold mb-6">ویرایش پرسنل</h2>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('employees.update', $employee) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="employee_id" class="block text-sm font-medium text-gray-700 mb-2">ID پرسنل *</label>
                    <input type="number" id="employee_id" name="employee_id" value="{{ old('employee_id', $employee->id) }}" required min="1"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">برای هماهنگی با شناسه دستگاه تردد می‌توانید ID پرسنل را تغییر دهید.</p>
                    @error('employee_id')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">نام *</label>
                    <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $employee->first_name) }}" required
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('first_name')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">نام خانوادگی *</label>
                    <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $employee->last_name) }}" required
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('last_name')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="national_code" class="block text-sm font-medium text-gray-700 mb-2">کد ملی</label>
                    <input type="text" id="national_code" name="national_code" value="{{ old('national_code', $employee->national_code) }}" maxlength="10"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('national_code')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="position" class="block text-sm font-medium text-gray-700 mb-2">سمت *</label>
                    <input type="text" id="position" name="position" value="{{ old('position', $employee->position) }}" required
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="مثال: برنامه‌نویس، مدیر پروژه، ...">
                    @error('position')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">تلفن</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone', $employee->phone) }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('phone')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">ایمیل</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $employee->email) }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('email')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="salary" class="block text-sm font-medium text-gray-700 mb-2">حقوق ماهیانه (تومان)</label>
                    <input type="number" id="salary" name="salary" value="{{ old('salary', $employee->salary) }}" step="1000"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="حقوق ثابت ماهیانه">
                    @error('salary')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="hourly_rate" class="block text-sm font-medium text-gray-700 mb-2">حقوق ساعتی (تومان) *</label>
                    <input type="number" id="hourly_rate" name="hourly_rate" value="{{ old('hourly_rate', $employee->hourly_rate) }}" required step="1000"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="برای محاسبه کارکرد ساعتی">
                    <p class="text-xs text-gray-500 mt-1">این نرخ برای محاسبه حقوق کارکرد ساعتی استفاده می‌شود</p>
                    @error('hourly_rate')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">تاریخ شروع همکاری *</label>
                    <input type="text" id="start_date" name="start_date" inputmode="numeric" dir="ltr" placeholder="1403/03/17" value="{{ jalaliDateInputValue(old('start_date'), $employee->start_date) }}" required
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('start_date')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">تاریخ پایان همکاری</label>
                    <input type="text" id="end_date" name="end_date" inputmode="numeric" dir="ltr" placeholder="1403/03/17" value="{{ jalaliDateInputValue(old('end_date'), $employee->end_date) }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('end_date')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="address" class="block text-sm font-medium text-gray-700 mb-2">آدرس</label>
                <textarea id="address" name="address" rows="3"
                          class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('address', $employee->address) }}</textarea>
                @error('address')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">توضیحات</label>
                <textarea id="notes" name="notes" rows="3"
                          class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('notes', $employee->notes) }}</textarea>
                @error('notes')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-center mb-6">
                <input type="checkbox" id="is_active" name="is_active" value="1"
                       {{ old('is_active', $employee->is_active) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <label for="is_active" class="mr-2 text-sm text-gray-700">فعال</label>
                @error('is_active')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- اطلاعات آماری پرسنل -->
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6">
                <h3 class="font-semibold text-gray-800 mb-3">آمار کارکرد {{ $employee->full_name }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div class="text-center">
                        <div class="text-gray-600">کل ساعت کار</div>
                        <div class="font-semibold text-blue-600 text-lg">{{ number_format($employee->total_work_hours, 1) }} ساعت</div>
                    </div>
                    <div class="text-center">
                        <div class="text-gray-600">کل حقوق کارکرد</div>
                        <div class="font-semibold text-green-600 text-lg">{{ number_format($employee->total_work_amount) }} تومان</div>
                    </div>
                    <div class="text-center">
                        <div class="text-gray-600">میانگین ساعت روزانه</div>
                        <div class="font-semibold text-purple-600 text-lg">{{ number_format($employee->average_daily_hours, 1) }} ساعت</div>
                    </div>
                </div>

                @if($employee->current_month_work_logs->count() > 0)
                    <div class="mt-3 pt-3 border-t border-gray-200">
                        <div class="text-gray-600 text-sm">حقوق ماه جاری:</div>
                        <div class="font-semibold text-green-600">{{ number_format($employee->current_month_salary) }} تومان</div>
                    </div>
                @endif
            </div>

            <!-- راهنمای حقوق ساعتی -->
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
                    به‌روزرسانی پرسنل
                </button>
            </div>
        </form>

        <!-- بخش حذف پرسنل -->
        <div class="mt-8 pt-6 border-t border-gray-200">
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <h3 class="font-semibold text-red-800 mb-2">حذف پرسنل</h3>
                <p class="text-sm text-red-700 mb-4">
                    توجه: با حذف این پرسنل، تمام اطلاعات مربوط از جمله کارکردها و تاریخچه حذف خواهد شد.
                    این عمل غیرقابل بازگشت است.
                </p>
                <form action="{{ route('employees.destroy', $employee) }}" method="POST"
                      onsubmit="return confirm('آیا از حذف این پرسنل مطمئن هستید؟ این عمل غیرقابل بازگشت است.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded text-sm transition duration-200">
                        حذف پرسنل
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // تنظیم تاریخ حداقل برای تاریخ پایان
        document.getElementById('start_date').addEventListener('change', function() {
            const endDate = document.getElementById('end_date');
            if (this.value) {
                endDate.min = this.value;
            }
        });

        // تنظیم min برای تاریخ پایان بر اساس تاریخ شروع فعلی
        const startDate = document.getElementById('start_date');
        const endDate = document.getElementById('end_date');
        if (startDate.value) {
            endDate.min = startDate.value;
        }

        // پیشنهاد حقوق ساعتی بر اساس حقوق ماهیانه
        document.getElementById('salary').addEventListener('input', function() {
            const salary = parseFloat(this.value);
            const hourlyRateInput = document.getElementById('hourly_rate');
            const currentHourlyRate = parseFloat(hourlyRateInput.value);

            if (salary && !currentHourlyRate) {
                // محاسبه تقریبی حقوق ساعتی (بر اساس 220 ساعت کار در ماه)
                const suggestedHourlyRate = Math.round(salary / 220 / 1000) * 1000;
                hourlyRateInput.placeholder = `پیشنهاد: ${suggestedHourlyRate.toLocaleString()} تومان`;
            }
        });

        // غیرفعال کردن خودکار وقتی تاریخ پایان پر شده
        document.getElementById('end_date').addEventListener('change', function() {
            const isActiveCheckbox = document.getElementById('is_active');
            if (this.value) {
                const endDate = new Date(this.value);
                const today = new Date();
                if (endDate < today) {
                    isActiveCheckbox.checked = false;
                }
            }
        });
    </script>
    </div>
</x-app-layout>
