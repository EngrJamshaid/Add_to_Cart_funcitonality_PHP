<?php
include "header.php";
include "connection.php";

// Handle update
if (isset($_POST['update_cart'])) {
    $id = $_POST['id'];
    $quantity = $_POST['quantity'];
    $updateQuery = "UPDATE buy SET quantity = $quantity WHERE id = $id";
    mysqli_query($conn, $updateQuery);
}

// Handle delete
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $deleteQuery = "DELETE FROM buy WHERE id = $delete_id";
    mysqli_query($conn, $deleteQuery);
    header("Location: mycart.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My Cart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
  <div class="container my-5">
    <h2 class="mb-4 text-center">🛒 My Cart</h2>

    <table class="table table-bordered table-striped text-center align-middle">
      <thead class="table-dark">
        <tr>
            <th>S.NO</th>
          <th>Image</th>
          <th>Name</th>
          <th>Quantity</th>
          <th>Price</th>
          <th>Total</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $query = "SELECT * FROM buy";
        $result = mysqli_query($conn, $query);
        $grandTotal = 0;
         $sn=1;

        if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
            $itemTotal = $row['price'] * $row['quantity'];
            $grandTotal += $itemTotal;
           
        ?>
        <tr>
            <td><?php echo $sn++; ?></td>
          <td><img src="<?= $row['image'] ?>" width="70" height="70" class="rounded" /></td>
          <td><?= $row['name'] ?></td>
          <td>
            <form method="POST" action="mycart.php" class="d-flex justify-content-center gap-2">
              <input type="hidden" name="id" value="<?= $row['id'] ?>">
              <input type="number" name="quantity" value="<?= $row['quantity'] ?>" min="1" class="form-control w-50 text-center" />
              <button type="submit" name="update_cart" class="btn btn-sm btn-primary">
                Update
              </button>
            </form>
          </td>
          <td>Rs <?= $row['price'] ?></td>
          <td class="text-success fw-bold">Rs <?= $itemTotal ?></td>
          <td>
            <a href="mycart.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to remove this item?')" class="btn btn-sm btn-danger">
              <i class="fas fa-trash"></i> Delete
            </a>
          </td>
        </tr>
        <?php
          }
        } else {
          echo "<tr><td colspan='6' class='text-center text-danger'>Your cart is empty!</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <!-- Grand Total and Buttons -->
    <div class="d-flex justify-content-between align-items-center mt-4">
      <a href="shop.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Continue Shopping
      </a>

      <h4 class="text-end text-dark">Grand Total: <span class="text-success">Rs <?= $grandTotal ?></span></h4>
    </div>
  </div>
</body>
</html>
