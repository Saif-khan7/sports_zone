<?php 
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../components/ui_components.php';
require_once 'admin_helpers.php';

auth_require_admin('/sportzone/admin/manage_teams.php');

include '../includes/header.php';

// Resolve return target for back navigation.
$returnUrl = admin_get_return_url($_GET['return'] ?? null, 'admin_dashboard.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $teamIdRaw = $_POST['team_id'] ?? '';

    if ($action === 'delete_team' && ctype_digit((string)$teamIdRaw)) {
        $result = admin_delete_team($pdo, (int)$teamIdRaw);
        $redirectQuery = http_build_query([
            'return' => $returnUrl,
            'type' => $result['ok'] ? 'success' : 'error',
            'msg' => $result['message'],
        ]);
        header('Location: manage_teams.php?' . $redirectQuery);
        exit;
    }
}

// Fetch all teams
$teams = $pdo->query("SELECT * FROM teams ORDER BY team_name ASC")->fetchAll();
$flashType = $_GET['type'] ?? '';
$flashMessage = $_GET['msg'] ?? '';
?>

<style>
    /* Page Heading Area */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .header-actions {
        display: flex;
        gap: 10px;
    }

    .page-header h1 {
        font-size: 2rem;
        font-weight: 700;
    }

    /* Table Styling */
    .admin-table-container {
        border-radius: 15px;
        padding: 10px;
        overflow: hidden;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .admin-table th {
        padding: 18px 20px;
        color: var(--accent-blue);
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
        border-bottom: 2px solid rgba(255, 255, 255, 0.05);
    }

    .admin-table td {
        padding: 18px 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        font-size: 0.95rem;
    }

    .admin-table tr:last-child td {
        border-bottom: none;
    }

    .admin-table tr:hover {
        background: rgba(255, 255, 255, 0.02);
    }

    .id-cell {
        color: var(--text-dim);
        font-weight: 600;
    }

    .team-name-cell {
        font-weight: 700;
        color: var(--text-main);
    }

    .action-cell {
        text-align: right;
    }

    .flash-msg {
        margin-bottom: 16px;
        padding: 10px 12px;
        border-radius: 8px;
    }

    .flash-msg.success {
        background: rgba(16,185,129,0.15);
        border: 1px solid rgba(16,185,129,0.45);
        color: #6ee7b7;
    }

    .flash-msg.error {
        background: rgba(239,68,68,0.15);
        border: 1px solid rgba(239,68,68,0.45);
        color: #fca5a5;
    }

</style>

<?php sz_render_component_styles(); ?>

<div class="page-header">
    <div>
        <h1>Registered Teams</h1>
        <p style="color: var(--text-dim); font-size: 0.9rem;">Manage all squads participating in the tournament.</p>
    </div>
    <div class="header-actions">
        <?php sz_render_button('Back', $returnUrl, 'muted'); ?>
        <?php sz_render_button('+ Add New Team', '../register_team.php', 'success'); ?>
    </div>
</div>

<?php if ($flashMessage !== '' && ($flashType === 'success' || $flashType === 'error')): ?>
    <div class="flash-msg <?php echo htmlspecialchars($flashType); ?>"><?php echo htmlspecialchars($flashMessage); ?></div>
<?php endif; ?>

<div class="sz-card sz-card-sm admin-table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Team Name</th>
                <th>Captain</th>
                <th>Contact Number</th>
                <th style="text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($teams as $t): ?>
            <tr>
                <td class="id-cell">#<?php echo $t['id']; ?></td>
                <td class="team-name-cell"><?php echo htmlspecialchars($t['team_name']); ?></td>
                <td><?php echo htmlspecialchars($t['captain_name']); ?></td>
                <td style="font-family: monospace; color: var(--text-dim);">
                    <?php echo htmlspecialchars($t['contact']); ?>
                </td>
                <td class="action-cell">
                    <div class="sz-table-actions">
                        <?php sz_render_button('Edit Team', 'edit_team.php?id=' . (int)$t['id'] . '&return=' . urlencode('manage_teams.php?return=' . $returnUrl), 'primary', 'sz-btn-sm sz-btn-action'); ?>
                        <?php sz_render_button('View Profile', '../team_details.php?id=' . (int)$t['id'], 'secondary', 'sz-btn-sm sz-btn-action'); ?>
                        <form method="POST" class="sz-inline-form" onsubmit="return confirm('Delete this team? Teams with completed matches cannot be deleted.');">
                            <input type="hidden" name="action" value="delete_team">
                            <input type="hidden" name="team_id" value="<?php echo (int)$t['id']; ?>">
                            <button type="submit" class="sz-btn sz-btn-danger sz-btn-sm sz-btn-action">Delete Team</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>