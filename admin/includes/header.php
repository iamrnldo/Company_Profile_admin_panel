<?php
// admin/includes/header.php
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin Panel' ?> - Company Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.quilljs.com/1.3.6/quill.snow.css">
    <style>
    /* ============================================================
       ROOT
    ============================================================ */
    :root {
        --primary: #0a2342;
        --secondary: #1a4a7a;
        --accent: #e8a020;
        --sidebar-w: 260px;
        --topbar-h: 60px;
        --light: #f4f7fb;
        --white: #ffffff;
        --gray: #6b7280;
        --border: #e5e9f0;
        --shadow-sm: 0 2px 8px rgba(10, 35, 66, .08);
        --shadow: 0 8px 24px rgba(10, 35, 66, .12);
        --radius: 12px;
        --radius-sm: 8px;
        --transition: all .25s ease;
    }

    *,
    *::before,
    *::after {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Segoe UI', system-ui, sans-serif;
        background: var(--light);
        color: #1a202c;
        font-size: .9rem;
    }

    a {
        text-decoration: none !important;
    }

    /* ============================================================
       SIDEBAR
    ============================================================ */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        width: var(--sidebar-w);
        background: linear-gradient(180deg, #0a2342 0%, #0d1f3c 100%);
        z-index: 1050;
        display: flex;
        flex-direction: column;
        transition: transform .3s cubic-bezier(.4, 0, .2, 1);
        overflow: hidden;
    }

    /* Sidebar Header */
    .sidebar-header {
        padding: 18px 20px;
        border-bottom: 1px solid rgba(255, 255, 255, .07);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
    }

    .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .sidebar-brand-icon {
        width: 38px;
        height: 38px;
        background: linear-gradient(135deg, #e8a020, #f0c040);
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        font-size: 1rem;
        font-weight: 900;
        flex-shrink: 0;
    }

    .sidebar-brand-name {
        color: #fff;
        font-weight: 700;
        font-size: .88rem;
        line-height: 1.2;
    }

    .sidebar-brand-sub {
        color: rgba(255, 255, 255, .4);
        font-size: .65rem;
        letter-spacing: .5px;
    }

    .sidebar-close {
        display: none;
        background: rgba(255, 255, 255, .08);
        border: none;
        color: rgba(255, 255, 255, .6);
        width: 30px;
        height: 30px;
        border-radius: 7px;
        cursor: pointer;
        align-items: center;
        justify-content: center;
        font-size: .9rem;
        transition: var(--transition);
        flex-shrink: 0;
    }

    .sidebar-close:hover {
        background: rgba(255, 255, 255, .15);
        color: #fff;
    }

    /* Sidebar Nav */
    .sidebar-nav {
        flex: 1;
        overflow-y: auto;
        padding: 12px 0;
        scrollbar-width: thin;
        scrollbar-color: rgba(255, 255, 255, .1) transparent;
    }

    .sidebar-nav::-webkit-scrollbar {
        width: 4px;
    }

    .sidebar-nav::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, .1);
        border-radius: 4px;
    }

    .nav-section-label {
        color: rgba(255, 255, 255, .3);
        font-size: .62rem;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        padding: 14px 20px 6px;
        display: block;
    }

    .nav-item {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 10px 20px;
        color: rgba(255, 255, 255, .68);
        font-size: .855rem;
        font-weight: 500;
        transition: var(--transition);
        cursor: pointer;
        position: relative;
        border-left: 3px solid transparent;
        text-decoration: none !important;
    }

    .nav-item i {
        width: 18px;
        text-align: center;
        font-size: .9rem;
        flex-shrink: 0;
    }

    .nav-item:hover {
        background: rgba(255, 255, 255, .07);
        color: #fff;
        padding-left: 24px;
    }

    .nav-item.active {
        background: rgba(232, 160, 32, .12);
        color: #fff;
        border-left-color: var(--accent);
    }

    .nav-item.active i {
        color: var(--accent);
    }

    .nav-item.danger {
        color: rgba(255, 100, 100, .75);
    }

    .nav-item.danger:hover {
        background: rgba(255, 80, 80, .1);
        color: #ff6b6b;
    }

    /* Sidebar Footer */
    .sidebar-footer {
        padding: 14px 20px;
        border-top: 1px solid rgba(255, 255, 255, .07);
        flex-shrink: 0;
    }

    .sidebar-user {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .sidebar-avatar {
        width: 34px;
        height: 34px;
        background: linear-gradient(135deg, #e8a020, #f0c040);
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        font-weight: 800;
        font-size: .85rem;
        flex-shrink: 0;
    }

    .sidebar-user-name {
        color: #fff;
        font-weight: 600;
        font-size: .82rem;
    }

    .sidebar-user-role {
        color: rgba(255, 255, 255, .35);
        font-size: .68rem;
    }

    /* ============================================================
       SIDEBAR OVERLAY (Mobile)
    ============================================================ */
    .sidebar-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .5);
        z-index: 1040;
        backdrop-filter: blur(2px);
    }

    .sidebar-overlay.show {
        display: block;
    }

    /* ============================================================
       TOPBAR
    ============================================================ */
    .topbar {
        position: fixed;
        top: 0;
        left: var(--sidebar-w);
        right: 0;
        height: var(--topbar-h);
        background: var(--white);
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 24px;
        z-index: 1000;
        gap: 16px;
        box-shadow: var(--shadow-sm);
        transition: left .3s cubic-bezier(.4, 0, .2, 1);
    }

    .topbar-left {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    /* Hamburger */
    .topbar-toggle {
        display: none;
        background: var(--light);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 7px 10px;
        cursor: pointer;
        color: var(--primary);
        font-size: .95rem;
        transition: var(--transition);
        flex-shrink: 0;
    }

    .topbar-toggle:hover {
        background: #e8edf5;
    }

    /* Breadcrumb */
    .breadcrumb {
        margin: 0;
        font-size: .8rem;
    }

    .breadcrumb-item+.breadcrumb-item::before {
        color: #adb5bd;
    }

    .breadcrumb-item a {
        color: var(--secondary);
    }

    .breadcrumb-item.active {
        color: var(--gray);
    }

    /* Topbar Right */
    .topbar-right {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    .topbar-btn {
        display: flex;
        align-items: center;
        gap: 7px;
        padding: 7px 14px;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
        background: var(--white);
        color: var(--primary);
        font-size: .8rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none !important;
        white-space: nowrap;
    }

    .topbar-btn:hover {
        background: var(--light);
        color: var(--primary);
        border-color: #c8d3e5;
    }

    .topbar-btn.primary {
        background: var(--primary);
        color: #fff;
        border-color: var(--primary);
    }

    .topbar-btn.primary:hover {
        background: var(--secondary);
        color: #fff;
        border-color: var(--secondary);
    }

    .topbar-user {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 6px 12px;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
        cursor: pointer;
        transition: var(--transition);
        background: var(--white);
    }

    .topbar-user:hover {
        background: var(--light);
    }

    .topbar-avatar {
        width: 30px;
        height: 30px;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        border-radius: 7px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 700;
        font-size: .8rem;
        flex-shrink: 0;
    }

    .topbar-user-name {
        font-size: .82rem;
        font-weight: 600;
        color: var(--primary);
    }

    /* ============================================================
       MAIN CONTENT
    ============================================================ */
    .main-content {
        margin-left: var(--sidebar-w);
        padding-top: var(--topbar-h);
        min-height: 100vh;
        transition: margin-left .3s cubic-bezier(.4, 0, .2, 1);
    }

    .content-wrapper {
        padding: 24px;
        max-width: 1400px;
    }

    /* ============================================================
       PAGE HEADER
    ============================================================ */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .page-title {
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--primary);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .page-title i {
        width: 38px;
        height: 38px;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: .95rem;
        flex-shrink: 0;
    }

    .page-subtitle {
        color: var(--gray);
        font-size: .82rem;
        margin-top: 4px;
        padding-left: 48px;
    }

    /* ============================================================
       CARDS
    ============================================================ */
    .card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        margin-bottom: 24px;
    }

    .card-header {
        background: var(--white);
        border-bottom: 1px solid var(--border);
        border-radius: var(--radius) var(--radius) 0 0 !important;
        padding: 14px 20px;
        font-weight: 600;
        font-size: .9rem;
        color: var(--primary);
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .card-body {
        padding: 20px;
    }

    .card-footer {
        background: var(--light);
        border-top: 1px solid var(--border);
        border-radius: 0 0 var(--radius) var(--radius);
        padding: 12px 20px;
        font-size: .8rem;
        color: var(--gray);
    }

    /* ============================================================
       STATS CARDS
    ============================================================ */
    .stat-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .stat-label {
        font-size: .75rem;
        color: var(--gray);
        font-weight: 500;
    }

    .stat-value {
        font-size: 1.8rem;
        font-weight: 800;
        line-height: 1;
        margin-top: 4px;
    }

    /* ============================================================
       FORMS
    ============================================================ */
    .form-label {
        font-weight: 600;
        font-size: .82rem;
        color: #374151;
        margin-bottom: 6px;
    }

    .form-control,
    .form-select {
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 9px 13px;
        font-size: .875rem;
        color: #1a202c;
        transition: var(--transition);
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--secondary);
        box-shadow: 0 0 0 3px rgba(26, 74, 122, .12);
        outline: none;
    }

    .form-text {
        font-size: .75rem;
        color: var(--gray);
        margin-top: 5px;
    }

    /* Input Group */
    .input-group-text {
        background: var(--light);
        border: 1px solid var(--border);
        color: var(--gray);
        font-size: .875rem;
    }

    /* ============================================================
       BUTTONS
    ============================================================ */
    .btn {
        font-weight: 600;
        font-size: .85rem;
        border-radius: var(--radius-sm);
        transition: var(--transition);
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        border: none;
        color: #fff;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #091e38, #163d68);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(10, 35, 66, .25);
    }

    .btn-success:hover {
        transform: translateY(-1px);
    }

    .btn-danger:hover {
        transform: translateY(-1px);
    }

    .btn-warning:hover {
        transform: translateY(-1px);
    }

    .btn-secondary:hover {
        transform: translateY(-1px);
    }

    /* ============================================================
       IMAGE PREVIEW
    ============================================================ */
    .img-upload-area {
        border: 2px dashed var(--border);
        border-radius: var(--radius);
        background: var(--light);
        padding: 24px;
        text-align: center;
        cursor: pointer;
        transition: var(--transition);
        position: relative;
        overflow: hidden;
    }

    .img-upload-area:hover {
        border-color: var(--secondary);
        background: rgba(26, 74, 122, .04);
    }

    .img-upload-area.has-img {
        padding: 0;
    }

    .img-upload-area img {
        width: 100%;
        max-height: 200px;
        object-fit: cover;
        border-radius: calc(var(--radius) - 2px);
        display: block;
    }

    .img-upload-overlay {
        position: absolute;
        inset: 0;
        background: rgba(10, 35, 66, .55);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity .25s;
        border-radius: calc(var(--radius) - 2px);
        color: #fff;
        font-size: .85rem;
        gap: 8px;
    }

    .img-upload-area:hover .img-upload-overlay {
        opacity: 1;
    }

    .img-upload-placeholder {
        color: var(--gray);
        pointer-events: none;
    }

    .img-upload-placeholder i {
        font-size: 2rem;
        color: #c5d0e0;
        display: block;
        margin-bottom: 10px;
    }

    .img-upload-placeholder span {
        font-size: .8rem;
        display: block;
    }

    /* Square preview (logo) */
    .img-preview-box {
        width: 130px;
        height: 130px;
        border: 2px dashed var(--border);
        border-radius: var(--radius);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        cursor: pointer;
        position: relative;
        background: var(--light);
        flex-shrink: 0;
        transition: var(--transition);
    }

    .img-preview-box:hover {
        border-color: var(--secondary);
    }

    .img-preview-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .img-preview-box .overlay {
        position: absolute;
        inset: 0;
        background: rgba(10, 35, 66, .5);
        display: none;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: .8rem;
        gap: 6px;
        flex-direction: column;
    }

    .img-preview-box:hover .overlay {
        display: flex;
    }

    /* ============================================================
       TABLE
    ============================================================ */
    .table-responsive {
        border-radius: 0 0 var(--radius) var(--radius);
    }

    .table {
        margin: 0;
        font-size: .875rem;
    }

    .table thead th {
        background: #f8fafd;
        color: var(--gray);
        font-weight: 700;
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: .8px;
        border-bottom: 2px solid var(--border);
        padding: 12px 16px;
        white-space: nowrap;
    }

    .table tbody td {
        padding: 13px 16px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f4f8;
        color: #374151;
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .table tbody tr:hover td {
        background: #fafbfd;
    }

    /* ============================================================
       BADGES
    ============================================================ */
    .badge {
        font-size: .7rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 20px;
        letter-spacing: .3px;
    }

    /* ============================================================
       ALERTS
    ============================================================ */
    .alert {
        border: none;
        border-radius: var(--radius-sm);
        padding: 12px 16px;
        font-size: .875rem;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .alert-success {
        background: #f0fdf4;
        color: #166534;
    }

    .alert-danger {
        background: #fef2f2;
        color: #991b1b;
    }

    .alert-warning {
        background: #fffbeb;
        color: #92400e;
    }

    .alert-info {
        background: #eff6ff;
        color: #1e40af;
    }

    /* ============================================================
       MODAL
    ============================================================ */
    .modal-content {
        border: none;
        border-radius: var(--radius);
        box-shadow: 0 20px 60px rgba(10, 35, 66, .2);
    }

    .modal-header {
        border-bottom: 1px solid var(--border);
        padding: 18px 24px;
        border-radius: var(--radius) var(--radius) 0 0;
    }

    .modal-title {
        font-weight: 700;
        color: var(--primary);
        font-size: 1rem;
    }

    .modal-body {
        padding: 24px;
    }

    .modal-footer {
        border-top: 1px solid var(--border);
        padding: 16px 24px;
        border-radius: 0 0 var(--radius) var(--radius);
    }

    /* ============================================================
       QUILL EDITOR
    ============================================================ */
    .ql-toolbar.ql-snow {
        border: 1px solid var(--border);
        border-radius: var(--radius-sm) var(--radius-sm) 0 0;
        background: var(--light);
    }

    .ql-container.ql-snow {
        border: 1px solid var(--border);
        border-top: none;
        border-radius: 0 0 var(--radius-sm) var(--radius-sm);
        font-size: .875rem;
    }

    .ql-editor {
        min-height: 180px;
    }

    /* ============================================================
       EMPTY STATE
    ============================================================ */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--gray);
    }

    .empty-state i {
        font-size: 3rem;
        color: #c5d0e0;
        display: block;
        margin-bottom: 16px;
    }

    .empty-state h6 {
        font-weight: 600;
        color: #6b7280;
        margin-bottom: 6px;
    }

    .empty-state p {
        font-size: .85rem;
    }

    /* ============================================================
       PRODUCT IMAGE GRID
    ============================================================ */
    .product-img-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(72px, 1fr));
        gap: 6px;
        margin-bottom: 10px;
    }

    .product-img-item {
        position: relative;
        aspect-ratio: 1;
        border-radius: 8px;
        overflow: hidden;
    }

    .product-img-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-img-item .del-btn {
        position: absolute;
        top: 3px;
        right: 3px;
        width: 20px;
        height: 20px;
        background: rgba(220, 38, 38, .85);
        color: #fff;
        border: none;
        border-radius: 4px;
        font-size: .65rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity .2s;
    }

    .product-img-item:hover .del-btn {
        opacity: 1;
    }

    /* ============================================================
       RESPONSIVE - TABLET (≤ 991px)
    ============================================================ */
    @media (max-width: 991px) {

        /* Sidebar hidden by default */
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.open {
            transform: translateX(0);
        }

        .sidebar-close {
            display: flex;
        }

        /* Topbar full width */
        .topbar {
            left: 0;
        }

        .topbar-toggle {
            display: flex;
        }

        /* Main full width */
        .main-content {
            margin-left: 0;
        }

        /* Content padding */
        .content-wrapper {
            padding: 20px 16px;
        }

        /* Hide text on some buttons */
        .topbar-btn-text {
            display: none;
        }
    }

    /* ============================================================
       RESPONSIVE - MOBILE (≤ 767px)
    ============================================================ */
    @media (max-width: 767px) {

        /* Topbar */
        .topbar {
            padding: 0 14px;
        }

        .topbar-user-name {
            display: none;
        }

        .breadcrumb {
            display: none;
        }

        /* Content */
        .content-wrapper {
            padding: 16px 12px;
        }

        /* Page header */
        .page-header {
            gap: 10px;
        }

        .page-title {
            font-size: 1.1rem;
        }

        .page-title i {
            width: 32px;
            height: 32px;
            font-size: .8rem;
        }

        .page-subtitle {
            padding-left: 0;
            margin-top: 8px;
        }

        /* Cards */
        .card-header {
            padding: 12px 16px;
            font-size: .85rem;
        }

        .card-body {
            padding: 16px;
        }

        /* Table - horizontal scroll */
        .table thead th {
            font-size: .68rem;
            padding: 10px 12px;
        }

        .table tbody td {
            padding: 11px 12px;
            font-size: .83rem;
        }

        /* Modal */
        .modal-body {
            padding: 18px;
        }

        .modal-footer {
            padding: 14px 18px;
        }

        .modal-header {
            padding: 14px 18px;
        }

        /* Stat cards */
        .stat-card {
            padding: 16px;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            font-size: 1.1rem;
        }

        .stat-value {
            font-size: 1.5rem;
        }
    }

    /* ============================================================
       RESPONSIVE - SMALL (≤ 480px)
    ============================================================ */
    @media (max-width: 480px) {
        :root {
            --topbar-h: 56px;
        }

        .content-wrapper {
            padding: 14px 10px;
        }

        .card-body {
            padding: 14px;
        }

        .table thead th {
            font-size: .65rem;
            padding: 9px 10px;
        }

        .table tbody td {
            padding: 10px;
            font-size: .8rem;
        }
    }
    </style>
