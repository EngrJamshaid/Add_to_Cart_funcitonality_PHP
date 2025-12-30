<?php include 'connection.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Products</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <?php include 'header.php'; ?>

  <div class="container py-5">
    <h2 class="mb-4 text-center">Product List</h2>
    <table class="table table-bordered table-striped table-hover text-center bg-white shadow-sm">
      <thead class="table-dark">
        <tr>
          <th>S.no</th>
          <th>Image</th>
          <th>Name</th>
          <th>Price</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT * FROM shopping ORDER BY id ASC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0):
            $sn=1;
          while($row = $result->fetch_assoc()):
        ?>
        <tr>
          <!-- <td><?= $row['id']; ?></td> -->
           <td><?= $sn++; ?></td> <!-- Show serial number -->
<td>
  <img src="<?= htmlspecialchars($row['image']); ?>" alt="Image" style="width: 60px; height: 60px; object-fit: cover;">
</td>

          <td><?= htmlspecialchars($row['name']); ?></td>
          <td>Rs. <?= number_format($row['price'], 2); ?></td>
          <td>
            <a href="editproduct.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-primary me-2">
              <i class="fas fa-edit"></i>
            </a>
            <a href="deleteproduct.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this item?');">
              <i class="fas fa-trash-alt"></i>
            </a>
          </td>
        </tr>
        <?php endwhile; else: ?>
        <tr><td colspan="5">No data found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
