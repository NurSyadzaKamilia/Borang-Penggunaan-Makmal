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
    <?php if (isset($_GET['status']) &&
              $_GET['status'] == 'success') { ?>

        <div class="alert alert-success">
            Permohonan berjaya disimpan.
        </div>

    <?php } ?>

    <!-- APPLICATION FORM -->
    <form action="proses.php" method="POST">

        <!-- FULL NAME -->
        <div class="mb-3">

            <label class="form-label">
                Nama Penuh <span class="text-danger">*</span>
            </label>

            <input type="text"
            name="nama"
            class="form-control"
            value="<?= e($data['nama']) ?>">

            <?php if (isset($errors['nama'])) { ?>
                <div class="text-danger">
                    <?= e($errors['nama']) ?>
                </div>
            <?php } ?>

        </div>

        <!-- IC NUMBER -->
        <div class="mb-3">

            <label class="form-label">
                No. Kad Pengenalan
                <span class="text-danger">*</span>
            </label>

            <input type="text"
            name="no_kp"
            class="form-control"
            value="<?= e($data['no_kp']) ?>">

            <?php if (isset($errors['no_kp'])) { ?>
                <div class="text-danger">
                    <?= e($errors['no_kp']) ?>
                </div>
            <?php } ?>

        </div>

        <!-- EMAIL -->
        <div class="mb-3">

            <label class="form-label">
                E-mel <span class="text-danger">*</span>
            </label>

            <input type="text"
            name="email"
            class="form-control"
            value="<?= e($data['email']) ?>">

            <?php if (isset($errors['email'])) { ?>
                <div class="text-danger">
                    <?= e($errors['email']) ?>
                </div>
            <?php } ?>

        </div>

        <!-- MATRIC NUMBER -->
        <div class="mb-3">

            <label class="form-label">
                No. Matrik <span class="text-danger">*</span>
            </label>

            <input type="text"
            name="matrik"
            class="form-control"
            value="<?= e($data['matrik']) ?>">

            <?php if (isset($errors['matrik'])) { ?>
                <div class="text-danger">
                    <?= e($errors['matrik']) ?>
                </div>
            <?php } ?>

        </div>

        <!-- PROGRAM -->
        <div class="mb-3">

            <label class="form-label">
                Program <span class="text-danger">*</span>
            </label>

            <input type="text"
            name="program"
            class="form-control"
            value="<?= e($data['program']) ?>">

            <?php if (isset($errors['program'])) { ?>
                <div class="text-danger">
                    <?= e($errors['program']) ?>
                </div>
            <?php } ?>

        </div>

        <!-- LABORATORY -->
        <div class="mb-3">

            <label class="form-label">
                Nama Makmal <span class="text-danger">*</span>
            </label>

            <select name="makmal" class="form-select">

                <option value="">-- Pilih Makmal --</option>

                <?php
                $options = [
                    "Makmal Komputer 1",
                    "Makmal Komputer 2",
                    "Makmal Komputer 3"
                ];

                foreach ($options as $option) {
                ?>

                    <option value="<?= e($option) ?>"
                    <?= $data['makmal'] == $option
                        ? 'selected' : '' ?>>

                        <?= e($option) ?>

                    </option>

                <?php } ?>

            </select>

            <?php if (isset($errors['makmal'])) { ?>
                <div class="text-danger">
                    <?= e($errors['makmal']) ?>
                </div>
            <?php } ?>

        </div>

        <!-- DATE -->
        <div class="mb-3">

            <label class="form-label">
                Tarikh Penggunaan
                <span class="text-danger">*</span>
            </label>

            <input type="date"
            name="tarikh"
            class="form-control"
            value="<?= e($data['tarikh']) ?>">

            <?php if (isset($errors['tarikh'])) { ?>
                <div class="text-danger">
                    <?= e($errors['tarikh']) ?>
                </div>
            <?php } ?>

        </div>

        <!-- TIME -->
        <div class="mb-3">

            <label class="form-label">
                Masa Penggunaan
                <span class="text-danger">*</span>
            </label>

            <input type="time"
            name="masa"
            class="form-control"
            value="<?= e($data['masa']) ?>">

            <?php if (isset($errors['masa'])) { ?>
                <div class="text-danger">
                    <?= e($errors['masa']) ?>
                </div>
            <?php } ?>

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

            <?php if (isset($errors['tujuan'])) { ?>
                <div class="text-danger">
                    <?= e($errors['tujuan']) ?>
                </div>
            <?php } ?>

        </div>

        <!-- NUMBER OF STUDENTS -->
        <div class="mb-3">

            <label class="form-label">
                Bilangan Pelajar
                <span class="text-danger">*</span>
            </label>

            <input type="number"
            name="bilangan"
            class="form-control"
            value="<?= e($data['bilangan']) ?>">

            <?php if (isset($errors['bilangan'])) { ?>
                <div class="text-danger">
                    <?= e($errors['bilangan']) ?>
                </div>
            <?php } ?>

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