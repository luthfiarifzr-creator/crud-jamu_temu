<?php

include 'connection.php';

$id = $_GET['id'];
$query = "delete from role where id = $id";
$result = $conn->execute_query($query);

if ($result) {
    echo "Data berhasil dihapus";
    // route to back
    header("Location: index.php");
} else {
    echo "Data gagal dihapus";
}

?>