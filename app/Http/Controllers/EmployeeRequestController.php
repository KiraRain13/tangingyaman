<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OvertimeRequest;
use App\Models\LeaveRequest;
use App\Jobs\SaveRequestMedia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use \Illuminate\Support\Facades\Mail;
use \App\Mail\LeaveRequestMail;
use \App\Mail\OvertimeRequestMail;

class EmployeeRequestController extends Controller
{
    public function display_calendar_events()
    {
        $employee = Auth::user();

        if ($employee->role === 'admin') {
            $leaveRequests = LeaveRequest::where('status', 'Approved')->get();
        } else {
            $leaveRequests = LeaveRequest::where('userID', $employee->userID)->where('status', 'Approved')->get();
        }

        $events = $leaveRequests->map(function ($leaveRequest) {

            switch ($leaveRequest->requestType) {
                case "Sick Leave":
                    $type = "SL - ";
                    $color = "#6BAD55";
                    break;
                case "Vacation Leave":
                    $type = "VL - ";
                    $color = "#E0B856";
                    break;
                case "Leave Without Pay":
                    $type = "LWP - ";
                    $color = "#8B0000";
                    break;
                case "Maternity Leave":
                    $type = "ML - ";
                    $color = "#ff334d";
                    break;
                case "Paternity Leave":
                    $type = "PL - ";
                    $color = "#3341ff";
                    break;
            }

            return [
                'title' => $type . ' ' . $leaveRequest->employee->firstName . ' ' . $leaveRequest->employee->lastName,
                'start' => \Carbon\Carbon::parse($leaveRequest->dateRangeStart)->startOfDay(),
                'end' => \Carbon\Carbon::parse($leaveRequest->dateRangeEnd)->addDay()->endOfDay(),
                'allDay' => true,
                'backgroundColor' => $color,
                'borderColor' => $color,
                'textColor' => '#ffffff'
            ];
        });

        return response()->json($events);
    }

    public function check_leave_credits(Request $request)
    {
        if ($request->requestType !== "Sick Leave" && $request->requestType !== "Vacation Leave") {
            $insufficientBalance = false;
        } else {
            $insufficientBalance = false;

            $user = DB::table('tbl_employee_leave_credits')->where('userID', Auth::user()->userID)->first();

            if ($request->requestType === "Sick Leave") {
                $leaveCredits = $user->sickLeaveCredit - $user->sickLeaveAvailed;
            } elseif ($request->requestType === "Vacation Leave") {
                $leaveCredits = $user->vacationLeaveCredit - $user->vacationLeaveAvailed;
            }

            $start = \Carbon\Carbon::parse($request->dateRangeStart);
            $end = \Carbon\Carbon::parse($request->dateRangeEnd);

            $totalDays = $start->diffInDays($end, true) + 1;

            if ($request->has('start_isHalf')) {
                $totalDays -= 0.5;
            }

            if ($request->has('end_isHalf')) {
                $totalDays -= 0.5;
            }

            if ($leaveCredits < $totalDays) {
                $insufficientBalance = true;
            }
        }

        return response()->json(['insufficientBalance' => $insufficientBalance]);
    }

