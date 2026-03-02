<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Monthly Transaction Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 5px; text-align: right; }
        th { background-color: #eee; }
        td.left { text-align: left; }
        .total { font-weight: bold; }
        h2, p { text-align: center; }
    </style>
</head>
<body>
    <h2>Monthly Transaction Report</h2>
    <p>{{ date('F', mktime(0,0,0,$month,1)) }} {{ $year }}</p>

    <table>
        <thead>
            <tr>
                <th>Client Name</th>
                <th>Account No.</th>
                <th>Disbursement</th>
                <th>Payments</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reportData as $row)
            <tr>
                <td class="left">{{ $row['client_name'] }}</td>
                <td class="left">{{ $row['account_no'] }}</td>
                <td>{{ number_format($row['disbursement'],2) }}</td>
                <td>{{ number_format($row['payments'],2) }}</td>
            </tr>
            @endforeach
            <tr class="total">
                <td colspan="2" class="left">Total</td>
                <td>{{ number_format($totalDisbursement,2) }}</td>
                <td>{{ number_format($totalPayments,2) }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
