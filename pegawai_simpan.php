<html>
    <center>
    <font size=6>
        Informasi Data Pegawai
    </font>
    <hr width=320>
    <table>
        
    <?php
    require ("config/database.php");
    $nip            =$_POST['nip'];
    $nama           =$_POST['nama'];
    $jk             =$_POST['jk'];
    $tanggallahir   =$_POST['tanggallahir'];
    $alamat         =$_POST['alamat'];
    $nohp           =$_POST['nohp'];
    $email          =$_POST['email'];
    echo "<tr><td>NIP<td>$nip";
    echo "<tr><td>Nama Lengkap<td>$nama";
    echo "<tr><td>Jenis Kelamin<td>$jk";
    echo "<tr><td>Tanggal Lahir<td>$tanggallahir";
    echo "<tr><td>Alamat<td>$alamat";
    echo "<tr><td>No. Handphone<td>$nohp";
    echo "<tr><td>E-Mail<td>$email";   
    echo "</table>";
    echo "<hr width=320>";
    if($nip!='')
        {
            $sql="insert into pegawai values ('$nip','$nama','$jk','$tanggallahir','$alamat','$nohp','$email') ";
            $hasil=mysqli_query($koneksi,$sql);
            echo "Data telah ditambahkan";
        }
        else
        {
            echo "NIP Tidak Boleh Kosong";
        }
    ?>
    <br/>
    <a href="index.php">View Pegawai</a>
</html>