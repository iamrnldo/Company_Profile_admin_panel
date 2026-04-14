<?php
require_once __DIR__ . '/../config/database.php';

$conn = getConnection();

$hero       = $conn->query("SELECT * FROM hero LIMIT 1")->fetch_assoc();
$kata       = $conn->query("SELECT * FROM kata_pengantar LIMIT 1")->fetch_assoc();
$visi       = $conn->query("SELECT * FROM visi LIMIT 1")->fetch_assoc();
$misi_list  = $conn->query("SELECT * FROM misi ORDER BY sort_order ASC")->fetch_all(MYSQLI_ASSOC);
$categories = $conn->query("SELECT * FROM product_categories")->fetch_all(MYSQLI_ASSOC);
$contact    = $conn->query("SELECT * FROM contact LIMIT 1")->fetch_assoc();
$clients    = $conn->query("SELECT * FROM clients ORDER BY created_at ASC")->fetch_all(MYSQLI_ASSOC);
$projects   = $conn->query("SELECT * FROM projects ORDER BY year DESC, created_at DESC")->fetch_all(MYSQLI_ASSOC);

foreach ($categories as &$cat) {
    $id            = (int)$cat['id'];
    $cat['images'] = $conn->query("SELECT * FROM product_images WHERE category_id = $id")->fetch_all(MYSQLI_ASSOC);
}
unset($cat);

$conn->close();

