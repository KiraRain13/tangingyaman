<?php

namespace App\Http\Controllers;

use App\Jobs\SavePostMedia;
use App\Models\beneficiariesReport;
use Illuminate\Http\Request;
use App\Models\Guest;
use App\Models\User;
use App\Models\Partner;
use App\Models\Employee;
use App\Models\EmployeeContact;
use App\Models\EmployeeJobDetail;
use App\Models\EmployeeLeaveCredits;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use App\Models\PostAttachments;
use App\Models\Post;
use App\Models\Content;
use App\Models\ContentAttachment;
use App\Models\UserExperienceReport;
use Illuminate\Support\Facades\Storage;
use \Illuminate\Support\Facades\Mail;
use \App\Mail\AccountCreatedMail;
use Carbon\Carbon;

use Illuminate\Support\Facades\Log; //Remove before deployment

class AdminController extends Controller
{
    public function updatePrivacyStatus(Request $request)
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

    public function showLogs()
    {
        $oneWeek = Carbon::now()->subDays(7);
        $pendingPosts = Post::where('postStatus', 'Pending')->get();
        $pendingPostsCount = $pendingPosts->count();
        $userFeedbacks = UserExperienceReport::where('created_at', '>=', $oneWeek)->get();
        $userFeedbacksCount = $userFeedbacks->count();
        $beneficiaryReports = beneficiariesReport::where('reportCreatedAt', '>=', $oneWeek)->get();
        $beneficiaryReportsCount = $beneficiaryReports->count();
        $leaveRequests = LeaveRequest::where('status', 'Pending')->get();
        $leaveRequestsCount = $leaveRequests->count();
        $overtimeRequests = OvertimeRequest::where('status', 'Pending')->get();
        $overtimeRequestsCount = $overtimeRequests->count();

        $totalLogsCount = $pendingPostsCount + $leaveRequestsCount + $overtimeRequestsCount;
        $totalUserSubmissionCount = $beneficiaryReportsCount + $userFeedbacksCount;

        $user = Auth::user();
        $userPrivacyStatus = $user->privacyPolicyStatus;
        return view('admin.Dashboard', compact(
            'pendingPosts',
            'userFeedbacks',
            'beneficiaryReports',
            'leaveRequests',
            'overtimeRequests',
            'totalUserSubmissionCount',
            'totalLogsCount',
            'userPrivacyStatus'
        ));
    }
    public function deletePost($id)
    {
        try {
            $post = Post::find($id);

            $post->update(['postStatus' => 'Removed', 'editedAt' => now()]);

            return redirect()->route('admin-published-post')->with('status', 'post-delete-success');
        } catch (\Exception $e) {
            Log::error('Delete Post Error: ' . $e->getMessage());
            return redirect()->route('admin-published-post')->with('status', 'post-delete-failed');
        }
    }

    public function updatePostContent(Request $request, $postID)
    {
        $request->validate([
            'category' => 'required|string',
            'postTitle' => 'required|string',
            'postBody' => 'required|string',
            'contentImage' => 'nullable|array|max:30',
            'contentImage.*' => 'file|mimes:jpeg,png,jpg,gif,webp,bmp,tiff,tif|max:25600', // Max 25mb each file
        ]);

        $post = Post::findOrFail($postID);

        $post->update([
            'category' => $request->category,
            'postTitle' => $request->postTitle,
            'postBody' => $request->postBody,
            'editedAt' => now()
        ]);

        if ($request->hasFile('contentImage')) {
            foreach ($request->file('contentImage') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('post_media', $filename, 'public');
                PostAttachments::create([
                    'postID' => $postID,
                    'attachmentLink' => "storage/{$path}",
                ]);
            }
        }

        Log::info('Received removed_attachments:', ['removed_attachments' => $request->input('removed_attachments')]);
        $removedAttachments = json_decode($request->input('removed_attachments'), true);

        if (!is_array($removedAttachments)) {
            $removedAttachments = [];
        }

        Log::info('Processing removed attachments:', ['removed_attachments' => $removedAttachments]);

        if (!empty($removedAttachments)) {
            $attachments = PostAttachments::whereIn('postAttachmentID', $removedAttachments)->get();
            Log::info('Attachments found for deletion:', ['attachments' => $attachments]);

            foreach ($attachments as $attachment) {
                $filePath = str_replace('storage/', '', $attachment->attachmentLink);

                if (Storage::disk('public')->exists($filePath)) {
                    Log::info('Deleting file:', ['file' => $filePath]); // For Logging
                    Storage::disk('public')->delete($filePath);
                } else {
                    Log::warning('File not found for deletion:', ['file' => $filePath]);
                }

                $attachment->delete();
                Log::info('Deleted attachment record from database:', ['postAttachmentID' => $attachment->postAttachmentID]);
            }
        } else {
            Log::info('No valid removed attachments received.');
        }

        return redirect()->route('admin-published-post')->with('status', 'post-updated-success');
    }


