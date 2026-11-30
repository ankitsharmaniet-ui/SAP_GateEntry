<?php

namespace App\Http\Controllers;

use App\Models\GateEntry;
use App\Models\DeliveryNoteLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\InvoiceLog;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Services\SapService;
use Illuminate\Validation\Rule;
use Illuminate\Http\JsonResponse;
use App\Models\GrpoSeriesMaster;
use App\Models\GateEntryGrpo;
use Illuminate\Support\Facades\Http;


class GateEntryController extends Controller
{
    public function index(Request $request)
    {
        // Dashboard statistics
        $stats = [
            'total'   => GateEntry::count(),
            'inward'  => GateEntry::where('movement_type', 'IN')->count(),
            'outward' => GateEntry::where('movement_type', 'OUT')->count(),
            'inside'  => GateEntry::whereNull('exit_date')->count(),
        ];

        // Gate entry listing
        $query = GateEntry::with('creator');

        // Search filter
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('gate_entry_no', 'like', "%{$search}%")
                ->orWhere('vehicle_number', 'like', "%{$search}%")
                ->orWhere('party_name', 'like', "%{$search}%");
            });
        }

        // Movement type filter
        if ($request->filled('movement_type')) {
            $query->where('movement_type', $request->movement_type);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $entries = $query->latest()
            ->paginate(20)
            ->withQueryString();

        return view('gate-entry.index', compact('entries', 'stats'));
    }
//    public function create()
//     {
//         try {
//         $response = \Illuminate\Support\Facades\Http::timeout(20)
//             ->get('https://139.167.226.138:50000/b1s/v1/');

//         dd([
//             'status' => $response->status(),
//             'body' => $response->body(),
//         ]);

//     } catch (\Throwable $e) {
//         dd($e->getMessage());
//     }
//     }


    // public function create(SapService $sap)
    // {

    //     $businessPartners = [];
    //     $error = null;

    //     try {
    //         $response = $sap->get('BusinessPartners');
    //         $businessPartners = $response['value'] ?? [];




    //     } catch (\Throwable $e) {
    //         report($e);
    //         $error = 'SAP Error.';
    //     }


    //     return view('gate-entry.create', compact(
    //         'businessPartners',
    //         'error'
    //     ));
    // }


public function create(SapService $sap)
{
    $businessPartners = [];
    $error = null;

    try {

        $url = config('services.sap.business_partner_url');

        $response = Http::timeout(30)
            ->acceptJson()
            ->get($url);

        if (!$response->successful()) {
            throw new \RuntimeException(
                'Business Partner API failed: HTTP '
                . $response->status() . ' - ' . $response->body()
            );
        }

        $data = $response->json();

        // API response normalization
        if (isset($data['value']) && is_array($data['value'])) {
            $businessPartners = $data['value'];
        } elseif (isset($data['data']) && is_array($data['data'])) {
            $businessPartners = $data['data'];
        } elseif (is_array($data) && array_is_list($data)) {
            $businessPartners = $data;
        } elseif (is_array($data) && isset($data['CardCode'])) {
            $businessPartners = [$data];
        }

    } catch (\Throwable $e) {

        report($e);
        $error = $e->getMessage();
    }

    return view('gate-entry.create', compact(
        'businessPartners',
        'error'
    ));
}

//     public function store(Request $request , SapService $sap)
//     {
//         $validated = $request->validate([
//             'movement_type' => [
//                 'required',
//                 Rule::in(['IN', 'OUT']),
//             ],

//             'entry_type' => [
//                 'required',
//                 Rule::in([
//                     'Purchase',
//                     'Sales Return',
//                     'Job Work Return',
//                     'Sales Dispatch',
//                     'Purchase Return',
//                     'Job Work Issue',
//                     'Material Transfer',
//                     'Other',
//                 ]),
//             ],

//             'gate_no' => 'required|string|max:50',
//             'party_code' => ['nullable', 'string', 'max:50'],
//             'party_name' => ['required', 'string', 'max:255'],

//             'vehicle_number' => [
//                                     'required',
//                                     'string',
//                                     'max:10',
//                                     'regex:/^[A-Z]{2}[0-9]{1,2}[A-Z]{1,3}[0-9]{4}$/',
//                                 ],
//             'driver_name' => ['nullable', 'string', 'max:255'],
//             'driver_mobile' => ['nullable', 'string', 'max:20'],

//             'document_type' => ['nullable', 'string', 'max:100'],
//             'document_number' => ['nullable', 'string', 'max:100'],
//             'document_date' => ['nullable', 'date'],

//             'remarks' => ['nullable', 'string', 'max:5000'],

//             'attachments' => ['nullable', 'array', 'max:5'],
//             'attachments.*' => [
//                 'file',
//                 'mimes:jpg,jpeg,png,pdf',
//                 'max:5120',
//             ],
//             'sap_doc_entry' => [
//                 'nullable',
//                 'required_if:document_type,Purchase Order',
//                 'integer',
//             ],

//             'items' => [
//                 'required_if:document_type,Purchase Order',
//                 'array',
//             ],

//             'items.*.line_num' => ['required', 'integer', 'min:0'],
//             'items.*.item_code' => ['required', 'string', 'max:100'],
//             'items.*.item_name' => ['required', 'string', 'max:255'],
//             'items.*.quantity' => ['required', 'numeric', 'min:0'],
//             'items.*.update_quantity' => ['required', 'numeric', 'min:0'],
//             'vehicle_number.required' => 'Vehicle number is required.',
//             'vehicle_number.regex' => 'Please enter a valid vehicle number (e.g. UP14AB1234).',
//             'vehicle_number.max' => 'Vehicle number cannot exceed 10 characters.',
//         ]);

//         // Entry type ko movement type ke according validate karo.
//         $allowedTypes = $validated['movement_type'] === 'IN'
//             ? ['Purchase', 'Sales Return', 'Job Work Return', 'Other']
//             : [
//                 'Sales Dispatch',
//                 'Purchase Return',
//                 'Job Work Issue',
//                 'Material Transfer',
//                 'Other',
//             ];

//         if (! in_array($validated['entry_type'], $allowedTypes, true)) {
//             return back()
//                 ->withErrors([
//                     'entry_type' => 'Selected entry type is invalid for this movement.',
//                 ])
//                 ->withInput();
//         }

//         $storedPaths = [];

//         try {
//             $sapLinesByLineNum = [];

//             if (($validated['document_type'] ?? '') === 'Purchase Order') {

//                 $sapOrder = $sap->getPurchaseOrderDetails(
//                     (int) $validated['sap_doc_entry']
//                 );

//                 foreach ($sapOrder['DocumentLines'] ?? [] as $line) {

//                     $lineNum = (int) $line['LineNum'];

