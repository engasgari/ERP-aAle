<?php

namespace App\Http\Controllers;

use App\Models\WarehouseTransaction;
use App\Models\Warehouse;
use App\Models\Project;
use Illuminate\Http\Request;

class WarehouseTransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = WarehouseTransaction::with(['warehouse', 'project']);

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('item_name')) {
            $query->where('item_name', 'like', '%' . $request->item_name . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', 'like', '%' . $request->category . '%');
        }

        if ($request->filled('reference_number')) {
            $query->where('reference_number', 'like', '%' . $request->reference_number . '%');
        }

        if ($request->filled('description')) {
            $query->where('description', 'like', '%' . $request->description . '%');
        }

        if ($request->filled('start_date')) {
            $startDate = jalaliToGregorianDate($request->start_date);
            if ($startDate) {
                $query->whereDate('transaction_date', '>=', $startDate);
            }
        }

        if ($request->filled('end_date')) {
            $endDate = jalaliToGregorianDate($request->end_date);
            if ($endDate) {
                $query->whereDate('transaction_date', '<=', $endDate);
            }
        }

        $summaryQuery = clone $query;

        $transactions = $query->latest()->paginate(15)->withQueryString();

        $summary = [
            'total_in' => (clone $summaryQuery)->where('type', 'in')->sum('total_amount'),
            'total_out' => (clone $summaryQuery)->where('type', 'out')->sum('total_amount'),
            'total_transactions' => (clone $summaryQuery)->count()
        ];

        $warehouses = Warehouse::orderBy('name')->get();
        $projects = Project::orderBy('name')->get();
        $categories = WarehouseTransaction::query()
            ->select('category')
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $dateErrors = [
            'start_date' => $request->filled('start_date') && !jalaliToGregorianDate($request->start_date) ? 'تاریخ شروع معتبر نیست.' : null,
            'end_date' => $request->filled('end_date') && !jalaliToGregorianDate($request->end_date) ? 'تاریخ پایان معتبر نیست.' : null,
        ];

        return view('warehouse-transactions.index', compact('transactions', 'summary', 'warehouses', 'projects', 'categories', 'dateErrors'));
    }

    public function create()
    {
        $warehouses = Warehouse::all();
        $categories = ['الکترونیکی', 'اداری', 'تجهیزات', 'مواد مصرفی', 'سایر'];
        $projects = Project::all();
        $categories = $this->getItemCategories();
        $items = WarehouseTransaction::query()
            ->select('item_name', 'category')
            ->whereNotNull('item_name')
            ->distinct()
            ->orderBy('item_name')
            ->get();

        return view('warehouse-transactions.create', compact(
            'warehouses',
            'categories',
            'projects',
            'items'
        ));
    }

    public function store(Request $request)
    {
        $request->merge([
            'transaction_date' => jalaliToGregorianDate($request->input('transaction_date')),
        ]);

        $validated = $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'type' => 'required|in:in,out',
            'item_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'unit_price_irr' => 'nullable|numeric|min:0',
            'unit_price_usd' => 'nullable|numeric|min:0',
            'exchange_rate' => 'nullable|numeric|min:0',
            'transaction_date' => 'required|date',
            'project_id' => 'nullable|exists:projects,id',
            'reference_number' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        \Log::info('Storing transaction with data:', $validated);

        try {
            $transaction = WarehouseTransaction::create($validated);

            \Log::info('Transaction created successfully:', $transaction->toArray());

            return redirect()->route('warehouse-transactions.index')
                ->with('success', 'تراکنش با موفقیت ثبت شد.');

        } catch (\Exception $e) {
            \Log::error('Error creating transaction: ' . $e->getMessage());
            return back()->with('error', 'خطا در ثبت تراکنش: ' . $e->getMessage());
        }
    }

    public function show(WarehouseTransaction $warehouseTransaction)
    {
        $warehouseTransaction->load(['warehouse', 'project']);

        return view('warehouse-transactions.show', compact('warehouseTransaction'));
    }

    public function edit(WarehouseTransaction $warehouseTransaction)
    {
        $warehouses = Warehouse::where('is_active', true)->get();
        $projects = Project::where('status', 'active')->get();
        $categories = $this->getItemCategories();

        return view('warehouse-transactions.edit', compact('warehouseTransaction', 'warehouses', 'projects', 'categories'));
    }

    public function update(Request $request, WarehouseTransaction $warehouseTransaction)
    {
        $request->merge([
            'transaction_date' => jalaliToGregorianDate($request->input('transaction_date')),
        ]);

        $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'project_id' => 'nullable|exists:projects,id',
            'type' => 'required|in:in,out',
            'item_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
            'category' => 'required|string|max:255',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string',
            'reference_number' => 'nullable|string|max:255',
        ]);

        $warehouseTransaction->update($request->all());

        return redirect()->route('warehouse-transactions.index')
            ->with('success', 'تراکنش انبار با موفقیت ویرایش شد!');
    }

    public function destroy(WarehouseTransaction $warehouseTransaction)
    {
        $warehouseTransaction->delete();

        return redirect()->route('warehouse-transactions.index')
            ->with('success', 'تراکنش انبار با موفقیت حذف شد!');
    }

    // دسته‌بندی‌های کالا
    public function availableItems(Warehouse $warehouse)
    {
        $items = WarehouseTransaction::query()
            ->where('warehouse_id', $warehouse->id)
            ->select('item_name', 'category')
            ->selectRaw("SUM(CASE WHEN type = 'in' THEN quantity ELSE -quantity END) as quantity")
            ->whereNotNull('item_name')
            ->groupBy('item_name', 'category')
            ->having('quantity', '>', 0)
            ->orderBy('item_name')
            ->get()
            ->mapWithKeys(function ($item) {
                return [
                    $item->item_name => [
                        'quantity' => (int) $item->quantity,
                        'category' => $item->category ?: 'عمومی',
                    ],
                ];
            });

        return response()->json($items);
    }

    private function getItemCategories()
    {
        return [
            'مصالح ساختمانی',
            'تجهیزات الکتریکی',
            'لوازم اداری',
            'نرم‌افزار',
            'تجهیزات کامپیوتری',
            'ابزارآلات',
            'مواد مصرفی',
            'سایر'
        ];
    }


    public function getLastPrices(Request $request)
    {
        try {
            $itemName = $request->get('item_name');
            $warehouseId = $request->get('warehouse_id');

            if (!$itemName || !$warehouseId) {
                return response()->json([
                    'success' => false,
                    'message' => 'پارامترهای لازم ارسال نشده'
                ]);
            }

            // پیدا کردن آخرین تراکنش ورودی برای این کالا در این انبار
            $lastTransaction = WarehouseTransaction::where('item_name', $itemName)
                ->where('warehouse_id', $warehouseId)
                ->where('type', 'in')
                ->orderBy('transaction_date', 'desc')
                ->orderBy('created_at', 'desc')
                ->first();

            if ($lastTransaction) {
                return response()->json([
                    'success' => true,
                    'prices' => [
                        'unit_price_irr' => $lastTransaction->unit_price_irr,
                        'unit_price_usd' => $lastTransaction->unit_price_usd,
                        'exchange_rate' => $lastTransaction->exchange_rate,
                    ],
                    'message' => 'قیمت‌ها از آخرین تراکنش ورودی بارگذاری شد'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'هیچ تراکنش ورودی برای این کالا یافت نشد'
            ]);

        } catch (\Exception $e) {
            \Log::error('Error in getLastPrices: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'خطا در دریافت قیمت‌ها'
            ], 500);
        }
    }

}
