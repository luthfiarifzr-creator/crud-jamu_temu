<?php
include '../conection.php';

if (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];
    if ($aksi == 'insert') {
        $id_user = $_POST['id_user'];
        $total_pembelian = $_POST['total_pembelian'];
        $tanggal_pembelian = $_POST['tanggal_pembelian'];
        insertTransaksi($conn, $id_user, $total_pembelian, $tanggal_pembelian);
    } else if ($aksi == 'edit') {
        $id = $_GET['id'];
        $data = editTransaksi($id);
    } else if ($aksi == 'update') {
    $id = $_POST['id'];
    $id_user = $_POST['id_user'];
    $total_pembelian = $_POST['total_pembelian'];
    $tanggal_pembelian = $_POST['tanggal_pembelian'];

    updateTransaksi(
        $conn,
        $id,
        $id_user,
        $total_pembelian,
        $tanggal_pembelian
    );
} else if ($aksi == 'delete') {
        $id = $_GET['id'];
        deleteTransaksi($conn, $id);
    }
}

function readTransaksi($conn)
{
    $query = "select * from transaksi";
    $result = $conn->execute_query($query);
    return $result;
}

function insertTransaksi($conn, $id_user, $total_pembelian, $tanggal_pembelian)
{
    $query = "insert into transaksi (id_user, total_pembelian, tanggal_pembelian) values ('$id_user', '$total_pembelian', '$tanggal_pembelian')";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index_transaksi.php");
    } else {
        echo "Gagal Menambahkan Role";
    }
}

function showDataEditTransaksi($conn, $id)
{
    $query = "select * from transaksi where id = $id";
    $result = $conn->execute_query($query);
    return $result;
}

function updateTransaksi($conn, $id, $id_user, $total_pembelian, $tanggal_pembelian)
{
    $query = "update transaksi set
          id_user = '$id_user',
          total_pembelian = '$total_pembelian',
          tanggal_pembelian = '$tanggal_pembelian'
          where id = '$id'";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index_transaksi.php");
    } else {
        echo "Gagal Mengupdate Transaksi";
    }
}
function showDataTransaksi($conn)
{
    $query = 'select * from transaksi';
    $result = $conn->execute_query($query);
    return $result;
}

function deleteTransaksi($conn, $id)
{
    $query = "delete from transaksi where id = $id";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index_transaksi.php");
    } else {
        echo "Gagal Menghapus Transaksi";
    }
}

function editTransaksi ($id)
{
    header("location: edit_transaksi.php?id=$id");
}
function showDataUser($conn)
{
    $query = "select * from user";
    $result = $conn->execute_query($query);
    return $result;
}