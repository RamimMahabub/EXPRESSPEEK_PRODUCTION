<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\SourcingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\CountryZone;
use Illuminate\Support\Facades\DB;
use App\Helpers\CountryHelper;

class SourcingRequestController extends Controller
{
    public function index()
    {
        $sourcingRequests = SourcingRequest::with(['items', 'invoices'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);
            
        return view('customer.sourcing-requests.index', compact('sourcingRequests'));
    }

    public function show(SourcingRequest $sourcingRequest)
    {
        abort_if($sourcingRequest->user_id !== auth()->id(), 403);
        $sourcingRequest->load(['items', 'invoices']);
        
        return view('customer.sourcing-requests.show', compact('sourcingRequest'));
    }

    public function edit(SourcingRequest $sourcingRequest)
    {
        abort_if($sourcingRequest->user_id !== auth()->id(), 403);
        
        // Only allow edit if status is new
        if ($sourcingRequest->status !== SourcingRequest::STATUS_NEW) {
            return redirect()->route('customer.sourcing-requests.index')
                ->with('error', 'You can only edit new requests.');
        }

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

        $formAction = route('customer.sourcing-requests.update', $sourcingRequest);
        
        return view('sourcing.edit', compact('sourcingRequest', 'formAction', 'countries'));
    }

    public function update(Request $request, SourcingRequest $sourcingRequest)
    {
        abort_if($sourcingRequest->user_id !== auth()->id(), 403);

        if ($sourcingRequest->status !== SourcingRequest::STATUS_NEW) {
            return redirect()->route('customer.sourcing-requests.index')
                ->with('error', 'You can only edit new requests.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'whatsapp_country_code' => 'required|string|max:10',
            'whatsapp_number' => 'required|string|max:50',
            'destination_country' => 'required|string|max:255',
            'destination_country_code' => 'required|string|size:2',
            'destination_address' => 'required|string|max:1000',
            'destination_city' => 'required|string|max:255',
            'destination_state' => 'nullable|string|max:255',
            'destination_postal_code' => 'nullable|string|max:50',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:1000',
            'items.*.link' => 'nullable|url|max:2000',
            'items.*.image' => 'nullable|image|max:5120',
            'items.*.id' => 'nullable|exists:sourcing_request_items,id'
        ]);

        $sourcingRequest->update([
            'customer_name' => $validated['customer_name'],
            'whatsapp_country_code' => $validated['whatsapp_country_code'],
            'whatsapp_number' => $validated['whatsapp_number'],
            'destination_country' => $validated['destination_country'],
            'destination_country_code' => $validated['destination_country_code'],
            'destination_address' => $validated['destination_address'],
            'destination_city' => $validated['destination_city'],
            'destination_state' => $validated['destination_state'],
            'destination_postal_code' => $validated['destination_postal_code'],
        ]);

        // Process items
        $existingItemIds = [];
        
        foreach ($validated['items'] as $itemData) {
            $imagePath = null;
            if (isset($itemData['image'])) {
                $imagePath = $itemData['image']->store('sourcing_images', 'public');
            }

            if (isset($itemData['id'])) {
                $existingItemIds[] = $itemData['id'];
                $item = $sourcingRequest->items()->find($itemData['id']);
                if ($item) {
                    $updateData = [
                        'product_description' => $itemData['description'],
                        'product_link' => $itemData['link'] ?? null,
                    ];
                    if ($imagePath) {
                        $updateData['product_image'] = $imagePath;
                    }
                    $item->update($updateData);
                }
            } else {
                $newItem = $sourcingRequest->items()->create([
                    'product_description' => $itemData['description'],
                    'product_link' => $itemData['link'] ?? null,
                    'product_image' => $imagePath,
                ]);
                $existingItemIds[] = $newItem->id;
            }
        }

        // Delete removed items
        $sourcingRequest->items()->whereNotIn('id', $existingItemIds)->delete();

        if ($request->filled('return_to')) {
            return redirect($request->return_to)
                ->with('success', 'Sourcing request updated successfully!');
        }

        return redirect()->route('customer.sourcing-requests.index')
            ->with('success', 'Sourcing request updated successfully!');
    }
}
