<audio id="suaraNotifikasi" preload="auto">
    <source src="{{ asset('sounds/notification.mp3') }}" type="audio/mpeg">
</audio>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const audio = document.getElementById('suaraNotifikasi');

    const isMasyarakat = {{ Auth::guard('masyarakat')->check() ? 'true' : 'false' }};

    const endpoint = isMasyarakat
        ? "{{ route('masyarakat.notifikasi.poll') }}"
        : "{{ Auth::guard('user')->user()?->role === 'petugas'
            ? route('petugas.notifikasi.poll')
            : route('user.notifikasi.poll') }}";

    let terakhirId = 0;
    let sudahInisialisasi = false;
    let suaraAktif = false;

    // Aktifkan suara setelah interaksi pertama pengguna.
    function aktifkanSuara() {
        if (suaraAktif) return;

        audio.volume = 0.7;

        audio.play()
            .then(() => {
                audio.pause();
                audio.currentTime = 0;
                suaraAktif = true;
                console.log('Suara notifikasi aktif.');
            })
            .catch(() => {
                console.log('Browser belum mengizinkan suara.');
            });
    }

    document.addEventListener('click', aktifkanSuara, { once: true });
    document.addEventListener('keydown', aktifkanSuara, { once: true });

    // Meminta izin notifikasi desktop.
    if ('Notification' in window && Notification.permission === 'default') {
        document.addEventListener('click', function memintaIzin() {
            Notification.requestPermission();
        }, { once: true });
    }

    function bunyikanNotifikasi(data) {
        if (suaraAktif) {
            audio.currentTime = 0;
            audio.play().catch(() => {});
        }

        if (
            'Notification' in window &&
            Notification.permission === 'granted' &&
            document.hidden
        ) {
            new Notification(data.judul || 'Notifikasi Baru', {
                body: data.pesan || 'Anda memiliki notifikasi baru.',
                icon: "{{ asset('images/logo/logo-kua.png') }}"
            });
        }
    }

    async function periksaNotifikasi() {
        try {
            const response = await fetch(
                endpoint + '?terakhirId=' + terakhirId,
                {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                }
            );

            if (!response.ok) return;

            const data = await response.json();

            if (!data.success) return;

            // Perbarui badge jumlah belum dibaca.
            document.querySelectorAll('[data-notifikasi-count]').forEach(el => {
                el.textContent = data.jumlahBelumDibaca;

                el.style.display = data.jumlahBelumDibaca > 0
                    ? 'inline-block'
                    : 'none';
            });

            // Pemeriksaan pertama hanya menyimpan ID.
            if (!sudahInisialisasi) {
                terakhirId = Number(data.terakhirId || 0);
                sudahInisialisasi = true;
                return;
            }

            // Bunyi hanya untuk notifikasi yang benar-benar baru.
            if (data.notifikasiBaru && data.notifikasiBaru.length > 0) {
                data.notifikasiBaru.forEach(item => {
                    bunyikanNotifikasi(item);
                });

                terakhirId = Number(data.terakhirId || terakhirId);
            }

            // Perbarui daftar notifikasi jika tersedia.
            document.dispatchEvent(
                new CustomEvent('notifikasi:diperbarui', {
                    detail: data
                })
            );

        } catch (error) {
            console.error('Gagal memeriksa notifikasi:', error);
        }
    }

    // Pemeriksaan pertama dan selanjutnya setiap 5 detik.
    periksaNotifikasi();
    setInterval(periksaNotifikasi, 5000);

});
</script>
