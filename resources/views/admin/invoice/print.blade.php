<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Struk Pembelanjaan #{{ $transaksi->id }}</title>
  <style>
    body {
      width: 80mm; /* ukuran thermal printer */
      margin: 0 auto;
      font-family: 'Courier New', monospace;
      font-size: 13px;
      color: #000;
    }
    .center { text-align: center; }
    .right { text-align: right; }
    .bold { font-weight: bold; }
    .line {
      border-top: 1px dashed #000;
      margin: 4px 0;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    td {
      vertical-align: top;
      padding: 1px 0;
    }
    .footer {
      margin-top: 10px;
      text-align: center;
      font-size: 11px;
    }
  </style>
</head>
<body onload="window.print()">
  <div class="center">
    <h3 style="margin-bottom: 0;">TOKO ZEIN T-SHIRT</h3>
    <small>Jl. Raya Kampus C UNUSA, Surabaya</small><br>
    <small>Telp: 0812-3456-7890</small>
  </div>

  <div class="line"></div>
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
      <td class="right">{{ $transaksi->pelanggan->nama ?? 'Umum' }}</td>
    </tr>
  </table>
  <div class="line"></div>

  <table>
    @foreach($transaksi->details as $item)
      <tr>
        <td colspan="3">{{ $item->nama_produk }}</td>
      </tr>
      <tr>
        <td>{{ $item->qty }} x {{ number_format($item->harga, 0, ',', '.') }}</td>
        <td></td>
        <td class="right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
      </tr>
    @endforeach
  </table>

  <div class="line"></div>
  <table>
    <tr>
      <td class="bold">TOTAL</td>
      <td class="right bold">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</td>
    </tr>
    @if(!empty($transaksi->jumlah_bayar))
    <tr>
      <td>Tunai</td>
      <td class="right">Rp {{ number_format($transaksi->jumlah_bayar, 0, ',', '.') }}</td>
    </tr>
    <tr>
      <td>Kembali</td>
      <td class="right">Rp {{ number_format($transaksi->jumlah_bayar - $transaksi->total, 0, ',', '.') }}</td>
    </tr>
    @endif
  </table>

  <div class="line"></div>
  <div class="footer">
    <p>Barang yang sudah dibeli<br>tidak dapat dikembalikan</p>
    <p>Terima kasih telah berbelanja di<br><strong>Zein T-Shirt</strong></p>
  </div>
</body>
</html>