    public function edit_published_post($postID)
    {
        $post = Post::with('attachmentPosts')->find($postID);

        if ($post === null) {
            return redirect(route('admin-published-post'));
        }

        return view('admin.EditPost', compact('post'));
    }

    public function updateWebsiteContent(Request $request, $contentID)
    {
        // update contentBody
        $request->validate([
            'content' => 'required|string',
        ]);
        $content = Content::findOrFail($contentID);
        $content->update([
            'contentBody' => $request->content,
        ]);
        if ($request->hasFile('images')) {
            // Delete old stuff
            $existingAttachments = ContentAttachment::where('contentID', $contentID)->get();

            foreach ($existingAttachments as $attachment) {
                $imagePath = public_path('storage/' . $attachment->attachmentLink);

                if (file_exists($imagePath)) {
                    unlink($imagePath); // Delete the old img file
                }
            }

            ContentAttachment::where('contentID', $contentID)->delete();

            // add new stuff
            foreach ($request->file('images') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();

                $file->storeAs('content_images', $filename, 'public');
                $storedPath = 'content_images/' . $filename;

                ContentAttachment::create([
                    'contentID' => $contentID,
                    'attachmentLink' => $storedPath,
                ]);
            }
            $content->editedAt = now();
            $content->save();
        } else {
            logger('No images were uploaded.');
        }
        return redirect(route('admin-website-content'))->with('status', 'content-updated');
    }

    public function updateContent(Request $request, $contentID)
    {
        $request->validate([
            'category' => 'required|string',
            'contentBody' => 'required|string',
            'subCategory' => 'nullable|string',
            'createdAt' => 'nullable|date',
            'editedAt' => 'nullable|date',
        ]);
        $content = Content::find($contentID);

        if (!$content) {
            return redirect()->route('admin.website-content')->with('error', 'Content not found.');
        }
        $content->update([
            'category' => $request->category,
            'subCategory' => $request->subCategory,
            'createdAt' => $request->createdAt,
            'editedAt' => $request->editedAt,
            'contentBody' => $request->contentBody,
        ]);

        return redirect()->route('admin.website-content')->with('success', 'Content updated successfully.');
    }

    // Show for editing website content
    public function showForEditing($contentID)
    {
        $content = Content::with('attachment')->find($contentID);

        if (!$content) {
            return redirect()->route('admin.website-content');
        }

        return view('admin.EditWebsiteContent', compact('content'));
    }
    // Show website Content
    public function showWebsiteContent(Request $request)
    {
        $content = Content::with('attachment')
            ->get();
        return view('admin.WebsiteContent', compact('content'));
    }
    // Approve Post
    public function approvePost(Request $request)
    {
        $request->validate([
            'postID' => 'required|integer'
        ]);

        $post = Post::find($request->postID);
        if (!$post) {
            Log::error('Post not found:', ['postID' => $request->postID]);
            return response()->json(['message' => 'Post not found'], 404);
        }
        $post->postStatus = 'Posted';
        $post->save();

        session()->flash('status', 'approve-post');
        return response()->json(['status' => 'success', 'message' => 'Post Approved successfully']);
    }
    // Deny post
    public function denyPost(Request $request)
    {
        Log::info('Request Data:', $request->all()); // Log the request data

        $request->validate([
            'postID' => 'required|integer',
            'adminReply' => 'required|string'
        ]);

        $post = Post::find($request->postID);
        if (!$post) {
            Log::error('Post not found:', ['postID' => $request->postID]); // Log if post is not found
            return response()->json(['message' => 'Post not found'], 404);
        }

        $post->postStatus = 'Declined';
        $post->adminReply = $request->adminReply;
        $post->save();

        session()->flash('status', 'deny-post');
        return response()->json(['message' => 'Post denied successfully']);
    }

