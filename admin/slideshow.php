<?php
require_once "lib/connection.php";
require "lib/libraryCRUD.php";

$crud = new CRUDLibrary();

$title = $subtitle = $link = $text = "";
$ss_image = "default.jpg"; // Default image placeholder
$enable = 1;
$ssorder = 0;
$editing = false;
$edit_id = null;

// Handle form submission (Insert)
if (isset($_POST['submit'])) {
    $title = trim($_POST['title']);
    $subtitle = trim($_POST['subtitle']);
    $link = trim($_POST['link']);
    $text = trim($_POST['text']);
    $enable = isset($_POST['enable']) ? 1 : 0;
    $ssorder = $_POST['ssorder'];

    if (empty($title)) die("Title is required");

    // Handle image upload
    if (!empty($_FILES['ss_image']['name'])) {
        $target_dir = "uploads/";
        $ss_image = basename($_FILES['ss_image']['name']);
        move_uploaded_file($_FILES['ss_image']['tmp_name'], $target_dir . $ss_image);
    }

    try {
        $data = [
            "title" => $title,
            "subtitle" => $subtitle,
            "ss_image" => $ss_image,
            "enable" => $enable,
            "link" => $link,
            "ssorder" => $ssorder,
            "create_at" => date('Y-m-d H:i:s'),
            "text" => $text
        ];
        
        if (!$crud->create("tbl_slidshow", $data)) die("Failed to insert data.");
    } catch (Exception $ex) {
        echo $ex;
    }
}

// Handle update request
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $row = $crud->read("tbl_slidshow", ["ssid" => $edit_id])[0] ?? null;

    if ($row) {
        $title = $row["title"];
        $subtitle = $row["subtitle"];
        $ss_image = $row["ss_image"];
        $enable = $row["enable"];
        $link = $row["link"];
        $ssorder = $row["ssorder"];
        $text = $row["text"];
        $editing = true;
    }
}

// Handle form submission (Update)
if (isset($_POST['modify'])) {
    $edit_id = $_POST['edit_id'];
    $title = trim($_POST['title']);
    $subtitle = trim($_POST['subtitle']);
    $link = trim($_POST['link']);
    $text = trim($_POST['text']);
    $enable = isset($_POST['enable']) ? 1 : 0;
    $ssorder = $_POST['ssorder'];

    if (empty($title)) die("Title is required");

    // Handle image update
    if (!empty($_FILES['ss_image']['name'])) {
        $target_dir = "uploads/";
        $ss_image = basename($_FILES['ss_image']['name']);
        move_uploaded_file($_FILES['ss_image']['tmp_name'], $target_dir . $ss_image);
    }

    try {
        $data = [
            "title" => $title,
            "subtitle" => $subtitle,
            "ss_image" => $ss_image,
            "enable" => $enable,
            "link" => $link,
            "ssorder" => $ssorder,
            "text" => $text
        ];
        if (!$crud->update("tbl_slidshow", $data, "ssid = ?", [$edit_id])) die("Failed to update data.");
    } catch (Exception $ex) {
        echo $ex;
    }
}

// Handle delete request
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if (!$crud->delete("tbl_slidshow", "ssid = ?", [$id])) die("Slideshow delete failed");
    exit();
}

// Fetch all slideshows
$slideshows = $crud->read("tbl_slidshow");
?>

<!-- Slideshow Form -->
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4"><?= $editing ? "Update Slideshow" : "Add Slideshow" ?></h5>
            <form action="index.php?p=slideshow<?= $editing ? '&edit=' . $edit_id : '' ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="edit_id" value="<?= $edit_id ?>">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($title) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Subtitle</label>
                    <input type="text" name="subtitle" class="form-control" value="<?= htmlspecialchars($subtitle) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Image</label>
                    <input type="file" name="ss_image" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Enable</label>
                    <input type="checkbox" name="enable" <?= $enable ? 'checked' : '' ?>>
                </div>
                <div class="mb-3">
                    <label class="form-label">Order</label>
                    <input type="number" name="ssorder" class="form-control" value="<?= $ssorder ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Link</label>
                    <input type="text" name="link" class="form-control" value="<?= htmlspecialchars($link) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Text</label>
                    <textarea class="form-control" name="text" rows="3"><?= htmlspecialchars($text) ?></textarea>
                </div>
                <?php if ($editing) : ?>
                    <button type="submit" name="modify" class="btn btn-warning">Update</button>
                    <a href="index.php?p=slideshow" class="btn btn-secondary">Cancel</a>
                <?php else : ?>
                    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

<!-- Slideshow Table -->
<table class="table">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Image</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($slideshows as $slide) { ?>
            <tr>
                <td><?= htmlspecialchars($slide['ssid']) ?></td>
                <td><?= htmlspecialchars($slide['title']) ?></td>
                <td><img src="uploads/<?= htmlspecialchars($slide['ss_image']) ?>" width="50"></td>
                <td>
                    <a href="index.php?p=slideshow&edit=<?= $slide['ssid'] ?>" class="btn btn-warning">Update</a>
                    <button class="btn btn-danger" onclick="confirmDelete(<?= $slide['ssid'] ?>)">Delete</button>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<script>
    function confirmDelete(id) {
        if (confirm("Are you sure you want to delete this slideshow?")) {
            window.location.href = "index.php?p=slideshow&delete=" + id;
        }
    }
</script>
