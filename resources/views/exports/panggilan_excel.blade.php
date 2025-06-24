<table>
    <thead>
        <tr>
            <th>No</th>
            <th>No Laporan</th>
            <th>Nomor Telepon</th>
            <th>Jumlah Panggilan</th>
            <th>Nama Pelapor</th>
            <th>Waktu Laporan</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Dokumentasi</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($panggilan as $index => $row)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $row->no_laporan }}</td>
            <td>{{ $row->nomor_telepon }}</td>
            <td>{{ $row->jumlah_panggilan }}</td>
            <td>{{ $row->nama_pelapor }}</td>
            <td>{{ \Carbon\Carbon::parse($row->waktu_laporan)->format('d/m/Y H:i') }}</td>
            <td>{{ $row->kategori }}</td>
            <td>{{ $row->status }}</td>
            <td>{{ $row->dokumentasi }}</td>

            <td>{{ $row->keterangan }}</td>
        </tr>
        @endforeach
    </tbody>
</table>