$company = $hero['company_name'] ?? 'PT CAKRAWALA INDONESIA MANDIRI';
$tagline  = $hero['tagline']      ?? 'Membangun Indonesia dengan Integritas';
$done     = count(array_filter($projects, fn($p) => $p['status'] === 'selesai'));
$ongoing  = count(array_filter($projects, fn($p) => $p['status'] === 'on_progress'));
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($company) ?> - <?= htmlspecialchars($tagline) ?>">
    <title><?= htmlspecialchars($company) ?></title>
    <?php if (!empty($hero['logo'])): ?>
    <link rel="icon" href="<?= BASE_URL ?>/uploads/<?= $hero['logo'] ?>">
    <?php endif; ?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">

    <style>
    /* ============================================================
       ROOT
    ============================================================ */
    :root {
        --primary: #0a2342;
        --secondary: #1a4a7a;
        --accent: #e8a020;
        --accent2: #f0c040;
        --light: #f4f7fb;
        --gray: #6b7280;
        --dark: #0d1b2a;
        --gradient: linear-gradient(135deg, #0a2342 0%, #1a4a7a 50%, #0e6ba8 100%);
        --gold: linear-gradient(135deg, #e8a020, #f0c040);
        --shadow: 0 20px 60px rgba(10, 35, 66, .15);
        --shadow-sm: 0 4px 20px rgba(10, 35, 66, .08);
        --radius: 16px;
        --radius-sm: 10px;
    }

    *,
    *::before,
    *::after {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        background: #fff;
        color: #1a202c;
        overflow-x: hidden;
        -webkit-text-size-adjust: 100%;
    }

    img {
        max-width: 100%;
        height: auto;
    }

    a {
        text-decoration: none !important;
    }

    /* ============================================================
       PRELOADER
    ============================================================ */
    #preloader {
        position: fixed;
        inset: 0;
        background: var(--primary);
        z-index: 99999;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        transition: opacity .5s, visibility .5s;
    }

    #preloader.hide {
        opacity: 0;
        visibility: hidden;
    }

    .preloader-logo {
        width: 70px;
        height: 70px;
        border-radius: 14px;
        object-fit: contain;
        margin-bottom: 20px;
        animation: pulse 1.5s ease infinite;
    }

    .preloader-spinner {
        width: 44px;
        height: 44px;
        border: 3px solid rgba(255, 255, 255, .1);
        border-top-color: var(--accent);
        border-radius: 50%;
        animation: spin .8s linear infinite;
    }

    .preloader-text {
        color: rgba(255, 255, 255, .6);
        font-size: .8rem;
        margin-top: 14px;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.06);
        }
    }

    /* ============================================================
       NAVBAR
    ============================================================ */
    #mainNav {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        padding: 14px 0;
        transition: all .35s ease;
        background: transparent;
    }

    #mainNav.scrolled {
        background: rgba(10, 35, 66, .97);
        backdrop-filter: blur(20px);
        padding: 8px 0;
        box-shadow: 0 4px 30px rgba(0, 0, 0, .2);
    }

    .nav-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
    }

    /* Brand */
    .navbar-brand-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    .brand-logo {
        width: 42px;
        height: 42px;
        object-fit: contain;
        border-radius: 9px;
        border: 2px solid rgba(232, 160, 32, .4);
        flex-shrink: 0;
    }

    .brand-logo-placeholder {
        width: 42px;
        height: 42px;
        background: var(--gold);
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        font-weight: 900;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .brand-name {
        color: #fff;
        font-weight: 800;
        font-size: .88rem;
        display: block;
        line-height: 1.2;
        white-space: nowrap;
    }

    .brand-sub {
        color: var(--accent);
        font-size: .6rem;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        display: block;
    }

    /* Desktop links */
    .nav-links {
        display: flex;
        align-items: center;
        gap: 2px;
    }

    .nav-link-custom {
        color: rgba(255, 255, 255, .82) !important;
        font-weight: 500;
        font-size: .85rem;
        padding: 7px 13px !important;
        border-radius: 7px;
        transition: all .2s;
        position: relative;
        letter-spacing: .2px;
        text-decoration: none !important;
    }

    .nav-link-custom::after {
        content: '';
        position: absolute;
        bottom: 3px;
        left: 13px;
        right: 13px;
        height: 2px;
        background: var(--accent);
        border-radius: 2px;
        transform: scaleX(0);
        transition: transform .3s;
    }

    .nav-link-custom:hover,
    .nav-link-custom.active {
        color: #fff !important;
        background: rgba(255, 255, 255, .08);
        text-decoration: none !important;
    }

    .nav-link-custom:hover::after,
    .nav-link-custom.active::after {
        transform: scaleX(1);
    }

    .btn-nav-contact {
        background: var(--gold);
        color: var(--primary) !important;
        font-weight: 700;
        padding: 8px 18px !important;
        border-radius: 50px;
        font-size: .85rem;
        transition: all .3s;
        text-decoration: none !important;
    }

    .btn-nav-contact:hover {
        color: var(--primary) !important;
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(232, 160, 32, .4);
        text-decoration: none !important;
    }

    .btn-nav-contact::after {
        display: none;
    }

    /* Hamburger */
    .hamburger {
        display: none;
        flex-direction: column;
        gap: 5px;
        cursor: pointer;
        padding: 6px;
        border-radius: 8px;
        background: rgba(255, 255, 255, .08);
        border: none;
        flex-shrink: 0;
    }

    .hamburger span {
        display: block;
        width: 22px;
        height: 2px;
        background: #fff;
        border-radius: 2px;
        transition: all .3s;
    }

    .hamburger.open span:nth-child(1) {
        transform: translateY(7px) rotate(45deg);
    }

    .hamburger.open span:nth-child(2) {
        opacity: 0;
    }

    .hamburger.open span:nth-child(3) {
        transform: translateY(-7px) rotate(-45deg);
    }

    /* Mobile Menu */
    .mobile-menu {
        display: none;
        background: rgba(10, 35, 66, .98);
        backdrop-filter: blur(20px);
        padding: 12px 16px 16px;
        margin-top: 8px;
        border-radius: var(--radius);
        border: 1px solid rgba(255, 255, 255, .08);
    }

    .mobile-menu.open {
        display: block;
    }

    .mobile-nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        color: rgba(255, 255, 255, .82);
        padding: 11px 14px;
        border-radius: var(--radius-sm);
        font-size: .9rem;
        font-weight: 500;
        transition: all .2s;
        text-decoration: none !important;
    }

    .mobile-nav-link:hover,
    .mobile-nav-link.active {
        background: rgba(255, 255, 255, .08);
        color: #fff;
        text-decoration: none !important;
    }

    .mobile-nav-link i {
        width: 18px;
        text-align: center;
        color: var(--accent);
        font-size: .9rem;
    }

    .mobile-nav-divider {
        height: 1px;
        background: rgba(255, 255, 255, .07);
        margin: 8px 0;
    }

    .mobile-contact-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        background: var(--gold);
        color: var(--primary);
        padding: 11px;
        border-radius: var(--radius-sm);
        font-weight: 700;
        font-size: .9rem;
        margin-top: 8px;
        text-decoration: none !important;
    }

    /* ============================================================
       HERO
    ============================================================ */
    #hero {
        min-height: 100vh;
        min-height: 100svh;
        position: relative;
        display: flex;
        align-items: center;
        overflow: hidden;
        background: var(--gradient);
        padding-top: 70px;
    }

    .hero-bg {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(10, 35, 66, .92) 0%, rgba(10, 35, 66, .75) 50%, rgba(14, 107, 168, .6) 100%);
    }

    .hero-shapes {
        position: absolute;
        inset: 0;
        overflow: hidden;
        pointer-events: none;
    }

    .shape {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .03);
        animation: floatShape 8s ease-in-out infinite;
    }

    .shape-1 {
        width: 500px;
        height: 500px;
        top: -150px;
        right: -80px;
    }

    .shape-2 {
        width: 350px;
        height: 350px;
        bottom: -80px;
        left: -80px;
        animation-delay: 2s;
    }

    .shape-3 {
        width: 250px;
        height: 250px;
        top: 50%;
        left: 30%;
        animation-delay: 4s;
    }

    @keyframes floatShape {

        0%,
        100% {
            transform: translateY(0) rotate(0);
        }

        50% {
            transform: translateY(-25px) rotate(5deg);
        }
    }

    .hero-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255, 255, 255, .03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, .03) 1px, transparent 1px);
        background-size: 55px 55px;
        pointer-events: none;
    }

    .hero-inner {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 60px 20px 80px;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(232, 160, 32, .15);
        border: 1px solid rgba(232, 160, 32, .3);
        color: var(--accent2);
        padding: 7px 16px;
        border-radius: 50px;
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 20px;
        backdrop-filter: blur(10px);
    }

    .hero-title {
        font-size: clamp(1.9rem, 5vw, 4.2rem);
        font-weight: 900;
        color: #fff;
        line-height: 1.15;
        letter-spacing: -1px;
        margin-bottom: 14px;
    }

    .hero-title .highlight {
        background: var(--gold);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-divider {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 18px 0;
    }

    .hero-divider span {
        height: 3px;
        border-radius: 3px;
        background: var(--gold);
    }

    .hero-divider span:first-child {
        width: 55px;
    }

    .hero-divider span:last-child {
        width: 18px;
    }

    .hero-tagline {
        font-size: clamp(.95rem, 2vw, 1.2rem);
        color: rgba(255, 255, 255, .8);
        line-height: 1.75;
        max-width: 520px;
        margin-bottom: 32px;
    }

    .hero-buttons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-hero-primary {
        background: var(--gold);
        color: var(--primary);
        font-weight: 700;
        padding: 13px 28px;
        border-radius: 50px;
        font-size: .92rem;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        transition: all .3s;
        border: none;
        cursor: pointer;
        text-decoration: none !important;
    }

    .btn-hero-primary:hover {
        color: var(--primary);
        transform: translateY(-3px);
        box-shadow: 0 14px 32px rgba(232, 160, 32, .4);
    }

    .btn-hero-secondary {
        background: transparent;
        color: #fff;
        font-weight: 600;
        padding: 13px 28px;
        border-radius: 50px;
        font-size: .92rem;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        transition: all .3s;
        border: 2px solid rgba(255, 255, 255, .3);
        text-decoration: none !important;
    }

    .btn-hero-secondary:hover {
        background: rgba(255, 255, 255, .1);
        border-color: rgba(255, 255, 255, .6);
        color: #fff;
        transform: translateY(-3px);
    }

    /* Hero Stats */
    .hero-stats {
        margin-top: 44px;
        display: flex;
        gap: 0;
        flex-wrap: wrap;
        background: rgba(255, 255, 255, .06);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, .1);
        border-radius: var(--radius);
        padding: 20px 28px;
        width: fit-content;
        max-width: 100%;
    }

    .stat-item {
        padding: 0 24px;
        border-right: 1px solid rgba(255, 255, 255, .12);
    }

    .stat-item:first-child {
        padding-left: 0;
    }

    .stat-item:last-child {
        padding-right: 0;
        border-right: none;
    }

    .stat-number {
        font-size: 1.9rem;
        font-weight: 900;
        color: #fff;
        line-height: 1;
        display: flex;
        align-items: baseline;
        gap: 2px;
    }

    .stat-number .suffix {
        font-size: 1.1rem;
        color: var(--accent);
    }

    .stat-label {
        font-size: .7rem;
        color: rgba(255, 255, 255, .5);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 5px;
        font-weight: 600;
    }

    /* Hero Right Card */
    .hero-card {
        background: rgba(255, 255, 255, .05);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, .1);
        border-radius: 22px;
        padding: 28px;
    }

    .hero-card-title {
        color: rgba(255, 255, 255, .45);
        font-size: .68rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 4px;
    }

    .hero-card-heading {
        color: #fff;
        font-weight: 800;
        font-size: 1rem;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid rgba(255, 255, 255, .08);
    }

    .feat-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 13px 0;
        border-bottom: 1px solid rgba(255, 255, 255, .07);
    }

    .feat-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .feat-item:first-child {
        padding-top: 0;
    }

    .feat-icon {
        width: 44px;
        height: 44px;
        background: var(--gold);
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        font-size: 1rem;
        flex-shrink: 0;
    }

    .feat-title {
        color: #fff;
        font-weight: 600;
        font-size: .9rem;
    }

    .feat-desc {
        color: rgba(255, 255, 255, .5);
        font-size: .77rem;
        margin-top: 2px;
    }

    /* Scroll Indicator */
    .scroll-indicator {
        position: absolute;
        bottom: 28px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 7px;
        cursor: pointer;
    }

    .scroll-mouse {
        width: 24px;
        height: 38px;
        border: 2px solid rgba(255, 255, 255, .35);
        border-radius: 12px;
        display: flex;
        justify-content: center;
        padding-top: 5px;
    }

    .scroll-wheel {
        width: 3px;
        height: 7px;
        background: var(--accent);
        border-radius: 2px;
        animation: scrollWheel 2s ease infinite;
    }

    .scroll-text {
        color: rgba(255, 255, 255, .35);
        font-size: .62rem;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    @keyframes scrollWheel {
        0% {
            transform: translateY(0);
            opacity: 1;
        }

        100% {
            transform: translateY(11px);
            opacity: 0;
        }
    }

    /* ============================================================
       COUNTER STRIP
    ============================================================ */
    .counter-strip {
        background: var(--gradient);
        padding: 50px 0;
        position: relative;
        overflow: hidden;
    }

    .counter-strip::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255, 255, 255, .03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, .03) 1px, transparent 1px);
        background-size: 40px 40px;
    }

    .counter-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0;
        position: relative;
    }

    .counter-item {
        text-align: center;
        padding: 16px 20px;
        border-right: 1px solid rgba(255, 255, 255, .1);
    }

    .counter-item:last-child {
        border-right: none;
    }

    .counter-number {
        font-size: clamp(1.8rem, 3.5vw, 2.8rem);
        font-weight: 900;
        color: #fff;
        line-height: 1;
        display: flex;
        align-items: baseline;
        justify-content: center;
        gap: 3px;
    }

    .counter-number .plus {
        font-size: 1.4rem;
        background: var(--gold);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .counter-label {
        color: rgba(255, 255, 255, .55);
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        margin-top: 7px;
        font-weight: 600;
    }

    .counter-icon {
        color: var(--accent);
        margin-right: 6px;
    }

    /* ============================================================
       SECTION BASE
    ============================================================ */
    section {
        padding: 90px 0;
    }

    .section-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(10, 35, 66, .06);
        color: var(--secondary);
        padding: 5px 15px;
        border-radius: 50px;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin-bottom: 14px;
    }

    .section-badge.gold {
        background: rgba(232, 160, 32, .1);
        color: #b8820e;
    }

    .section-title {
        font-size: clamp(1.6rem, 3.5vw, 2.6rem);
        font-weight: 800;
        color: var(--primary);
        line-height: 1.2;
        letter-spacing: -.5px;
    }

    .section-title .accent {
        color: var(--accent);
    }

    .section-line {
        width: 55px;
        height: 4px;
        background: var(--gold);
        border-radius: 4px;
        margin: 14px 0;
    }

    .section-line.center {
        margin: 14px auto;
    }

    .section-desc {
        color: var(--gray);
        font-size: 1rem;
        line-height: 1.8;
    }

    /* ============================================================
       ABOUT
    ============================================================ */
    #about {
        background: var(--light);
    }

    .about-img-wrap {
        position: relative;
    }

    .about-img {
        width: 100%;
        height: 420px;
        object-fit: cover;
        border-radius: 22px;
        box-shadow: var(--shadow);
        display: block;
    }

    .about-img-frame {
        position: absolute;
        top: -14px;
        left: -14px;
        right: 14px;
        bottom: -14px;
        border: 3px solid rgba(10, 35, 66, .1);
        border-radius: 26px;
        z-index: 0;
    }

    .about-img-badge {
        position: absolute;
        bottom: 24px;
        right: -12px;
        background: var(--gold);
        border-radius: 14px;
        padding: 16px 20px;
        text-align: center;
        box-shadow: 0 10px 28px rgba(232, 160, 32, .4);
        z-index: 2;
    }

    .about-img-badge .number {
        font-size: 2rem;
        font-weight: 900;
        color: var(--primary);
        line-height: 1;
    }

    .about-img-badge .label {
        font-size: .7rem;
        font-weight: 600;
        color: var(--primary);
        opacity: .8;
    }

    .quote-card {
        background: var(--gradient);
        border-radius: 18px;
        padding: 28px 30px;
        position: relative;
        overflow: hidden;
        margin-top: 28px;
    }

    .quote-card::before {
        content: '\201C';
        position: absolute;
        top: -18px;
        left: 18px;
        font-size: 9rem;
        color: rgba(255, 255, 255, .05);
        font-family: Georgia, serif;
        line-height: 1;
    }

    .quote-card p {
        color: rgba(255, 255, 255, .9);
        font-size: 1rem;
        font-style: italic;
        line-height: 1.8;
        position: relative;
    }

    .quote-line {
        width: 36px;
        height: 3px;
        background: var(--gold);
        border-radius: 3px;
        margin-top: 14px;
    }

    .quote-author {
        color: rgba(255, 255, 255, .45);
        font-size: .72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 10px;
    }

    /* ============================================================
       VISI MISI
    ============================================================ */
    #vision {
        background: #fff;
    }

    .visi-card {
        background: var(--gradient);
        border-radius: 22px;
        padding: 40px 36px;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .visi-card::after {
        content: '';
        position: absolute;
        bottom: -50px;
        right: -50px;
        width: 180px;
        height: 180px;
        background: rgba(255, 255, 255, .05);
        border-radius: 50%;
    }

    .visi-icon-wrap {
        width: 64px;
        height: 64px;
        background: rgba(255, 255, 255, .1);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 22px;
        border: 2px solid rgba(232, 160, 32, .35);
    }

    .visi-icon-wrap i {
        font-size: 1.7rem;
        background: var(--gold);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .visi-card h3 {
        color: #fff;
        font-size: 1.4rem;
        font-weight: 800;
        margin-bottom: 18px;
    }

    .visi-card p {
        color: rgba(255, 255, 255, .85);
        font-size: .97rem;
        line-height: 1.8;
    }

    .misi-wrapper {
        background: var(--light);
        border-radius: 22px;
        padding: 36px;
        height: 100%;
    }

    .misi-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 24px;
        padding-bottom: 18px;
        border-bottom: 2px solid rgba(10, 35, 66, .07);
    }

    .misi-icon-wrap {
        width: 52px;
        height: 52px;
        background: var(--gradient);
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .misi-icon-wrap i {
        color: var(--accent);
        font-size: 1.3rem;
    }

    .misi-header-title {
        font-weight: 800;
        font-size: 1.25rem;
        color: var(--primary);
    }

    .misi-header-sub {
        color: var(--gray);
        font-size: .82rem;
    }

    .misi-item {
        display: flex;
        gap: 14px;
        padding: 13px 0;
        border-bottom: 1px dashed rgba(10, 35, 66, .1);
        align-items: flex-start;
        transition: padding-left .2s;
    }

    .misi-item:last-child {
        border-bottom: none;
    }

    .misi-item:hover {
        padding-left: 5px;
    }

    .misi-num {
        width: 30px;
        height: 30px;
        background: var(--gradient);
        color: #fff;
        border-radius: 7px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: .78rem;
        flex-shrink: 0;
    }

    .misi-text {
        color: #374151;
        font-size: .93rem;
        line-height: 1.65;
        padding-top: 3px;
    }

    /* ============================================================
       PRODUCTS
    ============================================================ */
    #products {
        background: var(--light);
    }

    .product-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        transition: all .4s cubic-bezier(.4, 0, .2, 1);
        height: 100%;
        border: 1px solid rgba(10, 35, 66, .06);
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow);
    }

    .product-img-wrap {
        position: relative;
        height: 220px;
        overflow: hidden;
    }

    .product-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .6s ease;
    }

    .product-card:hover .product-img-wrap img {
        transform: scale(1.07);
    }

    .product-img-count {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(10, 35, 66, .75);
        backdrop-filter: blur(8px);
        color: #fff;
        padding: 3px 11px;
        border-radius: 20px;
        font-size: .72rem;
        font-weight: 600;
    }

    .product-no-img {
        height: 220px;
        background: linear-gradient(135deg, #e8edf5, #d4dce9);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: var(--gray);
        gap: 8px;
    }

    .product-body {
        padding: 24px;
    }

    .product-cat-badge {
        display: inline-block;
        background: rgba(10, 35, 66, .06);
        color: var(--secondary);
        padding: 3px 11px;
        border-radius: 20px;
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .5px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .product-name {
        font-size: 1.08rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 8px;
        line-height: 1.3;
    }

    .product-desc {
        color: var(--gray);
        font-size: .85rem;
        line-height: 1.7;
    }

    .product-footer {
        padding: 0 24px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .product-thumbs {
        display: flex;
        gap: 5px;
    }

    .product-thumbs img {
        width: 34px;
        height: 34px;
        border-radius: 7px;
        object-fit: cover;
        border: 2px solid #fff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .1);
    }

    .product-more {
        width: 34px;
        height: 34px;
        border-radius: 7px;
        background: var(--light);
        border: 2px solid #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .68rem;
        font-weight: 700;
        color: var(--gray);
    }

    /* ============================================================
       PROJECTS
    ============================================================ */
    #projects {
        background: #fff;
    }

    .filter-wrap {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: center;
        margin-bottom: 44px;
    }

    .filter-pill {
        padding: 8px 20px;
        border-radius: 50px;
        border: 2px solid rgba(10, 35, 66, .12);
        background: transparent;
        color: var(--gray);
        font-size: .83rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .25s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .filter-pill:hover {
        border-color: var(--secondary);
        color: var(--secondary);
    }

    .filter-pill.active {
        background: var(--gradient);
        border-color: transparent;
        color: #fff;
        box-shadow: 0 4px 14px rgba(10, 35, 66, .25);
    }

    .project-card {
        border-radius: 20px;
        overflow: hidden;
        background: #fff;
        box-shadow: var(--shadow-sm);
        border: 1px solid rgba(10, 35, 66, .06);
        transition: all .4s cubic-bezier(.4, 0, .2, 1);
        height: 100%;
    }

    .project-card:hover {
        transform: translateY(-7px);
        box-shadow: var(--shadow);
    }

    .project-img-wrap {
        position: relative;
        height: 200px;
        overflow: hidden;
    }

    .project-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .project-card:hover .project-img-wrap img {
        transform: scale(1.06);
    }

    .project-no-img {
        height: 200px;
        background: linear-gradient(135deg, var(--light), #dbe6f5);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--secondary);
        opacity: .5;
    }

    /* Status Badge */
    /* Hapus CSS lama, ganti dengan ini */
    .project-status {
        position: absolute;
        top: 12px;
        left: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 120px;
        /* lebar fixed sama */
        padding: 6px 0;
        /* padding atas bawah saja */
        border-radius: 20px;
        font-size: 0.73rem;
        font-weight: 700;
        line-height: 1.4;
        white-space: nowrap;
        backdrop-filter: blur(10px);
    }

    .project-status.selesai {
        background: rgba(16, 185, 129, .9);
        color: #fff;
    }

    .project-status.progress {
        background: rgba(245, 158, 11, .9);
        color: #fff;
    }

    .project-year-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(10, 35, 66, .8);
        backdrop-filter: blur(8px);
        color: #fff;
        padding: 4px 11px;
        border-radius: 20px;
        font-size: .72rem;
        font-weight: 700;
    }

    .project-body {
        padding: 22px;
    }

    .project-client {
        color: var(--accent);
        font-size: .75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .project-name {
        font-size: 1rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 8px;
        line-height: 1.4;
    }

    .project-desc {
        color: var(--gray);
        font-size: .83rem;
        line-height: 1.65;
    }

    /* ============================================================
       CLIENTS
    ============================================================ */
    #clients {
        background: var(--light);
    }

    .clients-track-wrap {
        overflow: hidden;
        position: relative;
    }

    .clients-track-wrap::before,
    .clients-track-wrap::after {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        width: 80px;
        z-index: 2;
    }

    .clients-track-wrap::before {
        left: 0;
        background: linear-gradient(to right, var(--light), transparent);
    }

    .clients-track-wrap::after {
        right: 0;
        background: linear-gradient(to left, var(--light), transparent);
    }

    .clients-track {
        display: flex;
        gap: 20px;
        animation: marquee 28s linear infinite;
        width: max-content;
    }

    .clients-track:hover {
        animation-play-state: paused;
    }

    @keyframes marquee {
        0% {
            transform: translateX(0);
        }

        100% {
            transform: translateX(-50%);
        }
    }

    .client-logo-card {
        background: #fff;
        border-radius: 14px;
        padding: 18px 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: var(--shadow-sm);
        border: 1px solid rgba(10, 35, 66, .06);
        min-width: 160px;
        height: 85px;
        flex-shrink: 0;
        transition: all .3s;
    }

    .client-logo-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow);
        border-color: rgba(10, 35, 66, .12);
    }

    .client-logo-card img {
        max-height: 46px;
        max-width: 130px;
        object-fit: contain;
        filter: grayscale(50%);
        opacity: .75;
        transition: all .3s;
    }

    .client-logo-card:hover img {
        filter: grayscale(0%);
        opacity: 1;
    }

    .client-name-text {
        font-size: .82rem;
        font-weight: 700;
        color: var(--secondary);
        text-align: center;
    }

    /* ============================================================
       CONTACT
    ============================================================ */
    #contact {
        background: var(--primary);
        padding: 90px 0 0;
    }

    .contact-card {
        background: rgba(255, 255, 255, .04);
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 18px;
        padding: 28px;
        height: 100%;
        transition: all .3s;
    }

    .contact-card:hover {
        background: rgba(255, 255, 255, .07);
        border-color: rgba(232, 160, 32, .3);
        transform: translateY(-4px);
    }

    .contact-icon-wrap {
        width: 52px;
        height: 52px;
        background: var(--gold);
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 18px;
        color: var(--primary);
        font-size: 1.2rem;
    }

    .contact-label {
        color: rgba(255, 255, 255, .4);
        font-size: .68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 7px;
    }

    .contact-value {
        color: #fff;
        font-size: .97rem;
        font-weight: 500;
        line-height: 1.6;
    }

    .contact-value a {
        color: #fff;
        transition: color .2s;
        text-decoration: none !important;
    }

    .contact-value a:hover {
        color: var(--accent);
    }

    .maps-wrap {
        margin-top: 56px;
        overflow: hidden;
    }

    .maps-wrap iframe {
        width: 100%;
        height: 380px;
        border: 0;
        display: block;
    }

    /* ============================================================
       FOOTER
    ============================================================ */
    footer {
        background: var(--dark);
        padding: 36px 0 20px;
    }

    .footer-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 22px;
        border-bottom: 1px solid rgba(255, 255, 255, .07);
        flex-wrap: wrap;
        gap: 18px;
    }

    .footer-brand {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .footer-logo {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        object-fit: contain;
    }

    .footer-brand-name {
        color: #fff;
        font-weight: 700;
        font-size: .9rem;
    }

    .footer-brand-tagline {
        color: var(--accent);
        font-size: .65rem;
        letter-spacing: 1px;
    }

    .footer-links {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .footer-links a {
        color: rgba(255, 255, 255, .45);
        font-size: .82rem;
        transition: color .2s;
        text-decoration: none !important;
    }

    .footer-links a:hover {
        color: var(--accent);
    }

    .footer-bottom {
        padding-top: 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .footer-copy {
        color: rgba(255, 255, 255, .3);
        font-size: .78rem;
    }

    .footer-copy span {
        color: var(--accent);
    }

    .footer-made {
        color: rgba(255, 255, 255, .22);
        font-size: .73rem;
    }

    /* ============================================================
       FLOATING BUTTONS
    ============================================================ */
    .float-wrap {
        position: fixed;
        bottom: 28px;
        right: 28px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        z-index: 998;
    }

    .float-btn {
        width: 46px;
        height: 46px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all .3s;
        border: none;
        text-decoration: none !important;
    }

    .float-btn:hover {
        transform: translateY(-3px);
    }

    .wa-btn {
        background: #25d366;
        color: #fff;
        box-shadow: 0 6px 18px rgba(37, 211, 102, .4);
    }

    .wa-btn:hover {
        color: #fff;
        box-shadow: 0 10px 24px rgba(37, 211, 102, .5);
    }

    #scrollTop {
        background: var(--gold);
        color: var(--primary);
        box-shadow: 0 6px 18px rgba(232, 160, 32, .4);
        opacity: 0;
        visibility: hidden;
        transform: translateY(16px);
    }

    #scrollTop.show {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    #scrollTop:hover {
        box-shadow: 0 10px 24px rgba(232, 160, 32, .5);
    }

    /* ============================================================
       RESPONSIVE - TABLET (≤ 991px)
    ============================================================ */
    @media (max-width: 991px) {

        /* Navbar */
        .nav-links {
            display: none;
        }

        .hamburger {
            display: flex;
        }

        /* Hero */
        #hero {
            padding-top: 65px;
        }

        .hero-inner {
            padding: 50px 20px 70px;
        }

        .hero-card {
            display: none;
        }

        .hero-stats {
            width: 100%;
        }

        .stat-item {
            padding: 0 16px;
        }

        /* Section */
        section {
            padding: 70px 0;
        }

        /* Counter */
        .counter-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .counter-item:nth-child(2) {
            border-right: none;
        }

        .counter-item:nth-child(3) {
            border-right: 1px solid rgba(255, 255, 255, .1);
            border-top: 1px solid rgba(255, 255, 255, .1);
        }

        .counter-item:nth-child(4) {
            border-right: none;
            border-top: 1px solid rgba(255, 255, 255, .1);
        }

        /* About */
        .about-img-badge {
            right: 0;
        }

        .about-img {
            height: 360px;
        }

        /* Visi Misi */
        .visi-card {
            padding: 32px 28px;
        }

        .misi-wrapper {
            padding: 28px;
        }

        /* Footer */
        .footer-links {
            gap: 14px;
        }
    }

    /* ============================================================
       RESPONSIVE - MOBILE (≤ 767px)
    ============================================================ */
    @media (max-width: 767px) {

        /* Navbar */
        #mainNav {
            padding: 10px 0;
        }

        #mainNav.scrolled {
            padding: 6px 0;
        }

        .brand-name {
            font-size: .8rem;
        }

        /* Hero */
        #hero {
            padding-top: 60px;
            min-height: 100svh;
        }

        .hero-inner {
            padding: 40px 16px 60px;
        }

        .hero-badge {
            font-size: .68rem;
            padding: 6px 13px;
        }

        .hero-title {
            letter-spacing: -.5px;
        }

        .hero-tagline {
            font-size: .92rem;
        }

        .hero-buttons {
            gap: 10px;
        }

        .btn-hero-primary,
        .btn-hero-secondary {
            padding: 11px 22px;
            font-size: .87rem;
        }

        /* Hero Stats - Stack 2x2 */
        .hero-stats {
            padding: 16px 18px;
            gap: 0;
        }

        .stat-item {
            padding: 10px 14px;
            border-right: none;
            border-bottom: 1px solid rgba(255, 255, 255, .1);
            width: 50%;
        }

        .stat-item:nth-child(odd) {
            border-right: 1px solid rgba(255, 255, 255, .1);
        }

        .stat-item:nth-child(3),
        .stat-item:nth-child(4) {
            border-bottom: none;
        }

        .stat-number {
            font-size: 1.6rem;
        }

        /* Counter - 2 columns */
        .counter-strip {
            padding: 36px 0;
        }

        .counter-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 0;
        }

        .counter-item {
            padding: 14px 12px;
            border-right: 1px solid rgba(255, 255, 255, .1);
            border-bottom: 1px solid rgba(255, 255, 255, .1);
        }

        .counter-item:nth-child(2) {
            border-right: none;
        }

        .counter-item:nth-child(3) {
            border-bottom: none;
            border-right: 1px solid rgba(255, 255, 255, .1);
        }

        .counter-item:nth-child(4) {
            border-bottom: none;
            border-right: none;
        }

        /* Section */
        section {
            padding: 56px 0;
        }

        .section-title {
            letter-spacing: -.3px;
        }

        /* About */
        .about-img-wrap {
            margin-bottom: 40px;
        }

        .about-img {
            height: 280px;
        }

        .about-img-frame {
            display: none;
        }

        .about-img-badge {
            bottom: 16px;
            right: 10px;
            padding: 12px 16px;
        }

        .about-img-badge .number {
            font-size: 1.6rem;
        }

        .quote-card {
            padding: 22px;
        }

        .quote-card p {
            font-size: .93rem;
        }

        /* Visi Misi */
        .visi-card {
            padding: 26px 22px;
            margin-bottom: 20px;
        }

        .misi-wrapper {
            padding: 22px;
        }

        /* Products */
        .product-img-wrap {
            height: 190px;
        }

        .product-body {
            padding: 18px;
        }

        /* Projects */
        .filter-pill {
            padding: 7px 14px;
            font-size: .8rem;
        }

        .project-img-wrap {
            height: 180px;
        }

        .project-body {
            padding: 18px;
        }

        /* Clients */
        .client-logo-card {
            min-width: 130px;
            height: 75px;
            padding: 14px 20px;
        }

        /* Contact */
        #contact {
            padding: 56px 0 0;
        }

        .contact-card {
            padding: 22px;
        }

        .maps-wrap {
            margin-top: 40px;
        }

        .maps-wrap iframe {
            height: 280px;
        }

        /* Footer */
        .footer-top {
            flex-direction: column;
            align-items: flex-start;
        }

        .footer-links {
            gap: 12px;
        }

        .footer-links a {
            font-size: .8rem;
        }

        .footer-bottom {
            flex-direction: column;
            text-align: center;
            gap: 6px;
        }

        /* Float */
        .float-wrap {
            bottom: 20px;
            right: 18px;
        }

        .float-btn {
            width: 42px;
            height: 42px;
            font-size: 1rem;
        }
    }

    /* ============================================================
       RESPONSIVE - SMALL MOBILE (≤ 480px)
    ============================================================ */
    @media (max-width: 480px) {
        .nav-container {
            padding: 0 14px;
        }

        .hero-inner {
            padding: 36px 14px 56px;
        }

        .hero-stats {
            border-radius: var(--radius-sm);
        }

        section {
            padding: 48px 0;
        }

        .hero-buttons {
            flex-direction: column;
        }

        .btn-hero-primary,
        .btn-hero-secondary {
            justify-content: center;
            width: 100%;
        }

        .filter-wrap {
            gap: 6px;
        }

        .filter-pill {
            padding: 6px 12px;
            font-size: .77rem;
        }

        .about-img {
            height: 240px;
        }

        .maps-wrap iframe {
            height: 240px;
        }

        .counter-number {
            font-size: 1.6rem;
        }

        .counter-label {
            font-size: .7rem;
        }
    }
    </style>
