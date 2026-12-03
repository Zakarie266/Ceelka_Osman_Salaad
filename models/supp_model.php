<!-- insert Customer model -->
      <div class="ui-modal" id="insert_supplier_modal">
        <div class="ui-modal-dialog">
          <div class="ui-modal-content">
            <div class="ui-modal-header">
              <h4 class="ui-modal-title">Supplier Registration Modal</h4>
              <button type="button" class="ui-modal-close" data-modal-close aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="" method="post">
              <div class="ui-card-body">
                <div class="mb-4">
                    <label >Supplier Name</label>
                    <input type="text" class="ui-input" name="sname" required="" placeholder="Enter Fullname">
                </div>
                <div class="mb-4">
                    <label >Contact</label>
                    <input type="text" class="ui-input" name="contact" required="" placeholder="Enter Phone Number">
                </div>
                <div class="mb-4">
                    <label >Zone</label>
                    <input type="text" class="ui-input" name="zone" required="" placeholder="Enter Supplier Zone">
                </div>
                <div class="mb-4">
                    <label >Balance</label>
                    <input type="text" class="ui-input" name="balance" required="" placeholder="Enter Supplier Balance">
                </div>
                <div class="mb-4">
                   <label >Reg Date</label>
                   <input type="date" class="ui-input" name="date"  required="" >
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
      <div class="ui-modal" id="edit_supplier_modal">
        <div class="ui-modal-dialog">
          <div class="ui-modal-content">
            <div class="ui-modal-header">
              <h4 class="ui-modal-title">Edit Supplier Modal</h4>
              <button type="button" class="ui-modal-close" data-modal-close aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="" method="post">
              <div class="ui-card-body">
                <div class="mb-4">
                    <label >ID</label>
                    <input type="text"  class="ui-input" name="sid"  id="sid" readonly>
                </div>
                <div class="mb-4">
                    <label >Supplier Name</label>
                    <input type="text" class="ui-input" name="sname"  id="sname" required="">
                </div>
                <div class="mb-4">
                    <label >Contact</label>
                    <input type="text" class="ui-input" name="cont"  id="cont" required="">
                </div>
                <div class="mb-4">
                   <label >Zone</label>
                   <input type="text" class="ui-input" name="zone"  id="zone">
                </div>
                <div class="mb-4">
                    <label >Balance</label>
                    <input type="text" class="ui-input" name="balance"  id="balance" >
                </div>
                <div class="mb-4">
                   <label >Reg Date</label>
                   <input type="date" class="ui-input" name="date"  id="date" required="">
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


