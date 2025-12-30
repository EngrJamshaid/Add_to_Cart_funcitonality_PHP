<?php
include "connection.php";
include "header.php";

$showToast = false;

// ========== 1. UPDATE PRODUCT LOGIC ==========
if (isset($_POST['update'])) {
    $id = $_POST['productid'];
    $name = $_POST['productname'];
    $price = $_POST['productprice'];

    // Check if a new image is uploaded
    if ($_FILES['productimage']['name']) {
        $image_name = $_FILES['productimage']['name'];
        $tmp_name = $_FILES['productimage']['tmp_name'];
        $target_folder = "uploads/" . basename($image_name);
        move_uploaded_file($tmp_name, $target_folder);
        $sql = "UPDATE shopping SET name='$name', price='$price', image='$target_folder' WHERE id=$id";
    } else {
        $sql = "UPDATE shopping SET name='$name', price='$price' WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        $showToast = true;
    }
}

// ========== 2. FETCH PRODUCT BY ID ==========
$row = null;
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM shopping WHERE id = $id";
    $result = mysqli_query($conn, $sql) or die("Query failed");
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Product</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>

<?php if ($showToast): ?>
  <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999;">
    <div class="toast align-items-center text-white bg-success border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body">✅ Product updated successfully!</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  </div>
<?php endif; ?>

<div class="container bg-dark-subtle w-75 mt-4 mb-5 p-4 rounded">
  <h3 class="mb-4 text-center">Edit Product</h3>

  <?php if ($row): ?>
    <form action="editproduct.php?id=<?= $row['id']; ?>" method="post" enctype="multipart/form-data">
      <input type="hidden" name="productid" value="<?= $row['id']; ?>">

      <!-- Image Preview -->
      <div class="mb-3 text-center">
        <img src="<?= $row['image']; ?>" alt="Product Image" style="width:100px; height:100px; object-fit:cover; border: 2px solid #ccc;">
      </div>

      <div class="mb-3">
        <label class="form-label">Product Name</label>
        <input type="text" name="productname" class="form-control" value="<?= htmlspecialchars($row['name']); ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" name="productprice" class="form-control" value="<?= htmlspecialchars($row['price']); ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Change Image (optional)</label>
        <input type="file" name="productimage" class="form-control" accept="image/*">
      </div>

      <input type="submit" name="update" class="btn btn-success" value="Update Product">
    </form>
  <?php else: ?>
    <div class="alert alert-danger">⚠️ Product not found!</div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const toastEl = document.querySelector('.toast');
  if (toastEl) {
    const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
    toast.show();
  }
</script>
</body>
</html>
