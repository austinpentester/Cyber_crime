   <!-- this is social media links code -->
   <!-- this is social media links code -->
   <div class="row mt-3">
       <div class="col-md-4">
           <form method="POST" action="">
               <div class="mb-3">
                   <label for="app" class="form-label">Application <span style="color: red;">*</span></label>
                   <select class="form-select form-control" name="app" id="app" aria-label="Default select example"
                       required>
                       <option selected disabled>Select Application</option>
                       <?php
                        $socialapps = selectAll('add_application');
                        foreach ($socialapps as $socialapp) {
                        ?>
                           <option value="<?php echo $socialapp['social_media']; ?>">
                               <?php echo $socialapp['social_media']; ?></option>
                       <?php
                        } ?>
                   </select>
               </div>
               <div class="mb-3">
                   <label for="socialMedia" class="form-label">Social Media
                       (Link, ID, Etc)<span style="color: red;">*</span></label>
                   <input type="text" class="form-control" name="social_media" id="socialMedia"
                       aria-describedby="socialMediaHelp" required>
               </div>

               <div class="mb-3">
                   <label for="socialMedia" class="form-label">Profile
                       Name</label>
                   <input type="text" class="form-control" name="profile" id="socialMedia"
                       aria-describedby="socialMediaHelp">
               </div>
               <button type="submit" name="SubmitSocialMedia" class="btn btn-primary">Add</button>
           </form>
       </div>
       <div class="col-md-8">
           <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
               <thead>
                   <tr>
                       <th>Social Media</th>
                       <th>Profile Name</th>
                       <th>App</th>
                       <th>Action</th>
                   </tr>
               </thead>
               <tbody>
                   <?php

                    ?>
                   <tr>

                       <td><?php echo htmlspecialchars($row["social_media"]); ?>
                       </td>
                       <td><?php echo htmlspecialchars($row["profile"]); ?>
                       </td>
                       <td><?php echo htmlspecialchars($row["app"]); ?></td>
                       <td>
                           <form method="post">
                               <input type="hidden" name="delete_id" value="<?php echo $id; ?>">
                               <input type="hidden" name="social_media_action" value="delete">
                               <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                           </form>
                       </td>
                   </tr>
               </tbody>
           </table>
       </div>
   </div>