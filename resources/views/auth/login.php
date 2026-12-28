<section class="panel">
    <h1>Masuk</h1>
    <form method="post" action="/login">
        <input type="hidden" name="_token" value="<?= $this->e($csrfToken) ?>">
        <label>Email <input type="email" name="email" autocomplete="username" required></label>
        <label>Kata sandi <input type="password" name="password" autocomplete="current-password" required></label>
        <button type="submit">Masuk</button>
    </form>
</section>
