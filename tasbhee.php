<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Digital Tasbhee</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background:#FFF5F7; font-family:'Segoe UI',sans-serif; margin:0; }
        .tasbee-container { text-align:center; padding:60px 20px; }
        #counter {
            font-size:96px; font-weight:bold;
            color:#D4AF37; margin:20px 0;
            text-shadow: 0 4px 15px rgba(212,175,55,0.3);
            transition: transform 0.1s;
        }
        #counter.bump { transform: scale(1.15); }
        .tasbee-btn {
            display:inline-block; padding:16px 50px;
            font-size:22px; font-weight:bold;
            background:#D4AF37; color:white;
            border:none; border-radius:50px;
            cursor:pointer; margin:8px;
            box-shadow:0 6px 20px rgba(212,175,55,0.4);
            transition:0.2s;
        }
        .tasbee-btn:hover { background:#AA7C11; transform:scale(1.05); }
        .tasbee-btn:active { transform:scale(0.97); }
        .reset-btn { background:#A0A0A0; box-shadow:none; font-size:16px; padding:10px 30px; }
        .reset-btn:hover { background:#777; }
        .milestone {
            font-size:18px; color:#AA7C11;
            font-weight:bold; margin-top:10px;
            min-height:28px;
        }
        .progress-bar-wrap {
            width:300px; margin:15px auto;
            background:#FFD1DC; border-radius:20px;
            height:12px; overflow:hidden;
        }
        .progress-bar {
            height:100%; background:#D4AF37;
            border-radius:20px; transition:width 0.3s;
            width:0%;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>📿 Digital Tasbhee</h2>
        <div class="nav-links"><a href="dashboard.php">Dashboard</a></div>
    </div>
 
    <div class="tasbee-container">
        <p style="color:#888; font-size:16px;">SubhanAllah • Alhamdulillah • AllahuAkbar</p>
 
        <div id="counter">0</div>
 
        <div class="progress-bar-wrap">
            <div class="progress-bar" id="progressBar"></div>
        </div>
 
        <div class="milestone" id="milestone"></div>
 
        <br>
        <button class="tasbee-btn" onclick="addCount()">📿 Count</button>
        <br>
        <button class="tasbee-btn reset-btn" onclick="resetCount()">↺ Reset</button>
    </div>
 
    <script>
        let count = 0;
        const display   = document.getElementById('counter');
        const milestone = document.getElementById('milestone');
        const bar       = document.getElementById('progressBar');
 
        function addCount() {
            count++;
            display.innerText = count;
 
            // Bump animation
            display.classList.remove('bump');
            void display.offsetWidth; // reflow
            display.classList.add('bump');
            setTimeout(() => display.classList.remove('bump'), 100);
 
            // Progress bar (out of 33)
            bar.style.width = Math.min((count % 33) / 33 * 100, 100) + '%';
 
            // Milestones
            if (count === 33)        milestone.innerText = '✅ SubhanAllah x33';
            else if (count === 66)   milestone.innerText = '✅ Alhamdulillah x33';
            else if (count === 99)   milestone.innerText = '🌟 AllahuAkbar x33 — Tasbhee Complete!';
            else if (count === 100)  milestone.innerText = '💯 100!';
            else if (count % 100 === 0) milestone.innerText = '🎉 ' + count + ' counts!';
            else                     milestone.innerText = '';
        }
 
        function resetCount() {
            count = 0;
            display.innerText = '0';
            milestone.innerText = '';
            bar.style.width = '0%';
        }
 
        // Keyboard spacebar support
        document.addEventListener('keydown', function(e) {
            if (e.code === 'Space') { e.preventDefault(); addCount(); }
            if (e.code === 'KeyR')  resetCount();
        });
    </script>
</body>
</html>