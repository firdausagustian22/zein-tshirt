<table border="1" cellspacing="0" cellpadding="6">
    <thead>
        <tr>
            <th colspan="4" style="font-weight: bold; text-align: center;">
                LAPORAN KEUANGAN TAHUN {{ $tahun }}
            </th>
        </tr>
        <tr>
            <th style="font-weight: bold;">Bulan</th>
            <th style="font-weight: bold;">Pemasukan</th>
            <th style="font-weight: bold;">Pengeluaran</th>
            <th style="font-weight: bold;">Surplus / Defisit</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($matrix as $row)
            @php
                $masuk = ($row['in']['CASH'] ?? 0)
                       + ($row['in']['BRI'] ?? 0)
                       + ($row['in']['BCA'] ?? 0);

                $keluar = ($row['out']['CASH'] ?? 0)
                        + ($row['out']['BRI'] ?? 0)
                        + ($row['out']['BCA'] ?? 0);
            @endphp
            <tr>
                <td>{{ $row['bulan'] }}</td>
                <td>{{ $masuk }}</td>
                <td>{{ $keluar }}</td>
                <td>{{ $row['total'] }}</td>
            </tr>
        @endforeach
    </tbody>

    <tfoot>
        <tr>
            <th style="font-weight: bold;">TOTAL AKHIR</th>
            <th style="font-weight: bold;">{{ $totalMasuk }}</th>
            <th style="font-weight: bold;">{{ $totalKeluar }}</th>
            <th style="font-weight: bold;">
                {{ $totalMasuk - $totalKeluar }}
            </th>
        </tr>
    </tfoot>
</table>
