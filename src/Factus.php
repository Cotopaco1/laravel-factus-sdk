<?php

namespace Cotopaco\Factus;

use Cotopaco\Factus\Http\Clients\CreditNotes\CreditNotesClient;
use Cotopaco\Factus\Http\Clients\Invoice\InvoiceClient;

class Factus
{
    public function __construct(
        public InvoiceClient $invoice
    ) {}/**/

    /**
     * Get invoice client
     * */
    public function invoice(): InvoiceClient
    {
        return $this->invoice;
    }

    public function creditNotes() : CreditNotesClient
    {
        return app(CreditNotesClient::class);
    }
}
