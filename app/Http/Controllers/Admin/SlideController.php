<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SlideController extends Controller
{
    public function index(): View
    {
        $slides = HeroSlide::query()->ordered()->get();

        return view('admin.slides.index', compact('slides'));
    }

    public function create(): View
    {
        return view('admin.slides.create', [
            'slide' => new HeroSlide(['is_active' => true, 'sort_order' => (HeroSlide::max('sort_order') ?? 0) + 1]),
        ]);
    }

    public function store(HeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $request->file('image')->store('uploads/slides', 'public');

        HeroSlide::create($data);

        return redirect()->route('admin.slides.index')->with('success', 'Đã thêm slide.');
    }

    public function edit(HeroSlide $slide): View
    {
        return view('admin.slides.edit', compact('slide'));
    }

    public function update(HeroSlideRequest $request, HeroSlide $slide): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            Media::delete($slide->image);
            $data['image'] = $request->file('image')->store('uploads/slides', 'public');
        }

        $slide->update($data);

        return redirect()->route('admin.slides.index')->with('success', 'Đã cập nhật slide.');
    }

    public function destroy(HeroSlide $slide): RedirectResponse
    {
        Media::delete($slide->image);
        $slide->delete();

        return redirect()->route('admin.slides.index')->with('success', 'Đã xóa slide.');
    }

    public function toggle(HeroSlide $slide): RedirectResponse
    {
        $slide->update(['is_active' => ! $slide->is_active]);

        return back()->with('success', 'Đã cập nhật trạng thái slide.');
    }
}
