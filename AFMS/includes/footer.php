<?php
/**
 * Shared Footer — AFMS
 * ============================================================
 * Include at the bottom of every protected page.
 * Requires BASE_URL and PHP_MAJOR_VERSION constants to exist.
 * ============================================================
 */
?>
<footer class="bg-white border-t border-slate-200 mt-auto" role="contentinfo">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2">

            <p class="text-xs text-slate-400">
                &copy; <?= date('Y') ?> <span class="font-medium text-slate-500">Autonomous College</span>.
                All rights reserved.
            </p>

            <div class="flex items-center gap-4 text-xs text-slate-400">
                <span>AFMS v1.0</span>
                <span class="text-slate-200">|</span>
                <span>
                    PHP&nbsp;<?= PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION ?>
                    &nbsp;&middot;&nbsp;
                    MySQL
                </span>
                <span class="text-slate-200">|</span>
                <a href="mailto:admin@college.edu" class="hover:text-blue-600 transition-colors">
                    Support
                </a>
            </div>

        </div>
    </div>
</footer>
