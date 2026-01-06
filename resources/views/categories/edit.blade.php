@vite(['resources/css/app.css', 'resources/js/app.js'])
<h1>update this beautiful category</h1>

<form method="post" action="/categories/{{$category->id}}">
    @csrf
    @method('PATCH')
    <input name="name" value="{{$category->name}}" >

    <button type="submit">update</button>
</form>
