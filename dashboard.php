<?php

session_start();
if (!isset($_SESSION["user_id"])) {
    // Not logged in → redirect to login page
    header("Location: login.php");
    exit();
}
$user_name = htmlspecialchars($_SESSION["user_name"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Period Care Tracker</title>
    <link rel="stylesheet" href="./style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="dashboard-page">
    <nav class="navbar navbar-dashboard">
        <div class="nav-logo">🌸 Period Care Tracker</div>
        <div class="nav-links">
            <a href="tracker.php" class="btn btn-nav">Period Tracker</a>
            <a href="mood.php" class="btn btn-nav">Mood Test</a>
            <a href="logout.php" class="btn btn-nav">Logout</a>
        </div>
    </nav>
    <section class="dashboard-hero">
        <div class="hero-content">
            <h1>Welcome, <?php echo $user_name; ?>! 🌸</h1>
            <p class="hero-subtitle">Welcome to your personal cycle tracker. Stay in tune with your body.</p>
        </div>
        <div class="hero-decoration">
            <div class="floating-circle c1"></div>
            <div class="floating-circle c2"></div>
            <div class="floating-circle c3"></div>
        </div>
    </section>
    <section class="quick-actions">
        <div class="container">
            <h2 class="section-title">Know Your Cycle Phases</h2>
            <div class="phases-grid">
                <div class="phase-card">
                    <div class="phase-number">01</div>
                    <h3>🩸 Menstruation</h3>
                    <p>Day 1–5 of your cycle. The uterine lining sheds, causing your period. You may feel tired or experience cramps. Rest and hydration are key during this phase.</p>
                </div>
                <div class="phase-card">
                    <div class="phase-number">02</div>
                    <h3>🌱 Follicular Phase</h3>
                    <p>Day 1–13. Estrogen rises and you start to feel more energetic and positive. This is a great time for new projects, socializing, and exercise.</p>
                </div>
                <div class="phase-card">
                    <div class="phase-number">03</div>
                    <h3>✨ Ovulation</h3>
                    <p>Day 14 (approx). Energy and confidence peak. You may feel your most social and productive. This is when fertility is highest.</p>
                </div>
                <div class="phase-card">
                    <div class="phase-number">04</div>
                    <h3>🍂 Luteal Phase</h3>
                    <p>Day 15–28. Progesterone rises, energy dips. PMS symptoms like bloating, mood swings, and cravings may appear. Self-care and gentle movement help.</p>
                </div>

            </div>
        </div>
    </section>
    <section class="tips-section">
        <div class="container">
            <h2 class="section-title">💗 Self-Care Tips</h2>
            <div class="tips-grid">

                <div class="tip-card">
                    <h3>🥤 Stay Hydrated</h3>
                    <p>Drink at least 8 glasses of water daily. Warm water or herbal teas like chamomile and ginger can ease cramps and bloating.</p>
                </div>

                <div class="tip-card">
                    <h3>🧘 Gentle Exercise</h3>
                    <p>Light yoga, stretching, or a calm walk can boost your mood and reduce period pain. Listen to your body and don't overdo it.</p>
                </div>

                <div class="tip-card">
                    <h3>😴 Prioritize Sleep</h3>
                    <p>Aim for 7–9 hours of quality sleep. Your body heals and recovers during rest, which is especially important during menstruation.</p>
                </div>

                <div class="tip-card">
                    <h3>🍎 Eat Well</h3>
                    <p>Focus on iron-rich foods like spinach and lentils, magnesium from dark chocolate and nuts, and omega-3 from fish to support your cycle.</p>
                </div>

            </div>
        </div>
    </section>
    <section class="about" id="about-periods">
        <div class="container">
            <h2 class="section-title">About Periods</h2>
            <div class="about-grid">
                <div class="about-card">
                    <h3>🔄 Understanding Your Cycle</h3>
                    <p>The menstrual cycle is controlled by hormones like estrogen and progesterone. A typical cycle lasts 21–35 days and consists of four phases: menstruation, the follicular phase, ovulation, and the luteal phase. Each phase brings different hormonal changes that affect your body and mood.</p>
                </div>
                <div class="about-card">
                    <h3>🧠 Hormonal Changes</h3>
                    <p>During your cycle, rising and falling hormone levels can affect your energy, mood, appetite, and sleep. Tracking these patterns helps you understand your body better, plan activities around your energy levels, and recognize when to rest and recharge.</p>
                </div>

            </div>
        </div>
    </section>
    <footer class="footer">
        <p>🌸 Period Care Tracker 2026 — Take care of yourself.</p>
    </footer>

</body>
</html>