</head>

<body>

    <!-- PRELOADER -->
    <div id="preloader">
        <?php if (!empty($hero['logo'])): ?>
        <img src="<?= BASE_URL ?>/uploads/<?= $hero['logo'] ?>" alt="Logo" class="preloader-logo">
        <?php else: ?>
        <div style="width:70px;height:70px;background:var(--gold);border-radius:14px;
                    display:flex;align-items:center;justify-content:center;
                    font-size:1.8rem;font-weight:900;color:var(--primary);margin-bottom:20px;">C</div>
        <?php endif; ?>
        <div class="preloader-spinner"></div>
        <div class="preloader-text">Memuat...</div>
    </div>

    <!-- ============================================================
     NAVBAR
============================================================ -->
    <nav id="mainNav">
        <div class="nav-container">
            <!-- Brand -->
            <a class="navbar-brand-wrap" href="#">
                <?php if (!empty($hero['logo'])): ?>
                <img src="<?= BASE_URL ?>/uploads/<?= $hero['logo'] ?>" alt="Logo" class="brand-logo">
                <?php else: ?>
                <div class="brand-logo-placeholder">C</div>
                <?php endif; ?>
                <div>
                    <span class="brand-name"><?= htmlspecialchars($company) ?></span>
                    <span class="brand-sub">Est. 2024</span>
                </div>
            </a>

            <!-- Desktop Links -->
            <div class="nav-links">
                <a href="#hero" class="nav-link-custom active">Beranda</a>
                <a href="#about" class="nav-link-custom">Tentang</a>
                <a href="#vision" class="nav-link-custom">Visi & Misi</a>
                <a href="#products" class="nav-link-custom">Layanan</a>
                <a href="#projects" class="nav-link-custom">Proyek</a>
                <a href="#clients" class="nav-link-custom">Klien</a>
                <a href="#contact" class="btn-nav-contact ms-2">
                    <i class="fas fa-phone-alt me-1"></i>Kontak
                </a>
            </div>

            <!-- Hamburger -->
            <button class="hamburger" id="hamburger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div class="nav-container" style="padding-top:0;padding-bottom:0;">
            <div class="mobile-menu w-100" id="mobileMenu">
                <?php
                $navItems = [
                    ['#hero',     'Beranda',   'home'],
                    ['#about',    'Tentang',   'info-circle'],
                    ['#vision',   'Visi & Misi', 'bullseye'],
                    ['#products', 'Layanan',   'briefcase'],
                    ['#projects', 'Proyek',    'hard-hat'],
                    ['#clients',  'Klien',     'handshake'],
                ];
                foreach ($navItems as $n): ?>
                <a href="<?= $n[0] ?>" class="mobile-nav-link" data-mobile-link>
                    <i class="fas fa-<?= $n[2] ?>"></i> <?= $n[1] ?>
                </a>
                <?php endforeach; ?>
                <div class="mobile-nav-divider"></div>
                <a href="#contact" class="mobile-contact-btn" data-mobile-link>
                    <i class="fas fa-phone-alt"></i> Hubungi Kami
                </a>
            </div>
        </div>
    </nav>

    <!-- ============================================================
     HERO
