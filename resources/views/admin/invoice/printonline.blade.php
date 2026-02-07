<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Struk Invoice #{{ $invoice->invoice_number ?? '' }}</title>

<style>
    body {
        font-family: monospace;
        background: #fff;
        margin: 0;
        padding: 0;
    }

    .container {
        width: 80mm;
        padding: 8px;
        margin: auto;
        font-size: 11px;
        color: #000;
    }

    .center { text-align: center; }
    .right { text-align: right; }
    .bold { font-weight: bold; }

    .line {
        border-top: 1px dashed #000;
        margin: 6px 0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td {
        padding: 2px 0;
        vertical-align: top;
    }

    .qty { width: 10%; text-align: center; }
    .price { width: 35%; text-align: right; }
    .subtotal { width: 35%; text-align: right; }

    @media print {
        body { margin: 0; }
    }
</style>
</head>

<body onload="window.print()">

<div class="container">

    {{-- HEADER --}}
    <div class="center bold">
        ZEIN T-SHIRT<br>
        PURCHASE ORDER
    </div>
    <div class="center">
        Jl. Raya Kampus C UNUSA<br>
        Telp: {{ $invoice->telepon ?? '085681183690' }}
    </div>

    <div class="line"></div>

    {{-- INFO INVOICE --}}
    <table>
        <tr>
            <td>No Invoice</td>
            <td class="right">{{ $invoice->invoice_number }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td class="right">
                {{ \Carbon\Carbon::parse($invoice->tanggal_mulai)->format('d/m/Y') }}
            </td>
        </tr>
        <tr>
            <td>Status</td>
            <td class="right bold">
                {{ strtoupper($invoice->status_pembayaran) }}
            </td>
        </tr>
    </table>

    <div class="line"></div>

    {{-- PELANGGAN --}}
    <div>
        <span class="bold">Pelanggan:</span><br>
        {{ optional($invoice->pelanggan)->nama ?? $invoice->nama_pelanggan ?? '-' }}<br>
        {{ optional($invoice->pelanggan)->nomor_telepon ?? '-' }}<br>
        {{ optional($invoice->pelanggan)->alamat ?? '-' }}
    </div>

    <div class="line"></div>

    {{-- ITEM --}}
    <table>
        @foreach($invoice->items as $item)
        <tr>
            <td colspan="4">{{ $item->deskripsi_produk }}</td>
        </tr>
        <tr>
            <td class="qty">{{ $item->qty }}</td>
            <td>x</td>
            <td class="price">
                Rp {{ number_format($item->harga,0,',','.') }}
            </td>
            <td class="subtotal">
                Rp {{ number_format($item->subtotal,0,',','.') }}
            </td>
        </tr>
        @endforeach
    </table>

    <div class="line"></div>

    {{-- TOTAL --}}
    <table>
        <tr>
            <td>Subtotal</td>
            <td class="right">
                Rp {{ number_format($invoice->subtotal ?? $invoice->total,0,',','.') }}
            </td>
        </tr>

        @if(strtolower($invoice->status_pembayaran) === 'dp')
        <tr>
            <td>DP</td>
            <td class="right">
                Rp {{ number_format($invoice->dp ?? 0,0,',','.') }}
            </td>
        </tr>
        <tr>
            <td>Sisa</td>
            <td class="right">
                Rp {{ number_format(($invoice->total - ($invoice->dp ?? 0)),0,',','.') }}
            </td>
        </tr>
        @endif

        <tr class="bold">
            <td>Total</td>
            <td class="right">
                Rp {{ number_format(($invoice->total - ($invoice->dp ?? 0)),0,',','.') }}
            </td>
        </tr>
    </table>

    <div class="line"></div>

    {{-- FOOTER --}}
    <div class="center">
        TERIMA KASIH<br>
        SIMPAN STRUK INI<br>
        SEBAGAI BUKTI TRANSAKSI
    </div>

</div>

</body>
</html>
