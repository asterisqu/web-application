<h1>Home</h1>

<?php if ($logged) : ?>
<p>Hello, <?php print_r($user["username"]) ?>!</p>
<a href="/auth/logout">Logout</a>

<?php else : ?>
<a href="/auth/login">Login</a>
or
<a href="/auth/register">Register</a>
<?php endif ?>
