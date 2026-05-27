<form action="<?= base_url('/') ?>" method="post">
    <?= csrf_field() ?>

    <label for="username">Enter Name:</label>
    <input type="text" name="user_input" id="username">
    <button type="submit">Submit</button>
</form>

<?php if (request()->getMethod() === 'POST'): ?>
    <div style="margin-top: 20px; padding: 10px; background: #eaeaae;">
        <h3>Submitted Output:</h3>
        <p>Result: <?= esc(request()->getPost('user_input')) ?></p>
    </div>
<?php endif; ?>
