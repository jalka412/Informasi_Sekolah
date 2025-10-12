@extends('layouts.main')
@section('title', 'Profile Siswa')

@section('content')
    <div class="section">
        <div class="section-body">
            <div class="row d-flex justify-content-center">
                <div class="col-12 col-sm-12 col-lg-5">
                    <div class="card profile-widget">
                        <div class="profile-widget-header">
                            <img alt="Foto profil {{ $siswa->nama }}" src="{{ $siswa->foto ? Storage::url($siswa->foto) : asset('img/default-avatar.jpg') }}" class="rounded-circle profile-widget-picture" style="width: 150px; height: 150px; object-fit: cover;">
                            <div class="profile-widget-items">
                            <div class="profile-widget-item">
                                <div class="profile-widget-item-label">NIP</div>
                                <div class="profile-widget-item-value">{{ $siswa->nis }}</div>
                            </div>
                            <div class="profile-widget-item">
                                <div class="profile-widget-item-label">Telp</div>
                                <div class="profile-widget-item-value">{{ $siswa->telp }}</div>
                            </div>
                            </div>
                        </div>
                        <div class="profile-widget-description pb-0">
                            <div class="profile-widget-name">{{ $siswa->nama }}
                                <div class="text-muted d-inline font-weight-normal">
                                    <div class="slash"></div> siswa {{ $siswa->kelas->nama_kelas }}
                                </div>
                            </div>
                            <label for="alamat">Alamat</label>
                            <p>{{ $siswa->alamat }}</p>
                        </div>

                        <div class="card-footer text-center">
                            <a href="{{ route('siswa.index') }}" class="btn btn-primary">Kembali ke Daftar Siswa</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