//                     $sapLinesByLineNum[$lineNum] = $line;
//                 }

//                 foreach ($validated['items'] as $item) {

//                     $lineNum = (int) $item['line_num'];

//                     if (!isset($sapLinesByLineNum[$lineNum])) {
//                         throw \Illuminate\Validation\ValidationException::withMessages([
//                             'items' => 'Invalid Purchase Order item selected.',
//                         ]);
//                     }

//                     $sapLine = $sapLinesByLineNum[$lineNum];

//                     if ($item['item_code'] !== $sapLine['ItemCode']) {
//                         throw \Illuminate\Validation\ValidationException::withMessages([
//                             'items' => 'Purchase Order item does not match SAP.',
//                         ]);
//                     }

//                     if ((float) $item['update_quantity'] > (float) $sapLine['Quantity']) {
//                         throw \Illuminate\Validation\ValidationException::withMessages([
//                             'items' => 'Coming quantity cannot exceed PO quantity.',
//                         ]);
//                     }
//                 }
//             }
//             $entry = DB::transaction(function () use (
//                 $validated,
//                 $request,
//                 &$storedPaths,
//                 $sapLinesByLineNum
//             )  {
//                 $entry = GateEntry::create([
//                     'gate_entry_no' => 'GE-' . random_int(10000, 99999) . '-' . now()->format('dMY'),
//                     'movement_type' => $validated['movement_type'],
//                     'entry_type' => $validated['entry_type'],
//                     'entry_date' => now(),

//                     'party_code' => $validated['party_code'] ?? null,
//                     'party_name' => $validated['party_name'],

//                     'vehicle_number' => strtoupper(
//                         trim($validated['vehicle_number'])
//                     ),

//                     'driver_name' => $validated['driver_name'] ?? null,
//                     'driver_mobile' => $validated['driver_mobile'] ?? null,

//                     'document_type' => $validated['document_type'] ?? null,
//                     'document_number' => $validated['document_number'] ?? null,
//                     'document_date' => $validated['document_date'] ?? null,

//                     'remarks' => $validated['remarks'] ?? null,
//                     'status' => 'Submitted',
//                     'sap_doc_entry' => $validated['sap_doc_entry'] ?? null,
//                     'sap_doc_num' =>  $validated['document_number'] ?? null,
//                     'created_by' => $request->user()->id,
//                     'gate_no' => $request->gate_no,
//                 ]);

//                 if (($validated['document_type'] ?? '') === 'Purchase Order') {

//                     foreach ($validated['items'] as $item) {

//                         $lineNum = (int) $item['line_num'];

//                         $sapLine = $sapLinesByLineNum[$lineNum];

//                         $orderedQty = (float) $sapLine['Quantity'];
//                         $incomingQty = (float) $item['update_quantity'];

//                         // Previous Gate Entries ki received quantity
//                         $previousQty = \App\Models\GateEntryItem::where(
//                             'doc_entry',
//                             $validated['sap_doc_entry']
//                         )
//                         ->where('line_num', $lineNum)
//                         ->sum('update_quantity');

//                         $totalReceived = (float) $previousQty + $incomingQty;

//                         if ($totalReceived <= 0) {
//                             $status = 'Pending';
//                         } elseif ($totalReceived >= $orderedQty) {
//                             $status = 'Complete';
//                         } else {
//                             $status = 'Partial';
//                         }

//                         \App\Models\GateEntryItem::create([
//                             'gate_entry_id' => $entry->id,
//                             'doc_entry' => $validated['sap_doc_entry'],
//                             'line_num' => $lineNum,
//                             'item_code' => $sapLine['ItemCode'],
//                             'item_name' => $sapLine['ItemDescription'] ?? $sapLine['ItemCode'],
//                             'open_quantity' => $sapLine['BaseOpenQuantity'] ?? $sapLine['RemainingOpenQuantity'],
//                             'price' => $sapLine['Price'] ?? 0,
//                             'quantity' => $orderedQty,
//                             'update_quantity' => $incomingQty,
//                             'status' => $status,
//                         ]);

//                         // Same PO line ki purani rows ka status bhi update karein
//                         \App\Models\GateEntryItem::where('doc_entry', $validated['sap_doc_entry'])
//                             ->where('line_num', $lineNum)
//                             ->update(['status' => $status]);
//                     }
//                 }

//                 foreach ($request->file('attachments', []) as $file) {
//                     $path = $file->store(
//                         'gate-entries/' . $entry->id,
//                         'local'
//                     );

//                     $storedPaths[] = $path;

//                     $entry->attachments()->create([
//                         'file_path' => $path,
//                         'file_name' => $file->getClientOriginalName(),
//                         'file_type' => $file->getMimeType(),
//                         'uploaded_by' => $request->user()->id,
//                     ]);
//                 }

//                 return $entry;
//             });
//              try {
//           $response = Http::timeout(30)
//     ->acceptJson()
//     ->get(config('services.sap.business_partner_url'));

// if (!$response->successful()) {
//     throw new \RuntimeException(
//         'Business Partner API failed: ' . $response->body()
//     );
// }

// $data = $response->json();

// $businessPartners = $data['data']
//     ?? $data['value']
//     ?? (isset($data['CardCode']) ? [$data] : $data);

// $entry->update([
//     'sap_sync_status' => 'COMPLETE',
//     'sap_sync_message' => 'Business Partner API fetched successfully.',
// ]);
//         } catch (\Throwable $sapException) {
//             report($sapException);

//             $entry->update([
//                 'sap_sync_status' => 'FAILED',
//                 'sap_sync_message' => \Illuminate\Support\Str::limit(
//                     $sapException->getMessage(),
//                     2000
//                 ),
//             ]);
//         }


//             return redirect()
//                 ->route('gate-entries.index', $entry)
//                 ->with('success', 'Gate entry created successfully.');
//         } catch (\Throwable $e) {
//             foreach ($storedPaths as $path) {
//                 Storage::disk('local')->delete($path);
//             }

//             report($e);

//             return back()
//                 ->withInput()
//                 ->with('error', 'Unable to save gate entry. Please try again.');
//         }
//     }


