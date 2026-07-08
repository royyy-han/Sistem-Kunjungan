<h3>Laporan Kunjungan Tamu</h3>
<table border="1" cellpadding="6" cellspacing="0" width="100%">
    <tr>
        <th>No. Antrian</th><th>Nama</th><th>Instansi</th><th>No HP</th><th>Keperluan</th><th>Waktu</th>
    </tr>
    @foreach($data as $item)
    <tr>
        <td>{{ str_pad($item->no_antrian, 3, '0', STR_PAD_LEFT) }}</td>
        <td>{{ $item->nama }}</td>
        <td>{{ $item->asal_instansi }}</td>
        <td>{{ $item->no_hp }}</td>
        <td>{{ $item->keperluan }}</td>
        <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
    </tr>
    @endforeach
</table>