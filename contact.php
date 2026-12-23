<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/validation.php';

$old = [
    'name'    => '',
    'email'   => '',
    'phone'   => '',
    'topic'   => 'feedback',
    'rating'  => '3',
    'message' => '',
    'agree'   => false,
];
$errors = [];
$submitted = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = normalize_contact($_POST);
    $errors = validate_contact($old);

    if (empty($errors)) {
        $submitted = $old;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<style>
  .contact-card {
    max-width: 760px;
    margin: 24px auto 40px;
    padding: 24px 28px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-top: 3px solid #b84a39;
  }
  .contact-card h1 { margin: 0 0 16px; font-size: 24px; color: #1f2937; }
  .form-group { margin-bottom: 14px; }
  .form-group label { display: block; font-weight: 600; margin-bottom: 6px; }
  .form-group input[type="text"],
  .form-group input[type="email"],
  .form-group input[type="number"],
  .form-group select,
  .form-group textarea {
    width: 100%;
    padding: 9px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 4px;
    box-sizing: border-box;
    font-family: inherit;
  }
  .field-error { color: #b91c1c; font-size: 13px; margin-top: 4px; display: block; }
  .alert-success { background: #ecfdf5; border-left: 4px solid #059669; padding: 14px; margin-bottom: 18px; }
  .alert-error { background: #fef2f2; border-left: 4px solid #dc2626; padding: 12px; margin-bottom: 18px; }
  .btn-submit {
    background: #b84a39;
    color: #fff;
    border: 0;
    padding: 10px 20px;
    font-weight: 600;
    cursor: pointer;
    border-radius: 4px;
  }
</style>

<main class="container">
  <section class="contact-card">
    <h1>Form liên hệ an toàn</h1>

    <?php if (!empty($errors)): ?>
      <div class="alert-error">Vui lòng kiểm tra lại các trường báo lỗi bên dưới.</div>
    <?php endif; ?>

    <?php if ($submitted !== null): ?>
      <div class="alert-success" aria-live="polite">
        <strong>Đã tiếp nhận thông tin (chưa lưu vào CSDL)</strong>
        <ul>
          <li><strong>Họ và tên:</strong> <?= e($submitted['name']) ?></li>
          <li><strong>Email:</strong> <?= e($submitted['email']) ?></li>
          <li><strong>Số điện thoại:</strong> <?= e($submitted['phone'] !== '' ? $submitted['phone'] : 'Không cung cấp') ?></li>
          <li><strong>Chủ đề:</strong> <?= e(CONTACT_TOPICS[$submitted['topic']] ?? $submitted['topic']) ?></li>
          <li><strong>Mức độ:</strong> <?= e($submitted['rating']) ?>/5</li>
          <li><strong>Nội dung:</strong><br><?= nl2br(e($submitted['message'])) ?></li>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="contact.php" novalidate>
      <div class="form-group">
        <label for="name">Họ và tên *</label>
        <input id="name" name="name" type="text" value="<?= e($old['name']) ?>"><?php if (!empty($errors['name'])): ?><span class="field-error"><?= e($errors['name']) ?></span><?php endif; ?>
      </div>

      <div class="form-group">
        <label for="email">Email *</label>
        <input id="email" name="email" type="email" value="<?= e($old['email']) ?>">
        <?php if (!empty($errors['email'])): ?><span class="field-error"><?= e($errors['email']) ?></span><?php endif; ?>
      </div>

      <div class="form-group">
        <label for="phone">Số điện thoại</label>
        <input id="phone" name="phone" type="text" value="<?= e($old['phone']) ?>">
        <?php if (!empty($errors['phone'])): ?><span class="field-error"><?= e($errors['phone']) ?></span><?php endif; ?>
      </div>

      <div class="form-group">
        <label for="topic">Chủ đề *</label>
        <select id="topic" name="topic">
          <?php foreach (CONTACT_TOPICS as $value => $label): ?>
            <option value="<?= e($value) ?>" <?= $old['topic'] === $value ? 'selected' : '' ?>>
              <?= e($label) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <?php if (!empty($errors['topic'])): ?><span class="field-error"><?= e($errors['topic']) ?></span><?php endif; ?>
      </div>

      <div class="form-group">
        <label for="rating">Mức độ ưu tiên / đánh giá (1–5) *</label>
        <input id="rating" name="rating" type="number" min="1" max="5" value="<?= e($old['rating']) ?>">
        <?php if (!empty($errors['rating'])): ?><span class="field-error"><?= e($errors['rating']) ?></span><?php endif; ?>
      </div>

      <div class="form-group">
        <label for="message">Nội dung *</label>
        <textarea id="message" name="message" rows="5"><?= e($old['message']) ?></textarea>
        <?php if (!empty($errors['message'])): ?><span class="field-error"><?= e($errors['message']) ?></span><?php endif; ?>
      </div>

      <div class="form-group">
        <label>
          <input type="checkbox" name="agree" value="1" <?= $old['agree'] ? 'checked' : '' ?>>
          Tôi đồng ý với điều khoản xử lý thông tin liên hệ *
        </label>
        <?php if (!empty($errors['agree'])): ?><span class="field-error"><?= e($errors['agree']) ?></span><?php endif; ?>
      </div>

      <button type="submit" class="btn-submit">Gửi liên hệ</button>
    </form>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>