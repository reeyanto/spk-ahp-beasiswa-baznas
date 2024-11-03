
    <table class="table table-sm table-striped table-hover table-bordered">
        <thead>
            <tr>
                <th>Sub Kriteria 1</th>
                <th>Skala Kepentingan</th>
                <th>Sub Kriteria 2</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['perbandingan'] as $index => $psk)
                <tr>
                    <td>
                        <input type="hidden" name="id1[{{ $index }}]" value="{{ $psk->id1 }}">
                        <input type="text" name="nama1[{{ $index }}]" id="nama1[{{ $index }}]" class="form-control" value="{{ $psk->nama1 }}" disabled>
                    </td>
                    <td>
                        <select name="nilai[{{ $index }}]" id="nilai[{{ $index }}]" class="form-control @error('nilai.'. $index) is-invalid @enderror">
                            <option value="0" selected>Pilih Nilai Perbandingan</option>
                            @foreach(['9.000' => '9', '8.000' => '8', '7.000' => '7', '6.000' => '6', '5.000' => '5', '4.000' => '4', '3.000' => '3', '2.000' => '2', '1.000' => '1', '0.500' => '1/2', '0.333' => '1/3', '0.250' => '1/4', '0.200' => '1/5', '0.166' => '1/6', '0.142' => '1/7', '0.125' => '1/8', '0.111' => '1/9'] as $index_nilai => $label)
                                <option value="{{ $index_nilai }}" {{ ((old('nilai.'. $index) == $index_nilai) || ($psk->nilai == $index_nilai)) ? 'selected': '' }}>{{ $label }}x lebih penting dari</option>
                            @endforeach
                        </select>
                        @error('nilai.'. $index)
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </td>
                    <td>
                        <input type="hidden" name="id2[{{ $index }}]" value="{{ $psk->id2 }}">
                        <input type="text" name="nama2[{{ $index }}]" id="nama2[{{ $index }}]" class="form-control" value="{{ $psk->nama2 }}" disabled>
                    </td>
            @endforeach
        </tbody>
    </table>
    <div class="mb-3 d-grid">
        <button type="submit" name="submit" class="btn btn-sm btn-primary">
            <i class="align-middle" data-feather="save"></i> Simpan
        </button>
    </div>