<?php 
require_once '../includes/db.php';
require_once '../components/ui_components.php';
include '../includes/header.php';

// Fetch all teams
$teams = $pdo->query("SELECT * FROM teams ORDER BY team_name ASC")->fetchAll();
?>

<style>
    /* Page Heading Area */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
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

    /* Action Link */
    .btn-view {
        color: var(--accent-blue);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.85rem;
        border: 1px solid rgba(56, 189, 248, 0.3);
        padding: 6px 12px;
        border-radius: 6px;
        transition: 0.3s;
    }

    .btn-view:hover {
        background: var(--accent-blue);
        color: #0F172A;
    }
</style>

<?php sz_render_component_styles(); ?>

<div class="page-header">
    <div>
        <h1>Registered Teams</h1>
        <p style="color: var(--text-dim); font-size: 0.9rem;">Manage all squads participating in the tournament.</p>
    </div>
    <?php sz_render_button('+ Add New Team', '../register_team.php', 'success'); ?>
</div>

<div class="sz-card sz-card-sm admin-table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Team Name</th>
                <th>Captain</th>
                <th>Contact Number</th>
                <th style="text-align: right;">Action</th>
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
                <td style="text-align: right;">
                    <?php sz_render_button('View Profile', '../team_details.php?id=' . (int)$t['id'], 'secondary', 'sz-btn-sm btn-view'); ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>