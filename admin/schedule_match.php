<?php 
require_once '../includes/db.php';
require_once '../components/ui_components.php';

// Fetch all teams for the dropdowns
$teams = $pdo->query("SELECT id, team_name FROM teams ORDER BY team_name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $t1 = $_POST['team1_id'];
    $t2 = $_POST['team2_id'];
    $date = $_POST['match_date'];
    $time = $_POST['match_time'];
    $venue = $_POST['venue'];
    $youtube_link = trim($_POST['youtube_link'] ?? '');
    $livestream_link = trim($_POST['livestream_link'] ?? '');
    $google_maps_link = trim($_POST['google_maps_link'] ?? '');

    if ($t1 == $t2) {
        $error = "A team cannot play against itself!";
    } elseif (($youtube_link !== '' && !filter_var($youtube_link, FILTER_VALIDATE_URL)) ||
              ($livestream_link !== '' && !filter_var($livestream_link, FILTER_VALIDATE_URL)) ||
              ($google_maps_link !== '' && !filter_var($google_maps_link, FILTER_VALIDATE_URL))) {
        $error = "Please provide valid URLs for YouTube, livestream, and Google Maps links.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO matches (team1_id, team2_id, match_date, match_time, venue, youtube_link, livestream_link, google_maps_link, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'upcoming')");
        $stmt->execute([
            $t1,
            $t2,
            $date,
            $time,
            $venue,
            $youtube_link !== '' ? $youtube_link : null,
            $livestream_link !== '' ? $livestream_link : null,
            $google_maps_link !== '' ? $google_maps_link : null
        ]);
        header("Location: admin_dashboard.php");
        exit;
    }
}

include '../includes/header.php'; 
?>

<style>
    .form-card { max-width: 600px; margin: 40px auto; padding: 40px; }
    .form-group { margin-bottom: 20px; }
    label { display: block; color: var(--text-dim); margin-bottom: 8px; font-size: 0.9rem; }
    select, input { width: 100%; padding: 12px; background: #0f172a; border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; color: white; }
    input[type="url"] { font-size: 0.92rem; }
    .error-text { color: #ef4444; margin-top: 8px; margin-bottom: 12px; }
</style>

<?php sz_render_component_styles(); ?>

<div class="sz-card form-card">
    <h2>Schedule New Match</h2>
    <?php if(isset($error)): ?>
        <p class="error-text"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label>Team 1 (Home)</label>
            <select name="team1_id" required>
                <?php foreach($teams as $team): ?>
                    <option value="<?php echo $team['id']; ?>"><?php echo htmlspecialchars($team['team_name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Team 2 (Away)</label>
            <select name="team2_id" required>
                <?php foreach($teams as $team): ?>
                    <option value="<?php echo $team['id']; ?>"><?php echo htmlspecialchars($team['team_name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="display: flex; gap: 20px;">
            <div class="form-group" style="flex: 1;">
                <label>Date</label>
                <input type="date" name="match_date" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Time</label>
                <input type="time" name="match_time" required>
            </div>
        </div>
        <div class="form-group">
            <label>Venue</label>
            <input type="text" name="venue" placeholder="e.g. Central Stadium" required>
        </div>
        <div class="form-group">
            <label>YouTube Link</label>
            <input type="url" name="youtube_link" placeholder="https://www.youtube.com/watch?v=...">
        </div>
        <div class="form-group">
            <label>YouTube Livestream Link</label>
            <input type="url" name="livestream_link" placeholder="https://www.youtube.com/live/...">
        </div>
        <div class="form-group">
            <label>Google Maps Location Link</label>
            <input type="url" name="google_maps_link" placeholder="https://maps.google.com/...">
        </div>
        <button type="submit" class="sz-btn sz-btn-primary sz-btn-block">Create Match Fixture</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>