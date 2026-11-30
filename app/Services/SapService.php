<?php
namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SapService
{
    private function baseUrl(): string
    {
        return rtrim(config('services.sap.base_url'), '/');
    }

    private function baseUrlV2(): string
    {
        return str_replace('/b1s/v1', '/b1s/v2', $this->baseUrl());
    }

    private function sapHttp()
    {
        return Http::withoutVerifying()
            ->timeout(60)
            ->acceptJson();
    }
    // public function login(): string
    // {
    //     $response = Http::timeout(20)
    //         ->acceptJson()
    //         ->post($this->baseUrl() . '/Login', [
    //             'CompanyDB' => config('services.sap.company_db'),
    //             'UserName'  => config('services.sap.username'),
    //             'Password'  => config('services.sap.password'),
    //         ]);

    //     if (!$response->successful()) {
    //         throw new RuntimeException(
    //             'SAP login failed: HTTP ' . $response->status()
    //         );
    //         // throw new RuntimeException(
    //         //         'SAP login failed: HTTP ' . $response->status()
    //         //         . ' - ' . $response->body()
    //         //     );
    //     }

    //     $sessionId = $response->json('SessionId');

    //     if (!is_string($sessionId) || $sessionId === '') {
    //         throw new RuntimeException('SAP SessionId missing.');
    //     }

    //     Cache::put('sap.session_id', $sessionId, now()->addMinutes(24));

    //     return $sessionId;
    // }

    public function login(): string
{
    $response = $this->sapHttp()
        ->post($this->baseUrl() . '/Login', [
            'CompanyDB' => config('services.sap.company_db'),
            'UserName'  => config('services.sap.username'),
            'Password'  => config('services.sap.password'),
        ]);

    if (!$response->successful()) {
        throw new RuntimeException(
            'SAP login failed: HTTP ' . $response->status()
            . ' - ' . $response->body()
        );
    }

    $sessionId = $response->json('SessionId');

    if (!is_string($sessionId) || $sessionId === '') {
        throw new RuntimeException('SAP SessionId missing.');
    }

    Cache::put('sap.session_id', $sessionId, now()->addMinutes(24));

    return $sessionId;
}

    public function getSessionId(): string
    {
        return Cache::get('sap.session_id') ?? $this->login();
    }

    public function get(string $endpoint): array
    {
        $sessionId = $this->getSessionId();

        $response = $this->sapHttp()
            ->withHeaders([
                'Cookie' => 'B1SESSION=' . $sessionId,
            ])
            ->get($this->baseUrl() . '/' . ltrim($endpoint, '/'));

        if (in_array($response->status(), [401, 403])) {
            Cache::forget('sap.session_id');

            $sessionId = $this->login();

            $response = $this->sapHttp()
                ->acceptJson()
                ->withHeaders([
                    'Cookie' => 'B1SESSION=' . $sessionId,
                ])
                ->get($this->baseUrl() . '/' . ltrim($endpoint, '/'));
        }

        if (!$response->successful()) {
            throw new RuntimeException(
                'SAP API failed: HTTP ' . $response->status()
            );
        }

        return $response->json() ?? [];
    }
    public function getV2(string $endpoint): array
    {
        $sessionId = $this->getSessionId();

        $response = $this->sapHttp()
            ->withHeaders([
                'Cookie' => 'B1SESSION=' . $sessionId,
            ])
            ->get($this->baseUrlV2() . '/' . ltrim($endpoint, '/'));

        if (in_array($response->status(), [401, 403])) {

            Cache::forget('sap.session_id');

            $sessionId = $this->login();

            $response =$this->sapHttp()
                ->withHeaders([
                    'Cookie' => 'B1SESSION=' . $sessionId,
                ])
                ->get($this->baseUrlV2() . '/' . ltrim($endpoint, '/'));
        }

        if (!$response->successful()) {
            throw new RuntimeException(
                'SAP API v2 failed: HTTP ' . $response->status()
            );
        }

        return $response->json() ?? [];
    }

    public function markSyncComplete(
    \App\Models\GateEntry $gateEntry
        ): void {
            $sessionId = $this->getSessionId();

            $gateEntry->update([
                'sap_sync_status' => 'COMPLETE',
                'sap_sync_message' => $sessionId,
            ]);
        }
    // public function getPurchaseOrders(): array
    // {
    //     $data = $this->getV2(
    //         'PurchaseOrders?$select=DocEntry,DocNum,CardCode,CardName,DocDate'
    //     );

    //     return $data['value'] ?? [];
    // }
    public function getPurchaseOrders(): array
{
    $url = config('services.sap.purchase_order_url')
    . '?$select=DocEntry,DocNum,CardCode,CardName,DocDate';

    $response = Http::timeout(60)
        ->acceptJson()
        ->get($url);

    if (!$response->successful()) {
        throw new \RuntimeException(
            'Purchase Order API Error: HTTP '
            . $response->status() . ' - ' . $response->body()
        );
    }

    $data = $response->json();

    if (isset($data['value']) && is_array($data['value'])) {
        return $data['value'];
    }

    if (isset($data['data']) && is_array($data['data'])) {
        return $data['data'];
    }

    return is_array($data) && array_is_list($data)
        ? $data
        : [];
}
    public function getPurchaseOrderDetails(int $docEntry): array
    {
        return $this->getV2("PurchaseOrders({$docEntry})");
    }
    /**
 * Create GRPO (Goods Receipt PO) in SAP
 */
    public function createPurchaseDeliveryNote(array $payload): array
    {

        // Existing SAP session
        $sessionId = $this->getSessionId();

        // SAP V1 URL
        // $url = rtrim($this->baseUrl(), '/') . '/PurchaseDeliveryNotes';
         $url = rtrim($this->baseUrl(), '/') . '/Drafts';

        // First POST request
        $response = $this->sapHttp()
            ->withHeaders([
                'Cookie' => 'B1SESSION=' . $sessionId,
            ])
            ->post($url, $payload);

        // Session expire hone par ek baar login karke retry
        if (in_array($response->status(), [401, 403])) {

            Cache::forget('sap.session_id');

            $sessionId = $this->getSessionId();

            $response = $this->sapHttp()
                ->withHeaders([
                    'Cookie' => 'B1SESSION=' . $sessionId,
                ])
                ->post($url, $payload);

        }

        // SAP error handling
        if (!$response->successful()) {

            throw new RuntimeException(
                'SAP GRPO Creation Failed: ' . $response->body()
            );
        }

        // SAP response return
        return $response->json() ?? [];
    }

    // Delivery Note Creation in SAP

    // public function getDeliveryNoteDetails(int $docEntry): array
    // {
    //     if ($docEntry <= 0) {
    //         throw new \InvalidArgumentException(
    //             'Invalid SAP Delivery Note DocEntry.'
    //         );
    //     }

    //     return $this->get("DeliveryNotes({$docEntry})");
    // }
    public function getDeliveryNoteDetails(int $docNum): array
    {
        if ($docNum <= 0) {
            throw new \InvalidArgumentException(
                'Invalid SAP Delivery DocNum.'
            );
        }

        $filter = "DocNum eq {$docNum}";

        $endpoint = "DeliveryNotes?\$filter=" . urlencode($filter);

        $response = $this->get($endpoint);

        return $response['value'][0] ?? [];
    }

    public function getDeliveryNoteDetailsByDocEntry(int $docEntry): array
    {
        if ($docEntry <= 0) {
            throw new \InvalidArgumentException(
                'Invalid SAP Delivery DocEntry.'
            );
        }

        return $this->get("PurchaseDeliveryNotes({$docEntry})");
    }

    // public function getInvoiceDetails(int $docEntry): array
    // {
    //     if ($docEntry <= 0) {
    //         throw new \InvalidArgumentException(
    //             'Invalid SAP Invoice DocEntry.'
    //         );
    //     }

    //     return $this->get("Invoices({$docEntry})");
    // }

    public function getInvoiceDetails(int $docNum): array
    {
        if ($docNum <= 0) {
            throw new \InvalidArgumentException(
                'Invalid SAP Invoice DocNum.'
            );
        }

        $filter = "DocNum eq {$docNum}";

        $endpoint = "Invoices?\$filter=" . urlencode($filter);

        $response = $this->get($endpoint);

        return $response['value'][0] ?? [];
    }
    public function getInvoiceDetailsByDocEntry(int $docEntry): array
    {
        if ($docEntry <= 0) {
            throw new \InvalidArgumentException(
                'Invalid SAP Invoice DocEntry.'
            );
        }

        return $this->get("Invoices({$docEntry})");
    }


}
