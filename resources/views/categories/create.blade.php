@vite(['resources/css/app.css', 'resources/js/app.js'])
<form method="post" action="/categories">
    @csrf
    <input type="text" name="name" placeholder="lmao">
    <button type="submit">Save</button>
</form>
