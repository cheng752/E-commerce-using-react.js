<?php
require_once "lib/connection.php";
require "lib/libraryCRUD.php";

$crud = new CRUDLibrary();

$abtitle = $absubtitle = $abtext = "";
$abimage = "default.jpg";
$editing = false;
$edit_id = null;

// Handle form submission (Insert)
if (isset($_POST['submit'])) {
    $abtitle = trim($_POST['abtitle']);
    $absubtitle = trim($_POST['absubtitle']);
    $abtext = trim($_POST['abtext']);

    if (empty($abtitle)) die("Title is required");

    // Handle image upload
    if (!empty($_FILES['abimage']['name'])) {
        $target_dir = "uploads/";
        $abimage = basename($_FILES['abimage']['name']);
        move_uploaded_file($_FILES['abimage']['tmp_name'], $target_dir . $abimage);
    }

    try {
        $data = [
            "abtitle" => $abtitle,
            "absubtitle" => $absubtitle,
            "abtext" => $abtext,
            "abimage" => $abimage
        ];
        if (!$crud->create("about", $data)) die("Failed to insert data.");
    } catch (Exception $ex) {
        echo $ex;
    }
}

// Handle update request
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $row = $crud->read("about", ["abid" => $edit_id])[0] ?? null;

    if ($row) {
        $abtitle = $row["abtitle"];
        $absubtitle = $row["absubtitle"];
        $abtext = $row["abtext"];
        $abimage = $row["abimage"];
        $editing = true;
    }
}

// Handle form submission (Update)
if (isset($_POST['modify'])) {
    $edit_id = $_POST['edit_id'];
    $abtitle = trim($_POST['abtitle']);
    $absubtitle = trim($_POST['absubtitle']);
    $abtext = trim($_POST['abtext']);

    if (empty($abtitle)) die("Title is required");

    if (!empty($_FILES['abimage']['name'])) {
        $target_dir = "uploads/";
        $abimage = basename($_FILES['abimage']['name']);
        move_uploaded_file($_FILES['abimage']['tmp_name'], $target_dir . $abimage);
    }

    try {
        $data = [
            "abtitle" => $abtitle,
            "absubtitle" => $absubtitle,
            "abtext" => $abtext,
            "abimage" => $abimage
        ];
        if (!$crud->update("about", $data, "abid = ?", [$edit_id])) die("Failed to update data.");
    } catch (Exception $ex) {
        echo $ex;
    }
}

// Handle delete request
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if (!$crud->delete("about", "abid = ?", [$id])) die("Delete failed");
    exit();
}

// Fetch all about entries
$aboutList = $crud->read("about");
?>

<!-- About Form -->
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4"><?= $editing ? "Update About Info" : "Add About Info" ?></h5>
            <form action="about.php<?= $editing ? '?edit=' . $edit_id : '' ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="edit_id" value="<?= $edit_id ?>">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="abtitle" class="form-control" required value="<?= htmlspecialchars($abtitle) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Subtitle</label>
                    <input type="text" name="absubtitle" class="form-control" value="<?= htmlspecialchars($absubtitle) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Text</label>
                    <textarea class="form-control" name="abtext" rows="4"><?= htmlspecialchars($abtext) ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Image</label>
                    <input type="file" name="abimage" class="form-control">
                </div>
                <?php if ($editing) : ?>
                    <button type="submit" name="modify" class="btn btn-warning">Update</button>
                    <a href="about.php" class="btn btn-secondary">Cancel</a>
                <?php else : ?>
                    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

<!-- About List Table -->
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
        <?php foreach ($aboutList as $about) { ?>
            <tr>
                <td><?= htmlspecialchars($about['abid']) ?></td>
                <td><?= htmlspecialchars($about['abtitle']) ?></td>
                <td><img src="uploads/<?= htmlspecialchars($about['abimage']) ?>" width="50"></td>
                <td>
                    <a href="about.php?edit=<?= $about['abid'] ?>" class="btn btn-warning">Update</a>
                    <button class="btn btn-danger" onclick="confirmDelete(<?= $about['abid'] ?>)">Delete</button>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<script>
    function confirmDelete(id) {
        if (confirm("Are you sure you want to delete this entry?")) {
            window.location.href = "about.php?delete=" + id;
        }
    }
</script>
