<!-- insert Customer model -->
      <div class="ui-modal" id="insert_accoun_modal">
        <div class="ui-modal-dialog">
          <div class="ui-modal-content">
            <div class="ui-modal-header">
              <h4 class="ui-modal-title">Accoun Registration Modal</h4>
              <button type="button" class="ui-modal-close" data-modal-close aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="" method="post">
              <div class="ui-card-body">
                <div class="mb-4">
                    <label >Accoun No.</label>
                    <input type="text" class="ui-input" name="accno" required="" placeholder="Enter Accoun Number">
                </div>
                <div class="mb-4">
                    <label >Accoun Name</label>
                    <input type="text" class="ui-input" name="acname" required="" placeholder="Enter Accoun Name">
                </div>
                <div class="mb-4">
                    <label >Accoun Type</label>
                    <input type="text" class="ui-input" name="actype" required="" placeholder="Enter Accoun Type">
                </div>
                <div class="mb-4">
                    <label >Balance</label>
                    <input type="text" class="ui-input" name="balance" required="" placeholder="Enter Balance">
                </div>
                <div class="mb-4">
                   <label >Registration Date</label>
                   <input type="date" class="ui-input" name="date" required="" >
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
      <div class="ui-modal" id="edit_accoun_modal">
        <div class="ui-modal-dialog">
          <div class="ui-modal-content">
            <div class="ui-modal-header">
              <h4 class="ui-modal-title">Edit Accoun Modal</h4>
              <button type="button" class="ui-modal-close" data-modal-close aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="" method="post">
              <div class="ui-card-body">
                <div class="mb-4">
                    <label >Accoun ID</label>
                    <input type="text"  class="ui-input" name="acid"  id="acid" readonly>
                </div>
                <div class="mb-4">
                    <label >Accoun No.</label>
                    <input type="text" class="ui-input" name="accno" id="accno" required="" >
                </div>
                <div class="mb-4">
                    <label >Accoun Name</label>
                    <input type="text" class="ui-input" name="acname"  id="acname" required="">
                </div>
                <div class="mb-4">
                    <label >Accoun Type</label>
                    <input type="text" class="ui-input" name="actype"  id="actype" required="">
                </div>
                <div class="mb-4">
                   <label >Balance</label>
                   <input type="text" class="ui-input" name="balance"  id="balance"required="">
                </div>
                <div class="mb-4">
                   <label >Registration Date</label>
                   <input type="date" class="ui-input" name="date" id="date" required="" >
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


