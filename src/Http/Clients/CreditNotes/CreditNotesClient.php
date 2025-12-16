<?php

namespace Cotopaco\Factus\Http\Clients\CreditNotes;

use Cotopaco\Factus\DTO\CreditNote;
use Cotopaco\Factus\Http\Clients\CreditNotes\Responses\CreditNotesListResponse;
use Cotopaco\Factus\Http\FactusHttpClient;

class CreditNotesClient extends FactusHttpClient
{
    public function CreateAndValidated(CreditNote $creditNote)
    {
        $this->handleError(function () use ($creditNote) {
            $response = $this->jsonClient()->post('/credit-notes/validate', $creditNote->toArray());
            dd($response->json());
        });
    }

    /**
     * @param  array  $filters  Filtros a convertir en queryStrings
     * */
    public function list(array $filters = []): CreditNotesListResponse
    {
        return $this->handleError(function () use ($filters) {

            $url = '/credit-notes';
            if (! empty($filters)) {
                $url .= '?'.http_build_query($filters);
            }

            $response = $this->jsonClient()->get($url);

            return new CreditNotesListResponse($response);
        });
    }
}
