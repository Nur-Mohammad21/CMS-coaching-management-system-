<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Data Pdf </title>
    <style>
        body {
            font-size: 12px;
            margin: 0; /* Remove default body margin */
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .label {
            width: 48%;
            border: 1px dashed black; /* Dashed border for cutting */
            padding: 10px;
            box-sizing: border-box;
            vertical-align: top;
            position: relative;
        }

        .header {
            font-weight: bold;
            text-align: left;
            margin-bottom: 5px;
            border-bottom: 1px solid black;
            padding-bottom: 5px;
        }

        .receiver {
            font-weight: bold;
            color: #d9534f;
        }

        .content p {
            margin: 2px 0;
        }

        /* Scissor icon on the top left */
        .scissors {
            position: absolute;
            top: -10px;
            left: -10px;
            font-size: 14px;
            background: white;
            padding: 2px;
        }

        /* Dashed cutting line between rows */
        .cut-line {
            border-top: 1px dashed black;
            text-align: center;
            padding-top: 5px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <table>
        @foreach(array_chunk($users, 2) as $row)
            <tr>
                @foreach($row as $key => $user)
                    <td class="label">
                        <div class="header">
                            <strong>Sender: ENSINER</strong> <br>
                            <span class="receiver">Receiver-{{ $loop->parent->index * 2 + $loop->index + 1 }}</span>
                        </div>
                        <div class="content">
                            <p>Name: {{ $user['name'] ?? '' }}</p>
                            <p>House No: {{ $user['house'] ?? '' }}</p>
                            <p>Post Office: {{ $user['post_office'] ?? '' }}</p>
                            <p>Thana: {{ $user['thana'] ?? '' }}</p>
                            <p>District: {{ $user['district'] ?? '' }}</p>
                            <p>Contact No: {{ $user['phone'] ?? '' }}</p>
                            <p>Alternate No: {{ $user['others_phone'] ?? '' }}</p>
                        </div>
                    </td>
                @endforeach

                @if(count($row) < 2)
                    <td class="label"></td> <!-- Empty column for uneven rows -->
                @endif
            </tr>
            <tr>
                <td colspan="2" class="cut-line"> <span class="scissors"></span> --- Cut Here --- </td>
            </tr>
        @endforeach
    </table>
</body>
</html>