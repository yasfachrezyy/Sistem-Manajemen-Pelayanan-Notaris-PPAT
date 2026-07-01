@extends('layouts.app')
@section('content')
<div class="p-8">
    <h1 class="text-3xl font-bold text-gray-800">Detail Permohonan</h1>
    
    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="md:col-span-2 bg-white p-8 rounded-xl shadow-md border">
            <h3 class="text-xl font-bold text-gray-800 border-b pb-4">Informasi Pengajuan</h3>
            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
                <div><p class="text-gray-500">Jenis Layanan</p><p class="font-semibold text-gray-900">{{ $permohonan->service->name }}</p></div>
                <div><p class="text-gray-500">Tanggal Pengajuan</p><p class="font-semibold text-gray-900">{{ $permohonan->created_at->format('d F Y, H:i') }}</p></div>
                <div><p class="text-gray-500">Pihak Pertama</p><p class="font-semibold text-gray-900">{{ $permohonan->nama_pihak_pertama }}</p></div>
                <div><p class="text-gray-500">Pihak Kedua</p><p class="font-semibold text-gray-900">{{ $permohonan->nama_pihak_kedua ?: '-' }}</p></div>
                @if($permohonan->service->is_property_related)
                <div><p class="text-gray-500">Harga Aset</p><p class="font-semibold text-gray-900">Rp {{ number_format($permohonan->harga_aset, 0, ',', '.') }}</p></div>
                <div><p class="text-gray-500">NOP</p><p class="font-semibold text-gray-900">{{ $permohonan->nop ?: '-' }}</p></div>
                @endif
                <div class="sm:col-span-2"><p class="text-gray-500">Keterangan Tambahan</p><p class="font-semibold text-gray-900">{{ $permohonan->keterangan_tambahan ?: '-' }}</p></div>
            </div>
        </div>
        <div class="bg-white p-8 rounded-xl shadow-md border">
            <h3 class="text-xl font-bold text-gray-800 border-b pb-4">Data Pemohon</h3>
            <div class="mt-6 space-y-4 text-sm">
                <div><p class="text-gray-500">Nama</p><p class="font-semibold text-gray-900">{{ $permohonan->client->name }}</p></div>
                <div><p class="text-gray-500">Email</p><p class="font-semibold text-gray-900">{{ $permohonan->client->email }}</p></div>
            </div>
            <div class="mt-8">
                <a href="{{ Storage::url($permohonan->file_path) }}" target="_blank" class="w-full block text-center px-4 py-3 font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-500">
                    Unduh Berkas Persyaratan
                </a>
                @php
                    $editRouteName = (Auth::user()->role == 'notaris') 
                        ? 'notaris.permohonan.edit' 
                        : 'staff.permohonan.edit';
                @endphp
                <a href="{{ route($editRouteName, $permohonan) }}" class="w-full block text-center mt-4 px-4 py-3 font-medium text-white bg-red-800 rounded-lg hover:bg-red-700">
                    Update Status Permohonan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection