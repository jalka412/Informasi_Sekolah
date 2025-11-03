@extends('layouts.main')
@section('title', 'List Mata Pelajaran')

@section('content')
<section class="section custom-section">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h4>List Mata Pelajaran</h4>
                        <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambahMapel">
                            <i class="nav-icon fas fa-folder-plus"></i>&nbsp; Tambah Data Mapel
                        </button>
                    </div>

                    <div class="card-body">
                        @include('partials.alert')

                        <div class="table-responsive">
                            <table class="table table-striped" id="table-mapel">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Mapel</th>
                                        <th>Jurusan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($listMapel as $mapel)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $mapel->nama_mapel }}</td>
                                        <td>
                                            @foreach ($mapel->jurusans as $jur)
                                                <span class="badge badge-primary">{{ $jur->nama_jurusan }}</span>
                                            @endforeach
                                        </td>
                                        <td>
                                            <div class="d-flex">
                                                <a href="{{ route('mapel.edit', Crypt::encrypt($mapel->id)) }}" 
                                                   class="btn btn-success btn-sm">
                                                   <i class="nav-icon fas fa-edit"></i>&nbsp; Edit
                                                </a>

                                                <form method="POST" action="{{ route('mapel.destroy', $mapel->id) }}">
                                                    @csrf
                                                    @method('delete')
                                                    <button class="btn btn-danger btn-sm show_confirm" 
                                                            data-toggle="tooltip" 
                                                            title="Hapus" 
                                                            style="margin-left: 8px">
                                                        <i class="nav-icon fas fa-trash-alt"></i>&nbsp; Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- MODAL TAMBAH DATA --}}
            <div class="modal fade" tabindex="-1" role="dialog" id="modalTambahMapel">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Tambah Mata Pelajaran</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <form action="{{ route('mapel.store') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">

                                        {{-- Pesan Error --}}
                                        @if ($errors->any())
                                            <div class="alert alert-danger alert-dismissible show fade">
                                                <div class="alert-body">
                                                    <button class="close" data-dismiss="alert">
                                                        <span>&times;</span>
                                                    </button>
                                                    @foreach ($errors->all() as $error)
                                                        {{ $error }}
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif

                                        {{-- Input Nama Mapel --}}
                                        <div class="form-group">
                                            <label for="nama_mapel">Nama Mapel</label>
                                            <input type="text" 
                                                   id="nama_mapel" 
                                                   name="nama_mapel" 
                                                   class="form-control @error('nama_mapel') is-invalid @enderror" 
                                                   placeholder="Masukkan nama mata pelajaran">
                                        </div>

                                        {{-- Pilih Jurusan --}}
                                        <div class="form-group">
                                            <label for="jurusan_id">Jurusan</label>
                                            <select id="jurusan_id" 
                                                    name="jurusans[]" 
                                                    class="select2 form-control @error('jurusans') is-invalid @enderror" 
                                                    multiple>
                                                @foreach ($listJurusan as $jur)
                                                    <option value="{{ $jur->id }}">{{ $jur->nama_jurusan }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer br">
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
            {{-- END MODAL --}}
        </div>
    </div>
</section>
@endsection

@push('script')
<script type="text/javascript">
    $('.show_confirm').click(function(event) {
        event.preventDefault();
        const form = $(this).closest("form");
        swal({
            title: "Yakin ingin menghapus data ini?",
            text: "Data akan terhapus secara permanen!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
        .then((willDelete) => {
            if (willDelete) {
                form.submit();
            }
        });
    });
</script>
@endpush
