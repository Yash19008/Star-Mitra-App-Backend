<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Popup;
use Illuminate\Support\Facades\Storage;

class PopupController extends Controller
{
    public function index()
    {
        $main_module = 'Popups';
        $popups = Popup::orderBy('id', 'desc')->paginate(10);
        return view('admin.popups.index', compact('popups', 'main_module'));
    }

    public function create()
    {
        $main_module = 'Popups';
        return view('admin.popups.create', compact('main_module'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:one_time,validity',
            'image' => 'required_without:content|nullable|image|max:2048',
            'link' => 'nullable|url',
            'start_date' => 'required_if:type,validity|nullable|date',
            'expiry_date' => 'required_if:type,validity|nullable|date|after_or_equal:start_date',
            'is_active' => 'required|in:yes,no',
            'title' => 'nullable|string|max:255',
            'content' => 'required_without:image|nullable|string',
        ]);

        $data = $request->except(['image']);

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->storeAs('public/popups', $imageName);
            $data['image'] = $imageName;
        }

        Popup::create($data);

        return redirect()->route('admin.popups.index')->with('success', 'Popup created successfully.');
    }

    public function edit($id)
    {
        $main_module = 'Popups';
        $popup = Popup::findOrFail($id);
        return view('admin.popups.edit', compact('popup', 'main_module'));
    }

    public function update(Request $request, $id)
    {
        $popup = Popup::findOrFail($id);

        $request->validate([
            'type' => 'required|in:one_time,validity',
            'image' => 'nullable|image|max:2048',
            'link' => 'nullable|url',
            'start_date' => 'required_if:type,validity|nullable|date',
            'expiry_date' => 'required_if:type,validity|nullable|date|after_or_equal:start_date',
            'is_active' => 'required|in:yes,no',
            'title' => 'nullable|string|max:255',
            'content' => 'nullable|string',
        ]);

        $data = $request->except(['image']);

        if ($request->hasFile('image')) {
            if ($popup->image) {
                Storage::delete('public/popups/' . $popup->image);
            }
            $imageName = time() . '.' . $request->image->extension();
            $request->image->storeAs('public/popups', $imageName);
            $data['image'] = $imageName;
        }

        $popup->update($data);

        return redirect()->route('admin.popups.index')->with('success', 'Popup updated successfully.');
    }

    public function destroy($id)
    {
        $popup = Popup::findOrFail($id);
        if ($popup->image) {
            Storage::delete('public/popups/' . $popup->image);
        }
        $popup->delete();

        return redirect()->route('admin.popups.index')->with('success', 'Popup deleted successfully.');
    }
}
