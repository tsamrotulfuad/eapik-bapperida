@extends('admin.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12 order-3 order-md-2">
            <div class="row">
                <div class="col-md-12 mb-4">

                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">Manajemen Kegiatan</h4>

                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahBidang">
                                <i class="bx bx-plus"></i> Tambah Kegiatan
                            </button>
                            <div class="modal fade" id="modalTambahBidang" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">

                                        <form action="/admin/kegiatans" method="POST">
                                            @csrf

                                            <div class="modal-header">
                                                <h5 class="modal-title">Tambah Kegiatan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">

                                                <div class="mb-3">
                                                    <label>Nama</label>
                                                    <input type="text" name="nama_kegiatan" class="form-control" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label>Deskripsi</label>
                                                    <input type="text" name="deskripsi" class="form-control" required>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="html5-datetime-local-input" class="col-md-2 col-form-label">Tanggal</label>
                                                    <div class="col-md-10">
                                                        <input class="form-control" name="tanggal_kegiatan" type="date" id="html5-date-input" />

                                                    </div>
                                                </div>

                                                <div class="mb-3 row">
                                                    <label for="html5-datetime-local-input" class="col-md-2 col-form-label">Waktu Mulai</label>
                                                    <div class="col-md-10">
                                                        <input class="form-control" name="waktu_mulai" type="time" id="html5-time-input" />
                                                    </div>
                                                </div>

                                                <div class="mb-3 row">
                                                    <label for="html5-datetime-local-input" class="col-md-2 col-form-label">Waktu Selesai</label>
                                                    <div class="col-md-10">
                                                        <input class="form-control" name="waktu_selesai" type="time" id="html5-time-input" />
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label for="bidang" class="form-label">Bidang</label>
                                                    <select class="form-select" id="bidang" aria-label="Bidang" name="bidang_id">
                                                        <option selected>Pilih Salah Satu</option>
                                                        {{-- Lakukan looping data model lain --}}
                                                        @foreach ($bidangs as $bidang)
                                                        <option value="{{ $bidang->id }}">{{ $bidang->nama }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="ruangan" class="form-label">Ruangan</label>
                                                    <select class="form-select" id="ruangan" aria-label="Ruangan" name="ruangan_id">
                                                        <option selected>Pilih Salah Satu</option>
                                                        {{-- Lakukan looping data model lain --}}
                                                        @foreach ($ruangans as $ruangan)
                                                        <option value="{{ $ruangan->id }}">{{ $ruangan->nama_ruangan }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="status" class="form-label">Status</label>
                                                    <select class="form-select" id="status" aria-label="Status" name="status">
                                                        <option selected>Pilih Salah Satu</option>
                                                        <option value="terjadwal">Terjadwal</option>
                                                        <option value="berlangsung">Berlangsung</option>
                                                        <option value="selesai">Selesai</option>
                                                        <option value="batal">Batal</option>
                                                    </select>
                                                </div>

                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    Batal
                                                </button>

                                                <button class="btn btn-primary">
                                                    Simpan
                                                </button>
                                            </div>

                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive text-nowrap">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Tanggal Kegiatan</th>
                                        <th>Waktu Mulai</th>
                                        <th>Waktu Selesai</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                    @foreach ($kegiatans as $kegiatan)
                                    <tr>
                                        <td>{{ $kegiatans->firstItem() + $loop->index }}</td>
                                        <td class="text-wrap">{{ $kegiatan->nama_kegiatan }}</td>
                                        <td>{{ $kegiatan->tanggal_kegiatan }}</td>
                                        <td>{{ $kegiatan->waktu_mulai }}</td>
                                        <td>{{ $kegiatan->waktu_selesai }}</td>
                                        <td>{{ $kegiatan->status }}</td>
                                        <td>
                                            <!-- Show -->
                                            <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#showKegiatan{{ $kegiatan->id }}">
                                                <i class="bx bx-show"></i>
                                            </button>

                                            <!-- Edit -->
                                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editKegiatan{{ $kegiatan->id }}">
                                                <i class="bx bx-edit"></i>
                                            </button>

                                            <!-- Delete Form -->
                                            <form action="{{ url('/admin/kegiatans/' . $kegiatan->id) }}" method="POST" style="display:inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    {{-- Show data Kegiatan --}}
                                    <div class="modal fade" id="showKegiatan{{ $kegiatan->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h5 class="modal-title">Detail Kegiatan</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">

                                                    <div class="mb-3">
                                                        <label>Nama</label>
                                                        <input type="text" class="form-control" value="{{ $kegiatan->nama_kegiatan }}" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Deskripsi</label>
                                                        <input type="text" class="form-control" value="{{ $kegiatan->deskripsi }}" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Tanggal</label>
                                                        <input type="text" class="form-control" value="{{ $kegiatan->tanggal_kegiatan }}" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Mulai</label>
                                                        <input type="text" class="form-control" value="{{ $kegiatan->waktu_mulai }}" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Selesai</label>
                                                        <input type="text" class="form-control" value="{{ $kegiatan->waktu_selesai }}" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Bidang</label>
                                                        <input type="text" class="form-control" value="{{ $kegiatan->bidang->nama }}" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Ruangan</label>
                                                        <input type="text" class="form-control" value="{{ $kegiatan->ruangan->nama_ruangan }}" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Status</label>
                                                        <input type="text" class="form-control" value="{{ $kegiatan->status }}" readonly>
                                                    </div>

                                                </div>

                                                <div class="modal-footer">
                                                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                                                        Tutup
                                                    </button>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                    {{-- Edit data Kegiatan --}}
                                    <div class="modal fade" id="editKegiatan{{ $kegiatan->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">

                                                <form action="/admin/kegiatans/{{ $kegiatan->id }}" method="POST">
                                                    @csrf
                                                    @method('PUT')

                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Kegiatan</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="modal-body">

                                                        <div class="mb-3">
                                                            <label>Nama</label>
                                                            <input type="text" class="form-control" name="nama_kegiatan" value="{{ $kegiatan->nama_kegiatan }}">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Deskripsi</label>
                                                            <input type="text" class="form-control" name="deskripsi" value="{{ $kegiatan->deskripsi }}">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Tanggal Kegiatan</label>
                                                            <input type="date" class="form-control" id="html5-date-input" name="tanggal_kegiatan" value="{{ $kegiatan->tanggal_kegiatan }}">
                                                        </div>
                                                        <div class="mb-3 row">
                                                            <label for="html5-datetime-local-input" class="col-form-label">Waktu Mulai</label>
                                                            <div class="col-md-12">
                                                                <input class="form-control" name="waktu_mulai" type="time" id="html5-time-input"
                                                                    value="{{ $kegiatan->waktu_mulai }}" />
                                                            </div>
                                                        </div>

                                                        <div class="mb-3 row">
                                                            <label for="html5-datetime-local-input" class="col-form-label">Waktu Selesai</label>
                                                            <div class="col-md-12">
                                                                <input class="form-control" name="waktu_selesai" type="time" id="html5-time-input"
                                                                    value="{{ $kegiatan->waktu_selesai }}" />
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="edit_bidang_{{ $kegiatan->id }}" class="form-label">Bidang</label>
                                                            <select class="form-select" name="bidang_id" id="edit_bidang_{{ $kegiatan->id }}" required>
                                                                <option value="">Pilih Bidang</option>
                                                                @foreach($bidangs as $bidang)
                                                                <option value="{{ $bidang->id }}" {{ old('bidang_id', $kegiatan->bidang_id) == $bidang->id ? 'selected' : '' }}>
                                                                    {{ $bidang->nama }}
                                                                </option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="edit_ruangan_{{ $kegiatan->id }}" class="form-label">Ruangan</label>
                                                            <select class="form-select" name="ruangan_id" id="edit_ruangan_{{ $kegiatan->id }}" required>
                                                                <option value="">Pilih Ruangan</option>
                                                                @foreach($ruangans as $ruangan)
                                                                <option value="{{ $ruangan->id }}" {{ old('ruangan_id', $kegiatan->ruangan_id) == $ruangan->id ? 'selected' : '' }}>
                                                                    {{ $ruangan->nama_ruangan }}
                                                                </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Status</label>
                                                            <input type="text" class="form-control" name="status" value="{{ $kegiatan->status }}">
                                                        </div>

                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                            Batal
                                                        </button>

                                                        <button class="btn btn-primary">
                                                            Update
                                                        </button>
                                                    </div>

                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                    @endforeach

                                </tbody>
                            </table>
                            <div class="mt-3 px-3">
                                {{ $kegiatans->links() }}
                            </div>
                        </div>
                    </div>
                    <!--/ Striped Rows -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection