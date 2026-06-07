<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('انبار ها') }}
        </h2>
    </x-slot>
    <div class="py-12">
    <div class="bg-white rounded-lg shadow-md p-6 max-w-4xl mx-auto">
        <h2 class="text-2xl font-bold mb-6">ثبت تراکنش انبار جدید</h2>

        <form method="POST" action="{{ route('warehouse-transactions.store') }}" id="transactionForm">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <!-- انتخاب انبار -->
                <div>
                    <label for="warehouse_id" class="block text-sm font-medium text-gray-700 mb-2">انبار *</label>
                    <select id="warehouse_id" name="warehouse_id" required
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">انتخاب انبار</option>
                        @foreach($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}" {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                {{ $warehouse->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('warehouse_id')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <!-- نوع تراکنش -->
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-2">نوع تراکنش *</label>
                    <select id="type" name="type" required
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">انتخاب نوع</option>
                        <option value="in" {{ old('type') == 'in' ? 'selected' : '' }}>ورود (خرید)</option>
                        <option value="out" {{ old('type') == 'out' ? 'selected' : '' }}>خروج (مصرف)</option>
                    </select>
                    @error('type')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- انتخاب کالا -->
            <div class="mb-4">
                <label for="item_name" class="block text-sm font-medium text-gray-700 mb-2">نام کالا *</label>

                <!-- حالت انتخابی از لیست موجود -->
                <div id="select_mode">
                    <select id="item_select" name="item_name"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">ابتدا انبار را انتخاب کنید</option>
                    </select>
                    <button type="button" id="switch_to_manual"
                            class="mt-2 text-blue-500 text-sm hover:text-blue-700 underline">
                        ✏️ کالای مورد نظر در لیست نیست؟ کلیک کنید برای وارد کردن دستی
                    </button>
                </div>

                <!-- حالت دستی -->
                <div id="manual_mode" class="hidden">
                    <input type="text" id="item_input" name="item_name"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="نام کالای جدید را وارد کنید"
                           value="{{ old('item_name') }}">
                    <button type="button" id="switch_to_select"
                            class="mt-2 text-blue-500 text-sm hover:text-blue-700 underline">
                        🔍 بازگشت به انتخاب از لیست
                    </button>
                </div>

                @error('item_name')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- اطلاعات کالای انتخاب شده -->
            <div id="item_info" class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4 hidden">
                <h4 class="font-semibold text-blue-800 mb-2">اطلاعات کالای انتخاب شده:</h4>
                <div class="grid grid-cols-2 gap-2 text-sm">
                    <div>
                        <span class="text-blue-600">موجودی فعلی:</span>
                        <span id="current_quantity" class="font-semibold">0</span>
                    </div>
                    <div>
                        <span class="text-blue-600">دسته‌بندی:</span>
                        <span id="item_category" class="font-semibold">-</span>
                    </div>
                    <div>
                        <span class="text-blue-600">قیمت واحد (ریال):</span>
                        <span id="last_unit_price_irr" class="font-semibold">-</span>
                    </div>
                    <div>
                        <span class="text-blue-600">قیمت واحد (دلار):</span>
                        <span id="last_unit_price_usd" class="font-semibold">-</span>
                    </div>
                </div>
                <div class="mt-2 text-xs text-blue-600" id="price_source_info">
                    قیمت‌ها از آخرین تراکنش ورودی این کالا بارگذاری شد
                </div>
            </div>

            <!-- فیلدهای عمومی -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-2">دسته‌بندی *</label>
                    <select id="category" name="category" required
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">انتخاب دسته‌بندی</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ old('category') == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">تعداد *</label>
                    <input type="number" id="quantity" name="quantity" value="{{ old('quantity') }}" required min="1"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('quantity')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- فیلدهای قیمت -->
            <div id="price_fields">
                <h3 class="text-lg font-semibold mb-4">اطلاعات مالی تراکنش</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label for="unit_price_irr" class="block text-sm font-medium text-gray-700 mb-2">قیمت واحد (ریال) *</label>
                        <input type="number" id="unit_price_irr" name="unit_price_irr" value="{{ old('unit_price_irr') }}"
                               step="1000" min="0"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="قیمت به ریال">
                        @error('unit_price_irr')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="unit_price_usd" class="block text-sm font-medium text-gray-700 mb-2">قیمت واحد (دلار)</label>
                        <input type="number" id="unit_price_usd" name="unit_price_usd" value="{{ old('unit_price_usd') }}"
                               step="0.01" min="0"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="قیمت به دلار">
                        @error('unit_price_usd')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="exchange_rate" class="block text-sm font-medium text-gray-700 mb-2">نرخ ارز (تومان)</label>
                        <input type="number" id="exchange_rate" name="exchange_rate" value="{{ old('exchange_rate', 50000) }}"
                               step="100" min="0"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="نرخ دلار به تومان">
                        @error('exchange_rate')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="mb-4">
                    <button type="button" id="load_last_price" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded text-sm transition duration-200">
                        🔄 بارگذاری قیمت از آخرین تراکنش ورودی
                    </button>
                    <span class="text-xs text-gray-500 mr-2">در صورت نیاز به بروزرسانی قیمت‌ها</span>
                </div>
            </div>

            <!-- فیلدهای دیگر -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="transaction_date" class="block text-sm font-medium text-gray-700 mb-2">تاریخ تراکنش *</label>
                    <input type="text" id="transaction_date" name="transaction_date" inputmode="numeric" dir="ltr" placeholder="1403/03/17" value="{{ old('transaction_date') ? jalaliDateInputValue(old('transaction_date')) : todayJalaliDate() }}" required
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('transaction_date')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div id="project_field">
                    <label for="project_id" class="block text-sm font-medium text-gray-700 mb-2">پروژه (برای خروج)</label>
                    <select id="project_id" name="project_id"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">انتخاب پروژه (اختیاری)</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ old('project_id') == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('project_id')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="reference_number" class="block text-sm font-medium text-gray-700 mb-2">شماره مرجع</label>
                <input type="text" id="reference_number" name="reference_number" value="{{ old('reference_number') }}"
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
                          placeholder="توضیحات مربوط به تراکنش...">{{ old('description') }}</textarea>
                @error('description')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- دکمه‌ها -->
            <div class="flex gap-4">
                <a href="{{ route('warehouse-transactions.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded transition duration-200">
                    انصراف
                </a>
                <button type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded transition duration-200">
                    ثبت تراکنش
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded - initializing warehouse transaction form');

            const warehouseSelect = document.getElementById('warehouse_id');
            const itemSelect = document.getElementById('item_select');
            const itemInput = document.getElementById('item_input');
            const selectMode = document.getElementById('select_mode');
            const manualMode = document.getElementById('manual_mode');
            const switchToManualBtn = document.getElementById('switch_to_manual');
            const switchToSelectBtn = document.getElementById('switch_to_select');
            const itemInfo = document.getElementById('item_info');
            const currentQuantity = document.getElementById('current_quantity');
            const itemCategory = document.getElementById('item_category');
            const lastUnitPriceIrr = document.getElementById('last_unit_price_irr');
            const lastUnitPriceUsd = document.getElementById('last_unit_price_usd');
            const priceSourceInfo = document.getElementById('price_source_info');
            const categorySelect = document.getElementById('category');
            const unitPriceIrrInput = document.getElementById('unit_price_irr');
            const unitPriceUsdInput = document.getElementById('unit_price_usd');
            const exchangeRateInput = document.getElementById('exchange_rate');
            const loadLastPriceBtn = document.getElementById('load_last_price');

            let currentMode = 'select';
            const initialItems = @json(($items ?? collect())->map(fn ($item) => [
                'name' => $item->item_name,
                'category' => $item->category,
            ])->values());

            itemInput.disabled = true;
            itemInput.removeAttribute('name');

            if (initialItems.length > 0) {
                itemSelect.innerHTML = '<option value="">انتخاب کالا از لیست موجود</option>';
                initialItems.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.name;
                    option.textContent = item.category ? `${item.name} - ${item.category}` : item.name;
                    option.setAttribute('data-category', item.category || '');
                    option.setAttribute('data-quantity', '');
                    itemSelect.appendChild(option);
                });
            }

            // تست: چک کردن وجود المان‌ها
            console.log('Elements check:', {
                switchToManualBtn: !!switchToManualBtn,
                switchToSelectBtn: !!switchToSelectBtn,
                selectMode: !!selectMode,
                manualMode: !!manualMode,
                itemSelect: !!itemSelect,
                itemInput: !!itemInput
            });

            // تابع برای دریافت آخرین قیمت‌های کالا
            function loadLastPrices(itemName, warehouseId) {
                if (!itemName || !warehouseId) {
                    console.log('Missing itemName or warehouseId');
                    return;
                }

                console.log('Loading prices for:', itemName, 'in warehouse:', warehouseId);

                // نمایش loading
                priceSourceInfo.textContent = 'در حال بارگذاری قیمت‌ها...';
                priceSourceInfo.className = 'mt-2 text-xs text-blue-600';

                fetch(`/last-prices?item_name=${encodeURIComponent(itemName)}&warehouse_id=${warehouseId}`)
                    .then(response => {
                        console.log('Response status:', response.status);
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('Price data received:', data);

                        if (data.success) {
                            // نمایش اطلاعات قیمت در پنل اطلاعات
                            lastUnitPriceIrr.textContent = data.prices.unit_price_irr ?
                                Number(data.prices.unit_price_irr).toLocaleString() + ' ریال' : 'ثبت نشده';
                            lastUnitPriceUsd.textContent = data.prices.unit_price_usd ?
                                Number(data.prices.unit_price_usd).toLocaleString() + ' دلار' : 'ثبت نشده';

                            // پر کردن خودکار فیلدهای قیمت
                            if (data.prices.unit_price_irr) {
                                unitPriceIrrInput.value = data.prices.unit_price_irr;
                            } else {
                                unitPriceIrrInput.value = '';
                            }

                            if (data.prices.unit_price_usd) {
                                unitPriceUsdInput.value = data.prices.unit_price_usd;
                            } else {
                                unitPriceUsdInput.value = '';
                            }

                            if (data.prices.exchange_rate) {
                                exchangeRateInput.value = data.prices.exchange_rate;
                            } else {
                                exchangeRateInput.value = 50000;
                            }

                            priceSourceInfo.textContent = data.message;
                            priceSourceInfo.className = 'mt-2 text-xs text-green-600';
                        } else {
                            priceSourceInfo.textContent = data.message || 'قیمتی برای این کالا یافت نشد';
                            priceSourceInfo.className = 'mt-2 text-xs text-yellow-600';

                            // پاک کردن فیلدهای قیمت اگر قیمتی یافت نشد
                            unitPriceIrrInput.value = '';
                            unitPriceUsdInput.value = '';
                            exchangeRateInput.value = 50000;
                        }
                    })
                    .catch(error => {
                        console.error('Fetch error:', error);
                        priceSourceInfo.textContent = 'خطا در بارگذاری قیمت‌ها';
                        priceSourceInfo.className = 'mt-2 text-xs text-red-600';
                    });
            }

            // سوئیچ به حالت دستی
            switchToManualBtn.addEventListener('click', function() {
                console.log('Switch to manual button clicked');

                // غیرفعال کردن فیلد select و فعال کردن فیلد input
                itemSelect.disabled = true;
                itemSelect.removeAttribute('name'); // حذف name از select
                itemInput.disabled = false;
                itemInput.setAttribute('name', 'item_name'); // اضافه کردن name به input

                selectMode.classList.add('hidden');
                manualMode.classList.remove('hidden');
                currentMode = 'manual';

                // پاک کردن اطلاعات کالای قبلی
                itemInfo.classList.add('hidden');

                // پاک کردن فیلدهای قیمت برای کالای جدید
                unitPriceIrrInput.value = '';
                unitPriceUsdInput.value = '';
                exchangeRateInput.value = 50000;

                console.log('Switched to manual mode successfully');
                console.log('Item select name:', itemSelect.getAttribute('name'));
                console.log('Item input name:', itemInput.getAttribute('name'));
            });

            // سوئیچ به حالت انتخابی
            switchToSelectBtn.addEventListener('click', function() {
                console.log('Switch to select button clicked');

                // غیرفعال کردن فیلد input و فعال کردن فیلد select
                itemInput.disabled = true;
                itemInput.removeAttribute('name'); // حذف name از input
                itemSelect.disabled = false;
                itemSelect.setAttribute('name', 'item_name'); // اضافه کردن name به select

                manualMode.classList.add('hidden');
                selectMode.classList.remove('hidden');
                currentMode = 'select';

                // اگر انبار انتخاب شده بود، دوباره لیست را بارگذاری کن
                const warehouseId = warehouseSelect.value;
                if (warehouseId) {
                    warehouseSelect.dispatchEvent(new Event('change'));
                }

                console.log('Switched to select mode successfully');
                console.log('Item select name:', itemSelect.getAttribute('name'));
                console.log('Item input name:', itemInput.getAttribute('name'));
            });

            // وقتی انبار تغییر کرد
            warehouseSelect.addEventListener('change', function() {
                const warehouseId = this.value;

                if (warehouseId) {
                    // نمایش loading
                    itemSelect.innerHTML = '<option value="">در حال بارگذاری کالاها...</option>';

                    // دریافت لیست کالاهای موجود از API
                    fetch(`/warehouses/${warehouseId}/available-items`)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('خطا در دریافت داده‌ها');
                            }
                            return response.json();
                        })
                        .then(items => {
                            // پاک کردن options قبلی
                            itemSelect.innerHTML = '<option value="">انتخاب کالا از لیست موجود</option>';

                            if (Object.keys(items).length === 0) {
                                itemSelect.innerHTML = '<option value="">کالای موجودی در این انبار نیست</option>';
                            } else {
                                // اضافه کردن کالاها به لیست
                                Object.entries(items).forEach(([itemName, data]) => {
                                    const option = document.createElement('option');
                                    option.value = itemName;
                                    option.textContent = `${itemName} (موجودی: ${data.quantity})`;
                                    option.setAttribute('data-quantity', data.quantity);
                                    option.setAttribute('data-category', data.category);
                                    itemSelect.appendChild(option);
                                });
                            }

                            itemInfo.classList.add('hidden');
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            itemSelect.innerHTML = '<option value="">خطا در بارگذاری کالاها</option>';
                        });
                } else {
                    itemSelect.innerHTML = '<option value="">ابتدا انبار را انتخاب کنید</option>';
                    itemInfo.classList.add('hidden');
                }
            });

            // وقتی کالا از لیست انتخاب شد
            itemSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];

                if (selectedOption.value && selectedOption.value !== '') {
                    // نمایش اطلاعات کالا
                    const quantity = selectedOption.getAttribute('data-quantity');
                    const category = selectedOption.getAttribute('data-category');

                    currentQuantity.textContent = quantity;
                    itemCategory.textContent = category;

                    // پر کردن خودکار دسته‌بندی
                    if (category) {
                        categorySelect.value = category;
                    }

                    // بارگذاری آخرین قیمت‌ها
                    const warehouseId = warehouseSelect.value;
                    loadLastPrices(selectedOption.value, warehouseId);

                    itemInfo.classList.remove('hidden');
                } else {
                    itemInfo.classList.add('hidden');
                }
            });

            // دکمه بارگذاری مجدد قیمت
            loadLastPriceBtn.addEventListener('click', function() {
                let currentItemName;
                if (currentMode === 'select') {
                    currentItemName = itemSelect.value;
                } else {
                    currentItemName = itemInput.value;
                }

                const warehouseId = warehouseSelect.value;

                if (currentItemName && warehouseId) {
                    loadLastPrices(currentItemName, warehouseId);
                } else {
                    alert('لطفاً ابتدا انبار و کالا را انتخاب کنید');
                }
            });

            // اعتبارسنجی فرم قبل از ارسال
            document.querySelector('form').addEventListener('submit', function(e) {
                console.log('=== FORM SUBMISSION DEBUG ===');
                console.log('Current mode:', currentMode);
                console.log('Item select value:', itemSelect.value);
                console.log('Item input value:', itemInput.value);
                console.log('Item select name:', itemSelect.getAttribute('name'));
                console.log('Item input name:', itemInput.getAttribute('name'));

                let itemNameValue = '';
                if (currentMode === 'select') {
                    itemNameValue = itemSelect.value;
                } else {
                    itemNameValue = itemInput.value;
                }

                console.log('Item name to be submitted:', itemNameValue);

                if (!itemNameValue) {
                    e.preventDefault();
                    alert('لطفاً نام کالا را وارد کنید');
                    return;
                }

                console.log('Form will be submitted');
                console.log('=== END DEBUG ===');
            });

            console.log('Warehouse transaction form initialized successfully');
        });
    </script>

    </div>
</x-app-layout>
