<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mood Test | Period Care Tracker</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="mood-page">
    <nav class="navbar navbar-dashboard">
        <div class="nav-logo">🌸 Period Care Tracker</div>
        <div class="nav-links">
            <a href="dashboard.php" class="btn btn-nav">Home</a>
            <a href="tracker.php" class="btn btn-nav">Period Tracker</a>
            <a href="logout.php" class="btn btn-nav btn-accent">Logout</a>
        </div>
    </nav>

    <main class="mood-main">
        <div class="container">
            <h1 class="page-title">😊 Mood Test</h1>
            <p class="page-desc">Answer these questions about how you're feeling during your period.</p>
            <form id="moodForm" class="mood-form" onsubmit="return calculateMood(event)">
                <div class="quiz-card">
                    <h3>1. How is your energy level today?</h3>
                    <div class="quiz-options">
                        <label class="quiz-option">
                            <input type="radio" name="q1" value="1" required>
                            <span>Very energetic ⚡</span>
                        </label>
                        <label class="quiz-option">
                            <input type="radio" name="q1" value="2">
                            <span>Normal 😊</span>
                        </label>
                        <label class="quiz-option">
                            <input type="radio" name="q1" value="3">
                            <span>Slightly tired 😴</span>
                        </label>
                        <label class="quiz-option">
                            <input type="radio" name="q1" value="4">
                            <span>Very tired 😩</span>
                        </label>
                    </div>
                </div>
                <div class="quiz-card">
                    <h3>2. How is your mood today?</h3>
                    <div class="quiz-options">
                        <label class="quiz-option">
                            <input type="radio" name="q2" value="1" required>
                            <span>Happy 😄</span>
                        </label>
                        <label class="quiz-option">
                            <input type="radio" name="q2" value="2">
                            <span>Calm 😌</span>
                        </label>
                        <label class="quiz-option">
                            <input type="radio" name="q2" value="3">
                            <span>Irritated 😤</span>
                        </label>
                        <label class="quiz-option">
                            <input type="radio" name="q2" value="4">
                            <span>Very emotional 😢</span>
                        </label>
                    </div>
                </div>
                <div class="quiz-card">
                    <h3>3. Are you experiencing cramps or body pain?</h3>
                    <div class="quiz-options">
                        <label class="quiz-option">
                            <input type="radio" name="q3" value="1" required>
                            <span>No pain 💪</span>
                        </label>
                        <label class="quiz-option">
                            <input type="radio" name="q3" value="2">
                            <span>Mild pain 🤏</span>
                        </label>
                        <label class="quiz-option">
                            <input type="radio" name="q3" value="3">
                            <span>Moderate pain 😣</span>
                        </label>
                        <label class="quiz-option">
                            <input type="radio" name="q3" value="4">
                            <span>Severe pain 😫</span>
                        </label>
                    </div>
                </div>
                <div class="quiz-card">
                    <h3>4. How is your sleep quality?</h3>
                    <div class="quiz-options">
                        <label class="quiz-option">
                            <input type="radio" name="q4" value="1" required>
                            <span>Very good 😴</span>
                        </label>
                        <label class="quiz-option">
                            <input type="radio" name="q4" value="2">
                            <span>Normal 🙂</span>
                        </label>
                        <label class="quiz-option">
                            <input type="radio" name="q4" value="3">
                            <span>Poor 😕</span>
                        </label>
                        <label class="quiz-option">
                            <input type="radio" name="q4" value="4">
                            <span>Very poor 😵</span>
                        </label>
                    </div>
                </div>
                <div class="quiz-card">
                    <h3>5. How is your appetite?</h3>
                    <div class="quiz-options">
                        <label class="quiz-option">
                            <input type="radio" name="q5" value="1" required>
                            <span>Normal 🍽️</span>
                        </label>
                        <label class="quiz-option">
                            <input type="radio" name="q5" value="2">
                            <span>Slightly increased 🍕</span>
                        </label>
                        <label class="quiz-option">
                            <input type="radio" name="q5" value="3">
                            <span>Very hungry 🤤</span>
                        </label>
                        <label class="quiz-option">
                            <input type="radio" name="q5" value="4">
                            <span>No appetite 😶</span>
                        </label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg">Get My Results</button>
            </form>
            <div class="mood-result hidden" id="moodResult">
                <div class="result-mood-card" id="resultCard">
                    <div class="result-emoji" id="resultEmoji"></div>
                    <h2 id="resultTitle"></h2>
                    <p id="resultMessage"></p>
                    <div class="result-score" id="resultScore"></div>
                </div>
                <div class="result-actions">
                    <a href="dashboard.php" class="btn btn-primary">← Back to Home</a>
                    <button class="btn btn-secondary" onclick="retakeTest()">Retake Test</button>
                </div>
            </div>

        </div>
</main>
    <script>
       
        function calculateMood(event) {
           
            event.preventDefault();

            var totalScore = 0;
            for (var i = 1; i <= 5; i++) {
                var selectedAnswer = document.querySelector('input[name="q' + i + '"]:checked');
                if (selectedAnswer === null) {
                    alert('Please answer all questions.');
                    return false;
                }
                totalScore = totalScore + parseInt(selectedAnswer.value);
            }
            var title = "";
            var message = "";
            var emoji = "";
            var cardClass = "";

            if (totalScore <= 9) {
                // HEALTHY MOOD (score 5-9)
                title = "Healthy Mood 🌟";
                message = "You seem to be doing well! Maintain hydration, nutrition, and rest. Keep up the great self-care routine — your body and mind are in harmony.";
                emoji = "🌟";
                cardClass = "result-healthy";

            } else if (totalScore <= 14) {
                // LETHARGIC (score 10-14)
                title = "Lethargic 😴";
                message = "You might be experiencing low energy. Try light exercise like walking or yoga, ensure proper sleep, and stay hydrated. A warm cup of herbal tea can also help.";
                emoji = "😴";
                cardClass = "result-lethargic";

            } else {
                // UNHEALTHY / HIGH STRESS (score 15-20)
                title = "Unhealthy / High Stress ⚠️";
                message = "Your symptoms suggest significant discomfort. Consider rest, hydration, and gentle self-care. If symptoms persist, please consult a healthcare professional.";
                emoji = "⚠️";
                cardClass = "result-unhealthy";
            }
            document.getElementById('resultEmoji').textContent = emoji;
            document.getElementById('resultTitle').textContent = title;
            document.getElementById('resultMessage').textContent = message;
            document.getElementById('resultScore').textContent = 'Your score: ' + totalScore + ' / 20';

            
            var resultCard = document.getElementById('resultCard');
            resultCard.className = 'result-mood-card ' + cardClass;

    
            document.getElementById('moodForm').classList.add('hidden');
            document.getElementById('moodResult').classList.remove('hidden');

            
            document.getElementById('moodResult').scrollIntoView({ behavior: 'smooth' });

            return false;  
        }

        function retakeTest() {
            
            document.getElementById('moodForm').reset();
            document.getElementById('moodResult').classList.add('hidden');
            document.getElementById('moodForm').classList.remove('hidden');

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>

</body>
</html>
