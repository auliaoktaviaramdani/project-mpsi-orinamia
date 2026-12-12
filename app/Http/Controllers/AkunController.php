<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AkunController extends Controller
{
        public function index(Request $request)
    {
        $search = trim((string) $request->get('q', ''));

        $akuns = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('role', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('master.akun.index', compact('akuns', 'search'));
    }

    public function create()
    {
        return view('master.akun.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'owner'])],
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()->route('akun.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(User $akun)
    {
        return view('master.akun.edit', compact('akun'));
    }

    public function update(Request $request, User $akun)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($akun->id)],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'owner'])],
        ]);

        if ($akun->id === Auth::id() && $validated['role'] !== 'owner') {
            return back()
                ->withInput()
                ->with('error', 'Anda tidak dapat menurunkan peran akun Owner yang sedang digunakan.');
        }

        if ($akun->role === 'owner' && $validated['role'] !== 'owner' && User::where('role', 'owner')->count() <= 1) {
            return back()
                ->withInput()
                ->with('error', 'Minimal harus terdapat satu akun Owner / Pimpinan aktif di sistem.');
        }

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'role' => $validated['role'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $akun->update($data);

        return redirect()->route('akun.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $akun)
    {
        if ($akun->id === Auth::id()) {
            return back()->with('error', 'Tidak dapat menghapus akun yang sedang digunakan.');
        }

        if ($akun->role === 'owner' && User::where('role', 'owner')->count() <= 1) {
            return back()->with('error', 'Minimal harus terdapat satu akun Owner / Pimpinan aktif di sistem.');
        }

        if ($akun->digunakan()) {
            return back()->with('error', 'Akun tidak dapat dihapus karena masih tercatat dalam riwayat transaksi penjualan, pembelian, atau pembayaran.');
        }

        try {
            $akun->delete();
        } catch (QueryException) {
            return back()->with('error', 'Akun tidak dapat dihapus karena masih terikat dengan data transaksi di sistem.');
        }

        return redirect()->route('akun.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}
