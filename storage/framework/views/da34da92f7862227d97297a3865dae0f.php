

<?php $__env->startSection('title', $pagetitle); ?>


<?php $__env->startSection('content'); ?>


<style>

    td, th
    {
        font-size: 0.875rem !important; /* same as .form-control-sm */
    }
    .select2-container .select2-selection--single {
    height: calc(1.8125rem + 2px) !important; /* same as .form-control-sm */
    padding: 0.25rem 0.5rem !important;
    font-size: 0.875rem !important;
    line-height: 1.5 !important;
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 1.5 !important;
    padding-left: 0.5rem !important;
    padding-right: 0.5rem !important;
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 1.8125rem !important;
}

</style>

    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">
                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-print-block d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Transport BRN Code
</h4>


                        </div>
                    </div>
                </div>
                <?php if(session('error')): ?>
                    <div class="alert alert-<?php echo e(Session::get('class')); ?> p-1" id="success-alert">

                        <?php echo e(Session::get('error')); ?>

                    </div>
                <?php endif; ?>

                <?php if(count($errors) > 0): ?>

                    <div>
                        <div class="alert alert-danger p-1   border-3">
                            <p class="font-weight-bold"> There were some problems with your input.</p>
                            <ul>

                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    </div>

                <?php endif; ?>

 

                <div class="card">
                    <div class="card-body">


                        
                        <table class="table  table-sm table-stripped table-bordered  align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>CheckIn</th>
                                     <th>HV</th>
                                     <th>City</th>
                                     <th width="250">Supplier Name</th>
                                    <th>Sector</th>
                                    <th>VehicleType</th>
                                    <th>Qty</th>
                                     <th width="75">HCN</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <form name="hotel_hcn" id="hotel_hcn" method="post">
                                    <?php echo csrf_field(); ?>
        <tr>
          <td><?php echo e($row->TransportDate ?? '-'); ?></td>
          <td><?php echo e($row->invoiceMaster->InvoiceMasterID ?? '-'); ?></td>
          <td><?php echo e($row->TransportCity ?? '-'); ?></td>
           <td </td>
          <td><?php echo e($row->Sector ?? '-'); ?></td>
          <td><?php echo e($row->VehicleType ?? '-'); ?></td>
          <td><?php echo e($row->Quantity ?? '-'); ?></td>
  
          <td><input type="text" name="HCN_NO" id="HCN_NO_<?php echo e($row->id); ?>" class="form-control form-control-sm w-100" value="<?php echo e($row->HCN_NO); ?>"></td>
          <td><input type="button" value="Update" onclick="updateHCN(<?php echo e($row->id); ?>);" class="btn btn-danger btn-sm">
           <a href="<?php echo e(route('umrah_voucher_print', $row->invoiceMaster->InvoiceMasterID)); ?>" class="btn btn-light btn-sm" target="_blank"> <i class="mdi mdi-printer font-size-12"></a></i>
           
           <a href="<?php echo e(route('umrah-invoice-master.show', $row->invoiceMaster->InvoiceMasterID)); ?>" class="btn btn-light btn-sm" target="_blank"> <i class="mdi mdi-receipt font-size-12"></a></i>
        </td>
        </tr>
    </form>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody>
    </table>



                    </div>
                </div>

            </div>
        </div>

    </div>
    </div>
    </div>
    <!-- END: Content-->

<?php $__env->stopSection(); ?>


<script>

    function updateHCN(id) {
        var hotel_id = $('#hotel_id_' + id).val();
        var HCN_NO = $('#HCN_NO_' + id).val();
         
        $.ajax({
            url: '<?php echo e(route('update.hotel.hcn')); ?>',
            type: 'POST',
            data: {
                _token: '<?php echo e(csrf_token()); ?>',
                id: id,
                hotel_id: hotel_id,
                HCN_NO: HCN_NO
            },
            success: function(response) {
                // alert('HCN Updated Successfully');
                // location.reload();

               notyf.success({
                            message: response.message,
                            duration: 3000
                        });

            },
            error: function(xhr) {
                alert('An error occurred while updating HCN.');
            }
        });
    }


</script>

<script>
    $.get("url", data,
        function(data, textStatus, jqXHR) {

        },
        "dataType"
    );
</script>

<?php echo $__env->make('template.tmp', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u790884004/domains/xtbooks.cloud/public_html/travel_pro/resources/views/travel_pro_reporting/hotel_hcn_search1.blade.php ENDPATH**/ ?>