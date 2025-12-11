    <!-- Page Header -->

    <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
        <div>
            <h2 class="main-content-title fs-24 mb-1">Transaksi</h2>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Main Menu</a></li>
                <li class="breadcrumb-item active" aria-current="page">Transaksi</li>
            </ol>
        </div>



    </div>

    <style>
        .tiket-container {
            text-align: center;
            padding: 10px;
        }

        .tiket-kotak {
            display: inline-block;
            width: 250px;
            /* Sesuaikan ukuran */
            background: #fff;
            border: 2px solid #333;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.2);
            font-family: Arial, sans-serif;
        }

        .tiket-header {
            font-size: 18px;
            font-weight: bold;
            background: #f8c102;
            padding: 8px;
            border-radius: 8px 8px 0 0;
        }

        .tiket-body {
            padding: 10px 0;
        }

        .tiket-body p {
            margin: 5px 0;
        }

        .tiket-footer {
            margin-top: 10px;
        }

        .tiket-footer button {
            background: #28a745;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
        }

        .tiket-footer button:hover {
            background: #218838;
        }
    </style>


    <!-- Page Header Close -->
    <!-- Start::row-1 -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <form class="row g-3" method="get" id="myForm" autocomplete="off">

                                <?php
                                $dateRange = $_GET['date'] ?? '-';
                                if (strpos($dateRange, ' to ') !== false) {
                                    $dates = explode(' to ', $dateRange);
                                    $startDate = $dates[0];
                                    $endDate = $dates[1];
                                } else {
                                    $startDate = $endDate = $dateRange;
                                }
                                ?>
                                <div class="col-sm-12">
                                    <label class="form-label">Filter Tanggal</label>
                                    <input type="text" name="date" id="daterange" class="form-control datepicker" value="<?= $dateRange ?>" required>
                                </div>
                                <div>
                                    <button type="submit" id="submit_data" class="btn btn-primary">Filter</button>
                                    <div id="loadingAkun" style="display: none;">
                                        <button class="btn btn-primary" type="button" disabled>
                                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                            Loading...
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6">
            <?php
            $sql1 = "SELECT COUNT(*) AS total_transaksi FROM tb_transaksi WHERE created_at_date BETWEEN '$startDate' AND '$endDate'";
            $result1 = $conn->query($sql1);
            $row1 = $result1->fetch_assoc();
            $total_transaksi = $row1['total_transaksi']; ?>
            <div class="card custom-card">
                <div class="card-body">
                    <div class="card-order ">
                        <label class="main-content-label mb-3 pt-1">Total Transaksi</label>
                        <h2 class="text-end card-item-icon card-icon">
                            <i class="fas fa-user float-start text-primary"></i>
                            <span class="fw-bold"><?= $total_transaksi ?></span>
                        </h2>
                        <p class="mb-0 mt-4 text-muted"><?= $dateRange ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6">
            <?php
            $sql3 = "SELECT SUM(nominal_transaksi) AS total_nominal FROM tb_transaksi WHERE created_at_date BETWEEN '$startDate' AND '$endDate'";
            $result3 = $conn->query($sql3);
            $row3 = $result3->fetch_assoc();
            $total_nominal = $row3['total_nominal'] ?? 0;
            $formatted_nominal = number_format($total_nominal, 0, ',', ',');
            ?>
            <div class="card custom-card">
                <div class="card-body">
                    <div class="card-order ">
                        <label class="main-content-label mb-3 pt-1">Total Penghasilan</label>
                        <h2 class="text-end card-item-icon card-icon">
                            <i class="fas fa-money-bill-wave float-start text-primary"></i>
                            <span class="fw-bold">Rp. <?= $formatted_nominal ?></span>
                        </h2>
                        <p class="mb-0 mt-4 text-muted"><?= $dateRange ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="card-title">
                        Laporan Transaksi Tanggal <?= $dateRange ?>
                    </div>
                    <form method="post" action="export/export-transaksi.php">
                        <input type="hidden" name="dateRange" value="<?= $dateRange ?>" required>
                        <button type="submit" class="btn btn-primary">EXPORT</button>
                    </form>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <div class="table-responsive">
                                <table id="datatable-basic" class="table text-nowrap table-striped table-hover table-fixed ">

                                    <!-- <table class="table text-nowrap table-striped table-hover text-center"> -->
                                    <thead>
                                        <tr class="text-center">
                                            <!-- <th scope="col" colspan="4">Aksi</th> -->
                                            <th scope="col">NO</th>
                                            <th scope="col">TIKET</th>
                                            <th scope="col">NOMINAL TRANSAKSI</th>
                                            <th scope="col">PETUGAS</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <?php

                                        $sql = "SELECT * FROM tb_transaksi ts 
                                        LEFT JOIN  tb_tiket tk ON ts.id_tiket = tk.id_tiket
                                        JOIN tb_accounts ac ON ts.id_user = ac.id_user
                                        WHERE ts.created_at_date BETWEEN '$startDate' AND '$endDate'
                                        ORDER BY ts.created_at_date DESC, ts.created_at_time DESC";

                                        $result = $conn->query($sql);
                                        $no = 1;
                                        if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                $formatted_nominal_transaksi = number_format($row['nominal_transaksi'], 0, ',', ',');

                                                echo "<td>" . $no++ . "</td>";
                                                echo "<td>{$row['id_tiket']}<br><span style='font-size:10px;'>{$row['durasi_tiket']} Menit<br>{$row['created_at_date']} {$row['created_at_time']}</span></td>";
                                                echo "<td>Rp. {$formatted_nominal_transaksi}</td>";
                                                echo "<td>{$row['nama_user']}</td>";
                                                echo "</tr>";
                                            }
                                        }
                                        ?> </tbody>


                                </table>
                                <br>


                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
    <!--End::row-1 -->
    <script>
        document.getElementById('myForm').addEventListener('submit', function(e) {
            e.preventDefault(); // Mencegah pengiriman form secara default

            const dateRange = document.getElementById('daterange').value;

            // Membuat URL sesuai format yang diinginkan
            const newUrl = `app?page=admin&data=transaksi&date=${encodeURIComponent(dateRange)}`;

            // Arahkan ke URL yang baru
            window.location.href = newUrl;
        });
    </script>