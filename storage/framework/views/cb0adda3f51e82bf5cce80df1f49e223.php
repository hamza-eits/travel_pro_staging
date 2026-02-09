

<?php $__env->startSection('title', $pagetitle); ?>
 

<?php $__env->startSection('content'); ?>



<div class="main-content">

 <div class="page-content">
 <div class="container-fluid">
  <!-- start page title -->
                       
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



            <div class="card">
              <div class="card-body">
                
                <form method="post" action="<?php echo e(URL('VoucherSalemanReport')); ?>">
                  <?php echo csrf_field(); ?>
                  <div class="row">
                    <div class="col-md-3">
                      <div class="mb-2">
                        <label for="example-text-input" class="form-label">From Date</label>
                        <input class="form-control" type="date" value="<?php echo e(request('StartDate', date('Y-m-01'))); ?>" id="StartDate" name="StartDate" required>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="mb-2">
                        <label for="example-text-input" class="form-label">To Date</label>
                        <input class="form-control" type="date" value="<?php echo e(request('EndDate', date('Y-m-d'))); ?>" id="EndDate" name="EndDate" required>
                      </div>
                    </div>
                    
                    <div class="col-md-3">
                      <div class="mb-2">
                        <label for="example-text-input" class="form-label">Salesman</label>
                        <select class="form-select select2" name="UserID" id="UserID">
                          <option value="">--Select--</option>
                          <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <option value="<?php echo e($value->UserID); ?>" <?php echo e(request()->UserID == $value->UserID ? 'selected' : ''); ?>><?php echo e($value->FullName); ?></option>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                           
                        </select>
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="mb-2">
                        <label for="example-text-input" class="form-label">&nbsp;</label><br>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Search</button>
                      </div>
                    </div>

                  </div>
                </form>

              </div>
            </div>
            
            <?php 
            $DrTotal=0;
            $CrTotal=0;
             ?>
  <div class="card">
      <div class="card-body">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td colspan="2"><div align="center" class="style1"> </div></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center"><strong>SALESMAN SALES REPORT </strong></div></td>
    </tr>
    <tr>
      <td width="50%">DATED: <?php echo e(date('d-m-Y')); ?></td>
      <td width="50%">&nbsp;</td>
    </tr>
  </table>

  <style>
    .group-border {
        border-right: 1px solid #000 !important; /* thick black border */
    }
</style>



