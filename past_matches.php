<?php 
require_once 'includes/db.php';
require_once 'components/ui_helpers.php';
require_once 'components/ui_components.php';
include 'includes/header.php'; 

// Fetch completed matches with team names
$query = "SELECT m.*, t1.team_name as team1, t2.team_name as team2 
          FROM matches m
          JOIN teams t1 ON m.team1_id = t1.id
          JOIN teams t2 ON m.team2_id = t2.id
          WHERE m.status = 'completed'
          ORDER BY m.match_date DESC, m.match_time DESC";
$stmt = $pdo->query($query);
$matches = $stmt->fetchAll();
?>

<style>
    .results-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }
    .result-card {
        padding: 25px;
        position: relative;
    }
    .date-badge {
        font-size: 0.75rem;
        color: var(--text-dim);
        display: block;
        margin-bottom: 15px;
    }
    .score-display {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 30px;
        margin: 20px 0;
    }
    .team-info {
        flex: 1;
        text-align: center;
    }
    .team-name {
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 5px;
    }
    .score-box {
        background: #0f172a;
        color: var(--accent-blue);
        font-size: 2rem;
        font-weight: 800;
        padding: 10px 20px;
        border-radius: 8px;
        min-width: 80px;
        text-align: center;
        border: 1px solid rgba(56, 189, 248, 0.2);
    }
    .status-tag {
        position: absolute;
        bottom: 15px;
        right: 20px;
        background: rgba(16, 185, 129, 0.1);
        color: var(--accent-green);
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
    }
    .no-results {
        text-align: center;
        padding: 50px;
        color: var(--text-dim);
        background: var(--card-bg);
        border-radius: 12px;
    }
    @media (max-width: 768px) {
        .results-grid {
            grid-template-columns: 1fr;
        }
        .score-display {
            gap: 12px;
        }
        .team-name {
            font-size: 1rem;
        }
    }
</style>

<?php sz_render_match_link_styles(); ?>
<?php sz_render_component_styles(); ?>

<?php sz_render_page_intro('Tournament Results', 'Review past battles and final scores'); ?>

<?php if (empty($matches)): ?>
    <?php sz_render_empty_state('No matches have been completed yet. Check back soon!', 'no-results'); ?>
<?php else: ?>
    <div class="results-grid">
        <?php foreach ($matches as $match): ?>
        <div class="sz-card result-card">
            <span class="date-badge">
                📅 <?php echo date('M d, Y', strtotime($match['match_date'])); ?> | 📍 <?php echo htmlspecialchars($match['venue']); ?>
            </span>
            
            <div class="score-display">
                <div class="team-info">
                    <div class="team-name"><?php echo htmlspecialchars($match['team1']); ?></div>
                </div>
                
                <div class="score-box">
                    <?php echo $match['team1_score']; ?> : <?php echo $match['team2_score']; ?>
                </div>
                
                <div class="team-info">
                    <div class="team-name"><?php echo htmlspecialchars($match['team2']); ?></div>
                </div>
            </div>
            <?php sz_render_match_links($match, 'link-row'); ?>

            <span class="status-tag">Completed</span>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

