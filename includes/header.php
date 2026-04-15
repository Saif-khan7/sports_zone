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
            --card-bg: #1E293B;
            --accent-blue: #38BDF8;
            --accent-green: #10B981;
            --text-main: #F8FAFC;
            --text-dim: #94A3B8;
            --nav-bg: rgba(15, 23, 42, 0.9);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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

<?php $currentPage = basename($_SERVER['PHP_SELF']); ?>

<header>
    <nav>
        <a href="/sportzone/index.php" class="logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
            SPORT<span>ZONE</span>
        </a>
        <ul class="nav-links">
            <li><a href="/sportzone/index.php" class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>">Home</a></li>
            <li><a href="/sportzone/register_team.php" class="<?php echo $currentPage === 'register_team.php' ? 'active' : ''; ?>">Register</a></li>
            <li><a href="/sportzone/upcoming_matches.php" class="<?php echo $currentPage === 'upcoming_matches.php' ? 'active' : ''; ?>">Upcoming</a></li>
            <li><a href="/sportzone/past_matches.php" class="<?php echo $currentPage === 'past_matches.php' ? 'active' : ''; ?>">Results</a></li>
            <li><a href="/sportzone/standings.php" class="<?php echo $currentPage === 'standings.php' ? 'active' : ''; ?>">Standings</a></li>
            <li><a href="/sportzone/admin/admin_dashboard.php" class="admin-login">Admin Dashboard</a></li>        </ul>
    </nav>
</header>

<div class="container">