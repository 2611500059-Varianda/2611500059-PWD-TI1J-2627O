<?php
session_start();

// P7: Memproses data formulir dan menyimpannya ke dalam session.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
	$formType= $_POST["form_type"] ?? "";
	// FORMULIR KONTAK
if  ($formType === "contact")
	$nama = trim((string) ($_POST["nama"] ?? ""));
	$email = trim((string) ($_POST["email"] ?? ""));
	$semesterForm = trim((string) ($_POST["semester"] ?? ""));
	$tanggal = trim((string) ($_POST["tanggal"] ?? ""));
	$jenisPesan = trim((string) ($_POST["jenis_pesan"] ?? ""));
	$minat = $_POST["minat"] ?? [];
	$prodi = trim((string) ($_POST["prodi"] ?? ""));
	$pesan = trim((string) ($_POST["pesan"] ?? ""));

	// Checkbox dapat mengirimkan lebih dari satu nilai.
	if (!is_array($minat)) {
		$minat = [];
	}

	// Menyimpan setiap nilai formulir ke dalam session secara terpisah.
	$_SESSION["nama"] = $nama;
	$_SESSION["email"] = $email;
	$_SESSION["semester"] = $semesterForm;
	$_SESSION["tanggal"] = $tanggal;
	$_SESSION["jenis_pesan"] = $jenisPesan;
	$_SESSION["minat"] = $minat;
	$_SESSION["prodi"] = $prodi;
	$_SESSION["pesan"] = $pesan;

	// PRG: mencegah pengiriman POST berulang ketika halaman dimuat ulang.
	header("Location: index.php#contact");
	exit;
	}
	// FORMULIR PEMINJAMAN FASILITAS
    if ($formType === "facility") {

        $namaPJ = trim($_POST["nama_pj"] ?? "");
        $jenisFasilitas = trim($_POST["jenis_fasilitas"] ?? "");
        $tanggalPinjam = trim($_POST["tanggal_pinjam"] ?? "");
        $durasi = trim($_POST["durasi"] ?? "");
        $keperluan = trim($_POST["keperluan"] ?? "");

        $fasilitas = [
            "Ruang Kelas",
            "Aula",
            "Laboratorium Komputer",
            "Proyektor"
        ];

		$errors = [];

        // Validasi PHP
        if (strlen($namaPJ) < 3 || strlen($namaPJ) > 100) {
            $errors[] = "Nama harus 3 sampai 100 karakter.";
        }

        if (!in_array($jenisFasilitas, $fasilitas, true)) {
            $errors[] = "Jenis fasilitas tidak valid.";
        }

        $date = DateTime::createFromFormat("Y-m-d", $tanggalPinjam);

        if (!$date || $date->format("Y-m-d") !== $tanggalPinjam) {
            $errors[] = "Tanggal peminjaman tidak valid.";
        }

        if (!ctype_digit($durasi) || (int)$durasi < 1 || (int)$durasi > 24) {
            $errors[] = "Durasi harus 1 sampai 24 jam.";
        }

        if (strlen($keperluan) < 5 || strlen($keperluan) > 500) {
            $errors[] = "Keperluan harus 5 sampai 500 karakter.";
        }

        // Jika terdapat kesalahan
        if (!empty($errors)) {

            $_SESSION["facility_errors"] = $errors;

            $_SESSION["facility_old"] = $_POST;

            header("Location: index.php#peminjaman");
            exit;
        }

        // Menyimpan hasil ke session
        $_SESSION["facility_result"] = [
            "nama_pj" => $namaPJ,
            "jenis_fasilitas" => $jenisFasilitas,
            "tanggal_pinjam" => $tanggalPinjam,
            "durasi" => $durasi,
            "keperluan" => $keperluan
        ];
		
		unset($_SESSION["facility_errors"]);
        unset($_SESSION["facility_old"]);

        // Post Redirect Get
        header("Location: index.php#peminjaman");
        exit;
    }
{}

