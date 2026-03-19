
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

                                <div class="col-12 mb-4">
                                    
                                </div>
                                <div class="table-responsive-sm">
                                    <table id="tableData" class="table table-striped table-bordered zero-configuration">
                                        <thead>
                                            <tr>
                                                <th>sl no</th>
                                                <th>Product Name</th>
                                                <th>QTY</th>
                                                <th>Price</th>
                                                <th>Total Amount</th>
                                                <th>Ordered By</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td>No Records Found ...</td>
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

        <!-- ADD WORK -->

        <div class="modal fade" id="add_modal">
            <div class="modal-dialog" style="width: 50%;">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h4 class="modal-title">Add</h4>
                        <button type="button" class="close" data-dismiss="modal">
                            &times;
                        </button>
                    </div>

                    <!-- Modal body -->
                    <div class="modal-body">
                        <form action="#" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tablet OR Syrup OR Capsule OR Other Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="txtName" name="txtName">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label> Image <span
                                                class="text-danger">*</span></label>
                                        <input type="file" class="form-control" id="txtImage" onchange="encodeImageFileAsURL(this)">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label> Expiry Date<span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="txtExpiry">
                                    </div>
                                </div>

                                

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>  MRP<span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="txtMRP">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>  QTY<span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="txtQTY">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>  Content<span
                                                class="text-danger">*</span></label>
                                        <textarea type="text" class="form-control" id="txtContent"></textarea>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>  Description<span
                                                class="text-danger">*</span></label>
                                        <textarea type="text" class="form-control" id="txtDescription"></textarea>
                                    </div>
                                </div>
                                
                                
                                <div class="col-12 text-center mt-3">
                                    <button type="button" class="btn btn-success" id="btn_add">
                                        <span class="spinner-border spinner-border-sm"></span> Save
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- ADD WORK -->

        <!-- EDIT WORK  -->

        <!-- The Modal -->
        <div class="modal fade" id="edit_modal">
            <div class="modal-dialog" style="width: 50%;">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h4 class="modal-title">Update</h4>
                        <button type="button" class="close" data-dismiss="modal">
                            &times;
                        </button>
                    </div>

                    <!-- Modal body -->
                    <div class="modal-body">
                        <form action="#">
                            <input type="hidden" id="edit_id">
                            <div class="row">
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tablet OR Syrup OR Capsule OR Other Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="txtName1" name="txtName">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label> Image </label>
                                        <input type="file" class="form-control" id="txtImage1" onchange="encodeImageFileAsURL1(this)">
                                        <input type="hidden" id="txtImageURL1">
                                    </div>
                                </div>

                                <div class="col-md-12" style="text-align: center;">
                                    <div class="form-group">
                                        <label> Image </label>
                                        <img src="" id="imgURL1">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label> Expiry Date<span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="txtExpiry1">
                                    </div>
                                </div>

                                

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>  MRP<span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="txtMRP1">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>  QTY<span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="txtQTY1">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>  Content<span
                                                class="text-danger">*</span></label>
                                        <textarea type="text" class="form-control" id="txtContent1"></textarea>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>  Description<span
                                                class="text-danger">*</span></label>
                                        <textarea type="text" class="form-control" id="txtDescription1"></textarea>
                                    </div>
                                </div>

                                <div class="col-12 text-center mt-3">
                                    <button type="button" class="btn btn-success" id="btn_update">
                                        <span class="spinner-border spinner-border-sm"></span> Update
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- EDIT WORK -->


        <!-- Delete Field -->

        <!-- The Modal -->
        <div class="modal fade" id="delete_modal">
            <div class="modal-dialog" style="width: 50%;">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">
                            &times;
                        </button>
                    </div>

                    <!-- Modal body -->
                    <div class="modal-body">
                        <p class="text-center">
                            Are you sure you want to delete?
                        </p>
                        <input type="hidden" id="delete_id">
                        <div class="row">
                            <div class="col-6 text-right">
                                <button type="button" class="btn btn-success" id="btn_delete">Yes</button>
                            </div>
                            <div class="col-6 text-left">
                                <button type="button" class="btn btn-danger" data-dismiss="modal">
                                    No
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        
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
    <script src="../static/admin/js/jsOrder.js"></script>

</body>

</html>