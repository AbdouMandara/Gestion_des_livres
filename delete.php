<?php
$conn = mysqli_connect("localhost", "root", "", "gestion_des_livres");
$id = $_GET['id'];
$data = mysqli_query($conn, "DELETE  FROM livres WHERE id=$id");
if ($data) {   
    header("Location:index.php");
    exit;
}else{
    echo 'erreur dans la requete';
}
?>