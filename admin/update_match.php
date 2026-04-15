<?php 
require_once '../includes/db.php';
require_once '../components/ui_components.php';

if (!isset($_GET['id'])) { header("Location: admin_dashboard.php"); exit; }

$match_id = $_GET['id'];

// Fetch match and team details
$stmt = $pdo->prepare("SELECT m.*, t1.team_name as team1, t2.team_name as team2 
                       FROM matches m
                       JOIN teams t1 ON m.team1_id = t1.id
                       JOIN teams t2 ON m.team2_id = t2.id
                       WHERE m.id = ?");
$stmt->execute([$match_id]);
$match = $stmt->fetch();

if (!$match || $match['status'] == 'completed') { header("Location: admin_dashboard.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $s1 = (int)$_POST['team1_score'];
    $s2 = (int)$_POST['team2_score'];

    try {
        $pdo->beginTransaction();

        // 1. Update Match Record
        $updateMatch = $pdo->prepare("UPDATE matches SET team1_score = ?, team2_score = ?, status = 'completed' WHERE id = ?");
        $updateMatch->execute([$s1, $s2, $match_id]);

        // 2. Logic for Standings
        // Team 1 Stats
        $t1_win = ($s1 > $s2) ? 1 : 0;
        $t1_loss = ($s1 < $s2) ? 1 : 0;
        $t1_pts = ($s1 > $s2) ? 3 : (($s1 == $s2) ? 1 : 0);

        // Team 2 Stats
        $t2_win = ($s2 > $s1) ? 1 : 0;
        $t2_loss = ($s2 < $s1) ? 1 : 0;
        $t2_pts = ($s2 > $s1) ? 3 : (($s2 == $s1) ? 1 : 0);

        // Update Standings Table for Team 1
        $upd1 = $pdo->prepare("UPDATE standings SET played = played + 1, wins = wins + ?, losses = losses + ?, points = points + ? WHERE team_id = ?");
        $upd1->execute([$t1_win, $t1_loss, $t1_pts, $match['team1_id']]);

        // Update Standings Table for Team 2
        $upd2 = $pdo->prepare("UPDATE standings SET played = played + 1, wins = wins + ?, losses = losses + ?, points = points + ? WHERE team_id = ?");
        $upd2->execute([$t2_win, $t2_loss, $t2_pts, $match['team2_id']]);

        $pdo->commit();
        header("Location: admin_dashboard.php?success=1");
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Update failed: " . $e->getMessage();
    }
}

include '../includes/header.php'; 
?>

<style>
    .update-card { max-width: 600px; margin: 40px auto; padding: 40px; }
    .score-input-group { display: flex; align-items: center; justify-content: space-between; gap: 20px; margin: 30px 0; }
    .team-block { flex: 1; text-align: center; }
    .vs-divider { font-weight: 800; color: var(--text-dim); font-size: 1.2rem; }
    input[type="number"] { width: 80px; padding: 15px; text-align: center; background: #0f172a; border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; color: white; font-size: 1.5rem; font-weight: 700; }
    .error-text { color: #ef4444; margin-top: 8px; margin-bottom: 12px; }
</style>

<?php sz_render_component_styles(); ?>

<div class="sz-card update-card">
    <h2>Update Match Result</h2>
    <p style="color: var(--text-dim);">Finalize scores for the tournament standings.</p>
    <?php if (isset($error)): ?>
        <p class="error-text"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="score-input-group">
            <div class="team-block">
                <label style="display: block; margin-bottom: 10px;"><?php echo htmlspecialchars($match['team1']); ?></label>
                <input type="number" name="team1_score" min="0" required>
            </div>
            <div class="vs-divider">VS</div>
            <div class="team-block">
                <label style="display: block; margin-bottom: 10px;"><?php echo htmlspecialchars($match['team2']); ?></label>
                <input type="number" name="team2_score" min="0" required>
            </div>
        </div>
        <button type="submit" class="sz-btn sz-btn-success sz-btn-block">Complete Match & Update Standings</button>
        <a href="admin_dashboard.php" class="sz-btn sz-btn-muted sz-btn-block" style="margin-top: 12px;">Cancel</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>