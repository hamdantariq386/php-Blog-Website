<?php

require_once("includes/config.php");

?>

<?php include("head.php"); ?>

<title>Smarter Blog</title>

<?php include("header.php"); ?>


<div class="page-layout">

    <div class="content">

        <?php

        try {

            $stmt = $db->query(
                'SELECT
                    articleId,
                    articleTitle,
                    articleSlug,
                    articleDescrip,
                    articleDate
                 FROM blog
                 ORDER BY articleId DESC'
            );


            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

                ?>

                <article class="blog-post">

                    <br>
                    <br>

                    <h1>

                        <a href="/blog/<?php echo rawurlencode($row['articleSlug']); ?>">

                            <?php
                            echo htmlspecialchars(
                                $row['articleTitle'],
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>

                        </a>

                    </h1>


                    <hr>

                    <br>
<?php

                    //Display the date
echo '<p>Posted on ' .date('jS M Y H:i:s', strtotime($row['articleDate'])).' in ';

$stmt2 = $db->prepare('SELECT categoryName, categorySlug FROM category, cat_links WHERE category.categoryId = cat_links.categoryId AND cat_links.articleId = :articleId');
$stmt2->execute(array(':articleId' => $row['articleId']));

$catRow = $stmt2->fetchAll(PDO::FETCH_ASSOC);
$links = array();
foreach ($catRow as $cat){
    $links[] = "<a href='category/".$cat['categorySlug']."'>".$cat['categoryName']."</a>";
}
echo implode(", ", $links);

echo '</p>';

?>


                    <br>


                    <p class="description">

                        <?php

                        echo htmlspecialchars(
                            $row['articleDescrip'],
                            ENT_QUOTES,
                            'UTF-8'
                        );

                        ?>

                    </p>


                    <br>


                    <p>

                        <a
                            href="/blog/<?php echo rawurlencode($row['articleSlug']); ?>"
                            class="readbtn"
                        >
                            Read More
                        </a>

                    </p>

                </article>

                <?php

            }

        } catch (PDOException $e) {

            echo '<p class="message">
                    Unable to load blog posts.
                  </p>';

            echo '<p>'
                . htmlspecialchars($e->getMessage())
                . '</p>';
        }

        ?>

    </div>


    <?php include("sidebar.php"); ?>


</div>


<?php include("footer.php"); ?>