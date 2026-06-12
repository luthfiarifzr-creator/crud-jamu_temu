<?php

include '../conection.php';



if (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];
    if ($aksi == 'insert') {
        $nama = $_POST['nama'];
        insertTugas($conn, $nama);
    } else if ($aksi == 'edit') {
        $id = $_GET['id'];
        $data = showDataEditTugas($conn, $id);
        $row = $data->fetch_assoc();
    } else if ($aksi == 'update') {
    $id = $_POST['id'];
    $nama = $_POST['nama_role'];
    updateTugas($conn, $id, $nama);
} else if ($aksi == 'delete') {
        $id = $_GET['id'];
        deleteTugas($conn, $id);
    }

}

function readTugas($conn)
{
    $query = "SELECT * FROM tugas";
    $result = $conn->query($query);
    return $result;
}

function insertTugas($conn, $nama)
{
    $query = "INSERT INTO tugas (nama) VALUES ('$nama')";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Menambahkan Tugas";
    }
}

function showDataEditTugas($conn, $id)
{
    $query = "select * from tugas where id = $id";
    $result = $conn->execute_query($query);
    return $result;
}

function updateTugas($conn, $id, $nama)
{
    $query = "update tugas set nama = '$nama' where id = $id";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Mengupdate Tugas";
    }
}

function deleteTugas($conn, $id)
{
    $query = "delete from tugas where id = $id";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal Menghapus Tugas";
    }
}
