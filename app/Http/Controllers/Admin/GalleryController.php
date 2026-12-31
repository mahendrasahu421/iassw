<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryCategory;
use App\Models\GalleryItem;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public const CATEGORIES = [
        'Conferences & SWESD',
        'Regional Events',
        'Workshops & Seminars',
        'Leadership & Governance',
        'General',
    ];

    /**
     * Return active gallery category names from the Gallery Categories Master table (with safe fallback).
     */
    public static function activeCategoryNames(): array
    {
        if (Schema::hasTable('gallery_categories')) {
            $names = GalleryCategory::active()->pluck('name')->all();
            if (!empty($names)) {
                return $names;
            }
        }
        return self::CATEGORIES;
    }

    /**
     * Resolve category record & name for storing/updating gallery items.
     */
    private function resolveCategory(Request $request): array
    {
        $catId = $request->input('gallery_category_id');
        if ($catId && Schema::hasTable('gallery_categories')) {
            $cat = GalleryCategory::find($catId);
            if ($cat) {
                return ['id' => $cat->id, 'name' => $cat->name];
            }
        }

        $name = trim((string) $request->input('category', 'General'));
        if (Schema::hasTable('gallery_categories')) {
            $cat = GalleryCategory::where('name', $name)->first();
            if ($cat) {
                return ['id' => $cat->id, 'name' => $cat->name];
            }
        }

        return ['id' => null, 'name' => $name ?: 'General'];
    }

    public function index(Request $request)
    {
        $category = $request->input('category', 'all');
        $type = $request->input('type', 'all');
        if (!in_array($type, ['all', 'image', 'video'], true)) {
            $type = 'all';
        }

        $query = GalleryItem::orderBy('sort_order')->orderByDesc('event_date')->orderByDesc('id');
        if ($type !== 'all') {
            $query->where('media_type', $type);
        }
        if ($category !== 'all' && $category !== '') {
            $query->where('category', $category);
        }

        $items = $query->paginate(18)->withQueryString();
        $counts = [
            'all'    => GalleryItem::count(),
            'images' => GalleryItem::where('media_type', 'image')->count(),
            'videos' => GalleryItem::where('media_type', 'video')->count(),
        ];

        $categories = self::activeCategoryNames();
        $youtubeChannelId = Setting::get('youtube_channel_id', '');
        $youtubeChannelUrl = Setting::get('youtube_channel_url', 'https://www.youtube.com/@iassw');

        return view('backend.gallery.index', compact(
            'items',
            'counts',
            'categories',
            'category',
            'type',
            'youtubeChannelId',
            'youtubeChannelUrl'
        ));
    }

    public function create(Request $request)
    {
        $categories = self::activeCategoryNames();
        $defaultCat = in_array('General', $categories, true) ? 'General' : ($categories[0] ?? 'General');
        $defaultType = in_array($request->query('type'), ['image', 'video'], true) ? $request->query('type') : 'image';

        $item = new GalleryItem([
            'is_active'  => true,
            'sort_order' => 0,
            'category'   => $defaultCat,
            'media_type' => $defaultType,
        ]);

        return view('backend.gallery.form', ['item' => $item, 'isEdit' => false, 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        $mediaType = $request->input('media_type', 'image');
        if (!in_array($mediaType, ['image', 'video'], true)) {
            $mediaType = 'image';
        }

        $rules = [
            'title'      => 'required|string|max:200',
            'category'   => 'required|string|max:100',
            'media_type' => 'required|in:image,video',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:6144',
            'image_url'  => 'nullable|url|max:500',
            'video_url'  => 'nullable|url|max:500',
            'video_file' => 'nullable|file|mimetypes:video/mp4,video/webm,video/ogg,video/quicktime|max:51200',
            'caption'    => 'nullable|string|max:1000',
            'event_date' => 'nullable|date',
            'sort_order' => 'nullable|integer',
            'is_active'  => 'nullable|boolean',
        ];

        if ($mediaType === 'image') {
            $rules['image'] = 'required_without:image_url|nullable|image|mimes:jpg,jpeg,png,webp,gif|max:6144';
        } else {
            $rules['video_url'] = 'required_without:video_file|nullable|url|max:500';
        }

        $data = $request->validate($rules);
        $resolved = $this->resolveCategory($request);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('gallery/images/' . date('Y-m'), 'public');
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->input('image_url');
        }

        $videoPath = null;
        if ($mediaType === 'video') {
            if ($request->hasFile('video_file')) {
                $videoPath = $request->file('video_file')->store('gallery/videos/' . date('Y-m'), 'public');
            } elseif ($request->filled('video_url')) {
                $videoPath = trim((string) $request->input('video_url'));
            }
        }

        GalleryItem::create([
            'title'               => $data['title'],
            'gallery_category_id' => $resolved['id'],
            'category'            => $resolved['name'],
            'media_type'          => $mediaType,
            'image_path'          => $imagePath,
            'video_url'           => $videoPath,
            'caption'             => $data['caption'] ?? null,
            'event_date'          => $data['event_date'] ?? null,
            'sort_order'          => (int) ($data['sort_order'] ?? 0),
            'is_active'           => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.gallery.index', ['type' => $mediaType])
            ->with('ok', $mediaType === 'video' ? 'Gallery video added successfully.' : 'Gallery image added successfully.');
    }

    public function edit($id)
    {
        $item = GalleryItem::findOrFail($id);
        $categories = self::activeCategoryNames();
        if ($item->category && !in_array($item->category, $categories, true)) {
            $categories[] = $item->category;
        }
        return view('backend.gallery.form', ['item' => $item, 'isEdit' => true, 'categories' => $categories]);
    }

    public function update(Request $request, $id)
    {
        $item = GalleryItem::findOrFail($id);
        $mediaType = $request->input('media_type', $item->media_type ?: 'image');
        if (!in_array($mediaType, ['image', 'video'], true)) {
            $mediaType = 'image';
        }

        $data = $request->validate([
            'title'      => 'required|string|max:200',
            'category'   => 'required|string|max:100',
            'media_type' => 'required|in:image,video',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:6144',
            'image_url'  => 'nullable|url|max:500',
            'video_url'  => 'nullable|url|max:500',
            'video_file' => 'nullable|file|mimetypes:video/mp4,video/webm,video/ogg,video/quicktime|max:51200',
            'caption'    => 'nullable|string|max:1000',
            'event_date' => 'nullable|date',
            'sort_order' => 'nullable|integer',
            'is_active'  => 'nullable|boolean',
        ]);

        $resolved = $this->resolveCategory($request);

        $imagePath = $item->image_path;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('gallery/images/' . date('Y-m'), 'public');
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->input('image_url');
        }

        $videoPath = $item->video_url;
        if ($mediaType === 'video') {
            if ($request->hasFile('video_file')) {
                $videoPath = $request->file('video_file')->store('gallery/videos/' . date('Y-m'), 'public');
            } elseif ($request->filled('video_url')) {
                $videoPath = trim((string) $request->input('video_url'));
            }
        } else {
            $videoPath = null;
        }

        $item->update([
            'title'               => $data['title'],
            'gallery_category_id' => $resolved['id'],
            'category'            => $resolved['name'],
            'media_type'          => $mediaType,
            'image_path'          => $imagePath,
            'video_url'           => $videoPath,
            'caption'             => $data['caption'] ?? null,
            'event_date'          => $data['event_date'] ?? null,
            'sort_order'          => (int) ($data['sort_order'] ?? 0),
            'is_active'           => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.gallery.index', ['type' => $mediaType])
            ->with('ok', 'Media gallery item updated successfully.');
    }

    public function destroy($id)
    {
        $item = GalleryItem::findOrFail($id);
        if ($item->image_path && !str_starts_with($item->image_path, 'http') && !str_starts_with($item->image_path, '/')) {
            Storage::disk('public')->delete($item->image_path);
        }
        if ($item->video_url && !str_starts_with($item->video_url, 'http') && !str_starts_with($item->video_url, '/')) {
            Storage::disk('public')->delete($item->video_url);
        }
        $item->delete();

        return redirect()->route('admin.gallery.index')->with('ok', 'Media item removed.');
    }

    /**
     * =========================================================
     * GALLERY CATEGORIES MASTER (CRUD)
     * =========================================================
     */
    public function categoriesIndex()
    {
        $categories = GalleryCategory::orderBy('sort_order')->orderBy('name')->get();

        $countsById = GalleryItem::whereNotNull('gallery_category_id')
            ->selectRaw('gallery_category_id, COUNT(*) as cnt')
            ->groupBy('gallery_category_id')
            ->pluck('cnt', 'gallery_category_id');

        $countsByName = GalleryItem::whereNull('gallery_category_id')
            ->selectRaw('category, COUNT(*) as cnt')
            ->groupBy('category')
            ->pluck('cnt', 'category');

        foreach ($categories as $cat) {
            $cat->photos_count = (int) ($countsById[$cat->id] ?? 0) + (int) ($countsByName[$cat->name] ?? 0);
        }

        return view('backend.gallery.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100|unique:gallery_categories,name',
            'description' => 'nullable|string|max:500',
            'sort_order'  => 'nullable|integer',
            'is_active'   => 'nullable|boolean',
        ]);

        $baseSlug = Str::slug($data['name']) ?: 'category';
        $slug = $baseSlug;
        $i = 1;
        while (GalleryCategory::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . (++$i);
        }

        GalleryCategory::create([
            'name'        => trim($data['name']),
            'slug'        => $slug,
            'description' => $data['description'] ?? null,
            'sort_order'  => (int) ($data['sort_order'] ?? 0),
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.gallery-categories.index')->with('ok', 'Gallery category created successfully.');
    }

    public function updateCategory(Request $request, $id)
    {
        $category = GalleryCategory::findOrFail($id);
        $oldName = $category->name;

        $data = $request->validate([
            'name'        => 'required|string|max:100|unique:gallery_categories,name,' . $category->id,
            'description' => 'nullable|string|max:500',
            'sort_order'  => 'nullable|integer',
            'is_active'   => 'nullable|boolean',
        ]);

        $newName = trim($data['name']);
        $baseSlug = Str::slug($newName) ?: 'category';
        $slug = $baseSlug;
        $i = 1;
        while (GalleryCategory::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
            $slug = $baseSlug . '-' . (++$i);
        }

        $category->update([
            'name'        => $newName,
            'slug'        => $slug,
            'description' => $data['description'] ?? null,
            'sort_order'  => (int) ($data['sort_order'] ?? 0),
            'is_active'   => $request->boolean('is_active', true),
        ]);

        if ($oldName !== $newName) {
            GalleryItem::where('gallery_category_id', $category->id)
                ->orWhere('category', $oldName)
                ->update([
                    'gallery_category_id' => $category->id,
                    'category'            => $newName,
                ]);
        }

        return redirect()->route('admin.gallery-categories.index')->with('ok', 'Gallery category updated successfully.');
    }

    public function destroyCategory($id)
    {
        $category = GalleryCategory::findOrFail($id);

        $inUseCount = GalleryItem::where('gallery_category_id', $category->id)
            ->orWhere('category', $category->name)
            ->count();

        if ($inUseCount > 0) {
            return redirect()->route('admin.gallery-categories.index')
                ->with('error', "Cannot delete \"{$category->name}\" because {$inUseCount} media item(s) are assigned to it. Please move or delete those items first.");
        }

        $category->delete();

        return redirect()->route('admin.gallery-categories.index')->with('ok', 'Gallery category deleted.');
    }

    /**
     * Save YouTube Channel ID & URL right from Media Gallery Manager.
     */
    public function updateYouTube(Request $request)
    {
        $request->validate([
            'youtube_channel_id'  => 'nullable|string|max:120',
            'youtube_channel_url' => 'nullable|url|max:255',
        ]);

        $oldId = Setting::get('youtube_channel_id', '');
        $newId = trim((string) $request->input('youtube_channel_id', ''));
        $newUrl = trim((string) $request->input('youtube_channel_url', ''));

        Setting::updateOrCreate(
            ['key' => 'youtube_channel_id'],
            ['value' => $newId, 'group' => 'social', 'type' => 'text', 'label' => 'YouTube Channel ID']
        );
        Setting::updateOrCreate(
            ['key' => 'youtube_channel_url'],
            ['value' => $newUrl, 'group' => 'social', 'type' => 'url', 'label' => 'YouTube Channel URL']
        );

        if ($oldId) {
            Cache::forget("iassw_yt_videos_{$oldId}_9");
            Cache::forget("iassw_yt_videos_{$oldId}_6");
        }
        if ($newId) {
            Cache::forget("iassw_yt_videos_{$newId}_9");
            Cache::forget("iassw_yt_videos_{$newId}_6");
        }

        $retType = $request->input('return_type', 'video');
        return redirect()->route('admin.gallery.index', $retType !== 'all' ? ['type' => $retType] : [])
            ->with('ok', 'YouTube Channel integration saved successfully.');
    }
}
