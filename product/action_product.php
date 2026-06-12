<?php
include '../conection.php';

if (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];
    if ($aksi == 'insert') {
        $nama = $_POST['nama'];
        $harga = $_POST['harga'];
        $deskripsi = $_POST['deskripsi'];
        $stok = $_POST['stok'];
        $id_kategori = $_POST['id_kategori'];
        $image = $_FILES['image'];

        if ($image && $image['name'] != '') {
            $targetFolder = "image_product/";
            $filename = basename($image['name']);
            $targetFileFolder = $targetFolder . $filename;

            if (move_uploaded_file($image['tmp_name'], $targetFileFolder)) {
                echo $filename;
            } else {
                echo "image gagal diupload";
            }

            insertProduct($conn, $nama, $harga, $deskripsi, $filename, $stok, $id_kategori);
        } else {
            insertProduct($conn, $nama, $harga, $deskripsi, '', $stok, $id_kategori);
        }
    } else if ($aksi == 'edit') {
        $id = $_GET['id'];
        $data = editProduct($id);
    } else if ($aksi == 'update') {
        $id = $_POST['id'];
        $nama = $_POST['nama'];
        $harga = $_POST['harga'];
        $deskripsi = $_POST['deskripsi'];
        $stok = $_POST['stok'];
        $id_kategori = $_POST['id_kategori'];
        $image = $_FILES['image'];

        if ($image && $image['name'] != '') {
            $targetFolder = "image_product/";
            $filename = basename($image['name']);
            $targetFileFolder = $targetFolder . $filename;

            if (move_uploaded_file($image['tmp_name'], $targetFileFolder)) {
                echo $filename;
            } else {
                echo "image gagal diupload";
            }

            updateProduct($conn, $id, $nama, $harga, $deskripsi, $stok, $filename, $id_kategori);
        } else {
            updateProduct($conn, $id, $nama, $harga, $deskripsi, $stok, '', $id_kategori);
        }
    } else if ($aksi == 'delete') {
        $id = $_GET['id'];
        deleteProduct($conn, $id);
    }
}

function readProduct($conn)
{
    $query = "SELECT product.*, kategori.nama AS nama_kategori 
              FROM product 
              LEFT JOIN kategori ON product.id_kategori = kategori.id";
    $result = $conn->execute_query($query);
    return $result;
}

function showDataProduct($conn, $nama, $harga, $deskripsi, $image, $stok, $id_kategori)
{
    $query = "select * from product";
    $result = $conn->execute_query($query);
    return $result;
}

function insertProduct($conn, $nama, $harga, $deskripsi, $image, $stok, $id_kategori)
{
    $query = "insert into product (nama, harga, deskripsi, image, stok, id_kategori)
values ('$nama', $harga, '$deskripsi', '$image', $stok, $id_kategori);";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index_product.php");
    } else {
        echo "Gagal Menambahkan Product";
    }
}

function showDataEditProduct($conn, $id)
{
    $query = "select * from product where id = $id";
    $result = $conn->execute_query($query);
    return $result;
}

function updateProduct($conn, $id, $nama, $harga, $deskripsi, $stok, $image, $id_kategori)
{
    $query = "update product set nama = '$nama', harga = '$harga', deskripsi = '$deskripsi', stok = '$stok', image = '$image', id_kategori = '$id_kategori' where id = $id";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index_product.php");
    } else {
        echo "Gagal Mengupdate Product";
    }
}

function showDataKategori($conn)
{
    $query = 'select * from kategori';
    $result = $conn->execute_query($query);
    return $result;
}

function deleteProduct($conn, $id)
{
    $query = "delete from product where id = $id";
    $result = $conn->execute_query($query);

    if ($result) {
        header("Location: index_product.php");
    } else {
        echo "Gagal Menghapus Product";
    }
}

function editProduct($id)
{
    header("location: edit_product.php?id=$id");
}