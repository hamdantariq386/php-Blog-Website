<?php

require_once('../includes/config.php');


/* ==========================================
   LOGIN CHECK
   ========================================== */

if (!$user->is_logged_in()) {

    header('Location: login.php');

    exit;
}


/* ==========================================
   ERROR ARRAY
   ========================================== */

$error = array();


/* ==========================================
   FORM SUBMISSION
   ========================================== */

if (isset($_POST['submit'])) {


    /* ==========================================
       GET FORM DATA
       ========================================== */

    $articleTitle = trim(
        $_POST['articleTitle'] ?? ''
    );

    $articleDescrip = trim(
        $_POST['articleDescrip'] ?? ''
    );

    $articleContent = trim(
        $_POST['articleContent'] ?? ''
    );


    /* ==========================================
       GET CATEGORIES
       ========================================== */

    $selectedCategories = array();

    if (
        isset($_POST['categoryId']) &&
        is_array($_POST['categoryId'])
    ) {

        $selectedCategories = $_POST['categoryId'];
    }


    /* ==========================================
       VALIDATION
       ========================================== */

    if ($articleTitle == '') {

        $error[] = 'Please enter the title.';
    }


    if ($articleDescrip == '') {

        $error[] = 'Please enter the description.';
    }


    if ($articleContent == '') {

        $error[] = 'Please enter the content.';
    }


    /* ==========================================
       SAVE ARTICLE
       ========================================== */

    if (empty($error)) {

        try {


            /* ==========================================
               CREATE SLUG
               ========================================== */

            $articleSlug = slug($articleTitle);


            /* ==========================================
               INSERT ARTICLE
               ========================================== */

            $stmt = $db->prepare(

                'INSERT INTO blog
                (
                    articleTitle,
                    articleSlug,
                    articleDescrip,
                    articleContent,
                    articleDate
                )
                VALUES
                (
                    :articleTitle,
                    :articleSlug,
                    :articleDescrip,
                    :articleContent,
                    :articleDate
                )'

            );


            $stmt->execute(array(

                ':articleTitle' =>
                    $articleTitle,

                ':articleSlug' =>
                    $articleSlug,

                ':articleDescrip' =>
                    $articleDescrip,

                ':articleContent' =>
                    $articleContent,

                ':articleDate' =>
                    date('Y-m-d H:i:s')

            ));


            /* ==========================================
               GET ARTICLE ID
               ========================================== */

            $articleId = $db->lastInsertId();


            /* ==========================================
               INSERT CATEGORIES
               ========================================== */

            if (!empty($selectedCategories)) {


                $stmtCategory = $db->prepare(

                    'INSERT INTO cat_links
                    (
                        articleId,
                        categoryId
                    )
                    VALUES
                    (
                        :articleId,
                        :categoryId
                    )'

                );


                foreach (
                    $selectedCategories
                    as $categoryId
                ) {


                    $categoryId = (int) $categoryId;


                    if ($categoryId > 0) {

                        $stmtCategory->execute(array(

                            ':articleId' =>
                                $articleId,

                            ':categoryId' =>
                                $categoryId

                        ));
                    }
                }
            }


            /* ==========================================
               SEND EMAIL NOTIFICATIONS
               ========================================== */

            $mailResult =
                sendNewArticleNotifications(

                    $db,

                    $articleId,

                    $articleTitle,

                    $articleDescrip,

                    $articleSlug
                );


            /* ==========================================
               REDIRECT AFTER SUCCESS
               ========================================== */

            header(

                'Location: index.php?action=added' .
                '&sent=' .
                (int) $mailResult['sent'] .
                '&failed=' .
                (int) $mailResult['failed']

            );

            exit;


        } catch (PDOException $e) {

            $error[] =
                'Database error: ' .
                $e->getMessage();
        }
    }
}

?>

<?php include("head.php"); ?>

<title>Add New Article - Smarter Blog</title>


<!-- ==========================================
     TINYMCE
     ========================================== -->

<script src="//tinymce.cachefly.net/4.0/tinymce.min.js"></script>

<script type="text/javascript">

