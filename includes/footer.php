<?php

declare(strict_types=1);
?>
<?php if ($showSidebar): ?>
            </main>
        </div>
    </div>
<?php else: ?>
        </div>
    </main>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if (!empty($pageScripts)): ?>
    <?= $pageScripts ?>
<?php endif; ?>
</body>
</html>

