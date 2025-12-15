@vite(['resources/css/app.css', 'resources/js/app.js'])
<div class="category-index-div-header">

    <h1>
        Film categorieën
    </h1>

    <a href="/categories/create">Create Category?</a>
</div>
<div class="category-index-div-body">
    <table class="category-index-table">
        <tr>
            <th colspan="2">
                Name
            </th>
        </tr>
        @foreach($categories as $category)
            <tr>
                <td>
                    {{ $category->name }}
                </td>
                <td>
                    <a href="/categories/{{$category->id}}">show</a>
                </td>
            </tr>
        @endforeach
    </table>
</div>
