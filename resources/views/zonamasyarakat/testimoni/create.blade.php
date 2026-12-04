
@extends('layouts.appmasyarakat')

@section('title', 'Berikan Testimoni')

@section('content')
<style>
    .testimoni-page {
        width: 100%;
        padding: 28px 30px;
        color: #34443b;
    }

    .testimoni-header {
        margin-bottom: 28px;
    }

    .testimoni-header h3 {
        font-size: 25px;
        font-weight: 700;
        color: #26372e;
        margin-bottom: 8px;
    }

    .testimoni-header p {
        color: #89948d;
        font-size: 13px;
        margin: 0;
    }

    .testimoni-form-panel {
        width: 100%;
        background: #fff;
        border: 1px solid #e8ede9;
        border-radius: 12px;
        padding: 32px 36px;
        box-shadow: 0 4px 18px rgba(30, 50, 40, .035);
    }

    .form-heading {
        padding-bottom: 23px;
        border-bottom: 1px solid #edf0ed;
        margin-bottom: 28px;
    }

    .form-heading h5 {
        font-size: 17px;
        font-weight: 700;
        color: #34443b;
        margin-bottom: 7px;
    }

    .form-heading p {
        font-size: 13px;
        color: #929b95;
        margin: 0;
        line-height: 1.7;
    }

    .form-label-custom {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #45554b;
        margin-bottom: 12px;
    }

    .rating-area {
        margin-bottom: 30px;
    }

    .rating-stars {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 10px;
        width: fit-content;
    }

    .rating-stars input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .rating-stars label {
        cursor: pointer;
        font-size: 34px;
        color: #dce2de;
        margin: 0;
        transition: .18s ease;
    }

    .rating-stars label:hover,
    .rating-stars label:hover ~ label,
    .rating-stars input:checked ~ label {
        color: #e9ad43;
    }

    .rating-stars label:hover {
        transform: scale(1.1);
    }

    .rating-stars input:focus-visible + label {
        outline: 2px solid #16845e;
        outline-offset: 4px;
    }

    .rating-description {
        margin-top: 10px;
        font-size: 12px;
        color: #929b95;
    }

    .testimoni-textarea {
        display: block;
        width: 100%;
        min-height: 210px;
        padding: 16px 17px;
        resize: vertical;
        border: 1px solid #dfe6e1;
        border-radius: 8px;
        font-size: 13px;
        line-height: 1.8;
        color: #34443b;
        outline: none;
        transition: .2s;
    }

    .testimoni-textarea:focus {
        border-color: #78aa91;
        box-shadow: 0 0 0 3px rgba(22, 132, 94, .07);
    }

    .testimoni-textarea::placeholder {
        color: #a8b0aa;
    }

    .textarea-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 9px;
        gap: 10px;
    }

    .textarea-hint,
    .character-counter {
        font-size: 11px;
        color: #929b95;
    }

    .field-error {
        font-size: 11px;
        color: #dc3545;
        margin-top: 7px;
    }

    .testimoni-note {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px 17px;
        margin-top: 26px;
        background: #f8faf8;
        border: 1px solid #edf1ed;
        border-radius: 8px;
    }

    .testimoni-note i {
        color: #16845e;
        font-size: 15px;
        margin-top: 2px;
    }

    .testimoni-note p {
        color: #7d8981;
        font-size: 12px;
        line-height: 1.7;
        margin: 0;
    }

    .testimoni-actions {
        display: flex;
        justify-content: flex-end;
        gap: 11px;
        padding-top: 25px;
        margin-top: 25px;
        border-top: 1px solid #edf0ed;
    }

    .btn-testimoni {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 20px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
        transition: .2s;
        cursor: pointer;
    }

    .btn-back {
        background: #fff;
        color: #65736a;
        border: 1px solid #dfe6e1;
    }

    .btn-back:hover {
        background: #f6f8f6;
        color: #34443b;
    }

    .btn-submit {
        background: #16845e;
        color: #fff;
        border: 1px solid #16845e;
    }

    .btn-submit:hover {
        background: #106b4b;
        color: #fff;
        box-shadow: 0 4px 12px rgba(22, 132, 94, .16);
    }

    .testimoni-alert {
        width: 100%;
        border-radius: 8px;
        font-size: 13px;
    }

    @media (max-width: 767px) {
        .testimoni-page {
            padding: 18px 12px;
        }

        .testimoni-header h3 {
            font-size: 21px;
        }

        .testimoni-form-panel {
            padding: 22px 17px;
        }

        .testimoni-actions {
            flex-direction: column-reverse;
        }

        .btn-testimoni {
            width: 100%;
        }

        .testimoni-textarea {
            min-height: 180px;
        }
    }
