<div class="container-fluid">
    <?php
    if (isset($_SESSION['message'])) {
        echo '<div class="alert alert-success  text-center" role="alert">' . $_SESSION['message'] . '</div>';
        unset($_SESSION['message']);
    }
    ?>
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Add Social Media</h1>

    </div>

    <div class="row">
        <div class="col-md-6">
            <form method="post" action="">
                <div class="form-group">
                    <label for="station_limit">Social Media Application</label>
                    <input type="text" class="form-control" id="social_media" name="social_media" required>
                </div>
                <button type="submit" name="add" class="btn btn-dark">Add</button>
            </form>
        </div>
        <div class="col-md-6">
            <table class="table table-bordered" id="add-social-media-table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Division</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $id = 1; // S.NO
                    foreach ($applicaation as $division): ?>
                        <tr>
                            <td><?php echo $id; ?></td>
                            <td><?php echo $division['social_media']; ?></td>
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