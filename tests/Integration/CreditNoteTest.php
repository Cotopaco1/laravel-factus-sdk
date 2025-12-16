<?php


use Cotopaco\Factus\DTO\CreditNote;
use Cotopaco\Factus\DTO\InvoiceItem;
use Cotopaco\Factus\Factus;

describe("Credit Note Tests", function(){

    it("create and validate a creditNote", function(){
       $factus = app(Factus::class);


       $creditNoteDto = new CreditNote(
           correctionConceptCode: 1,
           customizationId: 22,
           items : [$this->invoiceItem],
           customer: $this->customer,
           referenceCode: 'TEST-'.time(),
           sendEmail: false,
           billingPeriod: ['start_date' => '12-2-2025', 'end_date' => '12-3-2025']
           //billId: 'SETP990018849'
       );

       $factus->creditNotes()->CreateAndValidated($creditNoteDto);

    })->group('creditnote.store');

    it("List credit notes", function(){
        $factus = app(Factus::class);

        $factus->creditNotes()->list();
    })->group('creditnote.list');

})->group('creditnote');
