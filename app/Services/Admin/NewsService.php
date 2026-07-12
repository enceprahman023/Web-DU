<?php

namespace App\Services\Admin;

use App\Models\News;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsService
{
    public function generateSlug($title, $ignoreId = null)
    {
        $slug = Str::slug($title);
        $query = News::where('slug', 'LIKE', $slug . '%');
        
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }
        
        $count = $query->count();
        if ($count > 0) {
            $slug = $slug . '-' . ($count + 1);
        }
        return $slug;
    }

    public function uploadThumbnail($file)
    {
        return $file->store('news', 'public');
    }

    public function deleteThumbnail($path)
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }

    public function createNews(array $data, $userId)
    {
        return News::create([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'content' => $data['content'],
            'image' => $data['image'],
            'status' => $data['status'],
            'user_id' => $userId,
            'published_at' => $data['status'] == 'published' ? now() : null
        ]);
    }

    public function updateNews(News $news, array $data)
    {
        $news->title = $data['title'];
        $news->content = $data['content'];
        $news->status = $data['status'];
        $news->published_at = $data['status'] == 'published' ? now() : null;
        
        if (isset($data['slug'])) {
            $news->slug = $data['slug'];
        }
        
        if (isset($data['image'])) {
            $news->image = $data['image'];
        }

        $news->save();
        return $news;
    }

    public function deleteNews(News $news)
    {
        $this->deleteThumbnail($news->image);
        return $news->delete();
    }
}
