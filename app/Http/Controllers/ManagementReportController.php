<?php

namespace App\Http\Controllers;

use App\Models\FinancialTransaction;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Salary;
use App\Models\Warehouse;
use App\Models\WarehouseTransaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagementReportController extends Controller
{
    public function index(): View
    {
        $groups = [
            [
                'title' => 'گزارش‌های مالی',
                'description' => 'ترازها، سود و زیان، جریان نقد و تحلیل درآمد و هزینه',
                'reports' => [
                    [
                        'title' => 'تراز آزمایشی مالی',
                        'description' => 'نمای بدهکار و بستانکار کل پروژه‌ها، حقوق، هزینه‌ها و درآمدها',
                        'route' => route('management-reports.trial-balance'),
                        'status' => 'آماده',
                    ],
                ],
            ],
            [
                'title' => 'گزارش‌های انبار',
                'description' => 'موجودی، گردش کالا، مصرف پروژه و ارزش ریالی انبار',
                'reports' => [
                    [
                        'title' => 'کاردکس انبار',
                        'description' => 'گردش ورود و خروج کالا با مانده تعدادی و ریالی',
                        'route' => route('management-reports.warehouse-cardex'),
                        'status' => 'آماده',
                    ],
                    [
                        'title' => 'موجودی انبار',
                        'description' => 'مانده موجودی کالاها بر اساس انبار، دسته و پروژه',
                        'route' => route('management-reports.warehouse-inventory'),
                        'status' => 'آماده',
                    ],
                ],
            ],
            [
                'title' => 'گزارش‌های فروش',
                'description' => 'درآمد پروژه‌ها، فروش خدمات/محصولات و روندهای فروش',
                'reports' => [],
            ],
            [
                'title' => 'گزارش‌های مدیریتی',
                'description' => 'داشبوردهای خلاصه، سودآوری پروژه‌ها و شاخص‌های کلیدی',
                'reports' => [],
            ],
        ];

        return view('management-reports.index', compact('groups'));
    }

    public function trialBalance(): View
    {
        return view('management-reports.trial-balance', $this->trialBalanceData());
    }

    public function printTrialBalance(): View
    {
        return view('management-reports.print.trial-balance', $this->trialBalanceData() + [
            'reportTitle' => 'تراز آزمایشی مالی',
            'backRoute' => route('management-reports.trial-balance', request()->query()),
        ]);
    }

    public function warehouseCardex(Request $request): View
    {
        return view('management-reports.warehouse-cardex', $this->warehouseCardexData($request));
    }

    public function printWarehouseCardex(Request $request): View
    {
        return view('management-reports.print.warehouse-cardex', $this->warehouseCardexData($request) + [
            'reportTitle' => 'کاردکس انبار',
            'backRoute' => route('management-reports.warehouse-cardex', $request->query()),
        ]);
    }

    public function warehouseInventory(Request $request): View
    {
        return view('management-reports.warehouse-inventory', $this->warehouseInventoryData($request));
    }

    public function printWarehouseInventory(Request $request): View
    {
        return view('management-reports.print.warehouse-inventory', $this->warehouseInventoryData($request) + [
            'reportTitle' => 'موجودی انبار',
            'backRoute' => route('management-reports.warehouse-inventory', $request->query()),
        ]);
    }

    private function trialBalanceData(): array
    {
        $financialIncome = (float) FinancialTransaction::where('type', 'income')->sum('amount');
        $financialExpense = (float) FinancialTransaction::where('type', 'expense')->sum('amount');
        $salaryExpense = (float) Salary::sum('final_salary');
        $salaryPayments = (float) Payment::sum('amount');
        $warehouseIn = (float) WarehouseTransaction::where('type', 'in')->sum('total_amount');
        $warehouseOut = (float) WarehouseTransaction::where('type', 'out')->sum('total_amount');

        $rows = collect([
            [
                'code' => '1101',
                'title' => 'نقد و بانک / دریافتنی پروژه‌ها',
                'debit' => $financialIncome,
                'credit' => $financialExpense + $salaryPayments + $warehouseIn,
            ],
            [
                'code' => '1201',
                'title' => 'موجودی انبار',
                'debit' => $warehouseIn,
                'credit' => $warehouseOut,
            ],
            [
                'code' => '2101',
                'title' => 'حقوق و دستمزد پرداختنی',
                'debit' => $salaryPayments,
                'credit' => $salaryExpense,
            ],
            [
                'code' => '4101',
                'title' => 'درآمدهای ثبت شده پروژه‌ها',
                'debit' => 0,
                'credit' => $financialIncome,
            ],
            [
                'code' => '5101',
                'title' => 'هزینه‌های ثبت شده مالی',
                'debit' => $financialExpense,
                'credit' => 0,
            ],
            [
                'code' => '5201',
                'title' => 'هزینه حقوق و دستمزد',
                'debit' => $salaryExpense,
                'credit' => 0,
            ],
            [
                'code' => '5301',
                'title' => 'هزینه مصرف/خروج انبار پروژه‌ها',
                'debit' => $warehouseOut,
                'credit' => 0,
            ],
        ])->filter(fn ($row) => ((float) $row['debit']) !== 0.0 || ((float) $row['credit']) !== 0.0)
            ->values();

        $totals = [
            'debit' => (float) $rows->sum('debit'),
            'credit' => (float) $rows->sum('credit'),
        ];

        $summary = [
            'income' => $financialIncome,
            'financial_expense' => $financialExpense,
            'salary_expense' => $salaryExpense,
            'warehouse_expense' => $warehouseOut,
            'net_profit' => $financialIncome - $financialExpense - $salaryExpense - $warehouseOut,
            'is_balanced' => round($totals['debit'], 2) === round($totals['credit'], 2),
        ];

        return compact('rows', 'totals', 'summary');
    }

    private function warehouseCardexData(Request $request): array
    {
        $query = $this->filteredWarehouseTransactions($request)
            ->orderBy('transaction_date')
            ->orderBy('id');

        $totalMatches = (clone $query)->count();
        $isLimited = $totalMatches > 500;
        $transactions = $query->limit(500)->get();
        $balances = [];

        $rows = $transactions->map(function (WarehouseTransaction $transaction) use (&$balances) {
            $balanceKey = implode('|', [
                $transaction->warehouse_id,
                $transaction->item_name,
                $transaction->category,
                $transaction->project_id ?: 'none',
            ]);

            $balances[$balanceKey] ??= ['quantity' => 0, 'value' => 0];

            $quantityIn = $transaction->type === 'in' ? (int) $transaction->quantity : 0;
            $quantityOut = $transaction->type === 'out' ? (int) $transaction->quantity : 0;
            $valueIn = $transaction->type === 'in' ? (float) $transaction->total_amount : 0;
            $valueOut = $transaction->type === 'out' ? (float) $transaction->total_amount : 0;

            $balances[$balanceKey]['quantity'] += $quantityIn - $quantityOut;
            $balances[$balanceKey]['value'] += $valueIn - $valueOut;

            return [
                'transaction' => $transaction,
                'quantity_in' => $quantityIn,
                'quantity_out' => $quantityOut,
                'balance_quantity' => $balances[$balanceKey]['quantity'],
                'balance_value' => $balances[$balanceKey]['value'],
            ];
        });

        $summary = [
            'quantity_in' => $rows->sum('quantity_in'),
            'quantity_out' => $rows->sum('quantity_out'),
            'balance_quantity' => collect($balances)->sum('quantity'),
            'balance_value' => collect($balances)->sum('value'),
        ];

        return $this->warehouseReportData($request) + compact(
            'rows',
            'summary',
            'isLimited',
            'totalMatches'
        );
    }

    private function warehouseInventoryData(Request $request): array
    {
        $aggregates = $this->filteredWarehouseTransactions($request, false)
            ->selectRaw("
                warehouse_id,
                project_id,
                item_name,
                category,
                SUM(CASE WHEN type = 'in' THEN quantity ELSE 0 END) as quantity_in,
                SUM(CASE WHEN type = 'out' THEN quantity ELSE 0 END) as quantity_out,
                SUM(CASE WHEN type = 'in' THEN total_amount ELSE 0 END) as value_in,
                SUM(CASE WHEN type = 'out' THEN total_amount ELSE 0 END) as value_out
            ")
            ->groupBy('warehouse_id', 'project_id', 'item_name', 'category')
            ->orderBy('warehouse_id')
            ->orderBy('item_name')
            ->get();

        $warehousesById = Warehouse::whereIn('id', $aggregates->pluck('warehouse_id')->filter()->unique())->get()->keyBy('id');
        $projectsById = Project::whereIn('id', $aggregates->pluck('project_id')->filter()->unique())->get()->keyBy('id');

        $rows = $aggregates->map(function ($row) use ($warehousesById, $projectsById) {
            $quantityIn = (int) $row->quantity_in;
            $quantityOut = (int) $row->quantity_out;
            $valueIn = (float) $row->value_in;
            $valueOut = (float) $row->value_out;
            $balanceQuantity = $quantityIn - $quantityOut;
            $balanceValue = $valueIn - $valueOut;

            return [
                'warehouse' => $warehousesById->get($row->warehouse_id),
                'project' => $projectsById->get($row->project_id),
                'item_name' => $row->item_name,
                'category' => $row->category,
                'quantity_in' => $quantityIn,
                'quantity_out' => $quantityOut,
                'balance_quantity' => $balanceQuantity,
                'balance_value' => $balanceValue,
                'average_price' => $balanceQuantity !== 0 ? $balanceValue / $balanceQuantity : 0,
            ];
        })
            ->filter(fn ($row) => !$request->boolean('only_available') || $row['balance_quantity'] > 0)
            ->values();

        $totalMatches = $rows->count();
        $isLimited = $totalMatches > 1000;
        $rows = $rows->take(1000)->values();

        $summary = [
            'items_count' => $rows->count(),
            'balance_quantity' => $rows->sum('balance_quantity'),
            'balance_value' => $rows->sum('balance_value'),
        ];

        return $this->warehouseReportData($request) + compact(
            'rows',
            'summary',
            'isLimited',
            'totalMatches'
        );
    }

    private function filteredWarehouseTransactions(Request $request, bool $withRelations = true)
    {
        $query = $withRelations
            ? WarehouseTransaction::with(['warehouse', 'project'])
            : WarehouseTransaction::query();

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
                $query->where('transaction_date', '>=', $startDate);
            }
        }

        if ($request->filled('end_date')) {
            $endDate = jalaliToGregorianDate($request->end_date);
            if ($endDate) {
                $query->where('transaction_date', '<=', $endDate);
            }
        }

        return $query;
    }

    private function warehouseReportData(Request $request): array
    {
        return [
            'warehouses' => Warehouse::orderBy('name')->get(),
            'projects' => Project::orderBy('name')->get(),
            'categories' => WarehouseTransaction::query()
                ->select('category')
                ->whereNotNull('category')
                ->distinct()
                ->orderBy('category')
                ->pluck('category'),
            'dateErrors' => [
                'start_date' => $request->filled('start_date') && !jalaliToGregorianDate($request->start_date) ? 'تاریخ شروع معتبر نیست.' : null,
                'end_date' => $request->filled('end_date') && !jalaliToGregorianDate($request->end_date) ? 'تاریخ پایان معتبر نیست.' : null,
            ],
        ];
    }
}
