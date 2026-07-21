<h1>

<?=$post['title'];?>

</h1>

<img

src="uploads/posts/

<?=$post['featured_image'];?>"

>

<div>

<?=$post['content'];?>

</div>

<?php

$codes = $conn->prepare(

"SELECT *

FROM code_blocks

WHERE post_id=?"

);

$codes->execute([

$post['id']

]);

while(

$code = $codes->fetch()

){

?>

<h3>

<?=$code['title'];?>

</h3>

<pre>

<code class="language-

<?=$code['language'];?>">

<?=htmlspecialchars(

$code['code']

)?>

</code>

</pre>

<?php

}

?>


<?php

$tags = $conn->prepare(

"

SELECT tags.name

FROM tags

JOIN post_tags

ON tags.id=post_tags.tag_id

WHERE post_tags.post_id=?

"

);

$tags->execute([

$post['id']

]);

while(

$t = $tags->fetch()

){

?>

<span class="tag">

<?=$t['name'];?>

</span>

<?php

}

?>