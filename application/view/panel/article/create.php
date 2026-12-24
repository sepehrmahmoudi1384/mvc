<?php
$this->include('panel.layouts.header');
?>

<form method="post" action="<?= $this->url('article/store') ?>">
    <section class="form-group">
        <label for="title">Title</label>
        <input type="text" class="form-control" name="title" id="title" placeholder="title ...">
    </section>
    <section class="form-group">
        <label for="cat_id">Category</label>
        <select class="form-control" id="cat_id" name="cat_id">
            <option value="">انتخاب کنید</option>

            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>">
                    <?= $category['name'] ?>
                </option>
            <?php endforeach ?>
        </select>
    </section>
    <section class="form-group">
        <label for="body">Body</label>
        <textarea class="form-control" id="body" name="body" rows="5" placeholder="body ..."></textarea>
    </section>
    <button type="submit" class="btn btn-primary">Create</button>
</form>

<?php
$this->include('panel.layouts.footer');
?>