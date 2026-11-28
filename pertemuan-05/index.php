<?php
#kode setelah
session_start();
require_once("fungsi.php"); #Penggunaan require_once() memastikan berkas tersebut tersedia dan tidak dimuat berulang kali.
require_once("koneksi.php");
// P9: Memproses data formulir dan menyimpannya ke dalam session.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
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

	//perintah untuk simpan (insert) ke tabel
	/* ...komentar contoh query tetap... */

	// Validasi sisi peladen (jangan hanya mengandalkan validasi di browser).
	$daftarError = [];
	if ($nama === "" || mb_strlen($nama) < 3 || mb_strlen($nama) > 50) {
		$daftarError[] = "Nama lengkap wajib diisi (3-50 karakter).";
	}
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$daftarError[] = "Format email tidak valid.";
	}
	if (!ctype_digit($semesterForm) || (int) $semesterForm < 1 || (int) $semesterForm > 14) {
		$daftarError[] = "Semester harus berupa angka 1-14.";
	}
	if ($tanggal === "") {
		$daftarError[] = "Tanggal kunjungan wajib diisi.";
	}
	if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) {
		$daftarError[] = "Jenis pesan tidak valid.";
	}
	if (!in_array($prodi, ["SI", "TI"], true)) {
		$daftarError[] = "Program studi wajib dipilih.";
	}
	if ($pesan === "" || mb_strlen($pesan) > 300) {
		$daftarError[] = "Pesan wajib diisi (maksimal 300 karakter).";
	}

	// Checkbox (array) diubah menjadi teks, mis. "HTML, CSS".
	$minatBersih = [];
	foreach ($minat as $m) {
		$m = trim((string) $m);
		if (in_array($m, ["HTML", "CSS"], true)) {
			$minatBersih[] = $m;
		}
	}
	$minatTeks = implode(", ", $minatBersih);

	//siapkan flash message dengan .form-feedback-error atau .form-feedback-success
	if (count($daftarError) > 0) {
		$_SESSION["flash_type"]    = "form-feedback-error";
		$_SESSION["flash_message"] = implode(" ", $daftarError);
	} elseif ($pesanKoneksi !== "") {
		$_SESSION["flash_type"]    = "form-feedback-error";
		$_SESSION["flash_message"] = $pesanKoneksi;
	} else {
		// Prepared statement mencegah SQL injection.
		$sqlInsert = "INSERT INTO tbl_kontak_2611510004
			(nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
			VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
		$stmt = mysqli_prepare($connAL, $sqlInsert);

		if (!$stmt) {
			error_log("Prepare INSERT gagal: " . mysqli_error($connAL));
			$_SESSION["flash_type"]    = "form-feedback-error";
			$_SESSION["flash_message"] = "Terjadi kesalahan pada sistem. Data gagal disimpan.";
		} else {
			mysqli_stmt_bind_param(
				$stmt,
				"ssssssss",
				$nama,
				$email,
				$semesterForm,
				$tanggal,
				$jenisPesan,
				$minatTeks,
				$prodi,
				$pesan
			);

			if (mysqli_stmt_execute($stmt)) {
				$_SESSION["flash_type"]    = "form-feedback-success";
				$_SESSION["flash_message"] = "Terima kasih, pesan Anda berhasil dikirim.";
			} else {
				error_log("Execute INSERT gagal: " . mysqli_stmt_error($stmt));
				$_SESSION["flash_type"]    = "form-feedback-error";
				$_SESSION["flash_message"] = "Data gagal disimpan ke basis data.";
			}
			mysqli_stmt_close($stmt);
		}
	}

	// PRG: mengarahkan kembali ke halaman sebelum menghasilkan keluaran HTML.
	header("Location: index.php#contact");
	exit;
}

// P6: PHP dasar dan pemrograman sisi peladen
// Bagian 1: Variabel dan konstanta
$nim = "0344300002";
$namaMahasiswa = "Cantika Putih";
$programStudi = "SI";
$tahunAkademik = "2026/2027";
$semester = 4;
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