public function store(Request $request, SapService $sap)
{
    $validated = $request->validate([
        'movement_type' => [
            'required',
            Rule::in(['IN', 'OUT']),
        ],

        'entry_type' => [
            'required',
            Rule::in([
                'Purchase',
                'Sales Return',
                'Job Work Return',
                'Sales Dispatch',
                'Purchase Return',
                'Job Work Issue',
                'Material Transfer',
                'Other',
            ]),
        ],

        'gate_no' => 'required|string|max:50',
        'party_code' => ['nullable', 'string', 'max:50'],
        'party_name' => ['required', 'string', 'max:255'],

        'vehicle_number' => [
            'required',
            'string',
            'max:10',
            'regex:/^[A-Z]{2}[0-9]{1,2}[A-Z]{1,3}[0-9]{4}$/',
        ],

        'driver_name' => ['nullable', 'string', 'max:255'],
        'driver_mobile' => ['nullable', 'string', 'max:20'],

        'document_type' => ['nullable', 'string', 'max:100'],
        'document_number' => ['nullable', 'string', 'max:100'],
        'document_date' => ['nullable', 'date'],

        'remarks' => ['nullable', 'string', 'max:5000'],

        'attachments' => ['nullable', 'array', 'max:5'],
        'attachments.*' => [
            'file',
            'mimes:jpg,jpeg,png,pdf',
            'max:5120',
        ],

        'sap_doc_entry' => [
            'nullable',
            'required_if:document_type,Purchase Order',
            'integer',
        ],

        'items' => [
            'required_if:document_type,Purchase Order',
            'array',
        ],

        'items.*.line_num' => ['required', 'integer', 'min:0'],
        'items.*.item_code' => ['required', 'string', 'max:100'],
        'items.*.item_name' => ['required', 'string', 'max:255'],
        'items.*.quantity' => ['required', 'numeric', 'min:0'],
        'items.*.update_quantity' => ['required', 'numeric', 'min:0'],
        'items.*.price' => ['required', 'numeric', 'min:0'],

        'vehicle_number.required' => 'Vehicle number is required.',
        'vehicle_number.regex' => 'Please enter a valid vehicle number (e.g. UP14AB1234).',
        'vehicle_number.max' => 'Vehicle number cannot exceed 10 characters.',
    ]);

    // Validate Entry Type
    $allowedTypes = $validated['movement_type'] === 'IN'
        ? ['Purchase', 'Sales Return', 'Job Work Return', 'Other']
        : [
            'Sales Dispatch',
            'Purchase Return',
            'Job Work Issue',
            'Material Transfer',
            'Other',
        ];

    if (!in_array($validated['entry_type'], $allowedTypes, true)) {
        return back()
            ->withErrors([
                'entry_type' => 'Selected entry type is invalid for this movement.',
            ])
            ->withInput();
    }

    $storedPaths = [];

    try {

        // ==========================================
        // 1. FETCH PURCHASE ORDER FROM SAP
        // ==========================================

        $sapLinesByLineNum = [];
        $sapOrder = null;

        if (($validated['document_type'] ?? '') === 'Purchase Order') {

            $sapOrder = $sap->getPurchaseOrderDetails(
                (int) $validated['sap_doc_entry']
            );

            foreach ($sapOrder['DocumentLines'] ?? [] as $line) {

                $lineNum = (int) $line['LineNum'];

                $sapLinesByLineNum[$lineNum] = $line;
            }

            // Validate Selected PO Items
            foreach ($validated['items'] as $item) {

                $lineNum = (int) $item['line_num'];

                if (!isset($sapLinesByLineNum[$lineNum])) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'items' => 'Invalid Purchase Order item selected.',
                    ]);
                }

                $sapLine = $sapLinesByLineNum[$lineNum];

                if ($item['item_code'] !== $sapLine['ItemCode']) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'items' => 'Purchase Order item does not match SAP.',
                    ]);
                }

                // if ((float) $item['update_quantity'] > (float) $sapLine['Quantity']) {
                //     throw \Illuminate\Validation\ValidationException::withMessages([
                //         'items' => 'Coming quantity cannot exceed PO quantity.',
                //     ]);
                // }
            }
        }

        // ==========================================
        // 2. CREATE GATE ENTRY
        // ==========================================

        $entry = DB::transaction(function () use (
            $validated,
            $request,
            &$storedPaths,
            $sapLinesByLineNum
        ) {

            $entry = GateEntry::create([

                'gate_entry_no' => 'GE-' . random_int(10000, 99999) . '-' . now()->format('dMY'),

                'movement_type' => $validated['movement_type'],
                'entry_type' => $validated['entry_type'],
                'entry_date' => now(),

                'party_code' => $validated['party_code'] ?? null,
                'party_name' => $validated['party_name'],

                'vehicle_number' => strtoupper(
                    trim($validated['vehicle_number'])
                ),

                'driver_name' => $validated['driver_name'] ?? null,
                'driver_mobile' => $validated['driver_mobile'] ?? null,

                'document_type' => $validated['document_type'] ?? null,
                'document_number' => $validated['document_number'] ?? null,
                'document_date' => $validated['document_date'] ?? null,

                'remarks' => $validated['remarks'] ?? null,

                'status' => 'Submitted',

                'sap_doc_entry' => $validated['sap_doc_entry'] ?? null,
                'sap_doc_num' => $validated['document_number'] ?? null,

                'created_by' => $request->user()->id,
                'gate_no' => $request->gate_no,
            ]);

            // ==========================================
            // 3. SAVE PURCHASE ORDER ITEMS
            // ==========================================

            if (($validated['document_type'] ?? '') === 'Purchase Order') {

                foreach ($validated['items'] as $item) {

                    $lineNum = (int) $item['line_num'];

                    $sapLine = $sapLinesByLineNum[$lineNum];

                    $orderedQty = (float) $sapLine['Quantity'];

                    $incomingQty = (float) $item['update_quantity'];

                    // Previous Gate Entry Received Quantity
                    $previousQty = \App\Models\GateEntryItem::where(
                        'doc_entry',
                        $validated['sap_doc_entry']
                    )
                        ->where('line_num', $lineNum)
                        ->sum('update_quantity');

                    $totalReceived = (float) $previousQty + $incomingQty;

                    if ($totalReceived <= 0) {
                        $status = 'Pending';
                    } elseif ($totalReceived >= $orderedQty) {
                        $status = 'Complete';
                    } else {
                        $status = 'Partial';
                    }

                    \App\Models\GateEntryItem::create([

                        'gate_entry_id' => $entry->id,

                        'doc_entry' => $validated['sap_doc_entry'],

                        'line_num' => $lineNum,

                        'item_code' => $sapLine['ItemCode'],

                        'item_name' => $sapLine['ItemDescription']
                            ?? $sapLine['ItemCode'],

                        'open_quantity' => $sapLine['BaseOpenQuantity']
                            ?? $sapLine['RemainingOpenQuantity'],

                        'price' => $item['price'] ?? 0,

                        'quantity' => $orderedQty,

                        'update_quantity' => $incomingQty,

                        'status' => $status,
                    ]);

                    // Update Previous Rows Status
                    \App\Models\GateEntryItem::where(
                        'doc_entry',
                        $validated['sap_doc_entry']
                    )
                        ->where('line_num', $lineNum)
                        ->update(['status' => $status]);
                }
            }

            // ==========================================
            // 4. UPLOAD ATTACHMENTS
            // ==========================================

            foreach ($request->file('attachments', []) as $file) {

                $path = $file->store(
                    'gate-entries/' . $entry->id,
                    'local'
                );

                $storedPaths[] = $path;

                $entry->attachments()->create([

                    'file_path' => $path,

                    'file_name' => $file->getClientOriginalName(),

                    'file_type' => $file->getMimeType(),

                    'uploaded_by' => $request->user()->id,
                ]);
            }

            return $entry;
        });


        // ==========================================
        // 5. BUSINESS PARTNER API SYNC
        // ==========================================

        try {

            $response = Http::timeout(30)
                ->acceptJson()
                ->get(config('services.sap.business_partner_url'));

            if (!$response->successful()) {

                throw new \RuntimeException(
                    'Business Partner API failed: ' . $response->body()
                );
            }

            $data = $response->json();

            $businessPartners = $data['data']
                ?? $data['value']
                ?? (isset($data['CardCode']) ? [$data] : $data);

            $entry->update([

                'sap_sync_status' => 'COMPLETE',

                'sap_sync_message' => 'Business Partner API fetched successfully.',

            ]);

        } catch (\Throwable $bpException) {

            report($bpException);

            $entry->update([

                'sap_sync_status' => 'FAILED',

                'sap_sync_message' => $bpException->getMessage(),

            ]);
        }


        // ==========================================
        // 6. AUTOMATIC GRPO GENERATION
        // ==========================================

        $grpoError = null;

        if ($entry->document_type === 'Purchase Order') {

            try {

                // Check Existing Successful GRPO
                $alreadyGenerated = GateEntryGrpo::where(
                    'gate_entry_id',
                    $entry->id
                )
                    ->where('status', 'Success')
                    ->exists();

                if (!$alreadyGenerated) {

                    // Get Branch ID From SAP PO
                    $branchId = $sapOrder['BPL_IDAssignedToInvoice'] ?? null;

                    if (!$branchId) {
                        throw new \Exception(
                            'Branch ID not found in SAP Purchase Order.'
                        );
                    }

                    // Get Active GRPO Series
                    $grpoSeries = GrpoSeriesMaster::where(
                        'branch_id',
                        $branchId
                    )
                        ->where('status', 'Active')
                        ->value('series');

                    if (!$grpoSeries) {

                        throw new \Exception(
                            'Active GRPO Series not configured for Branch ID: '
                            . $branchId
                        );
                    }

                    // ==========================================
                    // PREPARE GRPO DOCUMENT LINES
                    // ==========================================

                    $documentLines = [];

                    foreach ($entry->items as $item) {

                        $lineNum = (int) $item->line_num;

                        $sapLine = $sapLinesByLineNum[$lineNum] ?? null;

                        if (!$sapLine) {
                            continue;
                        }

                        $incomingQty = (float) $item->update_quantity;

                        if ($incomingQty <= 0) {
                            continue;
                        }


                        $grpoLine = [

                            'ItemCode' => $sapLine['ItemCode'],

                            'Quantity' => $incomingQty,

                            'BaseType' => 22,

                            'BaseEntry' => $sapOrder['DocEntry'],

                            'BaseLine' => $sapLine['LineNum'],
                            'U_MD' => (float) $item->price,
                        ];

                        // Optional SAP Fields
                        foreach ([
                            'ProjectCode',
                            'TaxCode',
                            'TaxLiable',
                            'UnitPrice',
                        ] as $field) {

                            if (
                                array_key_exists($field, $sapLine) &&
                                $sapLine[$field] !== null
                            ) {
                                $grpoLine[$field] = $sapLine[$field];
                            }
                        }

                        $documentLines[] = $grpoLine;
                    }

                    if (empty($documentLines)) {

                        throw new \Exception(
                            'No valid Gate Entry items found for GRPO.'
                        );
                    }

                    // ==========================================
                    // COMPLETE GRPO PAYLOAD
                    // ==========================================

                    $payload = [

                        'DocType' => $sapOrder['DocType']
                            ?? 'dDocument_Items',

                        'DocDate' => $sapOrder['DocDate'],

                        'DocDueDate' => $sapOrder['DocDueDate'],

                        'CardCode' => $sapOrder['CardCode'],

                        'CardName' => $sapOrder['CardName'],

                        'NumAtCard' => $sapOrder['NumAtCard'] ?? null,

                        'Reference1' => $sapOrder['DocNum'] ?? null,

                        'Reference2' => $sapOrder['Reference2'] ?? null,

                        'Comments' => 'Auto GRPO Generated Against Gate Entry '
                            . $entry->gate_entry_no,

                        'SalesPersonCode' => $sapOrder['SalesPersonCode'] ?? -1,

                        'Series' => (int) $grpoSeries,

                        // Vehicle and Driver Details
                        'U_VehicalNo' => $entry->vehicle_number,
                        'U_TransporterName' => $entry->driver_name ?? '',
                        'U_PH_NO' => $entry->driver_mobile ?? '',

                        'TaxDate' => $sapOrder['TaxDate'],

                        'DocObjectCode' => 'oPurchaseDeliveryNotes',

                        'BPL_IDAssignedToInvoice' => $branchId,

                        'DocumentLines' => $documentLines,
                    ];


                    // ==========================================
                    // CREATE GRPO IN SAP
                    // ==========================================

                    $grpoResponse = $sap->createPurchaseDeliveryNote($payload);

                    if (!isset($grpoResponse['DocEntry'])) {

                        throw new \Exception(
                            'SAP did not return GRPO DocEntry.'
                        );
                    }

                    // ==========================================
                    // SAVE GRPO RESPONSE IN DATABASE
                    // ==========================================

                    GateEntryGrpo::create([

                        'gate_entry_id' => $entry->id,

                        'po_doc_entry' => $sapOrder['DocEntry'] ?? null,

                        'po_doc_num' => $sapOrder['DocNum'] ?? null,

                        'sap_doc_entry' => $grpoResponse['DocEntry'],

                        'sap_doc_num' => $grpoResponse['DocNum'] ?? null,

                        'status' => 'Success',

                        'request_payload' => $payload,

                        'response_payload' => $grpoResponse,

                        'error_message' => null,
                    ]);
                }

            } catch (\Throwable $grpoException) {

                report($grpoException);

                $grpoError = $grpoException->getMessage();

                // Extract SAP JSON Error
                $sapError = json_decode($grpoError, true);

                if (isset($sapError['error']['message']['value'])) {

                    $grpoError = $sapError['error']['message']['value'];
                }
            }
        }


        // ==========================================
        // 7. FINAL REDIRECT
        // ==========================================

        if ($grpoError) {

            return redirect()
                ->route('gate-entries.show', $entry->id)
                ->with(
                    'error',
                    'Gate Entry created successfully, but GRPO generation failed: '
                    . $grpoError
                );
        }

        $successMessage = $entry->document_type === 'Purchase Order'
            ? 'Gate Entry created and GRPO generated successfully in SAP.'
            : 'Gate Entry created successfully.';

        return redirect()
            ->route('gate-entries.show', $entry->id)
            ->with('success', $successMessage);


    } catch (\Throwable $e) {

        report($e);

        // Delete uploaded files if Gate Entry creation failed
        if (!empty($storedPaths)) {

            \Illuminate\Support\Facades\Storage::disk('local')
                ->delete($storedPaths);
        }

        return back()
            ->withInput()
            ->with('error', $e->getMessage());
    }
}


    // public function show(GateEntry $gateEntry)
    // {

    //     $gateEntry->load([
    //     'creator',
    //     'exitVerifier',
    //     'attachments',
    //     'items',
    //     'grpos'
    // ]);

    //     $entry = $gateEntry; // For backward compatibility with the view
    //     return view('gate-entry.show', compact('gateEntry', 'entry'));
    // }


    public function show(GateEntry $gateEntry)
    {
        $gateEntry->load([
            'creator',
            'exitVerifier',
            'attachments',
            'items',
            'grpos',
            'deliveryNotes.items',
            'invoices.items',
        ]);

        $entry = $gateEntry;

        $deliveryPreview = session('delivery_preview');
         $invoicePreview = session('invoice_preview');

        return view('gate-entry.show', compact(
            'gateEntry',
            'entry',
            'deliveryPreview',
             'invoicePreview'
        ));
    }


    // public function recordExit(Request $request, GateEntry $gateEntry)
    // {
    //     $request->validate([
    //         'exit_confirmed' => ['required', 'accepted'],
    //     ]);

    //     $updated = DB::transaction(function () use ($request, $gateEntry) {
    //         $entry = GateEntry::whereKey($gateEntry->id)
    //             ->lockForUpdate()
    //             ->firstOrFail();

    //         if ($entry->status === 'Exited' || $entry->exit_date !== null) {
    //             return false;
    //         }

    //         $entry->update([
    //             'status' => 'Exited',
    //             'exit_date' => now(),
    //             'exit_verified_by' => $request->user()->id,
    //         ]);

    //         return true;
    //     });

    //     if (! $updated) {
    //         return back()->with(
    //             'error',
    //             'Exit has already been recorded for this gate entry.'
    //         );
    //     }

    //     return back()->with('success', 'Gate exit recorded successfully.');
    // }

    // public function recordExit(Request $request, GateEntry $gateEntry)
    // {
    //     $request->validate([
    //         'exit_confirmed' => ['required', 'accepted'],
    //     ]);

    //     $updated = DB::transaction(function () use ($request, $gateEntry) {

    //         $entry = GateEntry::whereKey($gateEntry->id)
    //             ->lockForUpdate()
    //             ->firstOrFail();

    //         // Prevent duplicate exit
    //         if ($entry->status === 'Exited' || $entry->exit_date !== null) {
    //             return false;
    //         }

    //         $entry->update([
    //             'movement_type'    => 'OUT',
    //             'status'           => 'Exited',
    //             'exit_date'        => now(),
    //             'exit_time'        => now(),
    //             'exit_verified_by' => $request->user()->id,
    //         ]);

    //         return true;
    //     });

    //     if (! $updated) {
    //         return back()->with(
    //             'error',
    //             'Exit has already been recorded for this gate entry.'
    //         );
    //     }

    //     return back()->with(
    //         'success',
    //         'Gate exit recorded successfully. Movement type changed to OUT.'
    //     );
    // }


    // public function recordExit(Request $request, GateEntry $gateEntry)
    // {
    //     $request->validate([
    //         'exit_confirmed' => ['required', 'accepted'],
    //     ]);

    //     $updated = DB::transaction(function () use ($request, $gateEntry) {

    //         $entry = GateEntry::whereKey($gateEntry->id)
    //             ->lockForUpdate()
    //             ->firstOrFail();

    //         // Only inward vehicles can be exited through this process
    //         if (
    //             $entry->movement_type !== 'IN' ||
    //             $entry->status === 'Exited' ||
    //             $entry->exit_date !== null
    //         ) {
    //             return false;
    //         }

    //         $entry->update([
    //             'status' => 'Exited',
    //             'movement_type'    => 'OUT',
    //             'exit_date' => now(),
    //             'exit_time' => now(),
    //             'exit_verified_by' => $request->user()->id,
    //         ]);

    //         return true;
    //     });

    //     if (! $updated) {
    //         return back()->with(
    //             'error',
    //             'Vehicle exit has already been recorded or this is not an inward entry.'
    //         );
    //     }

    //     return redirect()
    //         ->route('gate-entries.exit.index')
    //         ->with('success', 'Vehicle exit recorded successfully.');
    // }

    public function recordExit(Request $request, GateEntry $gateEntry)
    {
        $request->validate([
            'exit_confirmed' => ['required', 'accepted'],
        ]);

        $updated = DB::transaction(function () use ($request, $gateEntry) {

            $entry = GateEntry::whereKey($gateEntry->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Only inward vehicles can be exited through this process
            if (
                $entry->movement_type !== 'IN' ||
                $entry->status === 'Exited' ||
                $entry->exit_date !== null
            ) {
                return false;
            }

            $entry->update([
                'status' => 'Exited',
                'movement_type'    => 'OUT',
                'exit_date' => now(),
                'exit_time' => now(),
                'exit_verified_by' => $request->user()->id,
            ]);

            return true;
        });

        if (! $updated) {
            return back()->with(
                'error',
                'Vehicle exit has already been recorded or this is not an inward entry.'
            );
        }

        return redirect()
            ->route('gate-entries.exit.index')
            ->with('success', 'Vehicle exit recorded successfully.');
    }


    public function purchaseOrders(SapService $sap): JsonResponse
    {
        try {
            $orders = $sap->getPurchaseOrders();

            return response()->json([
                'success' => true,
                'data' => $orders
            ]);

        } catch (\Throwable $e) {

            \Log::error('SAP Purchase Orders Error', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to fetch Purchase Orders from SAP.'
            ], 500);
        }
    }

    public function purchaseOrderItems(int $docEntry, SapService $sap): JsonResponse
    {
    try {
        $order = $sap->getPurchaseOrderDetails($docEntry);

        return response()->json([
            'success' => true,
            'data' => $order['DocumentLines'] ?? [],
        ]);
    } catch (\Throwable $e) {
        report($e);

        return response()->json([
            'success' => false,
            'message' => 'Unable to fetch Purchase Order items from SAP.',
        ], 500);
    }
    }


    public function exitIndex(Request $request)
    {
        // Only IN vehicles that have not exited yet
        $query = GateEntry::with(['creator'])
            ->where('movement_type', 'IN')
            ->whereNull('exit_date')
            ->where('status', '!=', 'Exited');

        // Search by entry number, vehicle or party
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('gate_entry_no', 'like', "%{$search}%")
                    ->orWhere('vehicle_number', 'like', "%{$search}%")
                    ->orWhere('party_name', 'like', "%{$search}%");
            });
        }

        // Statistics for exit dashboard
        $stats = [
            'total' => GateEntry::where('movement_type', 'IN')
                ->whereNull('exit_date')
                ->where('status', '!=', 'Exited')
                ->count(),

            'today' => GateEntry::where('movement_type', 'IN')
                ->whereNull('exit_date')
                ->where('status', '!=', 'Exited')
                ->whereDate('entry_date', today())
                ->count(),
        ];

        $entries = $query->latest('entry_date')
            ->paginate(20)
            ->withQueryString();

        return view('gate-entry.exit-index', compact('entries', 'stats'));
    }

    public function history(Request $request)
    {
        $query = GateEntry::with([
            'creator',
            'exitVerifier',
            'items',
            'attachments',
        ]);

        // Search filter
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('gate_entry_no', 'like', "%{$search}%")
                    ->orWhere('vehicle_number', 'like', "%{$search}%")
                    ->orWhere('party_name', 'like', "%{$search}%");
            });
        }

        // Movement type filter
        if ($request->filled('movement_type')) {
            $query->where('movement_type', $request->movement_type);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // History statistics
        $stats = [
            'total' => GateEntry::count(),

            'today' => GateEntry::whereDate('entry_date', today())->count(),

            'inside' => GateEntry::where('movement_type', 'IN')
                ->whereNull('exit_date')
                ->count(),

            'exited' => GateEntry::whereNotNull('exit_date')->count(),
        ];

        $entries = $query
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('gate-entry.history', compact('entries', 'stats'));
    }


    public function generateGrpo(int $id, SapService $sap)
    {
        try {

            $gateEntry = GateEntry::with('items')->findOrFail($id);
            // 1. Purchase Order DocEntry
            $poDocEntry = $gateEntry->sap_doc_entry;

            if (!$poDocEntry) {
                return response()->json([
                    'success' => false,
                    'message' => 'Purchase Order DocEntry not found.',
                ], 422);
            }

            // 2. SAP se complete Purchase Order response
            $order = $sap->getPurchaseOrderDetails($poDocEntry);

            // 3. GRPO Document Lines
            // Get SAP Branch ID
            $branchId = $order['BPL_IDAssignedToInvoice'] ?? null;

            if (!$branchId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Branch ID not found in SAP Purchase Order.',
                ], 422);
            }

            // Find GRPO Series according to Branch ID
            $grpoSeries = GrpoSeriesMaster::where('branch_id', $branchId)
                ->value('series');

            if (!$grpoSeries) {
                return response()->json([
                    'success' => false,
                    'message' => 'GRPO Series not configured for Branch ID: ' . $branchId,
                ], 422);
            }
            $documentLines = [];

            foreach ($order['DocumentLines'] ?? [] as $line) {

                $documentLines[] = [
                    'ItemCode'  => $line['ItemCode'],
                    'Quantity'  => $line['Quantity'],
                    'BaseType'  => 22,
                    'BaseEntry' => $order['DocEntry'],
                    'BaseLine'  => $line['LineNum'],
                ];
            }

            if (empty($documentLines)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Purchase Order has no items.',
                ], 422);
            }

            // 4. GRPO JSON Payload


        // 1. Purchase Order ki lines se GRPO lines banao
        $documentLines = [];

        foreach ($order['DocumentLines'] ?? [] as $line) {

            $grpoLine = [
                'ItemCode'   => $line['ItemCode'],
                'Quantity'   => $line['Quantity'], // Actual received quantity se replace karna hai
                'BaseType'   => 22,
                'BaseEntry'  => $order['DocEntry'],
                'BaseLine'   => $line['LineNum'],
            ];

            // Optional fields: PO line mein available hon tabhi bhejo
            foreach ([
                'ProjectCode',
                'TaxCode',
                'TaxLiable',
                'UnitPrice',
            ] as $field) {

                if (array_key_exists($field, $line) && $line[$field] !== null) {
                    $grpoLine[$field] = $line[$field];
                }
            }

            $documentLines[] = $grpoLine;
        }

        // 2. Complete GRPO Payload
        $payload = [
            'DocType' => $order['DocType'] ?? 'dDocument_Items',
           'DocDate' => $order['DocDate'],
            'DocDueDate' => $order['DocDueDate'],

            'CardCode' => $order['CardCode'],
            'CardName' => $order['CardName'],

            'NumAtCard' => $order['NumAtCard'] ?? null,

            // Yahan apne Gate Entry number ko use kar sakte ho
            'Reference1' => $order['DocNum'] ?? null,

            'Reference2' => $order['Reference2'] ?? null,

            'Comments' => 'Based On Purchase Order ' . ($order['DocNum'] ?? ''),

            'SalesPersonCode' => $order['SalesPersonCode'] ?? -1,
            'Series' => (int) $grpoSeries,

            'TaxDate' => $order['TaxDate'],

            'DocObjectCode' => 'oPurchaseDeliveryNotes',

            'BPL_IDAssignedToInvoice' =>
                $order['BPL_IDAssignedToInvoice'],

            'DocumentLines' => $documentLines,
        ];


        // 5. SA mein GRPO Create karo
            $response = $sap->createPurchaseDeliveryNote($payload);

            // 6. SAP response SQL Server table mein save karo
            $grpo = GateEntryGrpo::create([
                'gate_entry_id' => $gateEntry->id,

                'po_doc_entry' => $order['DocEntry'] ?? null,
                'po_doc_num' => $order['DocNum'] ?? null,

                'sap_doc_entry' => $response['DocEntry'] ?? null,
                'sap_doc_num' => $response['DocNum'] ?? null,

                'status' => 'Success',

                'request_payload' => $payload,
                'response_payload' => $response,

                'error_message' => null,
            ]);

            // 7. Response
            // return response()->json([
            //     'success' => true,
            //     'message' => 'GRPO generated and saved successfully.',

            //     'grpo_id' => $grpo->id,
            //     'sap_doc_entry' => $grpo->sap_doc_entry,
            //     'sap_doc_num' => $grpo->sap_doc_num,

            //     'sap_response' => $response,
            // ]);
            return redirect()
    ->route('gate-entries.show', $id)
    ->with('success', 'GRPO generated and saved successfully.');

        } catch (\Throwable $e) {

            report($e);

            $errorMessage = $e->getMessage();

            // SAP JSON error response extract karo
            $sapError = json_decode($errorMessage, true);

            if (isset($sapError['error']['message']['value'])) {
                $errorMessage = $sapError['error']['message']['value'];
            }

            return redirect()
                ->route('gate-entries.show', $id)
                ->with('error', $errorMessage);
        }
    }


    // public function fetchDeliveryNote(
    //     Request $request,
    //     GateEntry $gateEntry,
    //     SapService $sap
    // )
    // {

    //     $validated = $request->validate([
    //         'sap_doc_entry' => ['required', 'integer', 'min:1'],
    //     ]);

    //     if ($gateEntry->document_type !== 'Delivery') {
    //         abort(422, 'This Gate Entry is not a Delivery type.');
    //     }

    //     $docEntry = (int) $validated['sap_doc_entry'];

    //     $alreadySaved = DeliveryNoteLog::where('gate_entry_id', $gateEntry->id)
    //         ->where('sap_doc_entry', $docEntry)
    //         ->exists();

    //     if ($alreadySaved) {
    //         return redirect()
    //             ->route('gate-entries.show', $gateEntry->id)
    //             ->withErrors([
    //                 'sap_doc_entry' => 'This Delivery Note is already saved.',
    //             ]);
    //     }

    //     try {
    //         // Fetch existing Delivery Note from SAP
    //         $deliveryData = $sap->getDeliveryNoteDetails($docEntry);
    //         if (
    //             empty($deliveryData) ||
    //             (int) ($deliveryData['DocEntry'] ?? 0) !== $docEntry
    //         ) {
    //             return back()->withErrors([
    //                 'sap_doc_entry' => 'Delivery Note not found in SAP.',
    //             ]);
    //         }

    //         // Same detail page par preview show karo
    //         return redirect()
    //             ->route('gate-entries.show', $gateEntry->id)
    //             ->with('delivery_preview', $deliveryData);

    //     } catch (\Throwable $e) {

    //         report($e);

    //         return redirect()
    //             ->route('gate-entries.show', $gateEntry->id)
    //             ->withErrors([
    //                 'sap_doc_entry' => 'SAP Delivery Note fetch failed. Please check DocEntry or SAP connection.',
    //             ]);
    //     }
    // }
    public function fetchDeliveryNote(
    Request $request,
    GateEntry $gateEntry,
    SapService $sap
    ) {
        $validated = $request->validate([
            'sap_doc_num' => ['required', 'integer', 'min:1'],
        ]);

        if ($gateEntry->document_type !== 'Delivery') {
            abort(422, 'This Gate Entry is not a Delivery type.');
        }

        $docNum = (int) $validated['sap_doc_num'];

        $alreadySaved = DeliveryNoteLog::where('gate_entry_id', $gateEntry->id)
            ->where('delivery_note_number', $docNum)
            ->exists();

        if ($alreadySaved) {
            return back()->withErrors([
                'sap_doc_num' => 'This Delivery Note is already saved.',
            ]);
        }

        try {

            $deliveryData = $sap->getDeliveryNoteDetails($docNum);


            if (
                empty($deliveryData) ||
                (int) ($deliveryData['DocNum'] ?? 0) !== $docNum
            ) {
                return back()->withErrors([
                    'sap_doc_num' => 'Delivery Note not found in SAP.',
                ]);
            }

            return redirect()
                ->route('gate-entries.show', $gateEntry->id)
                ->with('delivery_preview', $deliveryData);

        } catch (\Throwable $e) {

            report($e);

            return back()->withErrors([
                'sap_doc_num' => 'SAP Delivery Note fetch failed. Please check DocNum or SAP connection.',
            ]);
        }
    }


    public function saveDeliveryNote(
        Request $request,
        GateEntry $gateEntry,
        SapService $sap
    )
    {
        $validated = $request->validate([
            'sap_doc_entry' => ['required', 'integer', 'min:1'],
        ]);

        if ($gateEntry->document_type !== 'Delivery') {
            abort(422, 'This Gate Entry is not a Delivery type.');
        }

        $docEntry = (int) $validated['sap_doc_entry'];

        if (
            DeliveryNoteLog::where('gate_entry_id', $gateEntry->id)
                ->where('sap_doc_entry', $docEntry)
                ->exists()
        ) {
            return redirect()
                ->route('gate-entries.show', $gateEntry->id)
                ->with('error', 'This Delivery Note is already saved.');
        }

        try {
            // Save karne se pehle SAP se fresh data fetch karo
            // $deliveryData = $sap->getDeliveryNoteDetails($docEntry);
            $deliveryData = $sap->getDeliveryNoteDetailsByDocEntry($docEntry);

            if (
                empty($deliveryData) ||
                (int) ($deliveryData['DocEntry'] ?? 0) !== $docEntry
            ) {
                return redirect()
                    ->route('gate-entries.show', $gateEntry->id)
                    ->with('error', 'Delivery Note not found in SAP.');
            }

            DB::transaction(function () use (
                $gateEntry,
                $deliveryData,
                $docEntry
            ) {
                $deliveryLog = DeliveryNoteLog::create([
                    'gate_entry_id' => $gateEntry->id,
                    'sap_doc_entry' => $docEntry,
                    'delivery_note_number' => $deliveryData['DocNum'] ?? null,
                    'customer_code' => $deliveryData['CardCode'] ?? null,
                    'customer_name' => $deliveryData['CardName'] ?? null,
                    'status' => 'Success',
                    'error_message' => null,
                ]);

                foreach ($deliveryData['DocumentLines'] ?? [] as $line) {
                    $deliveryLog->items()->create([
                        'line_num' => $line['LineNum'] ?? null,
                        'item_code' => $line['ItemCode'] ?? 'N/A',
                        'item_name' => $line['ItemDescription'] ?? null,
                        'quantity' => $line['Quantity'] ?? 0,
                        'unit' => $line['MeasureUnit'] ?? null,
                        'uom_code' => $line['UoMCode'] ?? null,
                    ]);
                }
            });

            return redirect()
                ->route('gate-entries.show', $gateEntry->id)
                ->with('success', 'Delivery Note saved successfully.');

        } catch (\Throwable $e) {

            report($e);

            return redirect()
                ->route('gate-entries.show', $gateEntry->id)
                ->with('error', 'Unable to save Delivery Note. Please try again.');
        }
    }



