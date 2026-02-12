<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\SendFeedbackRequest;
use Illuminate\Support\Facades\Log;
use App\Models\Guest;
use Illuminate\Support\Facades\Http;
use App\Models\Content;
use App\Models\Post;
use App\Models\PostAttachments;
// use Illuminate\Support\Facades\View;


class HomeController extends Controller
{
    public function showAllPosts(Request $request)
    {
        $posts = Post::with('attachmentPosts')
            ->where('postStatus', 'Posted');

        if ($request->filled('category')) {
            $posts->where('category', $request->input('category'));
        }

        if ($request->filled('sort')) {
            $sortOrder = in_array($request->input('sort'), ['asc', 'desc']) ? $request->input('sort') : 'desc';
            $posts->orderBy('createdAt', $sortOrder);
        } else {
            $posts->orderBy('createdAt', 'desc');
        }

        $posts = $posts->paginate(4);

        if ($request->ajax()) {
            return view('guest.ShowAllPosts', compact('posts'))->render();
        }
        $banner = Content::with('attachment')
            ->where('contentID', 14)
            ->first();

        return view('guest.ShowAllPosts', compact('posts', 'banner'));
    }

    public function showCurrentPost($postID)
    {
        $post = Post::with('attachmentPosts')
            ->where('postStatus', 'Posted')
            ->where('postID', $postID)
            ->first();

        if (!$post) {
            return redirect('/');
        }
        $otherPosts = Post::with('attachmentPosts')
            ->where('postStatus', 'Posted')
            ->where('postID', '!=', $postID)
            ->orderBy('createdAt', 'desc')
            ->limit(3)
            ->get();
        $banner = Content::with('attachment')
            ->where('contentID', 14)
            ->first();

        return view('guest.Posts', compact('post', 'otherPosts', 'banner'));
    }
    public function showLatestPosts()
    {
        $posts = Post::with('attachmentPosts')
            ->where('postStatus', 'Posted')
            ->orderBy('createdAt', 'desc')
            ->limit(3)
            ->get();

        $banner = Content::with('attachment')
            ->where('contentID', 14)
            ->first();

        // $footer = Content::whereIn('contentID', [15, 16, 17, 18, 19])->get();

        return view('guest.Home', compact('posts', 'banner'));
    }
    public function showWhoWeAre()
    {
        $contents = Content::whereIn('contentID', [2, 3, 4, 5])->get();
        $banner = Content::with('attachment')
            ->where('contentID', 14)
            ->first();

        return view('guest.AboutUs', compact('contents', 'banner'));
    }
    public function showHowYouCanHelp()
    {
        $content = Content::find(1);
        $banner = Content::with('attachment')
            ->where('contentID', 14)
            ->first();

        return view('guest.HowYouCanHelp', compact('content', 'banner'));
    }
    public function home()
    {
        return view('guest.Home');
    }

    public function how_you_can_help()
    {
        return view('guest.HowYouCanHelp');
    }

    public function who_we_are()
    {
        return view('guest.AboutUs');
    }

    public function whom_we_help()
    {
        $contents = Content::whereIn('contentID', [6, 7, 8, 9, 10, 11, 12, 13])->get();
        $banner = Content::with('attachment')
            ->where('contentID', 14)
            ->first();

        return view('guest.WhomWeHelp', compact('contents', 'banner'));
    }

    public function contact_us()
    {
        $banner = Content::with('attachment')
            ->where('contentID', 14)
            ->first();

        return view('guest.ContactUs', compact('banner'));
    }

    public function feedback_submit(SendFeedbackRequest $request)
    {
        Log::info('Feedback request received', ['method' => $request->method()]);

        $data = $request->validated();

        // Validate Google reCAPTCHA
        $recaptchaResponse = $request->input('g-recaptcha-response');
        $googleSecret = "6Ldr3icrAAAAAPc8cTfJF7N9Tsa70DlWETMFWcl5";

        if (!$recaptchaResponse) {
            return response()->json(['errors' => ['captcha' => 'Please complete the CAPTCHA.']], 422);
        }

        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => $googleSecret,
            'response' => $recaptchaResponse,
        ]);

        $responseBody = $response->json();

        if (!$responseBody['success']) {
            return response()->json(['errors' => ['captcha' => 'CAPTCHA verification failed. Please try again.']], 422);
        }

        // If CAPTCHA is valid, save the feedback
        Guest::create([
            'feedbackEmail' => $data['email'],
            'feedbackMessage' => $data['message'],
            'feedbackSubject' => $data['subject'],
        ]);

        return response()->json(['message' => 'Your feedback has been submitted successfully!']);
    }
}
