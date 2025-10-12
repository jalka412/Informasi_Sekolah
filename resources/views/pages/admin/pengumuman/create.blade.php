@extends('layouts.main')
@section('title', 'Tambah Pengumuman')

@section('content')
<section class="section">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Tambah Pengumuman Kelulusan</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('pengumuman.store') }}">
                            @csrf
                            <div class="form-group">
                                <label for="siswa_id">Pilih Siswa Lulus</label>
                                <select id="siswa_id" name="siswa_id" class="select2bs4 form-control @error('siswa_id') is-invalid @enderror">
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach ($siswas as $data)
                                        <option value="{{ $data->id }}">{{ $data->nis }} - {{ $data->nama }}</option>
                                    @endforeach
                                </select>
                                @error('siswa_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="status_lanjutan">Status Lanjutan</label>
                                <select id="status_lanjutan" name="status_lanjutan" class="form-control">
                                    <option value="Perguruan Tinggi">Perguruan Tinggi</option>
                                    <option value="Bekerja">Bekerja</option>
                                    <option value="Wirausaha">Wirausaha</option>
                                    <option value="Belum Diketahui">Belum Diketahui</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="nama_institusi">Nama Institusi (Kampus/Perusahaan)</label>
                                <input type="text" id="nama_institusi" name="nama_institusi" class="form-control" value="{{ old('nama_institusi') }}">
                            </div>
                            <div class="form-group">
                                <label>Keterangan (Jurusan/Posisi)</label>
                                <textarea name="keterangan" class="form-control">{{ old('keterangan') }}</textarea>
                            </div>
                            <div class="form-group">
                                <label for="tahun_kelulusan">Tahun Kelulusan</label>
                                <input type="number" id="tahun_kelulusan" name="tahun_kelulusan" 
                                       class="form-control @error('tahun_kelulusan') is-invalid @enderror" 
                                       value="{{ old('tahun_kelulusan', date('Y')) }}" 
                                       min="1990" max="2099">
                                @error('tahun_kelulusan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('pengumuman.index') }}" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection