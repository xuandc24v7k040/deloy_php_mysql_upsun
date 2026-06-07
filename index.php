<?php

require_once 'db.php';

function e(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}

/*
|--------------------------------------------------------------------------
| CSRF
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] =
        bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];

/*
|--------------------------------------------------------------------------
| DELETE
|--------------------------------------------------------------------------
*/

if (
    isset($_GET['delete']) &&
    ctype_digit($_GET['delete'])
) {

    $stmt = $pdo->prepare(
        "DELETE FROM sinhvien WHERE id = ?"
    );

    $stmt->execute([
        (int)$_GET['delete']
    ]);

    $_SESSION['success'] =
        'Xóa sinh viên thành công';

    header('Location: index.php');
    exit;
}

/*
|--------------------------------------------------------------------------
| EDIT DATA
|--------------------------------------------------------------------------
*/

$editing = false;
$student = null;

if (
    isset($_GET['edit']) &&
    ctype_digit($_GET['edit'])
) {

    $editing = true;

    $stmt = $pdo->prepare(
        "SELECT * FROM sinhvien WHERE id = ?"
    );

    $stmt->execute([
        (int)$_GET['edit']
    ]);

    $student = $stmt->fetch();
}

/*
|--------------------------------------------------------------------------
| CREATE / UPDATE
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals(
            $_SESSION['csrf_token'],
            $_POST['csrf_token']
        )
    ) {

        die('CSRF token không hợp lệ');
    }

    $mssv = trim($_POST['mssv']);
    $ho_ten = trim($_POST['ho_ten']);
    $ngay_sinh = $_POST['ngay_sinh'];
    $khoa = trim($_POST['khoa']);
    $mon_hoc = trim($_POST['mon_hoc']);

    if (!empty($_POST['id'])) {

        $stmt = $pdo->prepare(
            "
            UPDATE sinhvien
            SET
                mssv = ?,
                ho_ten = ?,
                ngay_sinh = ?,
                khoa = ?,
                mon_hoc = ?
            WHERE id = ?
            "
        );

        $stmt->execute([
            $mssv,
            $ho_ten,
            $ngay_sinh,
            $khoa,
            $mon_hoc,
            (int)$_POST['id']
        ]);

        $_SESSION['success'] =
            'Cập nhật sinh viên thành công';
    } else {

        $stmt = $pdo->prepare(
            "
            INSERT INTO sinhvien
            (
                mssv,
                ho_ten,
                ngay_sinh,
                khoa,
                mon_hoc
            )
            VALUES
            (
                ?, ?, ?, ?, ?
            )
            "
        );

        $stmt->execute([
            $mssv,
            $ho_ten,
            $ngay_sinh,
            $khoa,
            $mon_hoc
        ]);

        $_SESSION['success'] =
            'Thêm sinh viên thành công';
    }

    header('Location: index.php');
    exit;
}

/*
|--------------------------------------------------------------------------
| LIST
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query(
    "
    SELECT *
    FROM sinhvien
    ORDER BY id DESC
    "
);

$students = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>
        Quản lý sinh viên
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="card shadow border-0">

            <div class="card-header bg-primary text-white">

                <h3 class="mb-0">
                    Quản lý sinh viên CT233
                </h3>

            </div>

            <div class="card-body">

                <?php if (isset($_SESSION['success'])): ?>

                    <div class="alert alert-success">

                        <?= e($_SESSION['success']) ?>

                    </div>

                    <?php unset($_SESSION['success']); ?>

                <?php endif; ?>

                <form method="POST">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= $csrfToken ?>">

                    <?php if ($editing): ?>

                        <input
                            type="hidden"
                            name="id"
                            value="<?= $student['id'] ?>">

                    <?php endif; ?>

                    <div class="row">

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                MSSV
                            </label>

                            <input
                                type="text"
                                name="mssv"
                                class="form-control"
                                required
                                value="<?= e($student['mssv'] ?? '') ?>">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Họ tên
                            </label>

                            <input
                                type="text"
                                name="ho_ten"
                                class="form-control"
                                required
                                value="<?= e($student['ho_ten'] ?? '') ?>">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Ngày sinh
                            </label>

                            <input
                                type="date"
                                name="ngay_sinh"
                                class="form-control"
                                required
                                value="<?= e($student['ngay_sinh'] ?? '') ?>">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Khoa
                            </label>

                            <input
                                type="text"
                                name="khoa"
                                class="form-control"
                                required
                                value="<?= e($student['khoa'] ?? '') ?>">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Môn học
                            </label>

                            <input
                                type="text"
                                name="mon_hoc"
                                class="form-control"
                                required
                                value="<?= e($student['mon_hoc'] ?? '') ?>">

                        </div>

                    </div>

                    <button
                        class="btn btn-primary"
                        type="submit">

                        <?= $editing ? 'Cập nhật' : 'Thêm sinh viên' ?>

                    </button>

                    <?php if ($editing): ?>

                        <a
                            href="index.php"
                            class="btn btn-secondary">

                            Hủy

                        </a>

                    <?php endif; ?>

                </form>

                <hr>

                <div class="table-responsive">

                    <table
                        class="table table-bordered table-hover align-middle">

                        <thead class="table-dark">

                            <tr>

                                <th>ID</th>
                                <th>MSSV</th>
                                <th>Họ tên</th>
                                <th>Ngày sinh</th>
                                <th>Khoa</th>
                                <th>Môn học</th>
                                <th width="180">
                                    Thao tác
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($students as $row): ?>

                                <tr>

                                    <td>
                                        <?= $row['id'] ?>
                                    </td>

                                    <td>
                                        <?= e($row['mssv']) ?>
                                    </td>

                                    <td>
                                        <?= e($row['ho_ten']) ?>
                                    </td>

                                    <td>
                                        <?= e($row['ngay_sinh']) ?>
                                    </td>

                                    <td>
                                        <?= e($row['khoa']) ?>
                                    </td>

                                    <td>
                                        <?= e($row['mon_hoc']) ?>
                                    </td>

                                    <td>

                                        <a
                                            href="?edit=<?= $row['id'] ?>"
                                            class="btn btn-warning btn-sm">

                                            Sửa

                                        </a>

                                        <a
                                            href="?delete=<?= $row['id'] ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="
                                            return confirm(
                                            'Bạn có chắc muốn xóa sinh viên này?'
                                            );
                                            ">

                                            Xóa

                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</body>

</html>