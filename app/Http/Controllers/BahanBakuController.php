<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Concerns\HasAutoNumber;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BahanBakuController extends Controller
{
    use HasAutoNumber;

    /**
     * Daftar bahan baku.
     * - Bisa dicari lewat ?q= (nama atau kode bahan)
     * - Diurutkan DESC berdasarkan kode (kode terbesar di atas)
     */
    public function index()
    {

        $q = trim((string) request('q'));

        $bahans = BahanBaku::query()
            ->withExists('detailBelis')
            // Filter hanya jalan kalau kata kunci diisi
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('nama_bahan', 'like', "%{$q}%")
                    ->orWhere('no_bahan', 'like', "%{$q}%");
            }))
            ->orderByDesc('no_bahan')
            ->paginate(25)
            ->withQueryString(); // kata kunci tetap terbawa saat pindah halaman

        return view('master.bahan.index', compact('bahans'));
    }

    public function create()
    {
        $noBahan = BahanBaku::nextNoBahan();

        return view('master.bahan.create', compact('noBahan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bahan' => ['required', 'string', 'max:100'],
            'satuan' => ['required', 'string', 'max:25'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($validated) {
            $validated['no_bahan'] = BahanBaku::nextNoBahan();
            $validated['is_active'] = true;

            BahanBaku::create($validated);
        });

        return redirect()->route('master.bahan.index')
            ->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function edit(BahanBaku $bahanBaku)
    {
        return view('master.bahan.edit', compact('bahanBaku'));
    }

    public function update(Request $request, BahanBaku $bahanBaku)
    {
        $validated = $request->validate([
            'nama_bahan' => ['required', 'string', 'max:100'],
            'satuan' => ['required', 'string', 'max:25'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $bahanBaku->update($validated);

        return redirect()->route('master.bahan.index')
            ->with('success', 'Bahan baku berhasil diperbarui.');
    }

    public function destroy(BahanBaku $bahanBaku)
    {
        if ($bahanBaku->digunakan()) {
            return back()->with('error', 'Bahan baku tidak dapat dihapus karena sudah digunakan dalam transaksi.');
        }

        try {
            $bahanBaku->delete();
        } catch (QueryException) {
            return back()->with('error', 'Bahan baku tidak dapat dihapus karena masih terikat dengan data transaksi.');
        }

        return redirect()->route('master.bahan.index')
            ->with('success', 'Bahan baku berhasil dihapus.');
    }

    /**
     * AJAX / Quick-store dari modal di form pembelian bahan
     */
    public function quickStore(Request $request)
    {
        $validated = $request->validate([
            'nama_bahan' => ['required', 'string', 'max:100'],
            'satuan' => ['required', 'string', 'max:25'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
        ]);

        $bahan = DB::transaction(function () use ($validated) {
            $validated['no_bahan'] = BahanBaku::nextNoBahan();
            $validated['is_active'] = true;

            return BahanBaku::create($validated);
        });

        return response()->json([
            'success' => true,
            'bahan' => $bahan,
        ]);
    }
}
