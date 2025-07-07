// js/sync.js
import { firestoreDB } from './firebaseInit.js';
import { collection, doc, setDoc, serverTimestamp, writeBatch } from "https://www.gstatic.com/firebasejs/9.22.1/firebase-firestore.js";

async function syncUnsyncedReceipts() {
    if (!navigator.onLine) {
        console.log("Sync: Offline. Cannot sync now.");
        if (window.ui && typeof window.ui.showToast === 'function') {
            window.ui.showToast("Offline. Sync deferred.", "info");
        }
        return false;
    }

    if (!firestoreDB) {
        console.error("Sync: Firestore DB not initialized.");
        if (window.ui && typeof window.ui.showToast === 'function') {
            window.ui.showToast("Error: Firebase connection issue.", "error");
        }
        return false;
    }

    // In a real app with auth, we'd get the current user's ID here.
    // For now, client-side auth.js provides a mock user ID.
    // const userId = window.auth ? window.auth.getCurrentUser()?.id : null;
    // if (!userId) {
    //     console.warn("Sync: User not logged in. Cannot sync user-specific data.");
    //     // window.ui.showToast("Please login to sync your receipts.", "error");
    //     // return false;
    //     // For this version, we allow syncing without a real Firebase user,
    //     // but receipts will have a 'mockUserId' or 'unknown'.
    // }

    if (!window.db || typeof window.db.getUnsyncedReceipts !== 'function' || typeof window.db.updateReceiptSyncStatus !== 'function') {
        console.error("Sync: IndexedDB functions not available.");
        if (window.ui && typeof window.ui.showToast === 'function') {
            window.ui.showToast("Local database error. Cannot sync.", "error");
        }
        return false;
    }

    const unsyncedReceipts = await window.db.getUnsyncedReceipts();

    if (unsyncedReceipts.length === 0) {
        console.log("Sync: No receipts to sync.");
        if (window.ui && typeof window.ui.showToast === 'function') {
            // window.ui.showToast("All receipts are synced!", "success");
        }
        return true;
    }

    console.log(`Sync: Found ${unsyncedReceipts.length} receipts to sync.`);
    if (window.ui && typeof window.ui.showToast === 'function') {
        window.ui.showToast(`Syncing ${unsyncedReceipts.length} receipts...`, "info", 2000);
    }

    const receiptsCollectionRef = collection(firestoreDB, 'receipts');
    const batch = writeBatch(firestoreDB);
    let successfulSyncs = 0;

    for (const receipt of unsyncedReceipts) {
        try {
            const receiptRef = doc(receiptsCollectionRef, receipt.id);
            // Prepare data for Firestore, ensuring total is a number and items is an array
            const firestoreReceiptData = {
                userId: receipt.userId || (window.auth && window.auth.getCurrentUser() ? window.auth.getCurrentUser().id : 'unknown_user'),
                items: Array.isArray(receipt.items) ? receipt.items : [],
                total: typeof receipt.total === 'number' ? receipt.total : 0,
                originalTimestamp: receipt.timestamp, // Keep the original creation time
                syncedAt: serverTimestamp(), // Firestore server timestamp for when it's synced
                // any other fields from receipt that should be synced
            };

            batch.set(receiptRef, firestoreReceiptData);
            // We will update IndexedDB status after batch commit succeeds
        } catch (error) {
            console.error(`Sync: Error preparing receipt ${receipt.id} for batch:`, error);
            // Potentially skip this receipt or handle error
        }
    }

    try {
        await batch.commit();
        console.log("Sync: Batch commit to Firestore successful.");

        // Now update IndexedDB status for all successfully batched receipts
        for (const receipt of unsyncedReceipts) {
            try {
                await window.db.updateReceiptSyncStatus(receipt.id, true);
                successfulSyncs++;
            } catch (dbError) {
                console.error(`Sync: Error updating sync status in IndexedDB for ${receipt.id}:`, dbError);
                // This receipt is in Firestore but marked as unsynced locally. Needs reconciliation.
            }
        }

        if (window.ui && typeof window.ui.showToast === 'function') {
            window.ui.showToast(`${successfulSyncs} receipts synced successfully!`, "success");
        }
        if (window.app && typeof window.app.updateDashboard === 'function') {
            window.app.updateDashboard();
        }
        return true;

    } catch (error) {
        console.error("Sync: Error committing batch to Firestore:", error);
        if (window.ui && typeof window.ui.showToast === 'function') {
            window.ui.showToast("Sync failed. Some receipts may not have been saved online.", "error", 4000);
        }
        return false;
    }
}


// Auto-sync on load if online
// setTimeout(() => {
//     if (navigator.onLine && firestoreDB) { // firestoreDB check ensures firebaseInit has run
//         console.log("Sync: Initial attempt to sync on load.");
//         syncUnsyncedReceipts();
//     }
// }, 3000); // Delay to allow other initializations


// Expose to global window object for now, to be called from app.js
window.sync = {
    syncUnsyncedReceipts
};
