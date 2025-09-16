<?php

namespace App\Http\Controllers;

use App\Models\Gift;
use App\Models\GiftPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GiftController extends Controller
{
    public function index()
    {
        $gifts = Gift::with('photos')->latest()->get();

        $totalUSD = Gift::sum('usd_amount');
        $totalKHR = Gift::sum('khr_amount');
        $exchangeRate = 4000; // 4000 KHR = 1 USD
        $combinedTotalUSD = $totalUSD + ((float) $totalKHR / $exchangeRate);

        return view('gifts.index', compact('gifts', 'totalUSD', 'totalKHR', 'combinedTotalUSD', 'exchangeRate'));
    }

    public function create()
    {
        return view('gifts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'guest_name' => 'nullable|string|max:255',
            'usd_amount' => 'nullable|numeric',
            'khr_amount' => 'nullable|numeric',
            'source' => 'required|in:Cash,Envelope,Bank',
            'photos' => 'nullable',
            'photos.*' => 'image|max:2048',
            'other' => 'nullable|string|max:255',
            'photo_data' => 'nullable',
            'photo_data.*' => 'string',
            'stay_on_create' => 'nullable|in:on',
        ]);

        $gift = Gift::create([
            'guest_name' => $request->guest_name,
            'usd_amount' => $request->usd_amount ?? 0,
            'khr_amount' => $request->khr_amount ?? 0,
            'source' => $request->source,
            'other' => $request->other,
        ]);

        $firstPhotoPath = null;

        // Handle uploaded files (multiple)
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $uploaded) {
                if (!$uploaded->isValid()) { continue; }
                $stored = $uploaded->store('photos', 'public');
                GiftPhoto::create(['gift_id' => $gift->id, 'path' => $stored]);
                if ($firstPhotoPath === null) { $firstPhotoPath = $stored; }
            }
        }

        // Handle captured base64 photos (multiple)
        if (is_array($request->photo_data)) {
            foreach ($request->photo_data as $data) {
                if (!is_string($data)) { continue; }
                if (preg_match('/^data:image\/(png|jpg|jpeg);base64,/', $data, $matches)) {
                    $extension = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
                    $payload = substr($data, strpos($data, ',') + 1);
                    $binary = base64_decode($payload);
                    if ($binary === false) { continue; }
                    $filename = 'photos/' . uniqid('cap_', true) . '.' . $extension;
                    Storage::disk('public')->put($filename, $binary);
                    GiftPhoto::create(['gift_id' => $gift->id, 'path' => $filename]);
                    if ($firstPhotoPath === null) { $firstPhotoPath = $filename; }
                }
            }
        }

        if ($request->filled('stay_on_create')) {
            return redirect()->route('gifts.create')->with('success', 'Gift added successfully!');
        }

        return redirect()->route('gifts.index')->with('success', 'Gift added successfully!');
    }

    public function edit(Gift $gift)
    {
        $gift->load('photos');
        return view('gifts.edit', compact('gift'));
    }

    public function update(Request $request, Gift $gift)
    {
        $request->validate([
            'guest_name' => 'nullable|string|max:255',
            'usd_amount' => 'nullable|numeric',
            'khr_amount' => 'nullable|numeric',
            'source' => 'required|in:Cash,Envelope,Bank',
            'photos' => 'nullable',
            'photos.*' => 'image|max:2048',
            'other' => 'nullable|string|max:255',
            'photo_data' => 'nullable',
            'photo_data.*' => 'string',
        ]);

        $gift->update([
            'guest_name' => $request->guest_name,
            'usd_amount' => $request->usd_amount ?? 0,
            'khr_amount' => $request->khr_amount ?? 0,
            'source' => $request->source,
            'other' => $request->other,
        ]);

        // Handle uploaded files (multiple)
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $uploaded) {
                if (!$uploaded->isValid()) { continue; }
                $stored = $uploaded->store('photos', 'public');
                GiftPhoto::create(['gift_id' => $gift->id, 'path' => $stored]);
            }
        }

        // Handle captured base64 photos (multiple)
        if (is_array($request->photo_data)) {
            foreach ($request->photo_data as $data) {
                if (!is_string($data)) { continue; }
                if (preg_match('/^data:image\/(png|jpg|jpeg);base64,/', $data, $matches)) {
                    $extension = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
                    $payload = substr($data, strpos($data, ',') + 1);
                    $binary = base64_decode($payload);
                    if ($binary === false) { continue; }
                    $filename = 'photos/' . uniqid('cap_', true) . '.' . $extension;
                    Storage::disk('public')->put($filename, $binary);
                    GiftPhoto::create(['gift_id' => $gift->id, 'path' => $filename]);
                }
            }
        }

        return redirect()->route('gifts.index')->with('success', 'Gift updated successfully!');
    }

    public function deletePhoto(GiftPhoto $photo)
    {
        // Delete the file from storage
        Storage::disk('public')->delete($photo->path);

        // Delete the database record
        $photo->delete();

        return redirect()->back()->with('success', 'Photo deleted successfully!');
    }
}
