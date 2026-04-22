<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Stat cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon-box" style="background:#e8f5e9;">
                    <i class="bi bi-buildings text-success"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Tenants</div>
                    <div class="fs-4 fw-bold"><?= $stats['total'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon-box" style="background:#e3f2fd;">
                    <i class="bi bi-check-circle text-primary"></i>
                </div>
                <div>
                    <div class="text-muted small">Active</div>
                    <div class="fs-4 fw-bold"><?= $stats['active'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon-box" style="background:#fff3e0;">
                    <i class="bi bi-pause-circle text-warning"></i>
                </div>
                <div>
                    <div class="text-muted small">Inactive</div>
                    <div class="fs-4 fw-bold"><?= $stats['inactive'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon-box" style="background:#fce4ec;">
                    <i class="bi bi-server text-danger"></i>
                </div>
                <div>
                    <div class="text-muted small">Provisioned</div>
                    <div class="fs-4 fw-bold"><?= $stats['provisioned'] ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Tenants -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center py-3">
        <span><i class="bi bi-clock-history me-2 text-muted"></i>Recent Tenants</span>
        <a href="<?= base_url('tenants') ?>" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($recent)): ?>
            <div class="text-center text-muted py-5">
                <i class="bi bi-inbox fs-2 d-block mb-2"></i>No tenants yet.
                <a href="<?= base_url('tenants/create') ?>" class="d-block mt-2">Add your first tenant</a>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>School</th>
                        <th>Subdomain</th>
                        <th>Plan</th>
                        <th>Status</th>
                        <th>Provisioned</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($recent as $t): ?>
                    <tr>
                        <td class="fw-semibold"><?= htmlspecialchars($t->name) ?></td>
                        <td>
                            <a href="https://<?= htmlspecialchars($t->subdomain) ?>.dmic.org.in" target="_blank"
                               class="text-decoration-none small">
                                <?= htmlspecialchars($t->subdomain) ?>.dmic.org.in
                                <i class="bi bi-box-arrow-up-right ms-1"></i>
                            </a>
                        </td>
                        <td>
                            <span class="badge badge-plan-<?= $t->plan ?> rounded-pill text-capitalize">
                                <?= htmlspecialchars($t->plan) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($t->status === 'active'): ?>
                                <span class="badge bg-success-subtle text-success rounded-pill">Active</span>
                            <?php elseif ($t->status === 'suspended'): ?>
                                <span class="badge bg-danger-subtle text-danger rounded-pill">Suspended</span>
                            <?php else: ?>
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($t->provisioned): ?>
                                <i class="bi bi-check-circle-fill text-success"></i>
                            <?php else: ?>
                                <i class="bi bi-hourglass text-warning"></i>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted small"><?= date('d M Y', strtotime($t->created_at)) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
