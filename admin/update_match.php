<?php 
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../components/ui_components.php';
require_once 'admin_helpers.php';

auth_require_admin('/sportzone/admin/update_match.php');

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) { header("Location: admin_dashboard.php"); exit; }

$match_id = (int)$_GET['id'];

function buildTeamStats(int $forScore, int $againstScore): array
{
    return [
        'played' => 1,
        'wins' => $forScore > $againstScore ? 1 : 0,
        'losses' => $forScore < $againstScore ? 1 : 0,
        'points' => $forScore > $againstScore ? 3 : ($forScore === $againstScore ? 1 : 0),
    ];
}

// Fetch match and team details
$stmt = $pdo->prepare("SELECT m.*, t1.team_name as team1, t2.team_name as team2 
                       FROM matches m
                       JOIN teams t1 ON m.team1_id = t1.id
                       JOIN teams t2 ON m.team2_id = t2.id
                       WHERE m.id = ?");
$stmt->execute([$match_id]);
$match = $stmt->fetch();

if (!$match) { header("Location: admin_dashboard.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? 'save_score';

    if ($action === 'delete_match') {
        $deleteResult = admin_delete_match($pdo, $match_id);
        $redirectQuery = http_build_query([
            'type' => $deleteResult['ok'] ? 'success' : 'error',
            'msg' => $deleteResult['message'],
        ]);
        header('Location: admin_dashboard.php?' . $redirectQuery);
        exit;
    }

    $s1 = (int)$_POST['team1_score'];
    $s2 = (int)$_POST['team2_score'];

    try {
        $pdo->beginTransaction();

        $oldTeam1 = ['played' => 0, 'wins' => 0, 'losses' => 0, 'points' => 0];
        $oldTeam2 = ['played' => 0, 'wins' => 0, 'losses' => 0, 'points' => 0];

        if ($match['status'] === 'completed') {
            $oldTeam1 = buildTeamStats((int)$match['team1_score'], (int)$match['team2_score']);
            $oldTeam2 = buildTeamStats((int)$match['team2_score'], (int)$match['team1_score']);
        }

        $newTeam1 = buildTeamStats($s1, $s2);
        $newTeam2 = buildTeamStats($s2, $s1);

        // 1. Update Match Record (always keep status as completed once a score is set)
        $updateMatch = $pdo->prepare("UPDATE matches SET team1_score = ?, team2_score = ?, status = 'completed' WHERE id = ?");
        $updateMatch->execute([$s1, $s2, $match_id]);

        // 2. Apply only score deltas to standings so repeated edits remain accurate.
        $upd1 = $pdo->prepare("UPDATE standings SET played = played + ?, wins = wins + ?, losses = losses + ?, points = points + ? WHERE team_id = ?");
        $upd1->execute([
            $newTeam1['played'] - $oldTeam1['played'],
            $newTeam1['wins'] - $oldTeam1['wins'],
            $newTeam1['losses'] - $oldTeam1['losses'],
            $newTeam1['points'] - $oldTeam1['points'],
            (int)$match['team1_id'],
        ]);

        $upd2 = $pdo->prepare("UPDATE standings SET played = played + ?, wins = wins + ?, losses = losses + ?, points = points + ? WHERE team_id = ?");
        $upd2->execute([
            $newTeam2['played'] - $oldTeam2['played'],
            $newTeam2['wins'] - $oldTeam2['wins'],
            $newTeam2['losses'] - $oldTeam2['losses'],
            $newTeam2['points'] - $oldTeam2['points'],
            (int)$match['team2_id'],
        ]);

        $pdo->commit();
        header("Location: admin_dashboard.php?success=1");
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Update failed. Please try again.";
    }
}

include '../includes/header.php'; 
?>

<style>
    .update-card { max-width: 600px; margin: 40px auto; padding: 40px; }
    .score-input-group { display: flex; align-items: center; justify-content: space-between; gap: 20px; margin: 30px 0; }
    .team-block { flex: 1; text-align: center; }
    .vs-divider { font-weight: 800; color: var(--text-dim); font-size: 1.2rem; }
    .goal-input-wrap { display: inline-flex; align-items: center; gap: 6px; }
    input[type="number"] { width: 80px; padding: 15px; text-align: center; background: #0f172a; border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; color: white; font-size: 1.5rem; font-weight: 700; }
    input[type="number"]::-webkit-outer-spin-button,
    input[type="number"]::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    input[type="number"] {
        -moz-appearance: textfield;
        appearance: textfield;
    }
    .step-btn { width: 36px; height: 36px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.04); color: var(--text-main); font-size: 1.25rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
    .step-btn:hover { border-color: var(--accent-blue); color: var(--accent-blue); }
    .error-text { color: #ef4444; margin-top: 8px; margin-bottom: 12px; }
    .danger-zone { margin-top: 16px; }
</style>

<?php sz_render_component_styles(); ?>

<div class="sz-card update-card">
    <h2>Update Match Result</h2>
    <p style="color: var(--text-dim);">You can revise scores at any time; standings will auto-adjust.</p>
    <?php if (isset($error)): ?>
        <p class="error-text"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="score-input-group">
            <div class="team-block">
                <label style="display: block; margin-bottom: 10px;"><?php echo htmlspecialchars($match['team1']); ?></label>
                <div class="goal-input-wrap">
                    <button type="button" class="step-btn" data-target="team1_score" data-dir="-1" aria-label="Decrease <?php echo htmlspecialchars($match['team1']); ?> score">-</button>
                    <input type="number" id="team1_score" name="team1_score" min="0" value="<?php echo $match['team1_score'] !== null ? (int)$match['team1_score'] : 0; ?>" required>
                    <button type="button" class="step-btn" data-target="team1_score" data-dir="1" aria-label="Increase <?php echo htmlspecialchars($match['team1']); ?> score">+</button>
                </div>
            </div>
            <div class="vs-divider">VS</div>
            <div class="team-block">
                <label style="display: block; margin-bottom: 10px;"><?php echo htmlspecialchars($match['team2']); ?></label>
                <div class="goal-input-wrap">
                    <button type="button" class="step-btn" data-target="team2_score" data-dir="-1" aria-label="Decrease <?php echo htmlspecialchars($match['team2']); ?> score">-</button>
                    <input type="number" id="team2_score" name="team2_score" min="0" value="<?php echo $match['team2_score'] !== null ? (int)$match['team2_score'] : 0; ?>" required>
                    <button type="button" class="step-btn" data-target="team2_score" data-dir="1" aria-label="Increase <?php echo htmlspecialchars($match['team2']); ?> score">+</button>
                </div>
            </div>
        </div>
        <button type="submit" name="action" value="save_score" class="sz-btn sz-btn-success sz-btn-block">Save Score & Update Standings</button>
        <a href="admin_dashboard.php" class="sz-btn sz-btn-muted sz-btn-block" style="margin-top: 12px;">Cancel</a>

        <div class="danger-zone">
            <button
                type="submit"
                name="action"
                value="delete_match"
                class="sz-btn sz-btn-danger sz-btn-block"
                onclick="return confirm('Delete this match? This cannot be undone.');"
            >Delete Match</button>
        </div>
    </form>
</div>

<script>
document.querySelectorAll('.step-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var targetId = btn.getAttribute('data-target');
        var dir = parseInt(btn.getAttribute('data-dir'), 10);
        var input = document.getElementById(targetId);
        if (!input) {
            return;
        }

        var current = parseInt(input.value || '0', 10);
        if (isNaN(current)) {
            current = 0;
        }

        var next = current + dir;
        if (next < 0) {
            next = 0;
        }

        input.value = String(next);
        input.dispatchEvent(new Event('input', { bubbles: true }));
    });
});
</script>

<?php include '../includes/footer.php'; ?>