<div class="alert alert-success mb-3 pb-1">
    <p>Hasil perhitungan ini diurutkan berdasarkan prioritas tertinggi sebagai alternatif calon penerima beasiswa BAZNAS Kabupaten Pelalawan menggunakan metode Analytics Hierarchy Process (AHP)</p>
</div>

<table class="table table-sm table-striped table-hover table-bordered">
    <thead>
        <tr>
            <th style="width: 10px">Peringkat</th>
            <th>Nama Alternatif</th>
            <th>Alamat</th>
            <th>HP</th>
            <th>Jenis Kelamin</th>
            <th>Nilai Prioritas</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($results as $index => $result)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $result['alternatif']->nama }}</td>
                <td>{{ $result['alternatif']->alamat }}</td>
                <td>{{ $result['alternatif']->hp }}</td>
                <td>{{ ($result['alternatif']->jk == 'L') ? 'Laki-laki' : 'Perempuan' }}</td>
                <td>{{ number_format($result['nilai'], 3) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>