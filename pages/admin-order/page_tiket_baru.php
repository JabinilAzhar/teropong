<!-- Page Header -->

<div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
    <div>
        <h2 class="main-content-title fs-24 mb-1">Setting Harga Tiket</h2>
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="javascript:void(0)">Main Menu</a></li>
            <li class="breadcrumb-item active" aria-current="page">Setting Harga Tiket</li>
        </ol>
    </div>
</div>

<!-- Page Header Close -->
<!-- Start::row-1 -->
<div class="row">
    <div class="col-xl-12">
        <div class="card custom-card">

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <form method="post" id="tambahTiket" autocomplete="off">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Harga Tiket</label>
                                <div class="input-group">
                                    <input type="hidden" name="key" class="form-control" value="tiketBaru" required readonly>
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                                    <div class="input-group-text text-muted">Rp.</div>
                                    <input type="text" class="form-control" placeholder="Harga Tiket" id="harga_tiket" name="harga_tiket" required>
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Durasi</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" placeholder="Durasi Penggunaan" id="durasi_tiket" name="durasi_tiket" required>
                                    <div class="input-group-text text-muted"> Menit</div>
                                </div>
                            </div>


                            <div class="col-md-12">
                                <div id="form-result"></div>
                                <br>
                                <div>
                                    <button id="submit_data" class="btn btn-primary">Submit</button>
                                    <div id="loadingForm" style="display: none;">
                                        <button class="btn btn-primary" type="button" disabled>
                                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                            Loading...
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="table-responsive">
                            <table id="datatable-basic" class="table table-bordered text-nowrap"
                                style="width:100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Harga Tiket</th>
                                        <th>Durasi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = " SELECT  * FROM tb_harga_tiket ORDER BY durasi_tiket ASC";
                                    $result = $conn->query($sql);
                                    $no = 1;
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            $formatted_harga_tiket = number_format($row['harga_tiket'], 0, ',', ',');



                                            echo "<tr>";
                                            echo "<td>" . $no++ . "</td>";
                                            echo "<td>" . 'Rp. ' . $formatted_harga_tiket . "</td>";
                                            echo "<td>" . $row['durasi_tiket'] . ' Menit' . "</td>";
                                            echo '<td>
                                                <a class="btn btn-warning btn-sm" href="app?page=admin&data=tiket-edit&id=' . $row['uuid'] . '">Edit</a>
                                                </td>';
                                            echo "</tr>";
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
</div>
<!--End::row-1 -->


<script>
    const hargaTiketInput = document.getElementById('harga_tiket');
    hargaTiketInput.addEventListener('input', function(e) {
        // Hapus semua karakter non-digit
        let value = e.target.value.replace(/\D/g, '');

        // Format manual menggunakan regex
        if (value) {
            value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.'); // Format ribuan
        }

        e.target.value = value;
    });
</script>
<script>
    $(document).ready(function() {
        $('#tambahTiket').submit(function(e) {
            e.preventDefault();
            var submit_data = $('#submit_data');
            var loading = $('#loadingForm');
            // var submit_data = document.getElementById('submit_data');
            // var loading = document.getElementById('loadingForm');
            // submit_data.style.display = 'none';
            // loading.style.display = 'block';
            submit_data.prop('disabled', true);
            submit_data.hide();
            loading.show();
            $.ajax({
                type: "POST",
                url: "save.php",
                data: new FormData(this),
                contentType: false,
                processData: false,
                success: function(response) {
                    $('#form-result').html(response); // Menampilkan respons dari server di div "result"


                    setTimeout(function() {
                        // loading.style.display = 'none';
                        loading.hide();

                        // $('#result').empty(); 
                        // window.location.href = 'app?page=registrasi&data=daftar';
                        location.reload();
                        // window.history.back(); // Kembali ke halaman sebelumnya dalam riwayat browser
                    }, 1500);
                    // console.log(response);

                },
                error: function(xhr, status, error) {
                    submit_data.prop('disabled', false);
                    submit_data.show();
                    loading.hide();
                    // loading.style.display = 'none';
                    // submit_data.style.display = 'block';

                    // Cek jika statusnya adalah 500 (Internal Server Error)
                    if (xhr.status === 500) {
                        // Tampilkan toast jika terjadi kesalahan internal server
                        var toastElement = new bootstrap.Toast(document.getElementById('bottomright-Toast-Internal-Server-Error'));
                        toastElement.show();
                    } else {
                        console.error(xhr.responseText);
                        var toastElement = new bootstrap.Toast(document.getElementById('bottomright-Toast-Internal-Server-Error'));
                        toastElement.show();
                    }
                }

            });
        });
    });
</script>