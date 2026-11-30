<?php

namespace App\Livewire;


use App\Services\StripeService;

use Livewire\Component;



new class extends Component
{
   public string $invoiceId;

    protected StripeService $stripe;

    public function boot(StripeService $stripe): void
    {
        $this->stripe = $stripe;
    }

    public function mount(string $invoiceId): void
    {
        $this->invoiceId = $invoiceId;
    }

    public function downloadInvoice()
    {
       
        $invoice = $this->stripe->getInvoice($this->invoiceId);

        if (!$invoice->invoice_pdf) {
            $this->addError('invoice', 'Invoice PDF is not available.');
            return;
        }

        return redirect()->away($invoice->invoice_pdf);
    }
};
?>


<div>
    <button
        wire:click="downloadInvoice"
        wire:loading.attr="disabled"
        wire:target="downloadInvoice"
        class="btn btn-primary"
    >
        <span wire:loading.remove wire:target="downloadInvoice">
            <i class="bi bi-download me-1"></i>
            Download Invoice
        </span>

        <span wire:loading wire:target="downloadInvoice">
            Downloading...
        </span>
    </button>

    @error('invoice')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
    @enderror
</div>
