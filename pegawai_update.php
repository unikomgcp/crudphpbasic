<?php
require 'config/database.php';
// menyimpan data kedalam variabel
//$nipawal        = $_POST['nipawal'];
$nip            = $_POST['nip'];
$namalengkap    = $_POST['namalengkap'];
$jeniskelamin   = $_POST['jk'];
$tanggallahir   = $_POST['tanggallahir'];
$alamat         = $_POST['alamat'];
$nohp           = $_POST['nohp'];
$email          = $_POST['email'];

// query SQL untuk update data
$sql="UPDATE pegawai SET nip='$nip', namalengkap='$namalengkap', jeniskelamin='$jeniskelamin', tanggallahir='$tanggallahir', alamat='$alamat', nohp='$nohp', email='$email' WHERE nip='$nip'";
mysqli_query($koneksi, $sql);

//echo $sql;

echo "<script type='text/javascript'>alert('Data dengan NIP $nip atas nama $namalengkap telah berhasil di update');document.location='index.php';</script>";

?>