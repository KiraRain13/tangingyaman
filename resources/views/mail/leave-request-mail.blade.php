<body style="margin: 0; padding: 0; font-family: Helvetica, Arial, sans-serif; background: #f4f4f4; color: #444; line-height: 1.6;">

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0"
        style="padding: 40px 0; width: 100%; background: #f4f4f4; text-align: center;">
        <tr>
            <td>
                <table role="presentation" cellspacing="0" cellpadding="0"
                    style="max-width: 600px; width: 100%; background: #ffffff; 
                              border-radius: 8px; box-shadow: 0 8px 18px rgba(0, 0, 0, 0.1); 
                              padding: 35px; margin: 0 auto; text-align: left; 
                              border: 1px solid #ddd;">
                    <tr>
                        <td style="padding: 30px 35px; border-bottom: 2px solid #FFD700;">
                            <div style="display: flex; align-items: center; gap: 12px; justify-content: center;">
                                <div style="text-align: center; margin: 0 auto;">
                                    <h1 style="font-size: 28px; color: #333; margin: 0; text-align: center; line-height: 0.9;">
                                        <span style="font-weight: bold;">TANGING YAMAN FOUNDATION</span><br>
                                        <span style="font-size: 16px; color: #555; font-weight: normal;">Bayanihan Portal</span>
                                    </h1>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 40px 35px; text-align: center;">
                            @php
                            $start = \Carbon\Carbon::parse($leaveRequest->dateRangeStart);
                            $end = \Carbon\Carbon::parse($leaveRequest->dateRangeEnd);

                            $dateRange = $start->isSameDay($end) ? $start->format('F j, Y') : $start->format('F j, Y') . ' to ' . $end->format('F j, Y');
                            @endphp

                            <div style="text-align: justify;">
                                <p style="font-size: 16px; color: #555; margin: 20px 0;">
                                    Your {{ $leaveRequest->requestType }} request for {{ $dateRange }} has been {{ strtolower($leaveRequest->status) }}.
                                </p>
                            </div>

                            <div style="text-align: center; margin: 30px 0;">
                                <a href="{{ url('/employee/leave-requests') }}"
                                    style="display: inline-block; padding: 12px 28px; font-size: 13px; color: #fff; background: #FFD700; 
                                          text-decoration: none; font-weight: 600; border-radius: 6px; 
                                          box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); 
                                          transition: transform 0.2s;">
                                    View Leave Request Details
                                </a>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 25px 35px; font-size: 14px; color: #888; border-top: 2px solid #FFD700; text-align: center;">
                            © 2025 Bayanihan Portal. All rights reserved.<br>
                            <a href="http://127.0.0.1:8000" style="color: #555; text-decoration: none;">Visit the portal</a>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>