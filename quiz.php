<?php
include 'config.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Islamic Knowledge Quiz</title>
    <style>
        body { background-color: #FFF5F7; font-family: 'Segoe UI', sans-serif; margin: 0; padding: 20px; }
        .quiz-container { max-width: 600px; margin: 40px auto; background: white; border: 2px solid #D4AF37; border-radius: 15px; padding: 30px; box-shadow: 0 4px 20px rgba(255, 209, 220, 0.6); text-align: center; }
        
        h2 { color: #AA7C11; font-size: 26px; margin-top: 0; border-bottom: 2px solid #FFD1DC; padding-bottom: 10px; }
        .progress-bar { font-size: 14px; color: #AA7C11; font-weight: bold; margin-bottom: 20px; text-align: right; }
        
        .question-text { font-size: 18px; color: #4A3E41; font-weight: 600; margin-bottom: 25px; line-height: 1.5; text-align: left; }
        
        .options-grid { display: flex; flex-direction: column; gap: 12px; margin-bottom: 25px; }
        .option-btn { background: #ffffff; border: 2px solid #FFD1DC; border-radius: 8px; padding: 14px; font-size: 15px; color: #4A3E41; font-weight: 500; cursor: pointer; text-align: left; transition: 0.2s ease; outline: none; }
        .option-btn:hover { background: #FFF0F2; border-color: #D4AF37; color: #AA7C11; }
        .option-btn.correct { background: #d4edda !important; border-color: #c3e6cb !important; color: #155724 !important; }
        .option-btn.wrong { background: #f8d7da !important; border-color: #f5c6cb !important; color: #721c24 !important; }
        
        .action-btn { background-color: #D4AF37; color: white; border: none; padding: 12px 30px; font-size: 16px; font-weight: bold; border-radius: 25px; cursor: pointer; transition: 0.3s; display: none; margin: 0 auto; }
        .action-btn:hover { background-color: #AA7C11; }
        
        #result-box { display: none; }
        .score-display { font-size: 48px; font-weight: bold; color: #AA7C11; margin: 20px 0; }
        .nav-links { display: flex; justify-content: center; gap: 15px; margin-top: 25px; }
        .nav-links a { background: #FFF0F2; border: 1px solid #FFD1DC; color: #AA7C11; padding: 10px 20px; border-radius: 20px; text-decoration: none; font-weight: bold; font-size: 14px; transition: 0.2s; }
        .nav-links a:hover { background: #D4AF37; color: white; border-color: #D4AF37; }
    </style>
</head>
<body>

    <div class="quiz-container">
        <div id="quiz-box">
            <h2>🌙 Noorverse Islamic Quiz</h2>
            <div class="progress-bar" id="question-number">Question 1 of 10</div>
            <div class="question-text" id="question-title">Loading Question...</div>
            
            <div class="options-grid">
                <button class="option-btn" onclick="checkAnswer(0)" id="opt0"></button>
                <button class="option-btn" onclick="checkAnswer(1)" id="opt1"></button>
                <button class="option-btn" onclick="checkAnswer(2)" id="opt2"></button>
                <button class="option-btn" onclick="checkAnswer(3)" id="opt3"></button>
            </div>
            
            <button class="action-btn" id="next-btn" onclick="nextQuestion()">Next Question →</button>
        </div>

        <div id="result-box">
            <h2>🎉 Quiz Completed!</h2>
            <p style="color: #4A3E41; font-size: 16px;">Mubarak! Aapne apna quiz mukammal kar liya hai.</p>
            <div class="score-display"><span id="final-score">0</span> / 10</div>
            <p style="color: #27ae60; font-weight: 600; font-size: 14px;">✅ Progress updated successfully!</p>
            
            <div class="nav-links">
                <a href="quiz.php">🔄 Play Again</a>
                <a href="progress.php" style="background: #D4AF37; color: white;">📊 View Scoreboard</a>
            </div>
        </div>
    </div>

    <script>
        const quizData = [
            { q: "Our Holy Prophet Muhammad (PBUH) belonged to which noble family?", o: ["Hashmi", "Quraishi", "Tamimi", "Umayyad"], a: 0 },
            { q: "In which Islamic month was the Holy Quran first revealed?", o: ["Muharram", "Rajab", "Ramadan", "Shawwal"], a: 2 },
            { q: "What is the total number of Surahs contained within the Holy Quran?", o: ["110", "114", "124", "99"], a: 1 },
            { q: "Who was the first blessed Muazzin of Islam to call the Azan?", o: ["Hazrat Abu Bakr (RA)", "Hazrat Bilal (RA)", "Hazrat Umar (RA)", "Hazrat Ali (RA)"], a: 1 },
            { q: "Which prophet constructed the Holy Kaaba in Makkah initially?", o: ["Hazrat Adam (AS)", "Hazrat Ibrahim (AS)", "Hazrat Musa (AS)", "Hazrat Isa (AS)"], a: 1 },
            { q: "What is the first fundamental pillar of Islam?", o: ["Salah", "Sawm", "Shahadah", "Zakat"], a: 2 },
            { q: "How many times is daily obligatory prayer (Salah) performed?", o: ["3 Times", "4 Times", "5 Times", "6 Times"], a: 2 },
            { q: "Which city is known as the birthplace of Prophet Muhammad (PBUH)?", o: ["Madinah", "Makkah", "Taif", "Jerusalem"], a: 1 },
            { q: "What is the name of the angel responsible for bringing revelations?", o: ["Hazrat Mikaeel (AS)", "Hazrat Israfeel (AS)", "Hazrat Jibril (AS)", "Hazrat Izraeel (AS)"], a: 2 },
            { q: "In which direction do Muslims face while offering prayers?", o: ["East", "West", "Towards Holy Kaaba", "North"], a: 2 }
        ];

        let currentQuestionIndex = 0;
        let userScore = 0;
        let answered = false;

        function loadQuestion() {
            answered = false;
            document.getElementById("next-btn").style.display = "none";
            
            let currentData = quizData[currentQuestionIndex];
            document.getElementById("question-number").innerText = `Question ${currentQuestionIndex + 1} of 10`;
            document.getElementById("question-title").innerText = currentData.q;
            
            for (let i = 0; i < 4; i++) {
                let btn = document.getElementById(`opt${i}`);
                btn.innerText = currentData.o[i];
                btn.className = "option-btn"; 
                btn.disabled = false;
            }
        }

        function checkAnswer(selectedIndex) {
            if (answered) return; 
            answered = true;
            let correctAnswerIndex = quizData[currentQuestionIndex].a;
            
            for (let i = 0; i < 4; i++) {
                document.getElementById(`opt${i}`).disabled = true;
            }
            
            if (selectedIndex === correctAnswerIndex) {
                document.getElementById(`opt${selectedIndex}`).classList.add("correct");
                userScore++;
            } else {
                document.getElementById(`opt${selectedIndex}`).classList.add("wrong");
                document.getElementById(`opt${correctAnswerIndex}`).classList.add("correct");
            }
            document.getElementById("next-btn").style.display = "block";
        }

        function nextQuestion() {
            currentQuestionIndex++;
            if (currentQuestionIndex < quizData.length) {
                loadQuestion();
            } else {
                showResults();
            }
        }

        function showResults() {
            document.getElementById("quiz-box").style.display = "none";
            document.getElementById("result-box").style.display = "block";
            document.getElementById("final-score").innerText = userScore;

            // GUARANTEED LOCAL STORAGE SAVING (No Database Required!)
            let quizHistory = localStorage.getItem("quiz_history") ? JSON.parse(localStorage.getItem("quiz_history")) : [];
            
            let today = new Date();
            let dateString = today.getDate() + " " + today.toLocaleString('default', { month: 'short' }) + ", " + today.getFullYear();
            
            // New entry insert 
            quizHistory.unshift({
                date: dateString,
                score: userScore,
                total: 10
            });
            
            
            localStorage.setItem("quiz_history", JSON.stringify(quizHistory));
        }

        loadQuestion();
    </script>
</body>
</html>