============================================================ -->
    <section id="hero">
        <?php if (!empty($hero['background_image'])): ?>
        <div class="hero-bg" style="background-image:url('<?= BASE_URL ?>/uploads/<?= $hero['background_image'] ?>')">
        </div>
        <div class="hero-overlay"></div>
        <?php endif; ?>
        <div class="hero-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
        <div class="hero-grid"></div>

        <div class="hero-inner">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="hero-badge" data-aos="fade-down" data-aos-duration="600">
                        <i class="fas fa-star fa-xs"></i>
                        PT CAKRAWALA INDONESIA MANDIRI
                    </div>
                    <h1 class="hero-title" data-aos="fade-up" data-aos-duration="700">
                        <?php
                        $words = explode(' ', $company);
                        $half  = ceil(count($words) / 2);
                        echo htmlspecialchars(implode(' ', array_slice($words, 0, $half)));
                        echo '<br><span class="highlight">';
                        echo htmlspecialchars(implode(' ', array_slice($words, $half)));
                        echo '</span>';
                        ?>
                    </h1>
                    <div class="hero-divider" data-aos="fade-up" data-aos-delay="80">
                        <span></span><span></span>
                    </div>
                    <p class="hero-tagline" data-aos="fade-up" data-aos-delay="120">
                        <?= htmlspecialchars($tagline) ?>
                    </p>
                    <div class="hero-buttons" data-aos="fade-up" data-aos-delay="160">
                        <a href="#about" class="btn-hero-primary">
                            Tentang Kami <i class="fas fa-arrow-right"></i>
                        </a>
                        <a href="#contact" class="btn-hero-secondary">
                            <i class="fas fa-phone"></i> Hubungi Kami
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="hero-stats" data-aos="fade-up" data-aos-delay="220">
                        <div class="stat-item">
                            <div class="stat-number">
                                <span class="counter" data-target="<?= count($projects) ?>">0</span>
                                <span class="suffix">+</span>
                            </div>
                            <div class="stat-label">Proyek</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">
                                <span class="counter" data-target="<?= $done ?>">0</span>
                                <span class="suffix">+</span>
                            </div>
                            <div class="stat-label">Selesai</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">
                                <span class="counter" data-target="<?= count($clients) ?>">0</span>
                                <span class="suffix">+</span>
                            </div>
                            <div class="stat-label">Klien</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">
                                <span class="counter" data-target="<?= count($categories) ?>">0</span>
                                <span class="suffix">+</span>
                            </div>
                            <div class="stat-label">Layanan</div>
                        </div>
                    </div>
                </div>

                <!-- Right Card - Desktop Only -->
                <div class="col-lg-5 d-none d-lg-block" data-aos="fade-left" data-aos-delay="200">
                    <div class="hero-card">
                        <div class="hero-card-title">Keunggulan Kami</div>
                        <div class="hero-card-heading">Mengapa Memilih Kami?</div>
                        <?php
                        $feats = [
                            ['fa-medal',      'Berpengalaman',  'Tim profesional di bidangnya'],
                            ['fa-shield-alt', 'Terpercaya',     'Rekam jejak konsisten & terukur'],
                            ['fa-clock',      'Tepat Waktu',    'Komitmen sesuai jadwal'],
                            ['fa-headset',    'Dukungan Penuh', 'Konsultasi & purna jual 24/7'],
                            ['fa-certificate', 'Bersertifikat',  'Izin & sertifikasi resmi'],
                        ];
                        foreach ($feats as $f): ?>
                        <div class="feat-item">
                            <div class="feat-icon"><i class="fas <?= $f[0] ?>"></i></div>
                            <div>
                                <div class="feat-title"><?= $f[1] ?></div>
                                <div class="feat-desc"><?= $f[2] ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="scroll-indicator" onclick="document.getElementById('about').scrollIntoView({behavior:'smooth'})">
            <div class="scroll-mouse">
                <div class="scroll-wheel"></div>
            </div>
            <span class="scroll-text">Scroll</span>
        </div>
    </section>

    <!-- ============================================================
     COUNTER STRIP
