<?php
require_once __DIR__ . '/auth.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportZone | Dominate the Field</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/sportzone/assets/components.css">
    
    <style>
        :root {
            --bg-color: #0F172A;
            --surface-1: rgba(23, 39, 69, 0.84);
            --surface-2: rgba(16, 30, 54, 0.9);
            --card-bg: var(--surface-1);
            --neon-cyan: #2dd4ff;
            --neon-lime: #22e6a8;
            --neon-magenta: #ff4fd8;
            --accent-blue: #38BDF8;
            --accent-green: #10B981;
            --text-main: #F8FAFC;
            --text-dim: #94A3B8;
            --nav-bg: rgba(10, 22, 48, 0.84);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background:
                linear-gradient(158deg, #06132d 0%, #08183a 45%, #06122c 100%);
            color: var(--text-main);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            inset: -25% -15% -25% -15%;
            z-index: -1;
            pointer-events: none;
            background:
                radial-gradient(circle at 12% 22%, rgba(56, 189, 248, 0.26), transparent 34%),
                radial-gradient(circle at 36% 14%, rgba(14, 116, 144, 0.2), transparent 30%),
                radial-gradient(circle at 58% 36%, rgba(37, 99, 235, 0.2), transparent 32%),
                radial-gradient(circle at 78% 22%, rgba(6, 182, 212, 0.18), transparent 30%),
                radial-gradient(circle at 68% 72%, rgba(16, 185, 129, 0.14), transparent 32%),
                radial-gradient(circle at 22% 76%, rgba(59, 130, 246, 0.16), transparent 34%);
            filter: blur(14px) saturate(118%);
            opacity: 0.92;
            animation: meshDrift 34s ease-in-out infinite alternate;
            transform: translate3d(0, 0, 0);
        }

        @keyframes meshDrift {
            0% {
                transform: translate3d(-1.4%, -1.2%, 0) scale(1.03);
            }
            50% {
                transform: translate3d(1.2%, -1.8%, 0) scale(1.06);
            }
            100% {
                transform: translate3d(-1.1%, 1.4%, 0) scale(1.04);
            }
        }

        /* Navbar Styling */
        header {
            background: var(--nav-bg);
            backdrop-filter: blur(10px);
            padding: 1rem 5%;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        header.home-opaque {
            background: rgba(7, 17, 41, 0.62);
            border-bottom: 1px solid rgba(148, 163, 184, 0.18);
            backdrop-filter: blur(14px) saturate(120%);
            box-shadow: 0 8px 20px rgba(2, 8, 24, 0.24);
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--text-main);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo span {
            color: var(--accent-blue);
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-dim);
            font-weight: 500;
            font-size: 0.9rem;
            transition: color 0.3s ease;
            text-transform: uppercase;
        }

        .nav-links a:hover, .nav-links a.active {
            color: var(--accent-blue);
        }

        .admin-login {
            border: 1px solid var(--accent-blue);
            padding: 0.5rem 1.2rem;
            border-radius: 6px;
            color: var(--accent-blue) !important;
        }

        .admin-login:hover {
            background: var(--accent-blue);
            color: var(--bg-color) !important;
        }

        /* Container for page content */
        .container {
            flex: 1;
            padding: 2rem 5%;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }
    </style>
</head>
<body>

<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$isLoggedIn = auth_is_logged_in();
$isAdmin = auth_is_admin();
?>

<header class="<?php echo $currentPage === 'index.php' ? 'home-opaque' : ''; ?>">
    <nav>
        <a href="/sportzone/index.php" class="logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
            SPORT<span>ZONE</span>
        </a>
        <ul class="nav-links">
            <li><a href="/sportzone/index.php" class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>">Home</a></li>
            <?php if (!$isAdmin): ?>
                <li><a href="/sportzone/register_team.php" class="<?php echo $currentPage === 'register_team.php' ? 'active' : ''; ?>">Register</a></li>
            <?php endif; ?>
            <li><a href="/sportzone/upcoming_matches.php" class="<?php echo $currentPage === 'upcoming_matches.php' ? 'active' : ''; ?>">Upcoming</a></li>
            <li><a href="/sportzone/past_matches.php" class="<?php echo $currentPage === 'past_matches.php' ? 'active' : ''; ?>">Results</a></li>
            <li><a href="/sportzone/standings.php" class="<?php echo $currentPage === 'standings.php' ? 'active' : ''; ?>">Standings</a></li>
            <?php if ($isAdmin): ?>
                <li><a href="/sportzone/admin/admin_dashboard.php" class="admin-login">Admin Dashboard</a></li>
            <?php endif; ?>
            <?php if (!$isLoggedIn): ?>
                <li><a href="/sportzone/user_register.php" class="<?php echo $currentPage === 'user_register.php' ? 'active' : ''; ?>">Sign Up</a></li>
                <li><a href="/sportzone/login.php" class="admin-login <?php echo $currentPage === 'login.php' ? 'active' : ''; ?>">Login</a></li>
            <?php else: ?>
                <li><a href="/sportzone/logout.php" class="admin-login">Logout</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<div class="container">