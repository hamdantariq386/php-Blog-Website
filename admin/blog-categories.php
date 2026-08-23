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
// DELETE CATEGORY
// ==========================================

if (isset($_GET['delcat'])) {

    $categoryId = (int) $_GET['delcat'];

    if ($categoryId > 0) {

        try {

            $stmt = $db->prepare(
                'DELETE FROM category
                 WHERE categoryId = :categoryId'
            );

            $stmt->execute([
                ':categoryId' => $categoryId
            ]);

            header('Location: blog-categories.php?action=deleted');
            exit;

        } catch (PDOException $e) {

            die('Error deleting category: ' . $e->getMessage());

        }
    }
}

?>

<?php include("head.php"); ?>

<title>Categories - Techno Smarter Blog</title>


<!-- ==========================================
     DELETE CONFIRMATION
========================================== -->

<script>

function delcat(id, title)
{
    if (
        confirm(
            "Are you sure you want to delete '" + title + "'?"
        )
    )
    {
        window.location.href =
            'blog-categories.php?delcat=' + id;
    }
}

</script>


<?php include("header.php"); ?>


<!-- ==========================================
     DASHBOARD LAYOUT
========================================== -->

<div class="dashboard-layout">


    <!-- ======================================
         LEFT CONTENT
    ======================================= -->

    <main class="dashboard-content">


        <!-- ==================================
             SUCCESS MESSAGE
        =================================== -->

        <?php

        if (isset($_GET['action'])) {

            echo '<div class="admin-message">';

            echo 'Category ';

            echo htmlspecialchars(
                $_GET['action'],
                ENT_QUOTES,
                'UTF-8'
            );

            echo '.';

            echo '</div>';
        }

        ?>


        <!-- ==================================
             TABLE
        =================================== -->

        <div class="dashboard-table-wrapper">

            <table class="dashboard-table">


                <thead>

                    <tr>

                        <th>Category</th>

                        <th>Operation</th>

                    </tr>

                </thead>


                <tbody>


                <?php

                try {

                    $stmt = $db->query(
                        'SELECT
                            categoryId,
                            categoryName,
                            categorySlug
                         FROM category
                         ORDER BY categoryName DESC'
                    );


                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

                        $categoryId =
                            (int) $row['categoryId'];

                        $categoryName =
                            htmlspecialchars(
                                $row['categoryName'],
                                ENT_QUOTES,
                                'UTF-8'
                            );

                        $categorySlug =
                            htmlspecialchars(
                                $row['categorySlug'],
                                ENT_QUOTES,
                                'UTF-8'
                            );

                        ?>


                        <tr>


                            <!-- CATEGORY NAME -->

                            <td>
                                <?php echo $categoryName; ?>
                            </td>


                            <!-- OPERATIONS -->

                            <td>


                                <!-- EDIT -->

                                <a
                                    href="edit-blog-category.php?id=<?php echo $categoryId; ?>"
                                    class="editbtn"
                                >
                                    Edit
                                </a>


                                <!-- DELETE -->

                                <a
                                    href="javascript:delcat(
                                        <?php echo $categoryId; ?>,
                                        '<?php echo addslashes($categorySlug); ?>'
                                    )"
                                    class="delbtn"
                                >
                                    Delete
                                </a>


                            </td>


                        </tr>


                        <?php

                    }


                } catch (PDOException $e) {

                    echo '<tr>';

                    echo '<td colspan="2">';

                    echo 'Database Error: ';

                    echo htmlspecialchars(
                        $e->getMessage(),
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    echo '</td>';

                    echo '</tr>';

                }

                ?>


                </tbody>

            </table>

        </div>


        <!-- ==================================
             ADD CATEGORY
        =================================== -->

        <div class="add-article">

            <a
                href="add-blog-category.php"
                class="addbtn"
            >
                Add New Category
            </a>

        </div>


    </main>


    <!-- ======================================
         RIGHT SIDEBAR
    ======================================= -->

    <?php include("sidebar.php"); ?>


</div>


<!-- ==========================================
     FOOTER
========================================== -->

<?php include("footer.php"); ?>