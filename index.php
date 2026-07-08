<html>
    <head>
        <title>Latihan Database Dasar</title>
    </head>
    <body>
        <center>
        <font size=7>
        Tampil Data Pegawai <a href="session/logout.php">Logout</a><br>
        <hr>
        <table border=10>
        <tr bgcolor=silver>
            <td width=50><center>No
            <td width=100><center>NIP
            <td width=200><center>Nama Lengkap
            <td width=50><center>JK
            <td width=50><center>No. HP
            <td width=200><center>Proses</td>
        <?php
        // session_start();

        // if (!isset($_SESSION['username'])) {
        //     header("Location: session/login.php"); // Redirect jika belum login
        //     exit();
        // }

        require ("config/database.php"); // Memanggil file koneksi
        $sql="select * from pegawai";
        $hasil=mysqli_query($koneksi,$sql);
        $row=mysqli_fetch_row($hasil);
        
        $n=1;
        do
        {
        list($nip,$namalengkap,$jk,$tanggallahir,$alamat,$nohp)=$row;
        echo "<tr>
                <td>$n</td>
                <td>$nip</td>
                <td>$namalengkap</td>
                <td>$jk</td>
                <td>$nohp</td>
                <td align=center>
                    <a href='pegawai_view.php?nip=$nip'>View</a>
                    <a href='pegawai_edit.php?nip=$nip'>Edit</a> 
                    <a href='pegawai_hapus.php?nip=$nip' onclick=\"return confirm('Anda yakin mau menghapus data ini?')\" >Delete</a>
                </td>
             </tr>";
        $n++;

        }
        while($row=mysqli_fetch_row($hasil));
        ?>
            <tr><td align="center" colspan="6"><a href="pegawai_tambah.php">Tambah Pegawai</a></td>
    </body>
</html>