/**
 * Service Worker Registration
 * Registers the service worker for offline PWA functionality
 */

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/atu-student-portal/service-worker.js')
            .then(reg => {
                console.log('Service Worker registered successfully:', reg);
                
                // Check for updates periodically
                setInterval(() => {
                    reg.update();
                }, 60000); // Check every minute
            })
            .catch(err => console.log('Service Worker registration failed:', err));
    });

    // Listen for controller change (new SW activated)
    navigator.serviceWorker.addEventListener('controllerchange', () => {
        console.log('New Service Worker activated');
        // Show update notification to user
        showUpdateNotification();
    });
}

/**
 * Show update notification
 */
function showUpdateNotification() {
    const notification = document.createElement('div');
    notification.className = 'alert alert-info alert-dismissible fade show fixed-top mt-2';
    notification.style.zIndex = '9999';
    notification.innerHTML = `
        <strong>Update Available!</strong> The application has been updated. 
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => notification.remove(), 5000);
}

/**
 * Handle install prompt for PWA
 */
let deferredPrompt;
const installBtn = document.getElementById('install-btn');

window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
    
    if (installBtn) {
        installBtn.style.display = 'inline-block';
        
        installBtn.addEventListener('click', async () => {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                const { outcome } = await deferredPrompt.userChoice;
                console.log(`User response to the install prompt: ${outcome}`);
                deferredPrompt = null;
                installBtn.style.display = 'none';
            }
        });
    }
});

window.addEventListener('appinstalled', () => {
    console.log('PWA was installed');
    if (installBtn) installBtn.style.display = 'none';
});
