<?php

namespace App\Livewire\Reports;

use App\Models\Project;
use App\Models\Warehouse;
use App\Models\WarehouseTransaction;
use Livewire\Component;

class WarehouseCardex extends Component
{
    private const MAX_ROWS = 500;

    public string $warehouseId = '';
    public string $projectId = '';
    public string $type = '';
    public string $category = '';
    public string $itemName = '';
    public string $startDate = '';
    public string $endDate = '';
    public string $referenceNumber = '';
    public string $description = '';
    public array $dateErrors = [];
    public bool $isLimited = false;
    public int $totalMatches = 0;

    protected $queryString = [
        'warehouseId' => ['as' => 'warehouse_id', 'except' => ''],
        'projectId' => ['as' => 'project_id', 'except' => ''],
        'type' => ['except' => ''],
        'category' => ['except' => ''],
        'itemName' => ['as' => 'item_name', 'except' => ''],
        'startDate' => ['as' => 'start_date', 'except' => ''],
        'endDate' => ['as' => 'end_date', 'except' => ''],
        'referenceNumber' => ['as' => 'reference_number', 'except' => ''],
        'description' => ['except' => ''],
    ];

    public function clearFilters(): void
    {
        $this->reset([
            'warehouseId',
            'projectId',
            'type',
            'category',
            'itemName',
            'startDate',
            'endDate',
            'referenceNumber',
            'description',
        ]);
        $this->dateErrors = [];
        $this->isLimited = false;
        $this->totalMatches = 0;
    }

    public function render()
    {
        $query = $this->filteredQuery()
            ->orderBy('transaction_date')
            ->orderBy('id');

        $this->totalMatches = (clone $query)->count();
        $this->isLimited = $this->totalMatches > self::MAX_ROWS;

        $transactions = $query
            ->limit(self::MAX_ROWS)
            ->get();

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

        return view('livewire.reports.warehouse-cardex', [
            'rows' => $rows,
            'summary' => $summary,
            'warehouses' => Warehouse::orderBy('name')->get(),
            'projects' => Project::orderBy('name')->get(),
            'categories' => $this->categories(),
        ]);
    }

    private function filteredQuery()
    {
        $this->dateErrors = [];
        $query = WarehouseTransaction::with(['warehouse', 'project']);

        if ($this->warehouseId !== '') {
            $query->where('warehouse_id', $this->warehouseId);
        }

        if ($this->projectId !== '') {
            $query->where('project_id', $this->projectId);
        }

        if ($this->type !== '') {
            $query->where('type', $this->type);
        }

        if ($this->itemName !== '') {
            $query->where('item_name', 'like', '%' . $this->itemName . '%');
        }

        if ($this->category !== '') {
            $query->where('category', 'like', '%' . $this->category . '%');
        }

        if ($this->referenceNumber !== '') {
            $query->where('reference_number', 'like', '%' . $this->referenceNumber . '%');
        }

        if ($this->description !== '') {
            $query->where('description', 'like', '%' . $this->description . '%');
        }

        if ($this->startDate !== '') {
            $startDate = jalaliToGregorianDate($this->startDate);
            if ($startDate) {
                $query->where('transaction_date', '>=', $startDate);
            } else {
                $this->dateErrors['startDate'] = 'تاریخ شروع معتبر نیست.';
            }
        }

        if ($this->endDate !== '') {
            $endDate = jalaliToGregorianDate($this->endDate);
            if ($endDate) {
                $query->where('transaction_date', '<=', $endDate);
            } else {
                $this->dateErrors['endDate'] = 'تاریخ پایان معتبر نیست.';
            }
        }

        return $query;
    }

    private function categories()
    {
        return WarehouseTransaction::query()
            ->select('category')
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');
    }
}
