<!-- Page Header -->

<div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
    <div>
        <h2 class="main-content-title fs-24 mb-1">Order Tiket</h2>
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="javascript:void(0)">Main Menu</a></li>
            <li class="breadcrumb-item active" aria-current="page">Order Tiket</li>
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
                        <form method="post" id="orderTiket" autocomplete="off">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Pilih Tiket</label>
                                <input type="hidden" name="key" value="orderTiket" readonly>
                                <input type="hidden" name="id_user" value="<?= $id_user; ?>" readonly>
                                <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                                <select class="form-select" id="id_harga_tiket" name="id_harga_tiket" required>
                                    <option value="">-- Pilih Harga Tiket --</option>
                                    <?php
                                    $sql = "SELECT * FROM tb_harga_tiket";
                                    $result = $conn->query($sql);
                                    while ($row = $result->fetch_assoc()) {
                                        $formatted_harga_tiket = number_format($row['harga_tiket'], 0, ',', '.');
                                        echo "<option value='" . $row['id_harga_tiket'] . "' data-harga_tiket='" . $row['harga_tiket'] . "'>" .
                                            'Pembelian Tiket Rp. ' . $formatted_harga_tiket . ' (' . $row['durasi_tiket'] . ' Menit)' .
                                            "</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Bayar</label>
                                <div class="input-group">
                                    <div class="input-group-text text-muted">Rp.</div>
                                    <input type="text" class="form-control" placeholder="Jumlah Uang Cash" id="nominal_uang" name="nominal_uang" required>
                                </div>
                                <br>
                                <div class="col-md-12">
                                    <button type="button" class="btn btn-outline-primary" onclick="setNominal(5000)">5.000</button>
                                    <button type="button" class="btn btn-outline-primary" onclick="setNominal(10000)">10.000</button>
                                    <button type="button" class="btn btn-outline-primary" onclick="setNominal(20000)">20.000</button>
                                    <button type="button" class="btn btn-outline-primary" onclick="setNominal(50000)">50.000</button>
                                    <button type="button" class="btn btn-outline-primary" onclick="setNominal(100000)">100.000</button>
                                </div>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Kembalian</label>
                                <h3 id="kembalian">Rp. 0</h3>
                            </div>

                            <div class="col-md-12">
                                <div id="form-result"></div>
                                <br>
                                <div>
                                    <button id="submit_data" class="btn btn-primary" disabled>Submit</button>
                                    <div id="loadingForm" style="display: none;">
                                        <button class="btn btn-primary" type="button" disabled>
                                            <span class="spinner-border spinner-border-sm"></span>
                                            Loading...
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="col-md-6 mb-3">

                    </div>
                </div>


            </div>
        </div>
    </div>
</div>
<!--End::row-1 -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const hargaTiketInput = document.getElementById('nominal_uang');
        const selectTiket = document.getElementById('id_harga_tiket');
        const kembalianElement = document.getElementById('kembalian');
        const submitButton = document.getElementById('submit_data');

        function formatRupiah(angka) {
            return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function hitungKembalian() {
            const selectedOption = selectTiket.options[selectTiket.selectedIndex];
            const hargaTiket = parseInt(selectedOption.getAttribute('data-harga_tiket')) || 0;
            let nominalUang = hargaTiketInput.value.replace(/\./g, '') || '0';
            nominalUang = parseInt(nominalUang);

            let kembalian = nominalUang - hargaTiket;
            kembalianElement.textContent = 'Rp. ' + (kembalian >= 0 ? formatRupiah(kembalian) : '0');

            if (nominalUang < hargaTiket) {
                hargaTiketInput.style.borderColor = 'red';
                submitButton.disabled = true;
            } else {
                hargaTiketInput.style.borderColor = '';
                submitButton.disabled = false;
            }
        }

        function setNominal(value) {
            hargaTiketInput.value = formatRupiah(value);
            hitungKembalian();
        }

        hargaTiketInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            e.target.value = formatRupiah(value);
            hitungKembalian();
        });

        selectTiket.addEventListener('change', hitungKembalian);

        window.setNominal = setNominal;
    });
</script>

