<footer class="app-footer">
    <div class="footer-left">
        <span>&copy; {{ date('Y') }} <strong>Go Qur'an Management System</strong>. Hak Cipta Dilindungi.</span>
    </div>
    <div class="footer-right">
        <span>Versi 1.0.0</span>
    </div>
</footer>

<style>
    .app-footer {
        background-color: var(--white);
        border-top: 1px solid var(--border-color);
        padding: 20px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        color: var(--text-muted);
        transition: all 0.3s ease;
    }

    @media (max-width: 991px) {
        .app-footer {
            margin-left: 0;
            padding: 20px;
            flex-direction: column;
            gap: 8px;
            text-align: center;
        }
    }
</style>
