<h2>Register Page</h2>
<form action="/register" method="post">

    @csrf
    @if ($errors->any())
    <div style="color:red">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
    <input type="text" name="name" placeholder="name">
    <input type="text" name="email" placeholder="email">
    <input type="password" name="password" placeholder="password">
    <input type="password" name="password_confirmation" placeholder="confirm password">
    <button type="submit">Register</button>
    <a href="/login">Already have an account</a>
</form>
