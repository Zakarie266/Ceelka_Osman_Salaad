<!-- insert Customer model -->
      <div class="ui-modal" id="insert_customer_modal">
        <div class="ui-modal-dialog max-w-[1140px]">
          <div class="ui-modal-content">
            <div class="ui-modal-header">
              <h4 class="ui-modal-title">Customer Registration Modal</h4>
              <button type="button" class="ui-modal-close" data-modal-close aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
           <form class="frm" name="myform" action="" method="post">
            <div class="ui-card-body">
              <div class="grid grid-cols-12 gap-x-[15px]">
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Guri No.</label>
                    <input type="text" class="ui-input" name="gurin"  placeholder="Enter Home No.">
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Customer Name</label>
                    <input type="text" class="ui-input" name="custname" required="" placeholder="Enter Customer Name">
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Contact</label>
                    <input type="text" class="ui-input" name="contact" value="61" required="" placeholder="Enter Phone Number">
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Zone</label>
                    <input type="text" class="ui-input" name="zone" value="Deriska Ceelka" required="" placeholder="Enter Customer Zone">
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                   <label >Meter Cube</label>
                   <input type="text" class="ui-input" name="mcube" value="0" required="" placeholder="Enter Customer Meter Cube" >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                   <label >Fee</label>
                   <input type="text" class="ui-input" name="fee" value="0" required=""  placeholder="Enter Customer Fee" >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                   <label >Registration Date</label>
                   <input type="date" class="ui-input" name="date" value="<?php echo date('Y-m-d');  ?>" required="" >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-12">
                <!-- /.card-body -->

                <div class="ui-modal-footer justify-between">
                   <button type="button" class="ui-btn ui-btn-default" data-modal-close>Close</button>
                   <button type="submit" name="btnsave" class="ui-btn ui-btn-primary">Save</button>
                </div>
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
      <div class="ui-modal" id="edit_customer_modal">
        <div class="ui-modal-dialog max-w-[1140px]">
          <div class="ui-modal-content">
            <div class="ui-modal-header">
              <h4 class="ui-modal-title">Edit Customer Modal</h4>
              <button type="button" class="ui-modal-close" data-modal-close aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
           <form class="frm" name="myform" action="" method="post">
            <div class="ui-card-body">
              <div class="grid grid-cols-12 gap-x-[15px]">
                <div class="col-span-12 lg:col-span-6">
                <span id="gurin"></span>
                <div class="mb-4">
                    <label >Guri No.</label>
                    <input type="text" class="ui-input" name="guri"  id="guri" readonly="">
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Customer Name</label>
                    <input type="text" class="ui-input" name="cname"  id="cname" required="">
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Contact</label>
                    <input type="text" class="ui-input" name="cont"  id="cont" required="">
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                   <label >Zone</label>
                   <input type="text" class="ui-input" name="zone"  id="zone"required="">
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                   <label >Meter Cube</label>
                   <input type="text" class="ui-input" name="mcube"  id="mcube" required="">
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                   <label >Fee</label>
                   <input type="text" class="ui-input" name="fee"  id="fee" required="">
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                   <label >Registration Date</label>
                   <input type="date" class="ui-input" name="date" id="date" required="" >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-12">
                <!-- /.card-body -->

                <div class="ui-modal-footer justify-between">
                  <button type="button" class="ui-btn ui-btn-default" data-modal-close>Close</button>
                  <button type="submit" name="btnedit" class="ui-btn ui-btn-success">Update</button>
                </div>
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


