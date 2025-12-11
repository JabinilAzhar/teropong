<!-- Start::app-sidebar -->
<aside class="app-sidebar sticky" id="sidebar">

    <!-- Start::main-sidebar-header -->
    <div class="main-sidebar-header">
        <a href="index.php" class="header-logo">
            <img src="assets/images/brand-logos/tp-desktop-white.png" class="desktop-white" alt="logo">
            <img src="assets/images/brand-logos/tp-toggle-white.png" class="toggle-white" alt="logo">
            <img src="assets/images/brand-logos/tp-desktop-logo.png" class="desktop-logo" alt="logo">
            <img src="assets/images/brand-logos/tp-toggle-dark.png" class="toggle-dark" alt="logo">
            <img src="assets/images/brand-logos/tp-toggle-logo.png" class="toggle-logo" alt="logo">
            <img src="assets/images/brand-logos/tp-desktop-dark.png" class="desktop-dark" alt="logo">
        </a>
    </div>
    <!-- End::main-sidebar-header -->

    <!-- Start::main-sidebar -->
    <div class="main-sidebar" id="sidebar-scroll">

        <!-- Start::nav -->
        <nav class="main-menu-container nav nav-pills flex-column sub-open">
            <div class="slide-left" id="slide-left">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24"
                    viewBox="0 0 24 24">
                    <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
                </svg>
            </div>
            <ul class="main-menu">
                <!-- Start::slide__category -->
                <li class="slide__category"><span class="category-name">Home</span></li>
                <!-- End::slide__category -->
                <?php $current_page = isset($_GET['data']) ? $_GET['data'] : ''; ?>
                <!-- Start::slide -->

                <li class="slide <?php echo $current_page == 'dashboard' ? 'active' : ''; ?>">
                    <a href="app?data=dashboard" class="side-menu__item <?php echo $current_page == 'dashboard' ? 'active' : ''; ?>">
                        <span class="shape1"></span>
                        <span class="shape2"></span>
                        <i class="ti-home side-menu__icon"></i>
                        <span class="side-menu__label">Dashboard</span>
                    </a>
                </li>
                <!-- Start::slide -->



                <li class="slide__category"><span class="category-name">Main Menu</span></li>
                <?php if (in_array($role, ['admin'])): ?>


                    <!-- Start::slide -->
                    <li class="slide <?php echo ($current_page == 'tiket-baru' || $current_page == 'tiket-edit') ? 'active' : ''; ?>">
                        <a href="app?page=admin&data=tiket-baru" class="side-menu__item <?php echo ($current_page == 'tiket-baru' || $current_page == 'tiket-edit') ? 'active' : ''; ?>">
                            <span class="shape1"></span>
                            <span class="shape2"></span>
                            <i class="fas fa-ticket-alt side-menu__icon"></i> <!-- Ikon tiket -->
                            <span class="side-menu__label">Setting Harga Tiket</span>
                        </a>
                    </li>
                    <!-- End::slide -->

                    <!-- Start::slide -->
                    <li class="slide <?php echo ($current_page == 'user' || $current_page == 'user-edit') ? 'active' : ''; ?>">
                        <a href="app?page=admin&data=user" class="side-menu__item <?php echo ($current_page == 'user' || $current_page == 'user-edit') ? 'active' : ''; ?>">
                            <span class="shape1"></span>
                            <span class="shape2"></span>
                            <i class="fas fa-user-cog side-menu__icon"></i> <!-- Ikon pengaturan user -->
                            <span class="side-menu__label">Setting User</span>
                        </a>
                    </li>
                    <!-- End::slide -->
                <?php endif; ?>



                <!-- Start::slide -->

                <li class="slide <?php echo $current_page == 'order-tiket' ? 'active' : ''; ?>">
                    <a href="app?page=admin&data=order-tiket" class="side-menu__item <?php echo $current_page == 'order-tiket' ? 'active' : ''; ?>">
                        <span class="shape1"></span>
                        <span class="shape2"></span>
                        <i class="fas fa-shopping-cart side-menu__icon"></i> <!-- Ikon order -->
                        <span class="side-menu__label">Order Tiket</span>
                    </a>
                </li>
                <!-- End::slide -->


                <!-- Start::slide -->

                <li class="slide <?php echo $current_page == 'status-tiket' ? 'active' : ''; ?>">
                    <a href="app?page=admin&data=status-tiket" class="side-menu__item <?php echo $current_page == 'status-tiket' ? 'active' : ''; ?>">
                        <span class="shape1"></span>
                        <span class="shape2"></span>
                        <i class="fas fa-clipboard-list side-menu__icon"></i> <!-- Ikon status tiket -->
                        <span class="side-menu__label">Status Tiket</span>
                    </a>
                </li>
                <!-- End::slide -->


                <!-- Start::slide -->

                <li class="slide <?php echo $current_page == 'transaksi' ? 'active' : ''; ?>">
                    <a href="app?page=admin&data=transaksi" class="side-menu__item <?php echo $current_page == 'transaksi' ? 'active' : ''; ?>">
                        <span class="shape1"></span>
                        <span class="shape2"></span>
                        <i class="fas fa-cash-register side-menu__icon"></i> <!-- Ikon transaksi -->
                        <span class="side-menu__label">Transaksi</span>
                    </a>
                </li>
                <!-- End::slide -->




            </ul>
            <div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191"
                    width="24" height="24" viewBox="0 0 24 24">
                    <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path>
                </svg></div>
        </nav>
        <!-- End::nav -->

    </div>
    <!-- End::main-sidebar -->

</aside>
<!-- End::app-sidebar -->