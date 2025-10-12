@extends('layouts.main')
@section('title', 'Edit Pengumuman')

@section('content')
<section class="section">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Edit Pengumuman untuk: {{ $pengumuman->siswa->nama }}</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('pengumuman.update', $pengumuman->id) }}">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label for="status_lanjutan">Status Lanjutan</label>
                                <select id="status_lanjutan" name="status_lanjutan" class="form-control">
                                    <option value="Perguruan Tinggi" @if($pengumuman->status_lanjutan == 'Perguruan Tinggi') selected @endif>Perguruan Tinggi</option>
                                    <option value="Bekerja" @if($pengumuman->status_lanjutan == 'Bekerja') selected @endif>Bekerja</option>
                                    <option value="Wirausaha" @if($pengumuman->status_lanjutan == 'Wirausaha') selected @endif>Wirausaha</option>
                                    <option value="Belum Diketahui" @if($pengumuman->status_lanjutan == 'Belum Diketahui') selected @endif>Belum Diketahui</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="nama_institusi">Nama Institusi (Kampus/Perusahaan)</label>
                                <input type="text" id="nama_institusi" name="nama_institusi" class="form-control" value="{{ $pengumuman->nama_institusi }}">
                            </div>
                            <div class="form-group">
                                <label>Keterangan (Jurusan/Posisi)</label>
                                <textarea name="keterangan" class="form-control">{{ $pengumuman->keterangan }}</textarea>
                            </div>
                            <div class="form-group">
                                <label for="tahun_kelulusan">Tahun Kelulusan</label>
                                <input type="number" id="tahun_kelulusan" name="tahun_kelulusan" 
                                       class="form-control @error('tahun_kelulusan') is-invalid @enderror" 
                                       value="{{ $pengumuman->tahun_kelulusan }}" 
                                       min="1990" max="2099">
                                @error('tahun_kelulusan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="{{ route('pengumuman.index') }}" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection