<?php
require_once "../config/database.php";
$sql = "
SELECT users.username, quiz_attempts.score
FROM quiz_attempts
JOIN users ON users.id=quiz_attempts.user_id
ORDER BY score DESC
LIMIT 10
";
$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll();
$page_title = 'Leaderboard - Quiz Platform';
include 'layout/header.php';
?>

<h2 class="section-heading">Leaderboard</h2>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped leaderboard-table table-hover mb-0">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Score</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $rank = 1;
                foreach ($rows as $r):
                    $rankClass = $rank <= 3 ? "rank-{$rank}" : "rank-default";
                ?>
                <tr>
                    <td><span class="rank-badge <?php echo $rankClass; ?>"><?php echo $rank; ?></span></td>
                    <td><?php echo htmlspecialchars($r['username']); ?></td>
                    <td><strong><?php echo (int) $r['score']; ?></strong></td>
                </tr>
                <?php
                $rank++;
                endforeach;
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (empty($rows)): ?>
<div class="alert alert-info mt-3">No attempts yet. Be the first to take a quiz!</div>
<?php endif; ?>

<?php include 'layout/footer.php'; ?>
