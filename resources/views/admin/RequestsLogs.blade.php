@extends('layout/AdminLayout')

@section('title', 'Employee Requests Logs')

@section('content')
<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">

<!--bootstrap datepicker css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
<!-- jsPDF library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<!-- jsPDF autoTable plugin -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.14/jspdf.plugin.autotable.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

<div class="container-fluid card-container m-0 p-0">
    <!-- header -->
    <div class="card shadow-sm header-card">
        <div class="d-flex card-body align-items-center justify-content-between">
            <h3 class="mb-0">Employee Requests Logs</h3>
        </div>
    </div>

    <!-- employee requests logs table -->
    <div class="card content-card mt-4 mb-4">
        <div class="card-body">
            <div class="row g-2 align-items-end mb-3 ms-2">
                <div class="col-md-3">
                    <label for="employee" class="form-label mb-1 fw-semibold ps-1">Employee</label>
                    <select id="employee" class="form-control">
                        <option value="" disabled selected>Select Employee</option>
                        @foreach ($employees as $employee)
                        <option value="{{ $employee->firstName }} {{ $employee->lastName }}">
                            {{ $employee->firstName }} {{ $employee->lastName }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="start-date" class="mb-1 fw-semibold">Start Date</label>
                    <input type="date" id="start-date" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="end-date" class="mb-1 fw-semibold">End Date</label>
                    <input type="date" id="end-date" class="form-control">
                </div>
                <div class="col-md-3 d-flex gap-1">
                    <button id="filter" class="btn custom-btn-blue">Filter</button>
                    <button id="clear" class="btn btn-secondary btn-sm rounded-2">Clear</button>
                    <button id="generate-pdf" class="btn btn-yellow">Generate PDF</button>
                </div>
                <span class="ps-2 ms-1 text-muted">Note: Filtering by date only works when an employee is selected. If no employee is selected, all logs are shown.</span>
            </div>

            <div class="table-responsive">
                <table id="requestsLogs" class="table" width="100%">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th style="width: 250px;">Date</th>
                            <th>Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($leaveRequests as $leave)
                        @php
                        $name = $leave->employee->firstName . ' ' . $leave->employee->lastName;
                        $start = \Carbon\Carbon::parse($leave->dateRangeStart);
                        $end = \Carbon\Carbon::parse($leave->dateRangeEnd);
                        $range = $start->format('F j, Y') . ($start != $end ? ' to ' . $end->format('F j, Y') : '');

                        $isHalfDay = $leave->start_isHalf && $start == $end; // single day with half
                        $range .= $isHalfDay ? ' (Half Day)' : '';
                        @endphp
                        <tr>
                            <td>{{ $name }}</td>
                            <td>{{ $leave->requestType }}</td>
                            <td style="width: 300px;">{{ $range }}</td>
                            <td>{{ $leave->requestorMessage ?? 'N/A' }}</td>
                        </tr>
                        @endforeach


                        @foreach ($overtimeRequests as $ot)
                        @php
                        $name = $ot->employee->firstName . ' ' . $ot->employee->lastName;
                        $date = \Carbon\Carbon::parse($ot->overtimeDate); // overtime date
                        $start = \Carbon\Carbon::parse($ot->overtimeRangeStart)->isoFormat('h:mm A');
                        $end = \Carbon\Carbon::parse($ot->overtimeRangeEnd)->isoFormat('h:mm A');
                        $range = $date->format('F j, Y') . ' (' . $start . ' to ' . $end . ')';
                        @endphp
                        <tr>
                            <td>{{ $name }}</td>
                            <td>Overtime</td>
                            <td>{{ $range }}</td>
                            <td>{{ $ot->requestorMessage }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        const table = $('#requestsLogs').DataTable();

        function parseDateFromString(dateStr) {
            const parsed = Date.parse(dateStr);
            return isNaN(parsed) ? null : new Date(parsed);
        }

        $('#filter').on('click', function() {
            $.fn.dataTable.ext.search = [];

            $.fn.dataTable.ext.search.push(function(settings, data) {
                const employeeInput = $('#employee').val()?.toLowerCase() || '';
                const startDate = $('#start-date').val();
                const endDate = $('#end-date').val();

                const rowEmployee = data[0].toLowerCase();
                const dateRange = data[2];

                // date range in leave and ot
                const rangeParts = dateRange.includes(' to ') ?
                    dateRange.split(' to ') : [dateRange];

                let start = parseDateFromString(rangeParts[0].trim());

                // try to find second part if exists (like in leave)
                let end = parseDateFromString((rangeParts[1] || rangeParts[0]).split(' (')[0].trim());

                //  overtime format: "April 20, 2025 (8:00 AM to 10:00 AM)"
                if (!end || isNaN(end.getTime())) {
                    const dateOnly = dateRange.split(' (')[0].trim();
                    start = parseDateFromString(dateOnly);
                    end = start;
                }

                const inputStart = startDate ? new Date(startDate + 'T00:00:00') : null;
                const inputEnd = endDate ? new Date(endDate + 'T23:59:59') : null;

                const matchesEmployee = !employeeInput || rowEmployee.includes(employeeInput);
                const overlapsDate = (!inputStart || end >= inputStart) && (!inputEnd || start <= inputEnd);

                return matchesEmployee && overlapsDate;
            });

            table.draw();
        });

        $('#clear').on('click', function() {
            $('#employee').val('');
            $('#start-date').val('');
            $('#end-date').val('');
            $.fn.dataTable.ext.search = [];
            table.search('').columns().search('').draw();
        });

        // pdf export
        $('#generate-pdf').on('click', function() {
            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF();

            const employeeRaw = $('#employee').val()?.trim() || '';
            const employeeSanitized = employeeRaw ? employeeRaw.replace(/\s+/g, '_') : 'All_Employees';
            const startDate = $('#start-date').val();
            const endDate = $('#end-date').val();

            // filename and title
            let title = 'Employee Requests Logs';
            if (employeeRaw) title += ` for ${employeeRaw}`;
            if (startDate && endDate) {
                title += ` (${startDate} to ${endDate})`;
            } else if (startDate) {
                title += ` (from ${startDate})`;
            } else if (endDate) {
                title += ` (until ${endDate})`;
            }

            let filename = 'Requests_Logs';
            if (employeeSanitized) filename += `_${employeeSanitized}`;
            if (startDate && endDate) filename += `_${startDate}_to_${endDate}`;
            else if (startDate) filename += `_from_${startDate}`;
            else if (endDate) filename += `_until_${endDate}`;
            filename += '.pdf';

            // title
            doc.setFontSize(16);
            doc.setFont('helvetica', 'bold');
            doc.setTextColor(255, 213, 2);
            const pageWidth = doc.internal.pageSize.width;
            const titleLines = doc.splitTextToSize(title, pageWidth - 40);
            doc.text(titleLines, pageWidth / 2, 20, {
                align: 'center'
            });

            // line under title
            const afterTitleY = 20 + (titleLines.length * 8);
            doc.setDrawColor(255, 213, 2);
            doc.setLineWidth(1);
            doc.line(14, afterTitleY, pageWidth - 14, afterTitleY);

            // visible table data
            const rows = [];
            table.rows({
                filter: 'applied'
            }).every(function() {
                const data = this.data();
                rows.push([data[0], data[1], data[2], data[3]]);
            });

            doc.autoTable({
                startY: afterTitleY + 5,
                head: [
                    ['Name', 'Type', 'Date', 'Reason']
                ],
                body: rows,
                styles: {
                    fontSize: 9,
                    cellPadding: {
                        top: 3,
                        right: 2,
                        bottom: 3,
                        left: 2
                    },
                    textColor: [0, 0, 0],
                    lineWidth: 0.3,
                    lineColor: [255, 255, 255],
                    halign: 'left',
                },
                headStyles: {
                    fillColor: [255, 213, 2],
                    textColor: [255, 255, 255],
                    fontStyle: 'bold',
                    halign: 'center',
                    fontSize: 10,
                    textTransform: 'uppercase',
                },
                alternateRowStyles: {
                    fillColor: [245, 245, 245],
                },
                margin: {
                    top: 20
                },

                columnStyles: {
                    0: {
                        cellWidth: 40
                    },
                    1: {
                        cellWidth: 25
                    },
                    2: {
                        cellWidth: 60
                    },
                    3: {
                        cellWidth: 'auto'
                    },
                },
            });

            // footer
            doc.setFontSize(10);
            doc.setFont('helvetica', 'normal');
            doc.setTextColor(85, 85, 85);
            const footer = '© 2025 Bayanihan Portal. All rights reserved.';
            const footerWidth = doc.getTextWidth(footer);
            doc.text(footer, (pageWidth - footerWidth) / 2, doc.autoTable.previous.finalY + 15);

            doc.save(filename);
        });
    });
</script>
@endsection