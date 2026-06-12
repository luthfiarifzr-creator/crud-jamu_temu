<?php

include './action_product.php';

$id = $_GET['id'];
$query = "delete from product where id = $id";
$result = $conn->execute_query($query);

if ($result) {
    echo "Data berhasil dihapus";
    // route to back
    header("Location: index_product.php");
} else {
    echo "Data gagal dihapus";
}

?>