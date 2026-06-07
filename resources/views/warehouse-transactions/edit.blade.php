<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('انبار ها') }}
        </h2>
    </x-slot>
    <div class="py-12">
    <div class="bg-white rounded-lg shadow-md p-6 max-w-4xl mx-auto">
        <h2 class="text-2xl font-bold mb-6">ویرایش تراکنش انبار</h2>

        <form method="POST" action="{{ route('warehouse-transactions.update', $warehouseTransaction->id) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="warehouse_id" class="block text-sm font-medium text-gray-700 mb-2">انبار *</label>
                    <select id="warehouse_id" name="warehouse_id" required
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">انتخاب انبار</option>
                        @foreach($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}"
                                {{ old('warehouse_id', $warehouseTransaction->warehouse_id) == $warehouse->id ? 'selected' : '' }}>
                                {{ $warehouse->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('warehouse_id')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-2">نوع تراکنش *</label>
                    <select id="type" name="type" required
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">انتخاب نوع</option>
                        <option value="in" {{ old('type', $warehouseTransaction->type) == 'in' ? 'selected' : '' }}>ورود (خرید)</option>
                        <option value="out" {{ old('type', $warehouseTransaction->type) == 'out' ? 'selected' : '' }}>خروج (مصرف)</option>
                    </select>
                    @error('type')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="item_name" class="block text-sm font-medium text-gray-700 mb-2">نام کالا *</label>
                    <input type="text" id="item_name" name="item_name" value="{{ old('item_name', $warehouseTransaction->item_name) }}" required
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="نام کالا را وارد کنید">
                    @error('item_name')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-2">دسته‌بندی *</label>
                    <select id="category" name="category" required
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">انتخاب دسته‌بندی</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ old('category', $warehouseTransaction->category) == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">تعداد *</label>
                    <input type="number" id="quantity" name="quantity" value="{{ old('quantity', $warehouseTransaction->quantity) }}" required min="1"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('quantity')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="unit_price" class="block text-sm font-medium text-gray-700 mb-2">قیمت واحد (تومان) *</label>
                    <input type="number" id="unit_price" name="unit_price" value="{{ old('unit_price', $warehouseTransaction->unit_price) }}" required step="1000" min="0"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('unit_price')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="transaction_date" class="block text-sm font-medium text-gray-700 mb-2">تاریخ تراکنش *</label>
                    <input type="text" id="transaction_date" name="transaction_date" inputmode="numeric" dir="ltr" placeholder="1403/03/17" value="{{ jalaliDateInputValue(old('transaction_date'), $warehouseTransaction->transaction_date) }}" required
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('transaction_date')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="mb-4" id="project_field">
                <label for="project_id" class="block text-sm font-medium text-gray-700 mb-2">پروژه (برای خروج)</label>
                <select id="project_id" name="project_id"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">انتخاب پروژه (اختیاری)</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" {{ old('project_id', $warehouseTransaction->project_id) == $project->id ? 'selected' : '' }}>
                            {{ $project->name }}
                        </option>
                    @endforeach
                </select>
                @error('project_id')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="reference_number" class="block text-sm font-medium text-gray-700 mb-2">شماره مرجع</label>
                <input type="text" id="reference_number" name="reference_number" value="{{ old('reference_number', $warehouseTransaction->reference_number) }}"
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="شماره فاکتور، شماره حواله و...">
                @error('reference_number')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-6">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">شرح تراکنش</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          placeholder="توضیحات مربوط به تراکنش...">{{ old('description', $warehouseTransaction->description) }}</textarea>
                @error('description')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- محاسبات -->
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6">
                <h3 class="font-semibold mb-2">محاسبات:</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-600">مبلغ کل:</span>
                        <span id="total_amount_display" class="font-semibold text-green-600">
                            {{ number_format($warehouseTransaction->quantity * $warehouseTransaction->unit_price) }} تومان
                        </span>
                    </div>
                    <div>
                        <span class="text-gray-600">وضعیت فعلی:</span>
                        <span class="font-semibold {{ $warehouseTransaction->type == 'in' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $warehouseTransaction->type == 'in' ? 'ورود به انبار' : 'خروج از انبار' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex gap-4">
                <a href="{{ route('warehouse-transactions.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded transition duration-200">
                    انصراف
                </a>
                <button type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded transition duration-200">
                    بروزرسانی تراکنش
                </button>
            </div>
        </form>

        <!-- بخش حذف تراکنش -->
        <div class="mt-8 pt-6 border-t border-gray-200">
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <h3 class="font-semibold text-red-800 mb-2">حذف تراکنش</h3>
                <p class="text-red-600 text-sm mb-4">
                    توجه: با حذف این تراکنش، تمام اطلاعات مربوط به آن به طور دائمی پاک خواهد شد.
                </p>
                <form method="POST" action="{{ route('warehouse-transactions.destroy', $warehouseTransaction->id) }}"
                      onsubmit="return confirm('آیا از حذف این تراکنش اطمینان دارید؟')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded text-sm transition duration-200">
                        حذف تراکنش
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // محاسبه مبلغ کل
        function calculateTotalAmount() {
            const quantity = document.getElementById('quantity').value;
            const unitPrice = document.getElementById('unit_price').value;

            if (quantity && unitPrice) {
                const totalAmount = quantity * unitPrice;
                document.getElementById('total_amount_display').textContent =
                    totalAmount.toLocaleString('fa-IR') + ' تومان';
            }
        }

        // نمایش/پنهان کردن فیلد پروژه بر اساس نوع تراکنش
        function toggleProjectField() {
            const type = document.getElementById('type').value;
            const projectField = document.getElementById('project_field');

            if (type === 'out') {
                projectField.style.display = 'block';
            } else {
                projectField.style.display = 'none';
                document.getElementById('project_id').value = '';
            }
        }

        // رویدادهای محاسبه
        document.getElementById('quantity').addEventListener('input', calculateTotalAmount);
        document.getElementById('unit_price').addEventListener('input', calculateTotalAmount);
        document.getElementById('type').addEventListener('change', toggleProjectField);

        // مقداردهی اولیه
        document.addEventListener('DOMContentLoaded', function() {
            calculateTotalAmount();
            toggleProjectField();
        });
    </script>

    </div>
</x-app-layout>
