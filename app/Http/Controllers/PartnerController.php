<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\beneficiariesReport;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Jobs\SaveReportMedia;
use Illuminate\Support\Facades\Log;

class PartnerController extends Controller
{

    public function partnerUpdatePrivacyStatus(Request $request)
    {
        $validStatuses = ['Not Accepted', 'Accepted', 'Accepted, Do not Show Again'];

        if (!in_array($request->status, $validStatuses)) {
            return response()->json(['error' => 'Invalid status'], 400);
        }

        $userID = Auth::id();
        $user = User::find($userID);
        $user->privacyPolicyStatus = $request->status;
        $user->save();

        return response()->json(['success' => true]);
    }
    public function create()
    {
        $user = Auth::user();
        $userPrivacyStatus = $user->privacyPolicyStatus;

        return view('partner.CreateReport', compact('userPrivacyStatus'));
    }
    public function showBeneficiaryReports()
    {
        $userID = Auth::id();
        $reports = beneficiariesReport::where('reporterID', $userID)
            ->with('images')
            ->orderBy('beneficiariesReportID', 'desc')
            ->get();
        return view('partner.ViewSubmissions', compact('reports'));
    }
    public function storeBeneficiaryReports(Request $request)
    {
        // For pics and vis
        $request->validate([
            'disasterFiles.*' => 'nullable|mimes:jpeg,png,jpg,mp4,avi,mov,wmv,flv,mkv,webm,mpeg,ogv|max:25600', // Max 25MB
        ], [
            'disasterFiles.*.max' => 'Each image must not exceed 25MB.',
        ]);

        // Validation
        $request->validate([
            'disasterCategoryFinal' => 'required|string|max:50',
            'disasterName' => 'required|string|max:255',
            'reportContent' => 'required|string',
        ]);

        try {
            // Report
            $report = beneficiariesReport::create([
                'disasterCategory' => $request->disasterCategoryFinal,
                'disasterName' => $request->disasterName,
                'reportContent' => $request->reportContent,
                'reportCreatedAt' => Carbon::now()->toDateTimeString(),
                'reporterID' => Auth::id(),
            ]);

            if ($request->hasFile('disasterFiles')) {
                $filePaths = [];

                foreach ($request->file('disasterFiles') as $file) {
                    $filename = time() . '_' . $file->getClientOriginalName();

                    if (in_array($file->getClientOriginalExtension(), ['jpeg', 'png', 'jpg'])) {
                        $file->storeAs('report_images', $filename, 'public');
                        $storedPath = 'storage/report_images/' . $filename;
                    } else if (in_array($file->getClientOriginalExtension(), ['mp4', 'avi', 'mov', 'wmv', 'flv', 'mkv', 'webm', 'mpeg', 'ogv'])) {
                        $file->storeAs('report_videos', $filename, 'public');
                        $storedPath = 'storage/report_videos/' . $filename;
                    }

                    $filePaths[] = $storedPath;
                }

                SaveReportMedia::dispatch($report->beneficiariesReportID, $filePaths);
            }

            return redirect()->back()->with('success', 'Disaster Report Submitted Successfully');
        } catch (\Exception $e) {
            Log::info("Job error: {$e}");
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function profile()
    {
        return view('partner.Profile');
    }

    public function change_password()
    {
        return view('partner.ChangePassword');
    }

    public function view()
    {
        return view('partner.ViewSubmissions');
    }

    public function privacy_policy()
    {
        return view('partner.PrivacyPolicy');
    }
}
