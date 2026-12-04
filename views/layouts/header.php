<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'BodyFit Gym') ?> – BodyFit Gym</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('vendor/fontawesome/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <script src="<?= asset('vendor/sweetalert2/sweetalert2.all.min.js') ?>"></script>
</head>
<?php $showNav = isLoggedIn() && empty($authLayout); ?>
<body class="<?= $showNav ? '' : 'auth-body' ?>">

<?php if ($showNav):
    $user    = $_SESSION['user'] ?? [];
    $name    = $user['full_name'] ?? 'User';
    $initial = strtoupper(substr($name, 0, 1));
    $role    = isAdmin() ? 'Admin' : 'Member';
    $current = trim($_GET['url'] ?? '', '/');

    // Topbar title + icon per route (falls back to the controller's $title)
    $topbarMap = [
        'admin/dashboard'        => ['Admin Dashboard',  'fa-gauge'],
        'admin/members'          => ['Members',          'fa-users'],
        'admin/addMember'        => ['Add Member',       'fa-user-plus'],
        'admin/editMember'       => ['Edit Member',      'fa-user-pen'],
        'admin/memberships'      => ['Memberships',      'fa-id-card'],
        'admin/assignMembership' => ['Assign Membership','fa-id-card-clip'],
        'admin/plans'            => ['Membership Plans', 'fa-list-check'],
        'admin/addPlan'          => ['Add Plan',         'fa-clipboard-list'],
        'admin/editPlan'         => ['Edit Plan',        'fa-clipboard-list'],
        'admin/payments'         => ['Payment History',  'fa-money-bill-wave'],
        'admin/attendance'       => ['Attendance Logs',  'fa-calendar-check'],
        'member/dashboard'       => ['My Dashboard',     'fa-gauge'],
        'member/membership'      => ['My Membership',    'fa-id-card'],
        'member/payments'        => ['My Payment History','fa-receipt'],
        'member/attendance'      => ['My Attendance',    'fa-calendar-check'],
        'member/profile'         => ['My Profile',       'fa-user-pen'],
    ];
    $routeKey = implode('/', array_slice(explode('/', $current), 0, 2));
    [$topTitle, $topIcon] = $topbarMap[$routeKey] ?? [($title ?? 'BodyFit Gym'), 'fa-dumbbell'];
?>

<div class="sidebar-toggle">
    <button onclick="document.querySelector('.sidebar').classList.toggle('open')" aria-label="Menu">
        <i class="fas fa-bars"></i>
    </button>
    <span class="brand-label">BodyFit <strong>Gym</strong></span>
</div>

<aside class="sidebar">
    <div class="sidebar-brand">
        <span class="brand-dot"></span>
        <span>BodyFit <strong>Gym</strong></span>
    </div>

    <nav class="sidebar-nav">
        <?php if (isAdmin()): ?>

            <a href="<?= url('admin/dashboard') ?>"
               class="sidebar-link <?= $current === 'admin/dashboard' ? 'active' : '' ?>">
                <i class="fas fa-gauge"></i> Dashboard
            </a>
            <a href="<?= url('admin/members') ?>"
               class="sidebar-link <?= (
                   $current === 'admin/members' ||
                   $current === 'admin/addMember' ||
                   preg_match('#^admin/editMember#', $current) ||
                   preg_match('#^admin/deleteMember#', $current)
               ) ? 'active' : '' ?>">
                <i class="fas fa-users"></i> Members
            </a>
            <a href="<?= url('admin/memberships') ?>"
               class="sidebar-link <?= (
                   $current === 'admin/memberships' ||
                   $current === 'admin/assignMembership' ||
                   preg_match('#^admin/suspendMembership#', $current) ||
                   preg_match('#^admin/activateMembership#', $current)
               ) ? 'active' : '' ?>">
                <i class="fas fa-id-card"></i> Memberships
            </a>
            <a href="<?= url('admin/plans') ?>"
               class="sidebar-link <?= (
                   $current === 'admin/plans' ||
                   $current === 'admin/addPlan' ||
                   preg_match('#^admin/editPlan#', $current) ||
                   preg_match('#^admin/deletePlan#', $current)
               ) ? 'active' : '' ?>">
                <i class="fas fa-list-check"></i> Plans
            </a>
            <a href="<?= url('admin/payments') ?>"
               class="sidebar-link <?= $current === 'admin/payments' ? 'active' : '' ?>">
                <i class="fas fa-money-bill-wave"></i> Payments
            </a>
            <a href="<?= url('admin/attendance') ?>"
               class="sidebar-link <?= (
                   $current === 'admin/attendance' ||
                   $current === 'admin/checkin' ||
                   preg_match('#^admin/checkout#', $current)
               ) ? 'active' : '' ?>">
                <i class="fas fa-calendar-check"></i> Attendance
            </a>

        <?php else: ?>

            <a href="<?= url('member/dashboard') ?>"
               class="sidebar-link <?= $current === 'member/dashboard' ? 'active' : '' ?>">
                <i class="fas fa-gauge"></i> Dashboard
            </a>
            <a href="<?= url('member/membership') ?>"
               class="sidebar-link <?= $current === 'member/membership' ? 'active' : '' ?>">
                <i class="fas fa-id-card"></i> My Membership
            </a>
            <a href="<?= url('member/payments') ?>"
               class="sidebar-link <?= $current === 'member/payments' ? 'active' : '' ?>">
                <i class="fas fa-receipt"></i> My Payments
            </a>
            <a href="<?= url('member/attendance') ?>"
               class="sidebar-link <?= $current === 'member/attendance' ? 'active' : '' ?>">
                <i class="fas fa-calendar-check"></i> My Attendance
            </a>
            <a href="<?= url('member/profile') ?>"
               class="sidebar-link <?= $current === 'member/profile' ? 'active' : '' ?>">
                <i class="fas fa-user"></i> My Profile
            </a>

        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-avatar <?= isAdmin() ? '' : 'member' ?>"><?= e($initial) ?></div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name"><?= e($name) ?></div>
                <div class="sidebar-user-role"><?= isAdmin() ? 'Admin' : 'Member' ?></div>
            </div>
        </div>
        <a href="<?= url('auth/logout') ?>" class="sidebar-logout">
            <i class="fas fa-arrow-left"></i> Logout
        </a>
    </div>
</aside>

<div class="main-wrapper">
    <header class="topbar">
        <div class="topbar-title"><i class="fas <?= e($topIcon) ?>"></i> <?= e($topTitle) ?></div>
        <div class="topbar-avatar"><i class="fas fa-user"></i></div>
    </header>
    <main class="main-content with-nav">

<?php else: ?>
<main class="main-content auth-main" style="padding:0">
<?php endif; ?>
