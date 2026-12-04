
@extends('layouts.appuser')

@section('title', 'Tambah FAQ')

@section('content')

<style>
    .faq-page {
        padding: 24px 25px 35px;
        color: #34443d;
    }

    .faq-card {
        background: #fff;
        border: 1px solid #e5ece8;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(30,65,48,.045);
        overflow: hidden;
    }

    .faq-card-header {
        padding: 19px 22px;
        border-bottom: 1px solid #e9efeb;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .faq-icon {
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

    .faq-card-header h4 {
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 4px;
        color: #2e4337;
    }

    .faq-card-header p {
        font-size: 12px;
        color: #89968f;
        margin: 0;
    }

    .faq-card-body {
        padding: 24px;
    }

    .faq-label {
        font-size: 13px;
        font-weight: 600;
        color: #53645a;
        margin-bottom: 8px;
    }

    .faq-label span {
        color: #dc5555;
    }

    .faq-control {
        border: 1px solid #e0e9e3;
        border-radius: 8px;
        font-size: 13px;
        box-shadow: none !important;
    }

    .faq-control:focus {
        border-color: #58a988;
    }

    .faq-control.form-control {
        min-height: 42px;
    }

    textarea.faq-control {
        min-height: 170px;
        resize: vertical;
        padding: 12px;
    }

    .faq-help {
        color: #96a199;
        font-size: 11px;
        margin-top: 6px;
    }

    .faq-actions {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        border-top: 1px solid #edf1ee;
        padding-top: 20px;
        margin-top: 15px;
    }

    .btn-faq-primary {
        background: #087a55;
        color: #fff;
        border: 1px solid #087a55;
        border-radius: 7px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-faq-primary:hover {
        background: #056343;
        color: #fff;
    }

    .btn-faq-secondary {
        background: #fff;
        border: 1px solid #dfe7e2;
        color: #68776f;
        border-radius: 7px;
        padding: 10px 18px;
        font-size: 13px;
    }

    .faq-error {
        color: #dc5555;
        font-size: 11px;
        margin-top: 5px;
    }

    @media(max-width:767px) {
        .faq-page {
            padding: 15px 12px;
        }

        .faq-card-body {
            padding: 17px;
        }

        .faq-actions {
            flex-wrap: wrap;
        }
    }
</style>

<div class="faq-page">

    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
        <div>
            <h4 class="font-weight-bold mb-1" style="color:#2e4337;">
                <i class="fas fa-plus-circle mr-1" style="color:#087a55;"></i>
                Tambah FAQ
            </h4>

            <p class="text-muted mb-0" style="font-size:13px;">
                Tambahkan pertanyaan dan jawaban baru untuk masyarakat.
            </p>
        </div>

        <a href="{{ route('user.faq.index') }}" class="btn btn-light btn-sm border">
            <i class="fas fa-arrow-left mr-1"></i>
            Kembali
        </a>
    </div>

    <div class="faq-card">

        <div class="faq-card-header">
            <div class="faq-icon">
                <i class="fas fa-question-circle"></i>
            </div>

            <div>
                <h4>Formulir FAQ</h4>
                <p>Lengkapi informasi pertanyaan dan jawaban berikut.</p>
            </div>
        </div>

        <div class="faq-card-body">

            <form action="{{ route('user.faq.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="faq-label">
                        <i class="fas fa-question-circle mr-1"></i>
                        Pertanyaan <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="pertanyaan"
                        class="form-control faq-control @error('pertanyaan') is-invalid @enderror"
                        placeholder="Contoh: Apa saja persyaratan pendaftaran nikah?"
                        value="{{ old('pertanyaan') }}"
                        required
                    >

                    @error('pertanyaan')
                        <div class="faq-error">{{ $message }}</div>
                    @enderror

                    <div class="faq-help">
                        Masukkan pertanyaan yang sering diajukan masyarakat.
                    </div>
                </div>

                <div class="form-group mt-4">
                    <label class="faq-label">
                        <i class="fas fa-comment-dots mr-1"></i>
                        Jawaban <span>*</span>
                    </label>

                    <textarea
                        name="jawaban"
                        class="form-control faq-control @error('jawaban') is-invalid @enderror"
                        placeholder="Tuliskan jawaban secara jelas dan informatif..."
                        required
                    >{{ old('jawaban') }}</textarea>

                    @error('jawaban')
                        <div class="faq-error">{{ $message }}</div>
                    @enderror

                    <div class="faq-help">
                        Berikan jawaban yang mudah dipahami oleh masyarakat.
                    </div>
                </div>

                <div class="row mt-4">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="faq-label">
                                <i class="fas fa-sort-numeric-down mr-1"></i>
                                Urutan Tampilan
                            </label>

                            <input
                                type="number"
                                name="urutan"
                                min="0"
                                class="form-control faq-control @error('urutan') is-invalid @enderror"
                                value="{{ old('urutan', 0) }}"
                            >

                            <div class="faq-help">
                                Angka lebih kecil akan ditampilkan lebih dahulu.
                            </div>

                            @error('urutan')
                                <div class="faq-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="faq-label">
                                <i class="fas fa-toggle-on mr-1"></i>
                                Status FAQ <span>*</span>
                            </label>

                            <select
                                name="status"
                                class="form-control faq-control @error('status') is-invalid @enderror"
                                required
                            >
                                <option value="aktif"
                                    {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>
                                    Aktif
                                </option>

                                <option value="nonaktif"
                                    {{ old('status') == 'nonaktif' ? 'selected' : '' }}>
                                    Nonaktif
                                </option>
                            </select>

                            @error('status')
                                <div class="faq-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                </div>

                <div class="faq-actions">

                    <a href="{{ route('user.faq.index') }}" class="btn btn-faq-secondary">
                        <i class="fas fa-times mr-1"></i>
                        Batal
                    </a>

                    <button type="submit" class="btn btn-faq-primary">
                        <i class="fas fa-save mr-1"></i>
                        Simpan FAQ
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
