<?php

use Cotopaco\Factus\DTO\Customer;
use Cotopaco\Factus\DTO\Invoice;
use Cotopaco\Factus\DTO\InvoiceItem;
use Cotopaco\Factus\Tests\TestCase;

uses(TestCase::class)->in(__DIR__);
pest()->beforeEach(function(){

    $this->customer = new Customer(
        identificationDocumentId: 3,
        identification: '123456789',
        legalOrganizationId: 1,
        tributeId: 18,
        dv: 0,
        company: 'Empresa Test',
        tradeName: 'Test Trade',
        names: 'Cliente de Prueba',
        address: 'Calle 123 #45-67',
        email: 'test@example.com',
        phone: '3001234567',
        municipalityId: 1
    );

    $this->invoiceItem = new InvoiceItem(
        codeReference: 'PROD-001',
        name: 'Producto de Prueba',
        quantity: 2,
        discountRate: 0.0,
        price: 100000.0,
        taxRate: 19.0,
        unitMeasureId: 70,
        standardCodeId: 1,
        isExclude: 0,
        tributeId: 1
    );


})->in('./Integration');

