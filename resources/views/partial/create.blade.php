<h2>Create New Note</h2>
<form action="/notes" method="post">
    @csrf
    <input type="text" name="title" placeholder="Title" required>
    <textarea name="description" placeholder="Description" required></textarea>
    <button type="submit">Create</button>
    <a href="/dashboard">Back to Dashboard</a>
</form>