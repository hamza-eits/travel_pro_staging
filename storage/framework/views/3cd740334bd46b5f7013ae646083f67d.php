<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Umrah Voucher - XT BOOKS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .container {
            width: 850px;
            margin: auto;
            border: 1px solid #ccc;
            padding: 15px;
        }
        /* Header Section */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }
        .logo-section h1 {
            color: #0056b3;
            margin: 0;
            font-size: 28px;
            font-style: italic;
        }
        .contact-info {
            font-size: 10px;
            line-height: 1.4;
        }
        .qr-codes {
            display: flex;
            gap: 20px;
            text-align: center;
        }
        .qr-placeholder {
            width: 80px;
            height: 80px;
            background: #eee;
            border: 1px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Banner Bars */
        .title-bar {
            background-color: #add8e6;
            padding: 5px 10px;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }
        .status-box {
            background-color: #d1e7ff;
            border: 1px solid #0056b3;
            padding: 5px 25px;
            font-weight: bold;
            float: right;
        }

        /* Tables styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        th {
            background-color: #e2e3e5;
            border: 1px solid #aaa;
            padding: 4px;
            text-align: left;
            font-size: 10px;
        }
        td {
            border: 1px solid #aaa;
            padding: 4px;
            text-align: left;
        }
        .summary-row {
            background-color: #f8f9fa;
            text-align: center;
            font-weight: bold;
        }

        /* Section Icons */
        .section-header {
           display: flex;
            align-items: center;
            gap: 8px;
            background-color: #a9e4f3;
            padding: 5px 10px;
            border-left: 3px solid #00c5f7;
            margin-top: 20px;
            width: 37%;
            border-top-right-radius: 7px;
        }

        .section-title {
            font-size: 11px;
            font-weight: bold;
        }

        .pax-info {
            text-align: right;
            font-size: 9px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        /* Terms and Conditions */
        .terms {
            font-size: 9px;
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        .terms-en { width: 55%; }
        .terms-ar { width: 40%; text-align: right; direction: rtl; }
        
        .footer-line {
            margin-top: 50px;
            border-top: 1px solid #000;
            width: 30%;
            text-align: center;
        }

        .visa-logo {
            width: 70px;
            height: 50px;
            background: #fff;
            display: flex;
            align-items: center;      /* vertical center */
            justify-content: flex-start;  /* align left */
            padding-right: 30px;        /* optional: add some left padding */
        }

        .visa-logo img {
            height: 60px;
            width: auto;
            display: block;
            position: relative;
            top: 20px;   /* keep vertical offset */
        }

        .company-logo {
            width: 70px;
            height: 50px;
            border: 2px solid #000;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 6px;
            margin-bottom: 3px;
            padding-right: 25px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div class="logo-section">
            <div class="company-logo">
                    <img src="<?php echo e(asset('documents/'.$company->Logo)); ?>" height="40">
            </div>
            <div class="tagline">READY FOR THE FUTURE</div>
            <div class="company-details">
                <?php echo e($company->Address); ?><br>
                Phone #: <?php echo e($company->Contact); ?><br>
                Email: <?php echo e($company->Email ?? ''); ?> Web: <?php echo e($company->Website); ?>

            </div>
        </div>
        <div class="qr-codes">
            <div>
                <td width="10%"><?php echo QrCode::size(75)->generate(route('umrah_voucher_qrcode', $invoice_master->InvoiceMasterID)); ?>

            </div>
            <div class="visa-logo">
                <?php if($shirka && $shirka->logo): ?>
                    <img src="<?php echo e(asset('assets/visalogo/' . $shirka->logo)); ?>" alt="Visa Logo">
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div style="overflow: hidden; margin-bottom: 5px;">
        <div class="section-header" style="width: 300px; float: left;">
            <i class="fas fa-user fa-sm"></i>
            <span>Umrah Voucher</span>
        </div>
        <div class="status-box">
            <td width="15%" class="title-heading-round" align="center"><?php echo e($invoice_master->InvoiceStatus); ?></td>
        </div>
    </div>

    <table style="margin-bottom: 0.5rem;">
        <tr class="detail-heading" style="background: #e2e3e5;">
            <td>HV #: <?php echo e($invoice_master->InvoiceMasterID); ?></td>
            <td>Party : <?php echo e($invoice_master->PartyID); ?> - <?php echo e(Str::upper($invoice_master->party->PartyName)); ?></td>
            <td>Date: <?php echo e(date('d-m-Y h:i:s a')); ?></td>
            <!--<td>PNR: LNJ7PZ</td>-->
            <td>Package: <?php echo e($invoice_master->package->name ?? '-'); ?></td>
            </tr>
    </table>

    <table class="guest-table">
        <thead>
            <tr>
                <th>Sr #</th>
                <th>Guest Name</th>
                <th>Passport #</th>
                <th>D.O.B</th>
                <th>Visa #</th>
                <th>Date</th>
                <th>Rate</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $invoice_passanger; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($key + 1); ?></td>
                    <td style="font-weight: <?php echo e($item->relation_type == 'Head' ? 'bold' : 'normal'); ?>">
                        <?php echo e($item->passenger_name); ?>

                        (<?php echo e(substr($item->type,0,1)); ?>)
                        (<?php echo e($item->gender); ?>)
                        (<?php echo e($item->relation_type); ?>)
                    </td>
                    <td><?php echo e($item->passport_no); ?></td>
                    <td><?php echo e($item->dob); ?></td>
                    <td><?php echo e($item->visa_no); ?></td>
                    <td><?php echo e($item->visa_date); ?></td>
                    <td><?php echo e($item->visa_sale); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php if(isset($summary)): ?>
    
             <div class="pax-info">
                Adult: <?php echo e($summary['Adult']); ?> &nbsp;&nbsp;
                Child: <?php echo e($summary['Child']); ?> &nbsp;&nbsp;
                Infant: <?php echo e($summary['Infant']); ?> &nbsp;&nbsp;&nbsp;
                Total Pax: <?php echo e($summary['Total']); ?>

            </div>  
            <?php endif; ?>
            <!--<td align="center" width="135">Total: <?php echo e(number_format($invoice_passanger->sum('visa_sale'),2)); ?></td>-->
        </tbody>
    </table>

    <div class="section-header">
        <i class="fas fa-plane-departure fa-sm"></i>
            <span class="section-title">Flight Detail</span>
    </div>
    <table>
        <thead>
            <tr>
                <th>Flight #</th>
                <th>Sector</th>
                <th>Dep.Date</th>
                <th>Dep.Time</th>
                <th>Arr.Date</th>
                <th>Arr.Time</th>
            </tr>
        </thead>
        <tbody>
            <tr>
        <tr>
            <td><?php echo e($invoice_master->FlightNoDeparture); ?></td>
            <td><?php echo e($invoice_master->SectorDeparture); ?></td>
            <td><?php echo e($invoice_master->FlightDateDeparture); ?></td>
            <td><?php echo e($invoice_master->FlightTimeDeparture); ?></td>
            <td><?php echo e($invoice_master->FlightDateArrivalDeparture); ?></td>
            <td><?php echo e($invoice_master->FlightTimeArrivalDeparture); ?></td>
        </tr>
        <tr>
            <td><?php echo e($invoice_master->FlightNoReturn); ?></td>
            <td><?php echo e($invoice_master->SectorReturn); ?></td>
            <td><?php echo e($invoice_master->FlightDateReturn); ?></td>
            <td><?php echo e($invoice_master->FlightDepartureTimeReturn); ?></td>
            <td><?php echo e($invoice_master->FlightArrivalDateReturn); ?></td>
            <td><?php echo e($invoice_master->FlightArrivalTimeReturn); ?></td>
        </tr>
        </tbody>
    </table>

    <div class="section-header">
        <i class="fas fa-hotel fa-sm"></i>
        <span class="section-title">Hotel | Accommodation</span>
    </div>
    <table>
        <thead>
            <tr>
            <th>Sector / Route</th>
            <th>Vehicle</th>
            <th>Type</th>
            <th>Quantity</th>
            <th>Date</th>
            <th>Pickup Time</th>
            <th>Flight #</th>
            <th>Pickup From</th>
            <th>Destination</th>
            <th>BRN</th>
        </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $invoice_transport; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($item->Sector); ?></td>
                <td><?php echo e($item->VehicleType); ?></td>
                <td><?php echo e($item->VehicleStatus); ?></td>  
                <td><?php echo e($item->Quantity); ?></td>
                <td><?php echo e($item->TransportDate); ?></td>
                <td><?php echo e($item->PickupTime); ?></td>
                <td><?php echo e($item->Flight); ?></td>
                <td><?php echo e($item->PickFrom); ?></td>
                <td><?php echo e($item->DestinationTo); ?></td>
                <td><?php echo e($item->TCN); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <div class="section-header">
        <i class="fas fa-bus fa-sm"></i>
        <span class="section-title">Transportation</span>
    </div>
    <table>
        <thead>
            <tr>
            <th>Sector / Route</th>
            <th>Vehicle</th>
            <th>Type</th>
            <th>Quantity</th>
            <th>Date</th>
            <th>Pickup Time</th>
            <th>Flight #</th>
            <th>Pickup From</th>
            <th>Destination</th>
            <th>BRN</th>
        </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $invoice_transport; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($item->Sector); ?></td>
                <td><?php echo e($item->VehicleType); ?></td>
                <td><?php echo e($item->VehicleStatus); ?></td>
                <td><?php echo e($item->Quantity); ?></td>
                <td><?php echo e($item->TransportDate); ?></td>
                <td><?php echo e($item->PickupTime); ?></td>
                <td><?php echo e($item->Flight); ?></td>
                <td><?php echo e($item->PickFrom); ?></td>
                <td><?php echo e($item->DestinationTo); ?></td>
                <td><?php echo e($item->TCN); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <div class="terms">
        <div class="terms-en">
            <strong>Terms and Conditions:</strong>
            <ol>
                <li>I hereby agree to abide by the laws of the Kingdom of Saudi Arabia and to depart the Kingdom at the end of my travel package.</li>
                <li>I understand that I am not permitted to work in Saudi Arabia or overstay for the purpose of performing Hajj.</li>
                <li>If I/we wish to extend our package or require any additional services, we will arrange them only through the authorized agent and make payment directly to them.</li>
                <li>I/we acknowledge that if we fail to depart the Kingdom on the scheduled date, the agent is authorized to submit our tickets and related documents to the relevant authorities...</li>
            </ol>
        </div>
        <div class="terms-ar">
            <strong>الاقرار</strong>
            <ul style="list-style: none; padding: 0;">
                <li>أقر بأنني سألتزم بقوانين المملكة العربية السعودية، وسأغادر المملكة عند انتهاء مدة الباقة.</li>
                <li>وأفهم أنني غير مسموح لي بالعمل داخل المملكة العربية السعودية، أو البقاء بعد انتهاء الباقة لأداء فريضة الحج.</li>
            </ul>
        </div>
    </div>

    <div class="footer-line">
        Read, Understand By Mutammar
    </div>
</div>

</body>
</html><?php /**PATH /home/u790884004/domains/xtbooks.cloud/public_html/travel_pro/resources/views/umrah_invoice.blade.php ENDPATH**/ ?>