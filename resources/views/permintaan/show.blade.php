<!DOCTYPE html>
<meta charset="utf-8">
<title>Detail {{ $permintaan->kode }}</title>
<h1>Detail {{ $permintaan->kode }}</h1>
<p>Pemohon: {{ $permintaan->user->name }}</p>
<p>Dataset: {{ $permintaan->dataset->nama }}</p>
<p>Catatan: {{ $permintaan->catatan }}</p>
<p>Status: {{ $permintaan->status }}</p>
<p>Catatan admin: {{ $permintaan->catatan_admin ?? '-' }}</p>
<a href="{{ route('permintaan.index') }}">Kembali</a>