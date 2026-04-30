<!DOCTYPE html>
<html>
<head>
    <title>Payment Invoice</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 40px;
            background-color: #f8f9fa;
            text-align: center;
        }

        .invoice-box {
            background: #ffffff;
            max-width: 700px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            color: #333;
        }

        h2 {
            color: #4a148c;
            margin-bottom: 30px;
        }

        p {
            font-size: 16px;
            margin: 10px 0;
        }

        .highlight {
            color: #388e3c;
            font-weight: bold;
        }

        .invoice-footer {
            margin-top: 30px;
            font-size: 14px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <h2>Payment Invoice</h2>
        <p><strong>Student:</strong> <span class="highlight"><?php echo e($student->fullNameInEnglish); ?></span></p>
        <p><strong>Mobile:</strong> <span class="highlight"><?php echo e($transaction->payment_mobile); ?></span></p>
        <p><strong>Transaction ID:</strong> <span class="highlight"><?php echo e($transaction->transaction_id); ?></span></p>
        <p><strong>Amount Paid:</strong> <span class="highlight"><?php echo e(number_format($transaction->payment_amount, 2)); ?> Tk</span></p>
        <p><strong>Remaining Due:</strong> <span class="highlight"><?php echo e(number_format($transaction->due_amount, 2)); ?> Tk</span></p>
        <p><strong>Date:</strong> <span class="highlight"><?php echo e(\Carbon\Carbon::parse($transaction->created_at)->format('d M Y, h:i A')); ?></span></p>
    </div>

    <script>
        window.onload = function () {
            window.print();
        }
    </script>
</body>
</html>
<?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/admission//invoice.blade.php ENDPATH**/ ?>