<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once('../includes/config.php');


// ==========================================
// CHECK LOGIN
// ==========================================

if (!$user->is_logged_in()) {
    header('Location: login.php');
    exit;
}


// ==========================================
// DELETE ARTICLE
// ==========================================

if (isset($_GET['delpost']) && is_numeric($_GET['delpost'])) {

    try {

        $stmt = $db->prepare(
            'DELETE FROM blog
             WHERE articleId = :articleId'
        );

        $stmt->execute(array(
            ':articleId' => (int) $_GET['delpost']
        ));

        header('Location: index.php?action=deleted');
        exit;

    } catch (PDOException $e) {

        $deleteError = $e->getMessage();
    }
}

?>


<?php include("head.php"); ?>

<title>Admin Dashboard - Techno Smarter</title>


<script type="text/javascript">

function delpost(id, title)
{
    if (confirm("Are you sure you want to delete '" + title + "'?"))
    {
        window.location.href = 'index.php?delpost=' + id;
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


        <?php

        // ======================================
        // DELETE ERROR
        // ======================================

        if (isset($deleteError)) {

            echo '<p class="admin-error">'
                . htmlspecialchars(
                    $deleteError,
                    ENT_QUOTES,
                    'UTF-8'
                )
                . '</p>';
        }


        // ======================================
        // SUCCESS MESSAGE
        // ======================================

        

if (isset($_GET['action'])) {

    $action = htmlspecialchars(
        $_GET['action'],
        ENT_QUOTES,
        'UTF-8'
    );


    if ($action == 'deleted') {

        echo '<p class="admin-success">
                Article deleted successfully.
              </p>';


    } elseif ($action == 'added') {

        $sent = isset($_GET['sent'])
            ? (int) $_GET['sent']
            : 0;

        $failed = isset($_GET['failed'])
            ? (int) $_GET['failed']
            : 0;


        echo '<p class="admin-success">
                Article added successfully.
              </p>';


        if ($sent > 0) {

            echo '<p class="admin-success">
                    Email notifications sent successfully to '
                    . $sent .
                    ' user(s).
                  </p>';
        }


        if ($failed > 0) {

            echo '<p class="admin-error">
                    Failed to send email notifications to '
                    . $failed .
                    ' user(s).
                  </p>';
        }


        if ($sent == 0 && $failed == 0) {

            echo '<p class="admin-error">
                    No email notifications were sent.
                    Please check that registered users have valid email addresses.
                  </p>';
        }


    } elseif ($action == 'updated') {

        echo '<p class="admin-success">
                Article updated successfully.
              </p>';
    }
}

?>

        <!-- ==================================
             ARTICLES TABLE
        =================================== -->

        <div class="article-table-wrapper">

            <table class="article-table">

                <thead>

                    <tr>

                        <th>Article Title</th>

                        <th>Posted Date</th>

                        <th>Update</th>

                        <th>Delete</th>

                    </tr>

                </thead>


                <tbody>

                <?php

                try {

                    $stmt = $db->query(
                        'SELECT
                            articleId,
                            articleTitle,
                            articleDate
                         FROM blog
                         ORDER BY articleId DESC'
                    );


                    $articlesFound = false;


                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

                        $articlesFound = true;

                        $articleId = (int) $row['articleId'];

                        $articleTitle = $row['articleTitle'];

                        $displayTitle = htmlspecialchars(
                            $articleTitle,
                            ENT_QUOTES,
                            'UTF-8'
                        );

                        $articleDate = date(
                            'jS M Y',
                            strtotime($row['articleDate'])
                        );

                ?>

                    <tr>


                        <!-- Article Title -->

                        <td class="article-title">

                            <?php echo $displayTitle; ?>

                        </td>


                        <!-- Posted Date -->

                        <td class="article-date">

                            <?php echo $articleDate; ?>

                        </td>


                        <!-- Update -->

                        <td class="article-action">

                            <a
                                href="edit-blog-article.php?id=<?php echo $articleId; ?>"
                                class="editbtn"
                            >
                                Edit
                            </a>

                        </td>


                        <!-- Delete -->

                        <td class="article-action">

                            <a
                                href="javascript:void(0);"
                                onclick="delpost(
                                    <?php echo $articleId; ?>,
                                    <?php
                                    echo htmlspecialchars(
                                        json_encode($articleTitle),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    );
                                    ?>
                                )"
                                class="delbtn"
                            >
                                Delete
                            </a>

                        </td>


                    </tr>

                <?php

                    }


                    if (!$articlesFound) {

                        echo '<tr>';

                        echo '<td colspan="4" class="no-articles">';

                        echo 'No articles found.';

                        echo '</td>';

                        echo '</tr>';
                    }


                } catch (PDOException $e) {

                    echo '<tr>';

                    echo '<td colspan="4" class="database-error">';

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
             ADD NEW ARTICLE
        =================================== -->

        <div class="add-article">

            <a
                href="add-blog-article.php"
                class="addbtn"
            >
                Add New Article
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