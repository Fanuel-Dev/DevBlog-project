<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevBlog // System Tutorials</title>
    <link rel="stylesheet" href="assets/css/tutorials.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <header class="blog-navbar">
        <div class="nav-brand">
            <i class="fa-solid fa-code"></i>
            <span>Dev<span>Blog</span></span>
        </div>
        <nav class="nav-links">
            <a href="blog.html" class="nav-link">Articles</a>
            <a href="snippets.html" class="nav-link">Snippets</a>
            <a href="#" class="nav-link active">Tutorials</a>
            <a href="dashboard.html" class="nav-link dashboard-shortcut"><i class="fa-solid fa-terminal"></i> Dashboard</a>
        </nav>
    </header>

    <div class="tutorials-container">
        <header class="page-title-block">
            <h1>man tutorials</h1>
            <p>Comprehensive step-by-step masterclasses and engineering tracks to level up your systems design.</p>
        </header>

        <main class="tracks-list">

            <div class="track-card">
                <div class="track-header">
                    <div class="track-icon devops"><i class="fa-brands fa-docker"></i></div>
                    <div class="track-title-area">
                        <div class="track-badges">
                            <span class="level-badge advanced">Advanced</span>
                            <span class="module-count"><i class="fa-solid fa-layer-group"></i> 4 Modules</span>
                        </div>
                        <h2>Production Grade Docker Deployment Engine</h2>
                        <p>Take container orchestration from local staging to resilient, load-balanced, auto-scaling cloud deployments.</p>
                    </div>
                </div>

                <div class="modules-timeline">
                    <div class="timeline-item completed">
                        <div class="node-marker"><i class="fa-solid fa-check"></i></div>
                        <div class="module-details">
                            <h4>Module 01: Multi-Stage Build Compilations</h4>
                            <p>Slim down build configurations from 1.2GB node baselines to minimal alpine engines.</p>
                        </div>
                    </div>

                    <div class="timeline-item active">
                        <div class="node-marker">02</div>
                        <div class="module-details">
                            <h4>Module 02: Network Isolation & Dynamic Volumes</h4>
                            <p>Configuring custom bridge network segments and persistent mount paths across sandboxed environments.</p>
                            <a href="#" class="btn-resume">Resume Module <i class="fa-solid fa-play"></i></a>
                        </div>
                    </div>

                    <div class="timeline-item locked">
                        <div class="node-marker"><i class="fa-solid fa-lock"></i></div>
                        <div class="module-details">
                            <h4>Module 03: Secure Secret Injectors & Compose</h4>
                            <p>Encrypting runtime system environment hashes without pushing plaintext strings to repository streams.</p>
                        </div>
                    </div>

                    <div class="timeline-item locked">
                        <div class="node-marker"><i class="fa-solid fa-lock"></i></div>
                        <div class="module-details">
                            <h4>Module 04: Health Checks & Restart Orchestration</h4>
                            <p>Configuring proactive system monitoring pings to spin up fresh clusters if downstream metrics decay.</p>
                        </div>
                    </div>
                </div>

                <div class="track-footer">
                    <div class="progress-wrapper">
                        <span class="progress-text">Track Completion: 25%</span>
                        <div class="progress-rail">
                            <div class="progress-fill" style="width: 25%;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="track-card">
                <div class="track-header">
                    <div class="track-icon rust"><i class="fa-solid fa-gear"></i></div>
                    <div class="track-title-area">
                        <div class="track-badges">
                            <span class="level-badge intermediate">Intermediate</span>
                            <span class="module-count"><i class="fa-solid fa-layer-group"></i> 3 Modules</span>
                        </div>
                        <h2>Rust Systems Engineering Fundamentals</h2>
                        <p>Unlock compiled performance gains by mastering safety configurations, strict borrow checkers, and type schemas.</p>
                    </div>
                </div>

                <div class="modules-timeline collapsed">
                    <div class="timeline-item locked">
                        <div class="node-marker">01</div>
                        <div class="module-details">
                            <h4>Module 01: Borrow Checker Guardrails & Ownership</h4>
                            <p>Understanding allocation, stack pointers, references, and mutation bounds without a GC engine.</p>
                        </div>
                    </div>
                    <div class="timeline-item locked">
                        <div class="node-marker">02</div>
                        <div class="module-details">
                            <h4>Module 02: Explicit Error Pipelines & Options</h4>
                            <p>Writing bulletproof applications using native algebraic enum types and matching models.</p>
                        </div>
                    </div>
                </div>

                <div class="track-footer">
                    <div class="progress-wrapper">
                        <span class="progress-text">Track Completion: 0%</span>
                        <div class="progress-rail">
                            <div class="progress-fill" style="width: 0%;"></div>
                        </div>
                    </div>
                    <button class="btn-toggle-modules"><i class="fa-solid fa-chevron-down"></i> Expand Modules</button>
                </div>
            </div>

        </main>
    </div>

    <script src="assets/js/tutorials.js"></script>
</body>
</html>