<?php
// 1. Tạo mảng gồm 5 sinh viên với name, class, a11 (30%), a12 (30%), a2 (40%)
$students = [
    ['name' => 'Nguyễn Văn An', 'class' => 'CNTT1', 'a11' => 8.5, 'a12' => 8.0, 'a2' => 9.0],
    ['name' => 'Trần Thị Bình', 'class' => 'CNTT1', 'a11' => 7.0, 'a12' => 6.5, 'a2' => 7.0],
    ['name' => 'Lê Hoàng Cường', 'class' => 'CNTT2', 'a11' => 5.0, 'a12' => 5.5, 'a2' => 5.0],
    ['name' => 'Phạm Minh Dung', 'class' => 'CNTT2', 'a11' => 4.0, 'a12' => 4.5, 'a2' => 4.0],
    ['name' => 'Hoàng Thu Hà', 'class' => 'CNTT3', 'a11' => 9.0, 'a12' => 8.5, 'a2' => 8.0]
];

// 2. Hàm tính điểm tổng kết học phần
function tinhDiemTongKet($a11, $a12, $a2) {
    return ($a11 * 0.3) + ($a12 * 0.3) + ($a2 * 0.4);
}

// 3. Hàm phân loại kết quả của sinh viên
function phanLoaiSinhVien($diemTK) {
    if ($diemTK >= 8) {
        return 'Giỏi';
    } elseif ($diemTK >= 6.5) {
        return 'Khá';
    } elseif ($diemTK >= 5) {
        return 'Trung bình';
    } else {
        return 'Yếu / Không đạt';
    }
}

// Xử lý Form nhập liệu & Validate (Yêu cầu 2)
$errors = [];
$newStudentResult = null;
$name = $class = $a11 = $a12 = $a2 = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $class = trim($_POST['class'] ?? '');
    $a11 = $_POST['a11'] ?? '';
    $a12 = $_POST['a12'] ?? '';
    $a2 = $_POST['a2'] ?? '';

    // Validate dữ liệu nhập vào
    if (empty($name)) {
        $errors[] = 'Vui lòng nhập họ và tên sinh viên.';
    }
    if (empty($class)) {
        $errors[] = 'Vui lòng nhập tên lớp.';
    }
    if ($a11 === '' || !is_numeric($a11) || $a11 < 0 || $a11 > 10) {
        $errors[] = 'Điểm A11 phải là số từ 0 đến 10.';
    }
    if ($a12 === '' || !is_numeric($a12) || $a12 < 0 || $a12 > 10) {
        $errors[] = 'Điểm A12 phải là số từ 0 đến 10.';
    }
    if ($a2 === '' || !is_numeric($a2) || $a2 < 0 || $a2 > 10) {
        $errors[] = 'Điểm A2 phải là số từ 0 đến 10.';
    }

    // Nếu không có lỗi thì tính toán kết quả
    if (empty($errors)) {
        $diemTK = tinhDiemTongKet((float)$a11, (float)$a12, (float)$a2);
        $xepLoai = phanLoaiSinhVien($diemTK);
        $newStudentResult = [
            'name' => $name,
            'diemTK' => $diemTK,
            'xepLoai' => $xepLoai
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý điểm sinh viên</title>
    <style>
        body { font-family: Arial, sans-serif; width: 80%; margin: 20px auto; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #333; padding: 10px; text-align: center; }
        th { background-color: #2196F3; color: white; }
        .form-box { border: 1px solid #ccc; padding: 20px; width: 50%; background: #f9f9f9; }
        .form-group { margin-bottom: 12px; }.form-group label { display: inline-block; width: 140px; font-weight: bold; }
        .form-group input { padding: 6px; width: 220px; }
        .error { color: red; margin-bottom: 10px; }
        .result-box { background: #e8f5e9; border: 1px solid #4CAF50; padding: 15px; margin-top: 15px; }
    </style>
</head>
<body>

    <!-- YÊU CẦU 1: IN THÔNG TIN 5 SINH VIÊN -->
    <h2>1. Bảng điểm 5 sinh viên</h2>
    <table>
        <thead>
            <tr>
                <th>Họ và tên</th>
                <th>Lớp</th>
                <th>Điểm A11 (30%)</th>
                <th>Điểm A12 (30%)</th>
                <th>Điểm A2 (40%)</th>
                <th>Điểm tổng kết</th>
                <th>Phân loại</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $sv): ?>
                <?php 
                    $tongKet = tinhDiemTongKet($sv['a11'], $sv['a12'], $sv['a2']);
                    $phanLoai = phanLoaiSinhVien($tongKet);
                ?>
                <tr>
                    <td><?= htmlspecialchars($sv['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($sv['class'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= $sv['a11'] ?></td>
                    <td><?= $sv['a12'] ?></td>
                    <td><?= $sv['a2'] ?></td>
                    <td><strong><?= number_format($tongKet, 2) ?></strong></td>
                    <td><?= $phanLoai ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- YÊU CẦU 2: FORM NHẬP THÔNG TIN SINH VIÊN -->
    <h2>2. Nhập thông tin sinh viên mới</h2>
    <div class="form-box">
        <?php if (!empty($errors)): ?>
            <div class="error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= $err ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Họ và tên:</label>
                <input type="text" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="form-group">
                <label>Lớp:</label>
                <input type="text" name="class" value="<?= htmlspecialchars($class, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="form-group">
                <label>Điểm A11 (30%):</label>
                <input type="text" name="a11" value="<?= htmlspecialchars($a11, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="form-group">
                <label>Điểm A12 (30%):</label>
                <input type="text" name="a12" value="<?= htmlspecialchars($a12, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="form-group">
                <label>Điểm A2 (40%):</label><input type="text" name="a2" value="<?= htmlspecialchars($a2, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <button type="submit" style="padding: 8px 16px; cursor: pointer;">Tính kết quả</button>
        </form>

        <?php if ($newStudentResult): ?>
            <div class="result-box">
                <h3>Kết quả sinh viên vừa nhập:</h3>
                <p><strong>Họ và tên:</strong> <?= htmlspecialchars($newStudentResult['name'], ENT_QUOTES, 'UTF-8') ?></p>
                <p><strong>Điểm tổng kết:</strong> <?= number_format($newStudentResult['diemTK'], 2) ?></p>
                <p><strong>Phân loại:</strong> <?= $newStudentResult['xepLoai'] ?></p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>