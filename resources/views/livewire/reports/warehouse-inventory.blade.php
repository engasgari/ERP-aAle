<div>
    @php($filterTargets = 'warehouseId,projectId,type,category,itemName,startDate,endDate,referenceNumber,description,onlyAvailable,clearFilters')

    <div class="mb-3 flex items-center justify-between gap-2">
        <div wire:loading.delay wire:target="{{ $filterTargets }}" class="text-xs text-gray-500">در حال فیلتر...</div>
        <button type="button" wire:click="clearFilters" wire:loading.attr="disabled" wire:target="clearFilters" class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded text-xs">
            پاک کردن فیلتر
        </button>
    </div>

    <div class="mb-4 overflow-x-auto rounded-lg bg-gray-50 p-2">
        <div class="flex min-w-max items-end gap-2">
            <label class="grid gap-1 text-xs font-bold text-gray-600">
                انبار
                <select wire:model.live="warehouseId" class="w-36 border border-gray-300 rounded px-2 py-1.5 text-xs">
                    <option value="">همه</option>
                    @foreach($warehouses as $warehouse)
                        <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                    @endforeach
                </select>
            </label>

            <label class="grid gap-1 text-xs font-bold text-gray-600">
                کالا
                <input wire:model.live.debounce.350ms="itemName" class="w-36 border border-gray-300 rounded px-2 py-1.5 text-xs" placeholder="نام کالا">
            </label>

            <label class="grid gap-1 text-xs font-bold text-gray-600">
                دسته
                <input wire:model.live.debounce.350ms="category" list="inventory-categories" class="w-32 border border-gray-300 rounded px-2 py-1.5 text-xs" placeholder="دسته">
            </label>
            <datalist id="inventory-categories">
                @foreach($categories as $category)
                    <option value="{{ $category }}"></option>
                @endforeach
            </datalist>

            <label class="grid gap-1 text-xs font-bold text-gray-600">
                پروژه
                <select wire:model.live="projectId" class="w-40 border border-gray-300 rounded px-2 py-1.5 text-xs">
                    <option value="">همه</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->name }}</option>
                    @endforeach
                </select>
            </label>

            <label class="grid gap-1 text-xs font-bold text-gray-600">
                نوع
                <select wire:model.live="type" class="w-24 border border-gray-300 rounded px-2 py-1.5 text-xs">
                    <option value="">همه</option>
                    <option value="in">ورود</option>
                    <option value="out">خروج</option>
                </select>
            </label>

            <label class="grid gap-1 text-xs font-bold text-gray-600">
                از تاریخ
                <input wire:model.live.debounce.500ms="startDate" inputmode="numeric" dir="ltr" class="w-28 border border-gray-300 rounded px-2 py-1.5 text-xs" placeholder="1403/01/01">
            </label>

            <label class="grid gap-1 text-xs font-bold text-gray-600">
                تا تاریخ
                <input wire:model.live.debounce.500ms="endDate" inputmode="numeric" dir="ltr" class="w-28 border border-gray-300 rounded px-2 py-1.5 text-xs" placeholder="1403/12/29">
            </label>

            <label class="grid gap-1 text-xs font-bold text-gray-600">
                مرجع
                <input wire:model.live.debounce.350ms="referenceNumber" class="w-28 border border-gray-300 rounded px-2 py-1.5 text-xs" placeholder="مرجع">
            </label>

            <label class="grid gap-1 text-xs font-bold text-gray-600">
                توضیحات
                <input wire:model.live.debounce.350ms="description" class="w-40 border border-gray-300 rounded px-2 py-1.5 text-xs" placeholder="جستجو">
            </label>

            <label class="flex h-8 items-center gap-2 rounded bg-white px-3 text-xs font-bold text-gray-600">
                <input type="checkbox" wire:model.live="onlyAvailable">
                فقط موجودی مثبت
            </label>
        </div>
    </div>

    @if($dateErrors)
        <div class="mb-3 rounded-lg bg-red-50 px-3 py-2 text-xs text-red-700">
            {{ implode(' ', $dateErrors) }}
        </div>
    @endif

    @if($isLimited)
        <div class="mb-3 rounded-lg bg-yellow-50 px-3 py-2 text-xs text-yellow-800">
            {{ number_format($totalMatches) }} ردیف موجودی پیدا شد؛ برای سرعت، فقط {{ number_format(1000) }} ردیف اول نمایش داده می‌شود. فیلتر را دقیق‌تر کنید.
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
        <div class="bg-gray-50 rounded-lg p-3"><div class="text-xs text-gray-500">تعداد اقلام</div><div class="font-bold text-gray-700">{{ number_format($summary['items_count']) }}</div></div>
        <div class="bg-gray-50 rounded-lg p-3"><div class="text-xs text-gray-500">مانده تعدادی</div><div class="font-bold text-gray-700">{{ number_format($summary['balance_quantity']) }}</div></div>
        <div class="bg-gray-50 rounded-lg p-3"><div class="text-xs text-gray-500">ارزش مانده</div><div class="font-bold text-gray-700">{{ number_format($summary['balance_value']) }} تومان</div></div>
    </div>

    <div class="overflow-x-auto">
        <table class="erp-compact-table w-full border-collapse border border-gray-300">
            <thead class="bg-gray-200">
            <tr>
                <th class="border border-gray-300 p-2">انبار</th>
                <th class="border border-gray-300 p-2">کالا</th>
                <th class="border border-gray-300 p-2">دسته</th>
                <th class="border border-gray-300 p-2">پروژه</th>
                <th class="border border-gray-300 p-2">ورود</th>
                <th class="border border-gray-300 p-2">خروج</th>
                <th class="border border-gray-300 p-2">موجودی</th>
                <th class="border border-gray-300 p-2">میانگین قیمت</th>
                <th class="border border-gray-300 p-2">ارزش موجودی</th>
            </tr>
            </thead>
            <tbody>
            @forelse($rows as $index => $row)
                <tr wire:key="inventory-{{ $index }}-{{ $row['item_name'] }}">
                    <td class="border border-gray-300 p-2">{{ $row['warehouse']?->name }}</td>
                    <td class="border border-gray-300 p-2 font-medium">{{ $row['item_name'] }}</td>
                    <td class="border border-gray-300 p-2">{{ $row['category'] }}</td>
                    <td class="border border-gray-300 p-2">{{ $row['project']?->name ?: '-' }}</td>
                    <td class="border border-gray-300 p-2 text-green-700">{{ number_format($row['quantity_in']) }}</td>
                    <td class="border border-gray-300 p-2 text-red-700">{{ number_format($row['quantity_out']) }}</td>
                    <td class="border border-gray-300 p-2 font-bold">{{ number_format($row['balance_quantity']) }}</td>
                    <td class="border border-gray-300 p-2">{{ number_format($row['average_price']) }}</td>
                    <td class="border border-gray-300 p-2 font-bold">{{ number_format($row['balance_value']) }}</td>
                </tr>
            @empty
                <tr><td colspan="9" class="border border-gray-300 p-4 text-center text-gray-500">رکوردی یافت نشد.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
