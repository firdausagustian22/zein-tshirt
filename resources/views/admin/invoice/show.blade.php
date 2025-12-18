@extends('layouts.admin_layout')

@section('content')
<div class="max-w-5xl mx-auto bg-white shadow-lg rounded-xl p-10 text-gray-800">
    {{-- Header --}}
    <div class="flex justify-between items-center border-b pb-4 mb-6">
        <div class="flex items-center space-x-3">
            <img src="{{ asset('images/LOGO ZEIN 1.png') }}" alt="Logo" class="w-16 h-16 object-contain">
            <div>
                <h1 class="text-2xl font-bold tracking-wide text-gray-900">Zein T-Shirt</h1>
                <p class="text-sm text-gray-500">Purchase Order</p>
            </div>
        </div>
        <div class="text-right">
            <p class="text-sm"><strong>No Invoice:</strong> {{ $invoice->invoice_number ?? '' }}</p>
            <p class="text-sm"><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($invoice->tanggal_mulai)->format('d/m/Y') }}</p>
            <p class="text-sm">
                <strong>Status:</strong> 
                <span class="{{ $invoice->status_pembayaran == 'DP' ? 'text-yellow-600' : 'text-green-600' }}">
                    {{ ucfirst($invoice->status_pembayaran) }}
                </span>
            </p>
        </div>
    </div>

    {{-- Info Perusahaan --}}
    <div class="grid grid-cols-2 gap-6 mb-6">
        <div>
            <h2 class="font-bold text-gray-700 mb-1">Info Perusahaan</h2>
            <p class="text-sm font-semibold">Zein T-Shirt</p>
            <p class="text-sm">Jl. Raya Kampus C UNUSA, Surabaya</p>
            <p class="text-sm">Telp: {{ $invoice->telepon ?? '085681183690' }}</p>
            <p class="text-sm">Email: {{ $invoice->email ?? 'zein@gmail.com' }}</p>
        </div>
        <div>
    <h2 class="font-bold text-gray-700 mb-1">Tagihan Kepada</h2>

    <div>
    {{-- Nama Pelanggan --}}
    <p class="text-sm font-semibold">
        {{ optional($invoice->pelanggan)->nama ?? $invoice->nama_pelanggan ?? '-' }}
    </p>

    {{-- Alamat --}}
    <p class="text-sm text-gray-600">
        {{ optional($invoice->pelanggan)->alamat ?? '-' }}
    </p>

    {{-- Nomor Telepon --}}
    <p class="text-sm text-gray-600">
        Telp: {{ optional($invoice->pelanggan)->nomor_telepon ?? '-' }}
    </p>

    {{-- Email --}}
    <p class="text-sm text-gray-600">
        Email: {{ optional($invoice->pelanggan)->email ?? '-' }}
    </p>
</div>
        </div>

    </div>

    {{-- Tabel Produk --}}
    <table class="w-full border-collapse text-sm mb-6">
        <thead>
            <tr class="bg-gray-100 border-b">
                <th class="py-2 px-3 text-left font-semibold">Produk</th>
                <th class="py-2 px-3 text-center font-semibold">Kuantitas</th>
                <th class="py-2 px-3 text-right font-semibold">Harga</th>
                <th class="py-2 px-3 text-right font-semibold">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $item)
            <tr class="border-b">
                <td class="py-2 px-3">{{ $item->deskripsi_produk }}</td>
                <td class="py-2 px-3 text-center">{{ $item->qty }}</td>
                <td class="py-2 px-3 text-right">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                <td class="py-2 px-3 text-right font-semibold">
                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Ringkasan Total --}}
    <div class="text-right space-y-1 text-sm">
        <p><strong>Subtotal:</strong> Rp {{ number_format($invoice->subtotal ?? $invoice->total, 0, ',', '.') }}</p>

        {{-- Jika status pembayaran DP, tampilkan nominal DP dan sisa pembayaran --}}
        @if(strtolower($invoice->status_pembayaran) === 'dp')
            <p><strong>Uang Muka (DP):</strong> Rp {{ number_format($invoice->dp ?? 0, 0, ',', '.') }}</p>
            <p><strong>Sisa Pembayaran:</strong> Rp {{ number_format(($invoice->total - ($invoice->dp ?? 0)), 0, ',', '.') }}</p>
        @endif

        <hr class="my-1 border-gray-300">
        <p class="text-lg font-bold text-gray-900">Jumlah : Rp {{ number_format(($invoice->total - ($invoice->dp ?? 0)), 0, ',', '.') }}</p>
    </div>

    {{-- Footer --}}
    <div class="mt-10 text-xs text-gray-500">
        <p><strong>Syarat & Ketentuan:</strong></p>
        <p>Pembayaran dilakukan sesuai dengan kesepakatan yang berlaku.</p>
        <p>Harap simpan Purchase Order ini sebagai bukti transaksi.</p>
    </div>
</div>

{{-- CSS cetak --}}
<style>
@media print {
    .print\:hidden { display: none !important; }
    body { background: white !important; margin: 0; }
    div { box-shadow: none !important; }
}
</style>
@endsection
