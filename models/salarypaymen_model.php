<!-- insert Customer model -->
      <div class="ui-modal" id="insert_Salarypayment_modal">
        <div class="ui-modal-dialog">
          <div class="ui-modal-content">
            <div class="ui-modal-header">
              <h4 class="ui-modal-title">Salary Payment Registration Modal</h4>
              <button type="button" class="ui-modal-close" data-modal-close aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form name="myform" action="" method="post">
              <div class="ui-card-body">
                <div class="mb-4">
                    <label >Employee Name</label>
                    <select class="ui-input" name="eid" id="dropdown" required="" >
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
                    <label >Salary Pay</label>
                    <input type="text" class="ui-input" name="salry" id="salry" readonly="" >
                </div>
                <div class="mb-4">
                    <label >From Accoun</label>
                    <select class="ui-input" name="fac" required="" >
                    <option class="ui-input" selected disabled>Select Accoun Name</option>
                    <?php
                    $soo_aqri = mysqli_query($conn, "select acc_id,acc_name from accoun");
                    while ($row =  mysqli_fetch_array($soo_aqri)) {
                      echo "<option value='$row[acc_id]'>$row[acc_name]</option>";
                     } 
                    ?>
                    </select>
                </div>
                <div class="mb-4">
                    <label >Payment Date</label>
                    <input type="date" class="ui-input" name="dat"  required="" >
                </div>
                <!-- /.card-body -->

                <div class="ui-modal-footer justify-between">
                   <button type="button" class="ui-btn ui-btn-default" data-modal-close>Close</button>
                   <button type="submit" name="btnsave" class="ui-btn ui-btn-primary">Save</button>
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


<!-- edit user model -->
      <div class="ui-modal" id="edit_salarypayment_modal">
        <div class="ui-modal-dialog">
          <div class="ui-modal-content">
            <div class="ui-modal-header">
              <h4 class="ui-modal-title">Edit Salary Payment Modal</h4>
              <button type="button" class="ui-modal-close" data-modal-close aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="" method="post">
              <div class="ui-card-body">
                <div class="mb-4">
                    <label >Payment ID</label>
                    <input type="text"  class="ui-input" name="spid"  id="spid" readonly>
                </div>
                <div class="mb-4">
                    <label >Employee ID</label>
                    <input type="text" class="ui-input" name="ename"  id="ename" readonly>
                </div>
                <div class="mb-4">
                    <label >Salary Pay</label>
                    <input type="text" class="ui-input" name="salary" id="salary" irequired=""  >
                </div>
                <div class="mb-4">
                    <label >From Accoun</label>
                    <input type="text" class="ui-input"  name="facc" id="facc" readonly  >
                </div>
                <div class="mb-4">
                    <label >Payment Date</label>
                    <input type="date" class="ui-input" name="date" id="date"   required="" >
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


