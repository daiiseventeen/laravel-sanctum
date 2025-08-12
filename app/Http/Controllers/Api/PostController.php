<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;


class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * 
     */
    public function index()
    {
        $posts = Post::latest()->get();
        $res = [
            'data' => $posts,
            'message' => 'list posts',
            'success' => true
        ];
        return response()->json($res, 200);
    }

    /**
     * Store a newly created resource in storage.
     *
     *  $request
     * 
     */
    public function store(Request $request)
    {
    $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255|unique:posts',
            'content' => 'required|string|max:255',
            'status' => 'required',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $post = new Post();
        $post->title = $request->title;
        $post->content = $request->content;
        $post->status = $request->status;
        $post->slug = Str::slug($request->title, '-');

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('posts', 'public');
            $post->foto = $path;
        }

        $post->save();

        $res = [
            'data' => $post,
            'message' => ' Store Post ',
            'success' => true
        ];
        return response()->json($res, 201);
    }

    /**
     * Update the specified resource in storage.
     *
     * $request
     *  $post
     *
     */

    public function show($id){
        $post = Post::find($id);
        if (!$post) {
            return response()->json([
                'message' => 'Data not found',
            ], 404);
        }

        return response()->json([
            'data' => $post,
            'message' => 'Post retrieved successfully',
            'success' => true
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255|unique:posts,title,' . $id,
            'content' => 'required|string|max:255',
            'status' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $post =  Post::find($id);
        $post->title = $request->title;
        $post->content = $request->content;
        $post->status = $request->status;
        $post->slug = Str::slug($request->title, '-');

        if ($request->hasFile('foto')) {
            if ($post->foto && Storage::disk('public')->exists($post->foto)) {
                Storage::disk('public')->delete($post->foto);
            }
            $path = $request->file('foto')->store('posts', 'public');
            $post->foto = $path;
        }

        $post->save();

        $res = [
            'data' => $post,
            'message' => ' Store Post ',
            'success' => true
        ];
        return response()->json($res, 201);
    }

    /**
     * Remove the specified resource from storage.
     *
     * 
     */
    public function destroy(string $id)
    { 
        $post = Post::find($id);
        if (!$post) {
            return response()->json([
                'message' => 'Data not found',
            ], 404);
        }

        if ($post->foto && Storage::disk('public')->exists($post->foto)) {
            Storage::disk('public')->delete($post->foto);
        }

        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully',
            'success' => true
        ], 200);
    }
}