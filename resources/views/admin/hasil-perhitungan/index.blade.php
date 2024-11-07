@extends('admin.template')

@section('content')
    <h1 class="h3 mb-3">Hasil Perhitungan</h1>
    <div class="row">
        <div class="col-12 col-lg-12 col-xxl-12 d-flex">
            <div class="card flex-fill">
                <div class="card-header bg-info">
                    <select name="periode" id="periode" class="form-control">
                        <option value="">Pilih Periode: </option>
                        @foreach($periode as $item)
                            <option value="{{ $item->id }}">{{ $item->tahun }} - {{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="card-body table-responsive" id="hasil_perhitungan">
                    
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('periode').addEventListener('change', function () {
        const periodeId = this.value;

        if (periodeId) {
            fetch(`/admin/hasil-perhitungan/periode/${periodeId}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('hasil_perhitungan').innerHTML = data.html;
                })
                .catch(error => console.error('Error:', error));
        } else {
            document.getElementById('hasil_perhitungan').innerHTML = 'Pilih periode untuk melihat hasil.';
        }
    });
    </script>
@endsection