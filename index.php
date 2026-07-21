






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevBlog // System Stream</title>
    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="app-layout">
        
        <?php



include 'includes/sidebar.php';

?>

        <main class="app-main-stream">
           <?php



include 'includes/navbar.php';

?>

            <section class="articles-feed" id="articlesFeed">
                <?php

include 'config/database.php';

$stmt = $conn->query(

"SELECT *

FROM posts

ORDER BY id DESC"


);


$posts = $stmt->fetchAll();



foreach($posts as $post){

?>
                <article class="feed-card" data-category="devops">
                    <header class="card-header">
                        <div class="meta-row">
                            <span class="card-tag devops">devops</span>
                            <span class="read-time">6 min read</span>
                        </div>
                        <h2 class="card-title"><a href="post.php?id=

<?=$post['id'];?>">
<?=$post['title'];?></a></h2>
                    </header>
                    <p class="card-excerpt"> <?=$post['excerpt'];?> </p>
                    <footer class="card-footer">
                        <span class="pub-date"><?=date("F d, Y",strtotime($post['created_at']))?></span>
                        <div class="interaction-group">
                            <button class="action-btn bookmark-toggle" title="Save to bookmarks"><i class="fa-regular fa-bookmark"></i></button>
                            <span class="views"><i class="fa-regular fa-eye"></i> 14.2K</span>
                        </div>
                    </footer>
                </article>

                

            </section>
             <?php

}

?> 
        </main>

        


    </div>

    <script src="assets/js/index.js"></script>
</body>
</html>