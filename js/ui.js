// js/ui.js
document.addEventListener('DOMContentLoaded', () => {
    const receiptForm = document.getElementById('receiptForm');
    const currentReceiptItemsList = document.getElementById('currentReceiptItems');
    const receiptTotalSpan = document.getElementById('receiptTotal');
    const saveReceiptBtn = document.getElementById('saveReceiptBtn');
    const receiptMessageEl = document.getElementById('receipt-message');

    const historyListEl = document.getElementById('receiptHistoryList');
    const historySearchInput = document.getElementById('historySearchInput');
    const historySearchBtn = document.getElementById('historySearchBtn');

    const navButtons = document.querySelectorAll('footer .nav-btn');

    let currentItems = [];
    let currentTotal = 0;

    function showToast(message, type = 'info', duration = 3000) {
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.textContent = message;
        document.body.appendChild(toast);

        // Basic toast styling (can be enhanced in CSS)
        toast.style.position = 'fixed';
        toast.style.bottom = '20px';
        toast.style.left = '50%';
        toast.style.transform = 'translateX(-50%)';
        toast.style.padding = '10px 20px';
        toast.style.backgroundColor = type === 'success' ? '#4CAF50' : type === 'error' ? '#f44336' : '#2196F3';
        toast.style.color = 'white';
        toast.style.borderRadius = '5px';
        toast.style.zIndex = '1000';
        toast.style.boxShadow = '0 0 10px rgba(0,0,0,0.3)';

        setTimeout(() => {
            toast.remove();
        }, duration);
    }

    function displayReceiptMessage(message, type) {
        if (!receiptMessageEl) return;
        receiptMessageEl.textContent = message;
        receiptMessageEl.className = `message ${type}`; // 'success' or 'error'
        setTimeout(() => {
            receiptMessageEl.textContent = '';
            receiptMessageEl.className = 'message';
        }, 4000);
    }

    function renderCurrentReceiptItems() {
        if (!currentReceiptItemsList) return;
        currentReceiptItemsList.innerHTML = '';
        currentItems.forEach((item, index) => {
            const li = document.createElement('li');
            li.classList.add('receipt-item-current'); // For styling

            const itemNameSpan = document.createElement('span');
            itemNameSpan.textContent = item.name;
            itemNameSpan.style.fontWeight = 'bold';

            const itemPriceSpan = document.createElement('span');
            itemPriceSpan.textContent = `UGX ${item.price.toLocaleString()}`;
            itemPriceSpan.style.marginLeft = '10px';

            const removeBtn = document.createElement('button');
            removeBtn.textContent = '×'; // More compact remove icon
            removeBtn.title = 'Remove item';
            removeBtn.classList.add('remove-item-btn'); // For styling
            removeBtn.onclick = () => {
                removeItemFromCurrentReceipt(index);
            };

            li.appendChild(itemNameSpan);
            li.appendChild(itemPriceSpan);
            li.appendChild(removeBtn);
            currentReceiptItemsList.appendChild(li);
        });
        receiptTotalSpan.textContent = currentTotal.toLocaleString();
    }

    function addItemToCurrentReceipt(name, price) {
        currentItems.push({ name, price });
        currentTotal += price;
        renderCurrentReceiptItems();
    }

    function removeItemFromCurrentReceipt(index) {
        const item = currentItems.splice(index, 1)[0];
        if (item) {
            currentTotal -= item.price;
        }
        renderCurrentReceiptItems();
    }

    function resetReceiptForm() {
        if (receiptForm) receiptForm.reset();
        currentItems = [];
        currentTotal = 0;
        renderCurrentReceiptItems();
        if(receiptMessageEl) receiptMessageEl.textContent = '';
    }

    if (receiptForm) {
        receiptForm.addEventListener('submit', (e) => {
            e.preventDefault();
            if (!window.auth || !window.auth.isUserLoggedIn()) {
                showToast('Please login first!', 'error');
                return;
            }
            const itemName = document.getElementById('itemName').value.trim();
            const itemPrice = parseFloat(document.getElementById('itemPrice').value);

            if (itemName && !isNaN(itemPrice) && itemPrice > 0) {
                addItemToCurrentReceipt(itemName, itemPrice);
                receiptForm.reset(); // Reset only input fields, not the whole current receipt
                document.getElementById('itemName').focus();
            } else {
                displayReceiptMessage('Please enter valid item name and price.', 'error');
            }
        });
    }

    if (saveReceiptBtn) {
        saveReceiptBtn.addEventListener('click', async () => {
            if (!window.auth || !window.auth.isUserLoggedIn()) {
                showToast('Please login first!', 'error');
                return;
            }
            if (currentItems.length === 0) {
                displayReceiptMessage('Cannot save an empty receipt.', 'error');
                return;
            }

            const receiptData = {
                items: [...currentItems], // Clone items
                total: currentTotal,
                userId: window.auth.getCurrentUser() ? window.auth.getCurrentUser().id : 'unknown',
                // id and timestamp will be generated by db.js
            };

            try {
                const savedReceipt = await window.db.addReceipt(receiptData);
                displayReceiptMessage(`Receipt ${savedReceipt.id} saved locally!`, 'success');
                resetReceiptForm();
                // Optionally, refresh history if on history page or navigate
                if (document.getElementById('history-page').classList.contains('active')) {
                    loadAndDisplayHistory();
                }
                if (window.app && typeof window.app.updateDashboard === 'function') {
                    window.app.updateDashboard(); // Update dashboard after saving a new receipt
                }
            } catch (error) {
                console.error('Error saving receipt:', error);
                displayReceiptMessage(`Error: ${error.message || error}`, 'error');
            }
        });
    }

    async function loadAndDisplayHistory(searchTerm = '') {
        if (!historyListEl || !window.db) return;
        if (!window.auth || !window.auth.isUserLoggedIn()) {
                 historyListEl.innerHTML = '<li>Please login to view history.</li>';
                return;
            }
        try {
            let receipts = await window.db.getAllReceipts();
            if (searchTerm) {
                searchTerm = searchTerm.toLowerCase();
                receipts = receipts.filter(r =>
                    r.id.toLowerCase().includes(searchTerm) ||
                    r.items.some(item => item.name.toLowerCase().includes(searchTerm))
                );
            }

            historyListEl.innerHTML = ''; // Clear previous list
            if (receipts.length === 0) {
                historyListEl.innerHTML = '<li>No receipts found.</li>';
                return;
            }

            receipts.forEach(receipt => {
                const li = document.createElement('li');
                    li.classList.add('history-receipt-item');

                    const headerDiv = document.createElement('div');
                    headerDiv.classList.add('receipt-header');

                    const idSpan = document.createElement('span');
                    idSpan.classList.add('receipt-id');
                    idSpan.textContent = `ID: ${receipt.id}`;

                    const dateSpan = document.createElement('span');
                    dateSpan.classList.add('receipt-date');
                    dateSpan.textContent = new Date(receipt.timestamp).toLocaleString();

                    headerDiv.appendChild(idSpan);
                    headerDiv.appendChild(dateSpan);
                    li.appendChild(headerDiv);

                    const totalP = document.createElement('p');
                    totalP.classList.add('receipt-total');
                    totalP.innerHTML = `<strong>Total:</strong> UGX ${receipt.total.toLocaleString()}`;
                    li.appendChild(totalP);

                    const statusP = document.createElement('p');
                    statusP.classList.add('receipt-status');
                    statusP.innerHTML = `<strong>Status:</strong> <span class="${receipt.synced ? 'status-synced' : 'status-pending'}">${receipt.synced ? 'Synced' : 'Pending Sync'}</span>`;
                    li.appendChild(statusP);

                    if (receipt.items && receipt.items.length > 0) {
                        const itemsTitle = document.createElement('strong');
                        itemsTitle.textContent = 'Items:';
                        itemsTitle.classList.add('receipt-items-title');
                        li.appendChild(itemsTitle);

                        const itemsUl = document.createElement('ul');
                        itemsUl.classList.add('item-list');
                        receipt.items.forEach(item => {
                            const itemLi = document.createElement('li');
                            itemLi.textContent = `${item.name} - UGX ${item.price.toLocaleString()}`;
                            itemsUl.appendChild(itemLi);
                        });
                        li.appendChild(itemsUl);
                    }
                historyListEl.appendChild(li);
            });
        } catch (error) {
            console.error('Error loading history:', error);
            historyListEl.innerHTML = '<li>Error loading history.</li>';
        }
    }

    if (historySearchBtn) {
        historySearchBtn.addEventListener('click', () => {
            loadAndDisplayHistory(historySearchInput.value.trim());
        });
    }
    if (historySearchInput) {
        historySearchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                loadAndDisplayHistory(historySearchInput.value.trim());
            }
        });
    }

    // Navigation handling
    navButtons.forEach(button => {
        button.addEventListener('click', () => {
            const pageId = button.dataset.page;
            if (window.auth && window.auth.showPage) {
                if (!window.auth.isUserLoggedIn()) {
                    showToast('Please login to access this page.', 'error');
                    window.auth.showPage('auth-page');
                    return;
                }
                window.auth.showPage(pageId);

                // Special actions when a page is shown
                if (pageId === 'history-page') {
                    loadAndDisplayHistory(); // Refresh history when navigating to it
                } else if (pageId === 'dashboard-page' && window.app && typeof window.app.updateDashboard === 'function') {
                    window.app.updateDashboard(); // Refresh dashboard data
                }
            }
        });
    });

    // Initial page load logic (e.g. for history, if it's the default view after login)
    // This is handled by auth.js now, which calls showPage.
    // If 'history-page' is active and user is logged in, load history.
    // This timeout ensures that db is initialized
    setTimeout(() => {
        if (document.getElementById('history-page')?.classList.contains('active') && window.auth?.isUserLoggedIn()) {
            loadAndDisplayHistory();
        }
    }, 100);


    // Expose some UI functions if needed
    window.ui = {
        showToast,
        displayReceiptMessage,
        loadAndDisplayHistory,
        resetReceiptForm
    };
});
