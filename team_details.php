<?php 
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'components/ui_helpers.php';
require_once 'components/ui_components.php';

if (!isset($_GET['id'])) { header("Location: standings.php"); exit; }

$team_id = $_GET['id'];

// 1. Fetch Team Details
$stmt = $pdo->prepare("SELECT * FROM teams WHERE id = ?");
$stmt->execute([$team_id]);
$team = $stmt->fetch();

if (!$team) { die("Team not found."); }

// 2. Fetch Match History (Upcoming and Past)
$query = "SELECT m.*, t1.team_name as team1, t2.team_name as team2 
          FROM matches m
          JOIN teams t1 ON m.team1_id = t1.id
          JOIN teams t2 ON m.team2_id = t2.id
          WHERE m.team1_id = ? OR m.team2_id = ?
          ORDER BY m.match_date DESC";
$stmt2 = $pdo->prepare($query);
$stmt2->execute([$team_id, $team_id]);
$matches = $stmt2->fetchAll();

include 'includes/header.php'; 
?>

<style>
    .team-header { background: var(--card-bg); padding: 40px; border-radius: 15px; border-left: 5px solid var(--accent-blue); margin-bottom: 40px; }
    .team-header-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; }
    .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px; }
    .info-item label { font-size: 0.8rem; color: var(--text-dim); text-transform: uppercase; }
    .info-item p { font-size: 1.1rem; font-weight: 600; color: var(--accent-blue); }
    
    .match-row { background: rgba(255,255,255,0.03); padding: 15px 25px; border-radius: 10px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; border: 1px solid rgba(255,255,255,0.05); }
    .match-info { flex: 1; }
    .match-score { font-size: 1.2rem; font-weight: 800; color: var(--text-main); min-width: 100px; text-align: center; }
    .vs-text { color: var(--text-dim); margin: 0 15px; }
    .tag-upcoming { color: var(--accent-blue); font-size: 0.75rem; border: 1px solid var(--accent-blue); padding: 2px 8px; border-radius: 4px; }
    .tag-completed { color: var(--accent-green); font-size: 0.75rem; border: 1px solid var(--accent-green); padding: 2px 8px; border-radius: 4px; }
    .no-results { color: var(--text-dim); background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 10px; padding: 16px; }
    @media (max-width: 768px) {
        .team-header-top { flex-direction: column; }
    }
</style>

<?php sz_render_component_styles(); ?>

<div class="team-header">
    <div class="team-header-top">
        <h1 style="font-size: 2.5rem;"><?php echo htmlspecialchars($team['team_name']); ?></h1>
        <?php if (auth_is_admin()): ?>
            <?php sz_render_button('Edit Team', 'admin/edit_team.php?id=' . (int)$team['id'], 'secondary', 'sz-btn-sm'); ?>
        <?php endif; ?>
    </div>
    <div class="info-grid">
        <div class="info-item">
            <label>Captain</label>
            <p><?php echo htmlspecialchars($team['captain_name']); ?></p>
        </div>
        <div class="info-item">
            <label>Contact Info</label>
            <p><?php echo htmlspecialchars($team['contact']); ?></p>
        </div>
    </div>
</div>

<h3>Match History & Fixtures</h3>
<div style="margin-top: 20px;">
    <?php if (empty($matches)): ?>
        <?php sz_render_empty_state('No matches recorded yet for this team.', 'no-results'); ?>
    <?php else: ?>
        <?php foreach ($matches as $m): ?>
            <div class="match-row">
                <div class="match-info">
                    <span style="color: var(--text-dim); font-size: 0.85rem;"><?php echo date('M d, Y', strtotime($m['match_date'])); ?></span>
                    <div style="margin-top: 5px; font-weight: 600;">
                        <?php echo htmlspecialchars($m['team1']); ?> 
                        <span class="vs-text">VS</span> 
                        <?php echo htmlspecialchars($m['team2']); ?>
                    </div>
                </div>
                
                <div class="match-score">
                    <?php if ($m['status'] == 'completed'): ?>
                        <?php echo $m['team1_score']; ?> - <?php echo $m['team2_score']; ?>
                    <?php else: ?>
                        <span class="tag-upcoming">Upcoming</span>
                    <?php endif; ?>
                </div>

                <div style="width: 100px; text-align: right;">
                    <?php if ($m['status'] == 'completed'): ?>
                        <span class="tag-completed">Result</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>

