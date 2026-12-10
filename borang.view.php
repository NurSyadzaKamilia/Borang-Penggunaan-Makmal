<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Borang Permohonan Makmal Komputer</title>

    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body>

<div class="container mt-4 mb-5">

    <!-- THREE BUTTONS -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="?view=session" class="btn btn-primary">
            Session
        </a>

        <a href="?view=cookies" class="btn btn-success">
            Cookies
        </a>

        <a href="?view=mysql" class="btn btn-dark">
            MySQL
        </a>

    </div>

    <!-- FORM TITLE -->
    <h3 class="text-center mb-4">
        BORANG PERMOHONAN PENGGUNAAN MAKMAL KOMPUTER
    </h3>

    <!-- SUCCESS MESSAGE -->
        <?= $success_message ?? ''?>

    <!-- APPLICATION FORM -->
    <form action="proses.php" method="POST">

        <!-- FULL NAME -->
        <div class="mb-3">

            <label class="form-label">
                Nama Penuh <span class="text-danger">*</span>
            </label>

            <input type="text"
            id="nama"
            name="nama"
            class="form-control"
            value="<?= e($data['nama']) ?>">
            <?=$error_nama?>
            
        </div>

        <!-- IC NUMBER -->
        <div class="mb-3">

            <label class="form-label">
                No. Kad Pengenalan
                <span class="text-danger">*</span>
            </label>

            <input type="text"
            id="no_kp"
            name="no_kp"
            class="form-control"
            value="<?= e($data['no_kp']) ?>">
            <?=$error_no_kp?>

        </div>

        <!-- EMAIL -->
        <div class="mb-3">

            <label class="form-label">
                E-mel <span class="text-danger">*</span>
            </label>

            <input type="text"
            id="email"
            name="email"
            class="form-control"
            value="<?= e($data['email']) ?>">
            <?=$error_email?>

        </div>

        <!-- MATRIC NUMBER -->
        <div class="mb-3">

            <label class="form-label">
                No. Matrik <span class="text-danger">*</span>
            </label>

            <input type="text"
            id="matrik"
            name="matrik"
            class="form-control"
            value="<?= e($data['matrik']) ?>">
            <?=$error_matrik?>

        </div>

        <!-- PROGRAM -->
        <div class="mb-3">

            <label class="form-label">
                Program <span class="text-danger">*</span>
            </label>

            <input type="text"
            id="program"
            name="program"
            class="form-control"
            value="<?= e($data['program']) ?>">
            <?=$error_program?>

        </div>

        <!-- LABORATORY -->
        <div class="mb-3">

            <label class="form-label">
                Nama Makmal <span class="text-danger">*</span>
            </label>

            <select name="makmal" class="form-select">

                <option value="">-- Pilih Makmal --</option>
                <?=$option_makmal_html?>
            
            </select>

                    <?= $error_makmal ?>

        </div>

        <!-- DATE -->
        <div class="mb-3">

            <label class="form-label">
                Tarikh Penggunaan
                <span class="text-danger">*</span>
            </label>

            <input type="date"
            id="tarikh"
            name="tarikh"
            class="form-control"
            value="<?= e($data['tarikh']) ?>">
            <?=$error_tarikh?>

         </div>

        <!-- TIME -->
        <div class="mb-3">

            <label class="form-label">
                Masa Penggunaan
                <span class="text-danger">*</span>
            </label>

            <input type="time"
            id="masa"
            name="masa"
            class="form-control"
            value="<?= e($data['masa']) ?>">
            <?= $error_masa ?>
        </div>

        <!-- PURPOSE -->
        <div class="mb-3">

            <label class="form-label">
                Tujuan Penggunaan
                <span class="text-danger">*</span>
            </label>

            <textarea name="tujuan"
            class="form-control"
            rows="3"><?= e($data['tujuan']) ?></textarea>
            <?= $error_tujuan ?>
        </div>

        <!-- NUMBER OF STUDENTS -->
        <div class="mb-3">

            <label class="form-label">
                Bilangan Pelajar
                <span class="text-danger">*</span>
            </label>

            <input type="number"
            id="bilangan"
            name="bilangan"
            class="form-control"
            value="<?= e($data['bilangan']) ?>">
            <?=$error_bilangan?>

        </div>

        <!-- SUBMIT BUTTON -->
        <div class="d-grid">

            <button type="submit" class="btn btn-primary">
                Submit
            </button>

        </div>

    </form>

</div>

</body>
</html>

