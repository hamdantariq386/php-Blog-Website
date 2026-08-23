<?php

require_once("includes/config.php");


// ==========================================
// GET SLUG FROM URL
// ==========================================

$slug = isset($_GET['id'])
    ? trim($_GET['id'])
    : '';


// ==========================================
// NO SLUG
// ==========================================

if ($slug === '') {

    header('Location: /blog/');
    exit;

}


// ==========================================
// GET ARTICLE
// ==========================================

try {

    $stmt = $db->prepare(
        'SELECT
            articleId,
            articleDescrip,
            articleSlug,
            articleTitle,
            articleContent,
            articleDate
         FROM blog
         WHERE articleSlug = :articleSlug
         LIMIT 1'
    );


    $stmt->execute(array(

        ':articleSlug' => $slug

    ));


    $row = $stmt->fetch(PDO::FETCH_ASSOC);


    // Article not found

    if (!$row) {

        header('Location: /blog/');
        exit;

    }


} catch (PDOException $e) {

    echo '<p class="message">'
        . htmlspecialchars($e->getMessage())
        . '</p>';

    exit;

}

?>


<?php include("head.php"); ?>


<title>
    <?php
    echo htmlspecialchars(
        $row['articleTitle'],
        ENT_QUOTES,
        'UTF-8'
    );
    ?>
    - Techno Smarter
</title>


<meta
    name="description"
    content="<?php
        echo htmlspecialchars(
            $row['articleDescrip'],
            ENT_QUOTES,
            'UTF-8'
        );
    ?>"
>


<meta
    name="keywords"
    content="Article Keywords"
>


<?php include("header.php"); ?>


<!-- ==========================================
     ARTICLE + SIDEBAR
========================================== -->

<div class="page-layout">


    <!-- ======================================
         ARTICLE CONTENT
    ======================================= -->

    <main class="content article-page">


        <!-- Article Title -->

        <h1 class="article-title">

            <?php

            echo htmlspecialchars(
                $row['articleTitle'],
                ENT_QUOTES,
                'UTF-8'
            );

            ?>

        </h1>


        <!-- Article Date -->

        <p class="post-date">

            Posted on

            <?php

            echo date(
                'jS M Y',
                strtotime($row['articleDate'])
            );

            ?>

        </p>


        <hr>


        <!-- Article Content -->

        <div class="article-content">

            <?php

            /*
             * Do NOT htmlspecialchars() articleContent
             * if your database contains HTML formatting.
             */

            echo $row['articleContent'];

            ?>

        </div>


    </main>


    <!-- ======================================
         SIDEBAR
    ======================================= -->

    <?php include("sidebar.php"); ?>


</div>


<?php include("footer.php"); ?>