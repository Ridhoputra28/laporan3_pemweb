<?php
$hasil = false;
$warnaCard = "primary";
$warnaBtn = "primary";

if (isset($_POST['proses'])) {
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    
    // Konversi input ke angka (float) untuk menghindari error operand types
    $kehadiran = floatval($_POST['kehadiran']);
    $tugas = floatval($_POST['tugas']);
    $uts = floatval($_POST['uts']);
    $uas = floatval($_POST['uas']);

    // Hitung Nilai Akhir
    $nilaiAkhir =
        ($kehadiran * 0.10) +
        ($tugas * 0.20) +
        ($uts * 0.30) +
        ($uas * 0.40);

    // Tentukan Grade
    if ($nilaiAkhir >= 85) {
        $grade = "A";
    } elseif ($nilaiAkhir >= 70) {
        $grade = "B";
    } elseif ($nilaiAkhir >= 55) {
        $grade = "C";
    } elseif ($nilaiAkhir >= 40) {
        $grade = "D";
    } else {
        $grade = "E";
    }

    // Tentukan Kelulusan
    if (
        $nilaiAkhir >= 60 &&
        $kehadiran > 70 &&
        $tugas >= 40 &&
        $uts >= 40 &&
        $uas >= 40
    ) {
        $status = "LULUS";
        $warnaCard = "success";
        $warnaBtn = "success";
    } else {
        $status = "TIDAK LULUS";
        $warnaCard = "danger";
        $warnaBtn = "danger";
    }

    $hasil = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .form-label { font-weight: bold; }
    </style>
</head>
<body>
<div class="container mt-4 mb-5 px-5">
    <div class="card shadow-sm border-primary">
        <div class="card-header bg-primary text-white text-center">
            <h1 class="h4 mb-0">Form Penilaian Mahasiswa</h1>
        </div>
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Masukkan Nama</label>
                    <input type="text" class="form-control" name="nama" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Masukkan NIM</label>
                    <input type="text" class="form-control" name="nim" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nilai Kehadiran (10%)</label>
                    <input type="number" class="form-control" name="kehadiran" min="0" max="100" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nilai Tugas (20%)</label>
                    <input type="number" class="form-control" name="tugas" min="0" max="100" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nilai UTS (30%)</label>
                    <input type="number" class="form-control" name="uts" min="0" max="100" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nilai UAS (40%)</label>
                    <input type="number" class="form-control" name="uas" min="0" max="100" required>
                </div>
                <div class="d-grid">
                    <button type="submit" name="proses" class="btn btn-primary">Proses</button>
                </div>
            </form>

            <?php if ($hasil): ?>
                <div class="card mt-5 border-<?= $warnaCard ?>">
                    <div class="card-header bg-<?= $warnaCard ?> text-white py-2">
                        <h6 class="mb-0">Hasil Penilaian</h6>
                    </div>
                    <div class="card-body px-4">
                        <div class="row mb-3 mt-2">
                            <div class="col-6">
                                <h4 class="mb-0"><strong>Nama:</strong> <?= htmlspecialchars($nama) ?></h4>
                            </div>
                            <div class="col-6 text-end">
                                <h4 class="mb-0"><strong>NIM:</strong> <?= htmlspecialchars($nim) ?></h4>
                            </div>
                        </div>
                        <div class="mb-1 text-muted"><strong>Nilai Kehadiran:</strong> <?= $kehadiran ?>%</div>
                        <div class="mb-1 text-muted"><strong>Nilai Tugas:</strong> <?= $tugas ?></div>
                        <div class="mb-1 text-muted"><strong>Nilai UTS:</strong> <?= $uts ?></div>
                        <div class="mb-1 text-muted"><strong>Nilai UAS:</strong> <?= $uas ?></div>
                        <div class="mt-4 mb-1"><strong>Nilai Akhir:</strong> <?= number_format($nilaiAkhir, 2) ?></div>
                        <div class="mb-1"><strong>Grade:</strong> <?= $grade ?></div>
                        <div class="mb-2"><strong>Status:</strong> <span class="fw-bold"><?= $status ?></span></div>
                    </div>
                    <div class="p-0 border-top">
                        <button class="btn btn-<?= $warnaBtn ?> w-100 rounded-0 py-2" onclick="window.location.href=window.location.href">
                            Selesai
                        </button>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>