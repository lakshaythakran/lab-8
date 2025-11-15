<?php
$title = "View Records";
require_once './includes/header.php';
require_once './db/conn.php';
?>

<h1 class="mt-4">Client Records</h1>

<?php
$sql = "SELECT * FROM client_info WHERE 1";

$result = mysqli_query($conn, $sql);

if($result){
    if(mysqli_num_rows($result) > 0){ 
        echo '<table class="table table-striped table-hover mt-4">';
        echo '<thead class="table-dark"><tr><th>ID</th><th>Email</th><th>Address</th><th>City</th><th>Province</th><th>Postal Code</th></tr></thead>';
        echo '<tbody>';
        
        while($row = mysqli_fetch_assoc($result)){ 
            echo '<tr>';
            echo '<td>' . $row["CLIENT_ID"] . '</td>';
            echo '<td>' . $row["EMAIL"] . '</td>';
            echo '<td>' . $row["ADDRESS"] . '</td>';
            echo '<td>' . $row["CITY"] . '</td>';
            echo '<td>' . $row["PROVINCE"] . '</td>';
            echo '<td>' . $row["POSTALCODE"] . '</td>'; 
            echo '</tr>';
        }
        
        echo '</tbody></table>';
    }
    else{
        echo "<div class='alert alert-info'>No records found</div>";
    }
}
else{                           
    echo "<div class='alert alert-danger'>Error executing query: " . mysqli_error($conn) . "</div>";
}

if ($result) {
    mysqli_free_result($result);
}
?>

<a href="index.php" class="btn btn-secondary mt-3">Go Back to Home</a>

<?php
require_once './includes/footer.php';
?>