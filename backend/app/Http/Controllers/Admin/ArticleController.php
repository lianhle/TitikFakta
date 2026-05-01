<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ArticleController extends Controller
{
    const STATUSES = [
        'draft'           => ['label' => 'Draft',              'color' => 'gray'],
        'pending_review'  => ['label' => 'Menunggu Review',    'color' => 'yellow'],
        'in_review'       => ['label' => 'Sedang Direview',    'color' => 'blue'],
        'revision_needed' => ['label' => 'Perlu Revisi',       'color' => 'orange'],
        'approved'        => ['label' => 'Disetujui',          'color' => 'green'],
        'scheduled'       => ['label' => 'Terjadwal',          'color' => 'purple'],
        'published'       => ['label' => 'Tayang',             'color' => 'emerald'],
        'correction'      => ['label' => 'Dalam Koreksi',      'color' => 'red'],
        'archived'        => ['label' => 'Diarsipkan',         'color' => 'slate'],
    ];

    // Transisi status yang diperbolehkan berdasarkan role
    const TRANSITIONS = [
        'draft'           => ['pending_review'],
        'pending_review'  => ['in_review', 'draft'],
        'in_review'       => ['revision_needed', 'approved', 'pending_review'],
        'revision_needed' => ['pending_review', 'draft'],
        'approved'        => ['scheduled', 'published', 'in_review'],
        'scheduled'       => ['published', 'approved'],
        'published'       => ['correction', 'archived'],
        'correction'      => ['published'],
        'archived'        => ['published'],
    ];

    public function index(Request $request)
    {
        // Hapus semua filter sementara sesuai instruksi, gunakan whereIn status jika perlu
        $articles = Article::with(['author', 'category'])
            ->whereIn('status', ['published', 'draft', 'pending_review', 'in_review', 'revision_needed', 'approved', 'scheduled', 'correction', 'archived'])
            ->latest()
            ->get();
            
        $categories = Category::active()->orderBy('name')->get();
        $statuses   = self::STATUSES;

        return view('admin.articles.index', compact('articles', 'categories', 'statuses'));
    }

    public function create()
    {
        $categories = Category::active()->orderBy('name')->get();
        $tags       = Tag::orderBy('name')->get();
        $statuses   = self::STATUSES;
        return view('admin.articles.create', compact('categories', 'tags', 'statuses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'excerpt'      => 'nullable|string|max:500',
            'body'         => 'required|string',
            'category_id'  => 'required|exists:categories,id',
            'status'       => 'required|in:' . implode(',', array_keys(self::STATUSES)),
            'cover_image'  => 'nullable|image|max:5120',
            'cover_caption'=> 'nullable|string|max:255',
            'seo_title'    => 'nullable|string|max:70',
            'seo_desc'     => 'nullable|string|max:160',
            'is_featured'  => 'boolean',
            'is_breaking'  => 'boolean',
            'scheduled_at' => 'nullable|date',
            'tags'         => 'nullable|array',
            'video_type'   => 'nullable|in:none,upload,youtube',
            'video_file'   => 'nullable|mimes:mp4,webm,mov|max:102400',
            'video_url'    => 'nullable|url|max:255',
            'video_caption'=> 'nullable|string|max:255',
        ]);

        $validated['author_id'] = Auth::id();
        $validated['slug']      = Str::slug($validated['title']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_breaking'] = $request->boolean('is_breaking');

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('articles/covers', 'public');
        } elseif ($request->filled('cover_image_url')) {
            $url = $request->input('cover_image_url');
            if (filter_var($url, FILTER_VALIDATE_URL) && Str::startsWith($url, ['http://', 'https://'])) {
                try {
                    $response = \Illuminate\Support\Facades\Http::timeout(10)->get($url);
                    if ($response->successful()) {
                        $contents = $response->body();
                        $info = getimagesizefromstring($contents);
                        if ($info && in_array($info['mime'], ['image/jpeg', 'image/png', 'image/webp', 'image/gif'])) {
                            if (strlen($contents) <= 5 * 1024 * 1024) {
                                $ext = image_type_to_extension($info[2]);
                                $filename = 'articles/covers/' . Str::random(40) . $ext;
                                Storage::disk('public')->put($filename, $contents);
                                $validated['cover_image'] = $filename;
                            }
                        }
                    }
                } catch (\Exception $e) {
                    // Ignore, article saved without cover
                }
            }
        }

        // Handle video
        if ($request->video_type === 'upload' && $request->hasFile('video_file')) {
            $validated['video_url'] = $request->file('video_file')->store('articles/videos', 'public');
            $validated['video_type'] = 'upload';
        } elseif ($request->video_type === 'youtube' && $request->filled('video_url')) {
            $validated['video_url'] = $this->parseYouTubeUrl($request->video_url);
            $validated['video_type'] = 'youtube';
        } else {
            $validated['video_type'] = null;
            $validated['video_url'] = null;
        }

        // Auto publish_at jika status published
        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        $article = Article::create($validated);

        // Sync tags
        if ($request->filled('tags')) {
            $tagIds = [];
            foreach ($request->tags as $tagName) {
                $tag = Tag::firstOrCreate(
                    ['slug' => Str::slug($tagName)],
                    ['name' => $tagName]
                );
                $tagIds[] = $tag->id;
            }
            $article->tags()->sync($tagIds);
        }

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dibuat.');
    }

    public function edit(Article $article)
    {
        $categories  = Category::active()->orderBy('name')->get();
        $tags        = Tag::orderBy('name')->get();
        $statuses    = self::STATUSES;
        $transitions = self::TRANSITIONS[$article->status] ?? [];
        $article->load('tags');
        return view('admin.articles.edit', compact('article', 'categories', 'tags', 'statuses', 'transitions'));
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'excerpt'      => 'nullable|string|max:500',
            'body'         => 'required|string',
            'category_id'  => 'required|exists:categories,id',
            'status'       => 'required|in:' . implode(',', array_keys(self::STATUSES)),
            'cover_image'  => 'nullable|image|max:5120',
            'cover_caption'=> 'nullable|string|max:255',
            'seo_title'    => 'nullable|string|max:70',
            'seo_desc'     => 'nullable|string|max:160',
            'is_featured'  => 'boolean',
            'is_breaking'  => 'boolean',
            'scheduled_at' => 'nullable|date',
            'tags'         => 'nullable|array',
            'video_type'   => 'nullable|in:none,upload,youtube',
            'video_file'   => 'nullable|mimes:mp4,webm,mov|max:102400',
            'video_url'    => 'nullable|url|max:255',
            'video_caption'=> 'nullable|string|max:255',
        ]);

        $updateData = [
            'title'        => $request->title ?? $article->title,
            'excerpt'      => $request->excerpt ?? $article->excerpt,
            'body'         => $request->body ?? $article->body,
            'category_id'  => $request->category_id ?? $article->category_id,
            'status'       => $request->status ?? $article->status,
            'cover_caption'=> $request->cover_caption ?? $article->cover_caption,
            'seo_title'    => $request->seo_title ?? $article->seo_title,
            'seo_desc'     => $request->seo_desc ?? $article->seo_desc,
            'is_featured'  => $request->boolean('is_featured'),
            'is_breaking'  => $request->boolean('is_breaking'),
            'scheduled_at' => $request->scheduled_at ?? $article->scheduled_at,
        ];

        if ($request->hasFile('cover_image')) {
            if ($article->cover_image && !Str::startsWith($article->cover_image, ['http://', 'https://']) && Storage::disk('public')->exists($article->cover_image)) {
                Storage::disk('public')->delete($article->cover_image);
            }
            $updateData['cover_image'] = $request->file('cover_image')->store('articles/covers', 'public');
        } elseif ($request->filled('cover_image_url') && $request->input('remove_cover_image') != '1') {
            $url = $request->input('cover_image_url');
            if (filter_var($url, FILTER_VALIDATE_URL)) {
                try {
                    $response = \Illuminate\Support\Facades\Http::timeout(10)->get($url);
                    if ($response->successful()) {
                        $contents = $response->body();
                        $info = getimagesizefromstring($contents);
                        if ($info && in_array($info['mime'], ['image/jpeg', 'image/png', 'image/webp', 'image/gif'])) {
                            if (strlen($contents) <= 5 * 1024 * 1024) { // Max 5MB
                                $extension = image_type_to_extension($info[2]);
                                $filename = 'articles/covers/' . \Illuminate\Support\Str::random(40) . $extension;
                                \Illuminate\Support\Facades\Storage::disk('public')->put($filename, $contents);
                                
                                if ($article->cover_image && !\Illuminate\Support\Str::startsWith($article->cover_image, ['http://', 'https://']) && \Illuminate\Support\Facades\Storage::disk('public')->exists($article->cover_image)) {
                                    \Illuminate\Support\Facades\Storage::disk('public')->delete($article->cover_image);
                                }
                                $updateData['cover_image'] = $filename;
                            }
                        }
                    }
                } catch (\Exception $e) {
                    // Ignore, fallback to existing image
                }
            }
        } elseif ($request->input('remove_cover_image') == '1') {
            if ($article->cover_image && !Str::startsWith($article->cover_image, ['http://', 'https://']) && Storage::disk('public')->exists($article->cover_image)) {
                Storage::disk('public')->delete($article->cover_image);
            }
            $updateData['cover_image'] = null;
        }

        // Handle video
        if ($request->video_type === 'upload') {
            if ($request->hasFile('video_file')) {
                // Delete old video if exists and was an upload
                if ($article->video_type === 'upload' && $article->video_url) {
                    Storage::disk('public')->delete($article->video_url);
                }
                $updateData['video_url'] = $request->file('video_file')->store('articles/videos', 'public');
                $updateData['video_type'] = 'upload';
            } else {
                // Keep existing upload if no new file provided
                $updateData['video_url'] = $article->video_url;
                $updateData['video_type'] = 'upload';
            }
        } elseif ($request->video_type === 'youtube' && $request->filled('video_url')) {
            // Delete old uploaded video if switching to youtube
            if ($article->video_type === 'upload' && $article->video_url) {
                Storage::disk('public')->delete($article->video_url);
            }
            $updateData['video_url'] = $this->parseYouTubeUrl($request->video_url);
            $updateData['video_type'] = 'youtube';
        } else {
            // None or cleared
            if ($article->video_type === 'upload' && $article->video_url) {
                Storage::disk('public')->delete($article->video_url);
            }
            $updateData['video_type'] = null;
            $updateData['video_url'] = null;
        }
        
        $updateData['video_caption'] = $request->video_caption;

        if ($updateData['status'] === 'published' && !$article->published_at) {
            $updateData['published_at'] = now();
        }

        $article->update($updateData);

        $tagIds = [];
        if ($request->has('tags') && is_array($request->tags)) {
            foreach ($request->tags as $tagName) {
                if (trim($tagName) === '') continue;
                $tag = Tag::firstOrCreate(
                    ['slug' => Str::slug($tagName)],
                    ['name' => trim($tagName)]
                );
                $tagIds[] = $tag->id;
            }
        }
        $article->tags()->sync($tagIds);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        // Gunakan forceDelete agar data benar-benar hilang dari database
        $article->forceDelete();
        
        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus secara permanen.');
    }

    public function changeStatus(Request $request, Article $article)
    {
        $request->validate([
            'status' => 'required|in:' . implode(',', array_keys(self::STATUSES)),
            'note'   => 'nullable|string|max:500',
        ]);

        $newStatus = $request->status;
        $allowed   = self::TRANSITIONS[$article->status] ?? [];

        if (!in_array($newStatus, $allowed)) {
            return back()->with('error', 'Transisi status tidak diperbolehkan.');
        }

        $updateData = ['status' => $newStatus];
        if ($request->filled('note')) {
            $updateData['revision_note'] = $request->note;
        }
        if ($newStatus === 'published' && !$article->published_at) {
            $updateData['published_at'] = now();
        }

        $article->update($updateData);

        return back()->with('success', 'Status artikel diubah ke: ' . self::STATUSES[$newStatus]['label']);
    }

    private function parseYouTubeUrl($url)
    {
        if (!$url) return null;
        preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/\s]{11})%i', $url, $match);
        return isset($match[1]) ? 'https://www.youtube.com/embed/' . $match[1] : $url;
    }
}
