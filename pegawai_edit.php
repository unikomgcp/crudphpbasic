<html>
    <head>
        <title>Edit Pegawai</title>
    </head>
    <body align="center">
        <h1>Edit Data Pegawai</h1>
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
                    <td>: <input name="nip" size="10" maxlength="8" value="<?php echo $row['nip']; ?>" disabled></td>
                </tr>
                <tr>
                    <td>Nama Lengkap</td>
                    <td>: <input name="namalengkap" size="55" maxlength="55" value="<?php echo $row['namalengkap']; ?>"></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>: 
                        <input type="radio" name="jk" value="L" <?php echo active_radio_button("L", $row['jeniskelamin']); ?>>Laki-laki
                        <input type="radio" name="jk" value="P" <?php echo active_radio_button("P", $row['jeniskelamin']); ?>>Perempuan
                    </td>
                </tr>
                <tr>
                    <td>Tanggal Lahir</td>
                    <td>: <input name="tanggallahir" type="date" value="<?php echo $row['tanggallahir']; ?>"></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>: <input name="alamat" size="50" value="<?php echo $row['alamat']; ?>"></td>
                </tr>
                <tr>
                    <td>No. HP</td>
                    <td>: <input name="nohp" size="15" value="<?php echo $row['nohp']; ?>"></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>: <input name="email" type="email" size="30" value="<?php echo $row['email']; ?>" /></td>
                </tr>
            </table>
            <hr>
                <input type="submit" value="Simpan">
                <input type="reset" value="Reset">
                &nbsp; <a href="index.php">Kembali</a>
        </form>
    </body>
</html>