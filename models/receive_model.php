<!-- insert Customer model -->
      <div class="ui-modal" id="insert_receive_modal">
        <div class="ui-modal-dialog max-w-[1140px]">
          <div class="ui-modal-content">
            <div class="ui-modal-header">
              <h4 class="ui-modal-title">Receive Payment Modal</h4>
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
                    <select class="ui-input" name="cname" id="dropdown" required="" >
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
                    <label ></label>
                    <input type="text" class="ui-input" name="amoun" id="amount" readonly=""  >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Amount</label>
                    <input type="text" class="ui-input" name="receip" id="receip" irequired=""  >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Discount</label>
                    <input type="text" class="ui-input" name="discoun" id="discoun" value="0" onkeyup="subt()">
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Remainder</label>
                    <input type="text" class="ui-input" name="remain" id="remain" readonly="" >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >To Accoun</label>
                    <select class="ui-input" name="tac" id="tac" required="" >
                    <?php
                    $soo_aqri = mysqli_query($conn, "select acc_id,acc_name from accoun");
                    while ($row =  mysqli_fetch_array($soo_aqri)) {
                      echo "<option value='$row[acc_id]'>$row[acc_name]</option>";
                     } 
                    ?>
                    </select>
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Receive Date</label>
                    <input type="date" class="ui-input" name="date" value="<?php echo $tarikh ?>" required="" >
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
      <div class="ui-modal" id="edit_receive_modal">
        <div class="ui-modal-dialog max-w-[1140px]">
          <div class="ui-modal-content">
            <div class="ui-modal-header">
              <h4 class="ui-modal-title">Edit Receive Payment Modal</h4>
              <button type="button" class="ui-modal-close" data-modal-close aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
           <form class="frm" name="myform" action="" method="post">
            <div class="ui-card-body">
              <div class="grid grid-cols-12 gap-x-[15px]">
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Receipt ID</label>
                    <input type="text"  class="ui-input" name="rvid"  id="rvid" readonly>
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Customer ID</label>
                    <input type="text" class="ui-input" name="cname"  id="cname" readonly>
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Amount</label>
                    <input type="text" class="ui-input" name="amoun" id="amoun" irequired=""  >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Discount</label>
                    <input type="text" class="ui-input" name="discount" id="discount" required="" >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Remainder</label>
                    <input type="text" class="ui-input" name="remainn" id="remainn" required="" >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >To Accoun</label>
                    <input type="text" class="ui-input"  name="tacc" id="tacc" readonly  >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Receive Date</label>
                    <input type="Date" class="ui-input" name="data" id="data" required="" >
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


