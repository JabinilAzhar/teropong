<?php
// Database connection (update with your own database credentials)
include '../conn.php';
include('../includes/cek-akses.php');

if (isset($_POST['nik'])) {
    $nik = $conn->real_escape_string($_POST['nik']);
    $nik = str_replace(' ', '', $nik);
    $sql = "SELECT *  FROM tb_personal_data pd
    JOIN tb_person_ponpes_status pps ON pd.nik = pps.nik
    JOIN tb_ponpes pp ON pps.id_ponpes = pp.id_ponpes
    JOIN tb_daerah dh ON pp.id_daerah = dh.id_daerah 
    WHERE pd.nik = '$nik' ORDER BY pps.id DESC LIMIT 1 ";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $nama_lengkap = $row['nama_lengkap'];
        $kota_kab = $row['kota_kab'];
        $daerah_sambung = $row['daerah_sambung'];
        $n_ponpes = $row['n_ponpes'];
        $n_daerah = $row['n_daerah'];
        $st_aktif = $row['st_aktif'];
?>


        <table class="table mb-0 border table-bordered text-nowrap">
            <tbody>
                <tr>
                    <th scope="row">NIK</th>
                    <td><?= $nik ?></td>
                </tr>
                <tr>
                    <th scope="row">Nama Lengkap</th>
                    <td><?= $nama_lengkap ?></td>
                </tr>

                <tr>
                    <th scope="row">Alamat</th>
                    <td><?= $kota_kab ?></td>
                </tr>

                <tr>
                    <th scope="row">Daerah Sambung</th>
                    <td><?= $daerah_sambung ?></td>
                </tr>

                <tr>
                    <th scope="row">Ponpes (Daerah)</th>
                    <td><?= $n_ponpes . ' ( ' .  $n_daerah . ' )' ?></td>
                </tr>
                <tr>
                    <th scope="row">Status</th>
                    <td><?php
                        if ($st_aktif === "aktif") {
                            echo '<span class="badge rounded-pill bg-success">Aktif</span>';
                        } elseif ($st_aktif === "tidak_aktif") {
                            echo '<span class="badge rounded-pill bg-danger">Tidak Aktif</span>';
                        } elseif ($st_aktif === "lulus") {
                            echo '<span class="badge rounded-pill bg-primary">lulus</span>';
                        }
                        ?>
                    </td>
                </tr>
            </tbody>
        </table>



        <br>
        <?php
        if ($st_aktif === "tidak_aktif" || $st_aktif === "lulus") {
            echo '
            <form id="formMutasi" method="post">
                <input type="hidden" name="nik" value="' . $nik . '">
                <input type="hidden" name="csrf_token" value="' . $csrf_token . '">

                <input type="hidden" name="key" value="mutasiSantri">
                <button type="button" id="btnMutasi" class="btn btn-primary" >Mutasi Santri</button>
            </form>
        ';
        } else {

            echo '
            <div class="alert alert-danger" role="alert">
            Apabila Santri Akan Melakukan Mutasi Ke Ponpes Ini Namun Statusnya Masih Tercatat Aktif di Ponpes Asal, Mohon Menghubungi Operator Ponpes Tersebut Untuk Proses Lebih Lanjut </div>
       
            
            ';
        }

        ?>

<?php
    } else {
        // echo '"<p>No Data Found For The Provided NIK.</p>"';
        echo '<div class="alert alert-warning" role="alert">
        NIK Ini Belum Terdaftar di Sistem Database </div>';
        echo '
        <form action="app?page=admin-ponpes&data=registrasi-santri" method="post">
            <input type="hidden" name="nik" value="' . $nik . '">
            <button type="submit" class="btn btn-primary">Registrasi Santri</button>
        </form>   
        ';
    }
}

?>