    public function create_post(Request $request)
    {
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
            return redirect()->back()->with('status', 'body-empty')->withInput();
        }

        if ($request->has('postImages') && is_array($request->file('postImages')) && count($request->file('postImages')) > 30) {
            return redirect()->back()->with('error', 'img-limit')->withInput();
        }

        $userId = Auth::user()->userID;
        $validatedData['postBody'] = $request->postBody;
        $validatedData['postStatus'] = 'Posted';
        $validatedData['createdBy'] = $userId;
        $validatedData['createdAt'] = now();
        $validatedData['editedAt'] = now();

        $post = Post::create($validatedData);

        if ($request->hasFile('postImages')) {
            $filePaths = [];

            foreach ($request->file('postImages') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();

                $file->storeAs('post_media', $filename, 'public');
                $storedPath = 'storage/post_media/' . $filename;

                $filePaths[] = $storedPath;
            }

            SavePostMedia::dispatch($post->postID, $filePaths);
        }

        return redirect()->route('admin-published-post')->with('status', 'post-created');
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
    public function profile()
    {
        $admin = Employee::where('userID', Auth::user()->userID)
            ->first();

        return view('admin.Profile', compact('admin'));
    }

    public function edit_profile()
    {
        $admin = Employee::where('userID', Auth::user()->userID)
            ->first();

        return view('admin.EditProfile', compact('admin'));
    }

    public function view_pending_post(Request $request)
    {
        $pendingPost = Post::where('postStatus', 'Pending')
            ->get();
        return view('admin.PendingPost', compact('pendingPost'));
    }
    public function change_password()
    {
        return view('admin.ChangePassword');
    }

    public function display_beneficiary_reports()
    {
        $reports = beneficiariesReport::with('images')
            ->orderBy('beneficiariesReportID', 'desc')
            ->get();

        return view('admin.BeneficiariesReport', compact('reports'));
    }
    public function display_published_post()
    {
        $posts = Post::with('attachmentPosts')
            ->where('postStatus', 'Posted')
            ->orderBy('editedAt', 'desc')
            ->get();
        return view('admin.PublishedPost', compact('posts'));
    }
    public function employees_profile()
    {
        $employees = Employee::with('user')
            ->get();

        return view('admin.EmployeesProfile', compact('employees'));
    }

    public function check_unique_info(Request $request)
    {
        $employeeIDExists = false;
        $emailExists = false;

        if ($request->has('employeeID')) {
            $employeeIDExists = Employee::where('employeeID', $request->employeeID)->exists();
        }

        if ($request->has('email')) {
            $emailExists = User::where('email', $request->email)->exists();
        }

        return response()->json([
            'employeeIDExists' => $employeeIDExists,
            'emailExists' => $emailExists
        ]);
    }

