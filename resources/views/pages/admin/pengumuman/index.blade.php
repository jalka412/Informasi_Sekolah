@extends('layouts.main')
@section('title', 'Pengumuman Kelulusan')

@section('content')
<section class="section">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                @include('partials.alert')
                <div class="card">
                    <div class="card-header">
                        <h4>Data Pengumuman Kelulusan</h4>
                        <div class="card-header-action">
                            <a href="{{ route('pengumuman.create') }}" class="btn btn-primary">
                                <i class="fa fa-plus"></i> Tambah Pengumuman
                            </a>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="table-1">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nama Siswa</th>
                                        <th>Status Lanjutan</th>
                                        <th>Nama Institusi/Perusahaan</th>
                                        <th>Keterangan</th>
                                        <th>Tahun Lulus</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pengumumans as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->siswa->nama }}</td>
                                        <td><div class="badge badge-info">{{ $item->status_lanjutan }}</div></td>
                                        <td>{{ $item->nama_institusi ?? '-' }}</td>
                                        <td>{{ $item->keterangan ?? '-' }}</td>
                                        <td>{{ $item->tahun_kelulusan }}</td>
                                        <td>
                                            <a href="{{ route('pengumuman.edit', $item->id) }}" class="btn btn-warning">Edit</a>
                                            <form action="{{ route('pengumuman.destroy', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('delete')
                                                <button class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection