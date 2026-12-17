<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pemesanan | Merch Kampus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f5f1ff;
            font-family: 'Segoe UI', sans-serif;
            color: #30245c;
        }

        .navbar {
            background: #30245c;
        }

        .navbar-brand {
            font-weight: 700;
            color: white;
        }

        .hero {
            background: linear-gradient(135deg, #e5d9ff, #f8f5ff);
            padding: 60px 0;
        }

        .order-card {
            background: white;
            border-radius: 25px;
            box-shadow: 0 15px 40px rgba(70, 40, 120, 0.12);
            overflow: hidden;
        }

        .hero-title {
            font-size: 42px;
            font-weight: 800;
            color: #30245c;
        }

        .hero-text {
            color: #6b6386;
            font-size: 17px;
            line-height: 1.7;
        }

        .form-control, .form-select {
            border-radius: 12px;
            padding: 13px 15px;
            border: 1px solid #ddd5f5;
        }

        .form-control:focus, .form-select:focus {
            border-color: #8054d6;
            box-shadow: 0 0 0 0.2rem rgba(128, 84, 214, 0.15);
        }

        .btn-order {
            background: linear-gradient(135deg, #7040c8, #5427a8);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-order:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(84, 39, 168, 0.25);
        }

        .icon-box {
            width: 50px;
            height: 50px;
            background: #eee5ff;
            color: #6538b5;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .feature-card {
            background: white;
            padding: 22px;
            border-radius: 18px;
            height: 100%;
            box-shadow: 0 5px 20px rgba(70, 40, 120, 0.05);
        }

        .feature-card i {
            font-size: 30px;
            color: #7040c8;
        }

        footer {
            background: #30245c;
            color: #ddd4f5;
            padding: 20px;
            text-align: center;
        }

        @media (max-width: 768px) {
            .hero {
                padding: 30px 0;
            }

            .hero-title {
                font-size: 32px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="/">
            <i class="bi bi-bag-heart me-2"></i> Merch Kampus
        </a>

        <button class="navbar-toggler bg-light" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link text-white" href="/">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="/products">Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white active fw-bold" href="/pesan">Pemesanan</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">

        <div class="order-card">
            <div class="row g-0 align-items-center">

                <div class="col-lg-5 p-4 p-lg-5">
                    <span class="badge rounded-pill px-3 py-2 mb-3"
                        style="background:#eee5ff;color:#6538b5">
                        <i class="bi bi-stars me-1"></i> Merch Kampus
                    </span>

                    <h1 class="hero-title">
                        Pesan Souvenir Favoritmu!
                    </h1>

                    <p class="hero-text mt-3">
                        Temukan souvenir kampus favoritmu dan lakukan
                        pemesanan dengan mudah. Isi data penerima dan
                        pilih lokasi pengiriman untuk memulai.
                    </p>

                    <div class="mt-4">
                        <img src="https://placehold.co/600x380/e5d9ff/6538b5?text=Merch+Kampus"
                            class="img-fluid rounded-4"
                            alt="Merch Kampus">
                    </div>
                </div>

                <div class="col-lg-7 p-4 p-lg-5">
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div class="icon-box">
                                <i class="bi bi-person"></i>
                            </div>
                            <h5 class="fw-bold mb-0">Data Penerima</h5>
                        </div>

                        <label class="form-label fw-semibold mt-3">
                            Nama penerima
                        </label>

                        <input type="text"
                            name="nama"
                            id="nama"
                            class="form-control"
                            placeholder="Masukkan nama penerima..."
                            required>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div class="icon-box">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <h5 class="fw-bold mb-0">Lokasi Pengiriman</h5>
                        </div>

                        <label class="form-label fw-semibold mt-3">
                            Provinsi
                        </label>

                        <select id="provinsi" name="provinsi" class="form-select" required>
                            <option value="">Pilih provinsi</option>

                            @foreach ($provinsi as $p)
                                <option value="{{ $p['id'] }}">
                                    {{ $p['name'] }}
                                </option>
                            @endforeach
                        </select>

                        <label class="form-label fw-semibold mt-3">
                            Kota / Kabupaten
                        </label>

                        <select id="kota" name="kota" class="form-select" disabled required>
                            <option value="">Pilih provinsi terlebih dahulu</option>
                        </select>
                    </div>

                    <button type="button" id="btnPesan" class="btn btn-order w-100">
                        <i class="bi bi-cart-check me-2"></i>
                        Pesan Sekarang
                    </button>

                    <p class="text-center text-muted small mt-3">
                        <i class="bi bi-shield-check me-1"></i>
                        Data penerima digunakan untuk keperluan pemesanan.
                    </p>
                </div>

            </div>
        </div>

        <div class="row g-3 mt-4">
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <i class="bi bi-shield-check"></i>
                    <h6 class="fw-bold mt-3">Transaksi Aman</h6>
                    <p class="text-muted small mb-0">
                        Data pemesanan tersimpan dengan aman.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card text-center">
                    <i class="bi bi-truck"></i>
                    <h6 class="fw-bold mt-3">Pengiriman Mudah</h6>
                    <p class="text-muted small mb-0">
                        Pilih lokasi pengiriman di seluruh Indonesia.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card text-center">
                    <i class="bi bi-headset"></i>
                    <h6 class="fw-bold mt-3">Layanan Pelanggan</h6>
                    <p class="text-muted small mb-0">
                        Kami siap membantu kebutuhan souvenir kampus.
                    </p>
                </div>
            </div>
        </div>

    </div>
</section>

<footer>
    <p class="mb-0">
        &copy; 2026 Merch Kampus. Souvenir pilihan untuk mahasiswa.
    </p>
</footer>

<script>
document.getElementById('provinsi')
    .addEventListener('change', async function () {

    const kota = document.getElementById('kota');

    kota.disabled = true;
    kota.innerHTML = '<option value="">Memuat kota...</option>';

    if (!this.value) {
        kota.innerHTML = '<option value="">Pilih provinsi terlebih dahulu</option>';
        return;
    }

    try {
        const res = await fetch('/pesan/kota/' + this.value);

        if (!res.ok) {
            throw new Error('Gagal mengambil data kota');
        }

        const data = await res.json();

        kota.innerHTML = '<option value="">Pilih kota / kabupaten</option>';

        data.forEach(k => {
            kota.innerHTML += `<option value="${k.id}">${k.name}</option>`;
        });

        kota.disabled = false;

    } catch (error) {
        kota.innerHTML = '<option value="">Gagal memuat kota</option>';
    }
});

document.getElementById('btnPesan').addEventListener('click', function () {
    const nama = document.getElementById('nama').value.trim();
    const provinsi = document.getElementById('provinsi');
    const kota = document.getElementById('kota');

    if (!nama || !provinsi.value || !kota.value) {
        alert('Silakan lengkapi nama penerima, provinsi, dan kota.');
        return;
    }

    alert(
        'Data pemesanan berhasil dipilih!\n\n' +
        'Nama: ' + nama + '\n' +
        'Provinsi: ' + provinsi.options[provinsi.selectedIndex].text + '\n' +
        'Kota: ' + kota.options[kota.selectedIndex].text
    );
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
