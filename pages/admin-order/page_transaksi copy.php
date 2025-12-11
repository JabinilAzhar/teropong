    <!-- Page Header -->

    <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
        <div>
            <h2 class="main-content-title fs-24 mb-1">Transaksi</h2>
            <!-- <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Database</a></li>
                <li class="breadcrumb-item active" aria-current="page">Data Santri</li>
            </ol> -->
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
                            <div class="table-responsive">
                                <table class="table text-nowrap table-striped table-hover text-center table-fixed">

                                    <!-- <table class="table text-nowrap table-striped table-hover text-center"> -->
                                    <thead>
                                        <tr>
                                            <!-- <th scope="col" colspan="4">Aksi</th> -->
                                            <th scope="col">NO</th>
                                            <th scope="col">TIKET</th>
                                            <th scope="col">NOMINAL TRANSAKSI</th>
                                            <th scope="col">PETUGAS</th>
                                        </tr>

                                    </thead>
                                    <tbody id="tiketTableBody">
                                        <!-- Data siswa akan dimuat di sini -->
                                    </tbody>


                                </table>
                                <br>
                                <div class="d-flex justify-content-between align-items-center">
                                    <!-- <div> -->
                                    <!-- <label for="recordsPerPage">Records per page:</label> -->
                                    <select id="recordsPerPage" class="form-select d-inline-block w-auto">
                                        <option value="10">10</option>
                                        <option value="20">20</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                    <!-- </div> -->
                                    <nav aria-label="Page navigation">
                                        <ul class="pagination mb-0">
                                            <!-- Pagination links will be dynamically generated here -->
                                        </ul>
                                    </nav>
                                    <div id="recordCount">Showing 0 records</div>
                                </div>

                                <!-- <button type="button" class="btn btn-outline-primary me-2 btn-wave" id="middlecenterToastBtn">Middle Center</button> -->
                                <div class="toast-container position-fixed top-50 start-50 translate-middle">
                                    <div id="middlecenter-Toast" class="toast colored-toast bg-primary-transparent text-primary" role="alert" aria-live="assertive"
                                        aria-atomic="true">
                                        <div class="toast-header bg-primary text-fixed-white">
                                            <img class="bd-placeholder-img rounded me-2" src="assets/images/brand-logos/sak-jagat.ico" alt="...">
                                            <strong class="me-auto">Sistem Informasi Pondok Pesantren</strong>

                                        </div>
                                        <div class="toast-body">
                                            Loading...
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
    <!--End::row-1 -->





    <script>
        $(document).ready(function() {
            let currentPage = 1;
            let recordsPerPage = 10; // Default value

            // Function to load data with pagination
            function loadData(page = 1) {
                $('#middlecenter-Toast').toast('show');
                $.ajax({
                    url: 'fetch.php',
                    method: 'GET',
                    data: {
                        key: 'fetchTransaksi',

                        page: page, // Pass the current page
                        per_page: recordsPerPage // Pass the selected records per page
                    },
                    success: function(response) {
                        const data = JSON.parse(response);
                        $('#tiketTableBody').html(data.html);
                        $('#middlecenter-Toast').toast('hide');

                        setupPagination(data.totalRecords);
                        updateRecordCount(data.totalRecords);
                    },

                    error: function(xhr, status, error) {
                        // 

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
            }

            function setupPagination(totalRecords) {
                const totalPages = Math.ceil(totalRecords / recordsPerPage);
                let paginationHtml = '';

                // Tombol Previous
                paginationHtml += '<li class="page-item' + (currentPage === 1 ? ' disabled' : '') + '">';
                paginationHtml += '<a class="page-link" href="javascript:void(0);" aria-label="Previous" onclick="loadPage(' + (currentPage - 1) + ')">';
                paginationHtml += '<span aria-hidden="true"><i class="bi bi-caret-left"></i></span>';
                paginationHtml += '</a></li>';

                // Tentukan rentang halaman yang akan ditampilkan
                const maxPageLinks = 5;
                let startPage = Math.max(1, currentPage - Math.floor(maxPageLinks / 2));
                let endPage = Math.min(totalPages, startPage + maxPageLinks - 1);

                // Jika endPage mencapai total halaman, maka sesuaikan startPage
                if (endPage - startPage < maxPageLinks - 1) {
                    startPage = Math.max(1, endPage - maxPageLinks + 1);
                }

                // Tambahkan nomor halaman dalam rentang yang sudah ditentukan
                for (let i = startPage; i <= endPage; i++) {
                    paginationHtml += '<li class="page-item' + (i === currentPage ? ' active' : '') + '">';
                    paginationHtml += '<a class="page-link" href="javascript:void(0);" onclick="loadPage(' + i + ')">' + i + '</a>';
                    paginationHtml += '</li>';
                }

                // Tombol Next
                paginationHtml += '<li class="page-item' + (currentPage === totalPages ? ' disabled' : '') + '">';
                paginationHtml += '<a class="page-link" href="javascript:void(0);" aria-label="Next" onclick="loadPage(' + (currentPage + 1) + ')">';
                paginationHtml += '<span aria-hidden="true"><i class="bi bi-caret-right"></i></span>';
                paginationHtml += '</a></li>';

                $('.pagination').html(paginationHtml);
            }


            // Function to update record count
            function updateRecordCount(totalRecords) {
                $('#recordCount').text('Showing ' + totalRecords + ' records');
            }

            // Load the selected page
            window.loadPage = function(page) {
                if (page !== currentPage) {
                    currentPage = page;
                    loadData(page);
                }
            }

            // Update records per page on change
            $('#recordsPerPage').on('change', function() {
                recordsPerPage = $(this).val(); // Get the selected value
                currentPage = 1; // Reset to page 1 when records per page changes
                loadData();
            });

            // Initial load
            loadData();

            // Filter on input change
            $('#nispnSearch, #namaSearch, #jenisKelaminSearch, #tglMasukSearch, #kelompokSearch, #kelasSearch, #AlamatSearch, #daerahSearch, #tempatLahirSearch, #tanggalLahirSearch').on('change', function() {
                currentPage = 1;
                loadData();
            });


        });
    </script>