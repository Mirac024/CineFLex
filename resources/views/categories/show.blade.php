@vite(['resources/css/app.css', 'resources/js/app.js'])
<a href="/categories">back to all categories?</a>
<h2>{{ $category->name }}, this is a beautiful category</h2>

<p>
    wish to edit this category?
    <a href="/categories/{{$category->id}}/edit">edit</a>
</p>

<form method="post" action="/categories/{{$category->id}}">
    @csrf
    @method('DELETE')
    <p>wish to delete this category?</p>
    <button onclick="return confirm('are you sure?')">Delete this</button>
</form>


