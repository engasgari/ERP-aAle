<?php

namespace App\Livewire\Reports;

use App\Models\Project;
use App\Models\Warehouse;
use App\Models\WarehouseTransaction;
use Livewire\Component;

class WarehouseInventory extends Component
{
    private const MAX_ROWS = 1000;

    public string $warehouseId = '';
    public string $projectId = '';
    public string $type = '';
    public string $category = '';
    public string $itemName = '';
    public string $startDate = '';
    public string $endDate = '';
    public string $referenceNumber = '';
    public string $description = '';
    public bool $onlyAvailable = false;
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
        'onlyAvailable' => ['as' => 'only_available', 'except' => false],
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
            'onlyAvailable',
        ]);
        $this->dateErrors = [];
        $this->isLimited = false;
        $this->totalMatches = 0;
    }

    public function render()
    {
        $aggregates = $this->filteredQuery()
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

        $rows = $aggregates
            ->map(function ($row) use ($warehousesById, $projectsById) {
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
            ->filter(fn ($row) => !$this->onlyAvailable || $row['balance_quantity'] > 0)
            ->values();

        $this->totalMatches = $rows->count();
        $this->isLimited = $this->totalMatches > self::MAX_ROWS;
        $rows = $rows->take(self::MAX_ROWS)->values();

        $summary = [
            'items_count' => $rows->count(),
            'balance_quantity' => $rows->sum('balance_quantity'),
            'balance_value' => $rows->sum('balance_value'),
        ];

        return view('livewire.reports.warehouse-inventory', [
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
        $query = WarehouseTransaction::query();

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
