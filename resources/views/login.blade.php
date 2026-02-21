<h2>login page </h2>

    <form action="/login" method="post">
    @csrf
    
    <input type="text" name="email" placeholder="email">
    <input type="password" name="password" placeholder="password">
    <button type="submit">Login</button>
    <a href="/register">Don't have an account? Register</a>

</form>