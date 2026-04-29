<?php
require_once "lib/connection.php";
require "lib/libraryCRUD.php";

$crud = new CRUDLibrary();

$image = $category = $description = $file_name = $temp_name = $folder = "";
$editMode = false; // To track if update mode is active

// Handle form submission (Insert/Update)
if (isset($_POST['submit']) || isset($_POST['modify'])) {
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $file_name = $_FILES['image']['name'];
    $temp_name = $_FILES['image']['tmp_name'];
    $folder = "uploads/category/" . basename($file_name);

    if (empty($category)) die("Category is required");

    if (isset($_POST['submit'])) { // Insert Mode
        if (empty($file_name)) die("File is required");

        try {
            $data = [
                "category_name" => $category,
                "category_description" => $description,
                "image" => $file_name
            ];

            if (!$crud->create("categories", $data)) die("Failed to insert data.");
            move_uploaded_file($temp_name, $folder);
        } catch (Exception $ex) {
            echo $ex;
        }
    } elseif (isset($_POST['modify'])) { // Update Mode
        $id = $_POST['id'];
        $name = empty($file_name) ? $_POST['old_image'] : $file_name;

        if (!empty($file_name)) {
            move_uploaded_file($temp_name, $folder);
            if (file_exists("uploads/category/" . $_POST['old_image'])) unlink("uploads/category/" . $_POST['old_image']);
        }

        try {
            $data = [
                "category_name" => $category,
                "category_description" => $description,
                "image" => $name
            ];
            if (!$crud->update("categories", $data, "category_id = ?", [$id])) die("Failed to update data.");
        } catch (Exception $ex) {
            echo $ex;
        }
    }

    // header("Location: index.php?p=categories");
    // exit();
}

// Delete category
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $row = $crud->read("categories", "category_id = ?", [$id])[0] ?? null;

    if ($row) {
        $imagePath = "uploads/category/" . $row['image'];
        if (file_exists($imagePath)) unlink($imagePath);
    }

    if (!$crud->delete("categories", "category_id = ?", [$id])) die("Category delete failed");

    // header("Location: index.php?p=categories");
    // exit();
}

// Fetch categories
$categories = $crud->read("categories");

// Edit category logic
if (isset($_GET['edit'])) {
    $editMode = true;
    $id = $_GET['edit'];
    $row = $crud->read("categories", "category_id = ?", [$id])[0] ?? null;

    if (!$row) die("Category not found");

    $category = $row["category_name"];
    $description = $row["category_description"];
    $image = $row["image"];
}
?>


<!-- HTML Form for Insert & Update -->
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4"><?= $editMode ? "Update Category" : "Add Category" ?></h5>
            <form action="index.php?p=categories" method="post" enctype="multipart/form-data">
                <?php if ($editMode) { ?>
                    <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
                    <input type="hidden" name="old_image" value="<?= htmlspecialchars($image) ?>">
                <?php } ?>
                <div class="mb-3">
                    <label class="form-label">Images</label>
                    <input class="form-control" type="file" name="image">
                    <?php if ($editMode && !empty($image)) { ?>
                        <br><img src="uploads/category/<?= htmlspecialchars($image) ?>" width="100">
                    <?php } ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <input type="text" name="category" class="form-control" required value="<?= htmlspecialchars($category) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="3" required><?= htmlspecialchars($description) ?></textarea>
                </div>
                <button type="submit" name="<?= $editMode ? "modify" : "submit" ?>" class="btn btn-primary">
                    <?= $editMode ? "Update" : "Submit" ?>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Category Table -->
<table class="table">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Category</th>
            <th>Description</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $cat) { ?>
            <tr>
                <td><?= htmlspecialchars($cat['category_id']) ?></td>
                <td><img src="uploads/category/<?= htmlspecialchars($cat['image']) ?>" width="100"></td>
                <td><?= htmlspecialchars($cat['category_name']) ?></td>
                <td><?= htmlspecialchars($cat['category_description']) ?></td>
                <td>
                    <a href="index.php?p=categories&edit=<?= $cat['category_id'] ?>" class="btn btn-warning">Update</a>
                    <button onclick="confirmDelete(<?= $cat['category_id'] ?>)" class="btn btn-danger">Delete</button>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<!-- JavaScript for Delete Confirmation -->
<script>
function confirmDelete(id) {
    if (confirm("Are you sure you want to delete this category?")) {
        window.location.href = "index.php?p=categories&delete=" + id;
    }
}
</script>
