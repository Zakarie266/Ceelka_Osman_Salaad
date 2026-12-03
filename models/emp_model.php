<!-- edit user model -->
      <div class="ui-modal" id="insert_employee_modal">
        <div class="ui-modal-dialog">
          <div class="ui-modal-content">
            <div class="ui-modal-header">
              <h4 class="ui-modal-title">Employee Registration Modal</h4>
              <button type="button" class="ui-modal-close" data-modal-close aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="" method="post">
              <div class="ui-card-body">
                <div class="mb-4">
                    <label >Employee Name</label>
                    <input type="text" class="ui-input" name="ename" required="" placeholder="Enter Fullname">
                </div>
                <div class="mb-4">
                    <label >Contact</label>
                    <input type="text" class="ui-input" name="contact" required="" placeholder="Enter Phone Number">
                </div>
                <div class="mb-4">
                    <label >Position</label>
                    <input type="text" class="ui-input" name="position" required="" placeholder="Enter Position">
                </div>
                <div class="mb-4">
                   <label>Gender</label>
                        <select class="ui-input" name="gender" required="">
                          <option selected disabled value="">Select Gender</option>
                          <option>Male</option>
                          <option>Female</option>
                        </select>
                </div>
                <div class="mb-4">
                    <label >Birthdate</label>
                    <input type="date" class="ui-input" name="birthdate" required="" >
                </div>
                <div class="mb-4">
                    <label >Salary</label>
                    <input type="text" class="ui-input" name="salary" required="" placeholder="Enter Salary">
                </div>
                <!-- /.card-body -->

                <div class="ui-modal-footer justify-between">
                  <button type="button" class="ui-btn ui-btn-default" data-modal-close>Close</button>
                  <button type="submit" name="savebtn" class="ui-btn ui-btn-primary">Save</button>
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
      <div class="ui-modal" id="edit_employee_modal">
        <div class="ui-modal-dialog">
          <div class="ui-modal-content">
            <div class="ui-modal-header">
              <h4 class="ui-modal-title">Edit Employee Modal</h4>
              <button type="button" class="ui-modal-close" data-modal-close aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="" method="post">
              <div class="ui-card-body">
                <div class="mb-4">
                    <label >Employee ID</label>
                    <input type="text"  class="ui-input" name="eid"  id="eid" readonly>
                </div>
                <div class="mb-4">
                    <label >Employee Name</label>
                    <input type="text" class="ui-input" name="ename" id="ename" required="" >
                </div>
                <div class="mb-4">
                    <label >Contact</label>
                    <input type="text" class="ui-input" name="contact" id="cont" required="">
                </div>
                <div class="mb-4">
                    <label >Position</label>
                    <input type="text" class="ui-input" name="position" id="position" required="" >
                </div>
                <div class="mb-4">
                   <label>Gender</label>
                        <select class="ui-input" name="gender" id="gender" required="">
                          <option selected disabled value="">Select Gender</option>
                          <option>Male</option>
                          <option>Female</option>
                        </select>
                </div>
                <div class="mb-4">
                    <label >Birthdate</label>
                    <input type="date" class="ui-input" name="birthdate" id="birthdate" required="" >
                </div>
                <div class="mb-4">
                    <label >Salary</label>
                    <input type="text" class="ui-input" name="salary" id="salary" required="" >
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

