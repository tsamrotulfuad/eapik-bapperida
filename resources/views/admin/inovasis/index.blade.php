@extends('admin.app')

@section('content')
    <div class="container-fluid flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Manajemen Inovasi Daerah</h4>

                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahInovasi">
                            <i class="bx bx-plus"></i> Tambah Inovasi
                        </button>
                    </div>

                    {{-- MODAL TAMBAH INOVASI --}}
                    <div class="modal fade" id="modalTambahInovasi" tabindex="-1">
                        <div class="modal-dialog modal-lg modal-dialog-scrollable">
                            <div class="modal-content">
                                <form action="/admin/inovasis" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="modal-header">
                                        <h5 class="modal-title">Tambah Inovasi Daerah</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Judul Inovasi <span class="text-danger">*</span></label>
                                            <input type="text" name="judul_inovasi" class="form-control"
                                                value="{{ old('judul_inovasi') }}" required>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Perangkat Daerah (PD) <span class="text-danger">*</span></label>
                                                <input type="text" name="nama_perangkat_daerah" class="form-control"
                                                    placeholder="Contoh: Bapperida Kota Pasuruan"
                                                    value="{{ old('nama_perangkat_daerah') }}" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Nama Inovator</label>
                                                <input type="text" name="nama_inovator" class="form-control"
                                                    value="{{ old('nama_inovator') }}">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Tahapan Inovasi <span class="text-danger">*</span></label>
                                                <select class="form-select" name="tahapan_inovasi" required>
                                                    <option value="inisiatif" {{ old('tahapan_inovasi') == 'inisiatif' ? 'selected' : '' }}>Inisiatif</option>
                                                    <option value="uji_coba" {{ old('tahapan_inovasi') == 'uji_coba' ? 'selected' : '' }}>Uji Coba</option>
                                                    <option value="penerapan" {{ old('tahapan_inovasi', 'penerapan') == 'penerapan' ? 'selected' : '' }}>Penerapan</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Inisiator Inovasi <span class="text-danger">*</span></label>
                                                <select class="form-select" name="inisiator_inovasi" required>
                                                    <option value="kepala_daerah" {{ old('inisiator_inovasi') == 'kepala_daerah' ? 'selected' : '' }}>Kepala Daerah</option>
                                                    <option value="anggota_dprd" {{ old('inisiator_inovasi') == 'anggota_dprd' ? 'selected' : '' }}>Anggota DPRD</option>
                                                    <option value="perangkat_daerah" {{ old('inisiator_inovasi', 'perangkat_daerah') == 'perangkat_daerah' ? 'selected' : '' }}>Perangkat Daerah</option>
                                                    <option value="asn" {{ old('inisiator_inovasi') == 'asn' ? 'selected' : '' }}>ASN</option>
                                                    <option value="masyarakat" {{ old('inisiator_inovasi') == 'masyarakat' ? 'selected' : '' }}>Masyarakat</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Jenis Inovasi <span class="text-danger">*</span></label>
                                                <select class="form-select" name="jenis_inovasi" required>
                                                    <option value="digital" {{ old('jenis_inovasi', 'digital') == 'digital' ? 'selected' : '' }}>Digital</option>
                                                    <option value="non_digital" {{ old('jenis_inovasi') == 'non_digital' ? 'selected' : '' }}>Non Digital</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Bentuk Inovasi <span class="text-danger">*</span></label>
                                                <input type="text" name="bentuk_inovasi" class="form-control"
                                                    placeholder="Contoh: Inovasi Pelayanan Publik"
                                                    value="{{ old('bentuk_inovasi') }}" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Urusan Pemerintahan</label>
                                                <input type="text" name="urusan_pemerintahan" class="form-control"
                                                    placeholder="Contoh: Perencanaan Pembangunan"
                                                    value="{{ old('urusan_pemerintahan') }}">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label">Tahun Inovasi <span class="text-danger">*</span></label>
                                                <input type="number" name="tahun_inovasi" class="form-control"
                                                    min="2000" max="2099"
                                                    value="{{ old('tahun_inovasi', date('Y')) }}" required>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label">Waktu Uji Coba</label>
                                                <input type="date" name="waktu_uji_coba" class="form-control"
                                                    value="{{ old('waktu_uji_coba') }}">
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label">Waktu Penerapan</label>
                                                <input type="date" name="waktu_penerapan" class="form-control"
                                                    value="{{ old('waktu_penerapan') }}">
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label">Status Publikasi <span class="text-danger">*</span></label>
                                                <select class="form-select" name="is_published" required>
                                                    <option value="1" {{ old('is_published', '1') == '1' ? 'selected' : '' }}>Publish</option>
                                                    <option value="0" {{ old('is_published') == '0' ? 'selected' : '' }}>Draft</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Rancang Bangun & Pokok Perubahan <span class="text-danger">*</span></label>
                                            <textarea class="form-control" name="rancang_bangun" rows="3" required>{{ old('rancang_bangun') }}</textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Tujuan Inovasi</label>
                                            <textarea class="form-control" name="tujuan_inovasi" rows="2">{{ old('tujuan_inovasi') }}</textarea>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Manfaat yang Diperoleh</label>
                                                <textarea class="form-control" name="manfaat_inovasi" rows="2">{{ old('manfaat_inovasi') }}</textarea>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Hasil Inovasi</label>
                                                <textarea class="form-control" name="hasil_inovasi" rows="2">{{ old('hasil_inovasi') }}</textarea>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Link Video Dokumentasi</label>
                                                <input type="url" name="link_video" class="form-control"
                                                    placeholder="https://youtube.com/..."
                                                    value="{{ old('link_video') }}">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Link Aplikasi / Layanan</label>
                                                <input type="url" name="link_aplikasi" class="form-control"
                                                    placeholder="https://..."
                                                    value="{{ old('link_aplikasi') }}">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Dokumen Pedoman / Profil (PDF)</label>
                                                <input class="form-control" name="dokumen_pedoman" type="file"
                                                    accept="application/pdf" />
                                                <div class="form-text">Maksimal ukuran file 10MB.</div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Gambar Cover / Poster</label>
                                                <input class="form-control" name="gambar_cover" type="file"
                                                    accept="image/jpeg,image/png,image/jpg,image/webp" />
                                                <div class="form-text">Format JPG, PNG, WEBP. Maksimal 2MB.</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- TABEL DATA INOVASI --}}
                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Cover</th>
                                    <th>Judul & Perangkat Daerah</th>
                                    <th>Tahapan & Jenis</th>
                                    <th>Tahun</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @forelse ($inovasis as $inovasi)
                                    <tr>
                                        <td>{{ $inovasis->firstItem() + $loop->index }}</td>
                                        <td>
                                            @if ($inovasi->gambar_cover)
                                                <img src="{{ asset('storage/' . $inovasi->gambar_cover) }}"
                                                    alt="{{ $inovasi->judul_inovasi }}"
                                                    style="width: 55px; height: 75px; object-fit: cover; border-radius: 4px;">
                                            @else
                                                <span class="badge bg-label-secondary">No Cover</span>
                                            @endif
                                        </td>
                                        <td class="text-wrap" style="max-width: 280px;">
                                            <strong class="d-block">{{ $inovasi->judul_inovasi }}</strong>
                                            <small class="text-muted">{{ $inovasi->nama_perangkat_daerah }}</small>
                                        </td>
                                        <td>
                                            @php
                                                $tahapanLabel = [
                                                    'inisiatif' => 'Inisiatif',
                                                    'uji_coba' => 'Uji Coba',
                                                    'penerapan' => 'Penerapan',
                                                ][$inovasi->tahapan_inovasi] ?? ucfirst($inovasi->tahapan_inovasi);
                                            @endphp
                                            <span class="badge bg-label-primary d-inline-block mb-1">{{ $tahapanLabel }}</span>
                                            <small class="d-block text-muted">
                                                {{ $inovasi->jenis_inovasi === 'digital' ? 'Digital' : 'Non Digital' }}
                                            </small>
                                        </td>
                                        <td>{{ $inovasi->tahun_inovasi }}</td>
                                        <td>
                                            @if ($inovasi->is_published)
                                                <span class="badge bg-success">Publish</span>
                                            @else
                                                <span class="badge bg-secondary">Draft</span>
                                            @endif
                                        </td>
                                        <td>
                                            <!-- Show -->
                                            <button class="btn btn-info btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#showInovasi{{ $inovasi->id }}" title="Detail">
                                                <i class="bx bx-show"></i>
                                            </button>

                                            <!-- Edit -->
                                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#editInovasi{{ $inovasi->id }}" title="Edit">
                                                <i class="bx bx-edit"></i>
                                            </button>

                                            <!-- Delete -->
                                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#deleteInovasi{{ $inovasi->id }}" title="Hapus">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            Belum ada data inovasi daerah.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- PAGINATION --}}
                    @if ($inovasis->hasPages())
                        <div class="card-footer d-flex justify-content-end">
                            {{ $inovasis->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL SHOW, EDIT, DELETE DILETAKKAN DI LUAR TABEL AGAR HTML VALID --}}
    @foreach ($inovasis as $inovasi)
        @php
            $tahapanText = [
                'inisiatif' => 'Inisiatif',
                'uji_coba' => 'Uji Coba',
                'penerapan' => 'Penerapan',
            ][$inovasi->tahapan_inovasi] ?? ucfirst($inovasi->tahapan_inovasi);

            $inisiatorText = [
                'kepala_daerah' => 'Kepala Daerah',
                'anggota_dprd' => 'Anggota DPRD',
                'perangkat_daerah' => 'Perangkat Daerah',
                'asn' => 'ASN',
                'masyarakat' => 'Masyarakat',
            ][$inovasi->inisiator_inovasi] ?? strtoupper($inovasi->inisiator_inovasi);
        @endphp

        {{-- Modal Show Detail Inovasi --}}
        <div class="modal fade" id="showInovasi{{ $inovasi->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Detail Inovasi Daerah</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4 text-center mb-3">
                                <label class="form-label d-block fw-bold">Cover Inovasi</label>
                                @if ($inovasi->gambar_cover)
                                    <img src="{{ asset('storage/' . $inovasi->gambar_cover) }}" alt="Cover Inovasi"
                                        class="img-fluid img-thumbnail rounded shadow-sm"
                                        style="max-height: 280px; object-fit: cover;">
                                @else
                                    <div class="alert alert-secondary py-5 text-muted">
                                        <i class="bx bx-image" style="font-size: 2rem;"></i>
                                        <p class="small mb-0 mt-2">Tidak ada cover</p>
                                    </div>
                                @endif

                                <div class="mt-3">
                                    <span class="badge {{ $inovasi->is_published ? 'bg-success' : 'bg-secondary' }} fs-6">
                                        {{ $inovasi->is_published ? 'Publish' : 'Draft' }}
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="fw-bold text-muted small">Judul Inovasi</label>
                                    <input type="text" class="form-control bg-light" value="{{ $inovasi->judul_inovasi }}"
                                        readonly>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="fw-bold text-muted small">Perangkat Daerah (PD)</label>
                                        <input type="text" class="form-control bg-light"
                                            value="{{ $inovasi->nama_perangkat_daerah }}" readonly>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="fw-bold text-muted small">Nama Inovator</label>
                                        <input type="text" class="form-control bg-light"
                                            value="{{ $inovasi->nama_inovator ?? '-' }}" readonly>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="fw-bold text-muted small">Tahapan</label>
                                        <input type="text" class="form-control bg-light" value="{{ $tahapanText }}"
                                            readonly>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="fw-bold text-muted small">Inisiator</label>
                                        <input type="text" class="form-control bg-light" value="{{ $inisiatorText }}"
                                            readonly>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="fw-bold text-muted small">Jenis & Tahun</label>
                                        <input type="text" class="form-control bg-light"
                                            value="{{ ($inovasi->jenis_inovasi === 'digital' ? 'Digital' : 'Non Digital') . ' (' . $inovasi->tahun_inovasi . ')' }}"
                                            readonly>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="fw-bold text-muted small">Bentuk Inovasi</label>
                                        <input type="text" class="form-control bg-light"
                                            value="{{ $inovasi->bentuk_inovasi }}" readonly>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="fw-bold text-muted small">Urusan Pemerintahan</label>
                                        <input type="text" class="form-control bg-light"
                                            value="{{ $inovasi->urusan_pemerintahan ?? '-' }}" readonly>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="fw-bold text-muted small">Waktu Uji Coba</label>
                                        <input type="text" class="form-control bg-light"
                                            value="{{ $inovasi->waktu_uji_coba ? $inovasi->waktu_uji_coba->format('d-m-Y') : '-' }}"
                                            readonly>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="fw-bold text-muted small">Waktu Penerapan</label>
                                        <input type="text" class="form-control bg-light"
                                            value="{{ $inovasi->waktu_penerapan ? $inovasi->waktu_penerapan->format('d-m-Y') : '-' }}"
                                            readonly>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="fw-bold text-muted small">Rancang Bangun & Pokok Perubahan</label>
                                    <textarea class="form-control bg-light" rows="3" readonly>{{ $inovasi->rancang_bangun }}</textarea>
                                </div>

                                @if ($inovasi->tujuan_inovasi)
                                    <div class="mb-3">
                                        <label class="fw-bold text-muted small">Tujuan Inovasi</label>
                                        <textarea class="form-control bg-light" rows="2" readonly>{{ $inovasi->tujuan_inovasi }}</textarea>
                                    </div>
                                @endif

                                @if ($inovasi->manfaat_inovasi)
                                    <div class="mb-3">
                                        <label class="fw-bold text-muted small">Manfaat Inovasi</label>
                                        <textarea class="form-control bg-light" rows="2" readonly>{{ $inovasi->manfaat_inovasi }}</textarea>
                                    </div>
                                @endif

                                @if ($inovasi->hasil_inovasi)
                                    <div class="mb-3">
                                        <label class="fw-bold text-muted small">Hasil Inovasi</label>
                                        <textarea class="form-control bg-light" rows="2" readonly>{{ $inovasi->hasil_inovasi }}</textarea>
                                    </div>
                                @endif

                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    @if ($inovasi->dokumen_pedoman)
                                        <a href="{{ asset('storage/' . $inovasi->dokumen_pedoman) }}" target="_blank"
                                            class="btn btn-outline-primary btn-sm">
                                            <i class="bx bxs-file-pdf"></i> Dokumen Pedoman (PDF)
                                        </a>
                                    @endif

                                    @if ($inovasi->link_video)
                                        <a href="{{ $inovasi->link_video }}" target="_blank"
                                            class="btn btn-outline-danger btn-sm">
                                            <i class="bx bxl-youtube"></i> Video Dokumentasi
                                        </a>
                                    @endif

                                    @if ($inovasi->link_aplikasi)
                                        <a href="{{ $inovasi->link_aplikasi }}" target="_blank"
                                            class="btn btn-outline-success btn-sm">
                                            <i class="bx bx-link-external"></i> Buka Aplikasi
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Edit Inovasi --}}
        <div class="modal fade" id="editInovasi{{ $inovasi->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <form action="/admin/inovasis/{{ $inovasi->id }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title">Edit Inovasi Daerah</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Judul Inovasi <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="judul_inovasi"
                                    value="{{ $inovasi->judul_inovasi }}" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Perangkat Daerah (PD) <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="nama_perangkat_daerah"
                                        value="{{ $inovasi->nama_perangkat_daerah }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Inovator</label>
                                    <input type="text" class="form-control" name="nama_inovator"
                                        value="{{ $inovasi->nama_inovator }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Tahapan Inovasi <span class="text-danger">*</span></label>
                                    <select class="form-select" name="tahapan_inovasi" required>
                                        <option value="inisiatif" {{ $inovasi->tahapan_inovasi == 'inisiatif' ? 'selected' : '' }}>Inisiatif</option>
                                        <option value="uji_coba" {{ $inovasi->tahapan_inovasi == 'uji_coba' ? 'selected' : '' }}>Uji Coba</option>
                                        <option value="penerapan" {{ $inovasi->tahapan_inovasi == 'penerapan' ? 'selected' : '' }}>Penerapan</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Inisiator Inovasi <span class="text-danger">*</span></label>
                                    <select class="form-select" name="inisiator_inovasi" required>
                                        <option value="kepala_daerah" {{ $inovasi->inisiator_inovasi == 'kepala_daerah' ? 'selected' : '' }}>Kepala Daerah</option>
                                        <option value="anggota_dprd" {{ $inovasi->inisiator_inovasi == 'anggota_dprd' ? 'selected' : '' }}>Anggota DPRD</option>
                                        <option value="perangkat_daerah" {{ $inovasi->inisiator_inovasi == 'perangkat_daerah' ? 'selected' : '' }}>Perangkat Daerah</option>
                                        <option value="asn" {{ $inovasi->inisiator_inovasi == 'asn' ? 'selected' : '' }}>ASN</option>
                                        <option value="masyarakat" {{ $inovasi->inisiator_inovasi == 'masyarakat' ? 'selected' : '' }}>Masyarakat</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Jenis Inovasi <span class="text-danger">*</span></label>
                                    <select class="form-select" name="jenis_inovasi" required>
                                        <option value="digital" {{ $inovasi->jenis_inovasi == 'digital' ? 'selected' : '' }}>Digital</option>
                                        <option value="non_digital" {{ $inovasi->jenis_inovasi == 'non_digital' ? 'selected' : '' }}>Non Digital</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Bentuk Inovasi <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="bentuk_inovasi"
                                        value="{{ $inovasi->bentuk_inovasi }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Urusan Pemerintahan</label>
                                    <input type="text" class="form-control" name="urusan_pemerintahan"
                                        value="{{ $inovasi->urusan_pemerintahan }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Tahun Inovasi <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="tahun_inovasi"
                                        min="2000" max="2099" value="{{ $inovasi->tahun_inovasi }}" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Waktu Uji Coba</label>
                                    <input type="date" class="form-control" name="waktu_uji_coba"
                                        value="{{ $inovasi->waktu_uji_coba?->format('Y-m-d') }}">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Waktu Penerapan</label>
                                    <input type="date" class="form-control" name="waktu_penerapan"
                                        value="{{ $inovasi->waktu_penerapan?->format('Y-m-d') }}">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Status Publikasi <span class="text-danger">*</span></label>
                                    <select class="form-select" name="is_published" required>
                                        <option value="1" {{ $inovasi->is_published ? 'selected' : '' }}>Publish</option>
                                        <option value="0" {{ !$inovasi->is_published ? 'selected' : '' }}>Draft</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Rancang Bangun & Pokok Perubahan <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="rancang_bangun" rows="3" required>{{ $inovasi->rancang_bangun }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tujuan Inovasi</label>
                                <textarea class="form-control" name="tujuan_inovasi" rows="2">{{ $inovasi->tujuan_inovasi }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Manfaat yang Diperoleh</label>
                                    <textarea class="form-control" name="manfaat_inovasi" rows="2">{{ $inovasi->manfaat_inovasi }}</textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Hasil Inovasi</label>
                                    <textarea class="form-control" name="hasil_inovasi" rows="2">{{ $inovasi->hasil_inovasi }}</textarea>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Link Video Dokumentasi</label>
                                    <input type="url" class="form-control" name="link_video"
                                        value="{{ $inovasi->link_video }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Link Aplikasi / Layanan</label>
                                    <input type="url" class="form-control" name="link_aplikasi"
                                        value="{{ $inovasi->link_aplikasi }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Ganti Dokumen Pedoman (PDF)</label>
                                    <input type="file" class="form-control" name="dokumen_pedoman"
                                        accept="application/pdf">
                                    @if ($inovasi->dokumen_pedoman)
                                        <div class="form-text text-muted mt-1">
                                            File saat ini:
                                            <a href="{{ asset('storage/' . $inovasi->dokumen_pedoman) }}" target="_blank"
                                                class="text-decoration-none">
                                                Lihat Dokumen
                                            </a>
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Ganti Gambar Cover (Gambar)</label>
                                    <input type="file" class="form-control" name="gambar_cover"
                                        accept="image/jpeg,image/png,image/jpg,image/webp">
                                    @if ($inovasi->gambar_cover)
                                        <div class="mt-2">
                                            <p class="form-text text-muted mb-1">Cover saat ini:</p>
                                            <img src="{{ asset('storage/' . $inovasi->gambar_cover) }}" alt="Cover Inovasi"
                                                class="img-thumbnail" style="max-height: 110px; width: auto;">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Modal Konfirmasi Hapus Inovasi --}}
        <div class="modal fade" id="deleteInovasi{{ $inovasi->id }}" tabindex="-1">
            <div class="modal-dialog modal-sm modal-dialog-centered">
                <div class="modal-content">
                    <form action="/admin/inovasis/{{ $inovasi->id }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <div class="modal-header">
                            <h5 class="modal-title">Konfirmasi Hapus</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body text-wrap">
                            <p class="mb-0">
                                Apakah Anda yakin ingin menghapus data inovasi
                                <strong>{{ $inovasi->judul_inovasi }}</strong>?
                            </p>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger">
                                <i class="bx bx-trash"></i> Hapus
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection