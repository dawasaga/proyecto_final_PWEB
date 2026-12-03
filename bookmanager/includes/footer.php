<?php
$basePath = $basePath ?? '.';
?>
                </div>
            </main>
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">BookManager &copy; <?= date('Y') ?> — Sistema de Gestión de Librería</div>
                        <div class="text-muted">PHP 8 + POO + PDO + Bootstrap 5</div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/js/bootstrap.bundle.min.js"></script>
    <script src="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/js/scripts.js"></script>
</body>
</html>