tinymce.init({

    mode: "specific_textareas",

    editor_selector: "mceEditor",

    plugins: [
        "advlist autolink lists link image charmap print preview anchor",
        "searchreplace visualblocks code fullscreen",
        "insertdatetime media table contextmenu paste"
    ],

    toolbar:
        "insertfile undo redo | styleselect | bold italic | " +
        "alignleft aligncenter alignright alignjustify | " +
        "bullist numlist outdent indent | link image"

});

</script>


<?php include("header.php"); ?>


<div class="content">


    <!-- ==========================================
         PAGE TITLE
         ========================================== -->

    <h1>Add New Article</h1>


    <!-- ==========================================
         ERROR MESSAGES
         ========================================== -->

    <?php

    if (!empty($error)) {

        foreach ($error as $errorMessage) {

            echo '<p class="message">'
                . htmlspecialchars(
                    $errorMessage,
                    ENT_QUOTES,
                    'UTF-8'
                )
                . '</p>';
        }
    }

    ?>


    <!-- ==========================================
         ARTICLE FORM
         ========================================== -->

    <form action="" method="post">


        <!-- ==========================================
             ARTICLE TITLE
             ========================================== -->

        <h2>

            <label>
                Article Title
            </label>

            <br>

            <input
                type="text"
                name="articleTitle"
                style="width:100%;height:40px"
                value="<?php

                    echo isset($_POST['articleTitle'])

                        ? htmlspecialchars(
                            $_POST['articleTitle'],
                            ENT_QUOTES,
                            'UTF-8'
                        )

                        : '';

                ?>"
            >

        </h2>


        <!-- ==========================================
             SHORT DESCRIPTION
             ========================================== -->

        <h2>

            <label>
                Short Description (Meta Description)
            </label>

            <br>

            <textarea
                name="articleDescrip"
                cols="120"
                rows="6"
            ><?php

                echo isset($_POST['articleDescrip'])

                    ? htmlspecialchars(
                        $_POST['articleDescrip'],
                        ENT_QUOTES,
                        'UTF-8'
                    )

                    : '';

            ?></textarea>

        </h2>


        <!-- ==========================================
             ARTICLE CONTENT
             ========================================== -->

        <h2>

            <label>
                Long Description (Body Content)
            </label>

            <br>

            <textarea
                name="articleContent"
                id="textarea1"
                class="mceEditor"
                cols="120"
                rows="20"
            ><?php

                echo isset($_POST['articleContent'])

                    ? htmlspecialchars(
                        $_POST['articleContent'],
                        ENT_QUOTES,
                        'UTF-8'
                    )

                    : '';

            ?></textarea>

        </h2>


        <!-- ==========================================
             CATEGORIES
             ========================================== -->

        <fieldset>

            <legend>
                <h2>Categories</h2>
            </legend>


            <?php

            $stmt2 = $db->query(

                'SELECT categoryId, categoryName
                 FROM category
                 ORDER BY categoryName'

            );


            $selectedCategories = array();


            if (
                isset($_POST['categoryId']) &&
                is_array($_POST['categoryId'])
            ) {

                $selectedCategories =
                    $_POST['categoryId'];
            }


            while (
                $row2 =
                $stmt2->fetch(PDO::FETCH_ASSOC)
            ) {


                $checked = '';


                if (
                    in_array(
                        $row2['categoryId'],
                        $selectedCategories
                    )
                ) {

                    $checked =
                        "checked='checked'";
                }

                ?>

                <label>

                    <input
                        type="checkbox"
                        name="categoryId[]"
                        value="<?php
                            echo (int)
                                $row2['categoryId'];
                        ?>"
                        <?php
                            echo $checked;
                        ?>
                    >

                    <?php

                    echo htmlspecialchars(
                        $row2['categoryName'],
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    ?>

                </label>

                <br>

                <?php
            }

            ?>

        </fieldset>


        <br>


        <!-- ==========================================
             SUBMIT
             ========================================== -->

        <button
            type="submit"
            name="submit"
            class="subbtn"
        >
            Submit
        </button>


    </form>

</div>


<?php include("footer.php"); ?>