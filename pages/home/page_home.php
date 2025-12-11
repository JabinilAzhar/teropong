<!-- Start::page-header -->

<div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
    <div>
        <h2 class="main-content-title fs-24 mb-1">Sistem Penyewaan Teropong</h2>
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
        </ol>
    </div>

</div>

<!-- End::page-header -->

<!-- Start::row-1 -->
<div class="row row-sm">
    <!-- Start::row -->
    <div class="col-sm-12 col-lg-12 col-xl-12">
        <div class="card custom-card overflow-hidden">
            <div class="card-header border-bottom-0">
                <div>
                    <label class="card-title">Welcome</label>
                    <span class="d-block fs-12 mb-0 text-muted">
                        Selamat Datang <?= $nama_user ?></span>
                </div>
            </div>
            <div class="card-body">
                <div id="project"></div>
            </div>
        </div>
    </div><!-- col end -->

    <?php
    $sql1 = "SELECT COUNT(*) AS total_transaksi_hari_ini FROM tb_transaksi WHERE created_at_date = CURDATE()";
    $result1 = $conn->query($sql1);
    $row1 = $result1->fetch_assoc();
    $total_transaksi_hari_ini = $row1['total_transaksi_hari_ini'];

    // 2. Jumlah transaksi bulan ini
    $sql2 = "SELECT COUNT(*) AS total_transaksi_bulan_ini FROM tb_transaksi WHERE DATE_FORMAT(created_at_date, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')";
    $result2 = $conn->query($sql2);
    $row2 = $result2->fetch_assoc();
    $total_transaksi_bulan_ini = $row2['total_transaksi_bulan_ini'];

    // 3. Total nominal transaksi hari ini
    $sql3 = "SELECT SUM(nominal_transaksi) AS total_nominal_hari_ini FROM tb_transaksi WHERE created_at_date = CURDATE()";
    $result3 = $conn->query($sql3);
    $row3 = $result3->fetch_assoc();
    $total_nominal_hari_ini = $row3['total_nominal_hari_ini'] ?? 0;
    $formatted_nominal_hari_ini = number_format($total_nominal_hari_ini, 0, ',', ',');


    // 4. Total nominal transaksi bulan ini
    $sql4 = "SELECT SUM(nominal_transaksi) AS total_nominal_bulan_ini FROM tb_transaksi WHERE DATE_FORMAT(created_at_date, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')";
    $result4 = $conn->query($sql4);
    $row4 = $result4->fetch_assoc();
    $total_nominal_bulan_ini = $row4['total_nominal_bulan_ini'] ?? 0;
    $formatted_nominal_bulan_ini = number_format($total_nominal_bulan_ini, 0, ',', ',');

    ?>
    <div class="col-sm-12 col-md-6 col-lg-6 col-xl-4">
        <div class="card custom-card">
            <div class="card-body">

                <div class="card-order ">
                    <label class="main-content-label mb-3 pt-1">Total Transaksi Hari ini</label>
                    <h2 class="text-end card-item-icon card-icon">
                        <i class="fas fa-user float-start text-primary"></i>
                        <span class="fw-bold"><?= $total_transaksi_hari_ini ?></span>
                    </h2>
                    <p class="mb-0 mt-4 text-muted">PENGHASILAN<span class="float-end">Rp. <?= $formatted_nominal_hari_ini ?></span></p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-12 col-md-6 col-lg-6 col-xl-4">
        <div class="card custom-card">
            <div class="card-body">
                <div class="card-order ">
                    <label class="main-content-label mb-3 pt-1">Total Transaksi Bulan ini</label>
                    <h2 class="text-end card-item-icon card-icon">
                        <i class="fas fa-user float-start text-primary"></i>
                        <span class="fw-bold"><?= $total_transaksi_bulan_ini ?></span>
                    </h2>
                    <p class="mb-0 mt-4 text-muted">PENGHASILAN<span class="float-end">Rp. <?= $formatted_nominal_bulan_ini ?></span></p>

                </div>
            </div>
        </div>
    </div>

</div>
<!-- End::row-1 -->