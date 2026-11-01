<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MarketingVideo;
use App\Models\MarketingVideoCategory;
use App\Models\AuditLog;
use App\Helpers\Common_function;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class MarketingVideoAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
        $this->main_module = 'Marketing Videos';
        $current = Carbon::now();
        $this->currentDateTime = $current->toDateTimeString();
    }

    /**
     * Determine video type based on links.
     */
    protected function detectVideoType(?string $youtubeLink, ?string $vimeoLink): ?string
    {
        if (!empty($youtubeLink) && !empty($vimeoLink)) {
            return 'both';
        }
        if (!empty($youtubeLink)) {
            return 'youtube';
        }
        if (!empty($vimeoLink)) {
            return 'vimeo';
        }
        return null;
    }

    /**
     * Display list of marketing videos.
     */
    public function index(Request $request)
    {
        $data = [
            'title' => 'Marketing Videos',
            'main_module' => $this->main_module
        ];

        $data['search'] = $request->input('search');
        $query = MarketingVideo::with('marketing_video_category');

        if (!empty($data['search'])) {
            $search = $data['search'];
            $query->where(function ($q) use ($search) {
                $q->where('id', 'LIKE', '%' . $search . '%')
                    ->orWhere('remarks', 'LIKE', '%' . $search . '%')
                    ->orWhereHas('marketing_video_category', function ($catQ) use ($search) {
                        $catQ->where('category_name', 'LIKE', '%' . $search . '%');
                    });
            });
        }

        $data['results'] = $query->orderBy('id', 'DESC')->paginate(10);
        $data['tbl'] = Common_function::encrypt('marketing_videos');
        $data['results']->appends(['search' => $data['search']]);

        return view('admin.marketing_videos.marketing_videos', $data);
    }

    /**
     * Add marketing video form.
     */
    public function add()
    {
        $data = [
            'title' => 'Add Marketing Video',
            'main_module' => $this->main_module,
            'method' => 'Add',
            'action' => route('marketing_videos_admin.insert'),
            'frn_id' => 'frm_marketing_video',
            'marketing_category' => MarketingVideoCategory::with(['children' => function($q) { $q->where('is_active', 'yes')->orderBy('category_name', 'ASC'); }])->whereNull('parent_id')->where('is_active', 'yes')->orderBy('category_name', 'ASC')->get()
        ];

        return view('admin.marketing_videos.marketing_video_edit', $data);
    }

    /**
     * Store marketing video.
     */
    public function insert(Request $request)
    {
        $request->validate([
            'marketing_video_category_id' => 'required',
            'youtube_link' => 'nullable|url',
            'vimeo_link' => 'nullable|url',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240'
        ]);

        if (!$request->hasFile('file') && empty($request->youtube_link) && empty($request->vimeo_link)) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Please provide at least a YouTube Link, Vimeo Link, or Poster Image.']);
        }

        $values = [
            'marketing_video_category_id' => $request->marketing_video_category_id ?: null,
            'youtube_link' => $request->youtube_link ?: null,
            'vimeo_link' => $request->vimeo_link ?: null,
            'video_type' => $this->detectVideoType($request->youtube_link, $request->vimeo_link),
            'remarks' => $request->remarks ?: null,
            'is_paid' => in_array($request->is_paid, ['free', 'paid']) ? $request->is_paid : 'free',
            'is_new' => $request->is_new ?? 'false',
            'is_new_expiry' => $request->is_new_expiry ? Carbon::now()->addDays($request->is_new_expiry)->toDateTimeString() : null,
            'is_new_days' => $request->is_new_expiry ?? null,
            'created_at' => $this->currentDateTime,
            'created_by' => Auth::guard('admin')->user()->id,
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileNamePhoto = time() . '_' . trim($file->getClientOriginalName());
            $file->storeAs('uploads/marketing_videos', $fileNamePhoto, 'public');
            $values['poster'] = $fileNamePhoto;
        }

        $video = MarketingVideo::create($values);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::guard('admin')->user()->id,
            'timestamp' => $this->currentDateTime,
            'ip_address' => ip2long($request->ip()) ?: 0,
            'action' => 'Add',
            'module' => $this->main_module,
            'message' => 'Marketing Video newly added.',
            'old_data' => '',
            'new_data' => json_encode($values),
            'other_info' => 'Video ID: ' . $video->id,
        ]);

        return redirect()->route('marketing_videos_admin')->withInput()->withSuccess('Marketing Video has been added successfully.');
    }

    /**
     * Edit marketing video form.
     */
    public function edit($id)
    {
        $video = MarketingVideo::find($id);
        if (!$video) {
            return redirect()->route('marketing_videos_admin')->withErrors(['error' => 'Marketing Video not found.']);
        }

        $data = [
            'title' => 'Edit Marketing Video',
            'main_module' => $this->main_module,
            'method' => 'Edit',
            'action' => route('marketing_videos_admin.update', ['any' => $id]),
            'frn_id' => 'frm_marketing_video_edit',
            'marketing' => $video,
            'marketing_category' => MarketingVideoCategory::with(['children' => function($q) { $q->where('is_active', 'yes')->orderBy('category_name', 'ASC'); }])->whereNull('parent_id')->where('is_active', 'yes')->orderBy('category_name', 'ASC')->get()
        ];

        return view('admin.marketing_videos.marketing_video_edit', $data);
    }

    /**
     * Update marketing video.
     */
    public function update(Request $request, $id)
    {
        $video = MarketingVideo::find($id);
        if (!$video) {
            return redirect()->route('marketing_videos_admin')->withErrors(['error' => 'Marketing Video not found.']);
        }

        $request->validate([
            'marketing_video_category_id' => 'required',
            'youtube_link' => 'nullable|url',
            'vimeo_link' => 'nullable|url',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240'
        ]);

        if (!$request->hasFile('file') && empty($request->youtube_link) && empty($request->vimeo_link) && empty($video->poster) && empty($video->youtube_link) && empty($video->vimeo_link)) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Please provide at least a YouTube Link, Vimeo Link, or Poster Image.']);
        }

        $oldData = [
            'marketing_video_category_id' => $video->marketing_video_category_id,
            'youtube_link' => $video->youtube_link,
            'vimeo_link' => $video->vimeo_link,
            'remarks' => $video->remarks,
            'is_paid' => $video->is_paid,
            'poster' => $video->poster,
            'created_by' => $video->created_by,
            'created_at' => $video->created_at,
        ];

        $updateArray = [
            'marketing_video_category_id' => $request->marketing_video_category_id ?: null,
            'youtube_link' => $request->youtube_link ?: null,
            'vimeo_link' => $request->vimeo_link ?: null,
            'video_type' => $this->detectVideoType($request->youtube_link, $request->vimeo_link),
            'remarks' => $request->remarks ?: null,
            'is_paid' => in_array($request->is_paid, ['free', 'paid']) ? $request->is_paid : 'free',
            'updated_by' => Auth::guard('admin')->user()->id,
            'updated_at' => $this->currentDateTime,
        ];

        if ($video->is_new_days != $request->is_new_expiry) {
            $updateArray['is_new'] = $request->is_new ?? 'false';
            $updateArray['is_new_expiry'] = $request->is_new_expiry ? Carbon::now()->addDays($request->is_new_expiry)->toDateTimeString() : null;
            $updateArray['is_new_days'] = $request->is_new_expiry;
        }

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileNamePhoto = time() . '_' . trim($file->getClientOriginalName());
            $file->storeAs('uploads/marketing_videos', $fileNamePhoto, 'public');
            $updateArray['poster'] = $fileNamePhoto;
        }

        $video->update($updateArray);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::guard('admin')->user()->id,
            'timestamp' => $this->currentDateTime,
            'ip_address' => ip2long($request->ip()) ?: 0,
            'action' => 'Update',
            'module' => $this->main_module,
            'message' => 'Marketing Video has been updated.',
            'old_data' => json_encode($oldData),
            'new_data' => json_encode($updateArray),
            'other_info' => 'Video ID: ' . $id,
        ]);

        return redirect()->route('marketing_videos_admin')->with('success', 'Marketing Video has been updated successfully.');
    }

    /**
     * Video categories list.
     */
    public function category_list(Request $request)
    {
        $data = [
            'title' => 'Marketing Video Categories',
            'main_module' => $this->main_module
        ];

        $data['search'] = $request->input('search');
        $query = MarketingVideoCategory::with('parent');

        if (!empty($data['search'])) {
            $query->where('category_name', 'LIKE', '%' . $data['search'] . '%');
        }

        $data['results'] = $query->orderBy('id', 'DESC')->paginate(10);
        $data['tbl'] = Common_function::encrypt('marketing_video_categories');
        $data['results']->appends(['search' => $data['search']]);

        return view('admin.marketing_videos.marketing_video_category', $data);
    }

    /**
     * Add category form.
     */
    public function category_add()
    {
        $data = [
            'title' => 'Add Marketing Video Category',
            'main_module' => $this->main_module,
            'method' => 'Add',
            'action' => route('marketing_video_cat_admin.insert'),
            'frn_id' => 'frm_marketing_video_cat',
            'parent_categories' => MarketingVideoCategory::where(function($q) { $q->whereNull('parent_id')->orWhere('parent_id', 0); })->orderBy('category_name', 'ASC')->get(),
        ];

        return view('admin.marketing_videos.marketing_video_category_edit', $data);
    }

    /**
     * Store category.
     */
    public function category_insert(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:marketing_video_categories,id',
            'icon' => 'nullable|image|mimes:png|dimensions:max_width=512,max_height=512',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240'
        ]);

        $catValues = [
            'category_name' => $request->category_name,
            'parent_id' => $request->parent_id ?: null,
            'created_at' => $this->currentDateTime,
            'created_by' => Auth::guard('admin')->user()->id,
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileNamePhoto = time() . '_' . trim($file->getClientOriginalName());
            $file->storeAs('uploads/marketing_videos', $fileNamePhoto, 'public');
            $catValues['thumbnail_image'] = $fileNamePhoto;
        }

        if ($request->hasFile('icon')) {
            $iconFile = $request->file('icon');
            $iconFileName = time() . '_icon_' . trim($iconFile->getClientOriginalName());
            $iconFile->storeAs('uploads/marketing_videos', $iconFileName, 'public');
            $catValues['icon'] = $iconFileName;
        }

        $category = MarketingVideoCategory::create($catValues);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::guard('admin')->user()->id,
            'timestamp' => $this->currentDateTime,
            'ip_address' => ip2long($request->ip()) ?: 0,
            'action' => 'Add',
            'module' => $this->main_module,
            'message' => 'Marketing video category newly added.',
            'old_data' => '',
            'new_data' => json_encode($catValues),
            'other_info' => 'Category ID: ' . $category->id,
        ]);

        return redirect()->route('marketing_video_cat_admin')->withInput()->withSuccess('Marketing video category has been added successfully.');
    }

    /**
     * Edit category form.
     */
    public function category_edit($id)
    {
        $category = MarketingVideoCategory::find($id);
        if (!$category) {
            return redirect()->route('marketing_video_cat_admin')->withErrors(['error' => 'Category not found.']);
        }

        $data = [
            'title' => 'Edit Marketing Video Category',
            'main_module' => $this->main_module,
            'method' => 'Edit',
            'action' => route('marketing_video_cat_admin.update', ['any' => $id]),
            'frn_id' => 'frm_marketing_video_cat',
            'marketing_category' => $category,
            'parent_categories' => MarketingVideoCategory::where(function($q) { $q->whereNull('parent_id')->orWhere('parent_id', 0); })->where('id', '!=', $id)->orderBy('category_name', 'ASC')->get(),
        ];

        return view('admin.marketing_videos.marketing_video_category_edit', $data);
    }

    /**
     * Update category.
     */
    public function category_update(Request $request, $id)
    {
        $category = MarketingVideoCategory::find($id);
        if (!$category) {
            return redirect()->route('marketing_video_cat_admin')->withErrors(['error' => 'Category not found.']);
        }

        $request->validate([
            'category_name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:marketing_video_categories,id|not_in:' . $id,
            'icon' => 'nullable|image|mimes:png|dimensions:max_width=512,max_height=512',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240'
        ]);

        $oldData = [
            'category_name' => $category->category_name,
            'thumbnail_image' => $category->thumbnail_image,
            'icon' => $category->icon,
            'is_active' => $category->is_active,
            'created_by' => $category->created_by,
            'created_at' => $category->created_at
        ];

        $updateArray = [
            'category_name' => $request->category_name,
            'parent_id' => $request->parent_id ?: null,
            'updated_by' => Auth::guard('admin')->user()->id,
            'updated_at' => $this->currentDateTime,
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileNamePhoto = time() . '_' . trim($file->getClientOriginalName());
            $file->storeAs('uploads/marketing_videos', $fileNamePhoto, 'public');
            $updateArray['thumbnail_image'] = $fileNamePhoto;
        }

        if ($request->hasFile('icon')) {
            $iconFile = $request->file('icon');
            $iconFileName = time() . '_icon_' . trim($iconFile->getClientOriginalName());
            $iconFile->storeAs('uploads/marketing_videos', $iconFileName, 'public');
            $updateArray['icon'] = $iconFileName;
        }

        $category->update($updateArray);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::guard('admin')->user()->id,
            'timestamp' => $this->currentDateTime,
            'ip_address' => ip2long($request->ip()) ?: 0,
            'action' => 'Update',
            'module' => $this->main_module,
            'message' => 'Marketing video category has been updated.',
            'old_data' => json_encode($oldData),
            'new_data' => json_encode($updateArray),
            'other_info' => 'Category ID: ' . $id,
        ]);

        return redirect()->route('marketing_video_cat_admin')->with('success', 'Marketing video category has been updated successfully.');
    }
}

