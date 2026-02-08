<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CVItem;

class CVItemController extends Controller
{
    public function index()
    {
        $items = CVItem::all();
        return view('admin.cv_items.index', compact('items'));
    }

    public function create()
    {
        return view('admin.cv_items.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'section' => 'required|string',
            'title' => 'nullable|string',
            'content' => 'required|string',
        ]);

        CVItem::create($request->all());

        return redirect()->route('admin.cv_items.index')->with('success', 'CV item added successfully!');
    }

    public function edit(CVItem $cvItem)
    {
        return view('admin.cv_items.edit', compact('cvItem'));
    }

    public function update(Request $request, CVItem $cvItem)
    {
        $request->validate([
            'section' => 'required|string',
            'title' => 'nullable|string',
            'content' => 'required|string',
        ]);

        $cvItem->update($request->all());

        return redirect()->route('admin.cv_items.index')->with('success', 'CV item updated successfully!');
    }

    public function destroy(CVItem $cvItem)
    {
        $cvItem->delete();

        return redirect()->route('admin.cv_items.index')->with('success', 'CV item deleted successfully!');
    }
}
