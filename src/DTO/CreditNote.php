<?php

namespace Cotopaco\Factus\DTO;

class CreditNote
{
    public function __construct(

        public int|string $correctionConceptCode,
        public int|string $customizationId,
        /** @var array<InvoiceItem> */
        public array      $items,
        public Customer   $customer,
        public string     $referenceCode,
        public int        $paymentForm = 1,
        public int        $paymentMethodCode = 10,
        public string     $operationType = '10',
        public bool       $sendEmail = true,
        public ?string    $billId = null,
        public ?int       $numberingRangeId = null,
        public ?string    $document = null,
        public ?string    $observation = null,
        public ?string    $paymentDueDate = null,
        public ?array     $orderReference = null,
        public ?array     $relatedDocuments = null,
        public ?array     $billingPeriod = null,
        public ?array     $establishment = null,
        public ?array     $allowanceCharges = null,
    )
    {
    }

    public function toArray(): array
    {
        return array_filter([
            'numbering_range_id' => $this->numberingRangeId,
            'document' => $this->document,
            'reference_code' => $this->referenceCode,
            'observation' => $this->observation,
            'payment_form' => $this->paymentForm,
            'payment_due_date' => $this->paymentDueDate,
            'payment_method_code' => $this->paymentMethodCode,
            'operation_type' => $this->operationType,
            'order_reference' => $this->orderReference,
            'send_email' => $this->sendEmail,
            'related_documents' => $this->relatedDocuments,
            'billing_period' => $this->billingPeriod,
            'establishment' => $this->establishment,
            'customer' => $this->customer->toArray(),
            'items' => array_map(fn(InvoiceItem $item) => $item->toArray(), $this->items),
            'allowance_charges' => $this->allowanceCharges,
            'correction_concept_code' => $this->correctionConceptCode,
            'customization_id' => $this->customizationId,
            'bill_id'    =>$this->billId,
        ], fn($value) => $value !== null);
    }

    /**
     * Create DTO from array
     */
    public static function fromArray(array $data): self
    {
        return new self(
            correctionConceptCode:  $data['correction_concept_code'],
            customizationId: $data['customization_id'],
            items: InvoiceItem::manyFromArray($data['items']),
            customer: Customer::fromArray($data['customer']),
            referenceCode: $data['reference_code'],
            paymentForm: $data['payment_form'] ?? 1,
            paymentMethodCode: $data['payment_method_code'] ?? 10,
            operationType: $data['operation_type'] ?? '10',
            sendEmail: $data['send_email'] ?? true,
            billId:  $data['bill_id'] ?? null,
            numberingRangeId: $data['numbering_range_id'] ?? null,
            document: $data['document'] ?? null,
            observation: $data['observation'] ?? null,
            paymentDueDate: $data['payment_due_date'] ?? null,
            orderReference: $data['order_reference'] ?? null,
            relatedDocuments: $data['related_documents'] ?? null,
            billingPeriod: $data['billing_period'] ?? null,
            establishment: $data['establishment'] ?? null,
            allowanceCharges: $data['allowance_charges'] ?? null,
        );
    }
}
