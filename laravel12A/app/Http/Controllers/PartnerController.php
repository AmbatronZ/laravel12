<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartnerController extends Controller
{
    // ── LIST semua partner di admin
    public function index()
    {
        $partners = Partner::orderBy('order')->get();
        return view('admin.partners.index', compact('partners'));
    }

    // ── Form tambah partner baru
    public function create()
    {
        return view('admin.partners.form', ['partner' => null]);
    }

    // ── Simpan partner baru
    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:100',
            'logo'      => 'required|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'website'   => 'nullable|url',
            'is_active' => 'boolean',
            'order'     => 'integer',
        ]);

        $logoPath = $request->file('logo')->store('partners', 'public');

        Partner::create([
            'name'      => $request->name,
            'logo'      => $logoPath,
            'website'   => $request->website,
            'is_active' => $request->boolean('is_active', true),
            'order'     => $request->order ?? 0,
        ]);

        return redirect()->route('admin.partners.index')
                         ->with('success', 'Partner "' . $request->name . '" berhasil ditambahkan!');
    }

    // ── Form edit partner
    public function edit(Partner $partner)
    {
        return view('admin.partners.form', compact('partner'));
    }

    // ── Update partner
    public function update(Request $request, Partner $partner)
    {
        $request->validate([
            'name'      => 'required|string|max:100',
            'logo'      => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'website'   => 'nullable|url',
            'is_active' => 'boolean',
            'order'     => 'integer',
        ]);

        $data = [
            'name'      => $request->name,
            'website'   => $request->website,
            'is_active' => $request->boolean('is_active', true),
            'order'     => $request->order ?? 0,
        ];

        // Ganti logo hanya kalau ada upload baru
        if ($request->hasFile('logo')) {
            Storage::disk('public')->delete($partner->logo);
            $data['logo'] = $request->file('logo')->store('partners', 'public');
        }

        $partner->update($data);

        return redirect()->route('admin.partners.index')
                         ->with('success', 'Partner "' . $partner->name . '" berhasil diupdate!');
    }

    // ── Hapus partner
    public function destroy(Partner $partner)
    {
        Storage::disk('public')->delete($partner->logo);
        $name = $partner->name;
        $partner->delete();

        return redirect()->route('admin.partners.index')
                         ->with('success', 'Partner "' . $name . '" berhasil dihapus.');
    }
}