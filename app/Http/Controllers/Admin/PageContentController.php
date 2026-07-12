<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PageContentController extends Controller
{
    /**
     * Display a listing of page contents, grouped by pages.
     */
    public function index(Request $request)
    {
        $activeTab = $request->query('tab', 'home');
        
        $contents = PageContent::orderBy('page')
            ->orderBy('category')
            ->orderBy('order')
            ->get();
            
        // Group contents by page for admin tab view
        $groupedContents = $contents->groupBy('page');

        return view('admin.page_contents.index', [
            'activeTab' => $activeTab,
            'groupedContents' => $groupedContents,
            'allContents' => $contents
        ]);
    }

    /**
     * Show the form for creating a new page content.
     */
    public function create(Request $request)
    {
        $prefillPage = $request->query('page', 'home');
        $prefillCategory = $request->query('category', 'hero');

        return view('admin.page_contents.create', [
            'prefillPage' => $prefillPage,
            'prefillCategory' => $prefillCategory
        ]);
    }

    /**
     * Store a newly created page content in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'page' => 'required|in:home,pesantren,smpit,ma',
            'category' => 'required|string|max:50',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'image' => 'nullable|image|max:10240',
            'extra_1' => 'nullable|string|max:2000',
            'extra_2' => 'nullable|string|max:2000',
            'order' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive'
        ]);

        $data = $request->only([
            'page', 'category', 'title', 'subtitle', 'content', 'extra_1', 'extra_2', 'order', 'status'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('page_contents', 'public');
        }

        $data['user_id'] = auth()->id();

        PageContent::create($data);

        return redirect()->route('admin.page-contents.index', ['tab' => $request->page])
            ->with('success', 'Konten berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified page content.
     */
    public function edit($id)
    {
        $content = PageContent::findOrFail($id);
        return view('admin.page_contents.edit', compact('content'));
    }

    /**
     * Update the specified page content in storage.
     */
    public function update(Request $request, $id)
    {
        $content = PageContent::findOrFail($id);

        $request->validate([
            'page' => 'required|in:home,pesantren,smpit,ma',
            'category' => 'required|string|max:50',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'image' => 'nullable|image|max:10240',
            'extra_1' => 'nullable|string|max:2000',
            'extra_2' => 'nullable|string|max:2000',
            'order' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive'
        ]);

        $data = $request->only([
            'page', 'category', 'title', 'subtitle', 'content', 'extra_1', 'extra_2', 'order', 'status'
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($content->image) {
                Storage::disk('public')->delete($content->image);
            }
            $data['image'] = $request->file('image')->store('page_contents', 'public');
        }

        $content->update($data);

        return redirect()->route('admin.page-contents.index', ['tab' => $request->page])
            ->with('success', 'Konten berhasil diperbarui!');
    }

    /**
     * Remove the specified page content from storage.
     */
    public function destroy($id)
    {
        $content = PageContent::findOrFail($id);
        $page = $content->page;

        if ($content->image) {
            Storage::disk('public')->delete($content->image);
        }

        $content->delete();

        return redirect()->route('admin.page-contents.index', ['tab' => $page])
            ->with('success', 'Konten berhasil dihapus!');
    }
}
