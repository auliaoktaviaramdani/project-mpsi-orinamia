<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Concerns\HasAutoNumber;
use App\Models\DetailBeli;
use App\Models\Pembelian;
use App\Models\Supplier;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PembelianController extends Controller
{
    use HasAutoNumber;

    public function index(Request $request)
    {
        $search = trim((string) $request->get('q', ''));

        $pembelians = Pembelian::with(['supplier', 'user'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('no_beli', 'like', "%{$search}%")
                        ->orWhere('no_faktur', 'like', "%{$search}%")
                        ->orWhereHas('supplier', function ($sq) use ($search) {
                            $sq->where('nama', 'like', "%{$search}%")
                                ->orWhere('no_supplier', 'like', "%{$search}%");
                        });
                });
            })
            ->orderByDesc('tgl_beli')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('pembelian.index', compact('pembelians', 'search'));
    }

    public function show(Pembelian $pembelian)
    {
        $pembelian->load(['supplier', 'user', 'details.bahan']);

        return view('pembelian.show', compact('pembelian'));
    }

    public function create()
    {
        $suppliers = Supplier::where('is_active', true)->orderBy('nama')->get();
        $bahans = BahanBaku::where('is_active', true)->orderBy('nama_bahan')->get();
        $noBeli = Pembelian::nextNoPembelian();
        $today = now()->toDateString();

        return view('pembelian.create', compact('suppliers', 'bahans', 'noBeli', 'today'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:supplier,id'],
            'no_faktur' => ['nullable', 'string', 'max:50'],
            'foto_faktur' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tgl_beli' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.bahan_id' => ['required', 'exists:bahan_baku,id'],
            'items.*.qty' => ['required', 'numeric', 'min:0.01'],
            'items.*.harga_satuan_saat_transaksi' => ['required', 'numeric', 'min:0'],
        ]);

        // Revisi #9: simpan bukti faktur (opsional) di disk public; bersihkan bila transaksi DB gagal
        $fotoPath = $request->hasFile('foto_faktur')
            ? $request->file('foto_faktur')->store('faktur-pembelian', 'public')
            : null;

        try {
            $pembelian = DB::transaction(function () use ($validated, $fotoPath) {
                $total = 0;
                foreach ($validated['items'] as $item) {
                    $total += (float) $item['qty'] * (float) $item['harga_satuan_saat_transaksi'];
                }

                $noBeli = Pembelian::nextNoPembelian();

                $pembelian = Pembelian::create([
                    'no_beli' => $noBeli,
                    'supplier_id' => $validated['supplier_id'],
                    'user_id' => Auth::id(),
                    'no_faktur' => $validated['no_faktur'] ?? null,
                    'foto_faktur' => $fotoPath,
                    'tgl_beli' => $validated['tgl_beli'],
                    'total_beli' => $total,
                ]);

                foreach ($validated['items'] as $item) {
                    $subtotal = (float) $item['qty'] * (float) $item['harga_satuan_saat_transaksi'];
                    DetailBeli::create([
                        'pembelian_id' => $pembelian->id,
                        'bahan_id' => $item['bahan_id'],
                        'qty' => $item['qty'],
                        'harga_satuan_saat_transaksi' => $item['harga_satuan_saat_transaksi'],
                        'subtotal' => $subtotal,
                    ]);
                }

                return $pembelian;
            });
        } catch (\Throwable $e) {
            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }

            throw $e;
        }

        Log::info('pembelian.created', [
            'actor_id' => Auth::id(),
            'pembelian_id' => $pembelian->id,
            'no_beli' => $pembelian->no_beli,
            'total_beli' => (float) $pembelian->total_beli,
        ]);

        return redirect()->route('pembelian.index')
            ->with('success', 'Pembelian bahan berhasil dicatat.');
    }

    /**
     * Revisi #9: form edit data induk pembelian (supplier, faktur, tanggal, bukti faktur).
     * Item bahan & harga tidak diubah agar snapshot harga (BR-06) tetap utuh.
     */
    public function edit(Pembelian $pembelian)
    {
        $pembelian->load(['supplier', 'details.bahan']);
        $suppliers = Supplier::where('is_active', true)->orderBy('nama')->get();

        return view('pembelian.edit', compact('pembelian', 'suppliers'));
    }

    public function update(Request $request, Pembelian $pembelian)
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:supplier,id'],
            'no_faktur' => ['nullable', 'string', 'max:50'],
            'tgl_beli' => ['required', 'date'],
            'foto_faktur' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'boolean'],
        ]);

        $fotoLama = $pembelian->foto_faktur;
        $fotoBaru = $fotoLama;

        if ($request->hasFile('foto_faktur')) {
            $fotoBaru = $request->file('foto_faktur')->store('faktur-pembelian', 'public');
        } elseif ($request->boolean('hapus_foto')) {
            $fotoBaru = null;
        }

        $pembelian->update([
            'supplier_id' => $validated['supplier_id'],
            'no_faktur' => $validated['no_faktur'] ?? null,
            'tgl_beli' => $validated['tgl_beli'],
            'foto_faktur' => $fotoBaru,
        ]);

        // Hapus file lama dari storage bila diganti / dihapus
        if ($fotoLama && $fotoLama !== $fotoBaru) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('pembelian.show', $pembelian)
            ->with('success', 'Data pembelian '.$pembelian->no_beli.' berhasil diperbarui.');
    }

    public function cetak(Pembelian $pembelian)
    {
        $pembelian->load(['supplier', 'user', 'details.bahan']);

        return view('pembelian.cetak', compact('pembelian'));
    }

    /**
     * Hapus transaksi pembelian bahan baku khusus Admin (DEF-13)
     */
    public function destroy(Pembelian $pembelian)
    {
        $noBeli = $pembelian->no_beli;

        try {
            DB::transaction(function () use ($pembelian) {
                $pembelian->details()->delete();
                $pembelian->delete();
            });
        } catch (QueryException) {
            return back()->with('error', 'Transaksi pembelian tidak dapat dihapus karena masih terikat dengan data lain.');
        }

        if ($pembelian->foto_faktur) {
            Storage::disk('public')->delete($pembelian->foto_faktur);
        }

        Log::info('pembelian.deleted', [
            'actor_id' => Auth::id(),
            'no_beli' => $noBeli,
        ]);

        return redirect()->route('pembelian.index')
            ->with('success', 'Transaksi pembelian '.$noBeli.' berhasil dihapus.');
    }
}
