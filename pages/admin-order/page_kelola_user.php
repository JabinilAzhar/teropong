    <!-- Page Header -->

    <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
        <div>
            <h2 class="main-content-title fs-24 mb-1">Setting User</h2>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Main Menu</a></li>
                <li class="breadcrumb-item active" aria-current="page">Setting User</li>
            </ol>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <form method="post" id="registrasiAkunBaru" autocomplete="off">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Nama User</label>
                                    <input type="text" class="form-control" placeholder="Nama User" id="nama_user" name="nama_user" required>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Hak Akses</label>
                                    <select class="form-select" id="role" name="role" required>
                                        <option value="">-- Pilih Role --</option>
                                        <option value="admin">Admin</option>
                                        <option value="pegawai">Pegawai</option>

                                    </select>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="hidden" name="key" class="form-control" value="userBaru" required readonly>
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                                    <input type="text" class="form-control" placeholder="Username" id="username" name="username" required>

                                    <div id="username-check" class="text-danger"></div>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" class="form-control" placeholder="Password" id="password" name="password" required>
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
                                <table id="datatable-basic" class="table table-bordered text-nowrap" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama User</th>
                                            <th>Username</th>
                                            <th>Hak Akses</th>
                                            <th>Aksi</th> <!-- Tambah kolom untuk tombol delete -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php

                                        $sql = "SELECT * FROM tb_accounts WHERE  (del_status != 'deleted' OR del_status IS NULL)";
                                        $result = $conn->query($sql);
                                        $no = 1;
                                        if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                echo "<tr id='row_" . $row['id_user'] . "'>";
                                                echo "<td>" . $no++ . "</td>";
                                                echo "<td>" . $row['nama_user'] . "</td>";
                                                echo "<td>" . $row['username'] . "</td>";
                                                echo "<td>" . $row['role'] . "</td>";
                                                echo '<td>
                                                <button class="btn btn-danger btn-sm delete-btn" data-id="' . $row['id_user'] . '">Hapus</button>
                                                <a class="btn btn-warning btn-sm" href="app?page=admin&data=user-edit&id=' . $row['uuid'] . '">Edit</a>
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
    <script>
        $(document).ready(function() {
            $(".delete-btn").click(function() {
                var userId = $(this).data("id");
                var row = $("#row_" + userId);

                Swal.fire({
                    title: "Konfirmasi Hapus",
                    text: "Apakah Anda yakin ingin menghapus pengguna ini?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Ya, Hapus!",
                    cancelButtonText: "Batal"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "save.php",
                            type: "POST",
                            data: {
                                id: userId,
                                csrf_token: '<?= $csrf_token; ?>',
                                key: 'deleteUser'
                            },
                            success: function(response) {
                                if (response == "success") {
                                    Swal.fire("Terhapus!", "Data telah dihapus.", "success");
                                    row.fadeOut(500, function() {
                                        $(this).remove();
                                    });
                                } else {
                                    Swal.fire("Gagal!", "Terjadi kesalahan.", "error");
                                }
                            }
                        });
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            // Cek username saat mengetik
            $('#username').on('input', function() {
                var username = $(this).val();
                if (username.length > 0) {
                    $.ajax({
                        type: "GET",
                        url: "fetch.php",
                        data: {
                            username: username,
                            key: "cekUsername"
                        },
                        success: function(response) {
                            if (response === 'exists') {
                                $('#username-check').text('Username sudah digunakan.');
                            } else {
                                $('#username-check').text('');
                            }
                        }
                    });
                } else {
                    $('#username-check').text('');
                }
            });

            // Validasi password
            // $('#password').on('input', function() {
            //     var password = $(this).val();
            //     var errorMessage = '';
            //     if (password.length < 8) {
            //         errorMessage = 'Password harus minimal 8 karakter.';
            //     } else if (!/[A-Z]/.test(password)) {
            //         errorMessage = 'Password harus mengandung huruf kapital.';
            //     } else if (!/[a-z]/.test(password)) {
            //         errorMessage = 'Password harus mengandung huruf kecil.';
            //     } else if (!/\d/.test(password)) {
            //         errorMessage = 'Password harus mengandung angka.';
            //     }
            //     $('#password-check').text(errorMessage);
            // });

            // Cek konfirmasi password
            // $('#confirm_password').on('input', function() {
            //     var password = $('#password').val();
            //     var confirmPassword = $(this).val();
            //     if (password !== confirmPassword) {
            //         $('#confirm-password-check').text('Konfirmasi password tidak sesuai.');
            //     } else {
            //         $('#confirm-password-check').text('');
            //     }
            // });

            // Validasi seluruh form saat submit
            $('#registrasiAkunBaru').submit(function(e) {
                e.preventDefault();
                // if ($('#username-check').text() !== '' ||
                //     $('#password-check').text() !== '' ||
                //     $('#confirm-password-check').text() !== '') {
                //     alert('Perbaiki kesalahan pada form sebelum submit.');
                //     return;
                // }

                var submit_data = document.getElementById('submit_data');
                var loading = document.getElementById('loadingForm');
                submit_data.style.display = 'none';
                loading.style.display = 'block';

                $.ajax({
                    type: "POST",
                    url: "save.php",
                    data: new FormData(this),
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        $('#form-result').html(response);
                        setTimeout(function() {
                            loading.style.display = 'none';
                            location.reload();
                        }, 1500);
                    },
                    error: function(xhr, status, error) {
                        loading.style.display = 'none';
                        submit_data.style.display = 'block';

                        if (xhr.status === 500) {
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