============================================================ -->
    <div class="counter-strip">
        <div class="container">
            <div class="counter-grid">
                <?php
                $counters = [
                    [count($projects),   'Proyek Dikerjakan', 'fa-project-diagram'],
                    [$done,              'Proyek Selesai',    'fa-check-circle'],
                    [count($clients),    'Klien Puas',        'fa-handshake'],
                    [count($categories), 'Bidang Layanan',    'fa-briefcase'],
                ];
                foreach ($counters as $i => $c): ?>
                <div class="counter-item" data-aos="zoom-in" data-aos-delay="<?= $i * 80 ?>">
                    <div class="counter-number">
                        <span class="counter-anim" data-target="<?= $c[0] ?>">0</span>
                        <span class="plus">+</span>
                    </div>
                    <div class="counter-label">
                        <i class="fas <?= $c[2] ?> counter-icon"></i><?= $c[1] ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- ============================================================
     ABOUT
============================================================ -->
    <section id="about">
        <div class="container">
            <div class="row align-items-center g-5">
                <?php if (!empty($kata['image'])): ?>
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="about-img-wrap">
                        <div class="about-img-frame"></div>
                        <img src="<?= BASE_URL ?>/uploads/<?= $kata['image'] ?>" alt="Tentang Kami" class="about-img"
                            style="position:relative;z-index:1">
                        <div class="about-img-badge">
                            <div class="number"><?= date('Y') - 2020 ?>+</div>
                            <div class="label">Tahun<br>Pengalaman</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-left">
                    <?php else: ?>
                    <div class="col-12" data-aos="fade-up">
                        <?php endif; ?>
                        <div class="section-badge"><i class="fas fa-info-circle"></i> Tentang Kami</div>
                        <h2 class="section-title">Kata <span class="accent">Pengantar</span></h2>
                        <div class="section-line"></div>
                        <?php if (!empty($kata['description'])): ?>
                        <div class="section-desc mb-4"><?= $kata['description'] ?></div>
                        <?php endif; ?>
                        <?php if (!empty($kata['quote'])): ?>
                        <div class="quote-card" data-aos="fade-up" data-aos-delay="100">
                            <p>"<?= htmlspecialchars($kata['quote']) ?>"</p>
                            <div class="quote-line"></div>
                            <div class="quote-author">— <?= htmlspecialchars($company) ?></div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
    </section>

    <!-- ============================================================
     VISI MISI
