<?php

namespace App\Filament\Pages;

use App\Models\Order;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Illuminate\Support\Collection;
use Filament\Tables\Contracts\HasTable;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;

// app/Filament/Pages/PaymentPartitions.php
namespace App\Filament\Pages;

use App\Models\Order;
use Filament\Pages\Page;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class PaymentPartitions extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'icon-payment_partitions';
    protected string $view = 'filament.pages.payment-partitions';


    // Pagination properties
    public int $perPage = 25;
    public array $perPageOptions = [10, 15, 25, 50, 100];
    public array $partitions = [];
    public int $totalPartitions = 0;
    public int $currentPage = 1;
    public $statusFilter = '';
    public $dateFrom = '';
    public $dateTo = '';
    public static function getNavigationGroup(): ?string
    {
        return trans('extra_dash.account_statement');
    }
    public static function getNavigationLabel(): string
    {
        return trans('extra_dash.payment_partition');
    }
    public static function getPluralModelLabel(): string
    {
        return trans('extra_dash.payment_partition');
    }

    public function getTitle(): string
    {
        return trans('extra_dash.payment_partition');
    }
    public function mount()
    {
        $this->loadPartitions();
    }

    protected function loadPartitions()
    {
        $orders = auth()->user()->client->orders()
            ->whereNotNull('payment_partitions')
            ->whereJsonLength('payment_partitions', '>', 0)
            ->orderBy('created_at', 'desc')
            ->get();

            $allPartitions = $orders->flatMap(function (Order $order) {
                return collect($order->payment_partitions)
                    ->when($this->statusFilter && $this->statusFilter != 'all', function($collection) {
                        return $collection->where('status', $this->statusFilter);
                    })
                    ->when($this->dateFrom || $this->dateTo, function($collection) {
                        return $collection->filter(function($partition) {
                            if (!$partition['date']) return false;
                            
                            $date = \Carbon\Carbon::parse($partition['date']);
                            $fromValid = !$this->dateFrom || $date->gte($this->dateFrom);
                            $toValid = !$this->dateTo || $date->lte($this->dateTo);
                            
                            return $fromValid && $toValid;
                        });
                    })
                    ->map(function ($partition) use ($order) {
                        return [
                            'order_id' =>$order->id,
                            'order_name' =>$order->name,
                            'amount' => (float)($partition['amount'] ?? 0),
                            'status' => $partition['status'] ?? 'pending',
                            'date' => $partition['date'] ?? null,
                            'currency' => $order->currency->name ?? 'usd',
                            // Add original order created_at for secondary sorting
                            'order_created_at' => $order->created_at,
                        ];
                    });
            })
            // Sort by date (newest to oldest)
            ->sortBy(function ($partition) {
                // First try to use the partition date
                if (!empty($partition['date'])) {
                    return \Carbon\Carbon::parse($partition['date']);
                }
                // Fall back to order creation date if partition date is empty
                return \Carbon\Carbon::parse($partition['order_created_at']);
            })
            ->values(); // Reset keys after sorting
        

        $this->totalPartitions = $allPartitions->count();
        $offset = ($this->currentPage - 1) * $this->perPage;
        $this->partitions = $allPartitions->slice($offset, $this->perPage)->values()->toArray();
    }
    public function resetFilters()
    {
        $this->reset(['statusFilter', 'dateFrom', 'dateTo']);
        $this->currentPage = 1;
        $this->loadPartitions();
    }

    public function updated($property)
    {
        // Reset to first page when any filter changes
        if (in_array($property, ['statusFilter', 'dateFrom', 'dateTo'])) {
            $this->currentPage = 1;
            $this->loadPartitions();
        }
    }
    public function updatedStatusFilter()
    {
        $this->currentPage = 1;
        $this->loadPartitions();
    }
    public function gotoPage($page)
    {
        $this->currentPage = $page;
        $this->loadPartitions();
    }

    public function previousPage()
    {
        if ($this->currentPage > 1) {
            $this->currentPage--;
            $this->loadPartitions();
        }
    }

    public function nextPage()
    {
        if ($this->currentPage < $this->lastPage()) {
            $this->currentPage++;
            $this->loadPartitions();
        }
    }

    public function updatedPerPage()
    {
        $this->currentPage = 1;
        $this->loadPartitions();
    }

    protected function lastPage(): int
    {
        return (int) ceil($this->totalPartitions / $this->perPage);
    }

    // Summary statistics
    public function getTotalAmount(): float
    {
        return collect($this->partitions)->sum('amount');
    }

    public function getPaidAmount(): float
    {
        return collect($this->partitions)
            ->where('status', 'paid')
            ->sum('amount');
    }

    public function getPendingAmount(): float
    {
        return collect($this->partitions)
            ->where('status', 'pending')
            ->sum('amount');
    }

    public function getOverdueCount(): int
    {
        return collect($this->partitions)
            ->where('status', 'pending')
            ->filter(fn ($p) => $p['due_date'] && now()->gt($p['due_date']))
            ->count();
    }
}