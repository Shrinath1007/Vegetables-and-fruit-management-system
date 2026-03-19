
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>FARMICO</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
    <!-- Custom Stylesheet -->
    <link href="../static/admin/plugins/tables/css/datatable/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link href="../static/admin/css/style.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js"
        crossorigin="anonymous"></script>

    <style type="text/css">
        .table th,
        .table td {
            border: 1px solid white !important;
        }

        .dataTables_length, .dataTables_filter {
            display: none;
        }
    </style>

</head>

<body>

    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
        <div class="loader">
            <svg class="circular" viewBox="25 25 50 50">
                <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="3" stroke-miterlimit="10" />
            </svg>
        </div>
    </div>
    <!--*******************
        Preloader end
    ********************-->

    
    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!--**********************************
            Nav header start
        ***********************************-->
        <div class="nav-header">
            <div class="brand-logo">
                <a href="#">
                    <b class="logo-abbr"><img src="images/logo.png" alt=""> </b>
                    <span class="logo-compact"><img src="./images/logo-compact.png" alt=""></span>
                    <span class="brand-title" style="color: white;">
                        <!-- <img src="images/logo-text.png" alt=""> -->
                        FARMICO
                    </span>
                </a>
            </div>
        </div>
        <!--**********************************
            Nav header end
        ***********************************-->

        <!--**********************************
            Header start
        ***********************************-->
        <div class="header">    
            <div class="header-content clearfix">
                
                <div class="nav-control">
                    <div class="hamburger">
                        <span class="toggle-icon"><i class="icon-menu"></i></span>
                    </div>
                </div>
                <div class="header-right">
                    <ul class="clearfix">
                        
                        <li class="icons dropdown">
                            <div class="user-img c-pointer position-relative"   data-toggle="dropdown">
                                <span class="activity active"></span>
                                <img src="../static/admin/images/user/icon.jpg" height="40" width="40" alt="">
                            </div>
                            <div class="drop-down dropdown-profile   dropdown-menu">
                                <div class="dropdown-content-body">
                                    <ul>
                                        <li><a href="index.php"><i class="icon-key"></i> <span>Logout</span></a></li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->

        <!--**********************************
            Sidebar start
        ***********************************-->
        <div class="nk-sidebar">           
            <div class="nk-nav-scroll">
                <ul class="metismenu" id="menu">

                    <li>
                        <a href="admin_master.php" aria-expanded="false">
                            <i class="icon-badge menu-icon"></i><span class="nav-text">Admin</span>
                        </a>
                    </li>

                    <li>
                        <a href="farmer_details.php" aria-expanded="false">
                            <i class="icon-badge menu-icon"></i><span class="nav-text">Farmer Details</span>
                        </a>
                    </li>

                    <li>
                        <a href="product.php" aria-expanded="false">
                            <i class="icon-badge menu-icon"></i><span class="nav-text">Products</span>
                        </a>
                    </li>

                    <li>
                        <a href="order.php" aria-expanded="false">
                            <i class="icon-badge menu-icon"></i><span class="nav-text">Orders</span>
                        </a>
                    </li>

                    <li>
                        <a href="admin_contact.php" aria-expanded="false">
                            <i class="icon-badge menu-icon"></i><span class="nav-text">Contact</span>
                        </a>
                    </li>
                    
                </ul>
            </div>
        </div>
        <!--**********************************
            Sidebar end
        ***********************************-->

        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">

            <div class="row page-titles mx-0">
                <div class="col">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li>
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">Admin</a></li>
                    </ol>
                </div>
            </div>
            <!-- row -->

            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                <!-- <div class="col-12 mb-4">
                                    <button type="button" class="btn mb-1 btn-primary" data-toggle="modal"
                                        data-target="#add_modal" id="add_user">
                                    Add Tablet
                                    </button>
                                </div> -->
                                <div class="table-responsive-sm">
                                    <table id="tableData" class="table table-striped table-bordered zero-configuration">
                                        <thead>
                                            <tr>
                                                <th>sl no</th>
                                                <th>Name</th>
                                                <th>Image</th>
                                                <th>MRP</th>
                                                <th>QTY</th>
                                                <th>Description</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td>Processing Wait...</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- #/ container -->
        </div>
        <!--**********************************
            Content body end
        ***********************************-->

        <div id="snackbar-success">success</div>
        <div id="snackbar-error">error</div>
        
        <!--**********************************
            Footer start
        ***********************************-->
        <div class="footer">
            <div class="copyright">
                <p>Copyright &copy; Designed & Developed by <a href="#">Company</a> 2021</p>
            </div>
        </div>
        <!--**********************************
            Footer end
        ***********************************-->
    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->

    <!--**********************************
        Scripts
    ***********************************-->
    <script src="../static/admin/plugins/common/common.min.js"></script>
    <script src="../static/admin/js/custom.min.js"></script>
    <script src="../static/admin/js/settings.js"></script>
    <script src="../static/admin/js/gleek.js"></script>
    <script src="../static/admin/js/styleSwitcher.js"></script>

    <script src="../static/admin/plugins/tables/js/jquery.dataTables.min.js"></script>
    <script src="../static/admin/plugins/tables/js/datatable/dataTables.bootstrap4.min.js"></script>
    <script src="../static/admin/plugins/tables/js/datatable-init/datatable-basic.min.js"></script>
    <script src="../static/admin/js/jsCrops.js"></script>

</body>

</html>