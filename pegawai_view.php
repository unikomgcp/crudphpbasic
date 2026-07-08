<html>
    <head>
        <title>Lihat Pegawai</title>
    </head>
    <body align="center">
        <h1>Lihat Data Pegawai</h1>
        <hr>
        <?php
            require 'config/database.php';
            $nip = $_GET['nip'];
            $sql = "SELECT * FROM pegawai WHERE nip = '$nip'";
            $query  = mysqli_query($koneksi, $sql);
            $row   = mysqli_fetch_array($query);
            
            // membuat function untuk set aktif radio button
            function active_radio_button($value,$input){
                // apabila value dari radio sama dengan yang di input
                $result =  $value==$input?'checked':'';
                return $result;
            }
        ?>
        <form name="fpegawaiedit" action="pegawai_update.php" method="post">
            <input type="hidden" name="nip" value="<?php echo $nip; ?>" />
            <table align="center">
                <tr>
                    <td>NIP</td>
                    <td>: <?php echo $row['nip']; ?></td>
                </tr>
                <tr>
                    <td>Nama Lengkap</td>
                    <td>: <?php echo $row['namalengkap']; ?></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>: <?php echo $row['jeniskelamin']; ?>
                    </td>
                </tr>
                <tr>
                    <td>Tanggal Lahir</td>
                    <td>: <?php echo $row['tanggallahir']; ?></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>: <?php echo $row['alamat']; ?></td>
                </tr>
                <tr>
                    <td>No. HP</td>
                    <td>: <?php echo $row['nohp']; ?></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>: <?php echo $row['email']; ?></td>
                </tr>
            </table>
            <hr>
           <a href="index.php">Kembali</a>
        </form>
    </body>
</html>