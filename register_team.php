<?php 
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'components/ui_helpers.php';
require_once 'components/ui_components.php';

auth_require_login('/sportzone/register_team.php');

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $team_name = $_POST['team_name'];
    $captain = $_POST['captain_name'];
    $contact = $_POST['contact'];

    try {
        $pdo->beginTransaction();

        // 1. Insert Team
        $stmt = $pdo->prepare("INSERT INTO teams (team_name, captain_name, contact) VALUES (?, ?, ?)");
        $stmt->execute([$team_name, $captain, $contact]);
        $team_id = $pdo->lastInsertId();

        // 2. Create Default Standings Entry
        $stmt2 = $pdo->prepare("INSERT INTO standings (team_id, played, wins, losses, points) VALUES (?, 0, 0, 0, 0)");
        $stmt2->execute([$team_id]);

        $pdo->commit();
        $message = "<div class='alert success'>Success! Your squad is ready for battle.</div>";
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = "<div class='alert error'>Error: Could not register team. Please try again.</div>";
    }
}

include 'includes/header.php'; 
?>

<style>
    .form-container { max-width: 500px; margin: 50px auto; padding: 40px; }
    .form-header { margin-bottom: 30px; }
    .form-header h1 { font-size: 1.8rem; margin-bottom: 10px; }
    .form-header p { font-size: 0.9rem; }
    .form-group { margin-bottom: 20px; }
    label { display: block; color: var(--text-dim); margin-bottom: 8px; font-size: 0.9rem; }
    input { width: 100%; padding: 12px; background: #0f172a; border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; color: white; font-size: 1rem; }
    input:focus { outline: none; border-color: var(--accent-blue); }
    .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
    .success { background: rgba(16, 185, 129, 0.2); color: var(--accent-green); border: 1px solid var(--accent-green); }
    .error { background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid #ef4444; }
</style>

<?php sz_render_component_styles(); ?>

<div class="sz-card form-container">
    <?php sz_render_page_intro('Register Your Team', 'Join the elite ranks of SportZone.', 'form-header'); ?>
    
    <?php echo $message; ?>

    <form method="POST">
        <div class="form-group">
            <label>Team Name</label>
            <input type="text" name="team_name" placeholder="e.g. Thunder Strikers" required>
        </div>
        <div class="form-group">
            <label>Captain Name</label>
            <input type="text" name="captain_name" placeholder="e.g. John Doe" required>
        </div>
        <div class="form-group">
            <label>Contact Number</label>
            <input type="text" name="contact" placeholder="e.g. +91 9876543210" required>
        </div>
        <button type="submit" class="sz-btn sz-btn-primary sz-btn-block">Join Tournament</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>

