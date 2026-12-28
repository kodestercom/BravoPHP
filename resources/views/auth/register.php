<section class="panel">
    <h1>Buat akun</h1>
    <form method="post" action="/register">
        <input type="hidden" name="_token" value="<?= $this->e($csrfToken) ?>">
        <label>Nama <input name="name" autocomplete="name" required></label>
        <label>Email <input type="email" name="email" autocomplete="email" required></label>
        <label>Kata sandi <input type="password" name="password" minlength="10" required></label>
        <label>Ulangi kata sandi <input type="password" name="password_confirmation" required></label>
        <button type="submit">Daftar</button>
    </form>
</section>