// P9: Larik terindeks untuk menyimpan teknologi web yang dipelajari.
$teknologiWeb = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];

// P11: Operasi READ - membaca seluruh data kontak dari satu tabel MySQL.
$daftarKontak = [];
$pesanBacaData = "";

if ($pesanKoneksi !== ""):
	// Penanganan kegagalan koneksi basis data.
	$pesanBacaData = $pesanKoneksi;
else:
	$sqlRead = "SELECT id, nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan
    FROM tbl_kontak_2611510004
    ORDER BY id DESC";
	$hasilRead = @mysqli_query($connAL, $sqlRead);

	if (!$hasilRead):
		// Penanganan kegagalan kueri SELECT.
		error_log("Kueri SELECT tbl_kontak_2611510004 gagal: " . mysqli_error($connAL));
		$pesanBacaData = "Data kontak gagal dibaca dari basis data.";
	else:
		// Mengambil hasil kueri sebagai larik asosiatif.
		while ($barisKontak = mysqli_fetch_assoc($hasilRead)):
			$daftarKontak[] = $barisKontak;
		endwhile;
		mysqli_free_result($hasilRead);
	endif;
endif;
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
			</ul>
		</nav>
	</header>

	<main>
		<section id="home">
			<h2>Selamat Datang</h2>
			<p>Halo, saya <?= tebal($namaMahasiswa); ?>. Saya sedang mempelajari matakuliah <strong><?= bersihkan(NAMA_MATA_KULIAH); ?></strong> pada tahun akademik <?= bersihkan($tahunAkademik); ?>.</p>

			<img src="img/foto-profil.jpg" alt="Foto profil Nama Mahasiswa" />
		</section>

		<section id="about">
			<h2>Tentang Saya</h2>

			<article>
				<h3>Profil Singkat</h3>
				<p>Program Studi: <?= bersihkan($namaProdi . " (" . $programStudi . ")"); ?></p>
				<p>Fokus program studi: <?= bersihkan($fokusProgramStudi); ?></p>
				<p>Status mahasiswa: <?= $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
				<p>Semester: <?= bersihkan($semester . " (" . $keteranganSemester . ")"); ?></p>
				<p>Sisa semester hingga batas: <?= bersihkan($sisaSemester); ?></p>
				<p>Pemeriksaan rentang semester: <?= bersihkan($statusSemester); ?></p>
				<p>IPK: <?= number_format($ipk, 2, ',', '.'); ?></p>
				<p>Catatan tambahan: <?= $catatanTambahan === null ? "Belum ada" : bersihkan($catatanTambahan); ?></p>

				<h3>Target Belajar (Perulangan for)</h3>
				<ol>
					<?php
					// Perulangan for tanpa larik; materi larik dibahas pada P9.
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

				<!-- P9: contoh penggunaan array terindeks -->
				<h3>Teknologi Web yang Dipelajari</h3>

				<p>
					Teknologi pertama yang dipelajari:
					<?= bersihkan($teknologiWeb[0]); ?>
				</p>

				<p>Daftar teknologi yang dipelajari:</p>

				<ul>
					<?php foreach ($teknologiWeb as $teknologi): ?>
						<li><?= bersihkan($teknologi); ?></li>
					<?php endforeach; ?>
				</ul>

				<h3>Semester (Perulangan while):</h3>
				<ol>
					<?php
					$nomorSemester = 1;
					while ($nomorSemester <= 3) {
						echo "<li>Semester " . $nomorSemester . "</li>";
						$nomorSemester++;
					}
					?>
				</ol>
			</article>
		</section>

		<section id="contact">
			<h2>Kontak</h2>

			<p>
				Kunjungi
				<a target="_blank" href="https://github.com/<?= bersihkan(PROFIL_GITHUB); ?>">profil GitHub saya</a>.
			</p>

			<form id="contactForm" class="js-contact-form" data-validation="contact" action="index.php" method="post" novalidate>

				<?php
				//tampilkan hasil flash message
				if (isset($_SESSION["flash_message"])):
					$kelasFlash = ($_SESSION["flash_type"] ?? "") === "form-feedback-success"
						? "form-feedback-success"
						: "form-feedback-error";
				?>
					<p class="form-feedback <?= bersihkan($kelasFlash); ?>" role="alert">
						<?= bersihkan($_SESSION["flash_message"]); ?>
					</p>
				<?php
					// Flash message hanya tampil sekali, jadi dihapus setelah ditampilkan.
					unset($_SESSION["flash_type"], $_SESSION["flash_message"]);
				endif;
				?>

				<div class="form-group">
					<label for="nama">Nama Lengkap</label><br />
					<input class="input-form" type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" minlength="3" maxlength="50" required />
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
					<textarea class="input-form" id="pesan" name="pesan" maxlength="300" placeholder="Tulis pesan Anda" required></textarea>
				</div>

				<button type="submit">Kirim</button>
				<button type="reset">Batal</button>
				<p class="form-feedback" data-form-feedback aria-live="polite"></p>
			</form>

			<!-- P11: hasil SELECT dari database, format sama seperti tampilan session sebelumnya -->
			<div id="hasilKontak" aria-live="polite">
				<?php if ($pesanBacaData !== ""): ?>
					<article class="submission-result">
						<h3>Data Formulir yang Dikirim</h3>
						<p class="form-feedback-error"><?= bersihkan($pesanBacaData); ?></p>
					</article>
				<?php elseif (count($daftarKontak) === 0): ?>
					<article class="submission-result">
						<h3>Data Formulir yang Dikirim</h3>
						<p>Belum ada data kontak yang tersimpan.</p>
					</article>
				<?php else: ?>
					<?php
					// Larik asosiatif untuk menghubungkan nama field dengan label.
					/*
            Kunci larik tidak harus berupa angka.
            Kunci dapat berupa teks yang memiliki makna tertentu.
          */
					$labelMap = [
						"nama"        => "Nama Lengkap",
						"email"       => "Email",
						"semester"    => "Semester",
						"tanggal"     => "Tanggal Kunjungan",
						"jenis_pesan" => "Jenis Pesan",
						"prodi"       => "Program Studi",
					];
					?>
					<?php foreach ($daftarKontak as $kontak): ?>
						<?php
						// Kolom minat di database berupa teks, mis. "HTML, CSS".
						// Dipecah menjadi larik agar dapat ditampilkan sebagai daftar.
						$daftarMinat = [];
						foreach (explode(",", (string) $kontak["minat"]) as $topik):
							$topik = trim($topik);
							if ($topik !== ""):
								$daftarMinat[] = $topik;
							endif;
						endforeach;
						?>
						<article class="submission-result">
							<h3>Data Formulir yang Dikirim</h3>
							<a>sss</a>
							<?php foreach ($labelMap as $key => $label): ?>

								<p><strong><?= bersihkan($label); ?>:</strong> <?= bersihkan($kontak[$key]); ?></p>
							<?php endforeach; ?>
							<?php
							/*
                $key untuk mendapatkan kunci larik.
                $label untuk mendapatkan nilai larik.
                $key untuk mengakses data kontak pada $kontak.
              */
							?>
							<p><strong>Topik yang Diminati:</strong></p>
							<?php if (count($daftarMinat) > 0): ?>
								<ul>
									<?php foreach ($daftarMinat as $topik): ?>
										<li><?= bersihkan($topik); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php else: ?>
								<p>Belum ada topik yang dipilih.</p>
							<?php endif; ?>
							<p><strong>Pesan:</strong> <?= nl2br(bersihkan($kontak["pesan"])); ?></p>
						</article>
					<?php endforeach; ?>
				<?php endif; ?>


		</section>
	</main>

	<footer>
		<p>&copy; <?= date("Y"); ?> <?= bersihkan($namaMahasiswa); ?> [<?= bersihkan($nim); ?>]</p>
	</footer>
	<script src="script.js"></script>
</body>

</html>