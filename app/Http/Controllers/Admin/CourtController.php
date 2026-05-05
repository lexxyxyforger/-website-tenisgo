<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Court;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourtController extends Controller
{
    public function index()
    {
        $courts = Court::orderByDesc('created_at')->paginate(10);
        return view('admin.courts.index', compact('courts'));
    }

    public function create()
    {
        return view('admin.courts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:100',
            'type'           => 'required|in:Indoor,Outdoor,Semi Indoor',
            'price_per_hour' => 'required|numeric|min:1000',
            'description'    => 'nullable|string',
            'location'       => 'nullable|string|max:200',
            'rating'         => 'nullable|numeric|min:1|max:5',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'image_url'      => 'nullable|url|max:500',
            'open_time'      => 'nullable|date_format:H:i',
            'close_time'     => 'nullable|date_format:H:i|after:open_time',
            'is_active'      => 'boolean',
        ]);

        // Image: prefer file upload over URL
        if ($request->hasFile('image')) {
            $validated['image']     = $request->file('image')->store('courts', 'public');
            $validated['image_url'] = null;
        } elseif ($request->filled('image_url')) {
            $validated['image']     = null;
        }

        $validated['is_active']   = $request->boolean('is_active', true);
        $validated['open_time']   = $request->input('open_time', '08:00');
        $validated['close_time']  = $request->input('close_time', '22:00');

        Court::create($validated);

        return redirect()->route('admin.courts.index')->with('success', 'Lapangan berhasil ditambahkan.');
    }

    public function edit(Court $court)
    {
        return view('admin.courts.edit', compact('court'));
    }

    public function update(Request $request, Court $court)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:100',
            'type'           => 'required|in:Indoor,Outdoor,Semi Indoor',
            'price_per_hour' => 'required|numeric|min:1000',
            'description'    => 'nullable|string',
            'location'       => 'nullable|string|max:200',
            'rating'         => 'nullable|numeric|min:1|max:5',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'image_url'      => 'nullable|url|max:500',
            'open_time'      => 'nullable|date_format:H:i',
            'close_time'     => 'nullable|date_format:H:i|after:open_time',
            'is_active'      => 'boolean',
        ]);

        // Image: prefer uploaded file
        if ($request->hasFile('image')) {
            if ($court->image) Storage::disk('public')->delete($court->image);
            $validated['image']     = $request->file('image')->store('courts', 'public');
            $validated['image_url'] = null;
        } elseif ($request->filled('image_url')) {
            // Use URL — optionally clear local image
            $validated['image_url'] = $request->input('image_url');
            // Keep existing local image unless user explicitly provides URL
        } else {
            // Neither: keep existing
            unset($validated['image_url']);
        }

        $validated['is_active']  = $request->boolean('is_active', true);
        $validated['open_time']  = $request->input('open_time', $court->open_time ?? '08:00');
        $validated['close_time'] = $request->input('close_time', $court->close_time ?? '22:00');

        $court->update($validated);

        return redirect()->route('admin.courts.index')->with('success', 'Lapangan berhasil diperbarui.');
    }

    public function destroy(Court $court)
    {
        if ($court->image) Storage::disk('public')->delete($court->image);
        $court->delete();
        return redirect()->route('admin.courts.index')->with('success', 'Lapangan berhasil dihapus.');
    }
}