============================================================ -->
    <section id="vision">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <div class="section-badge"><i class="fas fa-bullseye"></i> Arah Perusahaan</div>
                <h2 class="section-title">Visi & <span class="accent">Misi</span></h2>
                <div class="section-line center"></div>
                <p class="section-desc" style="max-width:500px;margin:0 auto">
                    Landasan dan arah <?= htmlspecialchars($company) ?>
                </p>
            </div>
            <div class="row g-4">
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="visi-card">
                        <div class="visi-icon-wrap"><i class="fas fa-eye"></i></div>
                        <h3>Visi Kami</h3>
                        <p><?= htmlspecialchars($visi['content'] ?? 'Visi belum diisi.') ?></p>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-left">
                    <div class="misi-wrapper">
                        <div class="misi-header">
                            <div class="misi-icon-wrap"><i class="fas fa-rocket"></i></div>
                            <div>
                                <div class="misi-header-title">Misi Kami</div>
                                <div class="misi-header-sub"><?= count($misi_list) ?> Poin Misi</div>
                            </div>
                        </div>
                        <?php if (empty($misi_list)): ?>
                        <p class="text-muted">Misi belum diisi.</p>
                        <?php else: ?>
                        <?php foreach ($misi_list as $i => $m): ?>
                        <div class="misi-item" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
                            <div class="misi-num"><?= $i + 1 ?></div>
                            <div class="misi-text"><?= htmlspecialchars($m['content']) ?></div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
     PRODUCTS
============================================================ -->
    <?php if (!empty($categories)): ?>
    <section id="products">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <div class="section-badge gold"><i class="fas fa-briefcase"></i> Yang Kami Tawarkan</div>
                <h2 class="section-title">Layanan & <span class="accent">Bisnis</span></h2>
                <div class="section-line center"></div>
                <p class="section-desc" style="max-width:500px;margin:0 auto">
                    Solusi komprehensif untuk mendukung pertumbuhan bisnis Anda
                </p>
            </div>
            <div class="row g-4">
                <?php foreach ($categories as $i => $cat): ?>
                <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
                    <div class="product-card">
                        <?php if (!empty($cat['images'])): ?>
                        <div class="product-img-wrap">
                            <?php if (count($cat['images']) > 1): ?>
                            <div class="swiper product-swiper-<?= $cat['id'] ?>" style="height:220px">
                                <div class="swiper-wrapper">
                                    <?php foreach ($cat['images'] as $img): ?>
                                    <div class="swiper-slide">
                                        <img src="<?= BASE_URL ?>/uploads/<?= $img['image'] ?>"
                                            style="width:100%;height:220px;object-fit:cover"
                                            alt="<?= htmlspecialchars($cat['name']) ?>">
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="swiper-pagination"></div>
                            </div>
                            <div class="product-img-count">
                                <i class="fas fa-images me-1"></i><?= count($cat['images']) ?>
                            </div>
                            <?php else: ?>
                            <img src="<?= BASE_URL ?>/uploads/<?= $cat['images'][0]['image'] ?>"
                                alt="<?= htmlspecialchars($cat['name']) ?>">
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                        <div class="product-no-img">
                            <i class="fas fa-briefcase fa-2x"></i>
                            <span style="font-size:.82rem">Tidak ada gambar</span>
                        </div>
                        <?php endif; ?>
                        <div class="product-body">
                            <div class="product-cat-badge"><i class="fas fa-tag me-1"></i>Layanan</div>
                            <h5 class="product-name"><?= htmlspecialchars($cat['name']) ?></h5>
                            <p class="product-desc"><?= htmlspecialchars($cat['description'] ?? '') ?></p>
                        </div>
                        <?php if (!empty($cat['images']) && count($cat['images']) > 1): ?>
                        <div class="product-footer">
                            <div class="product-thumbs">
                                <?php foreach (array_slice($cat['images'], 0, 3) as $img): ?>
                                <img src="<?= BASE_URL ?>/uploads/<?= $img['image'] ?>" alt="thumb">
                                <?php endforeach; ?>
                                <?php if (count($cat['images']) > 3): ?>
                                <div class="product-more">+<?= count($cat['images']) - 3 ?></div>
                                <?php endif; ?>
                            </div>
                            <span style="font-size:.75rem;color:var(--gray)"><?= count($cat['images']) ?> Foto</span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ============================================================
     PROJECTS
============================================================ -->
    <?php if (!empty($projects)): ?>
    <section id="projects">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <div class="section-badge"><i class="fas fa-hard-hat"></i> Portofolio</div>
                <h2 class="section-title">Riwayat <span class="accent">Pekerjaan</span></h2>
                <div class="section-line center"></div>
                <p class="section-desc" style="max-width:500px;margin:0 auto">
                    Proyek yang kami selesaikan dengan dedikasi dan profesionalisme
                </p>
            </div>

            <!-- Filter -->
            <div class="filter-wrap" data-aos="fade-up" data-aos-delay="100">
                <button class="filter-pill active" data-filter="all">
                    <i class="fas fa-th"></i>Semua (<?= count($projects) ?>)
                </button>
                <button class="filter-pill" data-filter="selesai">
                    <i class="fas fa-check"></i>Selesai (<?= $done ?>)
                </button>
                <button class="filter-pill" data-filter="on_progress">
                    <i class="fas fa-clock"></i>On Progress (<?= $ongoing ?>)
                </button>
            </div>

            <div class="row g-4" id="projectGrid">
                <?php foreach ($projects as $i => $p): ?>
                <div class="col-sm-6 col-lg-4 project-item" data-status="<?= $p['status'] ?>" data-aos="fade-up"
                    data-aos-delay="<?= ($i % 3) * 80 ?>">
                    <div class="project-card">
                        <div class="project-img-wrap">
                            <?php if (!empty($p['image'])): ?>
                            <img src="<?= BASE_URL ?>/uploads/<?= $p['image'] ?>"
                                alt="<?= htmlspecialchars($p['project_name']) ?>">
                            <?php else: ?>
                            <div class="project-no-img">
                                <i class="fas fa-hard-hat fa-3x"></i>
                            </div>
                            <?php endif; ?>

                            <?php if ($p['status'] === 'selesai'): ?>
                            <div class="project-status selesai">
                                <i class="fas fa-check"></i>
                                <span>Selesai</span>
                            </div>
                            <?php else: ?>
                            <div class="project-status progress">
                                <i class="fas fa-clock"></i>
                                <span>On Progress</span>
                            </div>
                            <?php endif; ?>

                            <div class="project-year-badge">
                                <i class="fas fa-calendar me-1"></i><?= $p['year'] ?>
                            </div>
                        </div>
                        <div class="project-body">
                            <?php if (!empty($p['client'])): ?>
                            <div class="project-client">
                                <i class="fas fa-building"></i>
                                <?= htmlspecialchars($p['client']) ?>
                            </div>
                            <?php endif; ?>
                            <h5 class="project-name"><?= htmlspecialchars($p['project_name']) ?></h5>
                            <?php if (!empty($p['description'])): ?>
                            <p class="project-desc">
                                <?= htmlspecialchars(mb_strimwidth($p['description'], 0, 110, '...')) ?>
                            </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ============================================================
     CLIENTS
