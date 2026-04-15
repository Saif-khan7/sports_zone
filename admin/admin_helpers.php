<?php

function admin_get_return_url(?string $returnUrl, string $default = 'admin_dashboard.php'): string
{
    if (!is_string($returnUrl) || $returnUrl === '') {
        return $default;
    }

    $returnUrl = trim($returnUrl);

    // Allow local admin-relative php pages with optional query string.
    if (preg_match('/^[a-zA-Z0-9_\/-]+\.php(?:\?[a-zA-Z0-9_=&-]*)?$/', $returnUrl) !== 1) {
        return $default;
    }

    return $returnUrl;
}

function admin_delete_scheduled_match(PDO $pdo, int $matchId): array
{
    $result = admin_delete_match($pdo, $matchId);
    if (!$result['ok']) {
        return $result;
    }

    if (($result['status'] ?? '') !== 'upcoming') {
        return ['ok' => false, 'message' => 'Only scheduled (upcoming) matches can be deleted.'];
    }

    return ['ok' => true, 'message' => 'Scheduled match deleted successfully.'];
}

function admin_build_team_stats_from_score(int $forScore, int $againstScore): array
{
    return [
        'played' => 1,
        'wins' => $forScore > $againstScore ? 1 : 0,
        'losses' => $forScore < $againstScore ? 1 : 0,
        'points' => $forScore > $againstScore ? 3 : ($forScore === $againstScore ? 1 : 0),
    ];
}

function admin_delete_match(PDO $pdo, int $matchId): array
{
    $stmt = $pdo->prepare('SELECT id, team1_id, team2_id, team1_score, team2_score, status FROM matches WHERE id = ?');
    $stmt->execute([$matchId]);
    $match = $stmt->fetch();

    if (!$match) {
        return ['ok' => false, 'message' => 'Match not found.'];
    }

    try {
        $pdo->beginTransaction();

        if (($match['status'] ?? '') === 'completed') {
            $team1Stats = admin_build_team_stats_from_score((int)$match['team1_score'], (int)$match['team2_score']);
            $team2Stats = admin_build_team_stats_from_score((int)$match['team2_score'], (int)$match['team1_score']);

            $upd1 = $pdo->prepare('UPDATE standings SET played = played - ?, wins = wins - ?, losses = losses - ?, points = points - ? WHERE team_id = ?');
            $upd1->execute([
                $team1Stats['played'],
                $team1Stats['wins'],
                $team1Stats['losses'],
                $team1Stats['points'],
                (int)$match['team1_id'],
            ]);

            $upd2 = $pdo->prepare('UPDATE standings SET played = played - ?, wins = wins - ?, losses = losses - ?, points = points - ? WHERE team_id = ?');
            $upd2->execute([
                $team2Stats['played'],
                $team2Stats['wins'],
                $team2Stats['losses'],
                $team2Stats['points'],
                (int)$match['team2_id'],
            ]);
        }

        $delete = $pdo->prepare('DELETE FROM matches WHERE id = ?');
        $delete->execute([$matchId]);

        if ($delete->rowCount() < 1) {
            $pdo->rollBack();
            return ['ok' => false, 'message' => 'Could not delete this match.'];
        }

        $pdo->commit();

        $deletedType = ($match['status'] ?? '') === 'completed' ? 'Completed match deleted and standings adjusted.' : 'Scheduled match deleted successfully.';
        return ['ok' => true, 'message' => $deletedType, 'status' => (string)($match['status'] ?? '')];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        return ['ok' => false, 'message' => 'Delete failed. Please try again.'];
    }
}

function admin_delete_team(PDO $pdo, int $teamId): array
{
    $existsStmt = $pdo->prepare('SELECT id FROM teams WHERE id = ?');
    $existsStmt->execute([$teamId]);
    if (!$existsStmt->fetch()) {
        return ['ok' => false, 'message' => 'Team not found.'];
    }

    $completedStmt = $pdo->prepare("SELECT COUNT(*) FROM matches WHERE status = 'completed' AND (team1_id = ? OR team2_id = ?)");
    $completedStmt->execute([$teamId, $teamId]);
    $completedCount = (int)$completedStmt->fetchColumn();

    if ($completedCount > 0) {
        return ['ok' => false, 'message' => 'Cannot delete a team that has completed matches.'];
    }

    try {
        $pdo->beginTransaction();

        $deleteUpcoming = $pdo->prepare("DELETE FROM matches WHERE status = 'upcoming' AND (team1_id = ? OR team2_id = ?)");
        $deleteUpcoming->execute([$teamId, $teamId]);

        $deleteStanding = $pdo->prepare('DELETE FROM standings WHERE team_id = ?');
        $deleteStanding->execute([$teamId]);

        $deleteTeam = $pdo->prepare('DELETE FROM teams WHERE id = ?');
        $deleteTeam->execute([$teamId]);

        if ($deleteTeam->rowCount() < 1) {
            $pdo->rollBack();
            return ['ok' => false, 'message' => 'Team could not be deleted.'];
        }

        $pdo->commit();
        return ['ok' => true, 'message' => 'Team deleted successfully.'];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        return ['ok' => false, 'message' => 'Delete failed. Please try again.'];
    }
}
