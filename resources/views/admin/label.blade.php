<!DOCTYPE html>
<html>
<head>
    <title>Cetak Label Stok Kain</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #f5f6fa; 
            padding: 30px;
        }

        .card {
            width: 360px;
            margin: auto;
            background: white;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .kode {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .sub {
            font-size: 14px;
            color: #444;
            margin-bottom: 12px;
        }

        .line {
            border-top: 1px solid #ddd;
            margin: 10px 0 15px 0;
        }

        .info {
            font-size: 13px;
            color: #555;
            margin-bottom: 4px;
        }

        .sisa {
            color: #d63031;
            font-weight: bold;
            font-size: 20px;
            margin: 10px 0;
        }

        .footer {
            font-size: 12px;
            color: #444;
            margin-top: 5px;
        }

        .print-btn {
            display: block;
            background: #2962ff;
            color: white;
            padding: 10px;
            margin: 20px auto 0;
            text-align: center;
            width: 150px;
            border-radius: 8px;
            font-size: 14px;
            text-decoration: none;
        }

        @media print {
            .print-btn { display: none; }
            body { background: white; padding: 0; }
        }
    </style>
</head>
<body>

<div class="card">

    <!-- KODE -->
    <div class="kode">{{ $data->kode_kain }}</div>

    <!-- Nama kain & warna -->
    <div class="sub">
        {{ strtolower($data->jenisKain->nama) }} - {{ $data->warna->nama_warna }}
    </div>

    <div class="line"></div>

    <!-- Detail -->
    <div class="info">Tgl Beli: {{ $data->tgl_beli }}</div>
    <div class="info">
        Tgl Potong Terakhir: {{ $data->tgl_potong_terakhir ?? '-' }}
    </div>

    <!-- SISA -->
    <div class="sisa">
        Sisa: {{ number_format($data->sisa_kain, 2) }} Kg
    </div>

    <div class="footer">
        Total Beli: {{ number_format($data->jumlah_beli, 2) }} Kg
    </div>

</div>

<a href="#" onclick="window.print()" class="print-btn">Cetak Label</a>

</body>
</html>