// Mengamankan data sebelum ditampilkan kembali ke halaman HTML.
// P6: PHP dasar dan pemrograman sisi peladen
// Bagian 1: Variabel dan konstanta
$nim = "2611500059";
$namaMahasiswa = "Varianda adi pranata";
$programStudi = "TI";
$tahunAkademik = "2026/2027";
$semester = 1;
$ipk = 3.75;
$statusAktif = true;
$catatanTambahan = null;

const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "satpamal";

// Bagian 2: Operator
$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;
$statusSemester = ($semesterValid && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";

// Bagian 3: Percabangan if-elseif-else
if ($semester < 3) {
	$keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
	$keteranganSemester = "Semester menengah";
} else {
	$keteranganSemester = "Semester akhir";
}

$namaProdi = ($programStudi == "SI") ? "Sistem Informasi" : (($programStudi == "TI") ? "Teknik Informatika" : "Lainnya");

// Bagian 4: Percabangan switch-case-default
switch ($programStudi) {
	case "SI":
		$fokusProgramStudi = "Sistem informasi dan proses bisnis";
		break;
	case "TI":
		$fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
		break;
	default:
		$fokusProgramStudi = "Belum ditentukan";
}
?>
<!doctype html>
<html lang="id">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Profil Mahasiswa</title>
	<link rel="stylesheet" href="style.css" />
</head>

<body>
	<header>
		<div class="header-top">
			<h1>Profil Mahasiswa</h1>

			<button
				class="nav-toggle"
				id="navToggle"
				type="button"
				aria-label="Buka navigasi"
				aria-controls="navMenu"
				aria-expanded="false">
				&#9776;
			</button>
		</div>

		<nav>
			<ul id="navMenu">
				<li><a href="#home">Beranda</a></li>
				<li><a href="#about">Tentang</a></li>
				<li><a href="#contact">Kontak</a></li>
				<li><a href="#Peminjaman">Peminjaman Fasilitas</a></li>
			</ul>
		</nav>
	</header>

	<main>
		<section id="home">
			<h2>Selamat Datang</h2>
			<p>Halo, saya <strong><?php echo $namaMahasiswa; ?></strong>. Saya sedang mempelajari matakuliah <strong><?php print NAMA_MATA_KULIAH; ?></strong> pada tahun akademik <?php echo $tahunAkademik; ?>.</p>

			<img src="img/foto-profil.jpg" alt="Foto profil Nama Mahasiswa" />
		</section>

		<section id="about">
			<h2>Tentang Saya</h2>

			<article>
				<h3>Profil Singkat</h3>
				<p>Program Studi: <?php echo $namaProdi . " (" . $programStudi . ")"; ?></p>
				<p>Fokus program studi: <?php echo $fokusProgramStudi; ?></p>
				<p>Status mahasiswa: <?php echo $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
				<p>Semester: <?php echo $semester . " (" . $keteranganSemester . ")"; ?></p>
				<p>Sisa semester hingga batas: <?php echo $sisaSemester; ?></p>
				<p>Pemeriksaan rentang semester: <?php echo $statusSemester; ?></p>
				<p>IPK: <?php echo number_format($ipk, 2, ',', '.'); ?></p>
				<p>Catatan tambahan: <?php echo $catatanTambahan === null ? "Belum ada" : $catatanTambahan; ?></p>

				<h3>Target Belajar (Perulangan for)</h3>
				<ol>
					<?php
					// Perulangan for tanpa array; materi larik dibahas pada P9.
					for ($i = 1; $i <= 5; $i++) {
						echo "<li>Target belajar ke-" . $i . ": ";
						switch ($i) {
							case 1:
								echo "Memahami sintaks dasar PHP.";
								break;
							case 2:
								echo "Menggunakan variabel dan konstanta.";
								break;
							case 3:
								echo "Menerapkan operator dan percabangan.";
								break;
							case 4:
								echo "Menggunakan perulangan for dan while.";
								break;
							default:
								echo "Belum dipetakan";
								break;
						}
						echo "</li>";
					}
					?>
				</ol>

				<h3>Semester (Perulangan while):</h3>
				<ol>
					<?php
					$nomorSemester = 1;
					while ($nomorSemester <= 3) {
						echo "<li>Semester " . $nomorSemester . "</li>";
						$nomorSemester++; // operator penugasan
					}
					?>
				</ol>
			</article>
		</section>

		<section id="contact">
			<h2>Kontak</h2>

			<p>
				Kunjungi
				<a target="_blank" href="https://github.com/<?= PROFIL_GITHUB ?>">profil GitHub saya</a>.
			</p>

			<form id="contactForm" class="js-contact-form" data-validation="contact" action="index.php" method="post" novalidate>
				<div class="form-group"><input type="hidden" name="form_type" value="contact">
					<label for="nama">Nama Lengkap</label><br />

					<input
						class="input-form"
						type="text"
						id="nama"
						name="nama"
						placeholder="Masukkan nama lengkap"
						minlength="3"
						maxlength="50"
						required />
				</div>

				<div class="form-group">
					<label for="email">Email</label><br />

					<input class="input-form" type="email" id="email" name="email" placeholder="nama@email.com" required />
				</div>

				<div class="form-group">
					<label for="semester">Semester</label><br />

					<input class="input-form" type="number" id="semester" name="semester" min="1" max="14" required />
				</div>

				<div class="form-group">
					<label for="tanggal">Tanggal Kunjungan</label><br />

					<input class="input-form" type="date" id="tanggal" name="tanggal" required />
				</div>

				<div class="form-group">
					<p>Jenis Pesan</p>

					<input type="radio" id="pertanyaan" name="jenis_pesan" value="pertanyaan" required />
					<label for="pertanyaan">Pertanyaan</label>

					<input type="radio" id="saran" name="jenis_pesan" value="saran" />
					<label for="saran">Saran</label>
				</div>

				<div class="form-group">
					<p>Topik yang Diminati</p>

					<input type="checkbox" id="minat-html" name="minat[]" value="HTML" />
					<label for="minat-html">HTML</label>

					<input type="checkbox" id="minat-css" name="minat[]" value="CSS" />
					<label for="minat-css">CSS</label>
				</div>

				<div class="form-group">
					<label for="prodi">Program Studi</label><br />

					<select class="input-form" id="prodi" name="prodi" required>
						<option value="">-- Pilih Program Studi --</option>
						<option value="SI">Sistem Informasi</option>
						<option value="TI">Teknik Informatika</option>
					</select>
				</div>

				<div class="form-group">
					<label for="pesan">Pesan</label><br />

					<textarea
						class="input-form"
						id="pesan"
						name="pesan"
						maxlength="300"
						placeholder="Tulis pesan Anda"
						required></textarea>
				</div>

				<button type="submit">Kirim</button>
				<button type="reset">Batal</button>
				<p class="form-feedback" data-form-feedback aria-live="polite"></p>
			</form>

			<?php if (isset($_SESSION["nama"])): ?>
				<article id="hasilKontak" class="submission-result" aria-live="polite">
					<h3>Data Formulir yang Dikirim</h3>
					<p><strong>Nama Lengkap:</strong> <?= htmlspecialchars($_SESSION["nama"] ?? "", ENT_QUOTES, "UTF-8") ?></p>
					<p><strong>Email:</strong> <?= htmlspecialchars($_SESSION["email"] ?? "", ENT_QUOTES, "UTF-8") ?></p>
					<p><strong>Semester:</strong> <?= htmlspecialchars($_SESSION["semester"] ?? "", ENT_QUOTES, "UTF-8") ?></p>
					<p><strong>Tanggal Kunjungan:</strong> <?= htmlspecialchars($_SESSION["tanggal"] ?? "", ENT_QUOTES, "UTF-8") ?></p>
					<p><strong>Jenis Pesan:</strong> <?= htmlspecialchars($_SESSION["jenis_pesan"] ?? "", ENT_QUOTES, "UTF-8") ?></p>
					<p><strong>Topik yang Diminati:</strong>
						<?= htmlspecialchars(implode(", ", $_SESSION["minat"] ?? []), ENT_QUOTES, "UTF-8") ?>
					</p>
					<p><strong>Program Studi:</strong> <?= htmlspecialchars($_SESSION["prodi"] ?? "", ENT_QUOTES, "UTF-8") ?></p>
					<p><strong>Pesan:</strong> <?= nl2br(htmlspecialchars($_SESSION["pesan"] ?? "", ENT_QUOTES, "UTF-8")) ?></p>
				</article>
			<?php endif; ?>
		</section>
		<section id="peminjaman">

    <h2>Permohonan Peminjaman Fasilitas Kampus</h2>

    <p>
        Silakan isi formulir berikut untuk melakukan
        permohonan peminjaman fasilitas kampus.
    </p>

    <?php if (!empty($_SESSION["facility_errors"])): ?>
        <div class="form-feedback-error">
            <?php foreach ($_SESSION["facility_errors"] as $error): ?>
                <p><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
            <?php endforeach; ?>
        </div>
        <?php unset($_SESSION["facility_errors"]); ?>
    <?php endif; ?>

    <form action="index.php" method="post"
          id="facilityForm" novalidate>

        <input type="hidden" name="form_type" value="facility">

        <div class="form-group">
            <label for="nama_pj">Nama Penanggung Jawab</label>
            <input class="input-form"
                   type="text"
                   id="nama_pj"
                   name="nama_pj"
                   minlength="3"
                   maxlength="100"
                   required>
        </div>

        <div class="form-group">
            <label for="jenis_fasilitas">Jenis Fasilitas</label>

            <select class="input-form"
                    id="jenis_fasilitas"
                    name="jenis_fasilitas"
                    required>

                <option value="">-- Pilih Fasilitas --</option>
                <option value="Ruang Kelas">Ruang Kelas</option>
                <option value="Aula">Aula</option>
                <option value="Laboratorium Komputer">
                    Laboratorium Komputer
                </option>
                <option value="Proyektor">Proyektor</option>

            </select>
        </div>

        <div class="form-group">
            <label for="tanggal_pinjam">Tanggal Peminjaman</label>

            <input class="input-form"
                   type="date"
                   id="tanggal_pinjam"
                   name="tanggal_pinjam"
                   required>
        </div>

        <div class="form-group">
            <label for="durasi">Durasi Peminjaman (jam)</label>

            <input class="input-form"
                   type="number"
                   id="durasi"
                   name="durasi"
                   min="1"
                   max="24"
                   required
                   placeholder="Contoh: 3">
        </div>

        <div class="form-group">
            <label for="keperluan">Keperluan Peminjaman</label>

            <textarea class="input-form"
                      id="keperluan"
                      name="keperluan"
                      minlength="5"
                      maxlength="500"
                      required
                      placeholder="Tuliskan keperluan peminjaman">
            </textarea>
        </div>

        <button type="submit">Kirim</button>
        <button type="reset">Batal</button>

        <p id="facilityFeedback" aria-live="polite"></p>

    </form>

    <?php if (isset($_SESSION["facility_result"])): ?>

        <?php $hasil = $_SESSION["facility_result"]; ?>

        <article class="submission-result">

            <h3>Data Peminjaman Berhasil Dikirim</h3>

            <p>
                <strong>Nama Penanggung Jawab:</strong>
                <?= htmlspecialchars($hasil["nama_pj"], ENT_QUOTES, "UTF-8") ?>
            </p>

            <p>
                <strong>Jenis Fasilitas:</strong>
                <?= htmlspecialchars($hasil["jenis_fasilitas"], ENT_QUOTES, "UTF-8") ?>
            </p>

            <p>
                <strong>Tanggal Peminjaman:</strong>
                <?= htmlspecialchars($hasil["tanggal_pinjam"], ENT_QUOTES, "UTF-8") ?>
            </p>

            <p>
                <strong>Durasi:</strong>
                <?= htmlspecialchars($hasil["durasi"], ENT_QUOTES, "UTF-8") ?>
                jam
            </p>

            <p>
                <strong>Keperluan:</strong>
                <?= nl2br(htmlspecialchars($hasil["keperluan"], ENT_QUOTES, "UTF-8")) ?>
            </p>

        </article>

    <?php endif; ?>

</section>
	</main>

	<footer>
		<p>&copy; <?= date("Y") ?> <?= $namaMahasiswa= "Varianda Adi Pranata" ?> | <?= $nim= "2611500059" ?></p>
	</footer>
	<script src="script.js"></script>
</body>

</html>