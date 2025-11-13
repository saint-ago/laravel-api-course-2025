<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // $response = Post::all();
        // return $response;
        return PostResource::collection(Post::with("author")->paginate(1));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $data = $request->validated();
        $data['author_id'] = 1;

        $post = Post::create($data);

        $response = new PostResource($post);

        return $response;
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        // $response = Post::findOrFail($id);
        // $response = response()->json(new PostResource($post));
        $response = (new PostResource($post));


        return $response;
        // $response = response()->json([
        //     "data" => [
        //         "id" => 1,
        //         "title" => "First Post",
        //         "body" => "This is the body of the first post."
        //     ]
        // ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        //
        $data =
            $request->validate([
                'title' => 'required|string|min:2',
                'body' => 'required|string|min:2',
            ]);
        $post->update($data);

        return new PostResource($post);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //
        $post->delete();
        return response()->noContent();
    }
}
