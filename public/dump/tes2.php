<?php
include '../conn.php'; // Pastikan ini mengarah ke file koneksi database Anda

// Ambil data sesi
$sql = "SELECT hari, sesi, time_start, time_limit, time_end FROM tb_sesi_waktu ORDER BY FIELD(hari, 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'), FIELD(sesi, 'fajar_1', 'fajar_2', 'pagi_1', 'pagi_2', 'siang_1', 'siang_2', 'sore_1', 'sore_2', 'malam_1', 'malam_2')";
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
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Hari</th>
                    <?php foreach ($sesiUnik as $sesi): ?>
                        <th><?php echo $sesi; ?> - Start</th>
                        <th><?php echo $sesi; ?> - Limit</th>
                        <th><?php echo $sesi; ?> - End</th>
                    <?php endforeach; ?>
                    <th>Aksi</th>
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
                            if (isset($sesiData[$hari])) {
                                foreach ($sesiData[$hari] as $session) {
                                    if ($session['sesi'] === $sesi) {
                                        $foundSession = $session;
                                        break;
                                    }
                                }
                            }
                            ?>
                            <td><?php echo $foundSession ? $foundSession['time_start'] : ''; ?></td>
                            <td><?php echo $foundSession ? $foundSession['time_limit'] : ''; ?></td>
                            <td><?php echo $foundSession ? $foundSession['time_end'] : ''; ?></td>
                        <?php endforeach; ?>
                        <td>
                            <button class="btn btn-primary btn-sm"
                                data-toggle="modal"
                                data-target="#editModal"
                                data-hari="<?php echo $hari; ?>"
                                data-sesi='<?php echo json_encode($sesiData[$hari]); ?>'>Edit
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Sesi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        <input type="hidden" name="hari" id="modalHari">
                        <div id="sessionFields"></div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            // Ketika modal dibuka
            $('#editModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget); // tombol yang memicu modal
                var hari = button.data('hari');
                var sesiData = button.data('sesi');

                // Set nilai hari
                $('#modalHari').val(hari);

                // Kosongkan field sesi sebelumnya
                $('#sessionFields').empty();

                sesiData.forEach(function(session) {
                    // Buat field untuk sesi yang spesifik
                    var fieldHtml = `
                <div class="form-group">
                    <label>${session.sesi} - Start</label>
                    <input type="time" class="form-control" name="time_start_${session.sesi}" value="${session.time_start}" required>
                    <label>${session.sesi} - Limit</label>
                    <input type="time" class="form-control" name="time_limit_${session.sesi}" value="${session.time_limit}" required>
                    <label>${session.sesi} - End</label>
                    <input type="time" class="form-control" name="time_end_${session.sesi}" value="${session.time_end}" required>
                </div>
            `;
                    $('#sessionFields').append(fieldHtml);
                });
            });

            // Kirim form edit
            $('#editForm').submit(function(e) {
                e.preventDefault(); // Mencegah pengiriman form default

                $.ajax({
                    type: 'POST',
                    url: 'tes2_save.php', // Ganti dengan nama file yang menangani pembaruan data
                    data: $(this).serialize(),
                    success: function(response) {
                        alert('Data berhasil diperbarui!');
                        location.reload(); // Muat ulang halaman untuk melihat perubahan
                    },
                    error: function() {
                        alert('Terjadi kesalahan. Silakan coba lagi.');
                    }
                });
            });
        });
    </script>
</body>

</html>