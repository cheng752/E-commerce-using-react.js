<?php
require_once "lib/connection.php";
require "lib/libraryCRUD.php";

$crud = new CRUDLibrary();

$brand_name = $brand_description = "";
$editing = false;
$edit_id = null;

// Handle form submission (Insert)
if (isset($_POST['submit'])) {
    $brand_name = trim($_POST['brand_name']);
    $brand_description = trim($_POST['brand_description']);

    if (empty($brand_name)) die("Brand name is required");

    try {
        $data = [
            "brand_name" => $brand_name,
            "brand_description" => $brand_description
        ];

        if (!$crud->create("brands", $data)) die("Failed to insert data.");
        // header("Location: index.php?p=brand");
        // exit();
    } catch (Exception $ex) {
        echo $ex;
    }
}

// Handle update request
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $row = $crud->read("brands", "brand_id = ?", [$edit_id])[0] ?? null;

    if ($row) {
        $brand_name = $row["brand_name"];
        $brand_description = $row["brand_description"];
        $editing = true;
    }
}

// Handle form submission (Update)
if (isset($_POST['modify'])) {
    $edit_id = $_POST['edit_id'];
    $brand_name = trim($_POST['brand_name']);
    $brand_description = trim($_POST['brand_description']);

    if (empty($brand_name)) die("Brand name is required");

    try {
        $data = [
            "brand_name" => $brand_name,
            "brand_description" => $brand_description
        ];
        if (!$crud->update("brands", $data, "brand_id = ?", [$edit_id])) die("Failed to update data.");
        // header("Location: index.php?p=brand");
        // exit();
    } catch (Exception $ex) {
        echo $ex;
    }
}

// Handle delete request
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if (!$crud->delete("brands", "brand_id = ?", [$id])) die("Brand delete failed");
    exit();
    // header("Location: index.php?p=brand");
    // exit();
}

// Fetch all brands
$brands = $crud->read("brands");
?>

<!-- HTML Form for Brand Management -->
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4"><?= $editing ? "Update Brand" : "Add Brand" ?></h5>
            <form action="index.php?p=brand<?= $editing ? '&edit=' . $edit_id : '' ?>" method="post">
                <input type="hidden" name="edit_id" value="<?= $edit_id ?>">
                <div class="mb-3">
                    <label class="form-label">Brand Name</label>
                    <input type="text" name="brand_name" class="form-control" required value="<?= htmlspecialchars($brand_name) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="brand_description" rows="3" required><?= htmlspecialchars($brand_description) ?></textarea>
                </div>
                <?php if ($editing) : ?>
                    <button type="submit" name="modify" class="btn btn-warning">Update</button>
                    <a href="index.php?p=brand" class="btn btn-secondary">Cancel</a>
                <?php else : ?>
                    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>


<!-- Brand Table -->
<table class="table">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Brand Name</th>
            <th>Description</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($brands as $brand) { ?>
            <tr>
                <td><?= htmlspecialchars($brand['brand_id']) ?></td>
                <td><?= htmlspecialchars($brand['brand_name']) ?></td>
                <td><?= htmlspecialchars($brand['brand_description']) ?></td>
                <td>
                    <a href="index.php?p=brand&edit=<?= $brand['brand_id'] ?>" class="btn btn-warning">Update</a>
                    <button class="btn btn-danger" onclick="confirmDelete(<?= $brand['brand_id'] ?>)">Delete</button>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<script>
    function confirmDelete(id) {
        if (confirm("Are you sure you want to delete this brand?")) {
            window.location.href = "index.php?p=brand&delete=" + id;
        }
        // window.location.href = "index.php?p=brand" ;
    }
</script>
