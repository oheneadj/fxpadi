<?php

namespace App\Livewire\Transactions;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class TransactionList extends Component
{
    use WithPagination;

    #[On('refreshTransactionList')]
    public function refresh() {}

    public $search = '';
    public $type = '';

    protected $queryString = ['search', 'type'];

    public function render()
    {
        $transactions = \App\Models\Transaction::with(['asset', 'location'])
            ->when($this->search, function($query) {
                $query->whereHas('asset', function($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                      ->orWhere('symbol', 'like', "%{$this->search}%");
                });
            })
            ->when($this->type, function($query) {
                $query->where('type', $this->type);
            })
            ->orderBy('transaction_date', 'desc')
            ->paginate(10);

        return view('livewire.transactions.transaction-list', [
            'transactions' => $transactions
        ]);
    }
}
