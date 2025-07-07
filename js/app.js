// js/app.js
document.addEventListener('DOMContentLoaded', async () => {
    // Ensure DB is open and ready
    if (window.db && typeof window.db.openDb === 'function') {
        try {
            await window.db.openDb();
            console.log("Database initialized from app.js");
        } catch (error) {
            console.error("Failed to initialize database from app.js:", error);
            if(window.ui && typeof window.ui.showToast === 'function') {
                window.ui.showToast('Error: Could not connect to local database.', 'error');
            }
        }
    } else {
        console.error("db.js not loaded or openDb function not available.");
         if(window.ui && typeof window.ui.showToast === 'function') {
            window.ui.showToast('Critical Error: Local database script missing.', 'error');
        }
    }

    // Service Worker Registration
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js')
            .then(registration => {
                console.log('Service Worker registered with scope:', registration.scope);
            })
            .catch(error => {
                console.error('Service Worker registration failed:', error);
            });
    } else {
        console.log('Service Worker not supported in this browser.');
    }

    // Network status handling
    const syncStatusEl = document.getElementById('syncStatus');
    const localReceiptsCountEl = document.getElementById('localReceiptsCount');
    const forceSyncBtn = document.getElementById('forceSyncBtn');

    function updateOnlineStatus() {
        const online = navigator.onLine;
        if (syncStatusEl) {
            syncStatusEl.textContent = online ? 'Online' : 'Offline';
            syncStatusEl.style.color = online ? 'green' : 'red';
        }
        if (online) {
            if (window.ui && typeof window.ui.showToast === 'function') {
                // This toast can be noisy, consider removing or making it less frequent.
                // window.ui.showToast("You are back online!", "success", 2000);
            }
            console.log("Network status: Online. Attempting to sync.");
            // Check if Firebase is ready before attempting sync
            if (window.firebaseReadyState && window.firebaseReadyState.success && window.sync && typeof window.sync.syncUnsyncedReceipts === 'function') {
                // Delay slightly to ensure all modules are fully settled if coming online triggers this fast
                setTimeout(() => window.sync.syncUnsyncedReceipts(), 1000);
            } else {
                console.warn("Sync module or Firebase not ready when online status changed. Sync will be attempted later or manually.");
            }
        } else {
            if (window.ui && typeof window.ui.showToast === 'function') {
                window.ui.showToast("Working offline...", "info");
            }
        }
    }

    window.addEventListener('online', updateOnlineStatus);
    window.addEventListener('offline', updateOnlineStatus);
    // Initial check
    updateOnlineStatus();

    // Attempt initial sync shortly after app load if online and Firebase is ready
    const checkFirebaseAndSyncOnLoad = () => {
        if (window.firebaseReadyState) { // Check if the firebaseReadyState object exists
            if (window.firebaseReadyState.success) {
                if (navigator.onLine && window.sync && typeof window.sync.syncUnsyncedReceipts === 'function') {
                    console.log("App.js: Initial sync attempt on load as Firebase is ready and app is online.");
                    window.sync.syncUnsyncedReceipts();
                } else if (!navigator.onLine) {
                    console.log("App.js: Offline on load, initial sync deferred.");
                } else {
                    console.log("App.js: Online, Firebase ready, but sync module issue for initial sync.");
                }
            } else {
                console.warn("App.js: Firebase initialization failed. Initial sync aborted. Error:", window.firebaseReadyState.error);
            }
        } else {
            // FirebaseInit.js hasn't run or set the flag yet, try again.
            console.log("App.js: Firebase not ready yet for initial sync, checking again in 1s.");
            setTimeout(checkFirebaseAndSyncOnLoad, 1000);
        }
    };
    // Start checking after a brief pause for firebaseInit.js to potentially complete.
    setTimeout(checkFirebaseAndSyncOnLoad, 2000);


    async function updateDashboard() {
        if (!window.auth || !window.auth.isUserLoggedIn()){
            if(syncStatusEl) syncStatusEl.textContent = "Login to see status";
            if(localReceiptsCountEl) localReceiptsCountEl.textContent = "N/A";
            return;
        }

        updateOnlineStatus(); // Update general online status

        if (window.db && typeof window.db.getUnsyncedReceipts === 'function') {
            try {
                const unsyncedReceipts = await window.db.getUnsyncedReceipts();
                if (localReceiptsCountEl) {
                    localReceiptsCountEl.textContent = unsyncedReceipts.length;
                }
                if (syncStatusEl) {
                    if (navigator.onLine) {
                        if (unsyncedReceipts.length > 0) {
                            syncStatusEl.innerHTML = `Status: <span class="status-online">Online</span>, <span class="status-pending">${unsyncedReceipts.length} receipts pending sync.</span>`;
                            if (forceSyncBtn) forceSyncBtn.style.display = 'inline-block'; // Show if pending
                        } else {
                            syncStatusEl.innerHTML = `Status: <span class="status-online">Online</span>, <span class="status-synced">all synced.</span>`;
                            if (forceSyncBtn) forceSyncBtn.style.display = 'none'; // Hide if nothing to sync
                        }
                    } else {
                        syncStatusEl.innerHTML = `Status: <span class="status-offline">Offline</span>, ${unsyncedReceipts.length} receipts stored locally.`;
                        if (forceSyncBtn) forceSyncBtn.style.display = 'none'; // Hide if offline
                    }
                }


            } catch (error) {
                console.error("Error updating dashboard counts:", error);
                if (localReceiptsCountEl) localReceiptsCountEl.textContent = "Error";
                if (syncStatusEl) syncStatusEl.innerHTML = `Status: <span class="status-error">Error loading status.</span>`;
            }
        }
    }

    // Initial dashboard update is now indirectly handled by checkFirebaseAndSyncOnLoad -> syncUnsyncedReceipts -> updateDashboard
    // or by direct navigation to dashboard. A standalone call might still be useful if sync doesn't happen.
    setTimeout(updateDashboard, 2500); // Update dashboard after a slightly longer initial delay


    async function triggerSync() {
        if (!window.sync || typeof window.sync.syncUnsyncedReceipts !== 'function') {
            console.error("Sync function not available.");
            if(window.ui && typeof window.ui.showToast === 'function') {
                window.ui.showToast("Sync feature not ready.", "error");
            }
            return;
        }

        // The syncUnsyncedReceipts function already checks for online status and login
        // It also shows toasts.
        const success = await window.sync.syncUnsyncedReceipts();
        // updateDashboard will be called within syncUnsyncedReceipts on success.
    }

    if(forceSyncBtn) {
        forceSyncBtn.addEventListener('click', triggerSync);
    }


    // Expose functions for other modules if needed
    window.app = {
        updateDashboard,
        triggerSync
    };

    // Set default page after login (if not auth page)
    // This is now handled by auth.js, which calls showPage.
    // If user is logged in, default to receipt creator page.
    if (window.auth && window.auth.isUserLoggedIn()) {
        // window.auth.showPage('receipt-creator-page'); // This is also in auth.js, ensure it's consistent
    } else if (window.auth) {
        // window.auth.showPage('auth-page'); // Default to auth page if not logged in
    }

    console.log("QuickBill UGX App Initialized");
});
