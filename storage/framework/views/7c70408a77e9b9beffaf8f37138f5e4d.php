<?php $__env->startSection('title', $pagetitle); ?>
 

<?php $__env->startSection('content'); ?>



<div class="main-content">

 <div class="page-content">
 <div class="container-fluid">
  <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-print-block d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">INVOICE DETAIL ITEM WISE</h4>
                                     
        From <?php echo e(request()->startdate); ?> to <?php echo e(request()->enddate); ?>


                                </div>
                            </div>
                        </div>
 <?php if(session('error')): ?>

 <div class="alert alert-<?php echo e(Session::get('class')); ?> p-1" id="success-alert">
                    
                   <?php echo e(Session::get('error')); ?>  
                </div>

<?php endif; ?>

 <?php if(count($errors) > 0): ?>
                                 
                            <div >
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

            
            <?php 
            $DrTotal=0;
            $CrTotal=0;
             ?>
  
  

 

 <?php if(count($paymentmode) > 0): ?>    

    <?php
        // Initialize grand totals
        $grandTotalFare = 0;
        $grandTotalTaxable = 0;
        $grandTotalService = 0;
        $grandTotalTotal = 0;
    ?>

    <?php $__currentLoopData = $paymentmode; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value1): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="card">
        <div class="card-body">

        <h2><?php echo e($value1->PaymentMode); ?></h2>

        <?php 
            $invoice_detail = DB::table('v_invoice_detail')
                ->whereBetween('Date', [request()->startdate, request()->enddate])
                ->where('ItemID', request()->itemid)
                ->where('PaymentMode', $value1->PaymentMode)
                ->get();

            // Initialize subtotals for this payment mode
            $subTotalFare = 0;
            $subTotalTaxable = 0;
            $subTotalService = 0;
            $subTotalTotal = 0;
        ?>

        <?php if(count($invoice_detail) > 0): ?>    
        <table class="table table-sm align-middle table-nowrap mb-0">
        <thead>
            <tr>
                <th width="8">S.No</th>
                <th width="150">Invoice #</th>
                <th width="150">Item</th>
                <th width="150">PaxName</th>
                <th width="150">Fare</th>
                <th width="150">VAT</th>
                <th width="150">Service</th>
                <th width="150">Total</th>
                <th width="150">Saleman</th>
                <th width="150">Payment Mode</th>
                <th width="150">VHNO</th>
            </tr>
        </thead>
        <tbody>
        <?php $__currentLoopData = $invoice_detail; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($key + 1); ?></td>
                <td><a href="<?php echo e(URL('/InvoicePDF'.'/'.$value->InvoiceMasterID)); ?>" target="_blank"><?php echo e($value->InvoiceMasterID); ?></a></td>
                <td><?php echo e($value->ItemName); ?></td>
                <td><?php echo e($value->PaxName); ?></td>
                <td><?php echo e($value->Fare); ?></td>
                <td><?php echo e($value->Taxable); ?></td>
                <td><?php echo e($value->Service); ?></td>
                <td><?php echo e($value->Total); ?></td>
                <td><?php echo e($value->SalemanName); ?></td>
                <td><?php echo e($value->PaymentMode); ?></td>
                <td><?php echo e($value->Voucher); ?></td>
            </tr>

            <?php
                // Accumulate subtotals
                $subTotalFare += $value->Fare;
                $subTotalTaxable += $value->Taxable;
                $subTotalService += $value->Service;
                $subTotalTotal += $value->Total;
            ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>   
        </tbody>
        </table>

          <table class="table table-sm align-middle table-nowrap mb-0">
         
       <thead class="bg-light">
          <th width="8"></th>
                <th width="150"></th>
                <th width="150"></th>
                <th width="150"></th>
                <th width="150" align="right"><?php echo e(number_format($subTotalFare, 2)); ?></th>
                <th width="150" align="right"><?php echo e(number_format($subTotalTaxable, 2)); ?></th>
                <th width="150" align="right"><?php echo e(number_format($subTotalService, 2)); ?></th>
                <th width="150" align="right"><?php echo e(number_format($subTotalTotal, 2)); ?></th>
                <th width="150"></th>
                <th width="150"></th>
                <th width="150"></th>
       </thead>
      </table>



        <div class="text-right mt-2 d-none">
            <strong>Subtotal for <?php echo e($value1->PaymentMode); ?>:</strong><br>
            Fare: <?php echo e(number_format($subTotalFare, 2)); ?><br>
            VAT: <?php echo e(number_format($subTotalTaxable, 2)); ?><br>
            Service: <?php echo e(number_format($subTotalService, 2)); ?><br>
            Total: <?php echo e(number_format($subTotalTotal, 2)); ?>

        </div>

        <?php
            // Accumulate grand totals
            $grandTotalFare += $subTotalFare;
            $grandTotalTaxable += $subTotalTaxable;
            $grandTotalService += $subTotalService;
            $grandTotalTotal += $subTotalTotal;
        ?>

        <?php else: ?>
            <p class="text-danger">No data found</p>
        <?php endif; ?>

        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

  


<div class="card">
    <div class="card-body">
      <table class="table table-sm align-middle table-nowrap mb-0 bg-warning bg-light">
        <thead>
            <tr>
                <th width="8"></th>
                <th width="150"></th>
                <th width="150"></th>
                <th width="150"></th>
                <th width="150">Fare</th>
                <th width="150">VAT</th>
                <th width="150">Service</th>
                <th width="150">Total</th>
                <th width="150"></th>
                <th width="150"></th>
                <th width="150"></th>
            </tr>
        </thead>
        <tbody>
                <th width="8"></th>
                <th width="150"></th>
                <th width="150"></th>
                <th width="150"></th>
                <th width="150" align="right"><?php echo e(number_format($grandTotalFare, 2)); ?></th>
                <th width="150" align="right"><?php echo e(number_format($grandTotalTaxable, 2)); ?></th>
                <th width="150" align="right"><?php echo e(number_format($grandTotalService, 2)); ?></th>
                <th width="150" align="right"><?php echo e(number_format($grandTotalTotal, 2)); ?></th>
                <th width="150"></th>
                <th width="150"></th>
                <th width="150"></th>

        </tbody>
      </table>
    </div>
</div>
      


<?php else: ?>
    <p class="text-danger">No data found</p>
<?php endif; ?>   

      
  </div>
  
  </div>
</div>

        </div>
      </div>
    </div>
    <!-- END: Content-->
 
  <?php $__env->stopSection(); ?>
<?php echo $__env->make('template.tmp', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u790884004/domains/xtbooks.cloud/public_html/travel_pro/resources/views/reports/invoice_detail_item_wise.blade.php ENDPATH**/ ?>