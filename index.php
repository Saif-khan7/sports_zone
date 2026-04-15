<?php include 'includes/header.php'; ?>

<style>
    /* Prevent horizontal scrollbars from the breakout technique */
    body {
        overflow-x: hidden;
    }

    /* Full-width Hero Wrapper that breaks out of the container */
    .hero-wrapper {
        position: relative;
        width: 100vw;
        left: 50%;
        right: 50%;
        margin-left: -50vw;
        margin-right: -50vw;
        
        min-height: calc(100vh - 80px); 
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        
        /* High-quality Stadium Background */
        background: linear-gradient(rgba(15, 23, 42, 0.85), rgba(15, 23, 42, 0.85)), 
                    url('assets/sport-zone-hero.jpeg');
        background-size: cover;
        background-position: center;
        padding: 60px 5%;
        margin-top: -2rem; /* Matches the top padding of your container */
    }

    .hero-content {
        max-width: 800px;
        margin-bottom: 50px;
    }

    .hero-content h1 {
        font-size: 3.5rem; /* Reduced from 5rem */
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: -1px;
        line-height: 1.1;
        margin-bottom: 1.5rem;
    }

    .hero-content h1 span {
        color: var(--accent-blue);
    }

    .hero-content p {
        color: var(--text-dim);
        font-size: 1.1rem;
        max-width: 650px;
        margin: 0 auto;
    }

    /* Feature Grid Styling */
    .feature-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        width: 100%;
        max-width: 1200px;
        padding: 0 20px;
    }

    .feature-card {
        background: rgba(30, 41, 59, 0.6); 
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        padding: 40px 30px;
        border-radius: 16px;
        text-align: center;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(255, 255, 255, 0.08);
        text-decoration: none;
        color: inherit;
    }

    .feature-card:hover {
        transform: translateY(-8px);
        background: rgba(30, 41, 59, 0.8);
        border-color: var(--accent-blue);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
    }

    .icon-box {
        width: 56px;
        height: 56px;
        background: rgba(56, 189, 248, 0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: var(--accent-blue);
    }

    .feature-card h3 {
        margin-bottom: 12px;
        font-size: 1.4rem;
        font-weight: 700;
    }

    .feature-card p {
        color: var(--text-dim);
        font-size: 0.95rem;
        line-height: 1.6;
    }

    @media (max-width: 768px) {
        .hero-content h1 { font-size: 2.5rem; }
        .feature-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="hero-wrapper">
    <div class="hero-content">
        <h1>Dominate the <span>Field</span></h1>
        <p>The ultimate high-energy sports tournament management platform. Track matches, view real-time standings, and register your ultimate squad.</p>
    </div>

    <div class="feature-grid">
        <a href="register_team.php" class="feature-card">
            <div class="icon-box">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="16" y1="11" x2="22" y2="11"/></svg>
            </div>
            <h3>Register Team</h3>
            <p>Build your ultimate roster and enter the upcoming competitive season.</p>
        </a>

        <a href="upcoming_matches.php" class="feature-card">
            <div class="icon-box">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <h3>Matches View</h3>
            <p>Stay updated with the latest live results and future head-to-head fixtures.</p>
        </a>

        <a href="standings.php" class="feature-card">
            <div class="icon-box">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            </div>
            <h3>Standings</h3>
            <p>Analyze team performance, point tables, and top leaderboards.</p>
        </a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

