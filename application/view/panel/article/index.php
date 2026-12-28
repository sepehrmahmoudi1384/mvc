<?php
$this->include('panel.layouts.header');
?>

<section class="mb-2 d-flex justify-content-between align-items-center">
    <h2 class="h4">Articles</h2>
    <a href="<?= $this->url('article/create') ?>" class="btn btn-sm btn-success">Create</a>
</section>

<section class="table-responsive">
    <table class="table table-striped table-">
        <thead>
            <tr>
                <th>#</th>
                <th>title</th>
                <th>cat_id</th>
                <th>body</th>
                <th>setting</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($articles as $article): ?>
                <tr>
                    <td><?= $article['id'] ?></td>
                    <td><?= mb_substr($article['title'], 0, 30) ?>...</td>
                    <td><?= $article['cat_id'] ?></td>
                    <td><?= mb_substr($article['body'], 0, 50) ?>...</td>
                    <td>
                        <a href="<?= $this->url('article/edit/' . $article['id']) ?>" class="btn btn-info btn-sm">Edit</a>
                        <a href="<?= $this->url('article/destroy/' . $article['id']) ?>" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</section>

<?php
$this->include('panel.layouts.footer');
?>