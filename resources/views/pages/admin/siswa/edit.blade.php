@extends('layouts.main')
@section('title', 'Edit Siswa')

@section('content')
<section class="section">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                @include('partials.alert')
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h4>Edit Siswa {{ $siswa->nama }}</h4>
                        <a href="{{ route('siswa.index') }}" class="btn btn-primary">Kembali</a>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('siswa.update', $siswa->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            {{-- Tampilkan foto saat ini --}}
                            <div class="form-group">
                                <label>Foto Saat Ini</label><br>
                                @if ($siswa->foto)
                                    <img src="{{ Storage::url($siswa->foto) }}" 
                                         alt="Foto {{ $siswa->nama }}" 
                                         style="width: 120px; height: 120px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                                @else
                                    <img src="{{ asset('img/default-avatar.jpg') }}" 
                                         alt="Foto Default" 
                                         style="width: 120px; height: 120px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                                @endif
                            </div>

                            {{-- Input file foto baru --}}
                            <div class="form-group">
                                <label for="foto">Ganti Foto (Opsional)</label>
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input 
                                            type="file" 
                                            name="foto" 
                                            id="foto"
                                            class="custom-file-input @error('foto') is-invalid @enderror">
                                        <label class="custom-file-label" for="foto">Pilih file</label>
                                    </div>
                                </div>
                                @error('foto')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Nama --}}
                            <div class="form-group">
                                <label for="nama">Nama Siswa</label>
                                <input type="text" id="nama" name="nama"
                                    class="form-control @error('nama') is-invalid @enderror"
                                    placeholder="Nama Siswa"
                                    value="{{ old('nama', $siswa->nama) }}">
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- NIS & Telp --}}
                            <div class="d-flex">
                                <div class="form-group flex-fill mr-2">
                                    <label for="nis">NIS</label>
                                    <input type="text" id="nis" name="nis"
                                        class="form-control @error('nis') is-invalid @enderror"
                                        placeholder="NIS Siswa"
                                        value="{{ old('nis', $siswa->nis) }}">
                                    @error('nis')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group flex-fill ml-2">
                                    <label for="telp">No. Telp</label>
                                    <input type="text" id="telp" name="telp"
                                        class="form-control @error('telp') is-invalid @enderror"
                                        placeholder="No. Telp Siswa"
                                        value="{{ old('telp', $siswa->telp) }}">
                                    @error('telp')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Alamat --}}
                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <textarea id="alamat" name="alamat" rows="3"
                                    class="form-control @error('alamat') is-invalid @enderror"
                                    placeholder="Alamat Siswa">{{ old('alamat', $siswa->alamat) }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Kelas --}}
                            <div class="form-group">
                                <label for="kelas_id">Kelas</label>
                                <select id="kelas_id" name="kelas_id"
                                    class="select2bs4 form-control @error('kelas_id') is-invalid @enderror">
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach ($kelas as $data)
                                        <option value="{{ $data->id }}" 
                                            {{ old('kelas_id', $siswa->kelas_id) == $data->id ? 'selected' : '' }}>
                                            {{ $data->nama_kelas }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kelas_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select id="status" name="status" class="form-control @error('status') is-invalid @enderror">
                                    <option value="Murid Baru" {{ $siswa->status == 'Murid Baru' ? 'selected' : '' }}>Murid Baru</option>
                                    <option value="Aktif" {{ $siswa->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="Lulus" {{ $siswa->status == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                                    <option value="Keluar" {{ $siswa->status == 'Keluar' ? 'selected' : '' }}>Keluar</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="nav-icon fas fa-save"></i> &nbsp; Simpan Perubahan
                            </button>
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
    // Ganti label otomatis saat pilih file
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });
</script>
@endpush
