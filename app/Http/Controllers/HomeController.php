<?php
// app/Http/Controllers/HomeController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CareerOpportunity;
use App\Models\InternshipProgram;
use App\Models\News;
use App\Models\AboutPageContent;
use App\Models\ContactInformation;
use App\Models\NewsletterSubscriber;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    /**
     * Show the home page.
     */
    public function index()
    {
        // Get featured career opportunities
        $featuredJobs = CareerOpportunity::active()
            ->notExpired()
            ->jobs()
            ->featured()
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();
            
        // Get featured internship programs
        $featuredInternships = InternshipProgram::active()
            ->notExpired()
            ->open()
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();
            
        // Get latest news
        $latestNews = News::published()
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();
            
        return view('home.index', compact('featuredJobs', 'featuredInternships', 'latestNews'));
    }

    /**
     * Show the career opportunities page.
     */
    public function careerOpportunities(Request $request)
    {
        $query = CareerOpportunity::active()->notExpired();
        
        // Filter by type if specified
        if ($request->has('type') && in_array($request->type, ['job', 'internship'])) {
            $query->where('type', $request->type);
        }
        
        // Filter by work type if specified
        if ($request->has('work_type') && in_array($request->work_type, ['onsite', 'remote', 'hybrid'])) {
            $query->where('work_type', $request->work_type);
        }
        
        // Filter by employment type if specified
        if ($request->has('employment_type') && in_array($request->employment_type, ['full_time', 'part_time', 'contract', 'freelance'])) {
            $query->where('employment_type', $request->employment_type);
        }
        
        // Search by title or company name
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%");
            });
        }
        
        $careerOpportunities = $query->orderBy('created_at', 'desc')->paginate(12);
        
        return view('home.career-opportunities', compact('careerOpportunities'));
    }

    /**
     * Show a single career opportunity.
     */
    public function showCareerOpportunity($id)
    {
        $careerOpportunity = CareerOpportunity::active()->notExpired()->findOrFail($id);
        
        // Increment view count
        $careerOpportunity->incrementViewCount();
        
        return view('home.career-opportunity-detail', compact('careerOpportunity'));
    }

    /**
     * Show the internship and MBKM programs page.
     */
    public function internshipPrograms(Request $request)
    {
        $query = InternshipProgram::active()->notExpired();
        
        // Filter by type if specified
        if ($request->has('type') && in_array($request->type, ['internship', 'mbkm'])) {
            $query->where('type', $request->type);
        }
        
        // Filter by status if specified
        if ($request->has('status') && in_array($request->status, ['open', 'closed', 'ongoing', 'completed'])) {
            $query->where('status', $request->status);
        }
        
        // Search by title or company name
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%");
            });
        }
        
        $internshipPrograms = $query->orderBy('created_at', 'desc')->paginate(12);
        
        return view('home.internship-programs', compact('internshipPrograms'));
    }

    /**
     * Show a single internship program.
     */
    public function showInternshipProgram($id)
    {
        $internshipProgram = InternshipProgram::active()->notExpired()->findOrFail($id);
        
        // Increment view count
        $internshipProgram->incrementViewCount();
        
        return view('home.internship-program-detail', compact('internshipProgram'));
    }

    /**
     * Show the news page.
     */
    public function news(Request $request)
    {
        $query = News::published();
        
        // Filter by tag if specified
        if ($request->has('tag')) {
            $query->whereJsonContains('tags', $request->tag);
        }
        
        // Search by title or content
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }
        
        $news = $query->orderBy('published_at', 'desc')->paginate(9);
        
        return view('home.news', compact('news'));
    }

    /**
     * Show a single news article.
     */
    public function showNews($slug)
    {
        $news = News::published()->where('slug', $slug)->firstOrFail();
        
        // Increment view count
        $news->incrementViewCount();
        
        // Get related news
        $relatedNews = News::published()
            ->where('id', '!=', $news->id)
            ->where(function($query) use ($news) {
                if ($news->tags) {
                    foreach ($news->tags as $tag) {
                        $query->orWhereJsonContains('tags', $tag);
                    }
                }
            })
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();
        
        return view('home.news-detail', compact('news', 'relatedNews'));
    }

    /**
     * Show the about page.
     */
    public function about()
    {
        $aboutSections = AboutPageContent::active()->ordered()->get();
        
        return view('home.about', compact('aboutSections'));
    }

    /**
     * Show the contact page.
     */
    public function contact()
    {
        $contactInfo = ContactInformation::getAllPublicContacts();
        
        return view('home.contact', compact('contactInfo'));
    }

    /**
     * Handle newsletter subscription.
     */
    public function subscribeNewsletter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:newsletter_subscribers,email',
            'name' => 'nullable|string|max:255',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ]);
        }
        
        try {
            $subscriber = NewsletterSubscriber::create([
                'email' => $request->email,
                'name' => $request->name,
                'status' => 'active',
                'subscribed_at' => now(),
                'verification_token' => \Illuminate\Support\Str::random(60),
                'is_verified' => false,
            ]);
            
            // Here you would typically send a verification email
            
            return response()->json([
                'success' => true,
                'message' => 'Terima kasih telah berlangganan newsletter kami!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan. Silakan coba lagi nanti.'
            ]);
        }
    }
}