<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use App\Services\Admin\NewsService;

class NewsController extends Controller
{
    protected $newsService;

    public function __construct(NewsService $newsService)
    {
        $this->newsService = $newsService;
    }
    // LIST BERITA
    public function index(Request $request)
    {
        $status = $request->query('status');
        
        $query = News::latest();
        
        if ($status && in_array($status, ['published', 'draft'])) {
            $query->where('status', $status);
        }
        
        $news = $query->paginate(10)->withQueryString();
        
        $todayCount = News::whereDate('created_at', today())->count();
        $publishedCount = News::where('status', 'published')->count();
        $draftCount = News::where('status', 'draft')->count();
        $totalCount = News::count(); 
        
        return view('admin.news.index', [
            'news' => $news,
            'todayCount' => $todayCount,
            'publishedCount' => $publishedCount, 
            'draftCount' => $draftCount,
            'totalCount' => $totalCount
        ]);
    }

    // FORM TAMBAH
    public function create()
    {
        return view('admin.news.create');
    }

    // SIMPAN BERITA BARU
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:200',
            'content' => 'required',
            'image' => 'required|image|max:10240',
            'status' => 'required|in:draft,published'
        ]);

        if (!$request->hasFile('image')) {
            return back()->withErrors(['image' => 'File gambar tidak ditemukan.']);
        }

        $imagePath = $this->newsService->uploadThumbnail($request->file('image'));
        $slug = $this->newsService->generateSlug($request->title);

        $this->newsService->createNews([
            'title' => $request->title,
            'slug' => $slug,
            'content' => $request->content,
            'image' => $imagePath,
            'status' => $request->status
        ], auth()->id());

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil ditambahkan!');
    }

    // FORM EDIT
    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    // UPDATE BERITA
    public function update(Request $request, News $news)
    {
        $request->validate([
            'title' => 'required|max:200',
            'content' => 'required',
            'image' => 'image|max:10240', // optional untuk update
            'status' => 'required|in:draft,published'
        ]);

        $data = $request->only(['title', 'content', 'status']);

        if ($request->hasFile('image')) {
            $this->newsService->deleteThumbnail($news->image);
            $data['image'] = $this->newsService->uploadThumbnail($request->file('image'));
        }

        if ($news->title != $request->title) {
            $data['slug'] = $this->newsService->generateSlug($request->title, $news->id);
        }

        $this->newsService->updateNews($news, $data);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diupdate!');
    }

    // HAPUS BERITA
    public function destroy(News $news)
    {
        $this->newsService->deleteNews($news);
        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus!');
    }
}