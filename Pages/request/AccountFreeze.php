<div class="row m-3">
    <div class="col-md-12">
        <table class="table table-bordered dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Payee Bank Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $id = 1;
                foreach ($bankRequests as $bankRequest) { ?>
                    <tr>
                        <td><?= $id ?></td>
                        <td><?= $bankRequest['bank_name'] ?></td>
                        <td><a target="_blank"
                                href="./Pages/Export/BankRequestExport.php?record_id=<?= $recordId ?>&bank_id=<?= $bankRequest['bank_id'] ?>"
                                class="btn btn-dark">Print</a></td>
                    </tr>
                <?php
                    $id++;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>