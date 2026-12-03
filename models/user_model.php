<!-- edit user model -->
      <div class="ui-modal" id="edit_user_modal">
        <div class="ui-modal-dialog">
          <div class="ui-modal-content">
            <div class="ui-modal-header">
              <h4 class="ui-modal-title">Edit User Modal</h4>
              <button type="button" class="ui-modal-close" data-modal-close aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="" method="post">
               <div class="ui-card-body">
                <div class="mb-4">
                    <label >User ID</label>
                    <input type="text"  class="ui-input" name="uid"  id="uid" readonly>
                </div>
                <div class="mb-4">
                    <label >Employee ID</label>
                    <input type="text"  class="ui-input" name="eid"  id="eid" readonly>
                </div>
                <div class="mb-4">
                    <label >Username</label>
                    <input type="text" class="ui-input" name="uname"  id="uname" required="">
                </div>
                <div class="mb-4">
                    <label >Password</label>
                    <input type="text" class="ui-input" name="pass"  id="pass" required="">
                </div>
                <div class="mb-4">
                   <label>User Type</label>
                        <select class="ui-input" name="utype" id="utype" required="">
                          <option selected disabled value="">Select User Type</option>
                          <option>Admin</option>
                          <option>Mannager</option>
                          <option>User</option>
                        </select>
                </div>
                <div class="mb-4">
                   <label >Registered Date</label>
                   <input type="date" class="ui-input" name="dat"  id="date">
                </div>
                <!-- /.card-body -->

            <div class="ui-modal-footer justify-between">
              <button type="button" class="ui-btn ui-btn-default" data-modal-close>Close</button>
              <button type="submit" name="btnedit" class="ui-btn ui-btn-success">Update</button>
            </div>
          </div>
          </form>
            
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal fade -->
    </div>
<!-- ends -->

<!-- insert user model -->
      <div class="ui-modal" id="insert_user_modal">
        <div class="ui-modal-dialog">
          <div class="ui-modal-content">
            <div class="ui-modal-header">
              <h4 class="ui-modal-title">User Registration Modal</h4>
              <button type="button" class="ui-modal-close" data-modal-close aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="" method="post">
               <div class="ui-card-body">
                <div class="mb-4">
                    <label >Employee Name</label>
                    <select class="ui-input" name="empname" required="" >
                    <option class="ui-input" selected disabled>Select Employee Name</option>
                    <?php
                    $soo_aqri = mysqli_query($conn, "select emp_id,fullname from employees");
                    while ($row =  mysqli_fetch_array($soo_aqri)) {
                      echo "<option value='$row[emp_id]'>$row[fullname]</option>";
                     } 
                    ?>
                    </select>
                </div>
                <div class="mb-4">
                    <label >Username</label>
                    <input type="text" class="ui-input" name="username" required="" placeholder="Enter Username">
                </div>
                <div class="mb-4">
                    <label >Password</label>
                    <input type="password" class="ui-input" name="password" required="" placeholder="Enter Password">
                </div>
                <div class="mb-4">
                    <label>User Type</label> 
                        <select class="ui-input" name="usertype" required="">
                          <option selected disabled value="">Select User Type</option>
                          <option>Admin</option>
                          <option>Mannager</option>
                          <option>User</option>
                        </select>
                </div>
                <div class="mb-4">
                    <label >Registered Date</label>
                    <input type="date" class="ui-input" name="date" required="" >
                </div>
                <!-- /.card-body -->

            <div class="ui-modal-footer justify-between">
              <button type="button" class="ui-btn ui-btn-default" data-modal-close>Close</button>
              <button type="submit" name="btnregister" class="ui-btn ui-btn-primary">Register</button>
            </div>
           </div>
          </form>
            
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal fade -->
    </div>
<!-- ends -->