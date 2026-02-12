<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Beneficiaries Report</title>

    <style>
        body {
            font-family: Helvetica, Arial, sans-serif;
            margin: 20px;
            padding: 20px;
            border: 1px solid #ddd;
            background-color: #fff;
        }

        .header {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            padding: 10px 0;
            margin-bottom: 20px;
            border-bottom: 3px solid #ffd502;
            color: #ffd502;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
            font-size: 14px;
        }

        .report-table th {
            background-color: #ffd502;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            width: 280px;
        }

        .content-box {
            padding: 15px;
            border-left: 4px solid #ffd502;
            background-color: #f8f9fa;
            margin-top: 20px;
            font-size: 14px;
            line-height: 1.6;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #555;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        Beneficiaries Report
    </div>

    <table class="report-table">
        <tr>
            <th>Report ID</th>
            <td>{{ $beneficiariesReportID }}</td>
        </tr>
        <tr>
            <th>Partner Name</th>
            <td>{{ $partnerName }}</td>
        </tr>
        <tr>
            <th>Partner Email</th>
            <td>{{ $email }}</td>
        </tr>
        <tr>
            <th>Handler Name</th>
            <td>{{ $handlerName }}</td>
        </tr>
        <tr>
            <th>Report Created At</th>
            <td>{{ \Carbon\Carbon::parse($reportCreatedAt)->format('F j, Y') }}</td>
        </tr>
        <tr>
            <th>Disaster Category</th>
            <td>{{ $disasterCategory }}</td>
        </tr>
        <tr>
            <th>Disaster Name</th>
            <td>{{ $disasterName }}</td>
        </tr>
    </table>

    <div class="content-box">
        <strong>Report Content:</strong>
        <p>{{ $reportContent }}</p>
    </div>

    <div class="footer">
        © 2025 Bayanihan Portal. All rights reserved.
    </div>
</body>

</html>