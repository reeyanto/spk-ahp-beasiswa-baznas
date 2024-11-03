<h2 class="h3 mb-3">Matriks Perbandingan Sub Kriteria</h2>
<div class="row">
    <div class="col-12 col-lg-12 col-xxl-12 d-flex">
        <div class="card flex-fill">
            <div class="card-body">
                <table class="table table-sm table-striped table-hover table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            @foreach ($sub_kriteria as $col)
                                <th>{{ $col->nama }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($matrix as $rowName => $rowValues)
                            <tr>
                                <th>{{ $rowName }}</th>
                                @foreach($rowValues as $value)
                                    <td>{{ $value }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                        <tr class="table-primary">
                            <th>Jumlah</th>
                            @foreach($column_sums as $sum)
                                <td><strong>{{ number_format($sum, 3) }}</strong></td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
                
                

                {{-- <table class="table table-sm table-hover table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            @foreach ($sub_kriteria as $sk)
                                <th>{{ $sk->nama }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($perbandingan_sub_kriteria as $index => $psk)
                            <tr>
                                <th>{{ $psk->nama }}</th>
                                @foreach ($psk as $k2 => $nilai)
                                    <td>{{ $nilai }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                        {{-- 
                        <tr class="table-primary">
                            <th>Jumlah</th>
                            @foreach ($totals as $total)
                                <th>{{ $total }}</th>
                            @endforeach
                        </tr>
                    </tbody>
                </table>   --}}
            </div>
        </div>
    </div>
</div>