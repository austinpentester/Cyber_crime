<div class="row mt-3">
    <div class="col-md-12">
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="accused_name">Accused Name</label>
                        <input type="text" class="form-control" id="accused_name" name="accused_name" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="arrested_Date">Accused Arrested
                            Date</label>
                        <input type="date" class="form-control" id="arrested_Date" name="arrested_Date" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="address">Accused Arrested
                            Address</label>
                        <textarea class="form-control" name="address" id="address" required></textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="arrested_place">Accused Arrested
                            Place</label>
                        <input type="text" class="form-control" id="arrested_place" name="arrested_place">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="passport">Accused Passport</label>
                        <input type="text" class="form-control" id="passport" name="passport">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="image">Accused Image</label>
                        <input class="form-control" type="file" id="image" name="image" accept="image/*">
                    </div>
                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">Add</button>
                </div>
            </div>
        </form>
    </div>
    <div class="col-md-12">

        <table class="table table-bordered mt-3" id="accused-table-crime-section" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>Accused Name</th>
                    <th>Arrested Date</th>
                    <th>Arrested Address</th>
                    <th>Arrested Place</th>
                    <th>Accused Passport</th>
                    <th>File</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($accuesed as $ac) {
                ?>
                    <tr>
                        <td><?php echo $ac["accused_name"] ?></td>
                        <td><?php echo $ac["arrested_Date"] ?></td>
                        <td><?php echo $ac["address"] ?></td>
                        <td><?php echo $ac["arrested_place"] ?></td>
                        <td><?php echo $ac["passport"] ?></td>
                        <td><img class="myImg" src="<?php echo $ac["image"] ?>" alt="<?php echo $ac["accused_name"] ?>"
                                style="width: 100px;height:100px"></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="accused_delete" value="<?= $ac['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>