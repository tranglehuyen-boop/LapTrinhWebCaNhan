<?php
$hoten = "";
$email = "";
$chude = "";
$noidung = "";

$loi = [];
$thanhcong = false;
$anhDaLuu = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $hoten = trim($_POST["hoten"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $chude = $_POST["chude"] ?? "";
    $noidung = trim($_POST["noidung"] ?? "");

    // Kiểm tra họ tên
    if ($hoten == "") {
        $loi[] = "Vui lòng nhập họ tên!";
    }

    // Kiểm tra nội dung
    if ($noidung == "") {
        $loi[] = "Vui lòng nhập nội dung liên hệ!";
    }

    // Kiểm tra email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $loi[] = "Email không đúng định dạng!";
    }

    // Kiểm tra ảnh đại diện
    if (!isset($_FILES["anh"]) ||
        $_FILES["anh"]["error"] != UPLOAD_ERR_OK) {

        $loi[] = "Vui lòng chọn ảnh đại diện!";
    } else {

        $file = $_FILES["anh"];

        // Kiểm tra dung lượng tối đa 2MB
        if ($file["size"] > 2 * 1024 * 1024) {
            $loi[] = "Ảnh không được vượt quá 2MB!";
        }

        // Kiểm tra định dạng ảnh
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file["tmp_name"]);

        $dinhDangAnh = [
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/gif" => "gif",
            "image/webp" => "webp"
        ];

        if (!isset($dinhDangAnh[$mime])) {
            $loi[] = "File tải lên phải là ảnh JPG, PNG, GIF hoặc WEBP!";
        }
    }

    // Nếu không có lỗi
    if (empty($loi)) {

        $duoi = $dinhDangAnh[$mime];

        $tenAnh = uniqid("avatar_", true) . "." . $duoi;

        $duongDan = "uploads/" . $tenAnh;

        if (move_uploaded_file($file["tmp_name"], $duongDan)) {

            $anhDaLuu = $duongDan;
            $thanhcong = true;

        } else {
            $loi[] = "Không thể lưu ảnh!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Form liên hệ</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <div class="form-box">

        <h1>Liên hệ</h1>

        <p class="subtitle">
            Vui lòng nhập đầy đủ thông tin bên dưới.
        </p>

        <?php if (!empty($loi)): ?>

            <div class="error">
                <?php foreach ($loi as $thongBao): ?>
                    <p><?= htmlspecialchars($thongBao) ?></p>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>

        <?php if ($thanhcong): ?>

            <div class="success">
                Gửi liên hệ thành công!
            </div>

            <div class="result">
                <p><strong>Họ tên:</strong>
                    <?= htmlspecialchars($hoten) ?></p>

                <p><strong>Email:</strong>
                <?= htmlspecialchars($email) ?></p>

                <p><strong>Chủ đề:</strong>
                    <?= htmlspecialchars($chude) ?></p>

                <p><strong>Nội dung:</strong>
                    <?= nl2br(htmlspecialchars($noidung)) ?></p>

                <p><strong>Ảnh đại diện:</strong></p>

                <img src="<?= htmlspecialchars($anhDaLuu) ?>"
                     width="120">

            </div>

        <?php endif; ?>

        <form method="POST"
              enctype="multipart/form-data">

            <label>Họ tên</label>

            <input type="text"
                   name="hoten"
                   placeholder="Nhập họ tên"
                   value="<?= htmlspecialchars($hoten) ?>">

            <label>Email</label>

            <input type="text"
                   name="email"
                   placeholder="Nhập email"
                   value="<?= htmlspecialchars($email) ?>">

            <label>Chủ đề</label>

            <select name="chude">

                <option value="Hỗ trợ kỹ thuật"
                    <?= $chude == "Hỗ trợ kỹ thuật" ? "selected" : "" ?>>
                    Hỗ trợ kỹ thuật
                </option>

                <option value="Góp ý"
                    <?= $chude == "Góp ý" ? "selected" : "" ?>>
                    Góp ý
                </option>

                <option value="Tư vấn"
                    <?= $chude == "Tư vấn" ? "selected" : "" ?>>
                    Tư vấn
                </option>

            </select>

            <label>Nội dung</label>

            <textarea name="noidung"
                      placeholder="Nhập nội dung liên hệ..."><?= htmlspecialchars($noidung) ?></textarea>

            <label>Ảnh đại diện</label>

            <input type="file"
                   name="anh"
                   accept="image/*">

            <button type="submit">
                Gửi liên hệ
            </button>

        </form>

    </div>

</div>

</body>
</html>