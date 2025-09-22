<?php
// app/Http/Controllers/Admin/AdminController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\CareerOpportunity;
use App\Models\InternshipProgram;
use App\Models\News;
use App\Models\AboutPageContent;
use App\Models\ContactInformation;
use App\Models\NewsletterSubscriber;
use App\Models\SiteSettings;
use App\Models\User;
use App\Models\JobApplication;
use App\Models\InternshipRegistration;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function dashboard()
    {
        $stats = [
            'career_opportunities' => CareerOpportunity::count(),
            'active_career_opportunities' => CareerOpportunity::active()->notExpired()->count(),
            'internship_programs' => InternshipProgram::count(),
            'active_internship_programs' => InternshipProgram::active()->notExpired()->count(),
            'news' => News::count(),
            'published_news' => News::published()->count(),
            'subscribers' => NewsletterSubscriber::active()->count(),
            'job_applications' => JobApplication::count(),
            'internship_registrations' => InternshipRegistration::count(),
        ];
        
        $recentJobApplications = JobApplication::with('careerOpportunity')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        $recentInternshipRegistrations = InternshipRegistration::with('internshipProgram')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        return view('admin.dashboard', compact('stats', 'recentJobApplications', 'recentInternshipRegistrations'));
    }

    /**
     * Career Opportunities Management
     */
    public function careerOpportunitiesIndex(Request $request)
    {
        $query = CareerOpportunity::query();
        
        // Filter by status
        if ($request->has('status')) {
            if ($request->status === 'active') {
                $query->active()->notExpired();
            } elseif ($request->status === 'expired') {
                $query->where('deadline', '<', now()->format('Y-m-d'));
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }
        
        // Filter by type
        if ($request->has('type') && in_array($request->type, ['job', 'internship'])) {
            $query->where('type', $request->type);
        }
        
        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%");
            });
        }
        
        $careerOpportunities = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.career-opportunities.index', compact('careerOpportunities'));
    }

    public function careerOpportunityCreate()
    {
        return view('admin.career-opportunities.create');
    }

    public function careerOpportunityStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'company_email' => 'nullable|email',
            'company_phone' => 'nullable|string',
            'company_website' => 'nullable|url',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'type' => 'required|in:job,internship',
            'location' => 'required|string|max:255',
            'work_type' => 'required|in:onsite,remote,hybrid',
            'employment_type' => 'required|in:full_time,part_time,contract,freelance',
            'description' => 'required|string',
            'requirements' => 'nullable|array',
            'benefits' => 'nullable|array',
            'salary_range' => 'nullable|string|max:255',
            'deadline' => 'required|date|after:today',
            'application_type' => 'required|in:external,internal',
            'external_link' => 'required_if:application_type,external|nullable|url',
            'application_fields' => 'nullable|array',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            $data = $request->except('company_logo');
            $data['created_by'] = auth()->id();
            
            // Handle company logo upload
            if ($request->hasFile('company_logo')) {
                $logoPath = $request->file('company_logo')->store('company-logos', 'public');
                $data['company_logo'] = $logoPath;
            }
            
            // Convert arrays to JSON
            if ($request->has('requirements')) {
                $data['requirements'] = json_encode($request->requirements);
            }
            
            if ($request->has('benefits')) {
                $data['benefits'] = json_encode($request->benefits);
            }
            
            if ($request->has('application_fields')) {
                $data['application_fields'] = json_encode($request->application_fields);
            }
            
            CareerOpportunity::create($data);
            
            return redirect()->route('admin.career-opportunities.index')
                ->with('success', 'Lowongan karir berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function careerOpportunityEdit($id)
    {
        $careerOpportunity = CareerOpportunity::findOrFail($id);
        
        return view('admin.career-opportunities.edit', compact('careerOpportunity'));
    }

    public function careerOpportunityUpdate(Request $request, $id)
    {
        $careerOpportunity = CareerOpportunity::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'company_email' => 'nullable|email',
            'company_phone' => 'nullable|string',
            'company_website' => 'nullable|url',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'type' => 'required|in:job,internship',
            'location' => 'required|string|max:255',
            'work_type' => 'required|in:onsite,remote,hybrid',
            'employment_type' => 'required|in:full_time,part_time,contract,freelance',
            'description' => 'required|string',
            'requirements' => 'nullable|array',
            'benefits' => 'nullable|array',
            'salary_range' => 'nullable|string|max:255',
            'deadline' => 'required|date',
            'application_type' => 'required|in:external,internal',
            'external_link' => 'required_if:application_type,external|nullable|url',
            'application_fields' => 'nullable|array',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            $data = $request->except('company_logo');
            
            // Handle company logo upload
            if ($request->hasFile('company_logo')) {
                // Delete old logo if exists
                if ($careerOpportunity->company_logo) {
                    Storage::disk('public')->delete($careerOpportunity->company_logo);
                }
                
                $logoPath = $request->file('company_logo')->store('company-logos', 'public');
                $data['company_logo'] = $logoPath;
            }
            
            // Convert arrays to JSON
            if ($request->has('requirements')) {
                $data['requirements'] = json_encode($request->requirements);
            }
            
            if ($request->has('benefits')) {
                $data['benefits'] = json_encode($request->benefits);
            }
            
            if ($request->has('application_fields')) {
                $data['application_fields'] = json_encode($request->application_fields);
            }
            
            $careerOpportunity->update($data);
            
            return redirect()->route('admin.career-opportunities.index')
                ->with('success', 'Lowongan karir berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function careerOpportunityDestroy($id)
    {
        $careerOpportunity = CareerOpportunity::findOrFail($id);
        
        try {
            // Delete company logo if exists
            if ($careerOpportunity->company_logo) {
                Storage::disk('public')->delete($careerOpportunity->company_logo);
            }
            
            $careerOpportunity->delete();
            
            return redirect()->route('admin.career-opportunities.index')
                ->with('success', 'Lowongan karir berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Internship Programs Management
     */
    public function internshipProgramsIndex(Request $request)
    {
        $query = InternshipProgram::query();
        
        // Filter by status
        if ($request->has('status') && in_array($request->status, ['open', 'closed', 'ongoing', 'completed'])) {
            $query->where('status', $request->status);
        }
        
        // Filter by type
        if ($request->has('type') && in_array($request->type, ['internship', 'mbkm'])) {
            $query->where('type', $request->type);
        }
        
        // Filter by active status
        if ($request->has('active') && $request->active === 'true') {
            $query->active()->notExpired();
        }
        
        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%");
            });
        }
        
        $internshipPrograms = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.internship-programs.index', compact('internshipPrograms'));
    }

    public function internshipProgramCreate()
    {
        return view('admin.internship-programs.create');
    }

    public function internshipProgramStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'type' => 'required|in:internship,mbkm',
            'company_name' => 'required|string|max:255',
            'company_email' => 'nullable|email',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description' => 'required|string',
            'requirements' => 'nullable|array',
            'duration' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'registration_deadline' => 'required|date|before:start_date',
            'quota' => 'nullable|integer|min:1',
            'benefits' => 'nullable|array',
            'status' => 'required|in:open,closed,ongoing,completed',
            'is_active' => 'boolean',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            $data = $request->except('company_logo');
            $data['created_by'] = auth()->id();
            
            // Handle company logo upload
            if ($request->hasFile('company_logo')) {
                $logoPath = $request->file('company_logo')->store('company-logos', 'public');
                $data['company_logo'] = $logoPath;
            }
            
            // Convert arrays to JSON
            if ($request->has('requirements')) {
                $data['requirements'] = json_encode($request->requirements);
            }
            
            if ($request->has('benefits')) {
                $data['benefits'] = json_encode($request->benefits);
            }
            
            InternshipProgram::create($data);
            
            return redirect()->route('admin.internship-programs.index')
                ->with('success', 'Program magang/MBKM berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function internshipProgramEdit($id)
    {
        $internshipProgram = InternshipProgram::findOrFail($id);
        
        return view('admin.internship-programs.edit', compact('internshipProgram'));
    }

    public function internshipProgramUpdate(Request $request, $id)
    {
        $internshipProgram = InternshipProgram::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'type' => 'required|in:internship,mbkm',
            'company_name' => 'required|string|max:255',
            'company_email' => 'nullable|email',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description' => 'required|string',
            'requirements' => 'nullable|array',
            'duration' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'registration_deadline' => 'required|date|before:start_date',
            'quota' => 'nullable|integer|min:1',
            'benefits' => 'nullable|array',
            'status' => 'required|in:open,closed,ongoing,completed',
            'is_active' => 'boolean',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            $data = $request->except('company_logo');
            
            // Handle company logo upload
            if ($request->hasFile('company_logo')) {
                // Delete old logo if exists
                if ($internshipProgram->company_logo) {
                    Storage::disk('public')->delete($internshipProgram->company_logo);
                }
                
                $logoPath = $request->file('company_logo')->store('company-logos', 'public');
                $data['company_logo'] = $logoPath;
            }
            
            // Convert arrays to JSON
            if ($request->has('requirements')) {
                $data['requirements'] = json_encode($request->requirements);
            }
            
            if ($request->has('benefits')) {
                $data['benefits'] = json_encode($request->benefits);
            }
            
            $internshipProgram->update($data);
            
            return redirect()->route('admin.internship-programs.index')
                ->with('success', 'Program magang/MBKM berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function internshipProgramDestroy($id)
    {
        $internshipProgram = InternshipProgram::findOrFail($id);
        
        try {
            // Delete company logo if exists
            if ($internshipProgram->company_logo) {
                Storage::disk('public')->delete($internshipProgram->company_logo);
            }
            
            $internshipProgram->delete();
            
            return redirect()->route('admin.internship-programs.index')
                ->with('success', 'Program magang/MBKM berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * News Management
     */
    public function newsIndex(Request $request)
    {
        $query = News::query();
        
        // Filter by status
        if ($request->has('status') && in_array($request->status, ['draft', 'published', 'archived'])) {
            $query->where('status', $request->status);
        }
        
        // Filter by featured
        if ($request->has('featured') && $request->featured === 'true') {
            $query->where('is_featured', true);
        }
        
        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }
        
        $news = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.news.index', compact('news'));
    }

    public function newsCreate()
    {
        return view('admin.news.create');
    }

    public function newsStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'published_at' => 'nullable|date',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            $data = $request->except(['featured_image', 'gallery_images']);
            $data['created_by'] = auth()->id();
            $data['updated_by'] = auth()->id();
            
            // Generate slug from title
            $data['slug'] = Str::slug($request->title);
            
            // Handle featured image upload
            if ($request->hasFile('featured_image')) {
                $imagePath = $request->file('featured_image')->store('news/featured', 'public');
                $data['featured_image'] = $imagePath;
            }
            
            // Handle gallery images upload
            $galleryPaths = [];
            if ($request->hasFile('gallery_images')) {
                foreach ($request->file('gallery_images') as $image) {
                    $path = $image->store('news/gallery', 'public');
                    $galleryPaths[] = $path;
                }
                $data['gallery_images'] = json_encode($galleryPaths);
            }
            
            // Convert tags to JSON
            if ($request->has('tags')) {
                $data['tags'] = json_encode($request->tags);
            }
            
            // Set published_at if status is published and no published_at provided
            if ($request->status === 'published' && empty($request->published_at)) {
                $data['published_at'] = now();
            }
            
            News::create($data);
            
            return redirect()->route('admin.news.index')
                ->with('success', 'Berita berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function newsEdit($id)
    {
        $news = News::findOrFail($id);
        
        return view('admin.news.edit', compact('news'));
    }

    public function newsUpdate(Request $request, $id)
    {
        $news = News::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'published_at' => 'nullable|date',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            $data = $request->except(['featured_image', 'gallery_images']);
            $data['updated_by'] = auth()->id();
            
            // Generate slug from title if title changed
            if ($news->title !== $request->title) {
                $data['slug'] = Str::slug($request->title);
            }
            
            // Handle featured image upload
            if ($request->hasFile('featured_image')) {
                // Delete old featured image if exists
                if ($news->featured_image) {
                    Storage::disk('public')->delete($news->featured_image);
                }
                
                $imagePath = $request->file('featured_image')->store('news/featured', 'public');
                $data['featured_image'] = $imagePath;
            }
            
            // Handle gallery images upload
            if ($request->hasFile('gallery_images')) {
                // Delete old gallery images if exists
                if ($news->gallery_images) {
                    foreach (json_decode($news->gallery_images) as $oldImage) {
                        Storage::disk('public')->delete($oldImage);
                    }
                }
                
                $galleryPaths = [];
                foreach ($request->file('gallery_images') as $image) {
                    $path = $image->store('news/gallery', 'public');
                    $galleryPaths[] = $path;
                }
                $data['gallery_images'] = json_encode($galleryPaths);
            }
            
            // Convert tags to JSON
            if ($request->has('tags')) {
                $data['tags'] = json_encode($request->tags);
            }
            
            // Set published_at if status is published and no published_at provided
            if ($request->status === 'published' && empty($news->published_at) && empty($request->published_at)) {
                $data['published_at'] = now();
            }
            
            $news->update($data);
            
            return redirect()->route('admin.news.index')
                ->with('success', 'Berita berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function newsDestroy($id)
    {
        $news = News::findOrFail($id);
        
        try {
            // Delete featured image if exists
            if ($news->featured_image) {
                Storage::disk('public')->delete($news->featured_image);
            }
            
            // Delete gallery images if exists
            if ($news->gallery_images) {
                foreach (json_decode($news->gallery_images) as $image) {
                    Storage::disk('public')->delete($image);
                }
            }
            
            $news->delete();
            
            return redirect()->route('admin.news.index')
                ->with('success', 'Berita berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * About Page Management
     */
    public function aboutIndex()
    {
        $aboutSections = AboutPageContent::ordered()->get();
        
        return view('admin.about.index', compact('aboutSections'));
    }

    public function aboutCreate()
    {
        return view('admin.about.create');
    }

    public function aboutStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            $data = $request->except('image');
            
            // Handle image upload
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('about', 'public');
                $data['image'] = $imagePath;
            }
            
            // Set order if not provided
            if (empty($request->order)) {
                $maxOrder = AboutPageContent::max('order') ?? 0;
                $data['order'] = $maxOrder + 1;
            }
            
            AboutPageContent::create($data);
            
            return redirect()->route('admin.about.index')
                ->with('success', 'Bagian halaman about berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function aboutEdit($id)
    {
        $aboutSection = AboutPageContent::findOrFail($id);
        
        return view('admin.about.edit', compact('aboutSection'));
    }

    public function aboutUpdate(Request $request, $id)
    {
        $aboutSection = AboutPageContent::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            $data = $request->except('image');
            
            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($aboutSection->image) {
                    Storage::disk('public')->delete($aboutSection->image);
                }
                
                $imagePath = $request->file('image')->store('about', 'public');
                $data['image'] = $imagePath;
            }
            
            $aboutSection->update($data);
            
            return redirect()->route('admin.about.index')
                ->with('success', 'Bagian halaman about berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function aboutDestroy($id)
    {
        $aboutSection = AboutPageContent::findOrFail($id);
        
        try {
            // Delete image if exists
            if ($aboutSection->image) {
                Storage::disk('public')->delete($aboutSection->image);
            }
            
            $aboutSection->delete();
            
            return redirect()->route('admin.about.index')
                ->with('success', 'Bagian halaman about berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function aboutReorder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order' => 'required|array',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid data'
            ]);
        }
        
        try {
            foreach ($request->order as $index => $id) {
                AboutPageContent::where('id', $id)->update(['order' => $index + 1]);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Urutan berhasil diperbarui.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Contact Information Management
     */
    public function contactIndex()
    {
        $contactInfo = ContactInformation::getAllContacts();
        
        return view('admin.contact.index', compact('contactInfo'));
    }

    public function contactUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'whatsapp' => 'nullable|string|max:50',
            'instagram' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'youtube' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'map_embed' => 'nullable|string',
            'office_hours' => 'nullable|string|max:255',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            foreach ($request->except(['_token', '_method']) as $key => $value) {
                ContactInformation::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }
            
            return redirect()->route('admin.contact.index')
                ->with('success', 'Informasi kontak berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Newsletter Subscribers Management
     */
    public function subscribersIndex(Request $request)
    {
        $query = NewsletterSubscriber::query();
        
        // Filter by status
        if ($request->has('status') && in_array($request->status, ['active', 'inactive', 'unverified'])) {
            if ($request->status === 'unverified') {
                $query->where('is_verified', false);
            } else {
                $query->where('status', $request->status);
            }
        }
        
        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }
        
        $subscribers = $query->orderBy('subscribed_at', 'desc')->paginate(20);
        
        return view('admin.subscribers.index', compact('subscribers'));
    }

    public function subscriberDestroy($id)
    {
        $subscriber = NewsletterSubscriber::findOrFail($id);
        
        try {
            $subscriber->delete();
            
            return redirect()->route('admin.subscribers.index')
                ->with('success', 'Subscriber berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function subscriberExport()
    {
        $subscribers = NewsletterSubscriber::active()->get();
        
        $csvHeader = ['Email', 'Name', 'Subscribed At', 'Status'];
        $csvData = [];
        
        foreach ($subscribers as $subscriber) {
            $csvData[] = [
                $subscriber->email,
                $subscriber->name,
                $subscriber->subscribed_at,
                $subscriber->status
            ];
        }
        
        $filename = 'newsletter_subscribers_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($csvHeader, $csvData) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $csvHeader);
            
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Site Settings Management
     */
    public function settingsIndex()
    {
        $settings = SiteSettings::getAllSettings();
        
        return view('admin.settings.index', compact('settings'));
    }

    public function settingsUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'site_name' => 'required|string|max:255',
            'site_description' => 'nullable|string|max:500',
            'site_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'site_favicon' => 'nullable|image|mimes:ico,png|max:1024',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
            'google_analytics_id' => 'nullable|string|max:50',
            'maintenance_mode' => 'boolean',
            'maintenance_message' => 'nullable|string|max:500',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            $data = $request->except(['site_logo', 'site_favicon']);
            
            // Handle site logo upload
            if ($request->hasFile('site_logo')) {
                $logoPath = $request->file('site_logo')->store('settings', 'public');
                $data['site_logo'] = $logoPath;
            }
            
            // Handle site favicon upload
            if ($request->hasFile('site_favicon')) {
                $faviconPath = $request->file('site_favicon')->store('settings', 'public');
                $data['site_favicon'] = $faviconPath;
            }
            
            foreach ($data as $key => $value) {
                SiteSettings::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }
            
            return redirect()->route('admin.settings.index')
                ->with('success', 'Pengaturan situs berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Job Applications Management
     */
    public function jobApplicationsIndex(Request $request)
    {
        $query = JobApplication::with('careerOpportunity');
        
        // Filter by status
        if ($request->has('status') && in_array($request->status, ['pending', 'reviewed', 'accepted', 'rejected'])) {
            $query->where('status', $request->status);
        }
        
        // Filter by career opportunity
        if ($request->has('career_opportunity_id')) {
            $query->where('career_opportunity_id', $request->career_opportunity_id);
        }
        
        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        $applications = $query->orderBy('created_at', 'desc')->paginate(20);
        
        $careerOpportunities = CareerOpportunity::active()->get();
        
        return view('admin.job-applications.index', compact('applications', 'careerOpportunities'));
    }

    public function jobApplicationShow($id)
    {
        $application = JobApplication::with('careerOpportunity')->findOrFail($id);
        
        return view('admin.job-applications.show', compact('application'));
    }

    public function jobApplicationUpdateStatus(Request $request, $id)
    {
        $application = JobApplication::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,reviewed,accepted,rejected',
            'notes' => 'nullable|string|max:1000',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            $application->update([
                'status' => $request->status,
                'notes' => $request->notes,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);
            
            return redirect()->back()
                ->with('success', 'Status aplikasi berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function jobApplicationDestroy($id)
    {
        $application = JobApplication::findOrFail($id);
        
        try {
            // Delete resume if exists
            if ($application->resume_path) {
                Storage::disk('public')->delete($application->resume_path);
            }
            
            // Delete portfolio if exists
            if ($application->portfolio_path) {
                Storage::disk('public')->delete($application->portfolio_path);
            }
            
            $application->delete();
            
            return redirect()->route('admin.job-applications.index')
                ->with('success', 'Aplikasi pekerjaan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Internship Registrations Management
     */
    public function internshipRegistrationsIndex(Request $request)
    {
        $query = InternshipRegistration::with('internshipProgram');
        
        // Filter by status
        if ($request->has('status') && in_array($request->status, ['pending', 'reviewed', 'accepted', 'rejected'])) {
            $query->where('status', $request->status);
        }
        
        // Filter by internship program
        if ($request->has('internship_program_id')) {
            $query->where('internship_program_id', $request->internship_program_id);
        }
        
        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        $registrations = $query->orderBy('created_at', 'desc')->paginate(20);
        
        $internshipPrograms = InternshipProgram::active()->get();
        
        return view('admin.internship-registrations.index', compact('registrations', 'internshipPrograms'));
    }

    public function internshipRegistrationShow($id)
    {
        $registration = InternshipRegistration::with('internshipProgram')->findOrFail($id);
        
        return view('admin.internship-registrations.show', compact('registration'));
    }

    public function internshipRegistrationUpdateStatus(Request $request, $id)
    {
        $registration = InternshipRegistration::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,reviewed,accepted,rejected',
            'notes' => 'nullable|string|max:1000',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            $registration->update([
                'status' => $request->status,
                'notes' => $request->notes,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);
            
            return redirect()->back()
                ->with('success', 'Status pendaftaran berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function internshipRegistrationDestroy($id)
    {
        $registration = InternshipRegistration::findOrFail($id);
        
        try {
            // Delete resume if exists
            if ($registration->resume_path) {
                Storage::disk('public')->delete($registration->resume_path);
            }
            
            // Delete portfolio if exists
            if ($registration->portfolio_path) {
                Storage::disk('public')->delete($registration->portfolio_path);
            }
            
            // Delete transcript if exists
            if ($registration->transcript_path) {
                Storage::disk('public')->delete($registration->transcript_path);
            }
            
            $registration->delete();
            
            return redirect()->route('admin.internship-registrations.index')
                ->with('success', 'Pendaftaran magang berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * User Management (Admin Users)
     */
    public function usersIndex()
    {
        $users = User::where('is_admin', true)->orderBy('name')->get();
        
        return view('admin.users.index', compact('users'));
    }

    public function userCreate()
    {
        return view('admin.users.create');
    }

    public function userStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'is_active' => 'boolean',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'is_admin' => true,
                'is_active' => $request->is_active ?? true,
            ]);
            
            return redirect()->route('admin.users.index')
                ->with('success', 'Admin user berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function userEdit($id)
    {
        $user = User::where('is_admin', true)->findOrFail($id);
        
        return view('admin.users.edit', compact('user'));
    }

    public function userUpdate(Request $request, $id)
    {
        $user = User::where('is_admin', true)->findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
            'is_active' => 'boolean',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'is_active' => $request->is_active ?? $user->is_active,
            ];
            
            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }
            
            $user->update($data);
            
            return redirect()->route('admin.users.index')
                ->with('success', 'Admin user berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function userDestroy($id)
    {
        $user = User::where('is_admin', true)->findOrFail($id);
        
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return redirect()->back()
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }
        
        try {
            $user->delete();
            
            return redirect()->route('admin.users.index')
                ->with('success', 'Admin user berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}