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
// GET EXISTING ARTICLE
// ==========================================

try {

    $stmt = $db->prepare(
        'SELECT articleId,
                articleTitle,
                articleSlug,
                articleDescrip,
                articleContent,
                articleDate
         FROM blog
         WHERE articleId = :articleId
         LIMIT 1'
    );

    $stmt->execute(array(
        ':articleId' => $articleId
    ));

    $row = $stmt->fetch(PDO::FETCH_ASSOC);


    // Article not found

    if (!$row) {
        header('Location: index.php');
        exit;
    }

} catch (PDOException $e) {

    echo '<p class="message">'
        . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')
        . '</p>';

    exit;
}


// ==========================================
// LOAD ARTICLE VALUES
// ==========================================

$articleTitle   = $row['articleTitle'];
$articleSlug    = $row['articleSlug'];
$articleDescrip = $row['articleDescrip'];
$articleContent = $row['articleContent'];


// ==========================================
// LOAD CURRENT ARTICLE CATEGORIES
// ==========================================

$selectedCategories = array();

try {

    $stmtCat = $db->prepare(
        'SELECT categoryId
         FROM cat_links
         WHERE articleId = :articleId'
    );

    $stmtCat->execute(array(
        ':articleId' => $articleId
    ));

    while ($catRow = $stmtCat->fetch(PDO::FETCH_ASSOC)) {

        $selectedCategories[] = (int) $catRow['categoryId'];

    }

} catch (PDOException $e) {

    $error[] = 'Unable to load article categories: '
        . $e->getMessage();

}


// ==========================================
// ERROR ARRAY
// ==========================================

$error = isset($error) ? $error : array();


// ==========================================
// FORM SUBMITTED
// ==========================================

