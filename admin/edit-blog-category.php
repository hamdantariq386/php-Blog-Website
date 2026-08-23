<?php

// ==========================================
// INCLUDE CONFIG
// ==========================================

require_once('../includes/config.php');


// ==========================================
// CHECK LOGIN
// ==========================================

if (!$user->is_logged_in()) {

    header('Location: login.php');
    exit;

}


// ==========================================
// CHECK CATEGORY ID
// ==========================================

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    header('Location: blog-categories.php');
    exit;

}

$categoryId = (int) $_GET['id'];


// ==========================================
// GET CATEGORY
// ==========================================

try {

    $stmt = $db->prepare(
        'SELECT categoryId, categoryName, categorySlug
         FROM category
         WHERE categoryId = :categoryId
         LIMIT 1'
    );

    $stmt->execute(
        array(
            ':categoryId' => $categoryId
        )
    );

    $row = $stmt->fetch(PDO::FETCH_ASSOC);


    // Category does not exist

    if (!$row) {

        header('Location: blog-categories.php');
        exit;

    }


} catch (PDOException $e) {

    die('Database error: ' . $e->getMessage());

}


// ==========================================
// UPDATE CATEGORY
// ==========================================

if (isset($_POST['submit'])) {

    // Get category name

    $categoryName = trim($_POST['categoryName']);


    // ======================================
    // VALIDATION
    // ======================================

    if ($categoryName == '') {

        $error[] = 'Please enter the Category Title.';

    }


    // ======================================
    // UPDATE DATABASE
    // ======================================

    if (!isset($error)) {

        try {

            // Create slug

            $categorySlug = slug($categoryName);


            // Update category

            $stmt = $db->prepare(
                'UPDATE category
                 SET categoryName = :categoryName,
                     categorySlug = :categorySlug
                 WHERE categoryId = :categoryId'
            );


            $stmt->execute(
                array(
                    ':categoryName' => $categoryName,
                    ':categorySlug' => $categorySlug,
                    ':categoryId' => $categoryId
                )
            );


            // ==================================
            // REDIRECT TO CATEGORY PAGE
            // ==================================

            header(
                'Location: blog-categories.php?action=updated'
            );

            exit;


        } catch (PDOException $e) {

            $error[] = 'Database error: ' . $e->getMessage();

        }

    }


    // Keep entered value if validation fails

    $row['categoryName'] = $categoryName;

}

?>


<?php include("head.php"); ?>

<title>Edit Category - Smarter Blog</title>

<?php include("header.php"); ?>


<!-- ==========================================
     ADMIN LAYOUT
========================================== -->

<div class="admin-layout">


    <!-- ======================================
         MAIN CONTENT
    ======================================= -->

    <main class="admin-content">


        <h2 class="admin-page-title">
            Edit Category
        </h2>


        <!-- ==================================
             ERROR MESSAGE
        =================================== -->

        <?php

        if (isset($error)) {

            foreach ($error as $errorMessage) {

                echo '<div class="admin-error">'
                    . htmlspecialchars(
                        $errorMessage,
                        ENT_QUOTES,
                        'UTF-8'
                    )
                    . '</div>';

            }

        }

        ?>


        <!-- ==================================
             EDIT CATEGORY FORM
        =================================== -->

        <form
            action=""
            method="post"
            class="admin-form"
        >


            <!-- Category ID -->

            <input
                type="hidden"
                name="categoryId"
                value="<?php
                    echo (int) $row['categoryId'];
                ?>"
            >


            <!-- Category Name -->

            <div class="form-group">

                <label for="categoryName">
                    Category Title
                </label>


                <input
                    type="text"
                    name="categoryName"
                    id="categoryName"
                    value="<?php
                        echo htmlspecialchars(
                            $row['categoryName'],
                            ENT_QUOTES,
                            'UTF-8'
                        );
                    ?>"
                    placeholder="Enter category name"
                    required
                >

            </div>


            <!-- Buttons -->

            <div class="form-actions">


                <button
                    type="submit"
                    name="submit"
                    class="addbtn"
                >
                    Update Category
                </button>


                <a
                    href="blog-categories.php"
                    class="cancelbtn"
                >
                    Cancel
                </a>


            </div>


        </form>


    </main>


    <!-- ======================================
         RIGHT SIDEBAR
    ======================================= -->

    <?php include("sidebar.php"); ?>


</div>


<?php include("footer.php"); ?>