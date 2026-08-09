<?php include __DIR__.'/../../../public/components/header.php'; ?>
<?php $guest = true; include __DIR__.'/../../../public/components/navbar.php'; ?>

<link rel="stylesheet" href="/DIU-Study-Hub/public/assets/css/pages/home.css">

<main class="home-page">
    <section class="hero-section">
        <div class="hero-copy">
            <span class="eyebrow">Learn smarter at DIU</span>
            <h1>One platform for notes, quizzes, exam prep, and community support.</h1>
            <p>DIU Study Hub helps you stay organized with course notes, mock tests, community Q&A, and announcements tailored for university students.</p>
            <div class="hero-actions">
                <a class="btn-primary" href="/DIU-Study-Hub/public/login.php">Login</a>
                <a class="btn-secondary" href="/DIU-Study-Hub/public/register.php">Register</a>
            </div>
        </div>

        <div class="hero-card">
            <div class="hero-card-header">
                <span class="card-label">Student learning</span>
                <strong>DIU Study Hub</strong>
            </div>
            <div class="hero-card-body">
                <p>Instant access to lecture notes, course practice, and peer support — all from one dashboard.</p>
                <ul>
                    <li>Fast course note browsing</li>
                    <li>Quick mock tests and progress tracking</li>
                    <li>Community answers and announcements</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="feature-section">
        <div class="section-intro">
            <span class="eyebrow">Core features</span>
            <h2>Everything you need to succeed this semester.</h2>
        </div>
        <div class="feature-grid">
            <article class="feature-card">
                <h3>Course Notes</h3>
                <p>Find and download detailed notes for all your subjects with easy browsing and classifications.</p>
            </article>
            <article class="feature-card">
                <h3>Quiz & Exam Prep</h3>
                <p>Practice with quizzes, track your readiness, and build confidence ahead of exams.</p>
            </article>
            <article class="feature-card">
                <h3>Community Q&A</h3>
                <p>Ask questions, share answers, and learn from classmates across different subjects.</p>
            </article>
            <article class="feature-card">
                <h3>Announcements</h3>
                <p>Stay updated on new uploads, exam alerts, and important campus announcements.</p>
            </article>
        </div>
    </section>

    <section class="steps-section">
        <div class="section-intro">
            <span class="eyebrow">How it works</span>
            <h2>Get started in three simple steps.</h2>
        </div>
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <h4>Create your account</h4>
                <p>Sign up with your student credentials and complete your profile.</p>
            </div>
            <div class="step-card">
                <div class="step-number">2</div>
                <h4>Browse notes and courses</h4>
                <p>Explore course materials, find notes, and join exam prep sessions.</p>
            </div>
            <div class="step-card">
                <div class="step-number">3</div>
                <h4>Study, quiz, and connect</h4>
                <p>Use mock tests, follow progress, and ask questions in the community.</p>
            </div>
        </div>
    </section>

    <section class="home-footer-links">
        <div>
            <h3>Need help?</h3>
            <a href="#">Support center</a>
            <a href="#">Contact us</a>
        </div>
        <div>
            <h3>Study resources</h3>
            <a href="#">Course notes</a>
            <a href="#">Exam prep</a>
        </div>
        <div>
            <h3>About DIU Study Hub</h3>
            <a href="#">Privacy policy</a>
            <a href="#">Terms of service</a>
        </div>
    </section>
</main>

<?php include __DIR__.'/../../../public/components/footer.php'; ?>
