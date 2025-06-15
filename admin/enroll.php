<?php
require_once("database.php");
include("header.php");
include("sidebar.php");

$query="SELECT * FROM `en_rolluser`";
$post=db::getRecords($query);
?>
<html>

<head>
    <style>
    .dtHorizontalExampleWrapper {
        overflow-x: auto;
    }

    .btns {
        padding: 7px 15px;
        color: white;
    }

    .btna {
        padding: 7px 15px;
        color: white;
    }

    p {
        padding-top: 19px;

    }

    td {
        white-space: nowrap;
    }

    table.dataTable thead .sorting:after,
    table.dataTable thead .sorting:before,
    table.dataTable thead .sorting_asc:after,
    table.dataTable thead .sorting_asc:before,
    table.dataTable thead .sorting_asc_disabled:after,
    table.dataTable thead .sorting_asc_disabled:before,
    table.dataTable thead .sorting_desc:after,
    table.dataTable thead .sorting_desc:before,
    table.dataTable thead .sorting_desc_disabled:after,
    table.dataTable thead .sorting_desc_disabled:before {
        bottom: .5em;
    }

    .text {
        color: white;
    }

    .btn-success {
        /* background-color: #4caf50 !important; */
    }
    </style>

    <!-- Include DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">

</head>

</html>

<!-- Main content -->
<div class="content-wrapper">
    <!-- Page header -->
    <div class="page-header page-header-light">
        <div class="page-header-content header-elements-md-inline">
            <div class="page-title d-flex">
                <a href="index.php" class="breadcrumb-item"><i class="icon-home2 mr-2"></i>Admin Panel</a>
                <span class="breadcrumb-item active">Orders</span>
            </div>
            <div class="header-elements d-none">

            </div>
        </div>
    </div>
    <!-- /page header -->

    <!-- Content area -->
    <div class="content">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row p-3">
                            <div class="col-md-6">
                                <h2>Orders</h2>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6" class="dataTables_length" id="dtHorizontalExample_length">
                                <label><span>Show:</span>
                                    <select name="dtHorizontalExample_length" aria-controls="dtHorizontalExample"
                                        class="">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select></label>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-12">
                                <div class="dtHorizontalExampleWrapper">
                                    <table id="dtHorizontalExample" class="table table-bordered table-responsive-sm">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Person_need</th>
                                                <th>Post_name</th>
                                                <th>Date</th>
                                                <th>Time</th>
                                                <th>Maicrophone</th>
                                                <th>Future</th>
                                                <th>Paltform</th>
                                                <th>Message</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if($post){
                                                $num=0;
                                                foreach($post as $post){
                                                   $gameid= $post['post_id'];
                                                    $query="SELECT * FROM `game_post` WHERE id='$gameid'";
                                                        $gamepost=db::getRecord($query);
                                                    ?>
                                            <tr>
                                                <td><?php echo $num++; ?></td>
                                                <td><?php echo $post['name']; ?></td>
                                                <td><?php echo $gamepost['person_need']; ?></td>
                                                <td><?php echo $gamepost['post_name']; ?></td>
                                                <td><?php echo $gamepost['date']; ?></td>
                                                <td><?php echo $gamepost['time']; ?></td>
                                                <td><?php echo $post['maicrophone']; ?></td>
                                                <td><?php echo $post['future']; ?></td>
                                                <td><?php echo $post['paltform']; ?></td>
                                                <td><?php echo $post['con_message']; ?></td>
                                            </tr>
                                            <?php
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
    </div>
    <!-- Include DataTables JS -->
    <!-- Include DataTables JS -->
    <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#dtHorizontalExample').DataTable({
            "scrollX": true
        });
    });
    </script>