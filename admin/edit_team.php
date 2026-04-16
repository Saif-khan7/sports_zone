<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../components/ui_components.php';
require_once 'admin_helpers.php';

auth_require_admin('/sportzone/admin/edit_team.php');

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header('Location: manage_teams.php');
    exit;
}

$teamId = (int)$_GET['id'];
$returnUrl = admin_get_return_url($_GET['return'] ?? null, 'manage_teams.php?return=admin_dashboard.php');
$errors = [];

$stmt = $pdo->prepare('SELECT id, team_name, captain_name, contact FROM teams WHERE id = ?');
$stmt->execute([$teamId]);
$team = $stmt->fetch();

if (!$team) {
    header('Location: ' . $returnUrl);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'save_team';

    if ($action === 'delete_team') {
        $result = admin_delete_team($pdo, $teamId);
        $baseReturn = admin_get_return_url($_GET['return'] ?? null, 'manage_teams.php?return=admin_dashboard.php');
        $target = str_starts_with($baseReturn, 'manage_teams.php') ? $baseReturn : 'manage_teams.php?return=admin_dashboard.php';
        $separator = str_contains($target, '?') ? '&' : '?';
        $target .= $separator . http_build_query([
            'type' => $result['ok'] ? 'success' : 'error',
            'msg' => $result['message'],
        ]);
        header('Location: ' . $target);
        exit;
    }

    $teamName = trim($_POST['team_name'] ?? '');
    $captainName = trim($_POST['captain_name'] ?? '');
    $contact = trim($_POST['contact'] ?? '');

    if ($teamName === '') {
        $errors[] = 'Team name is required.';
    }

    if ($captainName === '') {
        $errors[] = 'Captain name is required.';
    }

    if ($contact === '') {
        $errors[] = 'Contact number is required.';
    }

    if (empty($errors)) {
        $update = $pdo->prepare('UPDATE teams SET team_name = ?, captain_name = ?, contact = ? WHERE id = ?');
        $update->execute([$teamName, $captainName, $contact, $teamId]);

        $target = $returnUrl;
        $separator = str_contains($target, '?') ? '&' : '?';
        $target .= $separator . http_build_query([
            'type' => 'success',
            'msg' => 'Team details updated successfully.',
        ]);
        header('Location: ' . $target);
        exit;
    }

    $team['team_name'] = $teamName;
    $team['captain_name'] = $captainName;
    $team['contact'] = $contact;
}

include '../includes/header.php';
?>

<style>
    .edit-card {
        max-width: 640px;
        margin: 40px auto;
        padding: 36px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    label {
        display: block;
        color: var(--text-dim);
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    input {
        width: 100%;
        padding: 12px;
        background: #0f172a;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        color: white;
        font-size: 1rem;
    }

    .error-list {
        margin: 12px 0 18px;
        padding: 12px 14px;
        border-radius: 8px;
        background: rgba(239, 68, 68, 0.15);
        border: 1px solid rgba(239, 68, 68, 0.4);
        color: #fca5a5;
    }

    .btn-row {
        display: flex;
        gap: 10px;
        margin-top: 12px;
    }

    .btn-row .sz-btn {
        flex: 1;
    }

    .danger-zone {
        margin-top: 12px;
    }
</style>

<?php sz_render_component_styles(); ?>

<div class="sz-card edit-card">
    <h2>Edit Team Attributes</h2>
    <p style="color: var(--text-dim); margin-top: 4px;">Update team name, captain name, and contact information.</p>

    <?php if (!empty($errors)): ?>
        <div class="error-list">
            <?php foreach ($errors as $error): ?>
                <div><?php echo htmlspecialchars($error); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Team Name</label>
            <input type="text" name="team_name" value="<?php echo htmlspecialchars($team['team_name']); ?>" required>
        </div>

        <div class="form-group">
            <label>Captain Name</label>
            <input type="text" name="captain_name" value="<?php echo htmlspecialchars($team['captain_name']); ?>" required>
        </div>

        <div class="form-group">
            <label>Contact Number</label>
            <input type="text" name="contact" value="<?php echo htmlspecialchars($team['contact']); ?>" required>
        </div>

        <div class="btn-row">
            <button type="submit" name="action" value="save_team" class="sz-btn sz-btn-success">Save Changes</button>
            <a href="<?php echo htmlspecialchars($returnUrl); ?>" class="sz-btn sz-btn-muted">Cancel</a>
        </div>

        <div class="danger-zone">
            <button
                type="submit"
                name="action"
                value="delete_team"
                class="sz-btn sz-btn-muted sz-btn-block"
                style="border-color: rgba(239,68,68,0.5); color: #fca5a5;"
                onclick="return confirm('Delete this team? Teams with completed matches cannot be deleted.');"
            >Delete Team</button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
