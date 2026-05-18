<?php
include 'config.php';
session_start();
 
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
 
$verses = [
    "So remember Me; I will remember you. — Surah Al-Baqarah [2:152]",
    "Indeed, with hardship [will be] ease. — Surah Ash-Sharh [94:6]",
    "And My mercy encompasses all things. — Surah Al-A'raf [7:156]"
];
$random_verse = $verses[array_rand($verses)];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Quran App</title>
    <style>
        body { background-color: #FFF5F7; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; border-bottom: 3px solid #D4AF37; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .navbar h2 { color: #AA7C11; margin: 0; font-size: 24px; }
        .nav-links { display: flex; gap: 20px; align-items: center; }
        .nav-links a { text-decoration: none; color: #4A3E41; font-weight: bold; font-size: 15px; transition: 0.3s; }
        .nav-links a:hover { color: #D4AF37; }
        .nav-links a.logout { color: #DC3545; }
        .welcome-box { max-width: 1060px; margin: 40px auto 30px auto; padding: 0 20px; box-sizing: border-box; }
        .welcome-inner { background: white; padding: 30px; border-radius: 15px; border: 1px solid #FFD1DC; box-shadow: 0 4px 15px rgba(255,209,220,0.2); position: relative; overflow: hidden; }
        .welcome-inner::before { content: ''; position: absolute; left: 0; top: 0; height: 100%; width: 6px; background-color: #D4AF37; }
        .welcome-inner h1 { color: #4A3E41; margin: 0 0 10px 0; font-size: 28px; }
        .welcome-inner p { color: #706063; margin: 0; font-size: 16px; }
        .verse-section { margin-top: 20px; padding: 15px 20px; background: #FFFDF7; border-radius: 8px; border: 1px solid #F3EBD3; border-left: 4px solid #D4AF37; }
        .verse-section strong { color: #AA7C11; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; }
        .verse-text { display: block; margin-top: 5px; font-style: italic; color: #4A3E41; font-size: 16px; }
        .card-grid { display: flex; flex-wrap: wrap; max-width: 1060px; margin: 0 auto 40px auto; gap: 25px; padding: 0 20px; box-sizing: border-box; }
        .card { background: white; border: 1px solid #FFD1DC; border-radius: 15px; padding: 30px; flex: 1 1 calc(33% - 25px); min-width: 250px; box-shadow: 0 4px 15px rgba(255,209,220,0.15); text-align: center; box-sizing: border-box; transition: transform 0.3s ease; }
        .card:hover { transform: translateY(-5px); }
        .card h3 { color: #AA7C11; margin: 0 0 12px 0; font-size: 20px; display: flex; align-items: center; justify-content: center; gap: 10px; }
        .card p { color: #706063; font-size: 15px; line-height: 1.5; margin: 0 0 20px 0; }
        .btn-primary { background: #D4AF37; color: white; border: none; padding: 12px 35px; border-radius: 25px; cursor: pointer; font-weight: bold; font-size: 15px; text-decoration: none; display: inline-block; transition: 0.3s; box-shadow: 0 4px 10px rgba(212,175,55,0.3); }
        .btn-primary:hover { background: #AA7C11; }
    </style>
</head>
<body>
 
<div class="navbar">
    <h2>Quranic Portal</h2>
    <div class="nav-links">
        <a href="dashboard.php">Home</a>
        <a href="learning.php">Learning Material</a>
        <a href="quiz.php">Take Quiz</a>
        <a href="progress.php">My Progress</a>
        <a href="tasbhee.php">📿 Tasbhee</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>
 
<div class="welcome-box">
    <div class="welcome-inner">
        <h1>Assalamu Alaikum, <?php echo htmlspecialchars($_SESSION['username']); ?>! 👋</h1>
        <p>Welcome back to your spiritual learning journey.</p>
        <div class="verse-section">
            <strong>Verse of the Day:</strong>
            <span class="verse-text">"<?php echo $random_verse; ?>"</span>
        </div>
    </div>
</div>
 
<div class="card-grid">
    <div class="card">
        <h3>📖 Learning Content</h3>
        <p>Access 15 Ayat, 6 Kalmas, 15 Hadith, and Namaz steps seamlessly through dropdown selections.</p>
        <a href="learning.php" class="btn-primary">Explore</a>
    </div>
 
    <div class="card">
        <h3>📝 Interactive Quizzes</h3>
        <p>Test your knowledge with 10 non-repeating dynamic questions and track your scores live.</p>
        <a href="quiz.php" class="btn-primary">Start Quiz</a>
    </div>
 
    <div class="card">
        <h3>📿 Digital Tasbhee</h3>
        <p>SubhanAllah, Alhamdulillah, AllahuAkbar — 99 counts ke saath apni tasbhee complete karein.</p>
        <a href="tasbhee.php" class="btn-primary">Open</a>
    </div>
</div>
 
</body>
</html>