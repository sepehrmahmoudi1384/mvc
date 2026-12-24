<?php
$this->include('panel.layouts.header');
?>

<form method="post" action="<?= $this->url('category/update/' . $category['id']) ?>">
    <section class="form-group">
        <label for="name">Name</label>
        <input type="text" class="form-control" id="name" name="name" value="<?= $category['name'] ?>">
    </section>
    <section class="form-group">
        <label for="description">Description</label>
        <input type="text" class="form-control" id="description" name="description" value="<?= $category['description'] ?>">
    </section>
    <button type="submit" class="btn btn-primary">Create</button>
</form>

<?php
$this->include('panel.layouts.footer');
?>