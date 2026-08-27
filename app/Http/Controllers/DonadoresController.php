<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;

class DonadoresController extends Controller
{
  public function donadores()
  {
    return veiw('post.donadores',[
        'posts'  =>Post::latest()->paginate()
    ]);
  }
}
