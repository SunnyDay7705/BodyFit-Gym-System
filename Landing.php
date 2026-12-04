<?php
/**
 * Landing Page - Public facing, no login required
 * Shows gym info and live membership plans from database
 * Loaded first when visiting the site root
 */
if (!defined('ROOT')) {
    define('ROOT', __DIR__ . '/');
}

$protocol  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host      = $_SERVER['HTTP_HOST'];
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
$base      = rtrim($scriptDir, '/\\') . '/';
define('BASE_URL', $protocol . '://' . $host . $base);

require_once ROOT . 'config/database.php';
require_once ROOT . 'config/config.php';
require_once ROOT . 'autoload.php';

$planModel = new PlanModel();
$plans     = $planModel->getAll();
usort($plans, fn($a, $b) => $a['duration_days'] <=> $b['duration_days']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BodyFit Gym – Sogod</title>
    <meta name="description" content="BodyFit Gym – Flexible membership plans, modern equipment, and a community that keeps you going. Located in Canlaon City.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --black:     #1d1030;
            --dark:      #241438;
            --card:      #2b1a45;
            --card2:     #352353;
            --border:    rgba(162,89,240,0.12);
            --border2:   rgba(255,255,255,0.06);
            --green:     #a259f0;
            --green-dim: rgba(162,89,240,0.08);
            --green-mid: #8b3fe0;
            --text:      #f4eefc;
            --muted:     #b6a5d4;
            --subtle:    #cdbfe6;
            --radius:    8px;
            --radius-lg: 14px;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            background: var(--black);
            color: var(--text);
            font-family: 'Barlow', sans-serif;
            font-size: 15px; line-height: 1.6;
            min-height: 100vh; overflow-x: hidden;
        }
        /* Grain */
        body::before {
            content: '';
            position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
            opacity: 0.4;
        }
        /* Nav */
        .nav {
            position: sticky; top: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 1rem 3rem;
            background: rgba(29,16,48,0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
        }
        .nav-logo {
            display: flex; align-items: center; gap: 10px;
            text-decoration: none; color: var(--text);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 22px; font-weight: 900;
            letter-spacing: 0.04em; text-transform: uppercase;
        }
        .logo-icon {
            width: 36px; height: 36px;
            background: var(--green); border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: #1d1030; font-size: 18px;
        }
        .logo-em { color: var(--green); }
        .nav-links { display: flex; gap: 8px; align-items: center; }
        .btn {
            padding: 9px 22px; border-radius: var(--radius);
            font-family: 'Barlow', sans-serif;
            font-size: 13px; font-weight: 600;
            cursor: pointer; text-decoration: none;
            display: inline-flex; align-items: center; gap: 7px;
            transition: all 0.18s ease; letter-spacing: 0.02em;
        }
        .btn-ghost { background: transparent; border: 1px solid var(--border2); color: var(--subtle); }
        .btn-ghost:hover { border-color: var(--green); color: var(--green); }
        .btn-primary { background: var(--green); border: 1px solid var(--green); color: #1d1030; font-weight: 700; }
        .btn-primary:hover { background: var(--green-mid); border-color: var(--green-mid); }
        .btn-outline { background: transparent; border: 1px solid rgba(162,89,240,0.3); color: var(--green); }
        .btn-outline:hover { background: var(--green-dim); }
        .btn-lg { padding: 13px 34px; font-size: 15px; }
        /* Hero */
        .hero {
            position: relative; min-height: 88vh;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            text-align: center; padding: 6rem 2rem 4rem;
            overflow: hidden;
        }
        .hero-glow {
            position: absolute; top: -10%; left: 50%; transform: translateX(-50%);
            width: 900px; height: 700px;
            background: radial-gradient(ellipse at 50% 30%, rgba(162,89,240,0.13) 0%, rgba(162,89,240,0.04) 40%, transparent 70%);
            pointer-events: none;
        }
        .hero-grid {
            position: absolute; inset: 0; pointer-events: none;
            background-image: linear-gradient(rgba(162,89,240,0.04) 1px, transparent 1px), linear-gradient(90deg, rgba(162,89,240,0.04) 1px, transparent 1px);
            background-size: 60px 60px;
            mask-image: radial-gradient(ellipse 80% 60% at 50% 40%, black, transparent);
        }
        .hero-content { position: relative; z-index: 1; max-width: 780px; }
        .hero-eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 12px; font-weight: 700;
            letter-spacing: 0.15em; text-transform: uppercase;
            color: var(--green);
            background: rgba(162,89,240,0.08); border: 1px solid rgba(162,89,240,0.2);
            padding: 5px 16px; border-radius: 20px; margin-bottom: 2rem;
            animation: fadeUp 0.6s ease both;
        }
        .dot { width: 6px; height: 6px; background: var(--green); border-radius: 50%; animation: blink 2s ease infinite; }
        @keyframes blink { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:0.4;transform:scale(0.6)} }
        .hero h1 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(52px, 10vw, 96px); font-weight: 900;
            line-height: 0.95; letter-spacing: -0.01em; text-transform: uppercase;
            margin-bottom: 1.5rem; animation: fadeUp 0.6s 0.1s ease both;
        }
        .h1-stroke { -webkit-text-stroke: 1px rgba(162,89,240,0.5); color: transparent; display: block; }
        .h1-accent { color: var(--green); display: block; }
        .hero-desc {
            font-size: 17px; color: var(--subtle); max-width: 480px;
            margin: 0 auto 2.5rem; line-height: 1.7; font-weight: 300;
            animation: fadeUp 0.6s 0.2s ease both;
        }
        .hero-cta { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; animation: fadeUp 0.6s 0.3s ease both; }
        @keyframes fadeUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
        .scroll-hint {
            position: absolute; bottom: 2rem; left: 50%; transform: translateX(-50%);
            display: flex; flex-direction: column; align-items: center; gap: 6px;
            color: var(--muted); font-size: 11px; letter-spacing: 0.1em; text-transform: uppercase;
            animation: fadeUp 0.6s 0.8s ease both;
        }
        .scroll-hint i { animation: bounce 1.6s ease infinite; }
        @keyframes bounce { 0%,100%{transform:translateY(0)} 50%{transform:translateY(5px)} }
        /* Stats */
        .stats-bar {
            display: grid; grid-template-columns: repeat(3, 1fr);
            border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);
            background: rgba(43,26,69,0.6);
        }
        .stat-item { padding: 2rem; text-align: center; border-right: 1px solid var(--border); }
        .stat-item:last-child { border-right: none; }
        .stat-num {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 42px; font-weight: 900; color: var(--green);
            letter-spacing: -0.02em; line-height: 1;
        }
        .stat-lbl { font-size: 11px; color: var(--muted); margin-top: 4px; text-transform: uppercase; letter-spacing: 0.08em; }
        /* Section */
        .section { padding: 5rem 3rem; max-width: 1200px; margin: 0 auto; }
        .section-label {
            display: flex; align-items: center; gap: 10px;
            font-family: 'Barlow Condensed', sans-serif; font-size: 11px; font-weight: 700;
            letter-spacing: 0.15em; text-transform: uppercase; color: var(--green); margin-bottom: 12px;
        }
        .section-label::before { content: ''; display: inline-block; width: 28px; height: 2px; background: var(--green); border-radius: 2px; }
        .section-heading {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(32px, 5vw, 46px); font-weight: 800;
            line-height: 1.05; letter-spacing: -0.01em; text-transform: uppercase; margin-bottom: 10px;
        }
        .section-sub { font-size: 14px; color: var(--muted); margin-bottom: 3rem; font-weight: 300; }
        /* Plans */
        .plans-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1px; background: var(--border); border: 1px solid var(--border);
            border-radius: var(--radius-lg); overflow: hidden;
        }
        .plan-card { background: var(--card); padding: 2rem; position: relative; transition: background 0.2s; }
        .plan-card:hover { background: var(--card2); }
        .plan-card.featured { background: linear-gradient(135deg, rgba(162,89,240,0.1), rgba(162,89,240,0.04)); }
        .plan-badge {
            position: absolute; top: 1rem; right: 1rem;
            background: var(--green); color: #1d1030;
            font-size: 10px; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase;
            padding: 3px 10px; border-radius: 4px;
        }
        .plan-duration {
            font-family: 'Barlow Condensed', sans-serif; font-size: 11px; font-weight: 700;
            letter-spacing: 0.1em; text-transform: uppercase; color: var(--green); margin-bottom: 8px;
            display: flex; align-items: center; gap: 6px;
        }
        .plan-name {
            font-family: 'Barlow Condensed', sans-serif; font-size: 22px; font-weight: 800;
            letter-spacing: 0.02em; text-transform: uppercase; margin-bottom: 6px;
        }
        .plan-desc { font-size: 12px; color: var(--muted); margin-bottom: 1.75rem; line-height: 1.6; min-height: 40px; font-weight: 300; }
        .plan-price {
            font-family: 'Barlow Condensed', sans-serif; font-size: 46px; font-weight: 900;
            color: var(--green); line-height: 1; letter-spacing: -0.02em;
        }
        .plan-currency { font-size: 20px; vertical-align: super; margin-right: 2px; }
        .plan-divider { border: none; border-top: 1px solid var(--border); margin: 1.25rem 0; }
        .plan-feature { display: flex; align-items: center; gap: 8px; font-size: 12px; color: var(--subtle); }
        .plan-feature i { color: var(--green); font-size: 11px; }
        /* Steps */
        .steps-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 0; position: relative;
        }
        .steps-grid::before {
            content: ''; position: absolute; top: 28px; left: 0; right: 0; height: 1px;
            background: linear-gradient(90deg, transparent, var(--border), var(--border), transparent);
        }
        .step-item { padding: 0 1.5rem 0 0; position: relative; }
        .step-num {
            width: 56px; height: 56px; border: 1px solid var(--border); background: var(--card);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-family: 'Barlow Condensed', sans-serif; font-size: 22px; font-weight: 900; color: var(--green);
            margin-bottom: 1.5rem; position: relative; z-index: 1;
        }
        .step-title {
            font-family: 'Barlow Condensed', sans-serif; font-size: 18px; font-weight: 800;
            text-transform: uppercase; letter-spacing: 0.02em; margin-bottom: 6px;
        }
        .step-desc { font-size: 12px; color: var(--muted); line-height: 1.6; font-weight: 300; }
        /* Features */
        .features-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1px; background: var(--border); border: 1px solid var(--border);
            border-radius: var(--radius-lg); overflow: hidden;
        }
        .feature-item { background: var(--card); padding: 2rem; transition: background 0.2s; }
        .feature-item:hover { background: var(--card2); }
        .feature-icon {
            width: 44px; height: 44px; border: 1px solid rgba(162,89,240,0.2);
            background: rgba(162,89,240,0.06); border-radius: var(--radius);
            display: flex; align-items: center; justify-content: center;
            color: var(--green); font-size: 18px; margin-bottom: 1.25rem;
        }
        .feature-title {
            font-family: 'Barlow Condensed', sans-serif; font-size: 16px; font-weight: 800;
            text-transform: uppercase; letter-spacing: 0.03em; margin-bottom: 6px;
        }
        .feature-desc { font-size: 12px; color: var(--muted); line-height: 1.6; font-weight: 300; }
        /* Contact */
        .contact-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1px; background: var(--border); border: 1px solid var(--border);
            border-radius: var(--radius-lg); overflow: hidden;
        }
        .contact-item { background: var(--card); padding: 2rem; }
        .contact-icon {
            width: 44px; height: 44px; border: 1px solid rgba(162,89,240,0.2);
            background: rgba(162,89,240,0.06); border-radius: var(--radius);
            display: flex; align-items: center; justify-content: center;
            color: var(--green); font-size: 18px; margin-bottom: 1.25rem;
        }
        .contact-title {
            font-family: 'Barlow Condensed', sans-serif; font-size: 16px; font-weight: 800;
            text-transform: uppercase; letter-spacing: 0.03em; margin-bottom: 6px;
        }
        .contact-val { font-size: 13px; color: var(--subtle); line-height: 1.6; }
        /* CTA */
        .cta-section { padding: 0 3rem 5rem; }
        .cta-inner {
            background: linear-gradient(135deg, rgba(162,89,240,0.12), rgba(162,89,240,0.04));
            border: 1px solid rgba(162,89,240,0.2); border-radius: var(--radius-lg);
            padding: 3.5rem; display: grid; grid-template-columns: 1fr auto;
            align-items: center; gap: 3rem; position: relative; overflow: hidden;
        }
        .cta-inner::before {
            content: ''; position: absolute; right: -80px; top: -80px;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(162,89,240,0.12), transparent 70%);
        }
        .cta-heading {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(28px, 4vw, 44px); font-weight: 900; text-transform: uppercase;
            letter-spacing: -0.01em; line-height: 1.05; margin-bottom: 10px;
        }
        .cta-heading em { color: var(--green); font-style: normal; }
        .cta-sub { font-size: 14px; color: var(--subtle); font-weight: 300; }
        .cta-steps { display: flex; flex-direction: column; gap: 8px; min-width: 220px; position: relative; z-index: 1; }
        .cta-step {
            display: flex; align-items: center; gap: 12px;
            background: rgba(0,0,0,0.3); border: 1px solid rgba(162,89,240,0.1);
            border-radius: var(--radius); padding: 10px 14px;
        }
        .cta-step-num {
            width: 24px; height: 24px; flex-shrink: 0;
            background: var(--green); color: #1d1030; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Barlow Condensed', sans-serif; font-size: 13px; font-weight: 900;
        }
        .cta-step-text { font-size: 12px; color: #e9d5ff; font-weight: 500; }
        /* Footer */
        footer {
            border-top: 1px solid var(--border); padding: 2rem 3rem;
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;
        }
        .footer-logo {
            display: flex; align-items: center; gap: 10px; text-decoration: none; color: var(--text);
            font-family: 'Barlow Condensed', sans-serif; font-size: 20px; font-weight: 900;
            letter-spacing: 0.04em; text-transform: uppercase;
        }
        .footer-logo .logo-icon { width: 30px; height: 30px; font-size: 14px; }
        .footer-copy { font-size: 12px; color: var(--muted); }
        .footer-links { display: flex; gap: 20px; }
        .footer-links a { font-size: 12px; color: var(--muted); text-decoration: none; }
        .footer-links a:hover { color: var(--green); }
        /* Responsive */
        @media (max-width: 768px) {
            .nav { padding: 1rem 1.25rem; }
            .nav-links .btn-ghost { display: none; }
            .hero { min-height: 75vh; padding: 5rem 1.5rem 3rem; }
            .section { padding: 3.5rem 1.5rem; }
            .stats-bar { grid-template-columns: 1fr; }
            .stat-item { border-right: none; border-bottom: 1px solid var(--border); }
            .stat-item:last-child { border-bottom: none; }
            .steps-grid::before { display: none; }
            .step-item { padding: 0 0 2rem 0; }
            .cta-inner { grid-template-columns: 1fr; }
            .cta-section { padding: 0 1.5rem 3.5rem; }
            footer { padding: 1.5rem; flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>

<nav class="nav">
    <a href="#" class="nav-logo">
        <span class="logo-icon"><i class="fas fa-dumbbell"></i></span>
        <span><span class="logo-em">BODY</span>FIT</span>
    </a>
    <div class="nav-links">
        <a href="#plans" class="btn btn-ghost">Plans</a>
        <a href="#contact" class="btn btn-ghost">Contact</a>
        <a href="<?= BASE_URL ?>index.php?url=auth/login" class="btn btn-primary">
            <i class="fas fa-sign-in-alt"></i> Log in
        </a>
    </div>
</nav>

<section class="hero">
    <div class="hero-glow"></div>
    <div class="hero-grid"></div>
    <div class="hero-content">
        <div class="hero-eyebrow">
            <span class="dot"></span>
            Sogod
        </div>
        <h1>
            <span class="h1-stroke">TRAIN</span>
            <span class="h1-accent">HARDER.</span>
            LIVE BETTER.
        </h1>
        <p class="hero-desc">Flexible membership plans, modern equipment, and a community that keeps you going — every single day.</p>
        <div class="hero-cta">
            <a href="#plans" class="btn btn-primary btn-lg"><i class="fas fa-list"></i> View Plans</a>
            <a href="#contact" class="btn btn-outline btn-lg"><i class="fas fa-phone"></i> Contact Us</a>
        </div>
    </div>
    <div class="scroll-hint">
        <span>Scroll</span>
        <i class="fas fa-chevron-down"></i>
    </div>
</section>

<div class="stats-bar">
    <div class="stat-item">
        <div class="stat-num"><?= count($plans) ?>+</div>
        <div class="stat-lbl">Membership Plans</div>
    </div>
    <div class="stat-item">
        <div class="stat-num">200+</div>
        <div class="stat-lbl">Active Members</div>
    </div>
    <div class="stat-item">
        <div class="stat-num">5★</div>
        <div class="stat-lbl">Member Rating</div>
    </div>
</div>

<section class="section" id="plans">
    <p class="section-label">Pricing</p>
    <p class="section-heading">Choose Your Plan</p>
    <p class="section-sub">All plans include full gym access. Payment is done in person at our counter — no online transactions needed.</p>
    <div class="plans-grid">
        <?php foreach ($plans as $i => $plan): ?>
        <div class="plan-card <?= $i === 1 ? 'featured' : '' ?>">
            <?php if ($i === 1): ?><span class="plan-badge">Popular</span><?php endif; ?>
            <div class="plan-duration">
                <i class="fas fa-calendar-days"></i>
                <?= (int)$plan['duration_days'] ?> Days
            </div>
            <p class="plan-name"><?= htmlspecialchars($plan['name']) ?></p>
            <p class="plan-desc"><?= htmlspecialchars($plan['description'] ?? 'Full access to all gym facilities.') ?></p>
            <div class="plan-price">
                <span class="plan-currency">&#8369;</span><?= number_format((float)$plan['price'], 2) ?>
            </div>
            <hr class="plan-divider">
            <p class="plan-feature">
                <i class="fas fa-circle-check"></i>
                Full gym access included
            </p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="section" style="padding-top:0">
    <p class="section-label">Process</p>
    <p class="section-heading">Getting Started</p>
    <p class="section-sub">No online payment needed. Just walk in and we'll handle everything for you.</p>
    <div class="steps-grid">
        <div class="step-item">
            <div class="step-num">01</div>
            <p class="step-title">Visit Us</p>
            <p class="step-desc">Walk into the gym at any time during operating hours. No appointment needed.</p>
        </div>
        <div class="step-item">
            <div class="step-num">02</div>
            <p class="step-title">Pick a Plan</p>
            <p class="step-desc">Choose from any of our available membership plans based on your goals.</p>
        </div>
        <div class="step-item">
            <div class="step-num">03</div>
            <p class="step-title">Pay at Counter</p>
            <p class="step-desc">Pay in cash at our front desk — simple, secure, and instant.</p>
        </div>
        <div class="step-item">
            <div class="step-num">04</div>
            <p class="step-title">Start Training</p>
            <p class="step-desc">Our staff will set up your member account so you can track everything online.</p>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <p class="section-label">Why BodyFit</p>
    <p class="section-heading">Everything You Need</p>
    <p class="section-sub">Built for members who take their fitness seriously.</p>
    <div class="features-grid">
        <div class="feature-item">
            <div class="feature-icon"><i class="fas fa-clock"></i></div>
            <p class="feature-title">Attendance Tracking</p>
            <p class="feature-desc">Check in and out easily. View your full gym history from your member portal anytime.</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon"><i class="fas fa-id-card"></i></div>
            <p class="feature-title">Digital Membership</p>
            <p class="feature-desc">No physical cards needed. Your membership is managed fully online by our staff.</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon"><i class="fas fa-bell"></i></div>
            <p class="feature-title">Expiry Reminders</p>
            <p class="feature-desc">Know when your membership is about to expire so you never lose access.</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon"><i class="fas fa-receipt"></i></div>
            <p class="feature-title">Payment History</p>
            <p class="feature-desc">View all your past payments and membership records from your account dashboard.</p>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0" id="contact">
    <p class="section-label">Get in Touch</p>
    <p class="section-heading">Contact Us</p>
    <p class="section-sub">Have questions? Give us a call or visit us in person.</p>
    <div class="contact-grid">
        <div class="contact-item">
            <div class="contact-icon"><i class="fas fa-phone"></i></div>
            <p class="contact-title">Phone</p>
            <p class="contact-val">+63 912 345 6789</p>
        </div>
        <div class="contact-item">
            <div class="contact-icon"><i class="fas fa-comment-dots"></i></div>
            <p class="contact-title">Inquiries</p>
            <p class="contact-val">For membership questions, visit us in person or call during operating hours.</p>
        </div>
        <div class="contact-item">
            <div class="contact-icon"><i class="fas fa-door-open"></i></div>
            <p class="contact-title">Walk-ins Welcome</p>
            <p class="contact-val">No appointment needed. Our staff will assist you right away.</p>
        </div>
    </div>
</section>

<div class="cta-section">
    <div class="cta-inner">
        <div>
            <p class="cta-heading">Ready to <em>Join</em>?<br>Just Walk In.</p>
            <p class="cta-sub">Our staff will get you set up right away.<br>Payment is done in person — no online transactions needed.</p>
        </div>
        <div class="cta-steps">
            <div class="cta-step"><div class="cta-step-num">1</div><span class="cta-step-text">Visit us in person</span></div>
            <div class="cta-step"><div class="cta-step-num">2</div><span class="cta-step-text">Choose your plan</span></div>
            <div class="cta-step"><div class="cta-step-num">3</div><span class="cta-step-text">Pay at the counter</span></div>
            <div class="cta-step"><div class="cta-step-num">4</div><span class="cta-step-text">Get your account &amp; start!</span></div>
        </div>
    </div>
</div>

<footer>
    <a href="#" class="footer-logo">
        <span class="logo-icon"><i class="fas fa-dumbbell"></i></span>
        <span><span class="logo-em">BODY</span>FIT</span>
    </a>
    <div class="footer-links">
        <a href="#plans">Plans</a>
        <a href="#contact">Contact</a>
        <a href="<?= BASE_URL ?>index.php?url=auth/login">Member Login</a>
    </div>
    <p class="footer-copy">&copy; <?= date('Y') ?> BodyFit Gym. All rights reserved.</p>
</footer>

</body>
</html>
