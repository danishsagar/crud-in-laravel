<table border="1">
    <thead>
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($notes as $note)
            <tr>
                <td>{{ $note->title }}</td>
                <td>{{ $note->description }}</td>
                <td>
                    <a href="{{ url('notes/'.$note->id.'/edit') }}">Edit</a>

                    <form action="{{ url('notes/'.$note->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>