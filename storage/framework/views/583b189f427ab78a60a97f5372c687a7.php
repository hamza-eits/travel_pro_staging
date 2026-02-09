
<?php $__env->startSection('title', 'Create PNR'); ?>
<?php $__env->startSection('content'); ?>
   <div class="main-content">

 <div class="page-content">
 <div class="container-fluid">

  <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-print-block d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Create New PNR</h4>
                                       <div class="col d-flex justify-content-end">
                             
                                 <a href="<?php echo e(route('pnr.index')); ?>" class="btn btn-secondary mr-2">
                                    Back to List
                                </a>
                            </div>    

                                </div>
                            </div>
                        </div>

 <?php if(count($errors) > 0): ?>
 <div >
    <div class="alert alert-danger p-1 border-3">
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
                <form action="<?php echo e(route('pnr.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="row">
                         <div class="col-md-4">
                            <div class="mb-3">
                                <label for="pnr" class="form-label"><strong>PNR Number *</strong></label>
                                <input type="text" name="pnr" id="pnr" class="form-control" value="<?php echo e(old('pnr')); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4 ">
                            <div class="mb-3">
                                <label for="branch_id" class="form-label"><strong>Branch *</strong></label>
                                <select name="branch_id" id="branch_id" class="form-select" required>
                                     <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($branch->id); ?>" <?php echo e(old('branch_id') == $branch->id ? 'selected' : ''); ?>>
                                            <?php echo e($branch->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="UserID" class="form-label"><strong>User *</strong></label>
                                <select name="UserID" id="UserID" class="form-select" required>
                                     <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($user->UserID); ?>" <?php echo e(old('UserID') == $user->id ? 'selected' : ''); ?>>
                                            <?php echo e($user->FullName); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>

                        
                     </div>

                    <hr>
                    <h5>Departure Flight Details</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="FlightNoDeparture" class="form-label">Flight Number</label>
                                <input type="text" name="FlightNoDeparture" id="FlightNoDeparture" class="form-control" value="<?php echo e(old('FlightNoDeparture')); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="SectorDeparture" class="form-label">Sector</label>
                                <input type="text" name="SectorDeparture" id="SectorDeparture" class="form-control" value="<?php echo e(old('SectorDeparture')); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="FlightDateDeparture" class="form-label">Departure Date</label>
                                <input type="date" name="FlightDateDeparture" id="FlightDateDeparture" class="form-control" value="<?php echo e(old('FlightDateDeparture')); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="FlightTimeDeparture" class="form-label">Departure Time</label>
                                <input type="time" name="FlightTimeDeparture" id="FlightTimeDeparture" class="form-control" value="<?php echo e(old('FlightTimeDeparture')); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="FlightDateArrivalDeparture" class="form-label">Arrival Date</label>
                                <input type="date" name="FlightDateArrivalDeparture" id="FlightDateArrivalDeparture" class="form-control" value="<?php echo e(old('FlightDateArrivalDeparture')); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="FlightTimeArrivalDeparture" class="form-label">Arrival Time</label>
                                <input type="time" name="FlightTimeArrivalDeparture" id="FlightTimeArrivalDeparture" class="form-control" value="<?php echo e(old('FlightTimeArrivalDeparture')); ?>">
                            </div>
                        </div>
                    </div>

                    <hr>
                    <h5>Return Flight Details</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="FlightNoReturn" class="form-label">Flight Number</label>
                                <input type="text" name="FlightNoReturn" id="FlightNoReturn" class="form-control" value="<?php echo e(old('FlightNoReturn')); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="SectorReturn" class="form-label">Sector</label>
                                <input type="text" name="SectorReturn" id="SectorReturn" class="form-control" value="<?php echo e(old('SectorReturn')); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="FlightDateReturn" class="form-label">Departure Date</label>
                                <input type="date" name="FlightDateReturn" id="FlightDateReturn" class="form-control" value="<?php echo e(old('FlightDateReturn')); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="FlightDepartureTimeReturn" class="form-label">Departure Time</label>
                                <input type="time" name="FlightDepartureTimeReturn" id="FlightDepartureTimeReturn" class="form-control" value="<?php echo e(old('FlightDepartureTimeReturn')); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="FlightArrivalDateReturn" class="form-label">Arrival Date</label>
                                <input type="date" name="FlightArrivalDateReturn" id="FlightArrivalDateReturn" class="form-control" value="<?php echo e(old('FlightArrivalDateReturn')); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="FlightArrivalTimeReturn" class="form-label">Arrival Time</label>
                                <input type="time" name="FlightArrivalTimeReturn" id="FlightArrivalTimeReturn" class="form-control" value="<?php echo e(old('FlightArrivalTimeReturn')); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">Create PNR</button>
                            <a href="<?php echo e(route('pnr.index')); ?>" class="btn btn-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('template.tmp', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u790884004/domains/xtbooks.cloud/public_html/travel_pro/resources/views/pnr/create.blade.php ENDPATH**/ ?>