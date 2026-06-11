<?php $pageTitle = 'My Profile'; ?>
<div class="page-header"><h1>My Profile</h1></div>
<div class="row g-3">
<div class="col-lg-6"><div class="card card-erp"><div class="card-header bg-transparent"><h6 class="mb-0">Profile Information</h6></div><div class="card-body">
<form action="<?= base_url('profile') ?>" method="POST" enctype="multipart/form-data"><?= csrf_field() ?>
<div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" value="<?= e(old('name',$user['name'])) ?>" required></div>
<div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" value="<?= e($user['email']) ?>" disabled></div>
<div class="mb-3"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?= e(old('phone',$user['phone']??'')) ?>"></div>
<div class="mb-3"><label class="form-label">Role</label><input type="text" class="form-control" value="<?= e($user['role_name']??'-') ?>" disabled></div>
<div class="mb-3"><label class="form-label">Avatar</label><input type="file" name="avatar" class="form-control" accept="image/*"></div>
<button type="submit" class="btn btn-primary">Update Profile</button></form></div></div></div>
<div class="col-lg-6"><div class="card card-erp"><div class="card-header bg-transparent"><h6 class="mb-0">Change Password</h6></div><div class="card-body">
<form action="<?= base_url('profile/change-password') ?>" method="POST"><?= csrf_field() ?>
<div class="mb-3"><label class="form-label">Current Password</label><input type="password" name="current_password" class="form-control" required></div>
<div class="mb-3"><label class="form-label">New Password</label><input type="password" name="password" class="form-control" required minlength="8"></div>
<div class="mb-3"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
<button type="submit" class="btn btn-warning">Change Password</button></form></div></div></div>
</div>