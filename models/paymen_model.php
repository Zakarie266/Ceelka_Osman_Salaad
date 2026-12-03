<!-- insert Customer model -->
      <div class="ui-modal" id="insert_payment_modal">
        <div class="ui-modal-dialog">
          <div class="ui-modal-content">
            <div class="ui-modal-header">
              <h4 class="ui-modal-title">Payment Registration Modal</h4>
              <button type="button" class="ui-modal-close" data-modal-close aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form name="myform" action="" method="post">
              <div class="ui-card-body">
                <div class="mb-4">
                    <label >Supplier Name</label>
                    <select class="ui-input" name="sname" id="dropdown" required="" >
                    <option class="ui-input" selected disabled>Select Supplier Name</option>
                    <?php
                    $soo_aqri = mysqli_query($conn, "select supp_id,supp_name from supplier");
                    while ($row =  mysqli_fetch_array($soo_aqri)) {
                      echo "<option value='$row[supp_id]'>$row[supp_name]</option>";
                     } 
                    ?>
                    </select>
                </div>
                <div class="mb-4">
                    <label ></label>
                    <input type="text" class="ui-input" name="amoun" id="amount" readonly=""  >
                </div>
                <div class="mb-4">
                    <label >Amount</label>
                    <input type="text" class="ui-input" name="paymen" id="paymen" irequired=""  >
                </div>
                <div class="mb-4">
                    <label >Discount</label>
                    <input type="text" class="ui-input" name="discoun" id="discoun" required="" onkeyup="subt()">
                </div>
                <div class="mb-4">
                    <label >Remainder</label>
                    <input type="text" class="ui-input" name="remain" id="remain" readonly="" >
                </div>
                <div class="mb-4">
                    <label >From Accoun</label>
                    <select class="ui-input" name="facc" id="facc" required="" >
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
                    <input type="Date" class="ui-input" name="date"  required="" >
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
      <div class="ui-modal" id="edit_payment_modal">
        <div class="ui-modal-dialog">
          <div class="ui-modal-content">
            <div class="ui-modal-header">
              <h4 class="ui-modal-title">Edit Receipt Modal</h4>
              <button type="button" class="ui-modal-close" data-modal-close aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="" method="post">
              <div class="ui-card-body">
                <div class="mb-4">
                    <label >Payment ID</label>
                    <input type="text"  class="ui-input" name="poid"  id="poid" readonly>
                </div>
                <div class="mb-4">
                    <label >Supplier ID</label>
                    <input type="text" class="ui-input" name="sname"  id="sname" readonly>
                </div>
                <div class="mb-4">
                    <label >Amount</label>
                    <input type="text" class="ui-input" name="amoun" id="amoun" irequired=""  >
                </div>
                <div class="mb-4">
                    <label >Discount</label>
                    <input type="text" class="ui-input" name="discoun" id="discoun" required="" >
                </div>
                <div class="mb-4">
                    <label >Remainder</label>
                    <input type="text" class="ui-input" name="remain" id="remain" required="" >
                </div>
                <div class="mb-4">
                    <label >From Accoun</label>
                    <input type="text" class="ui-input"  name="facc" id="facc" readonly  >
                </div>
                <div class="mb-4">
                    <label >Payment Date</label>
                    <input type="Date" class="ui-input" name="date"  required="" >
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


