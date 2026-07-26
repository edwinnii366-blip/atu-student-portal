/**
 * Offline Sync Manager
 * Handles syncing of offline changes when connectivity is restored
 */

class OfflineSyncManager {
    constructor() {
        this.pendingQueue = [];
        this.isOnline = navigator.onLine;
        this.syncInterval = 30000; // 30 seconds
        this.init();
    }

    /**
     * Initialize offline sync
     */
    init() {
        window.addEventListener('online', () => this.handleOnline());
        window.addEventListener('offline', () => this.handleOffline());
        
        // Update offline indicator
        this.updateOfflineIndicator();
    }

    /**
     * Handle coming online
     */
    async handleOnline() {
        console.log('Application is now online');
        this.isOnline = true;
        this.updateOfflineIndicator();
        
        // Sync pending changes
        await this.syncPendingChanges();
    }

    /**
     * Handle going offline
     */
    handleOffline() {
        console.log('Application is now offline');
        this.isOnline = false;
        this.updateOfflineIndicator();
    }

    /**
     * Add item to sync queue
     */
    async addToQueue(operation) {
        const item = {
            id: Date.now(),
            operation,
            timestamp: new Date(),
            status: 'pending'
        };

        try {
            await idb.add('pending_sync', item);
            this.pendingQueue.push(item);
            console.log('Added to sync queue:', item);
        } catch (error) {
            console.error('Error adding to sync queue:', error);
        }
    }

    /**
     * Sync pending changes with server
     */
    async syncPendingChanges() {
        if (!this.isOnline) return;

        try {
            const pendingItems = await idb.getAll('pending_sync');
            
            if (pendingItems.length === 0) {
                console.log('No pending changes to sync');
                return;
            }

            console.log(`Syncing ${pendingItems.length} pending changes...`);

            for (const item of pendingItems) {
                try {
                    const response = await fetch('/atu-student-portal/api/sync', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(item.operation)
                    });

                    if (response.ok) {
                        await idb.delete('pending_sync', item.id);
                        console.log('Synced item:', item.id);
                        this.showSyncNotification(`Synced successfully`, 'success');
                    } else {
                        console.error('Sync failed for item:', item.id);
                        this.showSyncNotification(`Sync failed for item ${item.id}`, 'error');
                    }
                } catch (error) {
                    console.error('Error syncing item:', error);
                }
            }

            console.log('Sync complete');
        } catch (error) {
            console.error('Error syncing pending changes:', error);
        }
    }

    /**
     * Update offline indicator UI
     */
    updateOfflineIndicator() {
        const indicator = document.getElementById('offline-indicator');
        if (!indicator) return;

        if (this.isOnline) {
            indicator.innerHTML = '<i class="fas fa-wifi"></i> Online';
            indicator.className = 'text-success';
        } else {
            indicator.innerHTML = '<i class="fas fa-wifi-slash"></i> Offline';
            indicator.className = 'text-danger';
        }
    }

    /**
     * Show sync notification
     */
    showSyncNotification(message, type = 'info') {
        const alertClass = `alert-${type}`;
        const notification = document.createElement('div');
        notification.className = `alert ${alertClass} alert-dismissible fade show fixed-bottom ms-3 mb-3`;
        notification.style.zIndex = '9999';
        notification.style.maxWidth = '300px';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(notification);
        
        setTimeout(() => notification.remove(), 4000);
    }

    /**
     * Submit assignment offline
     */
    async submitAssignmentOffline(assignmentId, file) {
        const reader = new FileReader();
        
        reader.onload = async (event) => {
            const submission = {
                assignment_id: assignmentId,
                file_data: event.target.result,
                timestamp: new Date().toISOString(),
                type: 'assignment_submission'
            };

            await this.addToQueue(submission);
            this.showSyncNotification('Assignment saved offline. Will sync when online.', 'info');
        };

        reader.readAsArrayBuffer(file);
    }
}

// Create global instance
const syncManager = new OfflineSyncManager();
