<h2 class="h3 mb-3">Matriks Penjumlahan Setiap Baris</h2>
    <div class="row">
        <div class="col-12 col-lg-12 col-xxl-12 d-flex">
            <div class="card flex-fill">
                <div class="card-body">
                    <table class="table table-sm table-hover table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                @foreach ($sub_kriteria as $col)
                                    <th>{{ $col->nama }}</th>
                                @endforeach
                                <th class="table-primary">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($matrix_sums as $rowName => $rowValues)
                                <tr>
                                    <th>{{ $rowName }}</th>
                                    @foreach($rowValues as $value)
                                        <td>{{ $value }}</td>
                                    @endforeach
                                    <td class="table-primary">{{ $row_totals[$rowName] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>  
                </div>
            </div>
        </div>
    </div>