@extends('layouts.main')
@section('title', 'Edit Mapel')

@section('content')
<section class="section">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h4>Edit Mata Pelajaran</h4>
                        <a href="{{ route('mapel.index') }}" class="btn btn-primary">Kembali</a>
                    </div>

                    <div class="card-body">
                        @include('partials.alert')

                        <form method="POST" action="{{ route('mapel.update', $detailMapel->id) }}">
                            @csrf
                            @method('PUT')

                            {{-- Input Nama Mapel --}}
                            <div class="form-group">
                                <label for="nama_mapel">Nama Mapel</label>
                                <input 
                                    type="text" 
                                    id="nama_mapel" 
                                    name="nama_mapel" 
                                    class="form-control @error('nama_mapel') is-invalid @enderror" 
                                    placeholder="Masukkan nama mata pelajaran" 
                                    value="{{ old('nama_mapel', $detailMapel->nama_mapel) }}">
                            </div>

                            {{-- Pilih Jurusan --}}
                            <div class="form-group">
                                <label for="jurusans">Jurusan</label>
                                @php
                                    $selectedJurusanIds = $detailMapel->jurusans->pluck('id')->toArray();
                                @endphp
                                <select 
                                    id="jurusans" 
                                    name="jurusans[]" 
                                    class="select2 form-control @error('jurusans') is-invalid @enderror" 
                                    multiple>
                                    @foreach ($listJurusan as $jur)
                                        <option value="{{ $jur->id }}" 
                                            {{ in_array($jur->id, $selectedJurusanIds) ? 'selected' : '' }}>
                                            {{ $jur->nama_jurusan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">
                                    <i class="nav-icon fas fa-save"></i> &nbsp; Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
