<?php
$isEdit     = ($formAction === 'edit');
$adminTitle = $isEdit ? 'Edit Room' : 'Add New Room';
$adminSub   = $isEdit ? 'Update room details' : 'Create a new room listing';
require_once 'app/views/admin/layouts/admin_header.php';
$d = $old ?: ($room ?? []);
?>

<div class="p-3">
  <div class="mb-3">
    <a href="index.php?page=admin&action=rooms" style="color:var(--gray);font-size:.88rem;">
      <i class="fas fa-arrow-left me-1"></i> Back to Rooms
    </a>
  </div>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger alert-auto">
      <i class="fas fa-exclamation-circle me-2"></i>Please fix the errors below.
    </div>
  <?php endif; ?>

  <div class="admin-form-card">
    <form action="index.php?page=admin&action=<?= $isEdit ? 'rooms-update' : 'rooms-store' ?>" method="post">
      <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= $room['id'] ?>">
      <?php endif; ?>

      <div class="row g-3">
        <div class="col-md-8">
          <label class="form-label">Room Name</label>
          <input type="text" name="name" class="form-control <?= !empty($errors['name']) ? 'is-invalid' : '' ?>"
                 placeholder="e.g. Ocean View Deluxe"
                 value="<?= htmlspecialchars($d['name'] ?? '') ?>" required>
          <?php if (!empty($errors['name'])): ?><div class="invalid-feedback"><?= $errors['name'] ?></div><?php endif; ?>
        </div>
        <div class="col-md-4">
          <label class="form-label">Room Type</label>
          <select name="type" class="form-select <?= !empty($errors['type']) ? 'is-invalid' : '' ?>" required>
            <?php foreach(['Standard','Deluxe','Suite','Presidential'] as $t): ?>
              <option value="<?=$t?>" <?= (($d['type']??'') === $t) ? 'selected' : '' ?>><?=$t?></option>
            <?php endforeach; ?>
          </select>
          <?php if (!empty($errors['type'])): ?><div class="invalid-feedback"><?= $errors['type'] ?></div><?php endif; ?>
        </div>
        <div class="col-md-4">
          <label class="form-label">Price per Night (USD)</label>
          <div class="input-group">
            <span class="input-group-text">$</span>
            <input type="number" name="price" class="form-control <?= !empty($errors['price']) ? 'is-invalid' : '' ?>"
                   step="0.01" min="1" placeholder="0.00"
                   value="<?= htmlspecialchars($d['price'] ?? '') ?>" required>
            <?php if (!empty($errors['price'])): ?><div class="invalid-feedback"><?= $errors['price'] ?></div><?php endif; ?>
          </div>
        </div>
        <div class="col-md-4">
          <label class="form-label">Max Capacity (guests)</label>
          <input type="number" name="capacity" class="form-control <?= !empty($errors['capacity']) ? 'is-invalid' : '' ?>"
                 min="1" max="20"
                 value="<?= htmlspecialchars($d['capacity'] ?? '2') ?>" required>
          <?php if (!empty($errors['capacity'])): ?><div class="invalid-feedback"><?= $errors['capacity'] ?></div><?php endif; ?>
        </div>
        <div class="col-md-4">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            <option value="available"   <?= (($d['status']??'available') === 'available')   ? 'selected' : '' ?>>Available</option>
            <option value="unavailable" <?= (($d['status']??'') === 'unavailable') ? 'selected' : '' ?>>Unavailable</option>
          </select>
        </div>
        <div class="col-12">
          <label class="form-label">Image URL</label>
          <input type="url" name="image" class="form-control" id="imageUrl"
                 placeholder="https://images.unsplash.com/..."
                 value="<?= htmlspecialchars($d['image'] ?? '') ?>"
                 oninput="document.getElementById('imgPreview').src=this.value||'https://via.placeholder.com/400x200?text=Preview'">
          <div class="mt-2">
            <img id="imgPreview"
                 src="<?= htmlspecialchars($d['image'] ?? 'https://via.placeholder.com/400x200?text=Preview') ?>"
                 alt="Preview" style="height:140px;object-fit:cover;border-radius:6px;border:1px solid #dee2e6;">
          </div>
        </div>
        <div class="col-12">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="4"
                    placeholder="Describe the room features, views, and amenities..."><?= htmlspecialchars($d['description'] ?? '') ?></textarea>
        </div>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn-gold px-4 py-2">
          <i class="fas fa-save me-2"></i><?= $isEdit ? 'Update Room' : 'Create Room' ?>
        </button>
        <a href="index.php?page=admin&action=rooms" class="btn btn-outline-secondary px-4">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php require_once 'app/views/admin/layouts/admin_footer.php'; ?>