    public function store_leave_request(Request $request)
    {
        $fileCount = $request->hasFile('attachments') ? count($request->file('attachments')) : 0;

        if ($fileCount > 5) {
            return back()->withErrors(['attachments' => 'You can only upload a maximum of 5 files.']);
        }

        $validatedData = $request->validate([
            'requestType' => 'required',
            'dateRangeStart' => 'required|date|before_or_equal:dateRangeEnd',
            'dateRangeEnd' => 'required|date|after_or_equal:dateRangeStart',
            'requestorMessage' => 'required',
            'attachments' => 'nullable|array',
            'attachments.*' => 'mimes:jpeg,png,jpg,pdf,gif|max:10240',
        ]);

        $validatedData['userID'] = Auth::user()->userID;

        if (Auth::user()->role === "admin") {
            $adminLeaveCredits = DB::table('tbl_employee_leave_credits')->where('userID', Auth::user()->userID);

            $validatedData['status'] = "Approved";
            $validatedData['adminMessage'] = "Approved.";

            $start = \Carbon\Carbon::parse($request->dateRangeStart);
            $end = \Carbon\Carbon::parse($request->dateRangeEnd);

            $totalDays = $start->diffInDays($end, true) + 1;

            if ($request->has('start_isHalf')) {
                $totalDays -= 0.5;
            }

            if ($request->has('end_isHalf')) {
                $totalDays -= 0.5;
            }

            if ($request->requestType === "Sick Leave") {
                $adminLeaveCredits->increment('sickLeaveAvailed', $totalDays);
            } elseif ($request->requestType === "Vacation Leave") {
                $adminLeaveCredits->increment('vacationLeaveAvailed', $totalDays);
            }

            $adminLeaveCredits->update(['updated_at' => now()]);
        }

        $validatedData['start_isHalf'] = $request->has('start_isHalf');
        $validatedData['end_isHalf'] = $request->has('end_isHalf');
        $leaveRequest = LeaveRequest::create($validatedData);

        if ($request->hasFile('attachments')) {
            $filePaths = [];

            foreach ($request->file('attachments') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();

                $file->storeAs('request_attachments', $filename, 'public');
                $storedPath = 'storage/request_attachments/' . $filename;

                $filePaths[] = $storedPath;
            }

            SaveRequestMedia::dispatch($leaveRequest->requestID, $filePaths);
        }

        return back()->with('status', 'create-success');
    }

    public function approve_leave_request(Request $request)
    {
        $leaveRequest = LeaveRequest::where('requestID', $request->requestID)->firstOrFail();

        $leaveRequest->update([
            'status' => 'Approved',
            'adminMessage' => 'Leave request approved.'
        ]);

        $leaveCredits = DB::table('tbl_employee_leave_credits')->where('userID', $request->userID);

        if ($request->requestType === "Sick Leave") {
            $leaveCredits->increment('sickLeaveAvailed', $request->cost);
        } elseif ($request->requestType === "Vacation Leave") {
            $leaveCredits->increment('vacationLeaveAvailed', $request->cost);
        }

        $leaveCredits->update(['updated_at' => now()]);

        Mail::to($leaveRequest->employee->user)->queue(
            new LeaveRequestMail($leaveRequest)
        );

        return back()->with('status', 'approve-success');
    }

    public function deny_leave_request(Request $request)
    {
        $leaveRequest = LeaveRequest::where('requestID', $request->requestID)->firstOrFail();

        $leaveRequest->update([
            'status' => 'Denied',
            'adminMessage' => $request->adminMessage
        ]);

        Mail::to($leaveRequest->employee->user)->queue(
            new LeaveRequestMail($leaveRequest)
        );

        return back()->with('status', 'deny-success');
    }

    public function store_overtime_request(Request $request)
    {
        $validatedData = $request->validate([
            'overtimeDate' => 'required',
            'overtimeRangeStart' => 'required',
            'overtimeRangeEnd' => 'required',
            'requestorMessage' => ''
        ]);

        $validatedData['userID'] = Auth::user()->userID;

        if (Auth::user()->role === "admin") {
            $validatedData['status'] = "Approved";
            $validatedData['adminMessage'] = "Approved.";
        }

        OvertimeRequest::create($validatedData);

        return back()->with('status', 'create-success');
    }

    public function approve_overtime_request(Request $request)
    {
        $overtimeRequest = OvertimeRequest::where('id', $request->id)->firstOrFail();

        $overtimeRequest->update([
            'status' => 'Approved',
            'adminMessage' => 'Overtime request approved.'
        ]);

        Mail::to($overtimeRequest->employee->user)->queue(
            new OvertimeRequestMail($overtimeRequest)
        );

        return back()->with('status', 'approve-success');
    }

    public function deny_overtime_request(Request $request)
    {
        $overtimeRequest = OvertimeRequest::where('id', $request->id)->firstOrFail();

        $overtimeRequest->update([
            'status' => 'Denied',
            'adminMessage' => $request->adminMessage
        ]);

        Mail::to($overtimeRequest->employee->user)->queue(
            new OvertimeRequestMail($overtimeRequest)
        );

        return back()->with('status', 'deny-success');
    }
}
