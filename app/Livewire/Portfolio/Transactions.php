<?php

namespace App\Livewire\Portfolio;

use App\Models\Transaction;
use App\Models\Asset;
use App\Models\Location;
use App\Enums\TransactionType;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Transactions extends Component
{
    use WithPagination;

    public $search = '';
    public $typeFilter = '';
    public $assetFilter = '';
    public $dateFrom = '';
    public $dateTo = '';
    
    // Create/Edit form
    public $showModal = false;
    public $editingTransactionId = null;
    public $asset_id;
    public $type = 'buy';
    public $location_id;
    public $quantity;
    public $price_per_unit;
    public $fee = 0;
    public $transaction_date;
    public $notes;
    public $assetType = 'crypto';
    
    // Delete confirmation
    public $showDeleteModal = false;
    public $deletingTransactionId = null;

    protected $queryString = ['search', 'typeFilter', 'assetFilter', 'dateFrom', 'dateTo'];

    protected $listeners = ['asset-selected' => 'setAsset'];

    public function rules()
    {
        return [
            'asset_id' => 'required|exists:assets,id',
            'type' => 'required|string',
            'location_id' => 'required|exists:locations,id',
            'quantity' => 'required|numeric|min:0.00000001',
            'price_per_unit' => 'required|numeric|min:0',
            'fee' => 'nullable|numeric|min:0',
            'transaction_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ];
    }
    
    public function mount()
    {
        $this->transaction_date = now()->format('Y-m-d\TH:i');
    }

    public function create()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function resetForm()
    {
        $this->editingTransactionId = null;
        $this->asset_id = '';
        $this->type = 'buy';
        $this->location_id = '';
        $this->quantity = '';
        $this->price_per_unit = '';
        $this->fee = 0;
        $this->transaction_date = now()->format('Y-m-d\TH:i');
        $this->notes = '';
    }

    #[\Livewire\Attributes\On('asset-selected')] 
    public function setAsset($id)
    {
        $this->asset_id = $id;
    }

    public function save(\App\Services\PnlService $pnlService, \App\Services\TransactionServiceInterface $transactionService)
    {
        $this->validate();

        $data = [
            'user_id' => Auth::id(),
            'asset_id' => $this->asset_id,
            'type' => $this->type,
            'location_id' => $this->location_id,
            'quantity' => $this->quantity,
            'price_per_unit' => $this->price_per_unit,
            'fee' => $this->fee ?? 0,
            'transaction_date' => $this->transaction_date,
            'notes' => $this->notes,
            'total_cost' => ($this->quantity * $this->price_per_unit) + ($this->fee ?? 0),
        ];

        if ($this->editingTransactionId) {
            $transaction = Transaction::find($this->editingTransactionId);
            $transaction->update($data);
            
            // Re-calculate P&L if it's a sell
            if ($transaction->type === TransactionType::SELL) {
                $pnlData = $pnlService->calculateRealizedPnl($transaction);
                $transaction->update($pnlData);
            }
            
            // Trigger holding update via service (assuming service has update method or we call calculator directly)
            // For now, simpler to just trigger recalculation
             app(\App\Services\PortfolioCalculatorInterface::class)->recalculatePortfolioValues();

            $message = 'Transaction updated successfully.';
        } else {
            // Use TransactionService to ensure holdings are updated
            $transaction = $transactionService->createTransaction($data);
            
            // Calculate P&L if it's a sell
            if ($transaction->type === TransactionType::SELL) {
                $pnlData = $pnlService->calculateRealizedPnl($transaction);
                $transaction->update($pnlData);
            }

            $message = 'Transaction added successfully.';
        }

        $this->showModal = false;
        $this->dispatch('transaction-saved');
        $this->dispatch('refreshDashboard'); 
        $this->dispatch('notify', $message);
    }

    public function edit(Transaction $transaction)
    {
        $this->editingTransactionId = $transaction->id;
        $this->asset_id = $transaction->asset_id;
        $this->type = $transaction->type->value;
        $this->location_id = $transaction->location_id;
        $this->quantity = $transaction->quantity;
        $this->price_per_unit = $transaction->price_per_unit;
        $this->fee = $transaction->fee;
        $this->transaction_date = $transaction->transaction_date->format('Y-m-d\TH:i');
        $this->notes = $transaction->notes;
        $this->showModal = true;
    }

    public function confirmDelete($transactionId)
    {
        $this->deletingTransactionId = $transactionId;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        if ($this->deletingTransactionId) {
            $transaction = Transaction::find($this->deletingTransactionId);
            if ($transaction && $transaction->user_id === Auth::id()) {
                $transaction->delete();
                $this->dispatch('notify', 'Transaction deleted successfully.');
                $this->dispatch('refreshDashboard');
            }
        }
        $this->showDeleteModal = false;
        $this->deletingTransactionId = null;
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->deletingTransactionId = null;
    }

    public function render()
    {
        $query = Transaction::where('user_id', Auth::id())
            ->with(['asset', 'location']);

        if ($this->search) {
            $query->whereHas('asset', function ($q) {
                $q->where('symbol', 'like', '%' . $this->search . '%')
                  ->orWhere('name', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->typeFilter) {
            $query->where('type', $this->typeFilter);
        }

        if ($this->assetFilter) {
            $query->where('asset_id', $this->assetFilter);
        }
        
        if ($this->dateFrom) {
            $query->whereDate('transaction_date', '>=', $this->dateFrom);
        }
        
        if ($this->dateTo) {
            $query->whereDate('transaction_date', '<=', $this->dateTo);
        }

        return view('livewire.portfolio.transactions', [
            'transactions' => $query->latest('transaction_date')->paginate(10),
            'assets' => Asset::orderBy('symbol')->get(),
            'locations' => Location::where('user_id', Auth::id())->get(),
            'types' => TransactionType::cases(),
        ])->layout('components.layouts.app');
    }
}