============================================================ -->
    <?php if (!empty($clients)): ?>
    <section id="clients">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <div class="section-badge"><i class="fas fa-handshake"></i> Kepercayaan</div>
                <h2 class="section-title">Klien <span class="accent">Kami</span></h2>
                <div class="section-line center"></div>
                <p class="section-desc" style="max-width:500px;margin:0 auto">
                    Perusahaan terkemuka yang mempercayakan proyek mereka kepada kami
                </p>
            </div>
            <div class="clients-track-wrap" data-aos="fade-up" data-aos-delay="100">
                <div class="clients-track">
                    <?php
                        $allClients = array_merge($clients, $clients);
                        foreach ($allClients as $c): ?>
                    <div class="client-logo-card" title="<?= htmlspecialchars($c['name']) ?>">
                        <?php if (!empty($c['logo'])): ?>
                        <img src="<?= BASE_URL ?>/uploads/<?= $c['logo'] ?>" alt="<?= htmlspecialchars($c['name']) ?>">
                        <?php else: ?>
                        <div class="client-name-text"><?= htmlspecialchars($c['name']) ?></div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="text-center mt-4" data-aos="fade-up">
                <p style="color:var(--gray);font-size:.85rem">
                    <i class="fas fa-users me-2 text-primary"></i>
                    Dipercaya <strong style="color:var(--primary)"><?= count($clients) ?>+</strong>
                    perusahaan di seluruh Indonesia
                </p>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ============================================================
     CONTACT
============================================================ -->
    <section id="contact">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <div class="section-badge" style="background:rgba(232,160,32,.15);color:var(--accent2)">
                    <i class="fas fa-paper-plane"></i> Hubungi Kami
                </div>
                <h2 class="section-title" style="color:#fff">
                    Mari
                    <span style="background:var(--gold);-webkit-background-clip:text;
                             -webkit-text-fill-color:transparent;background-clip:text">
                        Berkolaborasi
                    </span>
                </h2>
                <div class="section-line center"></div>
                <p style="color:rgba(255,255,255,.5);max-width:460px;margin:0 auto;font-size:.97rem">
                    Siap membantu mewujudkan proyek Anda. Hubungi kami sekarang!
                </p>
            </div>

            <div class="row g-4">
                <?php if (!empty($contact['address'])): ?>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="contact-card">
                        <div class="contact-icon-wrap"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="contact-label">Alamat Kantor</div>
                        <div class="contact-value"><?= nl2br(htmlspecialchars($contact['address'])) ?></div>
                    </div>
                </div>
                <?php endif; ?>
                <?php if (!empty($contact['phone'])): ?>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="contact-card">
                        <div class="contact-icon-wrap"><i class="fas fa-phone-alt"></i></div>
                        <div class="contact-label">Telepon</div>
                        <div class="contact-value">
                            <a href="tel:<?= htmlspecialchars($contact['phone']) ?>">
                                <?= htmlspecialchars($contact['phone']) ?>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <?php if (!empty($contact['email'])): ?>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="contact-card">
                        <div class="contact-icon-wrap"><i class="fas fa-envelope"></i></div>
                        <div class="contact-label">Email</div>
                        <div class="contact-value">
                            <a href="mailto:<?= htmlspecialchars($contact['email']) ?>">
                                <?= htmlspecialchars($contact['email']) ?>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($contact['maps_embed'])): ?>
        <div class="maps-wrap mt-5" data-aos="fade-up">
            <?= $contact['maps_embed'] ?>
        </div>
        <?php endif; ?>
    </section>

    <!-- ============================================================
     FOOTER
