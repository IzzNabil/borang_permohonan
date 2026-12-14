
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Borang Permohonan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <div class="d-flex justify-content-end gap-2 mb-3">
        <a href="index.php?sumber=session" class="btn <?php echo aktif($sumber, 'session'); ?>">Session</a>
        <a href="index.php?sumber=cookies" class="btn <?php echo aktif($sumber, 'cookies'); ?>">Cookies</a>
        <a href="index.php?sumber=mysql" class="btn <?php echo aktif($sumber, 'mysql'); ?>">MySQL</a>
    </div>

    <?php if ($mesej_db != '') { ?>
        <div class="alert alert-danger"><?php echo h($mesej_db); ?></div>
    <?php } ?>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Borang Permohonan</h4>
        </div>

        <div class="card-body">

            <form action="proses.php" method="post" novalidate>

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Penuh <span class="text-danger">*</span></label>
                    <input type="text" class="form-control<?php echo salah('nama'); ?>" id="nama" name="nama" value="<?php echo h($data['nama']); ?>" required>
                    <?php mesej('nama'); ?>
                </div>

                <div class="mb-3">
                    <label for="no_matrik" class="form-label">No. Matrik <span class="text-danger">*</span></label>
                    <input type="text" class="form-control<?php echo salah('no_matrik'); ?>" id="no_matrik" name="no_matrik" value="<?php echo h($data['no_matrik']); ?>" required>
                    <?php mesej('no_matrik'); ?>
                </div>

                <div class="mb-3">
                    <label for="no_telefon" class="form-label">No. Telefon <span class="text-danger">*</span></label>
                    <input type="text" class="form-control<?php echo salah('no_telefon'); ?>" id="no_telefon" name="no_telefon" value="<?php echo h($data['no_telefon']); ?>" required>
                    <?php mesej('no_telefon'); ?>
                </div>

                <div class="mb-3">
                    <label for="emel" class="form-label">E-mel <span class="text-danger">*</span></label>
                    <input type="email" class="form-control<?php echo salah('emel'); ?>" id="emel" name="emel" value="<?php echo h($data['emel']); ?>" required>
                    <?php mesej('emel'); ?>
                </div>

                <div class="mb-3">
                    <label for="jantina" class="form-label">Jantina <span class="text-danger">*</span></label>
                    <select class="form-select<?php echo salah('jantina'); ?>" id="jantina" name="jantina" required>
                        <option value="">-- Pilih Jantina --</option>
                        <option value="Lelaki" <?php echo $data['jantina'] == 'Lelaki' ? 'selected' : ''; ?>>Lelaki</option>
                        <option value="Perempuan" <?php echo $data['jantina'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                    </select>
                    <?php mesej('jantina'); ?>
                </div>

                <button type="submit" class="btn btn-success">Submit</button>

            </form>

        </div>
    </div>

</div>

</body>
</html>
