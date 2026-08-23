<?php

require_once('../includes/config.php');


// ==========================================
// DELETE USER
// ==========================================

if (isset($_GET['deluser']) && is_numeric($_GET['deluser'])) {

    // Do not allow deletion of admin/user ID 1
    if ((int)$_GET['deluser'] != 1) {

        $stmt = $db->prepare(
            'DELETE FROM blog_users
             WHERE userId = :userId'
        );

        $stmt->execute(array(
            ':userId' => (int)$_GET['deluser']
        ));

        header('Location: blog-users.php?action=deleted');
        exit;
    }
}

?>

<?php include("head.php"); ?>

<title>Users - Smarter Blog</title>


<script type="text/javascript">

function deluser(id, title)
{
    if (confirm("Are you sure you want to delete '" + title + "'?"))
    {
        window.location.href =
            'blog-users.php?deluser=' + id;
    }
}

</script>


<?php include("header.php"); ?>


<!-- ==========================================
     DASHBOARD LAYOUT
========================================== -->

<div class="dashboard-layout">


    <!-- ======================================
         MAIN CONTENT
    ======================================= -->

    <main class="dashboard-content">


        <!-- ==================================
             SUCCESS MESSAGE
        =================================== -->

        <?php

        if (isset($_GET['action'])) {

            echo '<div class="admin-message">'
                . 'User '
                . htmlspecialchars(
                    $_GET['action'],
                    ENT_QUOTES,
                    'UTF-8'
                )
                . '.</div>';
        }

        ?>


        <!-- ==================================
             USERS TABLE
        =================================== -->

        <div class="dashboard-table-wrapper">

            <table class="dashboard-table">


                <thead>

                    <tr>

                        <th>Username</th>

                        <th>Email</th>

                        <th>Edit</th>

                        <th>Delete</th>

                    </tr>

                </thead>


                <tbody>


                <?php

                try {

                    $stmt = $db->query(
                        'SELECT
                            userId,
                            username,
                            email
                         FROM blog_users
                         ORDER BY userId ASC'
                    );


                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

                        ?>


                        <tr>


                            <!-- Username -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $row['username'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                );

                                ?>

                            </td>


                            <!-- Email -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $row['email'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                );

                                ?>

                            </td>


                            <!-- Edit -->

                            <td>

                                <a
                                    href="edit-blog-user.php?id=<?php
                                        echo (int)$row['userId'];
                                    ?>"
                                    class="editbtn"
                                >
                                    Edit
                                </a>

                            </td>


                            <!-- Delete -->

                            <td>

                                <?php

                                if ((int)$row['userId'] != 1) {

                                    ?>

                                    <a
                                        href="#"
                                        class="delbtn"
                                        onclick="deluser(
                                            <?php
                                            echo (int)$row['userId'];
                                            ?>,
                                            <?php
                                            echo htmlspecialchars(
                                                json_encode(
                                                    $row['username']
                                                ),
                                                ENT_QUOTES,
                                                'UTF-8'
                                            );
                                            ?>
                                        ); return false;"
                                    >
                                        Delete
                                    </a>

                                    <?php

                                } else {

                                    echo '<span style="
                                        color:#999;
                                        font-size:12px;
                                    ">Protected</span>';
                                }

                                ?>

                            </td>


                        </tr>


                        <?php

                    }


                } catch (PDOException $e) {

                    echo '<tr>';

                    echo '<td colspan="4">';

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
             ADD USER BUTTON
        =================================== -->

        <div class="add-article">

            <a
                href="add-blog-user.php"
                class="addbtn"
            >
                Add User
            </a>

        </div>


    </main>



    <!-- ======================================
         RIGHT SIDEBAR
    ======================================= -->

    <?php include("sidebar.php"); ?>


</div>


<?php include("footer.php"); ?>