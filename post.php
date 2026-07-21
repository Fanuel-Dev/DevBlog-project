<?php
include "config/db.php";

// Get post ID
$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Load post
$post = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$post->execute([$post_id]);
$article = $post->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    die("Post not found.");
}
?>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Optimizing Relational MySQL Query Pools in PHP // DevBlog</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-base: #0f172a;
            --bg-surface: #1e293b;
            --bg-input: #0f172a;
            --border-subtle: #334155;
            --accent-primary: #38bdf8;
            --accent-hover: #7dd3fc;
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --code-bg: #0b0f19;
            --code-text: #f43f5e;
            --success-green: #10b981;
            --error-red: #ef4444;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background-color: var(--bg-base);
            color: var(--text-primary);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            line-height: 1.7;
            -webkit-font-smoothing: antialiased;
        }

        /* --- GLOBAL NAVIGATION HEADER --- */
        .global-header {
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border-subtle);
            padding: 16px 40px;
            position: sticky;
            top: 0;
            z-index: 10;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .brand {
            font-weight: 700;
            font-size: 1.1rem;
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .brand i { color: var(--accent-primary); }
        .nav-back-btn {
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: color 0.15s;
        }
        .nav-back-btn:hover { color: #fff; }

        /* --- ARTICLE LAYOUT CORE CONTAINER --- */
        .article-grid {
            max-width: 1300px;
            margin: 0 auto;
            padding: 40px 20px;
            display: grid;
            grid-template-columns: 1fr 280px;
            gap: 40px;
        }

        /* --- METADATA & HERO BLOCKS --- */
        .post-meta-strip {
            display: flex;
            gap: 16px;
            align-items: center;
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin-bottom: 16px;
        }
        .category-badge {
            background: rgba(56, 189, 248, 0.1);
            color: var(--accent-primary);
            padding: 2px 10px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
        }
        .post-title {
            font-size: 2.5rem;
            font-weight: 800;
            line-height: 1.25;
            color: #fff;
            margin-bottom: 24px;
        }
        .featured-image-wrapper {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border-subtle);
            margin-bottom: 32px;
            background: var(--bg-surface);
            height: 380px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
        }
        .featured-image-wrapper i { font-size: 4rem; }

        /* --- TYPOGRAPHY EDITORIAL CONTENT CANVAS --- */
        .editorial-canvas h2 {
            font-size: 1.6rem;
            color: #fff;
            margin: 36px 0 16px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--border-subtle);
        }
        .editorial-canvas p { margin-bottom: 20px; color: #cbd5e1; font-size: 1.05rem; }
        .editorial-canvas code {
            background: var(--code-bg); color: var(--code-text);
            padding: 2px 6px; border-radius: 4px; font-size: 0.9rem; font-family: monospace;
        }
        .editorial-canvas pre {
            background: var(--code-bg); border: 1px solid var(--border-subtle);
            padding: 20px; border-radius: 8px; overflow-x: auto; margin-bottom: 24px;
        }
        .editorial-canvas pre code { background: transparent; color: #f8fafc; padding: 0; font-size: 0.85rem; }

        /* --- SIDEBAR DOCUMENT ATTACHMENTS --- */
        .aside-panel { position: sticky; top: 110px; height: fit-content; display: flex; flex-direction: column; gap: 28px; }
        .toc-wrapper { background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: 8px; padding: 20px; }
        .panel-heading { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--text-secondary); letter-spacing: 0.5px; margin-bottom: 12px; }
        .toc-list { list-style: none; display: flex; flex-direction: column; gap: 8px; }
        .toc-link { font-size: 0.85rem; color: var(--text-muted); text-decoration: none; transition: color 0.15s; display: block; }
        .toc-link:hover { color: var(--accent-primary); }

        /* --- EXTENDED COMMENT MODULE FORM --- */
        .comment-section { margin-top: 56px; border-top: 1px solid var(--border-subtle); padding-top: 40px; max-width: 800px; }
        .comment-section h3 { margin-bottom: 8px; font-size: 1.4rem; color: #fff; }
        .comment-subtitle { color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 24px; }
        
        .comment-form {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-bottom: 36px;
        }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group label { font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-secondary); }
        
        .comment-form input, .comment-form textarea {
            width: 100%; padding: 12px 14px; background: var(--bg-base); border: 1px solid var(--border-subtle);
            border-radius: 6px; color: #fff; font-size: 0.9rem; outline: none; transition: border-color 0.15s;
        }
        .comment-form textarea { resize: vertical; min-height: 120px; line-height: 1.6; }
        .comment-form input:focus, .comment-form textarea:focus { border-color: var(--accent-primary); }
        
        .btn-submit {
            background: var(--accent-primary); color: var(--bg-base); border: none; padding: 12px 24px;
            font-size: 0.85rem; font-weight: 700; border-radius: 6px; cursor: pointer; align-self: flex-start;
            transition: background 0.15s; display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-submit:hover { background: var(--accent-hover); }

        /* Notification Banner Rules */
        .form-banner { padding: 12px 16px; border-radius: 6px; font-size: 0.85rem; font-weight: 500; display: none; }
        .form-banner.success { background: rgba(16, 185, 129, 0.1); color: var(--success-green); border: 1px solid rgba(16, 185, 129, 0.2); }

        /* Comments Feed Stack */
        .comments-feed { display: flex; flex-direction: column; gap: 16px; }
        .comment-node { background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: 8px; padding: 16px 20px; }
        .comment-meta { display: flex; justify-content: space-between; font-size: 0.8rem; color: var(--text-muted); margin-bottom: 8px; }
        .comment-author { font-weight: 600; color: #fff; display: inline-flex; align-items: center; gap: 6px; }
        .comment-author i { color: var(--accent-primary); font-size: 0.75rem; }
        .comment-body { font-size: 0.9rem; color: #cbd5e1; }

        @media (max-width: 900px) {
            .article-grid { grid-template-columns: 1fr; }
            .aside-panel { display: none; }
            .post-title { font-size: 2rem; }
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <header class="global-header">
        <a href="#" class="brand">
           <i class="fa-solid fa-code"></i>
                <span>Dev<span>Blog</span></span>
        </a>
        <a href="index.php" class="nav-back-btn"><i class="fa-solid fa-arrow-left"></i>Back</a>
    </header>

    <div class="article-grid">
        <main>
            <article>
                <div class="post-meta-strip">
                    <span class="category-badge">Database Engineering</span>
                    <span>•</span>
                    <span id="readTimeTracker">Calculating reading metrics...</span>
                </div>

                <h1 class="post-title"> <?= htmlspecialchars($article['title']) ?> </h1>

                <div class="featured-image-wrapper">
                    
                     <?php if (!empty($article['featured_image'])) : ?>
        <img src="uploads/posts/<?= htmlspecialchars($article['featured_image']) ?>" width="700">
    <?php endif; ?>
    
                </div>

                <div class="editorial-canvas" id="contentBody">
                    <p>        <?= nl2br(htmlspecialchars($article['content'])) ?>
</p>
                    
          <?php

$stmt = $pdo->prepare("
    SELECT *
    FROM code_blocks
    WHERE post_id = ?
    ORDER BY id ASC
");

$stmt->execute([$post_id]);

while ($code = $stmt->fetch(PDO::FETCH_ASSOC)) {

    if (!empty($code['title'])) {
        echo "<h4>" . htmlspecialchars($code['title']) . "</h4>";
    }

    echo '<pre><code class="language-' . htmlspecialchars($code['language']) . '">';
    echo htmlspecialchars($code['code']);
    echo '</code></pre>';
}
?>

                    
                </div>
            </article>

          






            <section class="comment-section">
                <h3>Discussion Thread</h3>
                <p class="comment-subtitle">Share your insights or ask questions regarding this system configuration.</p>
                
                <div class="form-banner success" id="formNotice">Comment logged successfully inside the runtime view array.</div>
                   <div id="comments"></div>
                <form class="comment-form" id="commentForm">
                   
                    <div class="form-row">
                        <div class="form-group">
                            <label for="authorName">Screen Name / Handle</label>
                            <input type="text" id="name" placeholder="e.g., kernel_panic" required>
                        </div>
                        <div class="form-group">
                            <label for="authorEmail">Email Address (Not Public)</label>
                            <input type="email" id="email" placeholder="e.g., engineer@domain.com" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="commentMessage">Comment Text Statement</label>
                        <textarea id="comment" placeholder="Provide clear technical feedback or alternative workflow methodologies..." required></textarea>
                    </div>
                    <button type="submit" class="btn-submit">
                        <i class="fa-solid fa-paper-plane"></i> Broadcast Message
                    </button>
                </form>

                <div class="comments-feed" id="commentsContainer">
    <?php

$stmt = $pdo->prepare("
SELECT *
FROM comments
WHERE post_id = ?
AND status = 'approved'
ORDER BY created_at DESC
");

$stmt->execute([$post_id]);

$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

if(count($comments)==0){

    echo "<p>No comments yet.</p>";

}else{

    foreach($comments as $row){

?>
                    <div class="comment-node">
                        <div class="comment-meta">
                            <span class="comment-author"><i class="fa-solid fa-user-gear"></i> <?= htmlspecialchars($row['name']) ?></span>
                            <span><?= htmlspecialchars($row['created_at']) ?></span>
                        </div>
                        <p class="comment-body"><?= nl2br(htmlspecialchars($row['comment'])) ?></p>
                    </div>
                    <?php

    }

}

?>
                </div>
            </section>
        </main>

        <aside class="aside-panel">
            <div class="toc-wrapper">
                <div class="panel-heading">Document Map</div>
                <nav>
                    <ul class="toc-list" id="tocTarget"></ul>
                </nav>
            </div>
        </aside>
    </div>
    <script src="comment.js"></script>


    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const contentBody = document.getElementById('contentBody');
            const tocTarget = document.getElementById('tocTarget');
            const readTimeTracker = document.getElementById('readTimeTracker');
            
            const commentForm = document.getElementById('extendedCommentForm');
            const authorName = document.getElementById('authorName');
            const commentMessage = document.getElementById('commentMessage');
            const commentsContainer = document.getElementById('commentsContainer');
            const formNotice = document.getElementById('formNotice');

            // --- 1. Dynamic Table of Contents Generator Loop ---
            const headings = contentBody.querySelectorAll('h2');
            if (headings.length > 0) {
                headings.forEach(heading => {
                    const li = document.createElement('li');
                    const a = document.createElement('a');
                    a.className = 'toc-link';
                    a.href = `#${heading.id}`;
                    a.innerText = heading.innerText;
                    li.appendChild(a);
                    tocTarget.appendChild(li);
                });
            } else {
                tocTarget.innerHTML = `<span style="color: var(--text-muted); font-size: 0.8rem; font-style: italic;">No mappings resolved.</span>`;
            }

            // --- 2. Live Automated Reading Metric Calculator ---
            const textString = contentBody.innerText;
            const wordCount = textString.split(/\s+/).filter(word => word.length > 0).length;
            const calculatedMinutes = Math.max(1, Math.ceil(wordCount / 200));
            readTimeTracker.innerText = `${calculatedMinutes} min read (${wordCount} words)`;

            // --- 3. Interactive Multi-Input Form Submission Subsystem ---
            commentForm.addEventListener('submit', (e) => {
                e.preventDefault();
                
                const name = authorName.value.trim();
                const text = commentMessage.value.trim();
                
                if (!name || !text) return;

                // Create and insert a clean, sanitized comment node element
                const newNode = document.createElement('div');
                newNode.className = 'comment-node';
                newNode.innerHTML = `
                    <div class="comment-meta">
                        <span class="comment-author"><i class="fa-solid fa-user"></i> ${escapeHTML(name)}</span>
                        <span>Just now</span>
                    </div>
                    <p class="comment-body">${escapeHTML(text)}</p>
                `;

                commentsContainer.insertBefore(newNode, commentsContainer.firstChild);
                
                // Clear inputs and cycle the success banner visibility state
                commentForm.reset();
                formNotice.style.display = 'block';
                setTimeout(() => { formNotice.style.display = 'none'; }, 4000);
            });

            function escapeHTML(str) {
                return str.replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m]));
            }
        });
    </script>
</body>
</html>