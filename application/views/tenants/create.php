<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="d-flex align-items-center gap-2 mb-3">
            <a href="<?= base_url('tenants') ?>" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i>
            </a>
            <span class="text-muted small">Tenants / Add New</span>
        </div>

        <div class="card">
            <div class="card-header py-3">
                <i class="bi bi-building-add me-2 text-muted"></i>Add New School Tenant
            </div>
            <div class="card-body p-4">
                <?php echo form_open('tenants/create'); ?>
                    <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>

                    <h6 class="text-muted fw-semibold mb-3 text-uppercase small ls-1">School Information</h6>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">School Name <span class="text-danger">*</span></label>
                        <input type="text" name="name"
                               value="<?= set_value('name') ?>"
                               class="form-control <?= form_error('name') ? 'is-invalid' : '' ?>"
                               placeholder="e.g. Delhi Model International College">
                        <div class="invalid-feedback"><?= form_error('name') ?></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Subdomain <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" name="subdomain"
                                   value="<?= set_value('subdomain') ?>"
                                   class="form-control font-monospace <?= form_error('subdomain') ? 'is-invalid' : '' ?>"
                                   placeholder="schoolname"
                                   pattern="[a-z0-9-]+" minlength="3" maxlength="50">
                            <span class="input-group-text text-muted">.dmic.org.in</span>
                            <div class="invalid-feedback"><?= form_error('subdomain') ?></div>
                        </div>
                        <div class="form-text">Lowercase letters, numbers, hyphens only. 3–50 characters.</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Plan <span class="text-danger">*</span></label>
                        <select name="plan" class="form-select <?= form_error('plan') ? 'is-invalid' : '' ?>">
                            <option value="">— Select Plan —</option>
                            <option value="basic"    <?= set_select('plan', 'basic') ?>>Basic</option>
                            <option value="standard" <?= set_select('plan', 'standard') ?>>Standard</option>
                            <option value="premium"  <?= set_select('plan', 'premium') ?>>Premium</option>
                        </select>
                        <div class="invalid-feedback"><?= form_error('plan') ?></div>
                    </div>

                    <hr class="my-4">
                    <h6 class="text-muted fw-semibold mb-3 text-uppercase small">Contact Details</h6>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Contact Name</label>
                            <input type="text" name="contact_name"
                                   value="<?= set_value('contact_name') ?>"
                                   class="form-control <?= form_error('contact_name') ? 'is-invalid' : '' ?>"
                                   placeholder="Principal / Admin name">
                            <div class="invalid-feedback"><?= form_error('contact_name') ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Contact Phone</label>
                            <input type="text" name="contact_phone"
                                   value="<?= set_value('contact_phone') ?>"
                                   class="form-control <?= form_error('contact_phone') ? 'is-invalid' : '' ?>"
                                   placeholder="+91 98765 43210">
                            <div class="invalid-feedback"><?= form_error('contact_phone') ?></div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Contact Email</label>
                        <input type="email" name="contact_email"
                               value="<?= set_value('contact_email') ?>"
                               class="form-control <?= form_error('contact_email') ? 'is-invalid' : '' ?>"
                               placeholder="principal@school.edu.in">
                        <div class="invalid-feedback"><?= form_error('contact_email') ?></div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" rows="3"
                                  class="form-control <?= form_error('notes') ? 'is-invalid' : '' ?>"
                                  placeholder="Optional internal notes..."><?= set_value('notes') ?></textarea>
                        <div class="invalid-feedback"><?= form_error('notes') ?></div>
                    </div>

                    <div class="alert alert-info py-2 small">
                        <i class="bi bi-info-circle me-1"></i>
                        After saving, click <strong>Provision</strong> on the tenant list to complete server setup
                        (directory, database, FPM pool, Nginx).
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-floppy me-1"></i>Save Tenant
                        </button>
                        <a href="<?= base_url('tenants') ?>" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                <?php echo form_close(); ?>
            </div>
        </div>

    </div>
</div>