public function fetchInvoice(
    Request $request,
    GateEntry $gateEntry,
    SapService $sap
) {
    $validated = $request->validate([
        'sap_doc_num' => ['required', 'integer', 'min:1'],
    ]);

    if ($gateEntry->document_type !== 'Invoice') {
        abort(422, 'This Gate Entry is not an Invoice type.');
    }

    $docNum = (int) $validated['sap_doc_num'];

    try {

        // Fetch Invoice using DocNum
        $invoiceData = $sap->getInvoiceDetails($docNum);

        if (
            empty($invoiceData) ||
            (int) ($invoiceData['DocNum'] ?? 0) !== $docNum
        ) {
            return back()->withErrors([
                'sap_doc_num' => 'Invoice not found in SAP.',
            ]);
        }

        // Check if already saved in this Gate Entry
        $alreadySaved = InvoiceLog::where('gate_entry_id', $gateEntry->id)
            ->where('sap_doc_entry', $invoiceData['DocEntry'])
            ->exists();

        if ($alreadySaved) {
            return back()->withErrors([
                'sap_doc_num' => 'This Invoice is already saved.',
            ]);
        }

        // Preview on same page
        return redirect()
            ->route('gate-entries.show', $gateEntry->id)
            ->with('invoice_preview', $invoiceData);

    } catch (\Throwable $e) {

        report($e);

        return redirect()
            ->route('gate-entries.show', $gateEntry->id)
            ->withErrors([
                'sap_doc_num' => 'SAP Invoice fetch failed. Please check DocNum or SAP connection.',
            ]);
    }
}



