<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Mobile Number</h6>
    </div>
    <div class="card-body">
        <table class="table table-bordered" id="dataTable3" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>S.NO</th>
                    <th>Matching Cases</th>
                    <th>Social Accounts</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sno = 1;
                foreach ($socialMedia as $key => $social) {
                ?>
                    <tr>
                        <td><?= $sno++ ?></td>
                        <td><?= $key ?></td>
                        <td>
                            <?php
                            foreach ($social as $id) {
                                echo '<a target="_blank" href="./Pages/Export/view.php?recordId=' . $id . '">' . $id . '</a> ';
                            }
                            ?>
                        </td>
                    </tr>
                <?php
                }
                ?>

            </tbody>
        </table>


    </div>
</div>