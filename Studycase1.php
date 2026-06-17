    <?php
    class User {
        protected $nama;
        protected $alamat;

        public function __construct($nama, $alamat) {
            $this->nama = $nama;
            $this->alamat = $alamat;
        }
        public function getNama() {
            return $this->nama;
        }
        public function getAlamat() {
            return $this->alamat;
        }
        public function getProfile() {
            return [
                "nama" => $this->nama,
                "alamat" => $this->alamat
            ];
        }
    }

    class Pembeli extends User {
        public function __construct($nama, $alamat) {
            parent::__construct($nama, $alamat);
        }
        public function getProfile() {
            $profil = parent::getProfile();
            $profil["peran"] = "Pembeli";
            return $profil;
        }           
        public function lacakPaket(Paket $paket) {
            $paket->tambahRiwayat("paket sedang di lacak");
            return $paket->cekResi();
        }
        public function konfirmasiPenerimaan(Paket $paket) {
            $paket->updateStatus("paket telah diterima");
            $paket->tambahRiwayat("paket telah diterima");
        }
    }

    class Kurir extends User {
        public function __construct($nama, $alamat) {
            parent::__construct($nama, $alamat);
        }

        public function getProfile() {
            $profil = parent::getProfile();
            $profil["peran"] = "Kurir";
            return $profil;
        }
        public function antarPaket(Paket $paket)
        {
            $paket->tambahRiwayat("kurir sedang mengantar paket");
            $paket->updateStatus("dalam pengiriman");
            $paket->tambahRiwayat("dalam pengiriman");
        }
    }

    class Paket {
        private $nomorResi;
        private $berat;
        private $status;
        private $riwayat = [];

        public function __construct($nomorResi, $berat) { // Inisialisasi data paket
            $this->nomorResi = $nomorResi;
            $this->berat = $berat;
            $this->status = "Dikemas";
        }
        public function isValidResi() { // Fungsi Validasi: Memastikan panjang nomor resi tepat 10 karakter
            return strlen($this->nomorResi) === 10; // fungsi strlen itu buat ngitung jumlah angka
        }
        public function updateStatus($statusBaru) {
            $this->status = $statusBaru;
        }
        public function tambahRiwayat($log) {
            $this->riwayat[] = [
                "waktu" => date("d-m-Y H:i:s"),
                "status" => $log
            ];
        }
        public function cekResi() {
            return [
                "resi" => $this->nomorResi,
                "berat" => $this->berat,
                "status" => $this->status
            ];
        }
        public function getRiwayat() {
            return $this->riwayat;
        }
    }

    class Gudang {
        private $lokasi;
        private $kapasitas;

        public function __construct($lokasi, $kapasitas) {
            $this->lokasi = $lokasi;
            $this->kapasitas = $kapasitas;
        }
        public function getLokasi() {
            return $this->lokasi;
        }
        public function getKapasitas() {
            return $this->kapasitas;
        }
    }

    $namaPembeli = $_POST['nama_pembeli'] ?? ""; // buat ngambil nilai kalo ada nnti di output ga kosong
    $alamatPembeli = $_POST['alamat_pembeli'] ?? "";
    $nomorResi = $_POST['nomor_resi'] ?? "";
    $beratPaket = $_POST['berat_paket'] ?? 0;

    $pembeli = new Pembeli($namaPembeli, $alamatPembeli);
    $kurir = new Kurir("Budi Kurir", "Jakarta");
    $paket = new Paket($nomorResi, $beratPaket);
    $gudang = new Gudang("Jakarta Timur", 1000);

    if ($paket->isValidResi()) {
        $pembeli->lacakPaket($paket);
        $kurir->antarPaket($paket);
        $pembeli->konfirmasiPenerimaan($paket);
    } else {
        $paket->tambahRiwayat("pelacakan gagal karena nomor resi tidak valid");
    }

    $dataPaket = $paket->cekResi();
    $riwayatStatus = $paket->getRiwayat();

    $profilPembeli = $pembeli->getProfile();
    $profilKurir = $kurir->getProfile();
    ?>

    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sistem Pengiriman Paket</title>
        <style>
            :root {
                --primary: #161af9ff;
                --primary-hover: #000000ff;
                --bg-page: #f8fafc;
                --text-dark: #0f172a;
                --text-muted: #64748b;
                --border-color: #e2e8f0;
                --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
                --transition: all 0.2s ease-in-out;
            }

            * { 
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: sans-serif;
                background-color: var(--bg-page);
                color: var(--text-dark);
                padding: 40px 20px;
            }

            .main-wrapper {
                max-width: 650px;
                margin: 0 auto;
            }

            h1.main-title {
                text-align: center;
                font-size: 2.25rem;
                font-weight: 700;
                color: var(--text-dark);
                margin-bottom: 30px;
                letter-spacing: -0.75px;
            }

            .card {
                background: white;
                border-radius: 12px;
                padding: 28px;
                box-shadow: var(--card-shadow);
                border: 1px solid var(--border-color);
                margin-bottom: 24px;
            }

            .card-title {
                font-size: 1.25rem;
                font-weight: 600;
                color: var(--text-dark);
                margin-bottom: 20px;
                border-bottom: 2px solid #f1f5f9;
                padding-bottom: 10px;
            }

            .form-group {
                margin-bottom: 16px;
            }

            .form-group label {
                display: block;
                font-size: 0.85rem;
                font-weight: 600;
                color: var(--text-dark);
                margin-bottom: 6px;
            }

            .form-control {
                width: 100%;
                padding: 10px 14px;
                font-size: 0.95rem;
                font-family: inherit;
                border: 1.5px solid var(--border-color);
                border-radius: 8px;
                color: var(--text-dark);
                background-color: #f8fafc;
                transition: var(--transition);
            }

            .form-control:focus {
                outline: none;
                border-color: var(--primary);
                background-color: white;
                box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.15);
            }

            .btn {
                display: block;
                width: 100%;
                padding: 12px;
                font-size: 0.95rem;
                font-weight: 600;
                color: white;
                background-color: var(--primary);
                border: none;
                border-radius: 8px;
                cursor: pointer;
                text-align: center;
                transition: var(--transition);
            }

            .btn:hover {
                background-color: var(--primary-hover);
            }

            .output-list {
                margin-bottom: 28px;
            }

            .output-item {
                display: flex;
                justify-content: space-between;
                padding: 10px 0;
                border-bottom: 1px solid #f1f5f9;
                font-size: 0.95rem;
            }

            .output-item:last-child {
                border-bottom: none;
            }

            .output-item .label {
                font-weight: 600;
                color: var(--text-muted);
            }

            .output-item .value {
                font-weight: 500;
                color: var(--text-dark);
                text-align: right;
            }

            .output-item .value.highlight {
                font-weight: 700;
                color: var(--primary-hover);
            }
            .status-header {
                font-size: 1.05rem;
                font-weight: 600;
                color: var(--text-dark);
                margin-bottom: 16px;
            }

            .timeline {
                list-style: none;
                position: relative;
                padding-left: 20px;
            }

            .timeline-item {
                position: relative;
                padding-bottom: 16px;
            }
            .timeline-time {
                font-size: 0.75rem;
                color: var(--text-muted);
                margin-top: 2px;
            }
        </style>
    </head>

    <body>

        <div class="main-wrapper">
            <h1 class="main-title">Sistem Pengiriman Paket</h1>
            <div class="card">
                <form action="" method="POST">
                    <div class="form-group">
                        <label>Nama Pembeli</label>
                        <input type="text" class="form-control" name="nama_pembeli" value="<?= ($namaPembeli); ?>" required
                            placeholder="Masukkan nama pembeli">
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <input type="text" class="form-control" name="alamat_pembeli" value="<?= ($alamatPembeli); ?>" required
                            placeholder="Masukkan alamat">
                    </div>

                    <div class="form-group">
                        <label>Nomor Resi</label>
                        <input type="text" class="form-control" name="nomor_resi" value="<?= ($nomorResi); ?>" required
                            placeholder="Masukkan nomor resi">
                    </div>

                    <div class="form-group">
                        <label>Berat Paket (Kg)</label>
                        <input type="number" step="0.1" min="0.1" class="form-control" name="berat_paket" value="<?= ($beratPaket ? $beratPaket : ''); ?>" required
                            placeholder="Masukkan berat paket">
                    </div>

                    <button type="submit" class="btn">Update Data</button>
                </form>
            </div>
            <div class="card">
                <h2 class="card-title">Riwayat Pengiriman Paket</h2>

                <div class="output-list">
                    <div class="output-item">
                        <span class="label">Nama Pembeli:</span>
                        <span class="value"><?= ($profilPembeli['nama']); ?></span>
                    </div>

                    <div class="output-item">
                        <span class="label">Alamat:</span>
                        <span class="value"><?= ($profilPembeli['alamat']); ?></span>
                    </div>

                    <div class="output-item">
                        <span class="label">Nomor Resi:</span>
                        <span class="value highlight"><?= ($dataPaket['resi']); ?></span>
                    </div>

                    <div class="output-item">
                        <span class="label">Validasi Resi:</span>
                        <span class="value <?= $paket->isValidResi() ? 'status-valid' : 'status-invalid'; ?>">
                            <?= $paket->isValidResi() ? 'Valid' : 'Tidak Valid'; ?>
                        </span>
                    </div>

                    <div class="output-item">
                        <span class="label">Berat Paket:</span>
                        <span class="value"><?= ($dataPaket['berat']); ?> Kg</span>
                    </div>

                    <div class="output-item">
                        <span class="label">Kurir:</span>
                        <span class="value"><?= ($profilKurir['nama']); ?> (<?= ($profilKurir['peran']); ?>)</span>
                    </div>

                    <div class="output-item">
                        <span class="label">Gudang:</span>
                        <span class="value"><?= ($gudang->getLokasi()); ?></span>
                    </div>
                </div>

                <div class="status-header">Status Paket:</div>
                <ul class="timeline">
                    <!-- cek Jika status mengandung kata 'gagal', maka paket dianggap gagal (true), jika tidak maka tidak gagal (false -->
                    <?php foreach ($riwayatStatus as $log):
                        $isFailed = (strpos($log['status'], 'gagal') !== false);
                        ?>
                        <li class="timeline-item <?= $isFailed ? 'failed' : ''; ?>">
                            <div class="timeline-content">
                                <div class="timeline-text"><?= ($log['status']); ?></div>
                                <div class="timeline-time"><?= ($log['waktu']); ?></div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

    </body>

    </html>