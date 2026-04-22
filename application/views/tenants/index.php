<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small"><?= count($tenants) ?> tenant(s) total</span>
    <a href="<?= base_url('tenants/create') ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Tenant
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($tenants)): ?>
            <div class="text-center text-muted py-5">
                <i class="bi bi-inbox fs-1 d-block mb-3 opacity-25"></i>
                <p class="mb-1">No tenants found.</p>
                <a href="<?= base_url('tenants/create') ?>" class="btn btn-primary btn-sm mt-2">
                    <i class="bi bi-plus-lg me-1"></i>Add First Tenant
                </a>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>School</th>
                        <th>Subdomain</th>
                        <th>Contact</th>
                        <th>Plan</th>
                        <th>Status</th>
                        <th>Server</th>
                        <th>Created</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($tenants as $i => $t): ?>
                    <tr>
                        <td class="text-muted small"><?= $t->id ?></td>
                        <td>
                            <div class="fw-semibold"><?= htmlspecialchars($t->name) ?></div>
                            <?php if ($t->contact_email): ?>
                                <div class="text-muted small"><?= htmlspecialchars($t->contact_email) ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="https://<?= htmlspecialchars($t->subdomain) ?>.dmic.org.in" target="_blank"
                               class="text-decoration-none small font-monospace">
                                <?= htmlspecialchars($t->subdomain) ?>.dmic.org.in
                                <i class="bi bi-box-arrow-up-right ms-1"></i>
                            </a>
                        </td>
                        <td class="small">
                            <?= htmlspecialchars($t->contact_name ?: '—') ?>
                            <?php if ($t->contact_phone): ?>
                                <div class="text-muted"><?= htmlspecialchars($t->contact_phone) ?></div>
                            <?php endif; ?>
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
                        <td class="text-center">
                            <?php if ($t->provisioned): ?>
                                <i class="bi bi-check-circle-fill text-success" title="Provisioned"></i>
                            <?php else: ?>
                                <a href="<?= base_url('tenants/provision/' . $t->id) ?>"
                                   class="btn btn-warning btn-sm py-0 px-2"
                                   onclick="return confirm('Provision server for <?= htmlspecialchars($t->subdomain) ?>?')">
                                    <i class="bi bi-gear me-1"></i>Provision
                                </a>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted small"><?= date('d M Y', strtotime($t->created_at)) ?></td>
                        <td class="text-end">
                            <div class="d-flex gap-1 justify-content-end">
                                <a href="<?= base_url('tenants/edit/' . $t->id) ?>"
                                   class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <?php echo form_open('tenants/toggle/' . $t->id, ['class' => 'd-inline']); ?>
                                    <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
                                    <button type="submit"
                                            class="btn btn-sm <?= $t->status === 'active' ? 'btn-outline-warning' : 'btn-outline-success' ?>"
                                            title="<?= $t->status === 'active' ? 'Disable' : 'Enable' ?>"
                                            onclick="return confirm('<?= $t->status === 'active' ? 'Disable' : 'Enable' ?> this tenant?')">
                                        <i class="bi bi-<?= $t->status === 'active' ? 'pause' : 'play' ?>-fill"></i>
                                    </button>
                                <?php echo form_close(); ?>

                                <?php echo form_open('tenants/delete/' . $t->id, ['class' => 'd-inline']); ?>
                                    <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"
                                            onclick="return confirm('PERMANENTLY delete tenant &quot;<?= htmlspecialchars($t->subdomain) ?>&quot; and all server resources?')">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                <?php echo form_close(); ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
