<div class="container-fluid">
    <?php
    if (isset($_SESSION['message'])) {
        echo '<div class="alert alert-success  text-center" role="alert">' . $_SESSION['message'] . '</div>';
        unset($_SESSION['message']);
    }
    ?>
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Add New Bank</h1>

    </div>

    <div class="row">
        <div class="col-md-6">
            <form method="post" action="">
                <div class="form-group">
                    <label for="bank-name">Bank Name</label>
                    <input type="text" class="form-control" id="bank-name" name="bank_name" required>
                </div>
                <button type="submit" name="add" class="btn btn-dark">Add</button>
            </form>
        </div>
        <div class="col-md-6">
            <table id="bank-name-table" class="table table-bordered">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Bank Name</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $id = 1; // S.NO
                    foreach ($bankNames as $bankName): ?>
                        <tr>
                            <td><?php echo $id; ?></td>
                            <td><?php echo $bankName['bank_name']; ?></td>
                            <td>
                                <form method="post" action="" style="display:inline;">
                                    <input type="hidden" name="id" value="<?php echo $bankName['id']; ?>">
                                    <button type="submit" name="delete_bank" class="btn btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php
                        $id++;
                    endforeach;
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>