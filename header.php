<link rel="stylesheet" href="http://localhost/blog/assets/style.css" type="text/css">
</head>
<body>
    <ul class="ulclass">
        <li><a href="https://localhost/blog/">Home</a></li>
    </ul>
    <div class="blog-search-wrapper">

    <form action="search.php" method="get" class="blog-search-form">

        <input
            type="text"
            name="q"
            class="blog-search-input"
            placeholder="Search articles..."
            value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q'], ENT_QUOTES, 'UTF-8') : ''; ?>"
        >

        <button type="submit" class="blog-search-button">
            Search
        </button>

    </form>

</div>