    public function store_employee(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', Rules\Password::defaults()]
        ]);

        $user = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'employee'
        ]);

        event(new Registered($user));

        Mail::to($user)->queue(
            new AccountCreatedMail($user, $request->password)
        );

        $this->store_employee_info($request, $user);

        return redirect(route('admin-employees-profile'))->with('status', 'employee-profile-created');
    }

    public function store_employee_info(Request $request, User $user)
    {
        $request->validate([
            'employeeID' => ['required'],
            'firstName' => ['required'],
            'lastName' => ['required'],
            'dateOfBirth' => ['required'],
            'sex' => ['required'],
            'phoneNumber' => ['required'],
            'homeAddress' => ['required'],
            'maritalStatus' => ['required'],
            'employeePosition' => ['required'],
            'hiredDate' => ['required'],
            'monthlySickLeave' => ['required'],
            'monthlyVacationLeave' => ['required'],
            'contactPerson1' => ['required'],
            'contactNumber1' => ['required']
        ]);

        Employee::create([
            'userID' => $user->userID,
            'employeeID' => $request->employeeID,
            'firstName' => $request->firstName,
            'middleName' => $request->middleName,
            'lastName' => $request->lastName,
            'dateOfBirth' => $request->dateOfBirth,
            'sex' => $request->sex,
            'phoneNumber' => $request->phoneNumber,
            'homeAddress' => $request->homeAddress,
            'maritalStatus' => $request->maritalStatus,
        ]);

        EmployeeJobDetail::create([
            'userID' => $user->userID,
            'employeePosition' => $request->employeePosition,
            'hiredDate' => $request->hiredDate,
            'monthlySickLeave' => $request->monthlySickLeave,
            'monthlyVacationLeave' => $request->monthlyVacationLeave,
        ]);

        EmployeeContact::create([
            'userID' => $user->userID,
            'contactPerson1' => $request->contactPerson1,
            'contactNumber1' => $request->contactNumber1,
            'contactPerson2' => $request->contactPerson2,
            'contactNumber2' => $request->contactNumber2,
        ]);

        EmployeeLeaveCredits::create([
            'userID' => $user->userID
        ]);
    }

    public function edit_employee_acc($userID)
    {
        $employee = Employee::find($userID);

        if ($employee === null) {
            return redirect(route('admin-employees-profile'));
        }

        return view('admin.EditEmployeeProfile', compact('employee'));
    }

    public function update_employee_acc(Request $request): RedirectResponse
    {
        $request->validate([
            'employeeID' => ['required', 'unique:tbl_employee_info,employeeID,' . $request->userID . ',userID'],
            'firstName' => ['required'],
            'lastName' => ['required'],
            'dateOfBirth' => ['required'],
            'sex' => ['required'],
            'phoneNumber' => ['required'],
            'homeAddress' => ['required'],
            'maritalStatus' => ['required'],
            'employeePosition' => ['required'],
            'hiredDate' => ['required'],
            'monthlySickLeave' => ['required'],
            'monthlyVacationLeave' => ['required'],
            'contactPerson1' => ['required'],
            'contactNumber1' => ['required'],
            'status' => ['required']
        ], [
            'employeeID.unique' => 'The employee ID has already been taken.'
        ]);;

        $user = User::where('userID', $request->userID)->firstOrFail();
        $employee = Employee::where('userID', $request->userID)->firstOrFail();
        $employeeJobDetail = EmployeeJobDetail::where('userID', $request->userID)->firstOrFail();
        $employeeContact = EmployeeContact::where('userID', $request->userID)->firstOrFail();

        $user->update([
            'status' => $request->status
        ]);

        $employee->update([
            'employeeID' => $request->employeeID,
            'dateOfBirth' => $request->dateOfBirth,
            'firstName' => $request->firstName,
            'middleName' => $request->middleName,
            'lastName' => $request->lastName,
            'phoneNumber' => $request->phoneNumber,
            'homeAddress' => $request->homeAddress,
            'maritalStatus' => $request->maritalStatus,
            'sex' => $request->sex
        ]);

        $employeeJobDetail->update([
            'employeePosition' => $request->employeePosition,
            'hiredDate' => $request->hiredDate,
            'monthlySickLeave' => $request->monthlySickLeave,
            'monthlyVacationLeave' => $request->monthlyVacationLeave
        ]);

        $employeeContact->update([
            'contactPerson1' => $request->contactPerson1,
            'contactNumber1' => $request->contactNumber1,
            'contactPerson2' => $request->contactPerson2,
            'contactNumber2' => $request->contactNumber2
        ]);

        if (Auth::user()->userID == $request->userID) {
            return redirect(route("admin-profile"))->with('status', 'profile-updated');
        }

        return redirect(route("admin-employees-profile"))->with('status', 'employee-profile-updated');
    }

    public function partners_profile()
    {
        $partners = Partner::with('user')
            ->get();

        return view('admin.PartnersProfile', compact('partners'));
    }

    public function check_email(Request $request)
    {
        $emailExists = User::where('email', $request->email)->exists();
        return response()->json(['exists' => $emailExists]);
    }

    public function store_partner(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', Rules\Password::defaults()]
        ]);

        $user = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'partner'
        ]);

        event(new Registered($user));

        Mail::to($user)->queue(
            new AccountCreatedMail($user, $request->password)
        );

        $this->store_partner_info($request, $user);

        return redirect(route('admin-partners-profile'))->with('status', 'partner-profile-created');
    }

    public function store_partner_info(Request $request, User $user)
    {
        $request->validate([
            'userArea' => ['required'],
            'handlerName' => ['required'],
            'partnerCategory' => ['required'],
            'partnerName' => ['required']
        ]);

        Partner::create([
            'userID' => $user->userID,
            'userArea' => $request->userArea,
            'handlerName' => $request->handlerName,
            'partnerCategory' => $request->partnerCategory,
            'partnerName' => $request->partnerName
        ]);
    }

    public function edit_partner_acc($userID)
    {
        $partner = Partner::find($userID);

        if ($partner === null) {
            return redirect(route('admin-partners-profile'));
        }

        return view('admin.EditPartnerProfile', compact('partner'));
    }

    public function update_partner_acc(Request $request): RedirectResponse
    {
        $request->validate([
            'partnerName' => ['required'],
            'userArea' => ['required'],
            'handlerName' => ['required'],
            'partnerCategory' => ['required'],
            'status' => ['required']
        ]);

        $user = User::where('userID', $request->userID)
            ->first();

        $partner = Partner::where('userID', $request->userID)
            ->first();

        $user->update([
            'email' => $request->email,
            'status' => $request->status
        ]);

        $partner->update([
            'partnerName' => $request->partnerName,
            'userArea' => $request->userArea,
            'handlerName' => $request->handlerName,
            'partnerCategory' => $request->partnerCategory
        ]);

        return redirect(route('admin-partners-profile'))->with('status', 'partner-profile-updated');
    }

    public function requests_logs(Request $request)
    {
        $employees = Employee::all();

        $leaveRequestsQuery = LeaveRequest::where('status', 'Approved');
        $overtimeRequestsQuery = OvertimeRequest::where('status', 'Approved');

        $leaveRequests = $leaveRequestsQuery->orderBy('created_at', 'desc')->get();
        $overtimeRequests = $overtimeRequestsQuery->orderBy('created_at', 'desc')->get();

        return view('admin.RequestsLogs', compact('employees', 'leaveRequests', 'overtimeRequests'));
    }


    public function leave_requests()
    {
        $employees = Employee::all();

        $requests = LeaveRequest::orderBy('created_at', 'desc')->get();

        return view('admin.LeaveRequests', compact('employees', 'requests'));
    }

    public function overtime_requests()
    {
        $requests = OvertimeRequest::orderBy('created_at', 'desc')->get();

        return view('admin.OvertimeRequests', compact('requests'));
    }

    public function website_content()
    {
        return view('admin.WebsiteContent');
    }

    public function edit_website_content()
    {
        return view('admin.EditWebsiteContent');
    }

    public function published_post()
    {
        return view('admin.PublishedPost');
    }


    public function pending_post()
    {
        return view('admin.PendingPost');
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
        return view('admin.UserExpFeedback', compact('feedbacks'));
    }


    public function beneficiaries_report()
    {
        return view('admin.BeneficiariesReport');
    }

    public function dashboard()
    {
        return view('admin.Dashboard');
    }

    public function privacy_policy()
    {
        return view('admin.PrivacyPolicy');
    }
}
