<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FeatureBannerRequest;
use App\Models\FeatureBanner;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FeatureBannerController extends Controller
{
    public function index(): View
    {
        $banners = FeatureBanner::query()->ordered()->get();

        return view('admin.feature-banners.index', compact('banners'));
    }

    public function create(): View
    {
        return view('admin.feature-banners.create', [
            'banner' => new FeatureBanner([
                'is_active' => true,
                'text_position' => 'left',
                'sort_order' => (FeatureBanner::max('sort_order') ?? 0) + 1,
            ]),
        ]);
    }

    public function store(FeatureBannerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['background_image'] = $request->file('background_image')->store('uploads/banners', 'public');

        FeatureBanner::create($data);

        return redirect()->route('admin.feature-banners.index')->with('success', 'Đã thêm banner.');
    }

    public function edit(FeatureBanner $banner): View
    {
        return view('admin.feature-banners.edit', compact('banner'));
    }

    public function update(FeatureBannerRequest $request, FeatureBanner $banner): RedirectResponse
    {
        $data = $request->validated();
        unset($data['background_image']);

        if ($request->hasFile('background_image')) {
            Media::delete($banner->background_image);
            $data['background_image'] = $request->file('background_image')->store('uploads/banners', 'public');
        }

        $banner->update($data);

        return redirect()->route('admin.feature-banners.index')->with('success', 'Đã cập nhật banner.');
    }

    public function destroy(FeatureBanner $banner): RedirectResponse
    {
        Media::delete($banner->background_image);
        $banner->delete();

        return redirect()->route('admin.feature-banners.index')->with('success', 'Đã xóa banner.');
    }

    public function toggle(FeatureBanner $banner): RedirectResponse
    {
        $banner->update(['is_active' => ! $banner->is_active]);

        return back()->with('success', 'Đã cập nhật trạng thái banner.');
    }
}
