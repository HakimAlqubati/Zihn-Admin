<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

use App\Models\HeroSlide;
use App\Models\Post;
use App\Models\Category;
use App\Models\Testimonial;
use App\Models\Specialist;
use App\Models\SpecialistSchedule;
use App\Models\Appointment;
use App\Models\Setting;

class SiteApiController extends Controller
{
    /** اضبط اللغة من ?lang أو X-Lang */
    protected function setLocale(Request $request): void
    {
        $lang = $request->query('lang') ?? $request->header('X-Lang');
        if ($lang && in_array($lang, ['ar','en'], true)) {
            app()->setLocale($lang);
        }
    }

    /** ===== Hero / Slider ===== */
    public function heroSlides(Request $request)
    {
        $this->setLocale($request);

        $slides = HeroSlide::active()->get([
            'id','title','desc','button_label',
            'icon_name','gradient_key','link_url','link_target','sort_order'
        ]);

        return response()->json($slides);
    }

    /** ===== Blog: Posts ===== */
    public function postsIndex(Request $request)
    {
        $this->setLocale($request);

        $q        = $request->query('q');
        $category = $request->query('category'); // slug
        $perPage  = min(max((int) $request->query('per_page', 10), 1), 50);

        $posts = Post::query()
            ->with(['categories:id,slug,name'])
            ->published()
            ->when($q, function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('title->ar', 'like', "%{$q}%")
                      ->orWhere('title->en', 'like', "%{$q}%")
                      ->orWhere('excerpt->ar', 'like', "%{$q}%")
                      ->orWhere('excerpt->en', 'like', "%{$q}%");
                });
            })
            ->when($category, function ($qq) use ($category) {
                $qq->whereHas('categories', fn($c) => $c->where('slug', $category));
            })
            ->orderByDesc('published_at')
            ->paginate($perPage);

        return response()->json($posts);
    }

    public function postsShow(Request $request, Post $post)
    {
        $this->setLocale($request);

        // عرض منشور واحد مع التصنيفات
        $post->load(['categories:id,slug,name', 'author:id,name']);

        return response()->json($post);
    }

    /** ===== Categories ===== */
    public function categoriesIndex(Request $request)
    {
        $this->setLocale($request);

        $cats = Category::query()
            ->select(['id','slug','name','parent_id'])
            ->orderBy('id')
            ->get();

        return response()->json($cats);
    }

    public function postsByCategory(Request $request, Category $category)
    {
        $this->setLocale($request);

        $perPage = min(max((int) $request->query('per_page', 10), 1), 50);

        $posts = $category->posts()
            ->with(['categories:id,slug,name'])
            ->published()
            ->orderByDesc('published_at')
            ->paginate($perPage);

        return response()->json([
            'category' => $category->only(['id','slug','name']),
            'posts'    => $posts,
        ]);
    }

    /** ===== Testimonials ===== */
    public function testimonials(Request $request)
    {
        $this->setLocale($request);

        $items = Testimonial::query()
            ->visible()
            ->select(['id','author_name','author_title','content','rating','avatar','sort_order'])
            ->get();

        return response()->json($items);
    }

    /** ===== Specialists & Schedules ===== */
    public function specialists(Request $request)
    {
        $this->setLocale($request);

        $specs = Specialist::query()
            ->active()
            ->select(['id','name','specialty','bio','photo','phone','whatsapp','sort_order'])
            ->get();

        return response()->json($specs);
    }

    public function specialistSchedules(Request $request, Specialist $specialist)
    {
        $this->setLocale($request);

        $schedules = $specialist->schedules()
            ->active()
            ->select(['id','weekday','start_time','end_time','slot_minutes'])
            ->orderBy('weekday')
            ->orderBy('start_time')
            ->get();

        return response()->json([
            'specialist' => $specialist->only(['id','name','specialty','photo']),
            'schedules'  => $schedules,
        ]);
    }

    /** ===== Appointments: create ===== */
    public function createAppointment(Request $request)
    {
        $this->setLocale($request);

        $data = $request->validate([
            'specialist_id' => ['required','exists:specialists,id'],
            'name'          => ['nullable','string','max:120'],
            'phone'         => ['nullable','string','max:60'],
            'email'         => ['nullable','email','max:160'],
            'scheduled_at'  => ['required','date'], // ISO datetime
            'notes'         => ['nullable','string','max:2000'],
        ]);

        // (اختياري) تحقّق بسيط: لا تحجز نفس الموعد مرتين
        $exists = Appointment::query()
            ->where('specialist_id', $data['specialist_id'])
            ->where('scheduled_at', $data['scheduled_at'])
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'This slot is already booked.',
            ], 422);
        }

        $data['status'] = 'pending';

        $appointment = Appointment::create($data);

        return response()->json([
            'message'     => 'Appointment created.',
            'appointment' => $appointment,
        ], 201);
    }

    /** ===== Settings ===== */
    public function settings(Request $request)
    {
        $this->setLocale($request);

        $keys = $request->query('keys'); // comma-separated
        if (!$keys) {
            return response()->json([], 200);
        }
        $keys = collect(explode(',', $keys))
            ->map(fn($k) => trim($k))
            ->filter()
            ->unique()
            ->values();

        $result = [];
        foreach ($keys as $k) {
            $result[$k] = Setting::getValue($k);
        }

        return response()->json($result);
    }

    public function setting(Request $request, string $key)
    {
        $this->setLocale($request);

        return response()->json([
            'key'   => $key,
            'value' => Setting::getValue($key),
        ]);
    }
}