<script>
    $(document).ready(function() {
        $('#orderTiket').submit(function(e) {
            e.preventDefault();
            var submit_data = $('#submit_data');
            var loading = $('#loadingForm');

            // Disable tombol submit agar tidak bisa diklik berulang
            submit_data.prop('disabled', true);
            submit_data.hide();
            loading.show();
            // submit_data.style.display = 'none';
            // loading.style.display = 'block';

            $.ajax({
                type: "POST",
                url: "save.php",
                data: new FormData(this),
                contentType: false,
                processData: false,
                success: function(response) {
                    var data = JSON.parse(response);
                    $('#form-result').html(data.message); // Show server response

                    if (data.status === 'success') {
                        setTimeout(function() {
                            printTicket(data.ticket_content); // Print the ticket
                            loading.hide();
                            // loading.style.display = 'none';
                            // location.reload();
                        }, 1000); // Delay before reloading page
                    } else {
                        submit_data.prop('disabled', false);
                        submit_data.show();
                        loading.hide();
                        // loading.style.display = 'none';
                        // submit_data.style.display = 'block';
                    }
                },
                error: function(xhr, status, error) {
                    submit_data.prop('disabled', false);
                    submit_data.show();
                    loading.hide();
                    // loading.style.display = 'none';
                    // submit_data.style.display = 'block';
                    var toastElement = new bootstrap.Toast(document.getElementById('bottomright-Toast-Internal-Server-Error'));
                    toastElement.show();
                }
            });
        });



        function printTicket(ticketContent) {
            var printWindow = window.open('', '', 'height=800,width=800');

            // Membuat tampilan HTML untuk tiket
            printWindow.document.write('<html><head><title>Tiket Teropong #' + ticketContent.id_tiket + '</title>');

            // Gaya CSS
            printWindow.document.write('<style>');
            printWindow.document.write(`
        body {
            font-family: Arial, sans-serif; 
            text-align: center; 
            margin: 0; 
            background-color:rgb(255, 255, 255); 
            color: rgb(0, 0, 0);
        }
      
        .logo {
            width: 100px; 
            height: auto; 
            margin-bottom: 2px;
        }
        h1 {
            font-size: 15px; 
            margin-bottom: 10px; 
            color: rgb(0, 0, 0);
        }
        .ticket-id {
            font-size: 9px; 
        }
        .ticket-info {
            font-size: 10px; 
            margin-bottom: 5px;
        }
        .ticket-info span {
            font-weight: bold;
        }
        .divider {
            border-bottom: 2px dashed rgb(0, 0, 0);
            margin: 10px 0;
        }
        .qr-code {
            display: block; 
            margin: 0 auto 10px auto; 
            max-width: 100px; 
            height: auto;
        }
        footer {
            font-size: 10px; 
            margin-top: 8px; 
            color: rgb(0, 0, 0);
        }
        /* Gaya loader */
        .loader {
            border: 4px solid #f3f3f3; 
            border-top: 4px solid #3498db; 
            border-radius: 50%; 
            width: 40px; 
            height: 40px; 
            animation: spin 1s linear infinite; 
            margin: 20px auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .loading-container {
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            background-color: rgba(255, 255, 255, 0.8);
            position: fixed; 
            top: 0; 
            left: 0; 
            width: 100%; 
            z-index: 9999; 
        }
        .hidden {
            display: none !important;
        }
    `);
            printWindow.document.write('</style>');

            printWindow.document.write('</head><body>');

            // Tambahkan loader sebelum gambar dimuat
            printWindow.document.write('<div class="loading-container" id="loading"><div class="loader"></div></div>');

            printWindow.document.write('<img class="logo" src="assets/images/brand-logos/teropong.png" alt="Logo">');
            printWindow.document.write('<h1>' + ticketContent.judul + '</h1>');
            // printWindow.document.write('<p class="ticket-info"><span>Tanggal | Durasi</span><br> ' + ticketContent.tanggal_transaksi + ' | ' + ticketContent.durasi_tiket + 'Menit</p>');
            printWindow.document.write('<p class="ticket-info">' + ticketContent.tanggal_transaksi + ' | ' + ticketContent.durasi_tiket + ' Menit</p>');
            printWindow.document.write('<div class="divider"></div>');
            printWindow.document.write('<img class="qr-code" src="' + ticketContent.qr_code_url + '" alt="QR Code">');
            printWindow.document.write('<p class="ticket-id">' + ticketContent.id_tiket + '</p>');
            printWindow.document.write('<div class="divider"></div>');
            printWindow.document.write('<footer>' + ticketContent.footer + '</footer>');

            printWindow.document.write('</body></html>');

            printWindow.document.close(); // Tutup dokumen

            // Tunggu hingga gambar QR Code selesai dimuat
            var image = printWindow.document.querySelector('.qr-code');
            var loader = printWindow.document.querySelector('#loading');

            image.onload = function() {
                loader.classList.add('hidden'); // Sembunyikan loader
                printWindow.print();
                printWindow.close();
                location.reload();
            };

            // Jika gambar sudah selesai dimuat sebelumnya
            if (image.complete) {
                loader.classList.add('hidden'); // Sembunyikan loader
                printWindow.print();
                printWindow.close();
                location.reload();
            }
        }

    });
</script>