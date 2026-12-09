<!-- Shared footer closes the page layout opened in includes/header.php. -->
<footer class="site-footer">
    <a class="brand" href="<?= str_contains($_SERVER['SCRIPT_NAME'], '/librarian/') ? '../index.php' : 'index.php' ?>">
        <span class="brand-mark" aria-hidden="true">b</span><span>book<span class="brand-light">bridge</span></span>
    </a>
    <p>A welcoming place for curious readers.</p>
    <span>© <?= date('Y') ?> BookBridge Library</span>
</footer>
</body>
</html>
