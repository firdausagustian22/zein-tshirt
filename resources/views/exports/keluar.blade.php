<table>
    <thead>
        <tr>
            <th style="font-weight:bold">Tanggal</th>
            <th style="font-weight:bold">Keterangan</th>
            <th style="font-weight:bold">Metode</th>
            <th style="font-weight:bold">Kredit</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($rows as $r)
        <tr>
            <td>{{ $r['datetime']->format('Y-m-d H:i') }}</td>
            <td>{{ $r['keterangan'] }}</td>
            <td>{{ $r['metode'] }}</td>
            <td>{{ $r['kredit'] }}</td>
        </tr>
        @endforeach

        {{-- TOTAL --}}
        <tr>
            <td colspan="3" style="font-weight:bold">TOTAL KELUAR</td>
            <td style="font-weight:bold">{{ $total }}</td>
        </tr>
    </tbody>
</table>
