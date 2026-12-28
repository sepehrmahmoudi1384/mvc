<?php
$this->include('app.layouts.header', compact('categories'))
?>

<section class="container my-5">
    <!-- Example row of columns -->
    <section class="row">
        <?php foreach ($articles as $article): ?>
            <section class="col-md-4">
                <h2><?= $article['title'] ?></h2>
                <p><?= mb_substr($article['body'], 0, 250) ?>...</p>
                <p>
                    <a class="btn btn-primary" href="<?= $this->url('home/show/' . $article['id']) ?>" role="button">
                        View details »
                    </a>
                </p>
            </section>
        <?php endforeach ?>
    </section>
</section>

<?php
$this->include('app.layouts.footer')
?>