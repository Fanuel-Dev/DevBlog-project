<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevBlog // Code Snippets</title>
    <link rel="stylesheet" href="assets/css/snippets.css">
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
            <a href="#" class="nav-link active">Snippets</a>
            <a href="#" class="nav-link">Tutorials</a>
            <a href="dashboard.html" class="nav-link dashboard-shortcut"><i class="fa-solid fa-terminal"></i> Dashboard</a>
        </nav>
    </header>

    <div class="snippets-container">
        <header class="page-title-block">
            <h1>/usr/bin/snippets</h1>
            <p>Curated micro-utilities, configuration boilerplate blueprints, and quick structural hacks.</p>
        </header>

        <div class="snippet-filters">
            <div class="tags-container" id="languageFilters">
                <button class="filter-tag active" data-lang="all">all_libs</button>
                <button class="filter-tag" data-lang="javascript">javascript</button>
                <button class="filter-tag" data-lang="css">css</button>
                <button class="filter-tag" data-lang="docker">dockerfile</button>
            </div>
            <p class="snippet-counter"><span id="activeCount">3</span> item(s) cached</p>
        </div>

        <main class="snippets-grid" id="snippetsGrid">
            
            <div class="snippet-card" data-language="javascript">
                <div class="snippet-meta">
                    <span class="lang-indicator js">JS</span>
                    <span class="snippet-date">Updated today</span>
                </div>
                <h3>Deep Clone Objects Widget</h3>
                <p>A lightweight, structured cloning alternative using vanilla native API routing channels.</p>
                
                <div class="snippet-code-box">
                    <button class="snippet-copy-btn"><i class="fa-regular fa-copy"></i></button>
                    <pre><code><span class="keyword">const</span> <span class="function">deepClone</span> = (<span class="variable">obj</span>) => {
    <span class="keyword">return</span> <span class="variable">structuredClone</span>(<span class="variable">obj</span>);
};</code></pre>
                </div>
            </div>

            <div class="snippet-card" data-language="css">
                <div class="snippet-meta">
                    <span class="lang-indicator css">CSS</span>
                    <span class="snippet-date">2 days ago</span>
                </div>
                <h3>Ultimate Scrollbar Reset</h3>
                <p>Clean modern scroll styling rules tailored explicitly for webkit structural elements.</p>
                
                <div class="snippet-code-box">
                    <button class="snippet-copy-btn"><i class="fa-regular fa-copy"></i></button>
                    <pre><code><span class="variable">::-webkit-scrollbar</span> {
    <span class="keyword">width</span>: <span class="string">8px</span>;
}
<span class="variable">::-webkit-scrollbar-thumb</span> {
    <span class="keyword">background</span>: <span class="string">#30363d</span>;
    <span class="keyword">border-radius</span>: <span class="string">4px</span>;
}</code></pre>
                </div>
            </div>

            <div class="snippet-card" data-language="docker">
                <div class="snippet-meta">
                    <span class="lang-indicator docker">Docker</span>
                    <span class="snippet-date">1 week ago</span>
                </div>
                <h3>Alpine Node Multi-Stage Base</h3>
                <p>Lean optimization base target config layout for staging minimal deployment builds.</p>
                
                <div class="snippet-code-box">
                    <button class="snippet-copy-btn"><i class="fa-regular fa-copy"></i></button>
                    <pre><code><span class="keyword">FROM</span> <span class="string">node:18-alpine</span> <span class="keyword">AS</span> <span class="variable">builder</span>
<span class="keyword">WORKDIR</span> <span class="string">/app</span>
<span class="keyword">COPY</span> <span class="string">package*.json ./</span>
<span class="keyword">RUN</span> <span class="string">npm ci --only=production</span></code></pre>
                </div>
            </div>

        </main>
    </div>

    <script src="assets/js/snippets.js"></script>
</body>
</html>