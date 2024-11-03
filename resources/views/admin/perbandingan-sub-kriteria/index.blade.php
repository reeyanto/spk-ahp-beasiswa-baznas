@extends('admin.template')

@section('content')
    <h1 class="h3 mb-3">Perbandingan Sub Kriteria</h1>
    <div class="row">
        <div class="col-12 col-lg-12 col-xxl-12 d-flex">
            <div class="card flex-fill">
                <div class="card-body">
                    @if (session('success'))
                        <p class="alert alert-success" id="alert">{{ session('success') }}</p>
                    @endif
                    <p class="alert bg-light">
                        <i class="align-middle" data-feather="check-circle"></i>
                        Tentukan <strong>Skala Kepentingan</strong> dari masing-masing sub kriteria
                    </p>

                    <form action="{{ route('perbandingan-sub-kriteria.store') }}" method="post">
                        @csrf

                        <div class="mb-3">
                            <select name="kriteria_id" id="kriteria_id" class="form-control">
                                <option value="">Pilih Kriteria</option>
                                @foreach($kriterias as $kriteria)
                                    <option value="{{ $kriteria->id }}" {{ old('kriteria_id') }}>{{ $kriteria->kode }} - {{ $kriteria->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div id="matriksPerbandinganSubKriteriaResult"></div>
                    </form>

                </div>
            </div>
        </div>
    </div>
    
    <div id="matriksPerbandinganResult"></div>
    <div id="matriksNilaiSubKriteriaResult"></div>
    <div id="penjumlahanBarisResult"></div>
    <div id="rasioKonsistensiResult"></div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const kriteriaSelect = document.getElementById('kriteria_id');
            
            const resultDivs = {
                subKriteria: document.getElementById('matriksPerbandinganSubKriteriaResult'),
                matriksPerbandingan: document.getElementById('matriksPerbandinganResult'),
                matriksNilai: document.getElementById('matriksNilaiSubKriteriaResult'),
                penjumlahanBaris: document.getElementById('penjumlahanBarisResult'),
                rasioKonsistensi: document.getElementById('rasioKonsistensiResult')
            };
    
            kriteriaSelect.addEventListener('change', function() {
                const kriteria_id = this.value;
    
                if(kriteria_id) {
                    // Load Sub Kriteria
                    fetch(`perbandingan-sub-kriteria/${kriteria_id}/html`)
                        .then(response => response.json())
                        .then(data => {
                            resultDivs.subKriteria.innerHTML = data.html;
                        });

                    // Load Matriks Perbandingan Sub Kriteria
                    fetch(`matriks-perbandingan-sub-kriteria/${kriteria_id}/html`)
                        .then(response => response.json())
                        .then(data => {
                            resultDivs.matriksPerbandingan.innerHTML = data.html;
                        });
    
                    // // Load Matriks Nilai Sub Kriteria
                    // fetch(`matriks-nilai-sub-kriteria/${kriteria_id}/html`)
                    //     .then(response => response.json())
                    //     .then(data => {
                    //         resultDivs.matriksNilai.innerHTML = data.html;
                    //     });
    
                    // // Load Matriks Penjumlahan Setiap Baris
                    // fetch(`penjumlahan-baris/${kriteria_id}/html`)
                    //     .then(response => response.json())
                    //     .then(data => {
                    //         resultDivs.penjumlahanBaris.innerHTML = data.html;
                    //     });
    
                    // // Load Rasio Konsistensi
                    // fetch(`rasio-konsistensi/${kriteria_id}/html`)
                    //     .then(response => response.json())
                    //     .then(data => {
                    //         resultDivs.rasioKonsistensi.innerHTML = data.html;
                    //     });
                }
            });
    
        });
    </script>    
@endsection