<!-- insert Receipt Plus Charge model -->
      <div class="ui-modal" id="insert_receipt_modal">
        <div class="ui-modal-dialog max-w-[1140px]">
          <div class="ui-modal-content">
            <div class="ui-modal-header">
              <h4 class="ui-modal-title">Create Sales Receipt Modal</h4>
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
                    <label >Due Balance</label>
                    <input type="text" class="ui-input" name="amoun" id="amount" readonly=""  >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >MC Hore</label>
                    <input type="text" class="ui-input" name="mchore" id="mchore" irequired=""  >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >MC Danbe</label>
                    <input type="text" class="ui-input" name="mcdanbe" id="mcdanbe" required="" onkeyup="subt()">
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Farqi</label>
                    <input type="text" class="ui-input"  name="farqi" id="farqi" readonly="" >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Rate</label>
                    <input type="text" class="ui-input" value="1.3"  name="rate" id="rate" required="" onkeyup="mult()" >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Balance</label>
                    <input type="text" class="ui-input" name="balance" id="balance" readonly=""  >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Receipt</label>
                    <input type="text" class="ui-input" name="receipt" id="receipt"   >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Discount</label>
                    <input type="text" class="ui-input" name="discoun" value="0" id="discoun" onkeyup="rem()">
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
                     } ?>
                    </select>
                </div>
                </div>
                <div class="col-span-12 lg:col-span-6">
                <div class="mb-4">
                    <label >Month Date</label>
                    <input type="date" class="ui-input" name="date" value="<?php echo $tariikh ?>" required="" >
                </div>
                </div>
                <div class="col-span-12 lg:col-span-12">
                <div class="ui-modal-footer justify-between">
                  <button type="button" class="ui-btn ui-btn-default" data-modal-close>Close</button>
                  <button type="submit" name="btnreceipt" class="ui-btn ui-btn-primary">Save</button>
                </div>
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