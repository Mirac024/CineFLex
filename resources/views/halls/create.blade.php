@vite(['resources/css/app.css', 'resources/js/app.js'])

<div class="container">
    <div class="header">
        <h1>Create a new cinema hall</h1>

        <a href="{{ route('halls.index', $theater_id) }}"
           class="btn btn-primary">
            return to all halls
        </a>
    </div>

    @if ($errors->any())
        <div class="error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="post" action="/halls">
        @csrf

        <input type="hidden" name="theater_id" value="{{ $theater_id }}">

        <div class="form-group">
            <label>
                Hall name
                <input name="name" type="text" required>
            </label>
        </div>

        <hr>

        <div id="rows-container"></div>

        <a href="#" id="add-row" class="btn btn-primary">
            + Add another row
        </a>

        <br><br>

        <button type="submit" class="btn btn-edit">
            Create
        </button>
    </form>
</div>

<script>
    const rowsContainer = document.getElementById('rows-container');
    const addRowButton = document.getElementById('add-row');

    let rowIndex = 0;

    function updateRowNumbers() {
        const rows = rowsContainer.querySelectorAll('.row');
        rows.forEach((row, index) => {
            row.querySelector('.row-label').textContent = `Row ${index + 1}`;
        });
    }

    function addRow() {
        const row = document.createElement('div');
        row.classList.add('row');

        row.innerHTML = `
            <strong class="row-label"></strong><br>
            <label>
                Seats in this row
                <input type="number" name="rows[${rowIndex}][seats]" min="1" required>
            </label>
            <a href="#" class="remove-row">Remove</a>
            <br><br>
        `;

        rowsContainer.appendChild(row);

        row.querySelector('.remove-row').addEventListener('click', function (e) {
            e.preventDefault();
            row.remove();
            updateRowNumbers();
        });

        rowIndex++;
        updateRowNumbers();
    }

    addRowButton.addEventListener('click', function (e) {
        e.preventDefault();
        addRow();
    });

    addRow();
</script>
