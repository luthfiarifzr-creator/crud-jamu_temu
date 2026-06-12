<?php

include '../conection.php';


if (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];
    if ($aksi == 'insert') {
        $nama = $_POST['nama'];
        insertKategori($conn, $nama);
    } else if ($aksi == 'edit') {
        $id = $_GET['id'];
        $data = showDataEditKategori($conn, $id)->fetch_assoc();
    } else if ($aksi == 'update') {
        $id = $_POST['id'];
        $nama = $_POST['nama'];
        updateKategori($conn, $id, $nama);
    } else if ($aksi == 'delete') {
        $id = $_GET['id'];
        deleteKategori($conn, $id);
    }
}

function readKategori($conn)
{
    $query = "SELECT * FROM kategori";
    $result = $conn->query($query);
    return $result;
}

function insertKategori($conn, $nama)
{
    $query = "insert into kategori (nama) values ('$nama')";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Menambahkan Role";
    }
}

function showDataEditKategori($conn, $id)
{
    $query = "select * from kategori where id = $id";
    $result = $conn->execute_query($query);
    return $result;
}
function showDataKategori($conn)
{
    $query = 'select * from kategori';
    $result = $conn->execute_query($query);
    return $result;
}
function updateKategori($conn, $id, $nama)
{
    $query = "update kategori set nama = '$nama' where id = $id";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Mengupdate Role";
    }
}

function deleteKategori($conn, $id)
{
    $query = "delete from kategori where id = $id";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Menghapus Role";
    }
}