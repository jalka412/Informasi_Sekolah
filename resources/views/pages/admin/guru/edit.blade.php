@extends('layouts.main')

@section('title', 'Edit Guru')

@section('content')
<section class="section">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                @include('partials.alert')
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h4>Edit Guru {{ $guru->nama }}</h4>
                        <a href="{{ route('guru.index') }}" class="btn btn-primary">Kembali</a>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('guru.update', $guru->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <img src="{{ url(Storage::url($guru->foto)) }}" style="width: 120px" alt="foto guru">
                            <div class="form-group">
                                <label for="foto">Foto Guru</label>
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input id="foto" type="file" name="foto" class="form-control @error('foto') is-invalid @enderror">
                                        <label class="custom-file-label" for="foto">Pilih file</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="nama">Nama Guru</label>
                                <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" placeholder="{{ __('Nama Guru') }}" value="{{ $guru->nama }}">
                            </div>

                            {{-- NIP dan No. Telp (Berdampingan) --}}
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nip">NIP</label>
                                        <input type="text" id="nip" name="nip" class="form-control @error('nip') is-invalid @enderror" placeholder="{{ __('NIP Guru') }}" value="{{ $guru->nip }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="no_telp">No. Telp</label>
                                        <input type="text" id="no_telp" name="no_telp" class="form-control @error('no_telp') is-invalid @enderror" placeholder="{{ __('No. TElp Guru') }}" value="{{ $guru->no_telp }}">
                                    </div>
                                </div>
                            </div>

                            {{-- PERBAIKAN: Alamat dibuat full-width --}}
                            <div class="form-group">
                                <label>Alamat</label>
                                <textarea id="alamat" name="alamat" class="form-control @error('alamat') is-invalid @enderror" placeholder="{{ __('Alamat') }}">{{ $guru->alamat }}</textarea>
                            </div>

                            {{-- PERBAIKAN: Mapel diletakkan di bawah dan diperkecil (col-md-8) --}}
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>Mata Pelajaran yang Diampu</label>
                                        <div id="mapel-inputs">
                                            
                                            {{-- Loop untuk mapel yang sudah dimiliki guru --}}
                                            @forelse($guru->mapels as $index => $guruMapel)
                                            <div class="input-group mb-2 mapel-row">
                                                <select name="mapels[]" class="form-control select2-dynamic">
        <option value="">-- Pilih Mapel --</option>
                                                    @foreach ($mapel as $itemMapel)
                                                        <option value="{{ $itemMapel->id }}" {{ $itemMapel->id == $guruMapel->id ? 'selected' : '' }}>
                                                            {{ $itemMapel->nama_mapel }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-danger remove-mapel-button" style="width: 15%;"><i class="fas fa-trash"></i></button>
                                                </div>
                                            </div>
                                            @empty
                                            {{-- Input pertama jika guru belum punya mapel --}}
                                            <div class="input-group mb-2 mapel-row">
                                                <select name="mapels[]" class="form-control select2-dynamic @error('mapels.0') is-invalid @enderror">
        <option value="">-- Pilih Mapel --</option>
                                                    @foreach ($mapel as $itemMapel)
                                                        <option value="{{ $itemMapel->id }}" {{ old('mapels.0') == $itemMapel->id ? 'selected' : '' }}>
                                                            {{ $itemMapel->nama_mapel }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-danger remove-mapel-button" style="width: 15%;"><i class="fas fa-trash"></i></button>
                                                </div>
                                            </div>
                                            @endforelse
                                        </div>
                                        
                                        @error('mapels')
                                            <div class="text-danger mt-1" style="font-size: 80%;">{{ $message }}</div>
                                        @enderror
                                        @error('mapels.*')
                                            <div class="text-danger mt-1" style="font-size: 80%;">{{ $message }}</div>
                                        @enderror

                                        <button type="button" id="add-mapel-button" class="btn btn-success btn-sm mt-2">
                                            <i class="fas fa-plus"></i> Tambah Mapel
                                        </button>
                                    </div>
                                </div>
                            </div> {{-- Penutup row untuk mapel --}}

                            <button type="submit" class="btn btn-primary mt-3"><i class="nav-icon fas fa-save"></i> &nbsp; Simpan Perubahan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('script')
<script>
    $(document).ready(function() {
        
        // PERBAIKAN: Beri tahu Select2 untuk menggunakan lebar 85%
        $('.select2-dynamic').select2({
            width: '85%' 
        });

        var allMapels = @json($mapel);

        var mapelOptions = '';
        allMapels.forEach(function(mapel) {
            mapelOptions += `<option value="${mapel.id}">${mapel.nama_mapel}</option>`;
        });

        // PERBAIKAN: Hapus style="width: 85%;" dari string template
        var newMapelRow = `
            <div class="input-group mb-2 mapel-row">
                <select name="mapels[]" class="form-control select2-dynamic">
                    <option value="">-- Pilih Mapel --</option>
                    ${mapelOptions}
                </select>
                <div class="input-group-append">
                    <button type="button" class="btn btn-danger remove-mapel-button" style="width: 15%;"><i class="fas fa-trash"></i></button>
                </div>
            </div>`;
        
        $('#add-mapel-button').on('click', function() {
            var newRow = $(newMapelRow);
            $('#mapel-inputs').append(newRow);
            
            // PERBAIKAN: Beri tahu Select2 baru untuk menggunakan lebar 85%
            newRow.find('.select2-dynamic').select2({
                width: '85%'
            });
        });

        // Script Hapus (ini sudah benar)
        $(document).on('click', '.remove-mapel-button', function() {
            if ($('#mapel-inputs .mapel-row').length > 1) {
                $(this).closest('.mapel-row').remove();
            } else {
                $(this).closest('.mapel-row').find('select').val("").trigger('change');
            }
        });
    });
</script>
@endpush