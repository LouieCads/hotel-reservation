<?php
$adminTitle = 'Contact Messages';
$adminSub   = 'Guest inquiries and messages';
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
      <h5><i class="fas fa-envelope me-2 text-gold"></i>All Messages (<?= count($contacts) ?>)</h5>
    </div>
    <?php if (!empty($contacts)): ?>
    <div class="table-responsive">
      <table class="table table-custom">
        <thead>
          <tr><th>#</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php foreach($contacts as $c): ?>
          <tr>
            <td><?= $c['id'] ?></td>
            <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
            <td>
              <a href="mailto:<?= htmlspecialchars($c['email']) ?>" style="color:var(--gold);">
                <?= htmlspecialchars($c['email']) ?>
              </a>
            </td>
            <td><?= htmlspecialchars($c['subject']) ?></td>
            <td style="max-width:250px;">
              <span title="<?= htmlspecialchars($c['message']) ?>" style="font-size:.85rem;">
                <?= htmlspecialchars(mb_substr($c['message'], 0, 80)) ?><?= mb_strlen($c['message'])>80 ? '…' : '' ?>
              </span>
            </td>
            <td style="white-space:nowrap;font-size:.82rem;"><?= date('d M Y', strtotime($c['created_at'])) ?></td>
            <td>
              <a href="index.php?page=admin&action=contacts-delete&id=<?=$c['id']?>"
                 class="btn btn-sm btn-outline-danger" title="Delete"
                 data-confirm="Delete this message from <?= htmlspecialchars($c['name']) ?>?">
                <i class="fas fa-trash"></i>
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
      <div class="p-5 text-center text-muted">
        <i class="fas fa-inbox fa-3x mb-3 d-block" style="color:var(--gold-lt);"></i>
        No messages yet.
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once 'app/views/admin/layouts/admin_footer.php'; ?>
