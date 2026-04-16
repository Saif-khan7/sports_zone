<?php 
require_once 'includes/db.php';
require_once 'components/ui_helpers.php';
require_once 'components/ui_components.php';
include 'includes/header.php'; 

// Fetch upcoming matches with team names
$query = "SELECT m.*, t1.team_name as team1, t2.team_name as team2 
          FROM matches m
          JOIN teams t1 ON m.team1_id = t1.id
          JOIN teams t2 ON m.team2_id = t2.id
          WHERE m.status = 'upcoming'
          ORDER BY m.match_date, m.match_time ASC";
$stmt = $pdo->query($query);
$matches = $stmt->fetchAll();
?>

<style>
    .match-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }
    .match-card {
        padding: 20px;
    }
    .match-header {
        display: flex;
        justify-content: space-between;
        color: var(--text-dim);
        font-size: 0.8rem;
        margin-bottom: 20px;
    }
    .vs-container {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        margin-bottom: 20px;
    }
    .team-name { font-weight: 700; font-size: 1.2rem; flex: 1; text-align: center; }
    .vs-badge {
        background: var(--accent-blue);
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.7rem;
        font-weight: 800;
    }
    .match-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid rgba(255,255,255,0.05);
        padding-top: 15px;
    }
    .status-badge {
        font-size: 0.75rem;
    }
    .no-matches {
        text-align: center;
        padding: 50px;
        color: var(--text-dim);
        background: var(--card-bg);
        border-radius: 12px;
        margin-top: 30px;
    }
    @media (max-width: 768px) {
        .match-grid {
            grid-template-columns: 1fr;
        }
        .vs-container {
            gap: 12px;
        }
        .team-name {
            font-size: 1rem;
        }
    }
</style>

<?php sz_render_match_link_styles(); ?>
<?php sz_render_component_styles(); ?>

<?php sz_render_page_intro('Upcoming Matches', 'Get ready for the action ahead'); ?>

<?php if (empty($matches)): ?>
    <?php sz_render_empty_state('No upcoming matches scheduled yet. Please check back soon.', 'no-matches'); ?>
<?php else: ?>
    <div class="match-grid">
        <?php foreach ($matches as $match): ?>
        <div class="sz-card match-card">
            <div class="match-header">
                <span>📅 <?php echo date('M d, Y', strtotime($match['match_date'])); ?></span>
                <span>🕒 <?php echo date('H:i', strtotime($match['match_time'])); ?></span>
            </div>
            <div class="vs-container">
                <div class="team-name"><?php echo htmlspecialchars($match['team1']); ?></div>
                <div class="vs-badge">VS</div>
                <div class="team-name"><?php echo htmlspecialchars($match['team2']); ?></div>
            </div>
            <div class="match-footer">
                <span style="color: var(--text-dim); font-size: 0.85rem;"><?php echo htmlspecialchars($match['venue']); ?></span>
                <?php
                    $stateClass = 'state-upcoming';
                    if (($match['status'] ?? '') === 'live') {
                        $stateClass = 'state-live';
                    } elseif (($match['status'] ?? '') === 'completed') {
                        $stateClass = 'state-completed';
                    }
                ?>
                <span class="state-chip <?php echo $stateClass; ?> status-badge"><?php echo htmlspecialchars($match['status']); ?></span>
            </div>
            <?php sz_render_match_links($match, 'link-row'); ?>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

