<?php
/**
 * Layout Footer
 * Included at the bottom of every page
 */
?>
            </main>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">&copy; 2026 Accra Technical University. All rights reserved.</p>
            <p class="small mt-2">Version 1.0.0 | <span id="offline-indicator"><i class="fas fa-wifi"></i> Online</span></p>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Service Worker Registration -->
    <script src="<?php echo APP_URL; ?>/assets/js/sw-register.js"></script>
    <!-- IndexedDB Handler -->
    <script src="<?php echo APP_URL; ?>/assets/js/idb.js"></script>
    <!-- Offline Sync -->
    <script src="<?php echo APP_URL; ?>/assets/js/offline-sync.js"></script>
    <!-- Main App JS -->
    <script src="<?php echo APP_URL; ?>/assets/js/app.js"></script>
</body>
</html>