</head>

<body>

    <!-- Overlay (Mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- ============================================================
     SIDEBAR
============================================================ -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-building"></i>
                </div>
                <div>
                    <div class="sidebar-brand-name">Admin Panel</div>
                    <div class="sidebar-brand-sub">Company Profile</div>
                </div>
            </div>
            <button class="sidebar-close" id="sidebarClose">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <nav class="sidebar-nav">
            <span class="nav-section-label">Konten Website</span>

            <?php
            $navItems = [
                ['hero.php',              'fa-home',           'Hero & Identitas'],
                ['kata-pengantar.php',    'fa-quote-left',     'Kata Pengantar'],
                ['visi-misi.php',         'fa-bullseye',       'Visi & Misi'],
                ['product-business.php',  'fa-briefcase',      'Product Business'],
                ['contact.php',           'fa-map-marker-alt', 'Contact Us'],
                ['clients.php',           'fa-handshake',      'Our Clients'],
                ['riwayat-pekerjaan.php', 'fa-project-diagram', 'Riwayat Pekerjaan'],
            ];
            $current = basename($_SERVER['PHP_SELF']);
            foreach ($navItems as $item): ?>
            <a href="<?= BASE_URL ?>/admin/pages/<?= $item[0] ?>"
                class="nav-item <?= $current === $item[0] ? 'active' : '' ?>">
                <i class="fas <?= $item[1] ?>"></i>
                <span><?= $item[2] ?></span>
            </a>
            <?php endforeach; ?>

            <span class="nav-section-label" style="margin-top:8px">Sistem</span>

            <a href="<?= BASE_URL ?>/admin/pages/users.php"
                class="nav-item <?= $current === 'users.php' ? 'active' : '' ?>">
                <i class="fas fa-users"></i>
                <span>Management Users</span>
            </a>

            <a href="<?= BASE_URL ?>/portal/index.php" target="_blank" class="nav-item">
                <i class="fas fa-external-link-alt"></i>
                <span>Lihat Portal</span>
            </a>


        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="sidebar-avatar">
                    <?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?>
                </div>
                <div>
                    <div class="sidebar-user-name">
                        <?= htmlspecialchars($_SESSION['user_name']) ?>
                    </div>
                    <div class="sidebar-user-role">Administrator</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- ============================================================
     TOPBAR
============================================================ -->
    <header class="topbar">
        <div class="topbar-left">
            <!-- Hamburger -->
            <button class="topbar-toggle" id="topbarToggle">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="<?= BASE_URL ?>/admin/index.php">Dashboard</a>
                    </li>
                    <?php if (isset($pageTitle)): ?>
                    <li class="breadcrumb-item active"><?= $pageTitle ?></li>
                    <?php endif; ?>
                </ol>
            </nav>
        </div>

        <div class="topbar-right">
            <!-- Portal Link -->
            <a href="<?= BASE_URL ?>/portal/index.php" target="_blank" class="topbar-btn d-none d-sm-flex">
                <i class="fas fa-external-link-alt"></i>
                <span class="topbar-btn-text">Portal</span>
            </a>

            <!-- User Dropdown -->
            <div class="dropdown">
                <div class="topbar-user" data-bs-toggle="dropdown">
                    <div class="topbar-avatar">
                        <?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?>
                    </div>
                    <span class="topbar-user-name">
                        <?= htmlspecialchars($_SESSION['user_name']) ?>
                    </span>
                    <i class="fas fa-chevron-down" style="font-size:.65rem;color:var(--gray)"></i>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="border-radius:var(--radius);min-width:180px;
                       box-shadow:var(--shadow)!important;font-size:.85rem;">
                    <li>
                        <div class="px-3 py-2 border-bottom">
                            <div style="font-weight:600;color:var(--primary);font-size:.85rem">
                                <?= htmlspecialchars($_SESSION['user_name']) ?>
                            </div>
                            <div style="font-size:.75rem;color:var(--gray)">Administrator</div>
                        </div>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 py-2"
                            href="<?= BASE_URL ?>/portal/index.php" target="_blank">
                            <i class="fas fa-external-link-alt fa-sm text-primary"></i>
                            Lihat Portal
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider my-1">
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger"
                            href="<?= BASE_URL ?>/admin/logout.php">
                            <i class="fas fa-sign-out-alt fa-sm"></i>
                            Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <!-- ============================================================
     MAIN CONTENT
============================================================ -->
    <main class="main-content">
        <div class="content-wrapper">

            <!-- Flash Message -->
            <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?>
                        alert-dismissible fade show">
                <i class="fas fa-<?= $flash['type'] === 'success'
                                            ? 'check-circle' : 'exclamation-circle' ?>"></i>
                <?= htmlspecialchars($flash['message']) ?>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>