// public function saveInvoice(
//     Request $request,
//     GateEntry $gateEntry,
//     SapService $sap
// ) {
//     $validated = $request->validate([
//         'sap_doc_entry' => ['required', 'integer', 'min:1'],
//     ]);

//     if ($gateEntry->document_type !== 'Invoice') {
//         abort(422, 'This Gate Entry is not an Invoice type.');
//     }

//     $docEntry = (int) $validated['sap_doc_entry'];

//     if (
//         InvoiceLog::where('gate_entry_id', $gateEntry->id)
//             ->where('sap_doc_entry', $docEntry)
//             ->exists()
//     ) {
//         return redirect()
//             ->route('gate-entries.show', $gateEntry->id)
//             ->with('error', 'This Invoice is already saved.');
//     }

//     try {
//         // Save karne se pehle SAP se fresh data fetch karo
//         $invoiceData = $sap->getInvoiceDetails($docEntry);

//         if (
//             empty($invoiceData) ||
//             (int) ($invoiceData['DocEntry'] ?? 0) !== $docEntry
//         ) {
//             return redirect()
//                 ->route('gate-entries.show', $gateEntry->id)
//                 ->with('error', 'Invoice not found in SAP.');
//         }

//         DB::transaction(function () use (
//             $gateEntry,
//             $invoiceData,
//             $docEntry
//         ) {
//             $invoiceLog = InvoiceLog::create([
//                 'gate_entry_id' => $gateEntry->id,
//                 'sap_doc_entry' => $docEntry,
//                 'invoice_number' => $invoiceData['DocNum'] ?? null,
//                 'customer_code' => $invoiceData['CardCode'] ?? null,
//                 'customer_name' => $invoiceData['CardName'] ?? null,
//                 'doc_date' => !empty($invoiceData['DocDate'])
//                     ? \Carbon\Carbon::parse($invoiceData['DocDate'])->toDateString()
//                     : null,
//                 'status' => 'Success',
//                 'error_message' => null,
//             ]);

