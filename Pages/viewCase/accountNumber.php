 <div class="row mt-3">
     <div class="col-md-12">
         <form method="POST" action="">
             <div class="mb-3">
                 <label for="exampleInputEmail1" class="form-label">Account
                     Number <span style="color: red;">*</span></label>
                 <input type="number" class="form-control" name="Account_number" id="accnumber" required>

             </div>
             <div class="mb-3">
                 <label for="exampleInputEmail1" class="form-label">Account Holder Name</label>
                 <input type="text" class="form-control" name="account_holder" aria-describedby="emailHelp">
             </div>
             <div class="mb-3">
                 <label for="exampleInputEmail1" class="form-label">Bank
                     Name</label>
                 <input type="text" class="form-control" name="bank_name" id="exampleInputEmail1"
                     aria-describedby="emailHelp">

             </div>
             <div class="mb-3">
                 <label for="exampleInputEmail1" class="form-label">IFSC
                     Code</label>
                 <input type="text" class="form-control" name="ifsc_code" id="exampleInputEmail1"
                     aria-describedby="emailHelp">

             </div>
             <div class="mb-3">
                 <label for="exampleInputEmail1" class="form-label">Branch
                     Name</label>
                 <input type="text" class="form-control" name="branch_Name" id="exampleInputEmail1"
                     aria-describedby="emailHelp">

             </div>

             <button type="submit" name="Submitacc" class="btn btn-primary">Add</button>
         </form>
     </div>
 </div>
 <div class="col-md-12 mt-5">

     <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
         <thead>
             <tr>
                 <th>Account Number</th>
                 <th>Account Holder Name</th>
                 <th>Bank Name</th>
                 <th>IFSC Code</th>
                 <th>Branch Name</th>
                 <th>Action</th>
             </tr>
         </thead>
         <tbody>
             <?php ?>
             <tr>
                 <td><?php echo $row["Account_number"] ?></td>
                 <td><?php echo $row["account_holder"] ?></td>
                 <td><?php echo $row["bank_name"] ?></td>
                 <td><?php echo $row["ifsc_code"] ?></td>
                 <td><?php echo $row["branch_Name"] ?></td>
                 <td>
                     <form method="post">
                         <input type="hidden" name="delete_id" value="<?php echo $id; ?>">
                         <input type="hidden" name="acc" value="delete">
                         <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                     </form>


                 </td>
             </tr>
             <?php
                    }
                } ?>
         </tbody>
     </table>


 </div>