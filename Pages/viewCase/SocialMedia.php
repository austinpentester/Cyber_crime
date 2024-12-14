   <div class="row mt-3">
       <div class="col-md-4">
           <form method="POST" action="">
               <input type="hidden" name="key_type" value="social_media">
               <input type="hidden" name="slug" value="social_media">
               <div class="mb-3">
                   <label for="app" class="form-label">Application <span style="color: red;">*</span></label>
                   <select class="form-select form-control" name="add_application_id" id="app"
                       aria-label="Default select example" required>
                       <option selected disabled>Select Application</option>
                       <?php
                        foreach ($socialapps as $socialapp) {
                        ?>
                           <option value="<?php echo $socialapp['id']; ?>">
                               <?php echo $socialapp['social_media']; ?></option>
                       <?php
                        } ?>
                   </select>
               </div>
               <div class="mb-3">
                   <label for="socialMedia" class="form-label">Social Media
                       (Link, ID, Etc)<span style="color: red;">*</span></label>
                   <input type="text" class="form-control" name="link" id="socialMedia"
                       aria-describedby="socialMediaHelp" required>
               </div>

               <div class="mb-3">
                   <label for="socialMedia" class="form-label">Profile
                       Name</label>
                   <input type="text" class="form-control" name="profile_name" id="socialMedia"
                       aria-describedby="socialMediaHelp">
               </div>
               <button type="submit" name="key_info" class="btn btn-primary">Add</button>
           </form>
       </div>
       <div class="col-md-8">
           <table class="table table-bordered" id="socialMedia-table-crime-section" width="100%" cellspacing="0">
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
                    foreach ($socialMedia as $sm) {
                    ?>
                       <tr>
                           <td><?php echo $sm["link"]; ?>
                           </td>
                           <td><?php echo $sm["profile_name"]; ?>
                           </td>
                           <td><?php echo idTOValue($conn, 'social_media', 'add_application', 'id', $sm["add_application_id"]); ?>
                           </td>
                           <td>
                               <form method="post">
                                   <input type="hidden" name="delete_social_media" value="<?= $sm['id'] ?>">
                                   <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                               </form>
                           </td>
                       </tr>
                   <?php } ?>
               </tbody>
           </table>
       </div>
   </div>