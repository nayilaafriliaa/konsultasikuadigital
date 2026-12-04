@extends('layouts.appuser')

@section('title', 'Tambah Knowledge Base')

@section('content')

<style>
    .kb-page { padding: 24px 25px 35px; color: #34443d; }

    .kb-card {
        background: #fff;
        border: 1px solid #e5ece8;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(30,65,48,.045);
        overflow: hidden;
    }

    .kb-card-header {
        padding: 19px 22px;
        border-bottom: 1px solid #e9efeb;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .kb-icon {
        width: 45px;
        height: 45px;
        background: #eaf6f0;
        color: #087a55;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .kb-card-header h4 {
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 4px;
        color: #2e4337;
    }

    .kb-card-header p {
        font-size: 12px;
        color: #89968f;
        margin: 0;
    }

    .kb-card-body { padding: 24px; }

    .kb-label {
        font-size: 13px;
        font-weight: 600;
        color: #53645a;
        margin-bottom: 8px;
    }

    .kb-label span { color: #dc5555; }

    .kb-control {
        border: 1px solid #e0e9e3;
        border-radius: 8px;
        font-size: 13px;
        box-shadow: none !important;
    }

    .kb-control:focus { border-color: #58a988; }

    .kb-control.form-control { min-height: 42px; }

    textarea.kb-control {
        min-height: 230px;
        resize: vertical;
        padding: 12px;
        line-height: 1.7;
    }

    .kb-help {
        color: #96a199;
        font-size: 11px;
        margin-top: 6px;
    }

    .kb-error {
        color: #dc5555;
        font-size: 11px;
        margin-top: 5px;
    }

    .kb-actions {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        border-top: 1px solid #edf1ee;
        padding-top: 20px;
        margin-top: 20px;
    }

    .btn-kb-primary {
        background: #087a55;
        color: #fff;
        border: 1px solid #087a55;
        border-radius: 7px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-kb-primary:hover {
        background: #056343;
        color: #fff;
    }

    .btn-kb-secondary {
        background: #fff;
        border: 1px solid #dfe7e2;
        color: #68776f;
        border-radius: 7px;
        padding: 10px 18px;
        font-size: 13px;
    }

    @media(max-width:767px) {
        .kb-page { padding: 15px 12px; }
        .kb-card-body { padding: 17px; }
    }
</style>

<div class="kb-page">

    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
        <div>
            <h4 class="font-weight-bold mb-1" style="color:#2e4337;">
                <i class="fas fa-plus-circle mr-1" style="color:#087a55;"></i>
                Tambah Knowledge Base
            </h4>
            <p class="text-muted mb-0" style="font-size:13px;">
                Tambahkan materi pengetahuan sebagai sumber informasi KUA.
            </p>
        </div>

        <a href="{{ route('user.knowledgebase.index') }}" class="btn btn-light btn-sm border">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    <div class="kb-card">

        <div class="kb-card-header">
            <div class="kb-icon">
                <i class="fas fa-brain"></i>
            </div>

            <div>
                <h4>Formulir Knowledge Base</h4>
                <p>Lengkapi informasi pengetahuan dengan jelas dan benar.</p>
            </div>
        </div>

        <div class="kb-card-body">

            <form action="{{ route('user.knowledgebase.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="kb-label">
                        <i class="fas fa-heading mr-1"></i>
                        Judul Pengetahuan <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="judul"
                        class="form-control kb-control @error('judul') is-invalid @enderror"
                        placeholder="Contoh: Persyaratan Pendaftaran Nikah"
                        value="{{ old('judul') }}"
                        required
                    >

                    @error('judul')
                        <div class="kb-error">{{ $message }}</div>
                    @enderror

                    <div class="kb-help">
                        Gunakan judul yang singkat, jelas, dan mudah dicari.
                    </div>
                </div>

                <div class="form-group mt-4">
                    <label class="kb-label">
                        <i class="fas fa-folder mr-1"></i>
                        Kategori
                    </label>

                    <input
                        type="text"
                        name="kategori"
                        class="form-control kb-control @error('kategori') is-invalid @enderror"
                        placeholder="Contoh: Pernikahan, Wakaf, Zakat, Konsultasi"
                        value="{{ old('kategori') }}"
                    >

                    @error('kategori')
                        <div class="kb-error">{{ $message }}</div>
                    @enderror

                    <div class="kb-help">
                        Masukkan kategori yang sesuai dengan materi pengetahuan.
                    </div>
                </div>

                <div class="form-group mt-4">
                    <label class="kb-label">
                        <i class="fas fa-align-left mr-1"></i>
                        Isi Pengetahuan <span>*</span>
                    </label>

                    <textarea
                        name="isi"
                        class="form-control kb-control @error('isi') is-invalid @enderror"
                        placeholder="Tuliskan informasi atau materi pengetahuan secara lengkap..."
                        required
                    >{{ old('isi') }}</textarea>

                    @error('isi')
                        <div class="kb-error">{{ $message }}</div>
                    @enderror

                    <div class="kb-help">
                        Tuliskan informasi yang akurat, sistematis, dan mudah dipahami masyarakat.
                    </div>
                </div>

                <div class="form-group mt-4">
                    <label class="kb-label">
                        <i class="fas fa-toggle-on mr-1"></i>
                        Status Pengetahuan <span>*</span>
                    </label>

                    <select
                        name="status"
                        class="form-control kb-control @error('status') is-invalid @enderror"
                        required
                    >
                        <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>

                    @error('status')
                        <div class="kb-error">{{ $message }}</div>
                    @enderror

                    <div class="kb-help">
                        Materi aktif dapat digunakan sebagai sumber informasi.
                    </div>
                </div>

                <div class="kb-actions">
                    <a href="{{ route('user.knowledgebase.index') }}" class="btn btn-kb-secondary">
                        <i class="fas fa-times mr-1"></i> Batal
                    </a>

                    <button type="submit" class="btn btn-kb-primary">
                        <i class="fas fa-save mr-1"></i> Simpan Pengetahuan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection