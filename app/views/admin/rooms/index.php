<?php
$adminTitle = 'Rooms';
$adminSub   = 'Manage all hotel rooms and suites';
require_once 'app/views/admin/layouts/admin_header.php';
?>

<div class="p-3">

  <?php if ($message): ?>
    <div class="alert alert-success alert-auto shadow-sm">
      <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($message) ?>
    </div>
  <?php endif; ?>

  <div class="data-card">
    <div class="data-card-header">
      <h5><i class="fas fa-bed me-2 text-gold"></i>All Rooms (<?= count($rooms) ?>)</h5>
      <a href="index.php?page=admin&action=rooms-create" class="btn btn-sm" style="background:var(--gold);color:var(--primary);font-size:.78rem;">
        <i class="fas fa-plus me-1"></i> Add New Room
      </a>
    </div>
    <?php if (!empty($rooms)): ?>
    <div class="table-responsive">
      <table class="table table-custom">
        <thead>
          <tr><th>Image</th><th>Name</th><th>Type</th><th>Price/Night</th><th>Capacity</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach($rooms as $room): ?>
          <tr>
            <td style="width:80px;">
              <img src="<?= htmlspecialchars($room['image'] ?: 'https://via.placeholder.com/80x60?text=Room') ?>"
                   alt="<?= htmlspecialchars($room['name']) ?>"
                   style="width:72px;height:52px;object-fit:cover;border-radius:4px;">
            </td>
            <td><strong><?= htmlspecialchars($room['name']) ?></strong></td>
            <td><span class="badge-pill" style="background:rgba(201,168,76,.15);color:#8a6900;"><?= $room['type'] ?></span></td>
            <td>$<?= number_format($room['price'], 2) ?></td>
            <td><i class="fas fa-users me-1 text-gold"></i><?= $room['capacity'] ?></td>
            <td><span class="badge-pill badge-<?= $room['status'] ?>"><?= ucfirst($room['status']) ?></span></td>
            <td>
              <div class="d-flex gap-1">
                <a href="index.php?page=admin&action=rooms-edit&id=<?=$room['id']?>"
                   class="btn btn-sm btn-outline-primary" title="Edit">
                  <i class="fas fa-edit"></i>
                </a>
                <a href="index.php?page=admin&action=rooms-delete&id=<?=$room['id']?>"
                   class="btn btn-sm btn-outline-danger" title="Delete"
                   data-confirm="Delete room '<?= htmlspecialchars($room['name']) ?>'? This cannot be undone.">
                  <i class="fas fa-trash"></i>
                </a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
      <div class="p-5 text-center text-muted">
        <i class="fas fa-bed fa-3x mb-3 d-block" style="color:var(--gold-lt);"></i>
        No rooms yet. <a href="index.php?page=admin&action=rooms-create">Add your first room.</a>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once 'app/views/admin/layouts/admin_footer.php'; ?>