</style>

<div class="testimoni-page">

    <div class="testimoni-header">
        <h3>Berikan Testimoni</h3>
        <p>
            Sampaikan penilaian dan pengalaman Anda selama menggunakan
            layanan KUA Kecamatan Karang Baru.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success testimoni-alert">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger testimoni-alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="testimoni-form-panel">

        <div class="form-heading">
            <h5>Bagikan Pengalaman Anda</h5>
            <p>
                Kami menghargai setiap pendapat dan masukan dari masyarakat.
                Silakan berikan penilaian serta tuliskan pengalaman Anda
                dengan jujur dan jelas.
            </p>
        </div>

        <form action="{{ route('testimoni.masyarakat.store') }}"
              method="POST">
            @csrf

            <div class="rating-area">
                <label class="form-label-custom">
                    Bagaimana penilaian Anda terhadap layanan kami?
                    <span class="text-danger">*</span>
                </label>

                <div class="rating-stars">
                    @for($i = 5; $i >= 1; $i--)
                        <input
                            type="radio"
                            name="rating"
                            id="rating{{ $i }}"
                            value="{{ $i }}"
                            {{ old('rating') == $i ? 'checked' : '' }}
                            required
                        >

                        <label for="rating{{ $i }}"
                               title="{{ $i }} bintang">
                            <i class="fas fa-star"></i>
                        </label>
                    @endfor
                </div>

                <div class="rating-description" id="ratingDescription">
                    Pilih bintang sesuai pengalaman Anda.
                </div>

                @error('rating')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="isi" class="form-label-custom">
                    Ceritakan Pengalaman Anda
                    <span class="text-danger">*</span>
                </label>

                <textarea
                    name="isi"
                    id="isi"
                    class="testimoni-textarea"
                    placeholder="Tuliskan pengalaman, kesan, manfaat, atau saran Anda setelah menggunakan layanan KUA Konsultasi..."
                    minlength="10"
                    maxlength="1000"
                    required
                >{{ old('isi') }}</textarea>

                <div class="textarea-footer">
                    <span class="textarea-hint">
                        Minimal 10 karakter.
                    </span>

                    <span class="character-counter">
                        <span id="jumlahKarakter">0</span>/1000
                    </span>
                </div>

                @error('isi')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="testimoni-note">
                <i class="fas fa-info-circle"></i>
                <p>
                    Testimoni yang dikirim akan diperiksa oleh Admin terlebih
                    dahulu. Testimoni akan ditampilkan setelah mendapatkan
                    persetujuan.
                </p>
            </div>

            <div class="testimoni-actions">
                <a href="{{ route('testimoni.masyarakat.index') }}"
                   class="btn-testimoni btn-back">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>

                <button type="submit"
                        class="btn-testimoni btn-submit">
                    <i class="fas fa-paper-plane"></i>
                    Kirim Testimoni
                </button>
            </div>

        </form>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const textarea = document.getElementById('isi');
    const counter = document.getElementById('jumlahKarakter');
    const ratingInputs = document.querySelectorAll('input[name="rating"]');
    const ratingDescription = document.getElementById('ratingDescription');

    const ratingTexts = {
        1: 'Sangat kurang',
        2: 'Kurang',
        3: 'Cukup',
        4: 'Baik',
        5: 'Sangat baik'
    };

    function updateCounter() {
        counter.textContent = textarea.value.length;
    }

    function updateRating() {
        const selected = document.querySelector('input[name="rating"]:checked');

        ratingDescription.textContent = selected
            ? ratingTexts[selected.value]
            : 'Pilih bintang sesuai pengalaman Anda.';
    }

    textarea.addEventListener('input', updateCounter);

    ratingInputs.forEach(function (input) {
        input.addEventListener('change', updateRating);
    });

    updateCounter();
    updateRating();
});
</script>
@endsection
