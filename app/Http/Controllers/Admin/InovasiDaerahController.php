<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InovasiDaerah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InovasiDaerahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inovasis = InovasiDaerah::latest()->paginate(10);

        return view('admin.inovasis.index', compact('inovasis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_inovasi'         => 'required|string|max:255',
            'nama_perangkat_daerah' => 'required|string|max:255',
            'nama_inovator'         => 'nullable|string|max:255',
            'tahapan_inovasi'       => 'required|in:inisiatif,uji_coba,penerapan',
            'inisiator_inovasi'     => 'required|in:kepala_daerah,anggota_dprd,perangkat_daerah,asn,masyarakat',
            'jenis_inovasi'         => 'required|in:digital,non_digital',
            'bentuk_inovasi'        => 'required|string|max:255',
            'urusan_pemerintahan'   => 'nullable|string|max:255',
            'waktu_uji_coba'        => 'nullable|date',
            'waktu_penerapan'       => 'nullable|date',
            'tahun_inovasi'         => 'required|integer|min:2000|max:2099',
            'rancang_bangun'        => 'required|string',
            'tujuan_inovasi'        => 'nullable|string',
            'manfaat_inovasi'       => 'nullable|string',
            'hasil_inovasi'         => 'nullable|string',
            'gambar_cover'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'dokumen_pedoman'       => 'nullable|file|mimes:pdf|max:10240',
            'link_video'            => 'nullable|url|max:255',
            'link_aplikasi'         => 'nullable|url|max:255',
            'is_published'          => 'required|boolean',
        ]);

        // Generate slug unik otomatis dari judul inovasi
        $slug = Str::slug($validated['judul_inovasi']);
        $count = InovasiDaerah::withTrashed()->where('slug', 'like', "{$slug}%")->count();
        $validated['slug'] = $count > 0 ? "{$slug}-" . ($count + 1) : $slug;

        $validated['user_id'] = Auth::id();

        if ($request->hasFile('dokumen_pedoman')) {
            $validated['dokumen_pedoman'] = $request->file('dokumen_pedoman')->store('inovasi/dokumen', 'public');
        }

        if ($request->hasFile('gambar_cover')) {
            $validated['gambar_cover'] = $request->file('gambar_cover')->store('inovasi/covers', 'public');
        }

        InovasiDaerah::create($validated);

        return redirect('/admin/inovasis')->with('success', 'Inovasi daerah berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $inovasi = InovasiDaerah::findOrFail($id);

        $validated = $request->validate([
            'judul_inovasi'         => 'required|string|max:255',
            'nama_perangkat_daerah' => 'required|string|max:255',
            'nama_inovator'         => 'nullable|string|max:255',
            'tahapan_inovasi'       => 'required|in:inisiatif,uji_coba,penerapan',
            'inisiator_inovasi'     => 'required|in:kepala_daerah,anggota_dprd,perangkat_daerah,asn,masyarakat',
            'jenis_inovasi'         => 'required|in:digital,non_digital',
            'bentuk_inovasi'        => 'required|string|max:255',
            'urusan_pemerintahan'   => 'nullable|string|max:255',
            'waktu_uji_coba'        => 'nullable|date',
            'waktu_penerapan'       => 'nullable|date',
            'tahun_inovasi'         => 'required|integer|min:2000|max:2099',
            'rancang_bangun'        => 'required|string',
            'tujuan_inovasi'        => 'nullable|string',
            'manfaat_inovasi'       => 'nullable|string',
            'hasil_inovasi'         => 'nullable|string',
            'gambar_cover'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'dokumen_pedoman'       => 'nullable|file|mimes:pdf|max:10240',
            'link_video'            => 'nullable|url|max:255',
            'link_aplikasi'         => 'nullable|url|max:255',
            'is_published'          => 'required|boolean',
        ]);

        $updateData = collect($validated)->except(['dokumen_pedoman', 'gambar_cover'])->toArray();

        // Perbarui slug jika judul inovasi berubah
        if ($inovasi->judul_inovasi !== $validated['judul_inovasi']) {
            $slug = Str::slug($validated['judul_inovasi']);
            $count = InovasiDaerah::withTrashed()
                ->where('slug', 'like', "{$slug}%")
                ->where('id', '!=', $inovasi->id)
                ->count();
            $updateData['slug'] = $count > 0 ? "{$slug}-" . ($count + 1) : $slug;
        }

        if ($request->hasFile('dokumen_pedoman')) {
            if ($inovasi->dokumen_pedoman && Storage::disk('public')->exists($inovasi->dokumen_pedoman)) {
                Storage::disk('public')->delete($inovasi->dokumen_pedoman);
            }
            $updateData['dokumen_pedoman'] = $request->file('dokumen_pedoman')->store('inovasi/dokumen', 'public');
        }

        if ($request->hasFile('gambar_cover')) {
            if ($inovasi->gambar_cover && Storage::disk('public')->exists($inovasi->gambar_cover)) {
                Storage::disk('public')->delete($inovasi->gambar_cover);
            }
            $updateData['gambar_cover'] = $request->file('gambar_cover')->store('inovasi/covers', 'public');
        }

        $inovasi->update($updateData);

        return redirect('/admin/inovasis')->with('success', 'Inovasi daerah berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $inovasi = InovasiDaerah::findOrFail($id);

        if ($inovasi->dokumen_pedoman && Storage::disk('public')->exists($inovasi->dokumen_pedoman)) {
            Storage::disk('public')->delete($inovasi->dokumen_pedoman);
        }

        if ($inovasi->gambar_cover && Storage::disk('public')->exists($inovasi->gambar_cover)) {
            Storage::disk('public')->delete($inovasi->gambar_cover);
        }

        $inovasi->delete();

        return back()->with('success', 'Inovasi daerah berhasil dihapus!');
    }
}