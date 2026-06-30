<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../admin_login.php");
    exit();
}    
?>
<?php
include("connection.php");

$id = $_GET['id'];

$query = "DELETE FROM form2 WHERE id = '$id'";
$data = mysqli_query($conn,$query);

if($data){
    echo "<script>alert('Record Deleted')</script>";

    ?>
    <meta http-equiv="refresh" content="0;url=../admin/admin_dashboard.php">


    <?php
} else {
    echo "Data is not deleted!";
}

?>