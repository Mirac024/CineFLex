<div>
   film categorien amkm afanfiuasfuinsifnqfbqifbiq
</div>

@foreach($categories as $category)
    <h1>{{ $category->name }}</h1>
    <a href="/categories/{{$category->id}}/show">edit</a>
@endforeach

