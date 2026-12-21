<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Paginate media files (you can customize the number of items per page)
        $search = $request->input('search'); 
        $media = Media::when($search, function($query) use ($search) {
            return $query->where('title', 'like', '%' . $search . '%')  // Search by name
                         ->orWhere('alt_text', 'like', '%' . $search . '%');  // Optional: Search by description
        })->orderBy('id','DESC')->paginate(2); // Adjust the number for each page as needed
        if ($request->ajax()) {
            // Return a view with images and pagination links
            return response()->json([
                'media' => view('media.gallery', compact('media'))->render(),
                'pagination' => $media->links('pagination::bootstrap-5')->render(),
            ]);
        }

        return view('media.index', compact('media'));
    }

    public function create()
    {
        return view('media.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:2048',
            'alt_text' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('media', 'public');
            $mimeType = $request->file('image')->getClientMimeType();
            $size = $request->file('image')->getSize();

            Media::create([
                'title' => $request->input('title'),
                'image_path' => $path,
                'alt_text' => $request->input('alt_text'),
                'mime_type' => $mimeType,
                'file_size' => $size,
            ]);
        }

        return redirect()->route('media.index')->with('success', 'Media uploaded successfully.');
    }

    public function edit(Media $medium)
    {
        return view('media.edit', compact('media'));
    }

    public function update(Request $request, Media $medium)
    {
        $request->validate([
            'alt_text' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:255',
        ]);

        $medium->update([
            'alt_text' => $request->input('alt_text'),
            // 'title' => $request->input('title'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Media updated successfully.',
        ]);

        return redirect()->route('media.index')->with('success', 'Media updated successfully.');
    }

    public function destroy(Media $medium)
    {
        if (Storage::disk('public')->exists($medium->image_path)) {
            Storage::disk('public')->delete($medium->image_path);
        }

        $medium->delete();
        return response()->json(['message' => 'Media deleted successfully.']);

        // return redirect()->route('media.index')->with('success', 'Media deleted successfully.');
    }

    
}
