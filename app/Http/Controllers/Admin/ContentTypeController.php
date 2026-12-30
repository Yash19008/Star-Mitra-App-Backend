<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContentType;
use App\Models\AuditLog;
use App\Helpers\Common_function;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ContentTypeController extends Controller
{
    protected string $main_module;
    protected string $currentDateTime;

    public function __construct()
    {
        $this->middleware('admin');
        $this->main_module = 'ContentTypes';
        $this->currentDateTime = Carbon::now()->toDateTimeString();
    }

    public function index(Request $request)
    {
        $data = [
            'title' => 'Content Types',
            'main_module' => $this->main_module,
            'search' => $request->input('search'),
        ];

        $query = ContentType::query();

        if (!empty($data['search'])) {
            $query->where('name', 'LIKE', '%' . $data['search'] . '%')
                  ->orWhere('slug', 'LIKE', '%' . $data['search'] . '%');
        }

        $data['results'] = $query->orderBy('id', 'DESC')->paginate(10);
        $data['tbl'] = Common_function::encrypt('content_types');
        $data['results']->appends(['search' => $data['search']]);

        return view('admin.content_types.content_types', $data);
    }

    public function add()
    {
        $data = [
            'title' => 'Add Content Type',
            'main_module' => $this->main_module,
            'method' => 'Add',
            'action' => route('content_types_admin.insert'),
            'frn_id' => 'frm_content_type',
        ];

        return view('admin.content_types.content_type_edit', $data);
    }

    public function insert(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('content_types')->whereNull('deleted_at')],
            'slug' => ['nullable', 'string', 'max:100', Rule::unique('content_types')->whereNull('deleted_at')],
            'is_active' => 'nullable|in:yes,no',
        ]);

        if ($request->filled('slug')) {
            $slug = Str::slug($request->slug);
        } else {
            $slug = Str::slug($request->name);
            $originalSlug = $slug;
            $count = 1;
            while (ContentType::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $count++;
            }
        }

        $values = [
            'name' => trim($request->name),
            'slug' => $slug,
            'is_active' => $request->is_active ?? 'yes',
            'created_by' => Auth::guard('admin')->user()->id,
            'created_at' => $this->currentDateTime,
        ];

        $contentType = ContentType::create($values);

        AuditLog::create([
            'user_id' => Auth::guard('admin')->user()->id,
            'timestamp' => $this->currentDateTime,
            'ip_address' => ip2long($request->ip()) ?: 0,
            'action' => 'Add',
            'module' => $this->main_module,
            'message' => 'Content Type newly added.',
            'old_data' => '',
            'new_data' => json_encode($values),
            'other_info' => 'Content Type ID: ' . $contentType->id,
        ]);

        return redirect()->route('content_types_admin')->with('success', 'Content Type created successfully.');
    }

    public function edit($id)
    {
        $contentType = ContentType::find($id);
        if (!$contentType) {
            return redirect()->route('content_types_admin')->withErrors(['error' => 'Content Type not found.']);
        }

        $data = [
            'title' => 'Edit Content Type',
            'main_module' => $this->main_module,
            'method' => 'Edit',
            'action' => route('content_types_admin.update', ['any' => $id]),
            'frn_id' => 'frm_content_type_edit',
            'content_type' => $contentType,
        ];

        return view('admin.content_types.content_type_edit', $data);
    }

    public function update(Request $request, $id)
    {
        $contentType = ContentType::find($id);
        if (!$contentType) {
            return redirect()->route('content_types_admin')->withErrors(['error' => 'Content Type not found.']);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('content_types')->ignore($id)->whereNull('deleted_at')],
            'slug' => ['nullable', 'string', 'max:100', Rule::unique('content_types')->ignore($id)->whereNull('deleted_at')],
            'is_active' => 'nullable|in:yes,no',
        ]);

        $oldData = [
            'name' => $contentType->name,
            'is_active' => $contentType->is_active,
            'slug' => $contentType->slug,
        ];

        if ($request->filled('slug')) {
            $slug = Str::slug($request->slug);
        } else {
            $slug = Str::slug($request->name);
            $originalSlug = $slug;
            $count = 1;
            while (ContentType::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug = $originalSlug . '-' . $count++;
            }
        }

        $updateArray = [
            'name' => trim($request->name),
            'slug' => $slug,
            'is_active' => $request->is_active ?? 'yes',
            'updated_by' => Auth::guard('admin')->user()->id,
            'updated_at' => $this->currentDateTime,
        ];

        $contentType->update($updateArray);

        AuditLog::create([
            'user_id' => Auth::guard('admin')->user()->id,
            'timestamp' => $this->currentDateTime,
            'ip_address' => ip2long($request->ip()) ?: 0,
            'action' => 'Update',
            'module' => $this->main_module,
            'message' => 'Content Type updated.',
            'old_data' => json_encode($oldData),
            'new_data' => json_encode($updateArray),
            'other_info' => 'Content Type ID: ' . $id,
        ]);

        return redirect()->route('content_types_admin')->with('success', 'Content Type updated successfully.');
    }
}