//             foreach ($invoiceData['DocumentLines'] ?? [] as $line) {
//                 $invoiceLog->items()->create([
//                     'line_num' => $line['LineNum'] ?? null,
//                     'item_code' => $line['ItemCode'] ?? 'N/A',
//                     'item_description' => $line['ItemDescription'] ?? null,
//                     'quantity' => $line['Quantity'] ?? 0,
//                     'unit' => $line['MeasureUnit'] ?? null,
//                     'uom_code' => $line['UoMCode'] ?? null,
//                 ]);
//             }
//         });

//         return redirect()
//             ->route('gate-entries.show', $gateEntry->id)
//             ->with('success', 'Invoice saved successfully.');

//     } catch (\Throwable $e) {

//         report($e);

//         return redirect()
//             ->route('gate-entries.show', $gateEntry->id)
//             ->with('error', 'Unable to save Invoice. Please try again.');
//     }
// }


public function saveInvoice(
    Request $request,
    GateEntry $gateEntry,
    SapService $sap
) {
    $validated = $request->validate([
        'sap_doc_entry' => ['required', 'integer', 'min:1'],
    ]);

    if ($gateEntry->document_type !== 'Invoice') {
        abort(422, 'This Gate Entry is not an Invoice type.');
    }

    $docEntry = (int) $validated['sap_doc_entry'];

    if (
        InvoiceLog::where('gate_entry_id', $gateEntry->id)
            ->where('sap_doc_entry', $docEntry)
            ->exists()
    ) {
        return redirect()
            ->route('gate-entries.show', $gateEntry->id)
            ->with('error', 'This Invoice is already saved.');
    }

    try {

        // Fetch fresh Invoice using actual DocEntry
        $invoiceData = $sap->getInvoiceDetailsByDocEntry($docEntry);

        if (
            empty($invoiceData) ||
            (int) ($invoiceData['DocEntry'] ?? 0) !== $docEntry
        ) {
            return redirect()
                ->route('gate-entries.show', $gateEntry->id)
                ->with('error', 'Invoice not found in SAP.');
        }

        DB::transaction(function () use (
            $gateEntry,
            $invoiceData,
            $docEntry
        ) {

            $invoiceLog = InvoiceLog::create([
                'gate_entry_id' => $gateEntry->id,
                'sap_doc_entry' => $docEntry,
                'invoice_number' => $invoiceData['DocNum'] ?? null,
                'customer_code' => $invoiceData['CardCode'] ?? null,
                'customer_name' => $invoiceData['CardName'] ?? null,
                'doc_date' => !empty($invoiceData['DocDate'])
                    ? \Carbon\Carbon::parse($invoiceData['DocDate'])->toDateString()
                    : null,
                'status' => 'Success',
                'error_message' => null,
            ]);

            foreach ($invoiceData['DocumentLines'] ?? [] as $line) {

                $invoiceLog->items()->create([
                    'line_num' => $line['LineNum'] ?? null,
                    'item_code' => $line['ItemCode'] ?? 'N/A',
                    'item_description' => $line['ItemDescription'] ?? null,
                    'quantity' => $line['Quantity'] ?? 0,
                    'unit' => $line['MeasureUnit'] ?? null,
                    'uom_code' => $line['UoMCode'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('gate-entries.show', $gateEntry->id)
            ->with('success', 'Invoice saved successfully.');

    } catch (\Throwable $e) {

        report($e);

        return redirect()
            ->route('gate-entries.show', $gateEntry->id)
            ->with('error', 'Unable to save Invoice. Please try again.');
    }
}



}
