<?php

include 'DbAdmin.php'; 
$db = new DbAdmin();
session_start();


if (!isset($_SESSION['khach'])) {
    header("Location: dangnhap.php");
    exit;
}

$khach_hien_tai = $_SESSION['khach'];
$id_khach = $khach_hien_tai['id_khach'];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
 
    $id_phong_can_them = (int)($_POST['id_phong'] ?? 0);
    $so_luong_phong = (int)($_POST['so_luong'] ?? 1); 
    $ngay_nhan = $_POST['ngay_nhan'] ?? null; 
    $ngay_tra = $_POST['ngay_tra'] ?? null;


    if ($id_phong_can_them > 0 && $so_luong_phong > 0 && $ngay_nhan && $ngay_tra) {
        

        $them_thanh_cong = $db->ThemPhongVaoGioHang(
            $id_khach, 
            $id_phong_can_them, 
            $so_luong_phong, 
            $ngay_nhan, 
            $ngay_tra
        );

        if ($them_thanh_cong) {
     
            header("Location: giohang.php"); 
            exit; 
        } else {
 
            header("Location: danhsachphongkhach.php?error=add_fail");
            exit;
        }
    } else {

        header("Location: danhsachphongkhach.php?error=invalid_data");
        exit;
    }
} else {
  
    header("Location: danhsachphongkhach.php");
    exit;
}
?>