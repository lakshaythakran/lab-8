<?php
$title = 'Record Submission';
require_once './includes/header.php';
require_once './db/conn.php'; 

if($_SERVER["REQUEST_METHOD"] == "POST"){ 
    $email = $_POST['email'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $province = $_POST['province'];
    $postal_code = $_POST['postal_code'];

    $email = mysqli_real_escape_string($conn, $email);
    $address = mysqli_real_escape_string($conn, $address);
    $city = mysqli_real_escape_string($conn, $city);
    $province = mysqli_real_escape_string($conn, $province);
    $postal_code = mysqli_real_escape_string($conn, $postal_code);

    $sql = "INSERT INTO client_info (email, address, city, province, postalcode) 
            VALUES ('$email', '$address', '$city', '$province', '$postal_code')";

    if (mysqli_query($conn, $sql)) {
        echo "<h1 class='text-success'>Record added successfully!</h1>";
    } else {
        echo "<h1 class='text-danger'>Error: " . mysqli_error($conn) . "</h1>";
    }
}
?>

<a href="index.php" class="btn btn-secondary mt-3">Go Back to Home</a>

<?php
require_once './includes/footer.php';
?>