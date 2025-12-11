    <!-- Page Header -->
    <?php
    $uuid = $_GET['id'] ?? '';
    $stmt = $conn->prepare("SELECT * FROM tb_accounts WHERE uuid = ?");
    $stmt->bind_param("s", $uuid);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        extract($row); // Untuk memastikan ada data
    ?>
        <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
            <div>
                <h2 class="main-content-title fs-24 mb-1">Edit User</h2>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Main Menu</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit User</li>
                </ol>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">

                    <div class="card-body">

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <form method="post" id="editAkun" autocomplete="off">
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
                                        <input type="hidden" name="key" class="form-control" value="userEdit" required readonly>
                                        <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                                        <input type="hidden" name="uuid" value="<?= $uuid; ?>">
                                        <input type="text" class="form-control" placeholder="Username" id="username" name="username" required>

                                        <div id="username-check" class="text-danger"></div>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Password Baru (Opsional)</label>
                                        <input type="password" class="form-control" placeholder="Password Baru" id="password" name="password">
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


                        </div>


                    </div>
                </div>
            </div>
        </div>

        <script>
            const inputsById = {
                'nama_user': "<?php echo $nama_user; ?>",
                'role': "<?php echo $role; ?>",
                'username': "<?php echo $username; ?>",



            };

            // Atur nilai input berdasarkan ID
            for (const [id, value] of Object.entries(inputsById)) {
                const input = document.getElementById(id);
                if (input) input.value = value;
            }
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
                $('#editAkun').submit(function(e) {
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
                                // location.reload();
                                window.location.href = 'app?page=admin&data=tiket-baru';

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

    <?php

    } else {
        echo '<br>';
        echo '<div class="alert alert-warning">Data Tidak ditemukan</div>';
    }

    ?>