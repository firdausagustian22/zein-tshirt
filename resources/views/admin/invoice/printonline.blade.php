<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Invoice #{{ $invoice->nomor_invoice ?? '' }}</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, sans-serif;
      color: #222;
      margin: 40px auto;
      width: 210mm;
      background: #fff;
    }
    .container {
      max-width: 800px;
      margin: auto;
      padding: 40px;
      border: 1px solid #ddd;
      border-radius: 10px;
    }
    .header {
      display: flex;
      justify-content: space-between;
      border-bottom: 2px solid #333;
      padding-bottom: 10px;
      margin-bottom: 20px;
    }
    .header-left {
      display: flex;
      align-items: center;
      gap: 15px;
    }
    .header-left img {
      width: 80px;
      height: 80px;
      object-fit: contain;
    }
    .header-left h1 {
      margin: 0;
      font-size: 22px;
    }
    .header-left p {
      margin: 0;
      font-size: 13px;
      color: #555;
    }
    .header-right {
      text-align: right;
      font-size: 13px;
    }
    .info {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
      margin-bottom: 20px;
      font-size: 14px;
    }
    .info h3 {
      margin-bottom: 5px;
      font-size: 15px;
      border-bottom: 1px solid #ccc;
      display: inline-block;
      padding-bottom: 3px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
      font-size: 13px;
    }
    th, td {
      border-bottom: 1px solid #ddd;
      padding: 8px 5px;
    }
    th {
      background: #f5f5f5;
      text-align: left;
    }
    td.text-right { text-align: right; }
    td.text-center { text-align: center; }

    .total {
      text-align: right;
      margin-top: 10px;
      font-size: 14px;
    }
    .total strong {
      font-size: 16px;
    }
    .footer {
      margin-top: 40px;
      font-size: 12px;
      color: #666;
    }
    .footer p {
      margin: 3px 0;
    }

    /* Tombol cetak hanya tampil di layar */
    .print-button {
      display: block;
      text-align: right;
      margin-bottom: 20px;
    }
    .print-button button {
      background-color: #2563eb;
      color: white;
      border: none;
      padding: 8px 16px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 13px;
    }
    .print-button button:hover {
      background-color: #1e40af;
    }

    /* Mode cetak */
    @media print {
      .print-button { display: none; }
      body {
        margin: 0;
        width: 100%;
      }
      .container {
        border: none;
        box-shadow: none;
      }
    }
  </style>
</head>
<body onload="window.print()">

  <div class="container">
    <div class="print-button">
      <button onclick="window.print()">🖨️ Cetak Invoice</button>
    </div>

    {{-- Header --}}
    <div class="header">
      <div class="header-left">
        <img src="{{ asset('images/LOGO ZEIN 1.png') }}" alt="Logo Zein">
        <div>
          <h1>Zein T-Shirt</h1>
          <p>Purchase Order</p>
        </div>
      </div>
      <div class="header-right">
        <p><strong>No Invoice:</strong> {{ $invoice->invoice_number ?? '' }}</p>
        <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($invoice->tanggal_mulai)->format('d/m/Y') }}</p>
        <p><strong>Status:</strong> 
          <span style="color: {{ strtolower($invoice->status_pembayaran) == 'dp' ? '#b45309' : '#15803d' }}">
            {{ ucfirst($invoice->status_pembayaran) }}
          </span>
        </p>
      </div>
    </div>

    {{-- Info --}}
    <div class="info">
      <div>
        <h3>Info Perusahaan</h3>
        <p><strong>Zein T-Shirt</strong></p>
        <p>Jl. Raya Kampus C UNUSA, Surabaya</p>
        <p>Telp: {{ $invoice->telepon ?? '085681183690' }}</p>
        <p>Email: {{ $invoice->email ?? 'zein@gmail.com' }}</p>
      </div>
      <div>
        <h3>Tagihan Kepada</h3>
        <p><strong>{{ $invoice->nama_pelanggan ?? '-' }}</strong></p>
        <p><strong>Email:</strong> {{ $invoice->pelanggan->email }}</p>
<p><strong>No HP:</strong> {{ $invoice->pelanggan->nomor_telepon }}</p>
<p><strong>Alamat:</strong> {{ $invoice->pelanggan->alamat }}</p>
      </div>
    </div>

    {{-- Tabel Produk --}}
    <table>
      <thead>
        <tr>
          <th>Produk</th>
          <th class="text-center">Qty</th>
          <th class="text-right">Harga</th>
          <th class="text-right">Subtotal</th>
        </tr>
      </thead>
      <tbody>
        @foreach($invoice->items as $item)
          <tr>
            <td>{{ $item->deskripsi_produk }}</td>
            <td class="text-center">{{ $item->qty }}</td>
            <td class="text-right">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
            <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>

    {{-- Total --}}
    <div class="total">
      <p><strong>Subtotal:</strong> Rp {{ number_format($invoice->subtotal ?? $invoice->total, 0, ',', '.') }}</p>
      @if(strtolower($invoice->status_pembayaran) === 'dp')
        <p><strong>DP:</strong> Rp {{ number_format($invoice->dp ?? 0, 0, ',', '.') }}</p>
        <p><strong>Sisa Pembayaran:</strong> Rp {{ number_format(($invoice->total - ($invoice->dp ?? 0)), 0, ',', '.') }}</p>
      @endif
      <p><strong>Jumlah Akhir:</strong> Rp {{ number_format(($invoice->total - ($invoice->dp ?? 0)), 0, ',', '.') }}</p>
    </div>

    {{-- Footer --}}
    <div class="footer">
      <p><strong>Syarat & Ketentuan:</strong></p>
      <p>Pembayaran dilakukan sesuai dengan kesepakatan yang berlaku.</p>
      <p>Harap simpan Purchase Order ini sebagai bukti transaksi.</p>
      <br>
      <p>Terima kasih telah berbelanja di <strong>Zein T-Shirt</strong>.</p>
    </div>
  </div>

</body>
</html>
