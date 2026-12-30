<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OtherCalculator;
use App\Models\OtherCalculatorCategory;
use App\Models\AuditLog;
use App\Helpers\Common_function;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class OtherCalculatorsController extends Controller
{
    protected string $main_module;
    protected string $currentDateTime;

    public function __construct()
    {
        $this->middleware('admin');
        $this->main_module = 'OtherCalculators';
        $this->currentDateTime = Carbon::now()->toDateTimeString();
    }

    public function index(Request $request)
    {
        $data = [
            'title' => 'Other Calculators',
            'main_module' => $this->main_module,
            'search' => $request->input('search'),
        ];

        $query = OtherCalculator::with('other_category');

        if (!empty($data['search'])) {
            $query->whereHas('other_category', function ($q) use ($data) {
                $q->where('category_name', 'LIKE', '%' . $data['search'] . '%');
            });
        }

        $data['results'] = $query->orderBy('id', 'DESC')->paginate(10);
        $data['tbl'] = Common_function::encrypt('other_calculators');
        $data['results']->appends(['search' => $data['search']]);

        return view('admin.other_calculators.other_calculators', $data);
    }

    public function other_admin_list(Request $request)
    {
        $data = [
            'title' => 'Other Calculators Category List',
            'main_module' => $this->main_module,
            'search' => $request->input('search'),
        ];

        $query = OtherCalculatorCategory::query();

        if (!empty($data['search'])) {
            $query->where('category_name', 'LIKE', '%' . $data['search'] . '%');
        }

        $data['results'] = $query->orderBy('id', 'DESC')->paginate(10);
        $data['tbl'] = Common_function::encrypt('other_calculator_categories');
        $data['results']->appends(['search' => $data['search']]);

        return view('admin.other_calculators.other_calculators_category', $data);
    }

    public function add()
    {
        $data = [
            'title' => 'Add Other Calculators',
            'main_module' => $this->main_module,
            'method' => 'Add',
            'action' => url('admin/other-calculators/insert'),
            'frn_id' => 'frm_other_calculators',
            'other_calculator_category' => OtherCalculatorCategory::where('is_active', 'yes')->get(),
        ];

        return view('admin.other_calculators.other_calculators_edit', $data);
    }

    public function other_admin_add()
    {
        $data = [
            'title' => 'Add Other Calculators Category',
            'main_module' => $this->main_module,
            'method' => 'Add',
            'action' => url('admin/other-calculators-cat/insert'),
            'frn_id' => 'frm_other_calculators_cat',
        ];

        return view('admin.other_calculators.other_calculators_cat_edit', $data);
    }

    public function insert(Request $request)
    {
        $request->validate([
            'other_calculator_category_id' => 'required',
            'icon' => 'nullable|image|mimes:png|max:2048',
            'link' => 'required|string|max:500',
            'is_paid' => 'nullable|in:free,paid',
        ]);

        $calcValues = array_merge([
            'other_calculator_category_id' => $request->other_calculator_category_id,
            'link' => $request->link,
            'is_paid' => $request->is_paid ?? 'free',
            'remarks' => !empty($request->remark) ? $request->remark : null,
            'created_at' => $this->currentDateTime,
            'created_by' => Auth::guard('admin')->user()->id,
        ], $this->buildNewFlagPayload($request));

        if ($request->hasFile('icon')) {
            $iconFile = $request->file('icon');
            $iconFileName = time() . '_icon_' . trim($iconFile->getClientOriginalName());
            $iconFile->storeAs('uploads/other_calculators', $iconFileName, 'public');
            $calcValues['icon'] = $iconFileName;
        }

        OtherCalculator::create($calcValues);

        $newData = [
            'other_calculator_category_id' => $request->other_calculator_category_id,
            'icon' => $calcValues['icon'] ?? null,
            'link' => $request->link,
            'is_paid' => $calcValues['is_paid'],
            'remark' => !empty($request->remark) ? $request->remark : null,
            'created_at' => $this->currentDateTime,
            'created_by' => Auth::guard('admin')->user()->id,
        ];

        AuditLog::create([
            'user_id' => Auth::guard('admin')->user()->id,
            'timestamp' => $this->currentDateTime,
            'ip_address' => ip2long($request->ip()),
            'action' => 'Add',
            'module' => 'Other Calculators',
            'message' => 'Other Calculators newly added.',
            'old_data' => '',
            'new_data' => json_encode($newData),
            'other_info' => '',
        ]);

        return redirect()->route('other_calculators_admin')
            ->withInput()
            ->withSuccess('Other Calculator has been added successfully.');
    }

    public function other_admin_insert(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
            'icon' => 'nullable|image|mimes:png|dimensions:max_width=512,max_height=512',
        ]);

        $catValues = [
            'category_name' => $request->category_name,
            'created_at' => $this->currentDateTime,
            'created_by' => Auth::guard('admin')->user()->id,
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileNamePhoto = time() . '_' . trim($file->getClientOriginalName());
            $file->storeAs('uploads/other_calculators', $fileNamePhoto, 'public');
            $catValues['thumbnail_image'] = $fileNamePhoto;
        }

        if ($request->hasFile('icon')) {
            $iconFile = $request->file('icon');
            $iconFileName = time() . '_icon_' . trim($iconFile->getClientOriginalName());
            $iconFile->storeAs('uploads/other_calculators', $iconFileName, 'public');
            $catValues['icon'] = $iconFileName;
        }

        OtherCalculatorCategory::create($catValues);

        $newData = [
            'category_name' => $request->category_name,
            'created_at' => $this->currentDateTime,
            'created_by' => Auth::guard('admin')->user()->id,
        ];

        AuditLog::create([
            'user_id' => Auth::guard('admin')->user()->id,
            'timestamp' => $this->currentDateTime,
            'ip_address' => ip2long($request->ip()),
            'action' => 'Add',
            'module' => 'Other Calculators',
            'message' => 'Other Calculators category newly added.',
            'old_data' => '',
            'new_data' => json_encode($newData),
            'other_info' => '',
        ]);

        return redirect()->route('other_calculators_cat_admin')
            ->withInput()
            ->withSuccess('Other Calculators Category has been added successfully.');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Other Calculators',
            'main_module' => $this->main_module,
            'method' => 'Edit',
            'action' => url('admin/other-calculators/update/' . $id),
            'frn_id' => 'frm_other_calculators_edit',
            'other_calculator' => OtherCalculator::where('id', $id)->first(),
            'other_calculator_category' => OtherCalculatorCategory::where('is_active', 'yes')->get(),
        ];

        if (!empty($data['other_calculator'])) {
            return view('admin.other_calculators.other_calculators_edit', $data);
        }

        return redirect('/admin/other-calculators');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'other_calculator_category_id' => 'required',
            'icon' => 'nullable|image|mimes:png|max:2048',
            'link' => 'required|string|max:500',
            'is_paid' => 'nullable|in:free,paid',
        ]);

        $oldCalc = OtherCalculator::where('id', $id)->first();
        if (!$oldCalc) {
            return redirect('/admin/other-calculators')->with('error', 'Record not found.');
        }

        $oldData = [
            'other_calculator_category_id' => $oldCalc->other_calculator_category_id,
            'icon' => $oldCalc->icon,
            'link' => $oldCalc->link,
            'is_paid' => $oldCalc->is_paid,
            'remarks' => $oldCalc->remarks,
            'created_by' => $oldCalc->created_by,
            'created_at' => $oldCalc->created_at,
        ];

        $update_array = [
            'other_calculator_category_id' => $request->other_calculator_category_id,
            'is_paid' => $request->is_paid ?? $oldCalc->is_paid ?? 'free',
            'remarks' => !empty($request->remark) ? $request->remark : null,
            'link' => $request->link,
            'updated_by' => Auth::guard('admin')->user()->id,
            'updated_at' => $this->currentDateTime,
        ];

        if ($request->hasFile('icon')) {
            $iconFile = $request->file('icon');
            $iconFileName = time() . '_icon_' . trim($iconFile->getClientOriginalName());
            $iconFile->storeAs('uploads/other_calculators', $iconFileName, 'public');
            $update_array['icon'] = $iconFileName;
        }

        if ($oldCalc->is_new_days != $request->is_new_expiry) {
            $update_array = array_merge($update_array, $this->buildNewFlagPayload($request));
        }

        OtherCalculator::where('id', $id)->update($update_array);

        $newData = [
            'other_calculator_category_id' => $request->other_calculator_category_id,
            'icon' => $update_array['icon'] ?? $oldCalc->icon,
            'is_paid' => $update_array['is_paid'],
            'remarks' => !empty($request->remark) ? $request->remark : null,
            'link' => $request->link,
            'updated_by' => Auth::guard('admin')->user()->id,
            'updated_at' => $this->currentDateTime,
        ];

        AuditLog::create([
            'user_id' => Auth::guard('admin')->user()->id,
            'timestamp' => $this->currentDateTime,
            'ip_address' => $request->ip(),
            'action' => 'Update',
            'module' => $this->main_module,
            'message' => 'Other Calculators has been updated',
            'old_data' => json_encode($oldData),
            'new_data' => json_encode($newData),
            'other_info' => '',
        ]);

        return redirect('/admin/other-calculators')->with('success', 'Other Calculator has been updated successfully.');
    }

    public function other_admin_edit($id)
    {
        $data = [
            'title' => 'Edit Other Calculators Category',
            'main_module' => $this->main_module,
            'method' => 'Edit',
            'action' => url('admin/other-calculators-cat/update/' . $id),
            'frn_id' => 'frm_other_calculators_cat',
            'other_calculator_category' => OtherCalculatorCategory::where('id', $id)->first(),
        ];

        if (!empty($data['other_calculator_category'])) {
            return view('admin.other_calculators.other_calculators_cat_edit', $data);
        }

        return redirect('/admin/other-calculators-cat');
    }

    public function other_admin_update(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
            'icon' => 'nullable|image|mimes:png|dimensions:max_width=512,max_height=512',
        ]);

        $oldCat = OtherCalculatorCategory::where('id', $id)->first();
        if (!$oldCat) {
            return redirect('/admin/other-calculators-cat')->with('error', 'Category not found.');
        }

        $oldData = [
            'category_name' => $oldCat->category_name,
            'is_active' => $oldCat->is_active,
            'created_by' => $oldCat->created_by,
            'created_at' => $oldCat->created_at,
        ];

        $update_array = [
            'category_name' => $request->category_name,
            'updated_by' => Auth::guard('admin')->user()->id,
            'updated_at' => $this->currentDateTime,
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileNamePhoto = time() . '_' . trim($file->getClientOriginalName());
            $file->storeAs('uploads/other_calculators', $fileNamePhoto, 'public');
            $update_array['thumbnail_image'] = $fileNamePhoto;
        }

        if ($request->hasFile('icon')) {
            $iconFile = $request->file('icon');
            $iconFileName = time() . '_icon_' . trim($iconFile->getClientOriginalName());
            $iconFile->storeAs('uploads/other_calculators', $iconFileName, 'public');
            $update_array['icon'] = $iconFileName;
        }

        OtherCalculatorCategory::where('id', $id)->update($update_array);

        $newData = [
            'category_name' => $request->category_name,
            'updated_by' => Auth::guard('admin')->user()->id,
            'updated_at' => $this->currentDateTime,
        ];

        AuditLog::create([
            'user_id' => Auth::guard('admin')->user()->id,
            'timestamp' => $this->currentDateTime,
            'ip_address' => $request->ip(),
            'action' => 'Update',
            'module' => $this->main_module,
            'message' => 'Other Calculators Category has been updated',
            'old_data' => json_encode($oldData),
            'new_data' => json_encode($newData),
            'other_info' => '',
        ]);

        return redirect('/admin/other-calculators-cat')->with('success', 'Other Calculators category has been updated successfully.');
    }
}
