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
// VARIABLES
// ==========================================

$categoryName = '';
$categorySlug = '';
$error = '';


// ==========================================
// ADD CATEGORY
// ==========================================

if (isset($_POST['submit'])) {


    // Get form values

    $categoryName = trim($_POST['categoryName']);
    $categorySlug = trim($_POST['categorySlug']);


    // ==========================================
    // VALIDATE CATEGORY NAME
    // ==========================================

    if ($categoryName == '') {

        $error = 'Please enter category name.';

    } else {


        // ==========================================
        // CREATE SLUG AUTOMATICALLY
        // ==========================================

        if ($categorySlug == '') {

            $categorySlug = strtolower($categoryName);

            // Replace spaces and special characters
            $categorySlug = preg_replace(
                '/[^a-z0-9]+/',
                '-',
                $categorySlug
            );

            // Remove hyphens from beginning/end
            $categorySlug = trim(
                $categorySlug,
                '-'
            );
        }


        try {


            // ==========================================
            // CHECK DUPLICATE CATEGORY
            // ==========================================

            $stmt = $db->prepare(
                'SELECT categoryId
                 FROM category
                 WHERE categoryName = :categoryName
                 LIMIT 1'
            );


            $stmt->execute(
                array(
                    ':categoryName' => $categoryName
                )
            );


            // Category already exists

            if ($stmt->fetch()) {

                $error = 'This category already exists.';

            } else {


                // ==========================================
                // INSERT CATEGORY
                // ==========================================

                $stmt = $db->prepare(
                    'INSERT INTO category
                    (categoryName, categorySlug)
                    VALUES
                    (:categoryName, :categorySlug)'
                );


                $stmt->execute(
                    array(
                        ':categoryName' => $categoryName,
                        ':categorySlug' => $categorySlug
                    )
                );


                // ==========================================
                // REDIRECT
                // ==========================================

                header(
                    'Location: blog-categories.php?action=added'
                );

                exit;
            }


        } catch (PDOException $e) {

            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

?>


<?php include("head.php"); ?>

<title>Add New Category - Techno Smarter Blog</title>


<?php include("header.php"); ?>


<!-- ==========================================
     DASHBOARD LAYOUT
========================================== -->

<div class="dashboard-layout">


    <!-- ==========================================
         MAIN CONTENT
    =========================================== -->

    <main class="dashboard-content">


        <div class="category-form-card">


            <!-- ==========================================
                 HEADER
            =========================================== -->

            <div class="category-form-header">

                <h1>Add New Category</h1>

                <p>
                    Create a new blog category.
                </p>

            </div>


            <!-- ==========================================
                 ERROR MESSAGE
            =========================================== -->

            <?php if ($error != '') { ?>

                <div class="category-error">

                    <?php

                    echo htmlspecialchars(
                        $error,
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    ?>

                </div>

            <?php } ?>


            <!-- ==========================================
                 CATEGORY FORM
            =========================================== -->

            <form
                method="post"
                action=""
                class="category-form"
            >


                <!-- CATEGORY NAME -->

                <div class="category-form-group">

                    <label for="categoryName">
                        Category Name
                    </label>


                    <input
                        type="text"
                        name="categoryName"
                        id="categoryName"
                        value="<?php

                        echo htmlspecialchars(
                            $categoryName,
                            ENT_QUOTES,
                            'UTF-8'
                        );

                        ?>"
                        placeholder="Enter category name"
                        required
                    >

                </div>


                <!-- CATEGORY SLUG -->

                <div class="category-form-group">

                    <label for="categorySlug">
                        Category Slug
                    </label>


                    <input
                        type="text"
                        name="categorySlug"
                        id="categorySlug"
                        value="<?php

                        echo htmlspecialchars(
                            $categorySlug,
                            ENT_QUOTES,
                            'UTF-8'
                        );

                        ?>"
                        placeholder="example-category"
                    >


                    <small>
                        Leave empty to generate the slug automatically.
                    </small>

                </div>


                <!-- ==========================================
                     BUTTONS
                =========================================== -->

                <div class="category-form-actions">


                    <button
                        type="submit"
                        name="submit"
                        class="category-save-btn"
                    >
                        Add Category
                    </button>


                    <a
                        href="categories.php"
                        class="category-cancel-btn"
                    >
                        Cancel
                    </a>


                </div>


            </form>


        </div>


    </main>


    <!-- ==========================================
         RIGHT SIDEBAR
    =========================================== -->

    <?php include("sidebar.php"); ?>


</div>


<?php include("footer.php"); ?>