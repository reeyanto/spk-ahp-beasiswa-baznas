<h2 class="h3 mb-3">Matriks Nilai Sub Kriteria (Normalisasi)</h2>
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
                                <th class="table-primary">Prioritas</th>
                                <th class="table-primary">Prioritas Sub Kriteria</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($normalized_matrix as $rowName => $rowValues)
                                <tr>
                                    <th>{{ $rowName }}</th>
                                    @foreach($rowValues as $value)
                                        <td>{{ $value }}</td>
                                    @endforeach
                                    <td class="table-primary">{{ $row_sums[$rowName] }}</td>
                                    <td class="table-primary">{{ $priorities[$rowName] }}</td>
                                    <td class="table-primary">{{ $priority_sub_criteria[$rowName] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>  
                </div>
            </div>
        </div>
    </div>