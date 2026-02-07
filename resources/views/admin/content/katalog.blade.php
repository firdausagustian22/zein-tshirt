@extends('layouts.admin_layout')

@section('header-title', 'Manajemen Tampilan Katalog')

@section('content')
<div class="space-y-8">

    {{-- Info Box --}}
    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded shadow-sm">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-info-circle text-blue-500"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-blue-700">
                    Halaman ini adalah <strong>Preview Konten</strong> yang tampil di menu Katalog Website.
                    Data diambil langsung dari <strong>Data Master</strong>.
                </p>
            </div>
        </div>
    </div>

    {{-- =================================================== --}}
    {{-- BAGIAN 1: PREVIEW PRODUK (Grouping: Jenis -> Varian) --}}
    {{-- =================================================== --}}
    @php
        // Mengambil data produk aktif, dikelompokkan berdasarkan Jenis
        $groupedProduks = \App\Models\Produk::with(['jenis', 'varian', 'warna', 'harga'])
                            ->where('is_active', 1)
                            ->get()
                            ->groupBy('jenis.nama');
    @endphp

    <div class="space-y-8">
        @foreach($groupedProduks as $jenisNama => $items)
            <div class="bg-white rounded-lg shadow-soft p-6 border border-gray-100">
                {{-- Header Jenis Produk --}}
                <div class="flex justify-between items-center mb-4 border-b pb-2">
                    <h3 class="text-xl font-bold text-gray-800">
                        <i class="fas fa-tag mr-2 text-primary"></i> {{ $jenisNama }}
                    </h3>
                    <span class="text-xs font-bold bg-gray-100 text-gray-600 px-2 py-1 rounded">
                        {{ $items->count() }} SKU Aktif
                    </span>
                </div>
                
                {{-- Grid Produk (Mirip Frontend) --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @php
                        // Grouping internal berdasarkan Varian agar tampilan admin rapi
                        $groupedByVarian = $items->groupBy(function($item) {
                            return $item->varian->nama ?? 'Lainnya';
                        });
                    @endphp

                    @foreach($groupedByVarian as $varianNama => $varianItems)
                        @php $representative = $varianItems->first(); @endphp
                        
                        <div class="border rounded-xl overflow-hidden hover:shadow-lg transition duration-300 group bg-white flex flex-col">
                            {{-- Gambar --}}
                            <div class="relative h-48 bg-gray-100 overflow-hidden">
                                @if($representative->image)
                                    <img src="{{ asset('storage/' . $representative->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <i class="fas fa-image fa-2x"></i>
                                    </div>
                                @endif
                                <div class="absolute top-2 right-2 bg-white/90 backdrop-blur px-2 py-1 rounded text-xs font-bold shadow">
                                    {{ $varianNama }}
                                </div>
                            </div>

                            {{-- Info --}}
                            <div class="p-4 flex flex-col flex-1">
                                <h4 class="font-bold text-gray-800 text-sm mb-1 truncate">
                                    {{ $jenisNama }} {{ $varianNama }}
                                </h4>
                                
                                {{-- Indikator Warna Tersedia --}}
                                <div class="flex flex-wrap gap-1 mb-2">
                                    @foreach($varianItems->take(5) as $vItem)
                                        <div class="w-3 h-3 rounded-full border border-gray-300" 
                                             style="background-color: {{ $vItem->warna->kode_hex ?? '#ccc' }};"
                                             title="{{ $vItem->warna->nama_warna }}">
                                        </div>
                                    @endforeach
                                    @if($varianItems->count() > 5)
                                        <span class="text-[10px] text-gray-400">+{{ $varianItems->count() - 5 }}</span>
                                    @endif
                                </div>

                                {{-- Harga Terendah --}}
                                @php
                                    $minHarga = $varianItems->flatMap->harga->min('harga');
                                @endphp
                                <div class="mt-auto pt-2 border-t">
                                    <p class="text-xs text-gray-500">Mulai dari</p>
                                    <p class="text-primary font-bold text-lg">
                                        Rp {{ number_format($minHarga, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            {{-- Tombol Link --}}
                            <div class="bg-gray-50 p-2 text-center border-t">
                                <a href="{{ route('catalog.show', $representative->id) }}" target="_blank" class="text-xs font-bold text-blue-600 hover:underline">
                                    <i class="fas fa-external-link-alt mr-1"></i> Preview Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    {{-- =================================================== --}}
    {{-- BAGIAN 2: KATALOG WARNA --}}
    {{-- =================================================== --}}
    @php
        $katalogWarna = \App\Models\WarnaKategori::with(['warnas' => function($q) {
            $q->where('status', 1);
        }])->get();
    @endphp

    <div class="bg-white rounded-lg shadow-soft p-6">
        <div class="flex justify-between items-center mb-6 border-b pb-4">
            <div>
                <h3 class="text-lg font-bold text-gray-800"><i class="fas fa-palette mr-2 text-primary"></i> 2. Katalog Warna</h3>
                <p class="text-sm text-gray-500">Warna-warna yang ditampilkan di halaman katalog warna.</p>
            </div>
            <a href="{{ route('admin.master.warna.index') }}" class="bg-primary text-white px-4 py-2 rounded hover:bg-red-700 transition text-sm">
                <i class="fas fa-edit mr-2"></i> Edit Data Master
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($katalogWarna as $kategori)
            <div class="border rounded p-4">
                <h4 class="font-bold text-sm text-gray-700 mb-3 uppercase tracking-wider border-b inline-block">
                    {{ $kategori->nama }} ({{ $kategori->warnas->count() }})
                </h4>
                <div class="flex flex-wrap gap-3">
                    @foreach($kategori->warnas as $warna)
                    <div class="flex items-center space-x-2 border px-3 py-1.5 rounded-full bg-white shadow-sm" title="{{ $warna->nama_warna }}">
                        <div class="w-5 h-5 rounded-full border shadow-inner" style="background-color: {{ $warna->kode_hex }}"></div>
                        <span class="text-sm font-medium text-gray-700">{{ $warna->nama_warna }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- =================================================== --}}
    {{-- BAGIAN 3: SIZE CHART --}}
    {{-- =================================================== --}}
    @php
        $sizeChart = \App\Models\ProdukUkuran::orderBy('urutan', 'asc')->get();
    @endphp

    <div class="bg-white rounded-lg shadow-soft p-6">
        <div class="flex justify-between items-center mb-6 border-b pb-4">
            <div>
                <h3 class="text-lg font-bold text-gray-800"><i class="fas fa-ruler-combined mr-2 text-primary"></i> 3. Size Chart</h3>
                <p class="text-sm text-gray-500">Daftar ukuran yang tampil di panduan ukuran.</p>
            </div>
            <a href="{{ route('admin.master.ukuran.index') }}" class="bg-primary text-white px-4 py-2 rounded hover:bg-red-700 transition text-sm">
                <i class="fas fa-edit mr-2"></i> Edit Data Master
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="bg-gray-100 text-gray-700 font-bold uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Urutan</th>
                        <th class="px-6 py-3">Nama Ukuran (Size)</th>
                        <th class="px-6 py-3 text-center">Status Tampil</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($sizeChart as $size)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3 font-mono">{{ $size->urutan }}</td>
                            <td class="px-6 py-3 font-bold">{{ $size->nama_ukuran }}</td>
                            <td class="px-6 py-3 text-center">
                                @if($size->status)
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Aktif</span>
                                @else
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">Non-Aktif</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection