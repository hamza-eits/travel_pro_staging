

<?php $__env->startSection('title', $pagetitle); ?>


<?php $__env->startSection('content'); ?>



    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">
                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-print-block d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Group Ticket Register</h4>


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


                        <form action="<?php echo e(route('group.ticket.register2')); ?>" name="hotel_hcn" id="hotel_hcn" method="post">
                            <?php echo csrf_field(); ?>

                            <div class="row">

                                    <div class="col-lg-3 col-md-3  col-sm-3">
                                    <label class="control-label" for="DateFrom">Select Report  </label>
                                    <select name="ReportType" id="ReportType" class="form-select select2" required>
                                         <option value="">Select Report Type</option>
                                            <option value="Group Ticket Purchase Search">Group Ticket Purchase Search</option>
                                            <option value="Group Ticket Purchase Register">Group Ticket Purchase Register</option>
                                            <option value="Group Ticket Sale Search">Group Ticket Sale Search</option>
                                            <option value="Group Ticket Sale Register">Group Ticket Sale Register</option>
                                            <option value="Group Ticket Status">Group Ticket Status</option>
                                            <option value="Group Departure Report">Group Departure Report</option>
                                    </select>
                                </div>

                                <div class="col-lg-3 col-md-3  col-sm-3">
                                    <label class="control-label" for="DateFrom">Airline Name</label>
                                    <select name="airline" id="airline" class="form-select select2">
                                        <option value="">All</option>
                                        <?php $__currentLoopData = $airline; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($item->name); ?>"><?php echo e($item->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <div class="col-lg-3 col-md-3  col-sm-3">
                                    <label class="control-label" for="DateFrom">Date From</label>
                                    <input type="date" id="StartDate" name="StartDate" class="form-control"
                                        value="<?php echo e(date('Y-m-01')); ?>" required="">
                                </div>

                                <div class="col-lg-3 col-md-3  col-sm-3">
                                    <label class="control-label" for="DateFrom">Date To</label>
                                    <input type="date" id="EndDate" name="EndDate" class="form-control"
                                        value="<?php echo e(date('Y-m-d')); ?>" required="">
                                </div>
                            
                                
                                <div class="col-lg-3 col-md-3  col-sm-3 mt-2">
                                    <label class="control-label" for="DateFrom">Client Name </label>
                                    <select name="PartyID" id="PartyID" class="form-select select2">
                                        <option value="">All Clients</option>
                                          <?php $__currentLoopData = $party; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($item->PartyID); ?>"><?php echo e($item->PartyName); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                
                                
                                
                                
                            
                                
                                <div class="col-lg-3 col-md-3  col-sm-3 mt-2 pt-1">
                                
                                    <button type="submit" class="btn btn-info btn-block  mt-4 w-100 ">Search</button>
                                </div>

                            </div>


                        </form>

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
    $.get("url", data,
        function(data, textStatus, jqXHR) {

        },
        "dataType"
    );
</script>

<?php echo $__env->make('template.tmp', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u790884004/domains/xtbooks.cloud/public_html/travel_pro/resources/views/travel_pro_reporting/group_ticket_register.blade.php ENDPATH**/ ?>