<?php 
require_once '../includes/db.php';
require_once '../components/ui_components.php';
include '../includes/header.php';

$query = "SELECT m.*, t1.team_name as team1, t2.team_name as team2 
          FROM matches m
          JOIN teams t1 ON m.team1_id = t1.id
          JOIN teams t2 ON m.team2_id = t2.id
          ORDER BY m.status DESC, m.match_date ASC";
$stmt = $pdo->query($query);
$matches = $stmt->fetchAll();
?>

<style>
    .admin-actions { display: flex; gap: 15px; margin-bottom: 30px; }
    .admin-actions .sz-btn { white-space: nowrap; }
    
    .admin-table-wrap { overflow: hidden; }
    .admin-table { width: 100%; border-collapse: collapse; border-radius: 12px; overflow: hidden; }
    .admin-table th, .admin-table td { padding: 15px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.05); }
    .admin-table th { background: rgba(255,255,255,0.02); color: var(--accent-blue); font-size: 0.8rem; text-transform: uppercase; }
    .status-pill { padding: 4px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; }
    .status-upcoming { background: rgba(56, 189, 248, 0.1); color: var(--accent-blue); }
    .status-completed { background: rgba(16, 185, 129, 0.1); color: var(--accent-green); }
</style>

<?php sz_render_component_styles(); ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h1>Admin Dashboard</h1>
    <div class="admin-actions">
        <?php sz_render_button('Manage Teams', 'manage_teams.php', 'secondary'); ?>
        <?php sz_render_button('+ Schedule Match', 'schedule_match.php', 'primary'); ?>
    </div>
</div>

<div class="sz-card sz-card-sm admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Matchup</th>
                <th>Score</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($matches as $m): ?>
            <tr>
                <td><?php echo date('M d', strtotime($m['match_date'])); ?></td>
                <td><?php echo htmlspecialchars($m['team1']); ?> vs <?php echo htmlspecialchars($m['team2']); ?></td>
                <td><?php echo ($m['status'] == 'completed') ? "<strong>{$m['team1_score']} - {$m['team2_score']}</strong>" : "--"; ?></td>
                <td><span class="status-pill status-<?php echo $m['status']; ?>"><?php echo $m['status']; ?></span></td>
                <td>
                    <?php if($m['status'] == 'upcoming'): ?>
                        <?php sz_render_button('Edit Score', 'update_match.php?id=' . (int)$m['id'], 'primary', 'sz-btn-sm'); ?>
                    <?php else: ?>
                        <span style="color: var(--text-dim); font-size: 0.8rem;">Locked</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>