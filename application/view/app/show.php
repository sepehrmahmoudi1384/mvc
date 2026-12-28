<?php
    $this->include('app.layouts.header', compact('categories'))
?>

<section class="container my-5">
    <!-- Example row of columns -->
    <section class="row">
        <section class="col-md-12">
            <h1><?= $article['title'] ?></h1>
            <h5 class="d-flex justify-content-between align-items-center">
                <a href="category.html"><?= $category['name'] ?></a>
                <span class="date-time">26 feb 2019</span>
            </h5>
            <article class="bg-article p-3">
                <p><?= $article['body'] ?></p>
            </article>
        </section>
    </section>
</section>

<?php
    $this->include('app.layouts.footer')
?>