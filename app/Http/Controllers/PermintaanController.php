<?php

namespace App\Http\Controllers;

use App\Models\{Dataset, Permintaan};
use Illuminate\Http\Request;

class PermintaanController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Permintaan::with(['dataset', 'user'])->orderBy('id');
        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        return view('permintaan.index', ['permintaans' => $query->get(), 'datasets' => Dataset::all()]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->role === 'pemohon', 403);
        $data = $request->validate([
            'dataset_id' => 'required|exists:datasets,id',
            'catatan' => 'required|string|max:200',
        ]);
        $request->user()->permintaans()->create($data + ['kode' => Permintaan::kodeBaru()]);

        return redirect()->route('permintaan.index')->with('sukses', 'Permintaan dikirim.');
    }

    public function show(Request $request, Permintaan $permintaan)
    {
        $user = $request->user();
        abort_unless($user->role === 'admin' || $permintaan->user_id === $user->id, 403);

        return view('permintaan.show', compact('permintaan'));
    }

    public function putuskan(Request $request, Permintaan $permintaan)
    {
        abort_unless($request->user()->role === 'admin', 403);
        abort_unless($permintaan->status === 'menunggu', 403, 'Putusan sudah final.');
        $data = $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'catatan_admin' => 'required|string|max:200',
        ]);
        $permintaan->forceFill($data)->save();

        return redirect()->route('permintaan.index')->with('sukses', 'Keputusan disimpan.');
    }

    public function batal(Request $request, Permintaan $permintaan)
    {
        abort_unless($permintaan->user_id === $request->user()->id, 403);
        abort_unless($permintaan->status === 'menunggu', 403, 'Permintaan sudah final.');
        $permintaan->forceFill(['status' => 'dibatalkan'])->save();

        return redirect()->route('permintaan.index')->with('sukses', 'Permintaan dibatalkan.');
    }
}