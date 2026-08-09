<?php include '../../components/header.php'; ?>
<?php include '../../components/navbar.php'; ?>

<link rel="stylesheet" href="../../assets/css/pages/dashboard.css">

<main class="dashboard">

    <!-- Welcome Hero -->
    <section class="welcome-hero">
        <div class="hero-copy">
            <div class="hero-title">
                <span class="eyebrow">Student dashboard</span>
                <h1>Good morning, <span class="user-name">Sohan</span> 👋</h1>
                <p>Everything you need to stay ahead with your classes, notes, and exam prep — all in one place.</p>
            </div>  
            <div class="hero-actions">
                <button class="btn-primary btn-hero">Start Exam Prep</button>
                <a class="btn-secondary btn-hero" href="#courses">Browse courses</a>
            </div>
        </div>

        <div class="hero-summary">
            <div class="hero-stat">
                <span>Weekly progress</span>
                <strong>68%</strong>
                <p>You're on track to finish your learning goal this week.</p>
            </div>
            <div class="hero-stat">
                <span>Study streak</span>
                <strong>6 days</strong>
                <p>Keep the momentum going with daily revision.</p>
            </div>
            <div class="hero-stat">
                <span>Next session</span>
                <strong>1h 20m</strong>
                <p>Database Systems mock exam starts soon.</p>
            </div>
        </div>
    </section>

    <!-- Quick Stats -->
    <section class="stats-row">
        <div class="stat-card">
            <span>Active courses</span>
            <h3>4</h3>
            <p>Courses you are currently studying.</p>
        </div>
        <div class="stat-card">
            <span>Saved notes</span>
            <h3>24</h3>
            <p>Notes ready for revision and exam prep.</p>
        </div>
        <div class="stat-card">
            <span>Completion rate</span>
            <h3>68%</h3>
            <p>The average progress across all your courses.</p>
        </div>
        <div class="stat-card">
            <span>Tasks due</span>
            <h3>3</h3>
            <p>Upcoming deadlines this week.</p>
        </div>
    </section>

    <!-- Courses -->
    <section class="courses-section" id="courses">
        <div class="section-header">
            <div>
                <h2>Your Courses</h2>
                <p class="section-copy">All active learning paths with progress and quick access to continue.</p>
            </div>
            <a href="#">View all courses →</a>
        </div>

        <div class="course-grid">
            <div class="course-card">
                <span class="course-code">SE223</span>
                <h3>Database Systems</h3>
                <p><span>8</span> Topics • <span class="progress">72</span>% complete</p>
                <div class="progress">
                    <div class="progress-fill" style="width: 72%"></div>
                </div>
            </div>
            <div class="course-card">
                <span class="course-code">SE221</span>
                <h3>Software Engineering</h3>
                <p><span>10</span> Topics • <span class="progress">58</span>% complete</p>
                <div class="progress">
                    <div class="progress-fill" style="width: 58%"></div>
                </div>
            </div>
            <div class="course-card">
                <span class="course-code">SE225</span>
                <h3>Web Engineering</h3>
                <p><span>7</span> Topics • <span class="progress">34</span>% complete</p>
                <div class="progress">
                    <div class="progress-fill" style="width: 34%"></div>
                </div>
            </div>
            <div class="course-card">
                <span class="course-code">SE227</span>
                <h3>Data Structures</h3>
                <p><span>9</span> Topics • <span class="progress">81</span>% complete</p>
                <div class="progress">
                    <div class="progress-fill" style="width: 81%"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Study & Prep -->
    <section class="study-sections">
        <div class="notes-card">
            <div class="section-header">
                <h3>Recent Notes</h3>
                <a href="#">See all</a>
            </div>
            <div class="note-item">
                <div class="note-icon"></div>
                <div>
                    <h4>Normalization — Complete Notes</h4>
                    <p>SE223 • 12 pages</p>
                </div>
            </div>
            <div class="note-item">
                <div class="note-icon"></div>
                <div>
                    <h4>ER Diagram Quick Revision</h4>
                    <p>SE223 • 6 pages</p>
                </div>
            </div>
            <div class="note-item">
                <div class="note-icon"></div>
                <div>
                    <h4>Software Testing Cheat Sheet</h4>
                    <p>SE221 • 4 pages</p>
                </div>
            </div>
            <div class="note-item">
                <div class="note-icon"></div>
                <div>
                    <h4>PHP Form Validation</h4>
                    <p>SE225 • 8 pages</p>
                </div>
            </div>
        </div>

        <div class="exam-card">
            <div class="section-header">
                <h3>Exam Prep</h3>
                <a href="#">Start mock test</a>
            </div>
            <p class="muted">Focus on the next study session and high-priority topics.</p>
            <div class="exam-item">
                <span>Normalization</span>
                <span class="tag high">High priority</span>
            </div>
            <div class="exam-item">
                <span>SQL Joins</span>
                <span class="tag high">High priority</span>
            </div>
            <div class="exam-item">
                <span>Subqueries</span>
                <span class="tag practice">Practice</span>
            </div>
            <div class="exam-item">
                <span>ER Model</span>
                <span class="tag review">Review</span>
            </div>
            <button class="btn-secondary btn-light">Continue: 20-question mock test →</button>
        </div>
    </section>

    <!-- Updates -->
    <section class="update-board">
        <div class="section-header">
            <h3>Study updates</h3>
            <a href="#">View timeline</a>
        </div>
        <div class="update-list">
            <div class="update-card">
                <span class="update-badge">New</span>
                <div>
                    <h4>Course note uploaded</h4>
                    <p>New notes added for Database Systems. Check your library now.</p>
                </div>
                <span class="update-time">2h ago</span>
            </div>
            <div class="update-card">
                <span class="update-badge review">Review</span>
                <div>
                    <h4>Mock test feedback</h4>
                    <p>Your last Software Engineering mock test is ready for review.</p>
                </div>
                <span class="update-time">5h ago</span>
            </div>
            <div class="update-card">
                <span class="update-badge tasks">Due</span>
                <div>
                    <h4>Assignment deadline</h4>
                    <p>Web Engineering assignment due tomorrow at 11:59 PM.</p>
                </div>
                <span class="update-time">1d ago</span>
            </div>
        </div>
    </section>

</main>

<?php include '../../components/footer.php'; ?>