============================================================ -->
    <footer>
        <div class="container">
            <div class="footer-top">
                <div class="footer-brand">
                    <?php if (!empty($hero['logo'])): ?>
                    <img src="<?= BASE_URL ?>/uploads/<?= $hero['logo'] ?>" alt="Logo" class="footer-logo">
                    <?php endif; ?>
                    <div>
                        <div class="footer-brand-name"><?= htmlspecialchars($company) ?></div>
                        <div class="footer-brand-tagline"><?= htmlspecialchars($tagline) ?></div>
                    </div>
                </div>
                <div class="footer-links">
                    <a href="#hero">Beranda</a>
                    <a href="#about">Tentang</a>
                    <a href="#vision">Visi & Misi</a>
                    <a href="#products">Layanan</a>
                    <a href="#projects">Proyek</a>
                    <a href="#clients">Klien</a>
                    <a href="#contact">Kontak</a>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="footer-copy">
                    &copy; <?= date('Y') ?> <span><?= htmlspecialchars($company) ?></span>.
                    All Rights Reserved.
                </div>
                <div class="footer-made">
                    Dibangun dengan <span style="color:#e25555">♥</span> untuk Indonesia
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Buttons -->
    <div class="float-wrap">
        <?php if (!empty($contact['phone'])): ?>
        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $contact['phone']) ?>" class="float-btn wa-btn"
            target="_blank" title="WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
        <?php endif; ?>
        <button class="float-btn" id="scrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="Ke atas">
            <i class="fas fa-chevron-up"></i>
        </button>
    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

    <script>
    /* ── PRELOADER ── */
    window.addEventListener('load', () => {
        setTimeout(() => document.getElementById('preloader').classList.add('hide'), 700);
    });

    /* ── AOS ── */
    AOS.init({
        duration: 720,
        easing: 'ease-out',
        once: true,
        offset: 50
    });

    /* ── NAVBAR SCROLL ── */
    const mainNav = document.getElementById('mainNav');
    const scrollTop = document.getElementById('scrollTop');

    window.addEventListener('scroll', () => {
        const y = window.scrollY;
        mainNav.classList.toggle('scrolled', y > 70);
        scrollTop.classList.toggle('show', y > 300);

        // Active nav link
        let current = '';
        document.querySelectorAll('section[id]').forEach(s => {
            if (y >= s.offsetTop - 130) current = s.id;
        });
        document.querySelectorAll('.nav-link-custom').forEach(l => {
            l.classList.toggle('active', l.getAttribute('href') === '#' + current);
        });
    });

    /* ── HAMBURGER MENU ── */
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobileMenu');

    hamburger.addEventListener('click', () => {
        const isOpen = mobileMenu.classList.toggle('open');
        hamburger.classList.toggle('open', isOpen);
    });

    document.querySelectorAll('[data-mobile-link]').forEach(link => {
        link.addEventListener('click', () => {
            mobileMenu.classList.remove('open');
            hamburger.classList.remove('open');
        });
    });

    /* ── COUNTER ── */
    function animateCount(el, target) {
        let val = 0;
        const step = Math.max(1, Math.ceil(target / 60));
        const t = setInterval(() => {
            val += step;
            if (val >= target) {
                el.textContent = target;
                clearInterval(t);
            } else {
                el.textContent = val;
            }
        }, 20);
    }

    const countObs = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting && !e.target.dataset.done) {
                e.target.dataset.done = '1';
                animateCount(e.target, parseInt(e.target.dataset.target));
            }
        });
    }, {
        threshold: .5
    });

    document.querySelectorAll('.counter, .counter-anim').forEach(el => countObs.observe(el));

    /* ── PROJECT FILTER ── */
    document.querySelectorAll('.filter-pill').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.filter-pill').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;
            document.querySelectorAll('.project-item').forEach(item => {
                const show = filter === 'all' || item.dataset.status === filter;
                item.style.transition = 'opacity .3s, transform .3s';
                if (show) {
                    item.style.display = '';
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'translateY(0)';
                    }, 10);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'translateY(16px)';
                    setTimeout(() => item.style.display = 'none', 300);
                }
            });
        });
    });

    /* ── SWIPER ── */
    document.querySelectorAll('[class*="product-swiper-"]').forEach(el => {
        new Swiper(el, {
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false
            },
            pagination: {
                el: el.querySelector('.swiper-pagination'),
                clickable: true
            },
        });
    });

    /* ── SMOOTH SCROLL ── */
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    </script>
    <!-- AUTO RELOAD SCRIPT -->
    <script>
    (function() {
        'use strict';

        const API_URL = '<?= BASE_URL ?>/portal/api.php';
        const INTERVAL = 3000; // cek setiap 3 detik

        let currentHash = null;
        let isReloading = false;
        let errorCount = 0;
        const MAX_ERRORS = 5;

        /* ── Buat Indikator UI ── */
        function createIndicator() {
            const wrap = document.createElement('div');
            wrap.id = 'auto-reload-indicator';
            wrap.style.cssText = `
            position: fixed;
            bottom: 88px;
            left: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 0;
            pointer-events: none;
        `;

            const badge = document.createElement('div');
            badge.id = 'ar-badge';
            badge.style.cssText = `
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(10,35,66,0.88);
            color: #fff;
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            font-family: 'Segoe UI', sans-serif;
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 4px 16px rgba(0,0,0,0.25);
            transition: all 0.3s ease;
            white-space: nowrap;
            pointer-events: auto;
            cursor: default;
        `;

            const dot = document.createElement('span');
            dot.id = 'ar-dot';
            dot.style.cssText = `
            width: 7px; height: 7px;
            border-radius: 50%;
            display: inline-block;
            flex-shrink: 0;
            background: #22c55e;
            transition: background 0.3s;
        `;

            const label = document.createElement('span');
            label.id = 'ar-label';
            label.textContent = 'Live Update';

            const time = document.createElement('span');
            time.id = 'ar-time';
            time.style.cssText = `
            color: rgba(255,255,255,0.4);
            font-size: 0.62rem;
        `;

            badge.appendChild(dot);
            badge.appendChild(label);
            badge.appendChild(time);
            wrap.appendChild(badge);
            document.body.appendChild(wrap);

            /* CSS Animasi */
            const style = document.createElement('style');
            style.textContent = `
            @keyframes arPulse {
                0%,100% { opacity:1; transform:scale(1); box-shadow:0 0 0 0 rgba(34,197,94,0.4); }
                50%      { opacity:.5; transform:scale(.8); box-shadow:0 0 0 4px rgba(34,197,94,0); }
            }
            @keyframes arChecking {
                0%,100% { opacity:1; }
                50%      { opacity:.3; }
            }
            @keyframes arReload {
                0%   { transform:scale(1); }
                50%  { transform:scale(1.15); }
                100% { transform:scale(1); }
            }
            @keyframes arFlash {
                0%   { background: rgba(232,160,32,0.95); }
                100% { background: rgba(10,35,66,0.88); }
            }
            #ar-dot.pulse    { animation: arPulse 2s ease infinite; }
            #ar-dot.checking { animation: arChecking 0.6s ease infinite; }
            #ar-badge.reload { animation: arReload 0.4s ease, arFlash 0.8s ease; }
        `;
            document.head.appendChild(style);
        }

        /* ── Set Status Indikator ── */
        function setStatus(state, info) {
            const dot = document.getElementById('ar-dot');
            const label = document.getElementById('ar-label');
            const time = document.getElementById('ar-time');
            const badge = document.getElementById('ar-badge');

            if (!dot) return;

            dot.className = '';
            badge.className = '';

            switch (state) {
                case 'idle':
                    dot.style.background = '#22c55e';
                    dot.classList.add('pulse');
                    label.textContent = 'Live Update';
                    time.textContent = info ? ' · ' + info : '';
                    break;

                case 'checking':
                    dot.style.background = '#f59e0b';
                    dot.classList.add('checking');
                    label.textContent = 'Checking...';
                    time.textContent = '';
                    break;

                case 'updated':
                    dot.style.background = '#e8a020';
                    badge.classList.add('reload');
                    label.textContent = 'Data berubah!';
                    time.textContent = '';
                    break;

                case 'error':
                    dot.style.background = '#ef4444';
                    label.textContent = 'Koneksi error';
                    time.textContent = info ? ' (' + info + 'x)' : '';
                    break;

                case 'offline':
                    dot.style.background = '#6b7280';
                    label.textContent = 'Offline';
                    time.textContent = '';
                    break;
            }
        }

        /* ── Toast Notifikasi ── */
        function showToast(message) {
            const existing = document.getElementById('ar-toast');
            if (existing) existing.remove();

            const toast = document.createElement('div');
            toast.id = 'ar-toast';
            toast.style.cssText = `
            position: fixed;
            bottom: 140px;
            left: 20px;
            background: rgba(232,160,32,0.95);
            color: #0a2342;
            padding: 10px 18px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 700;
            z-index: 9999;
            font-family: 'Segoe UI', sans-serif;
            box-shadow: 0 8px 24px rgba(232,160,32,0.4);
            display: flex;
            align-items: center;
            gap: 8px;
            animation: toastIn 0.3s ease;
            backdrop-filter: blur(10px);
        `;
            toast.innerHTML = `
            <i style="font-size:0.9rem">🔄</i>
            ${message}
        `;

            document.head.insertAdjacentHTML('beforeend', `
            <style>
            @keyframes toastIn {
                from { opacity:0; transform:translateY(10px); }
                to   { opacity:1; transform:translateY(0); }
            }
            @keyframes toastOut {
                from { opacity:1; transform:translateY(0); }
                to   { opacity:0; transform:translateY(10px); }
            }
            </style>
        `);

            document.body.appendChild(toast);

            // Auto remove
            setTimeout(() => {
                toast.style.animation = 'toastOut 0.3s ease forwards';
                setTimeout(() => toast.remove(), 300);
            }, 2500);
        }

        /* ── Overlay saat Reload ── */
        function showReloadOverlay() {
            const overlay = document.createElement('div');
            overlay.style.cssText = `
            position: fixed;
            inset: 0;
            background: rgba(10,35,66,0.6);
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
            animation: fadeIn 0.2s ease;
        `;
            overlay.innerHTML = `
            <div style="
                background: white;
                border-radius: 16px;
                padding: 32px 40px;
                text-align: center;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            ">
                <div style="
                    width: 48px; height: 48px;
                    border: 4px solid #e8edf5;
                    border-top-color: #e8a020;
                    border-radius: 50%;
                    animation: spin 0.8s linear infinite;
                    margin: 0 auto 16px;
                "></div>
                <div style="font-weight:700;color:#0a2342;font-size:1rem;">
                    Data diperbarui!
                </div>
                <div style="color:#6b7280;font-size:0.82rem;margin-top:6px;">
                    Memuat ulang halaman...
                </div>
            </div>
        `;

            document.head.insertAdjacentHTML('beforeend', `
            <style>
            @keyframes fadeIn { from{opacity:0} to{opacity:1} }
            @keyframes spin   { to{transform:rotate(360deg)} }
            </style>
        `);

            document.body.appendChild(overlay);
        }

        /* ── Fungsi Cek API ── */
        function checkForUpdates() {
            if (isReloading) return;

            // Offline check
            if (!navigator.onLine) {
                setStatus('offline');
                return;
            }

            setStatus('checking');

            fetch(API_URL + '?_t=' + Date.now(), {
                    method: 'GET',
                    cache: 'no-store',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => {
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    return res.json();
                })
                .then(data => {
                    errorCount = 0; // reset error

                    if (data.status !== 'ok') {
                        setStatus('error', errorCount);
                        return;
                    }

                    const newHash = data.hash;

                    if (currentHash === null) {
                        // Pertama kali - simpan hash
                        currentHash = newHash;
                        setStatus('idle', formatTime(data.time));
                        console.log('%c[Live Update] Aktif - Hash: ' + newHash.substring(0, 8) + '...',
                            'color:#22c55e;font-weight:bold');

                    } else if (newHash !== currentHash) {
                        // Hash berubah = ada data baru!
                        console.log('%c[Live Update] Perubahan terdeteksi!', 'color:#e8a020;font-weight:bold');
                        console.log('Hash lama:', currentHash.substring(0, 8));
                        console.log('Hash baru:', newHash.substring(0, 8));

                        isReloading = true;
                        setStatus('updated');
                        showToast('Data diperbarui, memuat ulang...');

                        setTimeout(() => {
                            showReloadOverlay();
                            setTimeout(() => window.location.reload(), 500);
                        }, 800);

                    } else {
                        // Tidak ada perubahan
                        setStatus('idle', formatTime(data.time));
                    }
                })
                .catch(err => {
                    errorCount++;
                    console.warn('[Live Update] Error:', err.message);

                    if (errorCount >= MAX_ERRORS) {
                        setStatus('offline');
                    } else {
                        setStatus('error', errorCount);
                    }
                });
        }

        /* ── Format Waktu ── */
        function formatTime(datetime) {
            if (!datetime) return '';
            const d = new Date(datetime.replace(' ', 'T'));
            return d.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
        }

        /* ── Online/Offline Event ── */
        window.addEventListener('online', () => {
            errorCount = 0;
            checkForUpdates();
        });
        window.addEventListener('offline', () => setStatus('offline'));

        /* ── Visibility Change (tab aktif) ── */
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden && !isReloading) {
                checkForUpdates();
            }
        });

        /* ── Init ── */
        createIndicator();
        checkForUpdates();
        setInterval(checkForUpdates, INTERVAL);

    })();
    </script>
</body>

</html>