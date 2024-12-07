<div class="container-fluid">
    <?php
    if (isset($_SESSION['message'])) {
        echo '<div class="alert alert-success  text-center" role="alert">' . $_SESSION['message'] . '</div>';
        unset($_SESSION['message']);
    }
    ?>
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Add sub category</h1>

    </div>

    <div class="row">
        <div class="col-md-6">
            <form method="post" action="">
                <div class="form-group">
                    <label for="complint_type">Complaint Type <span style="color: red;">*</span></label>
                    <select class="form-control" id="complint_type" name="complint_type" required>
                        <option value="Financial">Financial</option>
                        <option value="Non Financial">Non Financial</option>
                        <option value="Social Media">Social Media</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="station_limit">Sub category <span style="color: red;">*</span></label>
                    <input type="text" class="form-control" id="sub_Category" name="sub_Category" required>
                </div>
                <button type="submit" name="add" class="btn btn-dark">Add</button>
            </form>
        </div>
        <div class="col-md-6">
            <table id="sub-category-table" class="table table-bordered">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Complaint Type</th>
                        <th scope="col">Sub category</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $id = 1;
                    foreach ($sub_divisions as $division): ?>
                        <tr>
                            <td><?php echo $id; ?></td>
                            <td><?php echo $division['complint_type']; ?></td>
                            <td><?php echo $division['sub_Category']; ?></td>
                            <td>
                                <form method="post" action="" style="display:inline;">
                                    <input type="hidden" name="id" value="<?php echo $division['id']; ?>">
                                    <button type="submit" name="delete" class="btn btn-outline-danger">Delete</button>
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