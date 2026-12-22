<!DOCTYPE html>
<meta charset="utf-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Permintaan Akses Dataset</title>
<h1>Permintaan Akses Dataset</h1>
<p>Login: {{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
<form method="POST" action="{{ route('logout') }}">@csrf <button>Logout</button></form>
@if (session('sukses')) <p>{{ session('sukses') }}</p> @endif
@foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach

@if (auth()->user()->role === 'pemohon')
<form method="POST" action="{{ route('permintaan.store') }}">
    @csrf
    <select name="dataset_id">
        @foreach ($datasets as $d) <option value="{{ $d->id }}">{{ $d->kode }} - {{ $d->nama }}</option> @endforeach
    </select>
    <input name="catatan" maxlength="200" placeholder="Catatan">
    <button>Kirim</button>
</form>
@endif

<table border="1" cellpadding="4">
    <tr><th>Kode</th><th>Pemohon</th><th>Dataset</th><th>Status</th><th>Aksi</th></tr>
    @foreach ($permintaans as $p)
    <tr>
        <td><a href="{{ route('permintaan.show', $p) }}">{{ $p->kode }}</a></td>
        <td>{{ $p->user->name }}</td>
        <td>{{ $p->dataset->nama }}</td>
        <td>{{ $p->status }}</td>
        <td>
            @if ($p->status === 'menunggu')
                @if (auth()->user()->role === 'admin')
                <form method="POST" action="{{ route('permintaan.putuskan', $p) }}">
                    @csrf @method('PATCH')
                    <input name="catatan_admin" maxlength="200" placeholder="Catatan keputusan">
                    <button name="status" value="disetujui">Setujui</button>
                    <button name="status" value="ditolak">Tolak</button>
                </form>
                @else
                <form method="POST" action="{{ route('permintaan.batal', $p) }}">
                    @csrf @method('PATCH') <button>Batalkan</button>
                </form>
                @endif
            @endif
        </td>
    </tr>
    @endforeach
</table>
