<?php $pageTitle = 'Notifications'; ?>
<div class="page-header d-flex justify-content-between align-items-center">
<div><h1>Notifications</h1><?php if ($unreadCount > 0): ?><span class="badge bg-danger"><?= (int)$unreadCount ?> unread</span><?php endif; ?></div>
<?php if ($unreadCount > 0): ?><form action="<?= base_url('notifications/mark-all-read') ?>" method="POST"><?= csrf_field() ?><button class="btn btn-outline-primary btn-sm">Mark All Read</button></form><?php endif; ?>
</div>
<div class="card card-erp"><div class="list-group list-group-flush">
<?php foreach ($notifications as $n): ?>
<div class="list-group-item <?= empty($n['read_at']) ? 'bg-primary bg-opacity-10' : '' ?>">
<div class="d-flex justify-content-between align-items-start">
<div><h6 class="mb-1"><?= e($n['title']) ?></h6><p class="mb-1 small"><?= e($n['message']) ?></p><small class="text-muted"><?= format_date($n['created_at'], 'M d, Y H:i') ?></small></div>
<div class="btn-group btn-group-sm">
<?php if (!empty($n['link'])): ?><a href="<?= e($n['link']) ?>" class="btn btn-outline-primary">View</a><?php endif; ?>
<?php if (empty($n['read_at'])): ?><form action="<?= base_url('notifications/'.$n['id'].'/read') ?>" method="POST"><?= csrf_field() ?><button class="btn btn-outline-secondary">Mark Read</button></form><?php endif; ?>
</div></div></div>
<?php endforeach; ?>
<?php if (empty($notifications)): ?><div class="list-group-item text-muted text-center py-4">No notifications</div><?php endif; ?>
</div></div>