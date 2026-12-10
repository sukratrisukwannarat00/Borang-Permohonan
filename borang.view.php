
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Cuti</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <!-- BUTTON SESSION, COOKIES, MYSQL -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?paparan=session"
           class="btn btn-primary">
            Session
        </a>

        <a href="index.php?paparan=cookies"
           class="btn btn-secondary">
            Cookies
        </a>

        <a href="index.php?paparan=mysql"
           class="btn btn-success">
            MySQL
        </a>

    </div>

    <!-- TAJUK BORANG -->
    <div class="card shadow-sm p-4">

        
<?php if ($paparan !== '' && !empty($data)): ?>

    <h2 class="text-center mb-4">
        Maklumat Permohonan Cuti
    </h2>

    <div class="mb-3">
        <label class="form-label">Nama Pemohon</label>
        <input type="text" class="form-control"
               value="<?= papar($data['nama']); ?>" readonly>
    </div>

    <div class="mb-3">
        <label class="form-label">Kelas</label>
        <input type="text" class="form-control"
               value="<?= papar($data['kelas']); ?>" readonly>
    </div>

    <div class="mb-3">
        <label class="form-label">Tarikh Cuti</label>
        <input type="text" class="form-control"
               value="<?= papar($data['tarikh_cuti']); ?>" readonly>
    </div>

    <div class="mb-3">
        <label class="form-label">Sebab Permohonan</label>
        <textarea class="form-control" rows="4" readonly><?= papar($data['sebab']); ?></textarea>
    </div>

    <a href="index.php" class="btn btn-primary">
        Kembali ke Borang
    </a>

<?php elseif ($paparan !== ''): ?>

    <div class="alert alert-warning">
        Tiada maklumat dijumpai.
    </div>

    <a href="index.php" class="btn btn-primary">
        Kembali ke Borang
    </a>

<?php else: ?>

    <h2 class="text-center mb-4">
        Borang Permohonan Cuti
    </h2>

    <form action="proses.php" method="POST">

        <div class="mb-3">
            <label class="form-label">Nama Pemohon</label>
            <input type="text" name="nama"
                   class="form-control"
                   placeholder="Masukkan nama pemohon"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kelas</label>
            <input type="text" name="kelas"
                   class="form-control"
                   placeholder="Contoh: DIT4C"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tarikh Cuti</label>
            <input type="date" name="tarikh_cuti"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Sebab Permohonan</label>
            <textarea name="sebab"
                      class="form-control"
                      rows="4"
                      placeholder="Nyatakan sebab permohonan"
                      required></textarea>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary">
                Submit
            </button>
        </div>

    </form>

<?php endif; ?>


    </div>

</div>

</body>
</html>
