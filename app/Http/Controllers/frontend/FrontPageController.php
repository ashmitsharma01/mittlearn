<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\AdditionalDataRow;
use App\Models\Blog;
use App\Models\BlogView;
use App\Models\Category;
use App\Models\CmsAboutUs;
use App\Models\CmsPage;
use App\Models\ContactInquiry;
use App\Models\Course;
use App\Models\Faq;
use App\Models\HomePageContent;
use App\Models\MediaFiles;
use App\Models\Setting;
use App\Models\Subject;
use App\Models\SubscriptionPlan;
use App\Models\SubscriptionPurchase;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\UserRole;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontPageController extends Controller
{
    private array $data = [];

    public function mail(Request $request)
    {
        $data = [
            'USER_NAME' => 'John Doe',
            'email' => 'john.doe@example.com',
            'FORGOT_PASSWORD_LINK' => 'https://example.com/reset-password',
        ];

        $templateId = 1; // Template ID from the `alert_templates` table
        $email = 'krishan.gopal@qdegrees.com';

        if (sendEmail($templateId, $email, $data)) {
            echo 'Email sent successfully!';
        } else {
            echo 'Failed to send email.';
        }
    }
    public function accessDenied(Request $request)
    {
        return view('errors.access-denied', $this->data);
    }
    public function index(Request $request)
    {
        // NOTE: This is a temporary solution. These commands should be removed when a cron job is registered on the live server.
        \Artisan::call('access-code:update-status');
        \Artisan::call('subscriptions:update-status');

        $this->data['plans'] = SubscriptionPlan::with(['subscriptionPlanFeature', 'subscriptionPlanPrice'])->where('status', '1')->get();

        $this->data['acadCourses'] = Course::with(['metadataValues.subjectInfo'])
            ->where('category_id', 1)
            ->where('is_active', 1)
            ->get();

        $this->data['nonAcadCourses'] = Course::with(['metadataValues.subjectInfo'])
            ->where('category_id', 2)
            ->where('is_active', 1)
            ->get();

        // dd($this->data['nonAcadCourses']);
        $this->data['testimonial'] = Testimonial::get();

        $isFreeTrialAvailable = SubscriptionPlan::where('is_free_trial', 1)->exists();

        $className = Course::where('category_id', 1)
            ->join('course_metadata_values', 'courses.id', '=', 'course_metadata_values.course_id')
            ->where('course_metadata_values.field_name', 'class')
            ->select('courses.id', 'courses.course_name', 'course_metadata_values.field_value')
            ->distinct('course_metadata_values.field_value')
            ->get()
            ->unique('field_value');

        $subscription = SubscriptionPurchase::where('user_id', auth()->id())->first();

        if ($subscription) {
            $subscription->plan_json = json_decode($subscription->plan_json, true); // Decode JSON string
            $subscription->courses_json = json_decode($subscription->courses_json, true); // Decode JSON string
        }
        $this->data['firstBanner'] = HomePageContent::where('section_name', 'first_banner')->first();
        $this->data['firstBannerAdditional'] = AdditionalDataRow::with('categoriesFront')->where('type', 'first_banner')->get();
        // return   $this->data['firstBannerAdditional'];
        $this->data['coreFeatureBanner'] = HomePageContent::where('section_name', 'feature_banner')->first();
        $this->data['coreFeatureBannerAdditional'] = AdditionalDataRow::where('type', 'academic_feature_banner')->get();
        $this->data['coreNonFeatureBannerAdditional'] = AdditionalDataRow::where('type', 'non_academic_feature_banner')->get();
        $this->data['instructorBanner'] = HomePageContent::where('section_name', 'instructor_banner')->first();
        $this->data['testimonialBanner'] = HomePageContent::where('section_name', 'testimonial_banner')->first();
        // return  $this->data['testimonialBanner'];
        $this->data['subscription'] = $subscription;

        $this->data['isFreeTrialAvailable'] = SubscriptionPlan::where('is_free_trial', 1)->first();

        // Existing code to fetch className and nonAcademic courses
        $this->data['className'] = getClasses();
        // return $this->data['className'];
        // Course::where('category_id', 1)
        //     ->join('course_metadata_values', 'courses.id', '=', 'course_metadata_values.course_id')
        //     ->where('course_metadata_values.field_name', 'class')
        //     ->select('course_metadata_values.field_value')
        //     ->distinct()
        //     ->get();

        $this->data['nonAcademic'] = Course::where('category_id', 2)
            ->join('subscription_plan_courses', 'courses.id', '=', 'subscription_plan_courses.course_id')
            ->select('courses.*', 'subscription_plan_courses.plan_id', 'subscription_plan_courses.course_id')
            ->get();

        $this->data['academicCategory'] = Category::where('id', '1')->first();
        $this->data['nonAcademicCategory'] = Category::where('id', '2')->first();

        $this->data['exclusiveBlogs'] = Blog::with('blogsMedia')->orderBy('id', 'DESC')->withCount('views')->take(2)->get();
        $this->data['exclusiveBlogList'] = Blog::orderBy('id', 'DESC')->withCount('views')->take(4)->skip(2)->get();
        $this->data['instructorLatest'] = UserRole::where('role_slug', 'instructor')->with('user')->orderBy('id', 'DESC')->first();
        // return $this->data['instructorLatest'];
        $this->data['instructorList'] = UserRole::where('role_slug', 'instructor')->with('user')->orderBy('id', 'DESC')->take(8)->get();
        return view('frontend.index', $this->data);
        // return view('frontend.index-old-design', $this->data);
    }
    public function aboutUs()
    {
        // Fetch the first record from cms_about_us table
        $aboutUs = CmsAboutUs::first();

        // Decode leadership JSON
        $atGlance = json_decode($aboutUs->at_glance, true);
        $mittsureSec = json_decode($aboutUs->mittsure_section, true);
        $leadershipData = json_decode($aboutUs->leadership, true);

        // Extract user IDs from leadership data
        $userIds = array_filter([
            $leadershipData['primary'] ?? null,
            $leadershipData['secondary'] ?? null,
            $leadershipData['third'] ?? null,
            $leadershipData['fourth'] ?? null,
            $leadershipData['fifth'] ?? null,
            $leadershipData['sixth'] ?? null,
        ]);

        // Fetch user and user detail data
        $users = User::whereIn('id', $userIds)->with('userAdditionalDetail')->get();

        // Replace IDs with user data
        foreach ($leadershipData as $key => $userId) {
            $user = $users->find($userId); // Get the user object
            if ($user !== null) { // Check if the user exists
                $leadershipData[$key] = $user;
            }
        }

        // Decode programs JSON
        // $programs = json_decode($aboutUs->programs, true);
        $programs = AdditionalDataRow::where('type', 'our_program')->get();

        $testimonials = Testimonial::where('status', 1)->orderBy('id', "DESC")->get();
        // Pass data to the view
        // return $aboutUs;
        return view('frontend.about-us', [
            'aboutUs' => $aboutUs,
            'atGlance' => $atGlance,
            'mittsureSec' => $mittsureSec,
            'leadership' => $leadershipData,
            'programs' => $programs,
            'testimonials' => $testimonials,
        ]);
    }
    //V Academic Course Details Page
    public function aboutAcademicCourse($slug)
    {
        $courseName = str_replace('-', ' ', $slug);
        $course = Course::where('course_name', $courseName)->firstOrFail();

        $acadCourses = Course::with(['metadataValues.subjectInfo'])
            ->where('category_id', 1)
            ->where('is_active', 1)
            ->get();

        return view('frontend.about-academic-course', compact('course', 'acadCourses'));
    }

    //V Non-Academic Course Details Page
    public function aboutNonAcadCourse($slug)
    {
        $courseName = str_replace('-', ' ', $slug);
        $course = Course::where('course_name', $courseName)->firstOrFail();

        $nonAcadCourses = Course::with(['metadataValues.subjectInfo'])
            ->where('category_id', 2)
            ->where('is_active', 1)
            ->get();
        return view('frontend.about-non-academic-course', compact('course', 'nonAcadCourses'));
    }

    //V Academic and Non Academic Course Listing
    public function showCoursesListing($category_slug, Request $request)
    {
        $category = Category::where('slug', $category_slug)->first();
        $subCategories = collect();
        $acadCoursesList = collect();
        $nonAcadCoursesList = collect();
        $nonAcadCoursesListMusic = collect();
        $selectedSubCategory = $request->input('sub_category_id');

        if ($category) {
            if ($category->id == 1) {
                $acadCoursesList = Course::with(['metadataValues.subjectInfo', 'category', 'subCategory'])
                    ->where('courses.category_id', 1)
                    ->where('courses.is_active', 1);

                // V Apply filter if selected for Academy (subcategory )
                if ($selectedSubCategory) {
                    $acadCoursesList = $acadCoursesList->where('courses.sub_category_id', $selectedSubCategory);
                }

                $acadCoursesList = $acadCoursesList->get();

                // Get subcategories for filter
                $subCategories = DB::table('courses')
                    ->join('categories', 'courses.sub_category_id', '=', 'categories.id')
                    ->where('courses.category_id', 1)
                    ->whereNotNull('courses.sub_category_id')
                    ->distinct()
                    ->select('categories.id as sub_category_id', 'categories.name as sub_category_name')
                    ->get();
                //V for academic filter view
                return view('frontend.academic-courses-list', compact('acadCoursesList', 'category', 'subCategories', 'selectedSubCategory'));
            } elseif ($category->id == 2) {
                $nonAcadCoursesList = Course::with(['metadataValues.subjectInfo', 'category', 'subCategory'])
                    ->where('courses.category_id', 2)
                    ->where('courses.is_active', 1);

                // V Apply filter if selected for non Academy (subcategory )
                if ($selectedSubCategory) {
                    $nonAcadCoursesList = $nonAcadCoursesList->where('courses.sub_category_id', $selectedSubCategory);
                }

                $nonAcadCoursesList = $nonAcadCoursesList->get();

                $subCategories = DB::table('courses')
                    ->join('categories', 'courses.sub_category_id', '=', 'categories.id')
                    ->where('courses.category_id', 2)
                    ->where('categories.parent_id', 5)
                    ->whereNotNull('courses.sub_category_id')
                    ->where('categories.name', '!=', 'Dance')
                    ->distinct()
                    ->select('categories.id as sub_category_id', 'categories.name as sub_category_name', 'categories.parent_id')
                    ->get();
                //echo '<pre>'; print_r($subCategories); exit();

                return view('frontend.nonacademic-courses-list', compact('nonAcadCoursesList', 'category', 'subCategories', 'selectedSubCategory'));
            }
        }

        return view('frontend.category-list-not-found');
    }

    public function blogs(Request $request): View
    {
        $page = $request->get('page', 1);
        $this->data['blogs'] = Blog::orderBy('id', 'DESC')->withCount('views')->paginate(6);
        foreach ($this->data['blogs'] as $blog) {
            $blog->formatted_date = Carbon::parse($blog->created_at)->format('d M Y');
        }
        $this->data['popular_blogs'] = Blog::withCount('views')
            ->orderBy('views_count', 'desc')
            ->take(3)
            ->get();

        return view('frontend.blogs', $this->data)->with('i', ($page - 1) * 6);
    }

    public function blogDetails($slug)
    {
        $this->data['blog'] = Blog::where('slug', $slug)->withCount('views')->first();
        $this->data['image'] = MediaFiles::where('tbl_id', $this->data['blog']->id)->first();
        if (!$this->data['blog']) {
            return redirect()->route('blog.index')->with('error', 'Blog not found.');
        }

        $this->data['blog']->formatted_date = Carbon::parse($this->data['blog']->created_at)->format('d M Y');

        BlogView::create([
            'blog_id' => $this->data['blog']->id,
            'user_ip' => request()->ip(),
            'viewed_at' => now(),
        ]);

        $this->data['popular_blogs'] = Blog::withCount('views')
            ->orderBy('views_count', 'desc')
            ->take(4)
            ->get();

        return view('frontend.blog-detail', $this->data);
    }
    public function contactUs()
    {
        $this->data['getSetting'] = Setting::pluck('field_value', 'field_name')->toArray();
        $this->data['getFaqs'] = Faq::where('is_active', 1)->orderBy('sort_order', 'ASC')->get();

        return view('frontend.contact-us', $this->data);
    }
    public function contactUsSave(Request $request)
    {
        // Validate request data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
            'mobile_no' => 'required|string|regex:/^\d{10}$/',
            // 'g-recaptcha-response' => 'required' // Ensure reCAPTCHA response is present
        ]);

        // // Validate reCAPTCHA
        // $captchaResponse = $request->input('g-recaptcha-response');
        // if (!$this->validateRecaptcha($captchaResponse)) {
        //     return redirect()->back()->withErrors(['captcha' => 'reCAPTCHA verification failed. Please try again.']);
        // }
        ContactInquiry::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile_no' => $request->mobile_no,
            'subject' => $request->subject,
            'message' => $request->message,
            'ip' => $request->ip(),
        ]);

        return redirect()->back()->with('success', config('constants.FLASH_CONTACT_US_1'));
    }

    private function validateRecaptcha($captchaResponse)
    {
        $secretKey = env('CAPTCHA_SECRET_KEY');
        $url = "https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$captchaResponse}";
        $response = json_decode(file_get_contents($url));

        return $response->success ?? false;
    }
    public function privacypolicy()
    {
        $this->data['policy'] = CmsPage::where('slug', 'privacy-policy')->first();
        // return $this->data;
        return view('frontend.privacy-policy', $this->data);
    }
    public function termsCondition()
    {
        $this->data['terms'] = CmsPage::where('slug', 'terms-and-conditions')->first();
        // return $this->data;
        return view('frontend.terms-and-conditions', $this->data);
    }
    // public function socialMediaLinks()
    // {
    //     $this->data['links'] =  Setting::pluck('field_value', 'field_name')->toArray();
    //     // return $this->data;
    //     return view('frontend.layouts.master', $this->data);
    // }
}
