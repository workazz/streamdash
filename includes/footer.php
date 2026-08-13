<?php
// includes/footer.php
?>
    </main> <!-- Penutup elemen <main> dari sidebar.php -->

    <!-- Footer Content -->
    <footer class="mt-auto px-6 py-4 border-t border-brand-primary/10 bg-white/40 backdrop-blur-sm text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
        <div class="flex items-center space-x-2">
            <span class="font-bold text-brand-primary">STREAMDASH</span>
            <span>&copy; <?= date('Y') ?> All rights reserved.</span>
        </div>
        <div class="flex items-center space-x-4 text-slate-400">
            <span class="inline-flex items-center gap-1.5 font-medium text-emerald-700 bg-emerald-100/60 px-2.5 py-0.5 rounded-full text-[11px]">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                System Operational
            </span>
            <span class="font-mono text-[11px]">v1.0.0</span>
        </div>
    </footer>

</div> <!-- Penutup <div class="flex-1 min-w-0 ..."> dari sidebar.php -->

<!-- Global Helper Scripts -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Auto hide HANYA pada elemen Flash Message berdasarkan ID khusus
    const flashAlertBox = document.getElementById('flashAlertBox');
    if (flashAlertBox) {
        setTimeout(() => {
            flashAlertBox.style.transition = 'all 0.5s ease-in-out';
            flashAlertBox.style.opacity = '0';
            flashAlertBox.style.transform = 'translateY(-10px)';
            setTimeout(() => flashAlertBox.remove(), 500);
        }, 4000);
    }
});
</script>

</body>
</html>