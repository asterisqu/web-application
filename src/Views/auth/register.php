<h1>Register</h1>
<?php if (isset($error)) : ?>
  <?= $error ?>
<?php endif ?>
<form action="/auth/_register" method="post">
    <div>
        <label for="email">Email</label>
        <input type="text" id="email"  name="email" />
    </div>
    <div>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" />
    </div>
    <button type="submit">Sign Up</button>
</form>