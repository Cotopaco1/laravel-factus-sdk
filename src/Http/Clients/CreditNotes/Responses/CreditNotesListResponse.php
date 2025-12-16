<?php

namespace Cotopaco\Factus\Http\Clients\CreditNotes\Responses;

use Cotopaco\Factus\Http\HttpResponse;
use Illuminate\Http\Client\Response;

class CreditNotesListResponse extends HttpResponse
{
    public array $data;

    public int $total;

    public int $per_page;

    public int $current_page;

    public int $last_page;

    public int $from;

    public int $to;

    public array $links;

    public function __construct(Response $response)
    {
        parent::__construct($response);

        $responseData = $this->rawData['data'] ?? [];

        // Map credit notes data
        $this->data = $responseData['data'] ?? [];

        // Map pagination data
        $pagination = $responseData['pagination'] ?? [];
        $this->total = $pagination['total'] ?? 0;
        $this->per_page = $pagination['per_page'] ?? 0;
        $this->current_page = $pagination['current_page'] ?? 0;
        $this->last_page = $pagination['last_page'] ?? 0;
        $this->from = $pagination['from'] ?? 0;
        $this->to = $pagination['to'] ?? 0;
        $this->links = $pagination['links'] ?? [];
    }

    /**
     * Get credit notes as array
     */
    public function getCreditNotes(): array
    {
        return $this->data;
    }

    /**
     * Get total number of credit notes
     */
    public function getTotal(): int
    {
        return $this->total;
    }

    /**
     * Check if there is a next page
     */
    public function hasNextPage(): bool
    {
        return $this->current_page < $this->last_page;
    }

    /**
     * Check if there is a previous page
     */
    public function hasPreviousPage(): bool
    {
        return $this->current_page > 1;
    }

    /**
     * Get next page URL
     */
    public function getNextPageUrl(): ?string
    {
        foreach ($this->links as $link) {
            if (($link['label'] ?? '') === 'Siguiente &raquo;' && isset($link['url'])) {
                return $link['url'];
            }
        }

        return null;
    }

    /**
     * Get previous page URL
     */
    public function getPreviousPageUrl(): ?string
    {
        foreach ($this->links as $link) {
            if (($link['label'] ?? '') === '&laquo; Anterior' && isset($link['url'])) {
                return $link['url'];
            }
        }

        return null;
    }

    /**
     * Get pagination info
     */
    public function getPaginationInfo(): array
    {
        return [
            'total' => $this->total,
            'per_page' => $this->per_page,
            'current_page' => $this->current_page,
            'last_page' => $this->last_page,
            'from' => $this->from,
            'to' => $this->to,
        ];
    }

    /**
     * Get credit notes with successful status only
     */
    public function getSuccessfulCreditNotes(): array
    {
        return array_filter($this->data, fn ($creditNote) => $creditNote['status'] === 1);
    }

    /**
     * Get credit notes with errors only
     */
    public function getFailedCreditNotes(): array
    {
        return array_filter($this->data, fn ($creditNote) => $creditNote['status'] === 0);
    }

    /**
     * Get credit notes by correction concept code
     */
    public function getCreditNotesByCorrectionConcept(int $conceptCode): array
    {
        return array_filter($this->data, function ($creditNote) use ($conceptCode) {
            return ($creditNote['correction_concept']['code'] ?? null) === $conceptCode;
        });
    }

    /**
     * Get credit notes by operation type code
     */
    public function getCreditNotesByOperationType(string $operationType): array
    {
        return array_filter($this->data, function ($creditNote) use ($operationType) {
            return ($creditNote['operation_type']['code'] ?? null) === $operationType;
        });
    }
}
