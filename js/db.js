// js/db.js
(function() {
    const DB_NAME = 'QuickBillDB';
    const DB_VERSION = 1;
    const RECEIPT_STORE_NAME = 'receipts';
    let db;

    function openDb() {
        return new Promise((resolve, reject) => {
            if (db) {
                resolve(db);
                return;
            }
            const request = indexedDB.open(DB_NAME, DB_VERSION);

            request.onerror = (event) => {
                console.error('IndexedDB error:', event.target.errorCode);
                reject('Error opening database.');
            };

            request.onsuccess = (event) => {
                db = event.target.result;
                console.log('Database opened successfully.');
                resolve(db);
            };

            request.onupgradeneeded = (event) => {
                console.log('Database upgrade needed.');
                db = event.target.result;
                if (!db.objectStoreNames.contains(RECEIPT_STORE_NAME)) {
                    const receiptStore = db.createObjectStore(RECEIPT_STORE_NAME, { keyPath: 'id' });
                    receiptStore.createIndex('timestamp', 'timestamp', { unique: false });
                    receiptStore.createIndex('synced', 'synced', { unique: false });
                    // Add other indexes if needed, e.g., for searching by total or date
                    // receiptStore.createIndex('total', 'total', { unique: false });
                    console.log(`Object store '${RECEIPT_STORE_NAME}' created.`);
                }
            };
        });
    }

    function generateReceiptId() {
        const year = new Date().getFullYear();
        const randomSixDigits = Math.floor(100000 + Math.random() * 900000);
        return `QB-${year}-${randomSixDigits}`;
    }

    async function addReceipt(receiptData) {
        if (!receiptData.items || receiptData.items.length === 0) {
            return Promise.reject('Receipt must have at least one item.');
        }
        if (typeof receiptData.total !== 'number' || receiptData.total <= 0) {
            return Promise.reject('Receipt total must be a positive number.');
        }

        await openDb();
        return new Promise((resolve, reject) => {
            const transaction = db.transaction([RECEIPT_STORE_NAME], 'readwrite');
            const store = transaction.objectStore(RECEIPT_STORE_NAME);

            const newReceipt = {
                ...receiptData,
                id: receiptData.id || generateReceiptId(), // Use provided ID or generate new
                timestamp: new Date().toISOString(),
                synced: false // Default to not synced
            };

            const request = store.add(newReceipt);

            request.onsuccess = () => {
                console.log('Receipt added to IndexedDB:', newReceipt);
                resolve(newReceipt);
            };
            request.onerror = (event) => {
                console.error('Error adding receipt to IndexedDB:', event.target.error);
                reject(`Error adding receipt: ${event.target.error.message}`);
            };
        });
    }

    async function getReceipt(id) {
        await openDb();
        return new Promise((resolve, reject) => {
            const transaction = db.transaction([RECEIPT_STORE_NAME], 'readonly');
            const store = transaction.objectStore(RECEIPT_STORE_NAME);
            const request = store.get(id);

            request.onsuccess = (event) => {
                resolve(event.target.result);
            };
            request.onerror = (event) => {
                console.error('Error getting receipt:', event.target.error);
                reject('Error getting receipt.');
            };
        });
    }

    async function getAllReceipts() {
        await openDb();
        return new Promise((resolve, reject) => {
            const transaction = db.transaction([RECEIPT_STORE_NAME], 'readonly');
            const store = transaction.objectStore(RECEIPT_STORE_NAME);
            const request = store.getAll(); // Sort by timestamp descending

            request.onsuccess = (event) => {
                // Sort by timestamp descending locally as getAll doesn't guarantee order from all browsers
                const receipts = event.target.result.sort((a, b) => new Date(b.timestamp) - new Date(a.timestamp));
                resolve(receipts);
            };
            request.onerror = (event) => {
                console.error('Error getting all receipts:', event.target.error);
                reject('Error getting all receipts.');
            };
        });
    }

    async function getUnsyncedReceipts() {
        await openDb();
        return new Promise((resolve, reject) => {
            const transaction = db.transaction([RECEIPT_STORE_NAME], 'readonly');
            const store = transaction.objectStore(RECEIPT_STORE_NAME);
            const syncIndex = store.index('synced');
            const request = syncIndex.getAll(false); // Get all where synced is false

            request.onsuccess = (event) => {
                resolve(event.target.result.sort((a, b) => new Date(a.timestamp) - new Date(b.timestamp))); // Oldest first for syncing
            };
            request.onerror = (event) => {
                console.error('Error getting unsynced receipts:', event.target.error);
                reject('Error getting unsynced receipts.');
            };
        });
    }

    async function updateReceiptSyncStatus(id, syncedStatus) {
        await openDb();
        return new Promise((resolve, reject) => {
            const transaction = db.transaction([RECEIPT_STORE_NAME], 'readwrite');
            const store = transaction.objectStore(RECEIPT_STORE_NAME);
            const getRequest = store.get(id);

            getRequest.onsuccess = (event) => {
                const receipt = event.target.result;
                if (receipt) {
                    receipt.synced = syncedStatus;
                    const updateRequest = store.put(receipt);
                    updateRequest.onsuccess = () => {
                        console.log(`Receipt ${id} sync status updated to ${syncedStatus}`);
                        resolve(receipt);
                    };
                    updateRequest.onerror = (event) => {
                        console.error('Error updating receipt sync status:', event.target.error);
                        reject('Error updating receipt sync status.');
                    };
                } else {
                    reject(`Receipt with id ${id} not found.`);
                }
            };
            getRequest.onerror = (event) => {
                console.error('Error fetching receipt for update:', event.target.error);
                reject('Error fetching receipt for update.');
            };
        });
    }

    async function deleteReceipt(id) {
        await openDb();
        return new Promise((resolve, reject) => {
            const transaction = db.transaction([RECEIPT_STORE_NAME], 'readwrite');
            const store = transaction.objectStore(RECEIPT_STORE_NAME);
            const request = store.delete(id);

            request.onsuccess = () => {
                console.log(`Receipt ${id} deleted from IndexedDB.`);
                resolve();
            };
            request.onerror = (event) => {
                console.error('Error deleting receipt:', event.target.error);
                reject('Error deleting receipt.');
            };
        });
    }


    // Expose to global window object for now
    window.db = {
        openDb,
        addReceipt,
        getReceipt,
        getAllReceipts,
        getUnsyncedReceipts,
        updateReceiptSyncStatus,
        deleteReceipt,
        generateReceiptId
    };
})();
