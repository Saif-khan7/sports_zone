<?php 
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../components/ui_components.php';
require_once 'admin_helpers.php';

auth_require_admin('/sportzone/admin/admin_dashboard.php');

include '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $matchIdRaw = $_POST['match_id'] ?? '';

    if ($action === 'delete_match' && ctype_digit((string)$matchIdRaw)) {
        $result = admin_delete_match($pdo, (int)$matchIdRaw);
        $redirectQuery = http_build_query([
            'type' => $result['ok'] ? 'success' : 'error',
            'msg' => $result['message'],
        ]);
        header('Location: admin_dashboard.php?' . $redirectQuery);
        exit;
    }
}

$query = "SELECT m.*, t1.team_name as team1, t2.team_name as team2 
          FROM matches m
          JOIN teams t1 ON m.team1_id = t1.id
          JOIN teams t2 ON m.team2_id = t2.id
          ORDER BY m.status DESC, m.match_date ASC";
$stmt = $pdo->query($query);
$matches = $stmt->fetchAll();
$flashType = $_GET['type'] ?? '';
$flashMessage = $_GET['msg'] ?? '';
?>

<style>
    .admin-actions { display: flex; gap: 15px; margin-bottom: 30px; }
    .admin-actions .sz-btn { white-space: nowrap; }
    
    .admin-table-wrap { overflow: hidden; }
    .admin-table { width: 100%; border-collapse: collapse; border-radius: 12px; overflow: hidden; }
    .admin-table th, .admin-table td { padding: 15px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.05); }
    .admin-table th { background: rgba(255,255,255,0.02); color: var(--accent-blue); font-size: 0.8rem; text-transform: uppercase; }
    .status-pill { font-size: 0.7rem; }
    .action-col { text-align: right; }
    .action-col .sz-table-actions { justify-content: flex-end; }
    .flash-msg { margin-bottom: 16px; padding: 10px 12px; border-radius: 8px; }
    .flash-msg.success { background: rgba(16,185,129,0.15); border: 1px solid rgba(16,185,129,0.45); color: #6ee7b7; }
    .flash-msg.error { background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.45); color: #fca5a5; }
</style>

<?php sz_render_component_styles(); ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h1>Admin Dashboard</h1>
    <div class="admin-actions">
        <?php sz_render_button('Manage Teams', 'manage_teams.php?return=admin_dashboard.php', 'secondary'); ?>
        <?php sz_render_button('+ Schedule Match', 'schedule_match.php', 'primary'); ?>
    </div>
</div>

<?php if ($flashMessage !== '' && ($flashType === 'success' || $flashType === 'error')): ?>
    <div class="flash-msg <?php echo htmlspecialchars($flashType); ?>"><?php echo htmlspecialchars($flashMessage); ?></div>
<?php endif; ?>

<div class="sz-card sz-card-sm admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Matchup</th>
                <th>Score</th>
                <th>Status</th>
                <th class="action-col">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($matches as $m): ?>
            <tr>
                <td><?php echo date('M d', strtotime($m['match_date'])); ?></td>
                <td><?php echo htmlspecialchars($m['team1']); ?> vs <?php echo htmlspecialchars($m['team2']); ?></td>
                <td><?php echo ($m['status'] == 'completed') ? "<strong>{$m['team1_score']} - {$m['team2_score']}</strong>" : "--"; ?></td>
                <td>
                    <?php
                        $stateClass = 'state-upcoming';
                        if (($m['status'] ?? '') === 'live') {
                            $stateClass = 'state-live';
                        } elseif (($m['status'] ?? '') === 'completed') {
                            $stateClass = 'state-completed';
                        }
                    ?>
                    <span class="status-pill state-chip <?php echo $stateClass; ?>"><?php echo htmlspecialchars($m['status']); ?></span>
                </td>
                <td class="action-col">
                    <div class="sz-table-actions">
                        <?php sz_render_button('Edit Score', 'update_match.php?id=' . (int)$m['id'], 'primary', 'sz-btn-sm sz-btn-action'); ?>

                        <form method="POST" class="sz-inline-form" onsubmit="return confirm('Delete this match? This cannot be undone.');">
                                <input type="hidden" name="action" value="delete_match">
                                <input type="hidden" name="match_id" value="<?php echo (int)$m['id']; ?>">
                                <button type="submit" class="sz-btn sz-btn-danger sz-btn-sm sz-btn-action">Delete Match</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>