<table class="table table-bordered table-sm">
    <thead class="bg-light">
        <tr>
            <th rowspan="2" width="5%" class="text-center align-middle">S.NO</th>
            <th rowspan="2" width="5%" class="text-center align-middle">DATE</th>
            <th rowspan="2" width="5%" class="text-center align-middle">INV #</th>
            <th rowspan="2" width="20%" class="text-center align-middle">NAME</th>

            <th colspan="3" class="text-center bg-secondary text-white">VISA</th>
            <th colspan="3" class="text-center bg-secondary text-white">TICKET</th>
            <th colspan="3" class="text-center bg-secondary text-white">HOTEL</th>
            <th colspan="3" class="text-center bg-secondary text-white">TRANSPORT</th>

            <th rowspan="2" class="text-center align-middle bg-secondary text-white">TOTAL <Br> RECEIVABLE</th>
            <th rowspan="2" class="text-center align-middle bg-secondary text-white">TOTAL <Br>PAYABLE</th>
            <th rowspan="2" class="text-center align-middle bg-secondary text-white">NET <Br>PROFIT</th>
        </tr>
        <tr>
            <th class="text-center">SALE</th>
            <th class="text-center">COST</th>
            <th class="text-center">PROFIT</th>

            <th class="text-center">SALE</th>
            <th class="text-center">COST</th>
            <th class="text-center">PROFIT</th>

            <th class="text-center">SALE</th>
            <th class="text-center">COST</th>
            <th class="text-center">PROFIT</th>

            <th class="text-center">SALE</th>
            <th class="text-center">COST</th>
            <th class="text-center">PROFIT</th>
        </tr>
    </thead>
    <tbody>
        <?php
            $totals = [
                'visa_sale' => 0, 'visa_cost' => 0, 'visa_profit' => 0,
                'ticket_sale' => 0, 'ticket_cost' => 0, 'ticket_profit' => 0,
                'hotel_sale' => 0, 'hotel_cost' => 0, 'hotel_profit' => 0,
                'transport_sale' => 0, 'transport_cost' => 0, 'transport_profit' => 0,
                'receivable' => 0, 'payable' => 0, 'profit' => 0,
            ];
        ?>

        <?php $__currentLoopData = $sale; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $receivable = $value->visa_sale + $value->ticket_sale + $value->HotelReceivable + $value->transport_sale;
                $payable = $value->visa_purchase + $value->ticket_purchase + $value->HotelPayable + $value->transport_purchase;
                $profit = $receivable - $payable;

                // accumulate totals
                $totals['visa_sale'] += $value->visa_sale;
                $totals['visa_cost'] += $value->visa_purchase;
                $totals['visa_profit'] += $value->visa_profit;

                $totals['ticket_sale'] += $value->ticket_sale;
                $totals['ticket_cost'] += $value->ticket_purchase;
                $totals['ticket_profit'] += $value->ticket_profit;

                $totals['hotel_sale'] += $value->HotelReceivable;
                $totals['hotel_cost'] += $value->HotelPayable;
                $totals['hotel_profit'] += $value->hotel_profit;

                $totals['transport_sale'] += $value->transport_sale;
                $totals['transport_cost'] += $value->transport_purchase;
                $totals['transport_profit'] += $value->transport_profit;

                $totals['receivable'] += $receivable;
                $totals['payable'] += $payable;
                $totals['profit'] += $profit;
            ?>

            <tr>
    <td class="text-center"><?php echo e($key+1); ?></td>
    <td class="text-center"><?php echo e(dateformatman($value->Date)); ?></td>
    <td class="text-center ">INV-<?php echo e($value->InvoiceMasterID); ?></td>
    <td class="group-border"><?php echo e($value->PartyName); ?></td>

    
    <td class="text-center "><?php echo e(number_format($value->visa_sale , 2)); ?></td>
    <td class="text-center"><?php echo e(number_format($value->visa_purchase, 2)); ?></td>
    <td class="text-center group-border"><?php echo e(number_format($value->visa_profit, 2)); ?></td>

    
    <td class="text-center"><?php echo e(number_format($value->ticket_sale, 2)); ?></td>
    <td class="text-center"><?php echo e(number_format($value->ticket_purchase, 2)); ?></td>
    <td class="text-center group-border"><?php echo e(number_format($value->ticket_profit, 2)); ?></td>

    
    <td class="text-center"><?php echo e(number_format($value->HotelReceivable, 2)); ?></td>
    <td class="text-center"><?php echo e(number_format($value->HotelPayable, 2)); ?></td>
    <td class="text-center group-border"><?php echo e(number_format($value->hotel_profit, 2)); ?></td>

    
    <td class="text-center"><?php echo e(number_format($value->transport_sale, 2)); ?></td>
    <td class="text-center"><?php echo e(number_format($value->transport_purchase, 2)); ?></td>
    <td class="text-center group-border"><?php echo e(number_format($value->transport_profit, 2)); ?></td>

    
    <td class="text-center"><?php echo e(number_format($receivable, 2)); ?></td>
    <td class="text-center"><?php echo e(number_format($payable, 2)); ?></td>
    <td class="text-center"><?php echo e(number_format($profit, 2)); ?></td>
</tr>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
 
        
        <tr class="bg-light fw-bolder">
            <td colspan="4" class="text-center"><strong>TOTAL</strong></td>

            <td class="text-center"><?php echo e(number_format($totals['visa_sale'], 2)); ?></td>
            <td class="text-center"><?php echo e(number_format($totals['visa_cost'], 2)); ?></td>
            <td class="text-center"><?php echo e(number_format($totals['visa_profit'], 2)); ?></td>

            <td class="text-center"><?php echo e(number_format($totals['ticket_sale'], 2)); ?></td>
            <td class="text-center"><?php echo e(number_format($totals['ticket_cost'], 2)); ?></td>
            <td class="text-center"><?php echo e(number_format($totals['ticket_profit'], 2)); ?></td>

            <td class="text-center"><?php echo e(number_format($totals['hotel_sale'], 2)); ?></td>
            <td class="text-center"><?php echo e(number_format($totals['hotel_cost'], 2)); ?></td>
            <td class="text-center"><?php echo e(number_format($totals['hotel_profit'], 2)); ?></td>

            <td class="text-center"><?php echo e(number_format($totals['transport_sale'], 2)); ?></td>
            <td class="text-center"><?php echo e(number_format($totals['transport_cost'], 2)); ?></td>
            <td class="text-center"><?php echo e(number_format($totals['transport_profit'], 2)); ?></td>

            <td class="text-center"><?php echo e(number_format($totals['receivable'], 2)); ?></td>
            <td class="text-center"><?php echo e(number_format($totals['payable'], 2)); ?></td>
            <td class="text-center"><?php echo e(number_format($totals['profit'], 2)); ?></td>
        </tr>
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
<?php echo $__env->make('template.tmp', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u790884004/domains/xtbooks.cloud/public_html/travel_pro/resources/views/travel_pro_reporting/voucher_saleman_report.blade.php ENDPATH**/ ?>