<form method="POST" action="/">
    <p>
        <label for="name:">Nombre:</label>
        <input required type="text" id="name" name="user[name]"/>
    </p>

    <p>
        <label for="lastnames:">Apellidos:</label>
        <input required type="text" id="lastnames" name="user[lastnames]"/>
    </p>

    <p>
        <label for="email:">Email:</label>
        <input required type="email" id="email" name="user[email]"/>
    </p>

    <p>
        <label for="password:">Password:</label>
        <input required type="password" id="password" name="user[password]"/>
    </p>

    <input type="submit" value="Log in"/>
</form>