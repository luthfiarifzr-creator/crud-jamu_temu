<?php

include '../conection.php';



if (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];
    if ($aksi == 'insert') {
        $nama = $_POST['nama'];
        insertRole($conn, $nama);
    } else if ($aksi == 'edit') {
        $id = $_GET['id'];
        $data = showDataEditRole($conn, $id);
        $row = $data->fetch_assoc();
    } else if ($aksi == 'update') {
    $id = $_POST['id'];
    $nama = $_POST['nama_role'];
    updateRole($conn, $id, $nama);
} else if ($aksi == 'delete') {
        $id = $_GET['id'];
        deleteRole($conn, $id);
    }

}

function readRole($conn)
{
    $query = "SELECT * FROM role";
    $result = $conn->query($query);
    return $result;
}

function insertRole($conn, $nama)
{
    $query = "insert into role (nama) values ('$nama')";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Menambahkan Role";
    }
}

function showDataEditRole($conn, $id)
{
    $query = "select * from role where id = $id";
    $result = $conn->execute_query($query);
    return $result;
}

function updateRole($conn, $id, $nama)
{
    $query = "update role set nama = '$nama' where id = $id";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Mengupdate Role";
    }
}

function deleteRole($conn, $id)
{
    $query = "delete from role where id = $id";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Menghapus Role";
    }
}
