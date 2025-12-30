<?php
include "connection.php";

$showToast = false; // control toast visibility

if (isset($_POST['send'])) {
    $nameis = $_POST['productname'];
    $priceis = $_POST['productprice'];

    $image = $_FILES['productimage']['name'];
    $tmp = $_FILES['productimage']['tmp_name'];
    $target_folder = "images/" . basename($image);

    if (move_uploaded_file($tmp, $target_folder)) {
        $sql = "INSERT INTO shopping (name, price, image) VALUES ('$nameis', '$priceis', '$target_folder')";
        $res = mysqli_query($conn, $sql) or die('Query failed');

        if ($res) {
            $showToast = true;
        } else {
            echo "<div class='alert alert-danger text-center'>Error: " . $conn->error . "</div>";
        }
    } else {
        echo "<div class='alert alert-warning text-center'>Failed to upload image.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Product</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome (optional if needed) -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>
<?php include 'header.php'; ?>

<!-- ✅ Toast Message -->
<?php if ($showToast): ?>
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999;">
  <div id="liveToast" class="toast align-items-center text-white bg-success border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">
        ✅ Product added successfully!
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- ✅ Product Form -->
<div class="container bg-dark-subtle w-75 mt-4 mb-5 p-4 rounded">
  <h3 class="mb-4 text-center">Add Product</h3>
  <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data">

    <div class="mb-3">
      <label for="name" class="form-label">Product Name</label>
      <input type="text" class="form-control" id="name" name="productname" placeholder="Enter a product name" required>
    </div>

    <div class="mb-3">
      <label for="price" class="form-label">Price</label>
      <input type="number" class="form-control" id="price" name="productprice" placeholder="Enter a product price" required>
    </div>

    <div class="mb-3">
      <label for="image" class="form-label">Product Image</label>
      <input type="file" class="form-control" id="image" name="productimage" placeholder="Product image" accept="image/*" required>
    </div>

    <input type="submit" name="send" class="btn btn-primary" value="Add Product">
  </form>
</div>

<!-- ✅ Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- ✅ Toast Auto Hide Script -->
<script>
  const toastEl = document.getElementById('liveToast');
  if (toastEl) {
    const toast = new bootstrap.Toast(toastEl, { delay: 5000 });
    toast.show();
  }
</script>
</body>
</html>
