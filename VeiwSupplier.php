<?php 
session_start();
include("conn.php");
require_once __DIR__ . '/libirary/functions.php';
require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <?php include("libirary/head.php"); ?>
</head>
<body>

 <div class="min-h-screen flex flex-col">
  <!-- Preloader -->


  <!-- Navbar -->
  <?php include("libirary/navbar.php"); ?>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <?php include("libirary/sidebar.php");  ?>

  <!-- Sidebar Menu -->

  <!-- Content Wrapper. Contains page content -->
  <div class="app-content app-offset bg-surface">
    <!-- Content Header (Page header) -->
    <div class="px-2 py-[15px]">
      <div class="w-full px-2">
        <div class="grid grid-cols-12 gap-x-[15px] mb-2">
          
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
  <div class="ui-card">
       <div class="ui-card-header">
         <h3 class="ui-card-title">Supplier List</h3>
         <br>
  </div>
 <!-- /.card-header -->
  
    <div class="grid grid-cols-12 gap-x-[15px]">
     <div class="col-span-12 md:col-span-10"></div>
     <div class="col-span-12 md:col-span-2">
      <br>
      <button type="button" class="ui-btn ui-btn-add" data-modal-open="#insert_supplier_modal">
       Add Supplier
      </button>
     </div>
    </div>
   <div class="ui-card-body">
     <table id="example1" class="ui-table">
                  <thead>
                  <tr>
                    <th>ID</th>
                    <th>Supplier Name</th>
                    <th>Contact</th>
                    <th>Zone</th>
                    <th>Balance</th>
                    <th>Reg Date</th>

                    <th>Edit</th>
                    <th>Del</th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr>
        <?php 
            if(isset($_POST["btnsave"]))
            {
              $sn = mysqli_real_escape_string($conn, $_POST['sname']);
              $co = mysqli_real_escape_string($conn, $_POST['contact']);
              $zn = mysqli_real_escape_string($conn, $_POST['zone']);
              $ba = mysqli_real_escape_string($conn, $_POST['balance']);
              $da = mysqli_real_escape_string($conn, $_POST['date']);

              $insert = mysqli_query($conn,"insert into supplier values('','$sn','$co','$zn','$ba','$da')");

              echo "<script> alert('Insert Successfull ...!'); </script>";


            }
      ?> 
      <?php 
            if(isset($_POST["btnedit"]))
            {
              $id = mysqli_real_escape_string($conn, $_POST['sid']);
              $sn = mysqli_real_escape_string($conn, $_POST['sname']);
              $ct = mysqli_real_escape_string($conn, $_POST['cont']);
              $zn = mysqli_real_escape_string($conn, $_POST['zone']);
              $ba = mysqli_real_escape_string($conn, $_POST['balance']);
              $da = mysqli_real_escape_string($conn, $_POST['date']);

              $update = mysqli_query($conn,"UPDATE supplier SET supp_name = '$sn', contact = '$ct', zone ='$zn', balance = '$ba', reg_date ='$da'  WHERE supp_id = '$id' ");

              echo "<script> alert('Updated Successfull ...!'); </script>";
               
               

            }


      ?>
                    <?php
                    if(isset($_GET['idd'])){
                      $id = $_GET['idd'];
                      $tir = mysqli_query($conn,"delete from supplier where supp_id = $id");
                    }
                    ?>
                    <?php 
                    $soo_daabac = mysqli_query($conn, "SELECT * FROM supplier ");
                    while ($res = mysqli_fetch_array($soo_daabac)) { ?>
                    <td><?php echo $res[0];  ?></td>
                    <td><?php echo $res[1];  ?></td>
                    <td><?php echo $res[2];  ?></td>
                    <td><?php echo $res[3];  ?></td>
                    <td><b>$</b><?php echo $res[4];  ?></td>
                    <td><?php echo $res[5];  ?></td>

                    <td>
                     <button type="button" alt="<?php echo $res['supp_id'];  ?>" class="ui-btn ui-btn-warning getedit" ><i class="fas fa-edit"></i></button>
                    </td>
                    <td>
                      <a href="VeiwSupplier.php?idd=<?php echo $res['supp_id']; ?>" onclick='return confirm("Matireysa Xogtaan ?")' class="ui-btn ui-btn-danger"><i class="fas fa-trash"></i></a>
                    </td>
                  </tr>
                   <?php 
                     }
                    ?>
                  </tbody>
                </table>
   </div> <!-- /.card-body -->
  </div> <!-- /.content -->
      
  </div> <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <!-- /.control-sidebar -->
  </div>
  
 <!-- ./wrapper -->
 <?php include("libirary/footer.php"); ?>
 <?php include("models/supp_model.php"); ?> 
 <!-- jQuery -->
 <?php include("libirary/script.php"); ?>

 
<script>
   $(document).ready(function(){
      $("body"). on('click', '.getedit', function(){
        var u_id = "u_id="+$(this).attr("alt");

        $.ajax({
         url:"get/get_supplier.php",
         method:"POST",
         data:u_id,            
         success:function(data){
              
          var res = data.split(",");
          $('#sid').val($.trim(res[0]));
          $('#sname').val(res[1]);
          $('#cont').val(res[2]);            
          $('#zone').val(res[3]); 
          $('#balance').val(res[4]);            
          $('#date').val(res[5]);              
         
              

          $('#edit_supplier_modal').modal('show');
            }
          });
        });
       });     

</script>
</body>
</html>
