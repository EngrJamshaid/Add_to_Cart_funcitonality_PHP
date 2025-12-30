<?php 
include "header.php"; 
include "connection.php";

$alertMessage = "";

if (isset($_POST['buyproduct'])) {
    $productname = $_POST['productname'];
    $productprice = $_POST['productprice'];
    $productimage = $_POST['productimage'];
    $quanty = 1;

    $cartdata = "SELECT * FROM buy WHERE name = '$productname'";
    $result = mysqli_query($conn, $cartdata);

    if (mysqli_num_rows($result) > 0) {
        $alertMessage = "<div class='alert alert-warning text-center'>Product already in cart</div>";
    } else {
        $sql = "INSERT INTO buy(name, price, image, quantity) VALUES('$productname', '$productprice', '$productimage', $quanty)";
        mysqli_query($conn, $sql);
        $alertMessage = "<div class='alert alert-success text-center'>Product added to cart</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Shopping</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <h1 class="text-center mb-4">Shopping</h1>
    
    <!-- Alert Message -->
    <?php echo $alertMessage; ?>

    <div class="row g-4">
        <?php
        $sel = 'SELECT * FROM shopping';
        $res = mysqli_query($conn, $sel) or die('Query Failed');

        if (mysqli_num_rows($res) > 0) {
            while ($showproduct = mysqli_fetch_assoc($res)) {
        ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <form action="shop.php" method="post" class="h-100 border rounded p-3 bg-white shadow-sm">
                <div class="text-center">
                    <img src="<?php echo $showproduct['image']; ?>" alt="product" class="img-fluid rounded" style="max-height: 150px;">
                    <h5 class="mt-3"><?php echo $showproduct['name']; ?></h5>
                    <p class="text-success fw-bold">RS <?php echo $showproduct['price']; ?> /-</p>
                    
                    <input type="hidden" name="productname" value="<?php echo $showproduct['name']; ?>">
                    <input type="hidden" name="productprice" value="<?php echo $showproduct['price'] ; ?>">
                    <input type="hidden" name="productimage" value="<?php echo $showproduct['image']; ?>">
                    
                    <button type="submit" name="buyproduct" class="btn btn-dark mt-2 w-100">
                        <i class="fas fa-cart-plus me-2"></i> Add to Cart
                    </button>
                </div>
            </form>
        </div>
        <?php
            }
        } else {
            echo "<div class='alert alert-danger text-center'>No products available.</div>";
        }
        ?>
    </div>
</div>

</body>
</html>
