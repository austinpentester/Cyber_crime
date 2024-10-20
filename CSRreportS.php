<?php

include 'conn/conn.php';
include_once 'fun.php';
// Verifying session

// Fetch FIR records from the database

?>
<?php include 'include/head.php';?>


<body id="page-top">
    <div id="wrapper">
        <?php include 'include/sidebar.php';?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include 'include/topbar.php';?>
                <div class="container-fluid">
                    <h4 class="pb-5">CSR Report</h4>

                    <div class="container bg-light">
                       <div class="content-head" style="display:flex; align-items:center; justify-content:space-between;">
                        <div class="btn-container">
                            <button class="btn-sm btn-primary" style="border:none;" id="filter"><i class="fa-solid fa-arrow-up-wide-short"></i> Filters</button>
                            <button class="btn-sm btn-info" style="border:none;" ><i class="fa-solid fa-file-export"></i> Export</button>
                        </div>
                        <div class="search-box d-flex">
                            <input type="search" class="search form-control" style="height:35px;width:250px; padding:4px 10px;">
                            <button class="btn-sm btn-success px-4" style="border:none;"><i class="fa-solid fa-magnifying-glass"></i></button>
                        </div>
                       </div>

                       <table class="table table-striped mt-4 table-light">
                            <tr>
                                <th>S.No</th>
                                <th>NCRP NO</th>
                                <th>Money Lost</th>
                                <th>Complaint Type</th>
                                <th>Date Of Occurance</th>
                                <th>DIR</th>
                                <th>Gist Of Case</th>
                                
                            </tr>
                            <tr>
                                <td>1</td>
                                <td>1234</td>
                                <td>Yes</td>
                                <td>Fianacial</td>
                                <td>12/02/2024</td>
                                <td>12/03/2024</td>
                                <td>Lorem ipsum dolor sit amet consectetur adipisicing elit. A mollitia quidem officia animi vero excepturi ea amet quo consectetur laborum.</td>
                                
                            </tr>
                       </table>
                    </div>

                </div>
            </div>
            <?php include 'include/footer.php';?>
        </div>
    </div>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <style>
        .filter-win{
            position:fixed;
            top: 0;
            left:0;
            height:100vh;
            width:100%;
            z-index:100;
            display:flex;
            align-items:center;
            justify-content:center;
            background:rgba(0,0,0,0.8);
            display:none;
        }

        .filter-win.active{
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .filter-container{
            height:auto;
            width:auto;
            padding:20px 40px;
        }

        .filter-container select{
            width:200px;
            height:35px;
            padding:5px 10px;
        }

        .btn-option{
            display:flex;
            align-items:center;
            justify-content:right;
        }

        .btn-option button{
            border:none;
        }
    </style>

    <div class="filter-win" id="filter-win">
    <div class="filter-container bg-light">
        <h4><i class="fa-solid fa-arrow-up-wide-short mr-1"></i>Filters</h4>
        <div class="row mt-4">
            <div class="col-4">
                <label for="" class="form-label">Action Taken</label>
                <br>
                <select name="" id="" class="form-select">
                    <option value="">option1</option>
                    <option value="">option1</option>
                    <option value="">option1</option>
                    <option value="">option1</option>
                </select>
            </div>

            <div class="col-4">
                <label for="" class="form-label">Age Form</label>
                <br>
                <input type="numbers" class="form-control">
            </div>

            <div class="col-4">
                <label for="" class="form-label">Age To</label>
                <br>
                <input type="numbers" class="form-control">
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-4">
                <label for="" class="form-label">Gender</label>
                <br>
                <select name="" id="" class="form-select">
                    <option value="">option1</option>
                    <option value="">option1</option>
                    <option value="">option1</option>
                    <option value="">option1</option>
                </select>
            </div>

            <div class="col-4">
                <label for="" class="form-label">Start Date</label>
                <br>
                <input type="date" name="" id="" class="form-date">
            </div>

            <div class="col-4">
                <label for="" class="form-label">End Date</label>
                <br>
                <input type="date" name="" id="" class="form-date">
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-4">
                <label for="" class="form-label">Complaint Type</label>
                <br>
                <select name="" id="" class="form-select">
                    <option value="">option1</option>
                    <option value="">option1</option>
                    <option value="">option1</option>
                    <option value="">option1</option>
                </select>
            </div>

            <div class="col-4">
                <label for="" class="form-label">Sub Catagory</label>
                <br>
                <select name="" id="" class="form-select">
                    <option value="">option1</option>
                    <option value="">option1</option>
                    <option value="">option1</option>
                    <option value="">option1</option>
                </select>
            </div>

          
        </div>

        <div class="btn-option mt-4">
            <button class="btn-sm btn-danger px-3 py-1 ml-2" id="cancel-filter">Cancel</button>
            <button class="btn-sm btn-primary px-3 py-1 ml-2">Apply</button>
        </div>
    </div>

    </div>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>

    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

    <!-- Buttons extension -->
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>

 <script src="js/custom_scripts/csrReports.js"></script>
<script>
    $("#filter").click(function(e){
        $("#filter-win").addClass('active')
    })
    $("#cancel-filter").click(function(e){
        $("#filter-win").removeClass('active')
    })
</script>
</body>

</html>