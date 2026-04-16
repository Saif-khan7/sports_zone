<?php 
require_once 'includes/db.php';
require_once 'components/ui_helpers.php';
include 'includes/header.php'; 

$query = "SELECT s.*, t.team_name 
          FROM standings s
          JOIN teams t ON s.team_id = t.id
          ORDER BY s.points DESC, s.wins DESC";
$stmt = $pdo->query($query);
$standings = $stmt->fetchAll();
?>

<style>
    .standings-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
        margin-top: 30px;
    }
    .standings-table th {
        text-align: left;
        padding: 15px;
        color: var(--accent-blue);
        text-transform: uppercase;
        font-size: 0.8rem;
    }
    .standings-table tr { background: var(--card-bg); transition: transform 0.2s; }
    .standings-table td { padding: 20px 15px; }
    .standings-table tr:hover { transform: scale(1.01); }

    .rank-cell { font-weight: 800; width: 60px; text-align: center; }
    .team-cell a { color: var(--text-main); text-decoration: none; font-weight: 600; }
    .team-cell a:hover { color: var(--accent-blue); }
    .pts-badge {
        background: rgba(148, 163, 184, 0.14);
        border: 1px solid rgba(148, 163, 184, 0.24);
        color: #e2e8f0;
        padding: 5px 12px;
        border-radius: 6px;
        font-weight: 700;
    }

    /* Podium Highlights */
    .rank-1 { background: linear-gradient(90deg, #fbbf2433, var(--card-bg)) !important; border-left: 4px solid #fbbf24; }
    .rank-2 { background: linear-gradient(90deg, #94a3b833, var(--card-bg)) !important; border-left: 4px solid #94a3b8; }
    .rank-3 { background: linear-gradient(90deg, #d9770633, var(--card-bg)) !important; border-left: 4px solid #d97706; }
</style>

<?php sz_render_page_intro('Tournament Standings', 'Current team rankings and points'); ?>

<table class="standings-table">
    <thead>
        <tr>
            <th>Rank</th>
            <th>Team Name</th>
            <th>P</th>
            <th>W</th>
            <th>L</th>
            <th>Pts</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $rank = 1;
        foreach ($standings as $row): 
            $highlightClass = '';
            if($rank == 1) $highlightClass = 'rank-1';
            elseif($rank == 2) $highlightClass = 'rank-2';
            elseif($rank == 3) $highlightClass = 'rank-3';
        ?>
        <tr class="<?php echo $highlightClass; ?>">
            <td class="rank-cell"><?php echo $rank++; ?></td>
            <td class="team-cell">
                <a href="team_details.php?id=<?php echo $row['team_id']; ?>">
                    <?php echo htmlspecialchars($row['team_name']); ?>
                </a>
            </td>
            <td><?php echo $row['played']; ?></td>
            <td style="color: var(--neon-lime)"><?php echo $row['wins']; ?></td>
            <td style="color: #f87171"><?php echo $row['losses']; ?></td>
            <td><span class="pts-badge"><?php echo $row['points']; ?></span></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>