if (isset($_POST['submit'])) {

    $articleTitle   = trim($_POST['articleTitle'] ?? '');
    $articleSlug    = trim($_POST['articleSlug'] ?? '');
    $articleDescrip = trim($_POST['articleDescrip'] ?? '');
    $articleContent = trim($_POST['articleContent'] ?? '');


    // Get selected categories

    if (
        isset($_POST['categoryId']) &&
        is_array($_POST['categoryId'])
    ) {

        $selectedCategories = array_map(
            'intval',
            $_POST['categoryId']
        );

    } else {

        $selectedCategories = array();

    }


    // ======================================
    // VALIDATION
    // ======================================

    if ($articleTitle == '') {
        $error[] = 'Please enter the title.';
    }

    if ($articleSlug == '') {
        $error[] = 'Please enter the slug.';
    }

    if ($articleDescrip == '') {
        $error[] = 'Please enter the description.';
    }

    if ($articleContent == '') {
        $error[] = 'Please enter the content.';
    }


    // ======================================
    // UPDATE ARTICLE
    // ======================================

    if (empty($error)) {

        try {

            // Start transaction

            $db->beginTransaction();


            // ==================================
            // UPDATE BLOG
            // ==================================

            $stmt = $db->prepare(
                'UPDATE blog
                 SET
                    articleTitle = :articleTitle,
                    articleSlug = :articleSlug,
                    articleDescrip = :articleDescrip,
                    articleContent = :articleContent
                 WHERE articleId = :articleId'
            );


            $stmt->execute(array(

                ':articleTitle'   => $articleTitle,

                ':articleSlug'    => $articleSlug,

                ':articleDescrip' => $articleDescrip,

                ':articleContent' => $articleContent,

                ':articleId'      => $articleId

            ));


            // ==================================
            // DELETE OLD CATEGORY LINKS
            // ==================================

            $stmt = $db->prepare(
                'DELETE FROM cat_links
                 WHERE articleId = :articleId'
            );

            $stmt->execute(array(
                ':articleId' => $articleId
            ));


            // ==================================
            // INSERT NEW CATEGORY LINKS
            // ==================================

            if (!empty($selectedCategories)) {

                $stmt = $db->prepare(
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


                foreach ($selectedCategories as $categoryId) {

                    $stmt->execute(array(

                        ':articleId' => $articleId,

                        ':categoryId' => $categoryId

                    ));

                }

            }


            // ==================================
            // COMMIT
            // ==================================

            $db->commit();


            // ==================================
            // REDIRECT
            // ==================================

            header('Location: index.php?action=updated');
            exit;


        } catch (PDOException $e) {

            // Rollback if something failed

            if ($db->inTransaction()) {
                $db->rollBack();
            }

            $error[] = $e->getMessage();

        }

    }

}

?>


<?php include("head.php"); ?>

<title>Edit Article - Smarter Blog</title>

<?php include("header.php"); ?>


<div class="content">

    <h1>Edit Article</h1>


    <?php

    // ==========================================
    // DISPLAY ERRORS
    // ==========================================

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


    <form action="" method="post">


        <!-- ==================================
             ARTICLE TITLE
        =================================== -->

        <p>

            <label>Article Title</label>

            <br>

            <input
                type="text"
                name="articleTitle"
                style="width:100%;height:40px"
                value="<?php
                    echo htmlspecialchars(
                        $articleTitle,
                        ENT_QUOTES,
                        'UTF-8'
                    );
                ?>"
            >

        </p>


        <!-- ==================================
             ARTICLE SLUG
        =================================== -->

        <p>

            <label>Article Slug</label>

            <br>

            <input
                type="text"
                name="articleSlug"
                style="width:100%;height:40px"
                value="<?php
                    echo htmlspecialchars(
                        $articleSlug,
                        ENT_QUOTES,
                        'UTF-8'
                    );
                ?>"
            >

        </p>


        <!-- ==================================
             SHORT DESCRIPTION
        =================================== -->

        <p>

            <label>
                Short Description (Meta Description)
            </label>

            <br>

            <textarea
                name="articleDescrip"
                rows="6"
                style="width:100%;"
            ><?php
                echo htmlspecialchars(
                    $articleDescrip,
                    ENT_QUOTES,
                    'UTF-8'
                );
            ?></textarea>

        </p>


        <!-- ==================================
             LONG DESCRIPTION
        =================================== -->

        <p>

            <label>
                Long Description (Body Content)
            </label>

            <br>

            <textarea
                name="articleContent"
                rows="20"
                style="width:100%;"
            ><?php
                echo htmlspecialchars(
                    $articleContent,
                    ENT_QUOTES,
                    'UTF-8'
                );
            ?></textarea>

        </p>


        <!-- ==================================
             CATEGORIES
        =================================== -->

        <fieldset>

            <legend>
                <h2>Categories</h2>
            </legend>


            <?php

            try {

                // Get all categories

                $stmt2 = $db->query(
                    'SELECT categoryId, categoryName
                     FROM category
                     ORDER BY categoryName'
                );


                // Display categories

                while (
                    $category = $stmt2->fetch(
                        PDO::FETCH_ASSOC
                    )
                ) {

                    $categoryId = (int)
                        $category['categoryId'];


                    // Check whether this category
                    // belongs to this article

                    $checked = '';

                    if (
                        in_array(
                            $categoryId,
                            $selectedCategories
                        )
                    ) {

                        $checked = 'checked="checked"';

                    }


                    echo '<label style="display:block;margin-bottom:8px;">';

                    echo '<input
                            type="checkbox"
                            name="categoryId[]"
                            value="' . $categoryId . '"
                            ' . $checked . '
                          > ';

                    echo htmlspecialchars(
                        $category['categoryName'],
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    echo '</label>';

                }

            } catch (PDOException $e) {

                echo '<p class="message">'
                    . htmlspecialchars(
                        $e->getMessage(),
                        ENT_QUOTES,
                        'UTF-8'
                    )
                    . '</p>';

            }

            ?>

        </fieldset>


        <!-- ==================================
             BUTTONS
        =================================== -->

        <p>

            <button
                type="submit"
                name="submit"
                class="subbtn"
            >
                Update Article
            </button>


            <button
                type="button"
                class="editbtn"
                onclick="window.location.href='index.php'"
            >
                Cancel
            </button>

        </p>


    </form>


</div>




<?php include("footer.php"); ?>