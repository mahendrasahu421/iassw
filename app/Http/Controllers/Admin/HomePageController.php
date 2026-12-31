<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeSlide;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HomePageController extends Controller
{
    public static function defaultPillars(): array
    {
        return [
            [
                'title' => 'Education',
                'desc'  => 'Global standards, curriculum development, and faculty exchanges for tertiary social work schools.',
                'link_text' => 'Explore Education',
                'link_url'  => '/about',
            ],
            [
                'title' => 'Advocacy & Policy',
                'desc'  => 'UN consultative status representation, human rights advocacy, and joint international policy statements.',
                'link_text' => 'Learn More',
                'link_url'  => '/about#statements',
            ],
            [
                'title' => 'Research',
                'desc'  => 'Transnational scholarly partnerships, peer-reviewed journals, and collaborative grants.',
                'link_text' => 'View Research',
                'link_url'  => '/research-projects',
            ],
            [
                'title' => 'International Projects',
                'desc'  => 'Joint conferences (SWESD), regional capacity building, and sustainable development initiatives.',
                'link_text' => 'Explore Projects',
                'link_url'  => '/research-projects',
            ],
        ];
    }

    public static function getSettings(): array
    {
        $pillarsRaw = Setting::get('home_about_pillars', '');
        $pillars = is_string($pillarsRaw) && $pillarsRaw !== '' ? json_decode($pillarsRaw, true) : (is_array($pillarsRaw) ? $pillarsRaw : null);
        if (!is_array($pillars) || count($pillars) !== 4) {
            $pillars = self::defaultPillars();
        }

        return [
            'slider_autoplay'       => (bool) Setting::get('home_slider_autoplay', true),
            'slider_interval'       => max(2000, min(20000, (int) Setting::get('home_slider_interval', 5500))),
            'about_pill'            => (string) Setting::get('home_about_pill', 'Who We Are & What We Do'),
            'about_heading'         => (string) Setting::get('home_about_heading', 'The Worldwide Association of'),
            'about_heading_accent'  => (string) Setting::get('home_about_heading_accent', 'Social Work Education'),
            'about_description'     => (string) Setting::get(
                'home_about_description',
                'Founded in 1928, the International Association of Schools of Social Work (IASSW) is the worldwide association of schools of social work, tertiary-level educational programmes, and social work educators. We champion high academic standards, foster international research, and empower educators worldwide to tackle complex societal challenges.'
            ),
            'about_pillars'         => $pillars,
            'news_pill'             => (string) Setting::get('home_news_pill', 'Live Editorial Feed'),
            'news_heading'          => (string) Setting::get('home_news_heading', 'Latest News & Announcements'),
            'events_pill'           => (string) Setting::get('home_events_pill', 'Calendar & Seminars'),
            'events_heading'        => (string) Setting::get('home_events_heading', 'Upcoming Events & Calls'),
            'events_subtitle'       => (string) Setting::get('home_events_subtitle', 'Participate in global conferences, webinars, faculty seminars, and academic calls for papers.'),
            'resources_pill'        => (string) Setting::get('home_resources_pill', 'Knowledge Library'),
            'resources_heading'     => (string) Setting::get('home_resources_heading', 'Explore Knowledge & Resources'),
            'resources_subtitle'    => (string) Setting::get('home_resources_subtitle', 'Access peer-reviewed publications, global educational standards, ethical guidelines, and multimedia webinars.'),
        ];
    }

    public function index()
    {
        $slides = HomeSlide::orderBy('sort_order')->orderBy('id')->get();
        $settings = self::getSettings();

        return view('backend.home_page.index', compact('slides', 'settings'));
    }

    /**
     * Validate an uploaded image file (JPG/JPEG/PNG/WEBP/GIF/SVG).
     */
    private function imageValidatorRule(): \Closure
    {
        return function (string $attribute, $value, \Closure $fail) {
            if (!$value instanceof \Illuminate\Http\UploadedFile) {
                return;
            }
            $ext = strtolower($value->getClientOriginalExtension());
            $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
            if (!in_array($ext, $allowedExts, true)) {
                $fail('Unsupported image format. Allowed: JPG, JPEG, PNG, WEBP, GIF, SVG.');
                return;
            }
            $mime = strtolower((string) $value->getMimeType());
            if ($ext === 'svg') {
                $svgMimes = ['image/svg+xml', 'image/svg', 'text/xml', 'application/xml', 'text/plain', 'text/html'];
                $content = @file_get_contents($value->getRealPath());
                if (!in_array($mime, $svgMimes, true) || $content === false || stripos($content, '<svg') === false) {
                    $fail('Invalid SVG image file.');
                    return;
                }
                if (preg_match('/<\s*script\b/i', $content)) {
                    $fail('SVG files containing scripts are not allowed.');
                    return;
                }
            } else {
                $rasterMimes = ['image/jpeg', 'image/pjpeg', 'image/png', 'image/webp', 'image/gif'];
                if (!in_array($mime, $rasterMimes, true)) {
                    $fail('Invalid image file. Allowed: JPG, JPEG, PNG, WEBP, GIF, SVG.');
                    return;
                }
            }
        };
    }

    private function storeUploadedImage(\Illuminate\Http\UploadedFile $file): string
    {
        $dir = 'home/images/' . date('Y-m');
        $ext = strtolower($file->getClientOriginalExtension());
        if ($ext === 'svg') {
            $path = $file->storeAs($dir, Str::random(40) . '.svg', 'public');
        } else {
            $path = $file->store($dir, 'public');
        }
        return 'storage/' . $path;
    }

    public function storeSlide(Request $request)
    {
        if (!auth()->user()->canCreate('cms')) {
            abort(403, 'Permission Denied.');
        }

        $mediaType = $request->input('media_type', 'image');
        if (!in_array($mediaType, ['image', 'video'], true)) {
            $mediaType = 'image';
        }

        $rules = [
            'media_type'         => 'required|in:image,video',
            'badge_text'         => 'nullable|string|max:120',
            'title'              => 'required|string|max:200',
            'title_highlight'    => 'nullable|string|max:200',
            'subtitle'           => 'nullable|string|max:1000',
            'primary_btn_text'   => 'nullable|string|max:100',
            'primary_btn_url'    => 'nullable|string|max:255',
            'secondary_btn_text' => 'nullable|string|max:100',
            'secondary_btn_url'  => 'nullable|string|max:255',
            'sort_order'         => 'nullable|integer',
            'is_active'          => 'nullable|boolean',
            'image_url'          => 'nullable|url|max:500',
            'images'             => 'nullable|array',
            'images.*'           => ['file', 'max:6144', $this->imageValidatorRule()],
            'image'              => ['nullable', 'file', 'max:6144', $this->imageValidatorRule()],
            'video_url'          => 'nullable|url|max:500',
            'video_file'         => 'nullable|file|mimetypes:video/mp4,video/webm,video/ogg,video/quicktime|max:51200',
        ];

        $data = $request->validate($rules);

        if ($mediaType === 'image') {
            $paths = [];
            $uploadedMulti = $request->file('images', []);
            if (!empty($uploadedMulti) && is_array($uploadedMulti)) {
                foreach ($uploadedMulti as $imgFile) {
                    if ($imgFile) {
                        $paths[] = $this->storeUploadedImage($imgFile);
                    }
                }
            }
            if ($request->hasFile('image')) {
                $paths[] = $this->storeUploadedImage($request->file('image'));
            }
            if ($request->filled('image_url')) {
                $paths[] = trim((string) $request->input('image_url'));
            }
            $paths = array_values(array_unique(array_filter($paths)));

            if (empty($paths)) {
                return back()->withInput()->withErrors(['images' => 'Please upload one or more images (or provide an Image URL).']);
            }

            HomeSlide::create([
                'media_type'         => 'image',
                'image_path'         => $paths[0],
                'images'             => $paths,
                'video_url'          => null,
                'badge_text'         => $data['badge_text'] ?? null,
                'title'              => trim($data['title']),
                'title_highlight'    => $data['title_highlight'] ?? null,
                'subtitle'           => $data['subtitle'] ?? null,
                'primary_btn_text'   => $data['primary_btn_text'] ?? null,
                'primary_btn_url'    => $data['primary_btn_url'] ?? null,
                'secondary_btn_text' => $data['secondary_btn_text'] ?? null,
                'secondary_btn_url'  => $data['secondary_btn_url'] ?? null,
                'sort_order'         => (int) ($data['sort_order'] ?? ((HomeSlide::max('sort_order') ?? 0) + 1)),
                'is_active'          => $request->boolean('is_active', true),
            ]);

            $cnt = count($paths);
            return redirect()->route('admin.home-page.index')
                ->with('ok', $cnt > 1 ? "Hero slide added with {$cnt} images." : 'Hero image slide added successfully.');
        }

        // Video slide
        $videoPath = null;
        if ($request->hasFile('video_file')) {
            $videoPath = 'storage/' . $request->file('video_file')->store('home/videos/' . date('Y-m'), 'public');
        } elseif ($request->filled('video_url')) {
            $videoPath = trim((string) $request->input('video_url'));
        } else {
            return back()->withInput()->withErrors(['video_url' => 'Please upload an MP4/WEBM video file or provide a YouTube / direct video URL.']);
        }

        $posterPath = null;
        if ($request->hasFile('image')) {
            $posterPath = $this->storeUploadedImage($request->file('image'));
        } elseif ($request->filled('image_url')) {
            $posterPath = trim((string) $request->input('image_url'));
        }

        HomeSlide::create([
            'media_type'         => 'video',
            'image_path'         => $posterPath,
            'video_url'          => $videoPath,
            'badge_text'         => $data['badge_text'] ?? null,
            'title'              => trim($data['title']),
            'title_highlight'    => $data['title_highlight'] ?? null,
            'subtitle'           => $data['subtitle'] ?? null,
            'primary_btn_text'   => $data['primary_btn_text'] ?? null,
            'primary_btn_url'    => $data['primary_btn_url'] ?? null,
            'secondary_btn_text' => $data['secondary_btn_text'] ?? null,
            'secondary_btn_url'  => $data['secondary_btn_url'] ?? null,
            'sort_order'         => (int) ($data['sort_order'] ?? ((HomeSlide::max('sort_order') ?? 0) + 1)),
            'is_active'          => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.home-page.index')->with('ok', 'Hero video slide added successfully.');
    }

    public function updateSlide(Request $request, $id)
    {
        if (!auth()->user()->canEdit('cms')) {
            abort(403, 'Permission Denied.');
        }

        $slide = HomeSlide::findOrFail($id);
        $mediaType = $request->input('media_type', $slide->media_type ?: 'image');
        if (!in_array($mediaType, ['image', 'video'], true)) {
            $mediaType = 'image';
        }

        $data = $request->validate([
            'media_type'         => 'required|in:image,video',
            'badge_text'         => 'nullable|string|max:120',
            'title'              => 'required|string|max:200',
            'title_highlight'    => 'nullable|string|max:200',
            'subtitle'           => 'nullable|string|max:1000',
            'primary_btn_text'   => 'nullable|string|max:100',
            'primary_btn_url'    => 'nullable|string|max:255',
            'secondary_btn_text' => 'nullable|string|max:100',
            'secondary_btn_url'  => 'nullable|string|max:255',
            'sort_order'         => 'nullable|integer',
            'is_active'          => 'nullable|boolean',
            'image_url'          => 'nullable|url|max:500',
            'images'             => 'nullable|array',
            'images.*'           => ['file', 'max:6144', $this->imageValidatorRule()],
            'image'              => ['nullable', 'file', 'max:6144', $this->imageValidatorRule()],
            'remove_images'      => 'nullable|array',
            'remove_images.*'    => 'string|max:500',
            'video_url'          => 'nullable|url|max:500',
            'video_file'         => 'nullable|file|mimetypes:video/mp4,video/webm,video/ogg,video/quicktime|max:51200',
        ]);

        // Start with existing image paths, removing any checked for deletion
        $existingPaths = $slide->all_image_paths;
        $toRemove = array_map('strval', $request->input('remove_images', []));
        if (!empty($toRemove)) {
            foreach ($toRemove as $rem) {
                if (str_starts_with($rem, 'storage/')) {
                    Storage::disk('public')->delete(substr($rem, 8));
                }
            }
            $existingPaths = array_values(array_filter($existingPaths, fn ($p) => !in_array($p, $toRemove, true)));
        }

        // Append newly uploaded multiple images
        $uploadedMulti = $request->file('images', []);
        if (!empty($uploadedMulti) && is_array($uploadedMulti)) {
            foreach ($uploadedMulti as $imgFile) {
                if ($imgFile) {
                    $existingPaths[] = $this->storeUploadedImage($imgFile);
                }
            }
        }
        if ($request->hasFile('image')) {
            $existingPaths[] = $this->storeUploadedImage($request->file('image'));
        }
        if ($request->filled('image_url')) {
            $existingPaths[] = trim((string) $request->input('image_url'));
        }
        $existingPaths = array_values(array_unique(array_filter($existingPaths)));

        $imagePath = $existingPaths[0] ?? null;

        $videoPath = $slide->video_url;
        if ($mediaType === 'video') {
            if ($request->hasFile('video_file')) {
                $videoPath = 'storage/' . $request->file('video_file')->store('home/videos/' . date('Y-m'), 'public');
            } elseif ($request->filled('video_url')) {
                $videoPath = trim((string) $request->input('video_url'));
            }
            if (!$videoPath) {
                return back()->withInput()->withErrors(['video_url' => 'Please upload a video file or enter a video URL for a Video slide.']);
            }
        } else {
            $videoPath = null;
            if (empty($existingPaths)) {
                return back()->withInput()->withErrors(['images' => 'Please keep or upload at least one image for an Image slide.']);
            }
        }

        $slide->update([
            'media_type'         => $mediaType,
            'image_path'         => $imagePath,
            'images'             => $mediaType === 'image' ? $existingPaths : ($imagePath ? [$imagePath] : null),
            'video_url'          => $videoPath,
            'badge_text'         => $data['badge_text'] ?? null,
            'title'              => trim($data['title']),
            'title_highlight'    => $data['title_highlight'] ?? null,
            'subtitle'           => $data['subtitle'] ?? null,
            'primary_btn_text'   => $data['primary_btn_text'] ?? null,
            'primary_btn_url'    => $data['primary_btn_url'] ?? null,
            'secondary_btn_text' => $data['secondary_btn_text'] ?? null,
            'secondary_btn_url'  => $data['secondary_btn_url'] ?? null,
            'sort_order'         => (int) ($data['sort_order'] ?? 0),
            'is_active'          => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.home-page.index')->with('ok', 'Hero slide updated successfully.');
    }

    public function toggleSlide($id)
    {
        if (!auth()->user()->canEdit('cms')) {
            abort(403, 'Permission Denied.');
        }

        $slide = HomeSlide::findOrFail($id);
        $slide->update(['is_active' => !$slide->is_active]);

        return redirect()->route('admin.home-page.index')
            ->with('ok', 'Slide "' . $slide->title . '" is now ' . ($slide->is_active ? 'Active' : 'Hidden') . '.');
    }

    public function destroySlide($id)
    {
        if (!auth()->user()->canDelete('cms')) {
            abort(403, 'Permission Denied.');
        }

        $slide = HomeSlide::findOrFail($id);
        foreach ($slide->all_image_paths as $imgPath) {
            if (str_starts_with($imgPath, 'storage/')) {
                Storage::disk('public')->delete(substr($imgPath, 8));
            }
        }
        if ($slide->video_url && str_starts_with($slide->video_url, 'storage/')) {
            Storage::disk('public')->delete(substr($slide->video_url, 8));
        }
        $slide->delete();

        return redirect()->route('admin.home-page.index')->with('ok', 'Hero slide removed.');
    }

    public function updateSections(Request $request)
    {
        if (!auth()->user()->canEdit('cms')) {
            abort(403, 'Permission Denied.');
        }

        $data = $request->validate([
            'slider_autoplay'      => 'nullable|boolean',
            'slider_interval'      => 'nullable|integer|min:2000|max:20000',
            'about_pill'           => 'nullable|string|max:120',
            'about_heading'        => 'required|string|max:200',
            'about_heading_accent' => 'nullable|string|max:200',
            'about_description'    => 'required|string|max:2000',
            'pillars'              => 'nullable|array',
            'pillars.*.title'      => 'required|string|max:120',
            'pillars.*.desc'       => 'required|string|max:400',
            'pillars.*.link_text'  => 'nullable|string|max:80',
            'pillars.*.link_url'   => 'nullable|string|max:255',
            'news_pill'            => 'nullable|string|max:120',
            'news_heading'         => 'nullable|string|max:200',
            'events_pill'          => 'nullable|string|max:120',
            'events_heading'       => 'nullable|string|max:200',
            'events_subtitle'      => 'nullable|string|max:500',
            'resources_pill'       => 'nullable|string|max:120',
            'resources_heading'    => 'nullable|string|max:200',
            'resources_subtitle'   => 'nullable|string|max:500',
        ]);

        $map = [
            'home_slider_autoplay'      => [$request->boolean('slider_autoplay', true) ? '1' : '0', 'boolean', 'Hero Slider Autoplay'],
            'home_slider_interval'      => [(string) ($data['slider_interval'] ?? 5500), 'text', 'Hero Slider Interval (ms)'],
            'home_about_pill'           => [trim((string) ($data['about_pill'] ?? '')), 'text', 'Home About Pill'],
            'home_about_heading'        => [trim($data['about_heading']), 'text', 'Home About Heading'],
            'home_about_heading_accent' => [trim((string) ($data['about_heading_accent'] ?? '')), 'text', 'Home About Heading Accent'],
            'home_about_description'    => [trim($data['about_description']), 'textarea', 'Home About Description'],
            'home_news_pill'            => [trim((string) ($data['news_pill'] ?? '')), 'text', 'Home News Pill'],
            'home_news_heading'         => [trim((string) ($data['news_heading'] ?? '')), 'text', 'Home News Heading'],
            'home_events_pill'          => [trim((string) ($data['events_pill'] ?? '')), 'text', 'Home Events Pill'],
            'home_events_heading'       => [trim((string) ($data['events_heading'] ?? '')), 'text', 'Home Events Heading'],
            'home_events_subtitle'      => [trim((string) ($data['events_subtitle'] ?? '')), 'text', 'Home Events Subtitle'],
            'home_resources_pill'       => [trim((string) ($data['resources_pill'] ?? '')), 'text', 'Home Resources Pill'],
            'home_resources_heading'    => [trim((string) ($data['resources_heading'] ?? '')), 'text', 'Home Resources Heading'],
            'home_resources_subtitle'   => [trim((string) ($data['resources_subtitle'] ?? '')), 'text', 'Home Resources Subtitle'],
        ];

        if (!empty($data['pillars']) && count($data['pillars']) === 4) {
            $cleanPillars = array_values(array_map(fn ($p) => [
                'title'     => trim($p['title']),
                'desc'      => trim($p['desc']),
                'link_text' => trim((string) ($p['link_text'] ?? 'Learn More')),
                'link_url'  => trim((string) ($p['link_url'] ?? '/about')),
            ], $data['pillars']));
            $map['home_about_pillars'] = [json_encode($cleanPillars), 'textarea', 'Home About Pillars'];
        }

        foreach ($map as $key => [$val, $type, $label]) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $val, 'group' => 'homepage', 'type' => $type, 'label' => $label]
            );
        }

        return redirect()->route('admin.home-page.index')->with('ok', 'Home Page sections & slider settings saved successfully.');
    }
}
