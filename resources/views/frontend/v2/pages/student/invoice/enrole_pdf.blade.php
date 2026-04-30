<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f4f4;
        }

        .invoice {
            max-width: 800px;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #f1eaea;
            padding-bottom: 10px;
        }

        .header h1 {
            font-size: 28px;
            color: #666;
        }

        .header .logo {
            text-align: right;
        }

        .header .logo img {
            width: 50px;
        }

        .details {
            margin-top: 20px;
        }

        .details div {
            margin-bottom: 10px;
        }

        .details span {
            display: inline-block;
            margin-bottom: 5px;
            color: #666;
        }

        .details .from-to {
            display: flex;
            justify-content: space-between;
        }

        .table {
            margin-top: 20px;
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            border: 1px solid #f1eaea;
            padding: 10px;
            text-align: left;
        }

        .table th {
            background: #f8f4f4;
            color: #666;
        }

        .table td {
            color: #333;
        }

        .footer {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer .notes {
            flex: 1;
        }

        .footer .signature {
            flex: 1;
            text-align: right;
        }

        .footer .signature div {
            margin-top: 50px;
        }

        .footer .thanks {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }

    </style>
</head>
<body>
    <div class="invoice">
        <div style="width: 100%; display: table; font-size: 12px;">
            <div style="display: table-row;">
                <!-- Left Content -->
                <div style="display: table-cell; width: 50%; text-align: left; vertical-align: top;">
                    <h1>Invoice</h1>
                    <span>{{ $data['invoice']['payment']['created_at']->format('d-M-y / h:s a') }}</span>
                </div>
                <!-- Right Content -->
                <div style="display: table-cell; width: 50%; text-align: right; vertical-align: top;">
                    <img src="https://ensiner.com/images/4jfH394mwe6cFlPNWwcVKAJuu8gg3XaqJFbYit4n.png" style="height: 80px; width: auto !important;">
                    <h1 style="margin-top: 0px;">Approved</h1>
                </div>
            </div>
        </div>

        <div class="details">

            <div style="width: 100%; display: table;">
                <div style="display: table-row;">

                    <div style="display: table-cell; width: 50%; text-align: left; vertical-align: top; font-size: 10px;">
                        <span>BILL TO:</span>
                             <p>Name :  {{ $data['user']['name'] }}  </p>
                            <p> Student ID :   {{ $data['user']['unique_id'] }} </p>
                            <p> Phone : {{ $data['user']['phone'] }} </p>
                            <p> Email : {{ $data['user']['email'] }} </p>
                            <p> College :  {{ $data['user']['college'] }} </p>
                          <p>

                    </div>

                    <div style="display: table-cell; width: 50%; text-align: right; vertical-align: top; font-size: 10px;">
                        <p><strong>Date:</strong> {{ $data['invoice']['payment']['created_at']->format('d-M-y / h:s a') }}<br>
                            <strong>Invoice No.:</strong> {{ $data['payment']['unique_id'] ?? "Invoice No"}} </p>
                    </div>
                </div>
            </div>

        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody style="font-size: 10px !important;">

                <tr>
                    <td>{{ $data['course']['title'] ?? 'Course Name'}}  </td>
                    <td>1</td>
                    <td> {{ $data['course']['full_course_fee'] ?? 'Course Name'}} TK</td>
                    <td> {{ $data['course']['full_course_fee'] ?? 'Course Name'}} TK</td>
                </tr>
                <tr>
                    <td colspan="3" style="text-align: right;"><strong>Total Amount</strong></td>
                    <td><strong>{{ $data['course']['full_course_fee'] ?? 'Course Name'}} TK</strong></td>
                </tr>
                @if( $data['payment']['discount'])
                <tr>
                    <td colspan="3" style="text-align: right;"><strong>Discount</strong></td>
                    <td><strong> {{ $data['payment']['discount'] ?? ""}} TK</strong></td>
                </tr>
                @endif
                <tr>
                  <td colspan="3" style="text-align: right;"><strong>Payble Amount</strong></td>
                  <td><strong> {{ $data['payment']['amount'] ?? "Payment method"}} TK </strong></td>
              </tr>
            
            </tbody>
            
          </table>

        <div class="footer">
            <div class="notes">
                <p><strong>Payment Method:</strong><br>
                    {{ $data['payment']['method'] ?? ""}}<br>
                    Payment Number : {{ $data['payment']['number'] ?? ""}} <br>
                    Transition ID: {{ $data['payment']['transition_id'] ?? ""}}</p>
            </div>

            <div class="signature">
                <p>______________________</p>
                <div>
                    Date &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Signature
                </div>
            </div>
        </div>

        <div class="thanks" style="text-align: left;">
            <p>Thank you!</p>
           <span style="font-weight: bold; font-size: 18px;"> Ensiner Educare </span> <br>
            Corporate office: Green Road, Farmgate, Dhaka-1205. <br>
            Mobile: +8801716-993830, +8801614-243042, +8801714-243042, <br>
            URL: https://ensiner.com Facebook Page : Ensiner Educare

        </div>
    </div>
</body>
</html>
