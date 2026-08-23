<?php

require_once('includes/config.php');


// ==========================================
// GET SEARCH QUERY
// ==========================================

$query = isset($_GET['q'])
    ? trim($_GET['q'])
    : '';


// ==========================================
// PAGE
// ==========================================

include("head.php");

?>

<title>
    <?php
    echo $query != ''
        ? 'Search: ' . htmlspecialchars($query)
        : 'Search Articles';
    ?>
    - Smarter Blog
</title>

<?php include("header.php"); ?>


<div class="page-layout">


    <!-- ======================================
         MAIN CONTENT
    ======================================= -->

    <main class="content search-results">

        <?php

        if ($query == '') {

            echo '<h1>Search Articles</h1>';

            echo '<p class="no-results">
                    Please enter something to search.
                  </p>';

        } else {

            echo '<h1>
                    Search results for:
                    "' . htmlspecialchars($query, ENT_QUOTES, 'UTF-8') . '"
                  </h1>';


            try {

                // ======================================
                // SEARCH DATABASE
                // ======================================

                $search = '%' . $query . '%';

                $stmt = $db->prepare(
                    'SELECT
                        articleId,
                        articleTitle,
                        articleSlug,
                        articleDescrip,
                        articleContent,
                        articleDate
                     FROM blog
                     WHERE
                        articleTitle LIKE :search1
                        OR articleDescrip LIKE :search2
                        OR articleContent LIKE :search3
                     ORDER BY articleDate DESC'
                );


                $stmt->execute(array(

                    ':search1' => $search,
                    ':search2' => $search,
                    ':search3' => $search

                ));


                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);


                // ======================================
                // NO RESULTS
                // ======================================

                if (!$results) {

                    echo '<div class="no-results">
                            No articles found for
                            <strong>'
                            . htmlspecialchars(
                                $query,
                                ENT_QUOTES,
                                'UTF-8'
                            )
                            . '</strong>.
                          </div>';

                } else {


                    // ==================================
                    // RESULTS
                    // ==================================

                    foreach ($results as $article) {

                        echo '<article class="search-result">';


                        // Article title

                        echo '<h2>';

                        echo '<a href="' .
                            htmlspecialchars(
                                $article['articleSlug'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) .
                            '">';

                        echo htmlspecialchars(
                            $article['articleTitle'],
                            ENT_QUOTES,
                            'UTF-8'
                        );

                        echo '</a>';

                        echo '</h2>';


                        // Date

                        echo '<p class="post-date">';

                        echo 'Posted on ' .
                            date(
                                'jS M Y',
                                strtotime(
                                    $article['articleDate']
                                )
                            );

                        echo '</p>';


                        // Description

                        echo '<p class="description">';

                        echo htmlspecialchars(
                            $article['articleDescrip'],
                            ENT_QUOTES,
                            'UTF-8'
                        );

                        echo '</p>';


                        // Read more

                        echo '<p>';

                        echo '<a
                                href="' .
                                htmlspecialchars(
                                    $article['articleSlug'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) .
                                '"
                                class="readbtn"
                              >
                                Read More
                              </a>';

                        echo '</p>';


                        echo '</article>';

                    }

                }


            } catch (PDOException $e) {

                echo '<div class="no-results">
                        Database error:
                        ' .
                        htmlspecialchars(
                            $e->getMessage(),
                            ENT_QUOTES,
                            'UTF-8'
                        )
                        .
                      '</div>';

            }

        }

        ?>

    </main>


    <!-- ======================================
         RIGHT SIDEBAR
    ======================================= -->

    <?php include("sidebar.php"); ?>


</div>


<?php include("footer.php"); ?>