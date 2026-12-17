<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\CountryHelper;
use App\Http\Controllers\Controller;
use App\Models\CountryZone;
use App\Models\Shipment;
use App\Models\SourcingRequest;
use App\Support\Code128Barcode;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SourcingRequestController extends Controller
{
    public function create()
    {
        $storeRoute = route('admin.sourcing-requests.store');
        $isAdmin = true;
        $quoteCountries = \App\Models\CountryZone::query()
            ->select('country_code', \Illuminate\Support\Facades\DB::raw('MAX(country_name) as original_name'))
            ->whereNotNull('country_code')
            ->groupBy('country_code')
            ->get()
            ->map(fn ($country) => (object) [
                'country_code' => $country->country_code,
                'country_name' => \App\Helpers\CountryHelper::getCanonicalName($country->country_code),
            ])
            ->filter(fn ($country) => !empty($country->country_name))
            ->sortBy('country_name')
            ->values();
        return view('sourcing.create-wizard', compact('storeRoute', 'isAdmin', 'quoteCountries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:191',
            'whatsapp_country_code' => 'required|string|max:10',
            'whatsapp_number' => 'required|string|max:30',
            'destination_country' => 'required|string|max:255',
            'destination_country_code' => 'required|string|size:2',
            'destination_address' => 'required|string|max:1000',
            'destination_address2' => 'nullable|string|max:1000',
            'destination_address3' => 'nullable|string|max:1000',
            'destination_city' => 'required|string|max:255',
            'destination_state' => 'nullable|string|max:255',
            'destination_postal_code' => 'nullable|string|max:50',
            'products' => 'required|array|min:1',
            'products.*.description' => 'required|string|max:1000',
            'products.*.link' => 'required|string|max:2000',
            'products.*.image' => 'nullable|image|max:5120',
        ]);

        $sourcingRequest = SourcingRequest::create([
            'reference_number' => SourcingRequest::generateReferenceNumber(),
            'customer_name' => $validated['customer_name'],
            'whatsapp_country_code' => $validated['whatsapp_country_code'],
            'whatsapp_number' => $validated['whatsapp_number'],
            'destination_country' => $validated['destination_country'],
            'destination_country_code' => $validated['destination_country_code'],
            'destination_address' => trim($validated['destination_address'] . ' ' . ($validated['destination_address2'] ?? '') . ' ' . ($validated['destination_address3'] ?? '')),
            'destination_city' => $validated['destination_city'],
            'destination_state' => $validated['destination_state'],
            'destination_postal_code' => $validated['destination_postal_code'],
            'status' => 'new',
            'user_id' => auth()->id(), // Alternatively, look up user by phone number
        ]);

        foreach ($validated['products'] as $productData) {
            $imagePath = null;
            if (isset($productData['image']) && $productData['image']) {
                $imagePath = $productData['image']->store('sourcing-requests', 'public');
            }

            $sourcingRequest->items()->create([
                'product_description' => $productData['description'],
                'product_link' => $productData['link'] ?? null,
                'product_image' => $imagePath,
                'status' => 'pending',
                'quantity' => max((int) ($productData['quantity'] ?? 1), 1),
            ]);
        }

        return redirect()->route('admin.sourcing-requests.show', $sourcingRequest)
            ->with('success', 'Sourcing Request created successfully.');
    }

    /**
     * List all sourcing requests with optional status filter.
     */
    public function index(Request $request)
    {
        $query = SourcingRequest::with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('whatsapp_number', 'like', "%{$search}%");
            });
        }

        $sourcingRequests = $query->paginate(20)->withQueryString();
        $statuses = SourcingRequest::statuses();

        // Count new requests for the badge
        $newCount = SourcingRequest::where('status', SourcingRequest::STATUS_NEW)->count();

        return view('admin.sourcing.index', compact('sourcingRequests', 'statuses', 'newCount'));
    }

    /**
     * Show a single sourcing request.
     */
    public function show(SourcingRequest $sourcingRequest)
    {
        $sourcingRequest->load('user', 'items', 'carrier');
        $statuses = SourcingRequest::statuses();
        $carriers = \App\Models\Carrier::orderBy('name')->get();
        return view('admin.sourcing.show', compact('sourcingRequest', 'statuses', 'carriers'));
    }

    public function edit(SourcingRequest $sourcingRequest)
    {
        $sourcingRequest->load('items');
        
        $countries = CountryZone::query()
            ->select('country_code', DB::raw('MAX(country_name) as original_name'))
            ->whereNotNull('country_code')
            ->groupBy('country_code')
            ->get()
            ->map(fn ($country) => (object) [
                'country_code' => $country->country_code,
                'country_name' => CountryHelper::getCanonicalName($country->country_code),
            ])
            ->filter(fn ($country) => $country->country_name !== '')
            ->sortBy('country_name')
            ->values();

        $formAction = route('admin.sourcing-requests.update-details', $sourcingRequest);
        return view('sourcing.edit', compact('sourcingRequest', 'formAction', 'countries'));
    }

    /**
     * Update details, customer info, items (from the edit view)
     */
    public function updateDetails(Request $request, SourcingRequest $sourcingRequest)
    {
        if (!$request->has('items') && $request->has('products')) {
            $request->merge(['items' => $request->input('products')]);
        }

        $validated = $request->validate([
            'customer_name'            => 'required|string|max:255',
            'customer_email'           => 'nullable|email|max:255',
            'customer_phone_type'      => 'nullable|string|max:30',
            'whatsapp_country_code'    => 'required|string|max:10',
            'whatsapp_number'          => 'required|string|max:50',
            'destination_country'      => 'required|string|max:255',
            'destination_country_code' => 'nullable|string|max:10',
            'destination_address'      => 'required|string|max:1000',
            'destination_address2'     => 'nullable|string|max:1000',
            'destination_address3'     => 'nullable|string|max:1000',
            'destination_city'         => 'required|string|max:255',
            'destination_state'        => 'nullable|string|max:255',
            'destination_postal_code'  => 'nullable|string|max:50',
            'items'                    => 'required|array|min:1',
            'items.*.description'      => 'required|string|max:1000',
            'items.*.quantity'         => 'nullable|integer|min:1|max:9999',
            'items.*.link'             => 'nullable|string|max:2000',
            'items.*.image'            => 'nullable|image|max:5120',
            'items.*.id'               => 'nullable|integer|exists:sourcing_request_items,id',
        ]);

        DB::transaction(function () use ($validated, $sourcingRequest) {
            $sourcingRequest->update([
                'customer_name'            => $validated['customer_name'],
                'customer_email'           => $validated['customer_email'] ?? $sourcingRequest->customer_email,
                'customer_phone_type'      => $validated['customer_phone_type'] ?? $sourcingRequest->customer_phone_type,
                'whatsapp_country_code'    => $validated['whatsapp_country_code'],
                'whatsapp_number'          => $validated['whatsapp_number'],
                'destination_country'      => $validated['destination_country'],
                'destination_country_code' => $validated['destination_country_code'] ?? $sourcingRequest->destination_country_code,
                'destination_address'      => $validated['destination_address'],
                'destination_address2'     => $validated['destination_address2'] ?? null,
                'destination_address3'     => $validated['destination_address3'] ?? null,
                'destination_city'         => $validated['destination_city'],
                'destination_state'        => $validated['destination_state'] ?? null,
                'destination_postal_code'  => $validated['destination_postal_code'] ?? null,
            ]);

            $existingItemIds = [];
            foreach ($validated['items'] as $itemData) {
                $imagePath = null;
                if (!empty($itemData['image'])) {
                    $imagePath = $itemData['image']->store('sourcing_images', 'public');
                }

                $quantity = max(1, (int) ($itemData['quantity'] ?? 1));

                if (!empty($itemData['id'])) {
                    $item = $sourcingRequest->items()->find($itemData['id']);
                    if ($item) {
                        $existingItemIds[] = $item->id;
                        $updateData = [
                            'product_description' => $itemData['description'],
                            'quantity'            => $quantity,
                            'product_link'        => $itemData['link'] ?? null,
                        ];
                        if ($imagePath) {
                            $updateData['product_image'] = $imagePath;
                        }
                        $item->update($updateData);
                        continue;
                    }
                }

                $newItem = $sourcingRequest->items()->create([
                    'product_description' => $itemData['description'],
                    'quantity'            => $quantity,
                    'product_link'        => $itemData['link'] ?? null,
                    'product_image'       => $imagePath,
                ]);
                $existingItemIds[] = $newItem->id;
            }

            $sourcingRequest->items()->whereNotIn('id', $existingItemIds)->delete();
        });

        if ($request->filled('return_to')) {
            return redirect($request->return_to)
                ->with('success', 'Sourcing request details updated successfully!');
        }

        return redirect()->route('admin.sourcing-requests.show', $sourcingRequest)
            ->with('success', 'Sourcing request details updated successfully!');
    }

    /**
     * Update status, notes, and quote for a sourcing request.
     */
    public function update(Request $request, SourcingRequest $sourcingRequest)
    {
        $data = $request->validate([
            'status'          => ['required', Rule::in(array_keys(SourcingRequest::statuses()))],
            'admin_notes'     => 'nullable|string|max:2000',
            'carrier_tracking_number' => 'nullable|string|max:191',
            'carrier_id'      => 'nullable|exists:carriers,id',
            'shipment_id'     => 'nullable|exists:shipments,id',
            'weight'          => 'nullable|numeric|min:0|max:99999',
            'total_packages'  => 'nullable|integer|min:1|max:999',
            'dimensions'      => 'nullable|string|max:100',
        ]);

        if (empty($data['total_packages'])) {
            $data['total_packages'] = 1;
        }

        $originalStatus = $sourcingRequest->status;
        $sourcingRequest->update($data);

        if (array_key_exists('status', $data) && $originalStatus !== $sourcingRequest->status) {
            $this->notifySourcingStatusChange($sourcingRequest);
        }

        return redirect()
            ->route('admin.sourcing-requests.show', $sourcingRequest)
            ->with('success', 'Sourcing request updated successfully.');
    }

    public function updateInline(Request $request, SourcingRequest $sourcingRequest)
    {
        $data = $request->validate([
            'status' => ['nullable', Rule::in(array_keys(SourcingRequest::statuses()))],
            'carrier_tracking_number' => 'nullable|string|max:191',
            'carrier_id' => 'nullable|exists:carriers,id',
        ]);

        if (empty($data)) {
            return response()->json(['success' => false, 'message' => 'No data provided.'], 422);
        }

        $originalStatus = $sourcingRequest->status;
        $sourcingRequest->update($data);

        if (array_key_exists('status', $data) && $originalStatus !== $sourcingRequest->status) {
            $this->notifySourcingStatusChange($sourcingRequest);
        }

        return response()->json([
            'success' => true,
            'shipment' => [
                'id' => $sourcingRequest->id,
                'status' => $sourcingRequest->status,
                'carrier_tracking_number' => $sourcingRequest->carrier_tracking_number,
                'status_label' => $sourcingRequest->status_label
            ]
        ]);
    }

    private function notifySourcingStatusChange(SourcingRequest $sourcingRequest): void
    {
        $notification = new \App\Notifications\SourcingRequestStatusUpdatedNotification($sourcingRequest);

        if ($sourcingRequest->user) {
            $sourcingRequest->user->notify($notification);
        }

        if ($sourcingRequest->shipment?->agent && $sourcingRequest->shipment->agent->id !== $sourcingRequest->user_id) {
            $sourcingRequest->shipment->agent->notify($notification);
        }
    }

    /**
     * Delete a sourcing request.
     */
    public function destroy(SourcingRequest $sourcingRequest)
    {
        $reference = $sourcingRequest->reference_number;
        $sourcingRequest->delete();

        return redirect()
            ->route('admin.sourcing-requests.index')
            ->with('success', "Request {$reference} has been deleted successfully.");
    }

    /**
     * Delete an item from a sourcing request.
     */
    public function destroyItem(SourcingRequest $sourcingRequest, $item)
    {
        $sourcingItem = $sourcingRequest->items()->findOrFail($item);
        $itemDescription = $sourcingItem->product_description;
        
        $sourcingItem->delete();

        // Create whatsapp notification link
        $phone = $sourcingRequest->full_whatsapp;
        $msg = urlencode(
            "Hi {$sourcingRequest->customer_name}, this is ExpressPeek regarding your sourcing request {$sourcingRequest->reference_number}. We are sorry to inform you that we could not source the following item:\n\n{$itemDescription}"
        );
        $whatsappLink = "https://wa.me/{$phone}?text={$msg}";

        return redirect()
            ->route('admin.sourcing-requests.show', $sourcingRequest)
            ->with('success', 'Product removed successfully.')
            ->with('whatsapp_notify_link', $whatsappLink);
    }

    /**
     * Reject an item from a sourcing request.
     */
    public function rejectItem(\Illuminate\Http\Request $request, SourcingRequest $sourcingRequest, $item)
    {
        $data = $request->validate([
            'rejection_reason' => 'required|string|max:1000'
        ]);

        $sourcingItem = $sourcingRequest->items()->findOrFail($item);
        $sourcingItem->update([
            'status' => 'rejected',
            'rejection_reason' => $data['rejection_reason']
        ]);

        // Send in-app notification if it's a registered user
        if ($sourcingRequest->user) {
            $sourcingRequest->user->notify(new \App\Notifications\SourcingItemRejectedNotification($sourcingItem));
        }

        // Create whatsapp notification link for guests or quick chat
        $phone = $sourcingRequest->full_whatsapp;
        $msg = urlencode(
            "Hi {$sourcingRequest->customer_name}, this is ExpressPeek regarding your sourcing request {$sourcingRequest->reference_number}. We are sorry to inform you that we cannot source the following item:\n\n{$sourcingItem->product_description}\n\nReason: {$data['rejection_reason']}"
        );
        $whatsappLink = "https://wa.me/{$phone}?text={$msg}";

        return redirect()
            ->route('admin.sourcing-requests.show', $sourcingRequest)
            ->with('success', 'Product marked as rejected.')
            ->with('whatsapp_notify_link', $whatsappLink);
    }

    /**
     * Render printable shipping label for a sourcing request.
     */
    public function printLabel(SourcingRequest $sourcingRequest)
    {
        abort_if(
            blank($sourcingRequest->carrier_tracking_number) && ! in_array($sourcingRequest->status, [SourcingRequest::STATUS_SHIPPED, SourcingRequest::STATUS_COMPLETED], true),
            404,
            'Add a carrier tracking number or update status to Shipped before generating this label.'
        );

        $sourcingRequest->loadMissing(['carrier', 'items', 'user', 'shipment']);

        $trackingNumber = (string) ($sourcingRequest->tracking_number ?: $sourcingRequest->reference_number);
        $trackingUrl = route('track', ['tracking' => $trackingNumber]);
        $hideTrackingQr = false;

        $renderer = new ImageRenderer(new RendererStyle(220), new SvgImageBackEnd());
        $qrSvg = (new Writer($renderer))->writeString($trackingUrl);
        $barcodeSvg = Code128Barcode::svg($trackingNumber, 58, 2);

        $logoMarkSvg = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120">
  <circle cx="60" cy="56" r="42" fill="none" stroke="#0754a6" stroke-width="7"/>
  <path d="M17 56 103 20 70 99 55 68z" fill="#073b91"/>
  <path d="m17 56 38 12 48-48-61 37z" fill="#fff"/>
  <path d="M69 99 55 68l48-48z" fill="#086fc2"/>
  <path d="M11 92 35 78M8 103l29-18" fill="none" stroke="#164b9c" stroke-width="3"/>
</svg>
SVG;
        $logoDataUri = 'data:image/svg+xml;base64,' . base64_encode($logoMarkSvg);
        $pdfLogoPath = resource_path('images/express-peek-logo-pdf.png');
        if (is_file($pdfLogoPath) && is_readable($pdfLogoPath)) {
            $logoDataUri = 'data:image/png;base64,' . base64_encode(file_get_contents($pdfLogoPath));
        }

        $linked = $sourcingRequest->shipment;
        $activeItems = $sourcingRequest->items
            ->filter(fn ($item) => ($item->status ?? '') !== 'rejected')
            ->map(fn ($item) => [
                'name' => $item->product_description ?: $item->description ?: 'Sourced item',
                'quantity' => max((int) ($item->quantity ?? 1), 1),
                'value_per_item' => 0,
            ])
            ->values()
            ->all();

        $shipment = new Shipment([
            'tracking_number' => $trackingNumber,
            'carrier_tracking_number' => $sourcingRequest->carrier_tracking_number,
            'carrier_name' => $sourcingRequest->carrier?->name ?: $sourcingRequest->carrier_name ?: 'Carrier',
            'shipment_type' => $linked?->shipment_type ?: 'non_document',
            'sender_is_business' => true,
            'sender_company' => $linked?->sender_company ?: 'Express Peek',
            'sender_name' => $linked?->sender_name ?: 'Express Peek Sourcing Hub',
            'sender_address' => $linked?->sender_address ?: '62-63 Shena Kollayn Business Centre, Motijheel Rd',
            'sender_address2' => $linked?->sender_address2,
            'sender_address3' => $linked?->sender_address3,
            'sender_city' => $linked?->sender_city ?: 'Dhaka',
            'sender_state' => $linked?->sender_state,
            'sender_postal_code' => $linked?->sender_postal_code ?: '1000',
            'sender_country' => $linked?->sender_country ?: 'Bangladesh',
            'sender_phone_code' => $linked?->sender_phone_code ?: '+880',
            'sender_phone' => $linked?->sender_phone ?: '1400-659902',
            'receiver_is_business' => (bool) $sourcingRequest->customer_is_business,
            'receiver_company' => $sourcingRequest->customer_company,
            'receiver_name' => $sourcingRequest->customer_name,
            'receiver_address' => $sourcingRequest->destination_address ?: $sourcingRequest->customer_address,
            'receiver_address2' => $sourcingRequest->destination_address2 ?: $sourcingRequest->customer_address2,
            'receiver_address3' => $sourcingRequest->destination_address3 ?: $sourcingRequest->customer_address3,
            'receiver_city' => $sourcingRequest->destination_city ?: $sourcingRequest->customer_city,
            'receiver_state' => $sourcingRequest->destination_state ?: $sourcingRequest->customer_state,
            'receiver_postal_code' => $sourcingRequest->destination_postal_code ?: $sourcingRequest->customer_postal_code,
            'receiver_country' => $sourcingRequest->destination_country ?: $sourcingRequest->customer_country,
            'receiver_phone_code' => $sourcingRequest->whatsapp_country_code,
            'receiver_phone' => $sourcingRequest->whatsapp_number,
            'items' => ! empty($activeItems) ? $activeItems : ($linked?->items ?: []),
            'description' => 'Sourcing Request ' . $sourcingRequest->reference_number,
            'packages' => $linked?->packages ?: [],
            'total_packages' => $sourcingRequest->total_packages ?: ($linked?->total_packages ?: 1),
            'total_weight' => $sourcingRequest->weight !== null ? (float) $sourcingRequest->weight : ($linked?->total_weight ?: ($linked?->weight ?: 0)),
            'weight' => $sourcingRequest->weight !== null ? (float) $sourcingRequest->weight : ($linked?->weight ?: 0),
            'dimensions' => $sourcingRequest->dimensions ?: $linked?->dimensions,
        ]);
        $shipment->setRelation('carrier', $sourcingRequest->carrier);
        $shipment->setRelation('sender', $sourcingRequest->user);

        return view('admin.shipments.label-print-v2', compact(
            'shipment',
            'trackingUrl',
            'qrSvg',
            'barcodeSvg',
            'logoDataUri',
            'hideTrackingQr'
        ));
    }
}
