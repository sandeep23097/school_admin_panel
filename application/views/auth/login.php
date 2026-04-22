<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — DMIC School ERP Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #1a2332 0%, #263145 100%);
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
        }
        .login-card {
            width: 100%; max-width: 420px;
            border: none; border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,.35);
        }
        .login-card .card-body { padding: 2.5rem; }
        .brand-icon {
            width: 60px; height: 60px; background: #1a2332;
            border-radius: 14px; display: flex; align-items: center;
            justify-content: center; font-size: 1.8rem; color: #4e91fc;
            margin: 0 auto 1.25rem;
        }
        .form-control:focus { border-color: #4e91fc; box-shadow: 0 0 0 .2rem rgba(78,145,252,.25); }
        .btn-primary { background: #4e91fc; border-color: #4e91fc; }
        .btn-primary:hover { background: #3a7de8; border-color: #3a7de8; }
    </style>
</head>
<body>
<div class="login-card card">
    <div class="card-body">
        <div class="text-center mb-4">
            <div class="brand-icon"><i class="bi bi-mortarboard-fill"></i></div>
            <h5 class="fw-bold mb-0">DMIC School ERP</h5>
            <p class="text-muted small">Admin Panel — dmic.org.in</p>
        </div>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger py-2 small">
                <i class="bi bi-exclamation-triangle me-1"></i>
                <?= $this->session->flashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php echo form_open('login', ['class' => 'needs-validation', 'novalidate' => '']); ?>
            <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username"
                           value="<?= set_value('username') ?>"
                           class="form-control <?= form_error('username') ? 'is-invalid' : '' ?>"
                           placeholder="admin" required autofocus>
                    <?php if (form_error('username')): ?>
                        <div class="invalid-feedback"><?= form_error('username') ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password"
                           class="form-control <?= form_error('password') ? 'is-invalid' : '' ?>"
                           placeholder="••••••••" required>
                    <?php if (form_error('password')): ?>
                        <div class="invalid-feedback"><?= form_error('password') ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
            </button>
        <?php echo form_close(); ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
