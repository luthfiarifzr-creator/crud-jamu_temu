<?php

include '../conection.php';

if (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];
    if ($aksi == 'insertCart') {
        $id_user = $_GET['id_user'];
        $id_product = $_GET['id_product'];
        insertProductToCart($conn, $id_user, $id_product);
    } else if ($aksi == 'deleteCart') {
        $id_user = $_GET['id_user'];
        $id_product = $_GET['id_product'];
        deleteDataCart($conn, $id_user, $id_product);
    } else if ($aksi == 'deleteAllCart') {
        $id_user = $_GET['id_user'];
        deleteAllDataCart($conn, $id_user);
    }else if($aksi == 'checkOut'){
        $id_user = $_GET['id_user'];
        checkOut($conn, $id_user);
    }
}

function showDataKategori($conn)
{
    $query = 'select * from kategori';
    $result = $conn->execute_query($query);
    return $result;
}

function readProduct($conn)
{
    $query = "select product.id, product.nama, product.harga, product.image, product.stok, kategori.nama as nama_kategori from product join kategori on product.id_kategori = kategori.id";
    $result = $conn->execute_query($query);
    return $result;
}

function insertProductToCart($conn, $id_user, $id_product)
{
    $query = "insert into cart (id_user, id_product) values ('$id_user', '$id_product')";
    $result = $conn->execute_query($query);

    if ($result) {
        header('Location: index.php');
    } else {
        echo "Gagal Insert";
    }
}

function showDataCart($conn, $id_user)
{
    $query = "SELECT cart.id_product, product.nama AS nama_product, product.harga, product.image, COUNT(*) AS qty
              FROM cart
              JOIN product ON cart.id_product = product.id
              WHERE cart.id_user = '$id_user'
              GROUP BY cart.id_product, product.nama, product.harga, product.image";
    $result = $conn->execute_query($query);
    return $result;
}

function deleteDataCart($conn, $id_user, $id_product)
{
    $query = "DELETE FROM cart WHERE id_user = '$id_user' AND id_product = '$id_product' limit 1";
    $result = $conn->execute_query($query);
    if ($result) {
        header('Location: index.php');
    } else {
        echo "Gagal Delete";
    }
}

function deleteAllDataCart($conn, $id_user)
{
    $query = "DELETE FROM cart WHERE id_user='$id_user'";
    $result = $conn->execute_query($query);
    if ($result) {
        header('Location: index.php');
    } else {
        echo "Gagal Delete";
    }
}

function showTotalCart($conn, $id_user)
{
    $query = "select sum(product.harga) as total 
from cart join product on cart.id_product =
product.id where id_user='$id_user'";
    $result = $conn->execute_query($query);
    return $result->fetch_assoc();
}

function checkOut($conn, $id_user){
    $resultCekCart = showDataCart($conn, $id_user);

    if($resultCekCart->num_rows > 0){
        // create to table transaction
        $total_pembelian = showTotalCart($conn, $id_user);
        $tgl_pembelian = date('Y-m-d H:i:s');
        $queryInsertTransaction = "insert into transaksi (id_user, total_pembelian, tanggal_pembelian) values ('$id_user', '$total_pembelian[total]', '$tgl_pembelian')";
        $resultInsertTransaction = $conn->execute_query($queryInsertTransaction);

        if($resultInsertTransaction){
            $id_transaksi = $conn->insert_id;

            // create to table transaction detail
            while($rowCart = $resultCekCart->fetch_assoc()){
                $id_product = $rowCart['id_product'];
                $jumlah = $rowCart['qty'];
                $total_jumlah = $rowCart['harga'] * $jumlah;
                $queryInsertTransactionDetail = "insert into detail_transaksi (id_transaksi, id_product, jumlah, total_jumlah) values ('$id_transaksi', '$id_product', '$jumlah', '$total_jumlah')";
                $resultInsertTransactionDetail = $conn->execute_query($queryInsertTransactionDetail);
            }

            // delete data cart
            deleteAllDataCart($conn, $id_user);
            header('Location: index.php');
        }else{
            echo "Gagal Check Out";
        }
    }

}