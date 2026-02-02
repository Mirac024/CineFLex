@vite(['resources/css/app.css', 'resources/js/app.js'])
<div class="container">
    <div class="header">
        <h1>Edit cinema hall</h1>
    </div>

    <a href="{{ route('halls.show', $hall, ['theater_id' => $hall->theater_id]) }}"
       class="btn btn-primary">
        return to hall
    </a>

    @if ($errors->any())
        <div style="color:red">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('halls.update', $hall) }}">
        @csrf
        @method('PUT')

        <input type="hidden" name="theater_id" value="{{ $hall->theater_id }}">

        <label class="strong">
            Hall name
            <input name="name" type="text" value="{{ $hall->name }}" required>
        </label>

        <hr>

        <div id="rows-container"></div>

        <a href="#" id="add-row" class="btn btn-primary">
            + Add another row
        </a>

        <br><br>

        <button type="submit" class="btn btn-edit">Update</button>
    </form>
</div>

<script>
    const rowsContainer = document.getElementById('rows-container');
    const addRowButton = document.getElementById('add-row');

    const existingRows = @json($rows);

    function rebuildRowIndexes() {
        const rows = rowsContainer.querySelectorAll('.row');

        rows.forEach((row, index) => {
            row.querySelector('.row-label').textContent = `Row ${index + 1}`;
            row.querySelector('input').name = `rows[${index}][seats]`;
        });
    }

    function addRow(seats = '') {
        const row = document.createElement('div');
        row.classList.add('row');

        row.innerHTML = `
            <strong class="row-label"></strong><br>
            <label>
                Seats in this row
                <input type="number" min="1" required value="${seats}">
            </label>
            <a href="#" class="remove-row">Remove</a>
            <br><br>
        `;

        rowsContainer.appendChild(row);

        row.querySelector('.remove-row').addEventListener('click', function (e) {
            e.preventDefault();
            row.remove();
            rebuildRowIndexes();
        });

        rebuildRowIndexes();
    }

    addRowButton.addEventListener('click', function (e) {
        e.preventDefault();
        addRow();
    });

    // Initial load
    if (existingRows.length) {
        existingRows.forEach(row => addRow(row.seats));
    } else {
        addRow();
    }
</script>
