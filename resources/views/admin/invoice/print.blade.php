<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Struk Pembelanjaan #{{ $transaksi->id }}</title>

<style>
    body {
        font-family: monospace;
        background: #fff;
        margin: 0;
        padding: 0;
    }

    /* KUNCI TENGAH */
    .container {
        width: 80mm;
        padding: 8px;
        margin: auto;      /* ⬅️ ini yang bikin benar-benar tengah */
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
        word-break: break-word;
    }

    .footer {
        margin-top: 8px;
        text-align: center;
        font-size: 10px;
    }

    @media print {
        body { margin: 0; }
    }
</style>
</head>

<body onload="window.print()">

<div class="container">

    {{-- HEADER --}}
    <div class="center bold">
        TOKO ZEIN T-SHIRT
    </div>
    <div class="center">
        Jl. Raya Kampus C UNUSA<br>
        Telp: 0812-3456-7890
    </div>

    <div class="line"></div>

    {{-- INFO TRANSAKSI --}}
    <table>
        <tr>
            <td>Tanggal</td>
            <td class="right">{{ $transaksi->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td>No. Transaksi</td>
            <td class="right">#{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</td>
        </tr>
        <tr>
            <td>Pelanggan</td>
            <td class="right">{{ optional($transaksi->pelanggan)->nama ?? 'Umum' }}</td>
        </tr>
    </table>

    <div class="line"></div>

    {{-- ITEM --}}
    <table>
        @foreach($transaksi->details as $item)
            <tr>
                <td colspan="2">{{ $item->nama_produk }}</td>
            </tr>
            <tr>
                <td>
                    {{ $item->qty }} x {{ number_format($item->harga, 0, ',', '.') }}
                </td>
                <td class="right">
                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                </td>
            </tr>
        @endforeach
    </table>

    <div class="line"></div>

    {{-- TOTAL --}}
    <table>
        <tr class="bold">
            <td>TOTAL</td>
            <td class="right">
                Rp {{ number_format($transaksi->total, 0, ',', '.') }}
            </td>
        </tr>

        @if(!empty($transaksi->jumlah_bayar))
        <tr>
            <td>Tunai</td>
            <td class="right">
                Rp {{ number_format($transaksi->jumlah_bayar, 0, ',', '.') }}
            </td>
        </tr>
        <tr>
            <td>Kembali</td>
            <td class="right">
                Rp {{ number_format($transaksi->jumlah_bayar - $transaksi->total, 0, ',', '.') }}
            </td>
        </tr>
        @endif
    </table>

    <div class="line"></div>

    {{-- FOOTER --}}
    <div class="footer">
        Barang yang sudah dibeli<br>
        tidak dapat dikembalikan
        <br><br>
        Terima kasih telah berbelanja di<br>
        <strong>Zein T-Shirt</strong>
    </div>

</div>

</body>
</html>
