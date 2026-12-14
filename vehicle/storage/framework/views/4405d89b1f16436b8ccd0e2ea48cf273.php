<?php # [BlazeVersion]:{v3} ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Temporary Vehicle Pass - <?php echo e($temporaryVisitor->vehicle_plate); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 32px;
            background: #f7f2e8;
            color: #35101a;
            font-family: 'Outfit', sans-serif;
        }

        .receipt {
            max-width: 680px;
            margin: 0 auto;
            padding: 32px;
            background: white;
            border: 1px solid #e8dfce;
            border-radius: 20px;
            box-shadow: 0 12px 30px #35101a14;
        }

        .logo {
            display: block;
            width: 240px;
            height: 104px;
            margin: 0 auto 20px;
            object-fit: contain;
        }

        .head {
            padding-bottom: 16px;
            text-align: center;
            border-bottom: 2px solid #d9b451;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 24px;
        }

        .label {
            color: #766a6d;
            font-size: 11px;
            text-transform: uppercase;
        }

        .value {
            margin-top: 4px;
            font-weight: 700;
        }

        img.qr {
            display: block;
            width: 240px;
            height: 240px;
            margin: 24px auto;
        }

        .actions {
            margin-top: 24px;
            text-align: center;
        }

        button {
            padding: 12px 18px;
            color: white;
            background: #800000;
            border: 0;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
        }

        @media print {
            body {
                padding: 0;
                background: white;
            }

            .receipt {
                border: 0;
                box-shadow: none;
            }

            .actions {
                display: none;
            }
        }
    </style>
</head>
<body>
    <main class="receipt">
        <img class="logo" src="<?php echo e(asset('images/logo.png')); ?>" alt="TsekQR logo">

        <div class="head">
            <h1 style="margin: 8px 0 0;">Temporary Vehicle Pass</h1>
            <p style="color: #766a6d;">Present this QR code at campus vehicle verification.</p>
        </div>

        <img
            class="qr"
            src="<?php echo e(route('temporary-visitor.qr', $temporaryVisitor)); ?>"
            alt="Temporary vehicle QR code"
        >

        <div class="grid">
            <div>
                <div class="label">Vehicle owner</div>
                <div class="value"><?php echo e($temporaryVisitor->owner_name); ?></div>
            </div>
            <div>
                <div class="label">Owner contact</div>
                <div class="value"><?php echo e($temporaryVisitor->owner_contact ?: '—'); ?></div>
            </div>
            <div>
                <div class="label">Reason for visit</div>
                <div class="value"><?php echo e($temporaryVisitor->reason_for_visit); ?></div>
            </div>
            <div>
                <div class="label">Vehicle plate</div>
                <div class="value"><?php echo e($temporaryVisitor->vehicle_plate); ?></div>
            </div>
            <div>
                <div class="label">Vehicle type</div>
                <div class="value"><?php echo e($temporaryVisitor->vehicle_type); ?></div>
            </div>
            <div>
                <div class="label">Make and model</div>
                <div class="value">
                    <?php echo e(trim($temporaryVisitor->vehicle_make.' '.$temporaryVisitor->vehicle_model) ?: '—'); ?>

                </div>
            </div>
            <div>
                <div class="label">Color</div>
                <div class="value"><?php echo e($temporaryVisitor->vehicle_color ?: '—'); ?></div>
            </div>
            <div>
                <div class="label">Issued by</div>
                <div class="value"><?php echo e($temporaryVisitor->issuer->name); ?></div>
            </div>
            <div>
                <div class="label">Valid from</div>
                <div class="value"><?php echo e($temporaryVisitor->valid_from->format('M d, Y h:i A')); ?></div>
            </div>
            <div>
                <div class="label">Expires</div>
                <div class="value"><?php echo e($temporaryVisitor->expires_at->format('M d, Y h:i A')); ?></div>
            </div>
        </div>

        <div class="actions">
            <button onclick="window.print()">Print / Save as PDF</button>
        </div>
    </main>
</body>
</html>
<?php /**PATH C:\Users\Username\Desktop\proj\vehicle\vehicle\resources\views/security-dashboard/temporary-visitor-receipt.blade.php ENDPATH**/ ?>