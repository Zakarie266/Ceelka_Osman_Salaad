<!-- insert Customer model -->
      <div class="ui-modal" id="insert_invoice_modal">
        <div class="ui-modal-dialog max-w-[1140px]">
          <div class="ui-modal-content">
            <div class="ui-modal-header">
              <h4 class="ui-modal-title">Create Charge  Modal</h4>
              <button type="button" class="ui-modal-close" data-modal-close aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
           <form class="frm" name="myform" action="" method="post">
            <div class="ui-card-body">
              <div class="grid grid-cols-12 gap-x-[15px]">
                <div class="col-span-12 lg:col-span-6"> 
                <div class="mb-4">
                    <label >Customer Name</label>
                    <select class="ui-input" name="custname" id="dropdowns" required="" >
                    <option class="ui-input" selected disabled>Select Customer Name</option>
                    <?php 
                    $soo_aqri = mysqli_query($conn, "select cust_id,CustomerName from customer");
                    while ($row =  mysqli_fetch_array($soo_aqri)) {
                      echo "<option value='$row[cust_id]'>$row[cust_id] $row[CustomerName]</option>";
                     } 
                    ?>
                    </select>
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6"> 
                <div class="mb-4">
                    <label >MC Hore</label>
                    <input type="text" class="ui-input" name="mchore" id="muhore" irequired=""  >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6"> 
                <div class="mb-4">
                    <label >MC Danbe</label>
                    <input type="text" class="ui-input" name="mcdanbe" id="mcdanbe" required="" onkeyup="jar()">
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6"> 
                <div class="mb-4">
                    <label >Farqi</label>
                    <input type="text" class="ui-input" name="farqi" id="farqi" readonly="" >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6"> 
                <div class="mb-4">
                    <label >Rate</label>
                    <input type="text" class="ui-input"  name="rate" id="rate" required="" onkeyup="dhufo()" >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6"> 
                <div class="mb-4">
                    <label >Balance</label>
                    <input type="text" class="ui-input" name="balance" id="balance"  readonly="" >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6"> 
                <div class="mb-4">
                    <label >Month Date</label>
                    <input type="date" class="ui-input" name="date" value="<?php echo $tariikh ?>" required="" >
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
      <div class="ui-modal" id="edit_invoice_modal">
        <div class="ui-modal-dialog max-w-[1140px]">
          <div class="ui-modal-content">
            <div class="ui-modal-header">
              <h4 class="ui-modal-title">Edit Charge  Modal</h4>
              <button type="button" class="ui-modal-close" data-modal-close aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
           <form class="frm" name="myform" action="" method="post">
            <div class="ui-card-body">
              <div class="grid grid-cols-12 gap-x-[15px]">
                <div class="col-span-12 lg:col-span-6"> 
                <div class="mb-4">
                    <label >Charge No.</label>
                    <input type="text"  class="ui-input" name="vid" id="invid" readonly>
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6"> 
                <div class="mb-4">
                    <label >Guri No.</label>
                    <input type="text" class="ui-input" name="cid" id="cname"  readonly>
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6"> 
                <div class="mb-4">
                    <label >MC Hore</label>
                    <input type="text" class="ui-input" name="mhore" id="mhore" required="" >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6"> 
                <div class="mb-4">
                    <label >MC Danbe</label>
                    <input type="text" class="ui-input" name="mdanbe" id="mdanbe" required="" >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6"> 
                <div class="mb-4">
                    <label >Farqi</label>
                    <input type="text" class="ui-input" name="farqi" id="farqiga" required="" >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6"> 
                <div class="mb-4">
                    <label >Rate</label>
                    <input type="text" class="ui-input" name="rate" id="rateka" required="" >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6"> 
                <div class="mb-4">
                    <label >Balance</label>
                    <input type="text" class="ui-input" name="balance" id="balancega" required="" >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6"> 
                <div class="mb-4">
                    <label >Month Date</label>
                    <input type="Date" class="ui-input" name="date" id="dateka" required="" >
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


