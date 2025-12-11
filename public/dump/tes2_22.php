<?php
include '../conn.php'; // Pastikan ini mengarah ke file koneksi database Anda

$id_device = $_GET['id_device']; // Ambil id_device dari query string

// Ambil data sesi dengan filter id_device
$sql = "SELECT hari, sesi, time_start, time_limit, time_end, status FROM tb_sesi_waktu WHERE id_device = '$id_device' ORDER BY FIELD(hari, 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu')";
$result = $conn->query($sql);

// Mengelompokkan sesi berdasarkan hari
$sesiData = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $sesiData[$row['hari']][] = $row;
    }
}

// Mendapatkan semua sesi yang unik
$sesiUnik = [];
foreach ($sesiData as $sessions) {
    foreach ($sessions as $session) {
        if (!in_array($session['sesi'], $sesiUnik)) {
            $sesiUnik[] = $session['sesi'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Sesi Waktu</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
</head>

<body>
    <div class="container mt-5">
        <h2>Tabel Sesi Waktu</h2>
        <button id="toggleMode" class="btn btn-info mb-3">Switch to Edit Mode</button>
        <table class="table text-nowrap table-striped table-hover text-center table-fixed" id="sesiTable">
            <thead>
                <tr>
                    <th>Hari</th>
                    <?php foreach ($sesiUnik as $sesi): ?>
                        <th><?php echo $sesi; ?> - Start</th>
                        <th><?php echo $sesi; ?> - Limit</th>
                        <th><?php echo $sesi; ?> - End</th>
                        <th>Status</th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach (['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'] as $hari): ?>
                    <tr>
                        <td><?php echo ucfirst($hari); ?></td>
                        <?php foreach ($sesiUnik as $sesi): ?>
                            <?php
                            // Temukan data sesi untuk hari ini
                            $foundSession = null;
                            foreach ($sesiData[$hari] as $session) {
                                if ($session['sesi'] === $sesi) {
                                    $foundSession = $session;
                                    break;
                                }
                            }
                            ?>
                            <td>
                                <input type="time" class="form-control time-input"
                                    data-hari="<?php echo $hari; ?>"
                                    data-sesi="<?php echo $sesi; ?>"
                                    name="time_start_<?php echo $sesi; ?>"
                                    value="<?php echo $foundSession ? $foundSession['time_start'] : ''; ?>"
                                    onchange="saveChange(this)" style="display: none;">
                                <span class="readonly"><?php echo $foundSession ? $foundSession['time_start'] : ''; ?></span>
                            </td>
                            <td>
                                <input type="time" class="form-control time-input"
                                    data-hari="<?php echo $hari; ?>"
                                    data-sesi="<?php echo $sesi; ?>"
                                    name="time_limit_<?php echo $sesi; ?>"
                                    value="<?php echo $foundSession ? $foundSession['time_limit'] : ''; ?>"
                                    onchange="saveChange(this)" style="display: none;">
                                <span class="readonly"><?php echo $foundSession ? $foundSession['time_limit'] : ''; ?></span>
                            </td>
                            <td>
                                <input type="time" class="form-control time-input"
                                    data-hari="<?php echo $hari; ?>"
                                    data-sesi="<?php echo $sesi; ?>"
                                    name="time_end_<?php echo $sesi; ?>"
                                    value="<?php echo $foundSession ? $foundSession['time_end'] : ''; ?>"
                                    onchange="saveChange(this)" style="display: none;">
                                <span class="readonly"><?php echo $foundSession ? $foundSession['time_end'] : ''; ?></span>
                            </td>
                            <td>
                                <input type="checkbox" class="form-control status-checkbox"
                                    data-hari="<?php echo $hari; ?>"
                                    data-sesi="<?php echo $sesi; ?>"
                                    <?php echo $foundSession && $foundSession['status'] == 1 ? 'checked' : ''; ?>
                                    onchange="updateStatus(this)">
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <script>
        let isEditMode = false;

        // Fungsi untuk menyimpan perubahan
        function saveChange(input) {
            var hari = $(input).data('hari');
            var sesi = $(input).data('sesi');
            var type = $(input).attr('name').split('_')[1]; // ambil 'start', 'limit', atau 'end'
            var value = $(input).val();

            $.ajax({
                type: 'POST',
                url: 'tes2_2save.php', // Ganti dengan nama file yang menangani pembaruan data
                data: {
                    hari: hari,
                    sesi: sesi,
                    type: type,
                    value: value,
                    id_device: '<?php echo $id_device; ?>'
                },
                success: function(response) {
                    alert('Data berhasil diperbarui!');
                },
                error: function() {
                    alert('Terjadi kesalahan. Silakan coba lagi.');
                }
            });
        }

        // Fungsi untuk memperbarui status checkbox
        function updateStatus(checkbox) {
            var hari = $(checkbox).data('hari');
            var sesi = $(checkbox).data('sesi');
            var status = $(checkbox).is(':checked') ? 1 : 0;

            $.ajax({
                type: 'POST',
                url: 'tes2_22save.php', // Ganti dengan nama file yang menangani pembaruan data
                data: {
                    hari: hari,
                    sesi: sesi,
                    type: 'status',
                    value: status,
                    id_device: '<?php echo $id_device; ?>'
                },
                success: function(response) {
                    alert('Status berhasil diperbarui!');
                },
                error: function() {
                    alert('Terjadi kesalahan. Silakan coba lagi.');
                }
            });
        }

        // Fungsi untuk mengubah mode
        $(document).ready(function() {
            $('#toggleMode').click(function() {
                isEditMode = !isEditMode; // Toggle mode
                $('.time-input').toggle(isEditMode); // Tampilkan input jika mode edit
                $('.readonly').toggle(!isEditMode); // Tampilkan span jika mode read only
                $(this).text(isEditMode ? 'Switch to Read Only Mode' : 'Switch to Edit Mode'); // Ubah teks tombol

                if (!isEditMode) {
                    location.reload(); // Refresh halaman jika berpindah ke mode read only
                }
            });
        });
    </script>

</body>

</html>