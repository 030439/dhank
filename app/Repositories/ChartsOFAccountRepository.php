<?php
// app/Repositories/PostRepository.php
namespace App\Repositories;

use App\Models\Post;

class PostRepository
{
    public function all()
    {
        return Post::paginate(10); // Paginated data
    }

    public function find($id)
    {
        return Post::findOrFail($id);
    }

    public function create(array $data)
    {
        return Post::create($data);
    }

    public function update(Post $post, array $data)
    {
        $post->update($data);
        return $post;
    }

    public function delete(Post $post)
    {
        $post->delete();
    }
}
