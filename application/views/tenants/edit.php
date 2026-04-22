<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="d-flex align-items-center gap-2 mb-3">
            <a href="<?= base_url('tenants') ?>" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i>
            </a>
            <span class="text-muted small">Tenants / Edit — <?= htmlspecialchars($tenant->subdomain) ?></span>
        </div>

        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-pencil-square me-2 text-muted"></i>Edit Tenant</span>
                <a href="https://<?= htmlspecialchars($tenant->subdomain) ?>.dmic.org.in" target="_blank"
                   class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-box-arrow-up-right me-1"></i>Visit Site
                </a>
            </div>
            <div class="card-body p-4">

                <!-- Read-only info -->
                <div class="row g-3 mb-4 p-3 rounded" style="background:#f8f9fa;">
                    <div class="col-md-4">
                        <div class="text-muted small">Subdomain</div>
                        <div class="fw-semibold font-monospace small"><?= htmlspecialchars($tenant->subdomain) ?>.dmic.org.in</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">Database</div>
                        <div class="fw-semibold font-monospace small"><?= htmlspecialchars($tenant->db_name) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">Server Status</div>
                        <div>
                            <?php if ($tenant->provisioned): ?>
                                <span class="badge bg-success-subtle text-success">Provisioned</span>
                            <?php else: ?>
                                <span class="badge bg-warning-subtle text-warning">Not Provisioned</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php echo form_open('tenants/edit/' . $tenant->id); ?>
                    <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>

                    <h6 class="text-muted fw-semibold mb-3 text-uppercase small">School Information</h6>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">School Name <span class="text-danger">*</span></label>
                        <input type="text" name="name"
                               value="<?= set_value('name', $tenant->name) ?>"
                               class="form-control <?= form_error('name') ? 'is-invalid' : '' ?>"
                               placeholder="School name">
                        <div class="invalid-feedback"><?= form_error('name') ?></div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Plan <span class="text-danger">*</span></label>
                        <select name="plan" class="form-select <?= form_error('plan') ? 'is-invalid' : '' ?>">
                            <option value="basic"    <?= set_select('plan', 'basic',    $tenant->plan === 'basic') ?>>Basic</option>
                            <option value="standard" <?= set_select('plan', 'standard', $tenant->plan === 'standard') ?>>Standard</option>
                            <option value="premium"  <?= set_select('plan', 'premium',  $tenant->plan === 'premium') ?>>Premium</option>
                        </select>
                        <div class="invalid-feedback"><?= form_error('plan') ?></div>
                    </div>

                    <hr class="my-4">
                    <h6 class="text-muted fw-semibold mb-3 text-uppercase small">Contact Details</h6>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Contact Name</label>
                            <input type="text" name="contact_name"
                                   value="<?= set_value('contact_name', $tenant->contact_name) ?>"
                                   class="form-control <?= form_error('contact_name') ? 'is-invalid' : '' ?>"
                                   placeholder="Principal / Admin name">
                            <div class="invalid-feedback"><?= form_error('contact_name') ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Contact Phone</label>
                            <input type="text" name="contact_phone"
                                   value="<?= set_value('contact_phone', $tenant->contact_phone) ?>"
                                   class="form-control <?= form_error('contact_phone') ? 'is-invalid' : '' ?>"
                                   placeholder="+91 98765 43210">
                            <div class="invalid-feedback"><?= form_error('contact_phone') ?></div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Contact Email</label>
                        <input type="email" name="contact_email"
                               value="<?= set_value('contact_email', $tenant->contact_email) ?>"
                               class="form-control <?= form_error('contact_email') ? 'is-invalid' : '' ?>"
                               placeholder="principal@school.edu.in">
                        <div class="invalid-feedback"><?= form_error('contact_email') ?></div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" rows="3"
                                  class="form-control <?= form_error('notes') ? 'is-invalid' : '' ?>"><?= set_value('notes', $tenant->notes) ?></textarea>
                        <div class="invalid-feedback"><?= form_error('notes') ?></div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-floppy me-1"></i>Save Changes
                        </button>
                        <a href="<?= base_url('tenants') ?>" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                <?php echo form_close(); ?>
            </div>
        </div>

    </div>
</div>
