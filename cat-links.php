<?php

require_once('../includes/config.php');


// ==========================================
// CHECK LOGIN
// ==========================================

if (!$user->is_logged_in()) {
    header('Location: login.php');
    exit;
}


// ==========================================
// CHECK ARTICLE ID
// ==========================================

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$articleId = (int) $_GET['id'];


// ==========================================
// GET ARTICLE
// ==========================================

try {

    $stmt = $db->prepare(
        'SELECT
            articleId,
            articleTitle,
            articleSlug
         FROM blog
         WHERE articleId = :articleId
         LIMIT 1'
    );

    $stmt->execute(array(
        ':articleId' => $articleId
    ));

    $article = $stmt->fetch(PDO::FETCH_ASSOC);


    if (!$article) {
        header('Location: index.php');
        exit;
    }

} catch (PDOException $e) {

    die(
        'Database error: ' .
        htmlspecialchars(
            $e->getMessage(),
            ENT_QUOTES,
            'UTF-8'
        )
    );

}


// ==========================================
// GET ARTICLE CATEGORIES
// ==========================================

try {

    $stmt = $db->prepare(
        'SELECT
            category.categoryId,
            category.categoryName,
            category.categorySlug

         FROM category

         INNER JOIN cat_links
            ON category.categoryId = cat_links.categoryId

         WHERE cat_links.articleId = :articleId

         ORDER BY category.categoryName'
    );

    $stmt->execute(array(
        ':articleId' => $articleId
    ));

    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die(
        'Database error: ' .
        htmlspecialchars(
            $e->getMessage(),
            ENT_QUOTES,
            'UTF-8'
        )
    );

}

?>


<?php include("head.php"); ?>

<title>
    Categories -
    <?php
    echo htmlspecialchars(
        $article['articleTitle'],
        ENT_QUOTES,
        'UTF-8'
    );
    ?>
</title>


<?php include("header.php"); ?>


<!-- ==========================================
     MAIN CONTENT
========================================== -->

<div class="content">


    <h2>
        Article Categories
    </h2>


    <p>

        Article:

        <strong>
            <?php
            echo htmlspecialchars(
                $article['articleTitle'],
                ENT_QUOTES,
                'UTF-8'
            );
            ?>
        </strong>

    </p>


    <hr>


    <?php if (!empty($categories)) { ?>


        <p>
            Categories:
        </p>


        <?php foreach ($categories as $category) { ?>


            <p>

                <a
                    href="../category/<?php
                        echo rawurlencode(
                            $category['categorySlug']
                        );
                    ?>"
                >

                    <?php
                    echo htmlspecialchars(
                        $category['categoryName'],
                        ENT_QUOTES,
                        'UTF-8'
                    );
                    ?>

                </a>

            </p>


        <?php } ?>


    <?php } else { ?>


        <p>
            This article has no categories.
        </p>


    <?php } ?>


</div>


<?php include("sidebar.php"); ?>


<?php include("footer.php"); ?>