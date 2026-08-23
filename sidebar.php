<aside class="sidebar">

    <h2>Recent Articles</h2>

<?php

$recent = $db->query(
    'SELECT articleTitle, articleSlug
     FROM blog
     ORDER BY articleId DESC
     LIMIT 6'
);

while ($row = $recent->fetch()) {

    echo '<a href="http://localhost:8081/blog/'
        . $row['articleSlug']
        . '">'
        . $row['articleTitle']
        . '</a><br>';
}
?>


    <div class="sidebar-section">

        <h2 class="sidebar-title">
            Categories
        </h2>

        <div class="sidebar-links">

            <?php
            $stmt = $db->query('SELECT categoryName, categorySlug FROM category ORDER BY categoryId DESC');
            while($row = $stmt->fetch()){
                echo '<a href="/blog/category/'.$row['categorySlug'].'"><span>'.$row['categoryName'].'</span></a>';
            }
            ?>

        </div>

    </div>


    <div class="sidebar-section">

        <h2 class="sidebar-title">
            Tags
        </h2>

        <div class="sidebar-tags">

            <a href="#">Technology</a>

            <a href="#">Business</a>

            <a href="#">SEO</a>

            <a href="#">Marketing</a>

        </div>

    </div>

</aside>