<h2>Edit Note</h2>
<form action="{{ url('notes/'.$note->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ $note->title }}">
    <textarea name="description">{{ $note->description }}</textarea>
    <button type="submit">Update</button>