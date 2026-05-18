<?php
include 'config.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = trim($_SESSION['username']); 

$quran_count = 0; $kalma_count = 0; $hadith_count = 0; $namaz_count = 0;

if (isset($conn)) {
    $q_quran = mysqli_query($conn, "SELECT COUNT(DISTINCT item_id) as total FROM save_learning_progress WHERE LOWER(username) = LOWER('$username') AND topic_type = 'quran'");
    if ($q_quran) { $r = mysqli_fetch_assoc($q_quran); $quran_count = isset($r['total']) ? $r['total'] : 0; }

    $q_kalma = mysqli_query($conn, "SELECT COUNT(DISTINCT item_id) as total FROM save_learning_progress WHERE LOWER(username) = LOWER('$username') AND topic_type = 'kalma'");
    if ($q_kalma) { $r = mysqli_fetch_assoc($q_kalma); $kalma_count = isset($r['total']) ? $r['total'] : 0; }

    $q_hadith = mysqli_query($conn, "SELECT COUNT(DISTINCT item_id) as total FROM save_learning_progress WHERE LOWER(username) = LOWER('$username') AND topic_type = 'hadith'");
    if ($q_hadith) { $r = mysqli_fetch_assoc($q_hadith); $hadith_count = isset($r['total']) ? $r['total'] : 0; }

    $q_namaz = mysqli_query($conn, "SELECT COUNT(DISTINCT item_id) as total FROM save_learning_progress WHERE LOWER(username) = LOWER('$username') AND topic_type = 'namaz'");
    if ($q_namaz) { $r = mysqli_fetch_assoc($q_namaz); $namaz_count = isset($r['total']) ? $r['total'] : 0; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Progress Status</title>
    <style>
        body { background-color: #FFF5F7; font-family: 'Segoe UI', sans-serif; margin: 0; padding: 20px; }
        .container { max-width: 500px; margin: 30px auto; }
        .progress-box { background: white; border: 2px solid #D4AF37; border-radius: 12px; padding: 20px; box-shadow: 0 4px 15px rgba(255, 209, 220, 0.5); margin-bottom: 25px; }
        h2 { color: #AA7C11; text-align: center; border-bottom: 2px solid #FFD1DC; padding-bottom: 10px; margin-top: 0; }
        h3 { color: #AA7C11; font-size: 18px; margin-top: 0; margin-bottom: 15px; border-bottom: 1px solid #FFD1DC; padding-bottom: 5px; }
        .stat-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #FFF0F2; color: #4A3E41; font-size: 16px; }
        .stat-row b { color: #AA7C11; background: #FFF0F2; padding: 2px 12px; border-radius: 12px; border: 1px solid #FFD1DC; }
        .history-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; margin-top: 10px; }
        .history-table th { color: #AA7C11; border-bottom: 2px solid #D4AF37; padding: 8px; }
        .history-table td { padding: 8px; border-bottom: 1px solid #FFF0F2; color: #4A3E41; }
        .score-badge { color: #27ae60; font-weight: bold; background: #ebf7ee; padding: 2px 8px; border-radius: 6px; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #D4AF37; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <div class="container">
        <div class="progress-box">
            <h2>📊 Your Progress Dashboard</h2>
            <h3>📖 Learning Modules</h3>
            <div class="stat-row"><span>Surahs Checked:</span> <b><?php echo $quran_count; ?></b></div>
            <div class="stat-row"><span>Kalmas Read:</span> <b><?php echo $kalma_count; ?></b></div>
            <div class="stat-row"><span>Hadith Studied:</span> <b><?php echo $hadith_count; ?></b></div>
            <div class="stat-row"><span>Namaz Steps:</span> <b><?php echo $namaz_count; ?></b></div>
        </div>

        <div class="progress-box">
            <h3>🎯 Quiz Score History</h3>
            <div id="history-container" style="max-height: 220px; overflow-y: auto;">
                </div>
        </div>

        <a href="learning.php" class="back-link">← Go Back to Learning</a>
    </div>

    <script>
        // LocalStorage se history load karke table generate karne ka function
        let quizHistory = localStorage.getItem("quiz_history") ? JSON.parse(localStorage.getItem("quiz_history")) : [];
        let container = document.getElementById("history-container");

        if (quizHistory.length > 0) {
            let html = '<table class="history-table"><tr><th>Date</th><th>Score</th><th>Total</th></tr>';
            quizHistory.forEach(function(row) {
                html += `<tr>
                    <td>${row.date}</td>
                    <td><span class="score-badge">${row.score}</span></td>
                    <td>${row.total}</td>
                </tr>`;
            });
            html += '</table>';
            container.innerHTML = html;
        } else {
            container.innerHTML = '<p style="color: #888; text-align: center; font-size: 14px; margin: 15px 0;">No scores recorded yet. Complete a quiz to view your score history here!</p>';
        }
    </script>
</body>
</html>