<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AromaStoryRequest;
use App\Models\AromaStory;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class AdminAromaStoryController extends Controller
{
    public function index()
    {
        $stories = AromaStory::with('product')
            ->orderBy('sort_order')
            ->latest()
            ->paginate(12);

        return view('admin.aroma-stories.index', compact('stories'));
    }

    public function create()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();

        return view('admin.aroma-stories.create', compact('products'));
    }

    public function store(AromaStoryRequest $request)
    {
        $validated = $request->validated();

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('aroma-stories', 'public');
        }

        $story = AromaStory::create([
            'product_id' => $validated['product_id'] ?? null,
            'reviewer_name' => trim($validated['reviewer_name']),
            'title' => trim($validated['title']),
            'scent_mood' => !empty($validated['scent_mood']) ? trim($validated['scent_mood']) : null,
            'youtube_url' => trim($validated['youtube_url']),
            'thumbnail' => $thumbnailPath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.aroma-stories.index')
            ->with('success', 'Cerita Aroma "' . $story->title . '" berhasil ditambahkan.');
    }

    public function edit(AromaStory $aromaStory)
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();

        return view('admin.aroma-stories.edit', compact('aromaStory', 'products'));
    }

    public function update(AromaStoryRequest $request, AromaStory $aromaStory)
    {
        $validated = $request->validated();

        $thumbnailPath = $aromaStory->thumbnail;
        if ($request->hasFile('thumbnail')) {
            if ($aromaStory->thumbnail && !str_starts_with($aromaStory->thumbnail, 'http')) {
                Storage::disk('public')->delete($aromaStory->thumbnail);
            }
            $thumbnailPath = $request->file('thumbnail')->store('aroma-stories', 'public');
        }

        $aromaStory->update([
            'product_id' => $validated['product_id'] ?? null,
            'reviewer_name' => trim($validated['reviewer_name']),
            'title' => trim($validated['title']),
            'scent_mood' => !empty($validated['scent_mood']) ? trim($validated['scent_mood']) : null,
            'youtube_url' => trim($validated['youtube_url']),
            'thumbnail' => $thumbnailPath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.aroma-stories.index')
            ->with('success', 'Cerita Aroma "' . $aromaStory->title . '" berhasil diperbarui.');
    }

    public function destroy(AromaStory $aromaStory)
    {
        if ($aromaStory->thumbnail && !str_starts_with($aromaStory->thumbnail, 'http')) {
            Storage::disk('public')->delete($aromaStory->thumbnail);
        }

        $title = $aromaStory->title;
        $aromaStory->delete();

        return redirect()->route('admin.aroma-stories.index')
            ->with('success', 'Cerita Aroma "' . $title . '" dan foto sampulnya berhasil dihapus.');
    }
}
