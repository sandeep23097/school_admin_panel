<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? htmlspecialchars($title) . ' — ' : '' ?>DMIC School ERP Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background: #f0f2f5; }
        .sidebar {
            width: 250px; min-width: 250px; min-height: 100vh;
            background: #1a2332; display: flex; flex-direction: column;
        }
        .sidebar .brand {
            color: #fff; font-weight: 700; font-size: 1rem;
            padding: 1.25rem 1.5rem; border-bottom: 1px solid #263145;
            letter-spacing: .02em;
        }
        .sidebar .brand span { color: #4e91fc; }
        .sidebar .nav-link {
            color: #8fa3bf; padding: .55rem 1.5rem;
            border-radius: 6px; margin: 2px 10px;
            font-size: .9rem; transition: .15s;
        }
        .sidebar .nav-link i { width: 20px; text-align: center; margin-right: 6px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: #263145; color: #fff;
        }
        .sidebar-footer { padding: 1rem 1.5rem; border-top: 1px solid #263145; margin-top: auto; }
        .top-bar {
            background: #fff; border-bottom: 1px solid #e2e8f0;
            padding: .8rem 1.5rem; display: flex; align-items: center;
            justify-content: space-between;
        }
        .main-content { padding: 1.5rem; }
        .card { border: none; box-shadow: 0 1px 3px rgba(0,0,0,.07); border-radius: 10px; }
        .card-header { background: #fff; border-bottom: 1px solid #f0f2f5; font-weight: 600; }
        .stat-card .icon-box {
            width: 52px; height: 52px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
        }
        .table > :not(caption) > * > * { padding: .75rem 1rem; }
        .badge-plan-basic    { background: #e8f5e9; color: #2e7d32; }
        .badge-plan-standard { background: #e3f2fd; color: #1565c0; }
        .badge-plan-premium  { background: #fce4ec; color: #ad1457; }
    </style>
</head>
<body>
<div class="d-flex">

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="brand"><i class="bi bi-mortarboard-fill me-2"></i>DMIC <span>ERP</span> Admin</div>
        <nav class="mt-3 flex-grow-1">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="<?= base_url('/') ?>"
                       class="nav-link <?= uri_string() === '' || uri_string() === 'dashboard' ? 'active' : '' ?>">
                        <i class="bi bi-speedometer2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('tenants') ?>"
                       class="nav-link <?= strpos(uri_string(), 'tenant') === 0 ? 'active' : '' ?>">
                        <i class="bi bi-buildings"></i>Tenants
                    </a>
                </li>
            </ul>
        </nav>
        <div class="sidebar-footer">
            <div class="text-secondary small mb-1">
                <i class="bi bi-person-circle me-1"></i>
                <?= htmlspecialchars($this->session->userdata('admin_username') ?: '') ?>
                <span class="badge bg-secondary ms-1 text-uppercase" style="font-size:.65rem;">
                    <?= htmlspecialchars($this->session->userdata('admin_role') ?: '') ?>
                </span>
            </div>
            <a href="<?= base_url('logout') ?>" class="text-danger small text-decoration-none">
                <i class="bi bi-box-arrow-left me-1"></i>Sign out
            </a>
        </div>
    </div>

    <!-- Main area -->
    <div class="flex-grow-1 d-flex flex-column" style="min-width:0;">
        <div class="top-bar">
            <h6 class="mb-0 fw-semibold"><?= isset($title) ? htmlspecialchars($title) : 'Dashboard' ?></h6>
            <small class="text-muted">admin.dmic.org.in</small>
        </div>

        <div class="main-content">
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show py-2">
                    <i class="bi bi-check-circle-fill me-2"></i><?= $this->session->flashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show py-2">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $this->session->flashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
