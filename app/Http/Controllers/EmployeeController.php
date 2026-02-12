<?php

namespace App\Http\Controllers;

use App\Jobs\SavePostMedia;
use App\Models\beneficiariesReport;
use App\Models\UserExperienceReport;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Guest;
use App\Models\LeaveRequest;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use App\Models\OvertimeRequest;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
// use App\Models\User; 

class EmployeeController extends Controller
{
    public function employeeUpdatePrivacyStatus(Request $request)
    {
        $validStatuses = ['Not Accepted', 'Accepted', 'Accepted, Do not Show Again'];

        if (!in_array($request->status, $validStatuses)) {
            return response()->json(['error' => 'Invalid status'], 400);
        }

        $userID = Auth::id();
        $user = \App\Models\User::find($userID);
        $user->privacyPolicyStatus = $request->status;
        $user->save();

        return response()->json(['success' => true]);
    }

    public function showEmployeeLogs()
    {
        $oneWeek = Carbon::now()->subDays(7);

        $userID = Auth::user()->userID;

        $pendingPosts = Post::where('postStatus', 'Pending')->where('createdBy', $userID)->get();
        $pendingPostsCount = $pendingPosts->count();

        $userFeedbacks = UserExperienceReport::where('created_at', '>=', $oneWeek)->get();
        $userFeedbacksCount = $userFeedbacks->count();

        $beneficiaryReports = beneficiariesReport::where('reportCreatedAt', '>=', $oneWeek)->get();
        $beneficiaryReportsCount = $beneficiaryReports->count();

        $leaveRequests = LeaveRequest::where('status', 'Pending')->where('userID', $userID)->get();
        $leaveRequestsCount = $leaveRequests->count();

        $overtimeRequests = OvertimeRequest::where('status', 'Pending')->where('userID', $userID)->get();
        $overtimeRequestsCount = $overtimeRequests->count();

        $totalLogsCount = $pendingPostsCount + $leaveRequestsCount + $overtimeRequestsCount;
        $totalUserSubmissionCount = $beneficiaryReportsCount + $userFeedbacksCount;

        $user = Auth::user();
        $userPrivacyStatus = $user->privacyPolicyStatus;

        return view('employee.Dashboard', compact(
            'pendingPosts',
            'userFeedbacks',
            'beneficiaryReports',
            'leaveRequests',
            'overtimeRequests',
            'totalLogsCount',
            'totalUserSubmissionCount',
            'userPrivacyStatus'
        ));
    }
    public function submittedPosts()
    {
        $userID = Auth::user()->userID;

        $posts = Post::with('attachmentPosts')
            ->whereIn('postStatus', ['Pending', 'Declined'])
            ->where('createdBy', $userID)
            ->orderBy('editedAt', 'desc')
            ->get();

        return view('employee.SubmittedPost', compact('posts'));
    }
    private function isQuillEmpty($htmlContent)
    {
        $textContent = strip_tags($htmlContent);
        $textContent = trim($textContent);
        if (empty($textContent)) {
            return true;
        }
        $isEmptyHTML = preg_match('/^(<p><\/p>|<p><br><\/p>|<p>\s*<\/p>|<p>&nbsp;<\/p>|)$/i', $htmlContent);
        if ($isEmptyHTML) {
            return true;
        }
        return false;
    }

    public function submitPost(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'category'      => 'required|string',
            'postTitle'     => 'required|string',
            'postBody'      => 'required',
            'postImages'    => 'nullable|array|max:30',
            'postImages.*'  => 'mimes:jpeg,png,jpg,gif,webp,bmp,tiff,tif|max:25600',
        ], [
            'postImages.*.max' => 'Each image must not exceed 25MB.',
        ]);
        $postBody = $request->postBody;
        if ($this->isQuillEmpty($postBody)) {
            return redirect()->back()->with('status', 'body-empty');
        }

        // Add additional data to the validated data
        $userId = Auth::user()->userID;
        $validatedData['postStatus'] = 'Pending';
        $validatedData['createdBy'] = $userId;
        $validatedData['createdAt'] = now();
        $validatedData['editedAt'] = now();

        // Create the post
        $post = Post::create($validatedData);

        // Handle file uploads
        if ($request->hasFile('postImages')) {
            $filePaths = [];

            foreach ($request->file('postImages') as $file) {
                try {
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $file->storeAs('post_media', $filename, 'public');
                    $storedPath = 'storage/post_media/' . $filename;

                    $filePaths[] = $storedPath;
                } catch (\Exception $e) {
                    Log::error('Failed to upload file: ' . $e->getMessage());
                    return redirect()->back()->withErrors(['postImages' => 'File upload failed.']);
                }
            }

            SavePostMedia::dispatch($post->postID, $filePaths);
        }

        // Redirect with success message
        return redirect()->route('employee-post-submit')->with('status', 'post-created');
    }

    public function displayPostedReports()
    {
        $userID = Auth::user()->userID;

        $posts = Post::with('attachmentPosts')
            ->where('postStatus', 'Posted')
            ->where('createdBy', $userID)
            ->orderBy('editedAt', 'desc')
            ->get();

        return view('employee.PublishedPost', compact('posts'));
    }
    public function display_beneficiary_reports()
    {
        $reports = beneficiariesReport::orderBy('beneficiariesReportID', 'desc')->get();
        return view('employee.BeneficiariesReport', compact('reports'));
    }
    public function display_uxp_reports()
    {
        $reports = UserExperienceReport::orderBy('feedbackID', 'desc')->get();
        return view('employee.UserExpFeedback', compact('reports'));
    }

    public function profile()
    {
        $employee = Employee::where('userID', Auth::user()->userID)
            ->first();

        return view('employee.Profile', compact('employee'));
    }

    public function change_password()
    {
        return view('employee.ChangePassword');
    }

    public function leave_requests()
    {
        $employee = Employee::where('userID', Auth::user()->userID)
            ->first();

        $requests = LeaveRequest::where('userID', Auth::user()->userID)
            ->orderBy('created_at', 'desc')->get();

        return view('employee.LeaveRequests', compact('employee', 'requests'));
    }

    public function overtime_requests()
    {
        $requests = OvertimeRequest::where('userID', Auth::user()->userID)
            ->orderBy('created_at', 'desc')->get();

        return view('employee.OvertimeRequests', compact('requests'));
    }

    public function published_post()
    {
        return view('employee.PublishedPost');
    }

    public function submitted_post()
    {
        return view('employee.SubmittedPost');
    }

    public function user_experience_feedback(Request $request)
    {
        if ($request->ajax() && $request->has('id')) {
            $feedback = Guest::where('feedbackID', $request->id)->first();

            if (!$feedback) {
                return response()->json(['error' => 'Feedback not found'], 404);
            }

            return response()->json($feedback);
        }

        $feedbacks = Guest::all();
        return view('employee.UserExpFeedback', compact('feedbacks'));
    }

    public function beneficiaries_report()
    {
        return view('employee.BeneficiariesReport');
    }

    public function dashboard()
    {
        return view('employee.Dashboard');
    }

    public function privacy_policy()
    {
        return view('employee.PrivacyPolicy');
    }
}
