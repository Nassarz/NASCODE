document.addEventListener('DOMContentLoaded', () => {
    const loginBtn = document.getElementById('loginBtn');
    const logoutBtn = document.getElementById('logoutBtn');
    const authPage = document.getElementById('auth-page');
    const receiptCreatorPage = document.getElementById('receipt-creator-page');
    const mainContentPages = document.querySelectorAll('main .page:not(#auth-page)');
    const navButtons = document.querySelectorAll('footer .nav-btn');
    const footerNav = document.querySelector('footer nav');

    const faceIdBtn = document.getElementById('faceIdBtn');
    const pinInput = document.getElementById('pinInput');
    const pinLoginBtn = document.getElementById('pinLoginBtn');

    // Mock user state
    let currentUser = null; // Or load from localStorage if session persistence is needed

    function showPage(pageId) {
        document.querySelectorAll('.page').forEach(page => {
            page.classList.remove('active');
            page.style.display = 'none';
        });
        const targetPage = document.getElementById(pageId);
        if (targetPage) {
            targetPage.classList.add('active');
            targetPage.style.display = 'block';
        }

        navButtons.forEach(btn => {
            if (btn.dataset.page === pageId) {
                btn.classList.add('active-nav');
            } else {
                btn.classList.remove('active-nav');
            }
        });
    }

    function updateAuthUI() {
        if (currentUser) {
            loginBtn.style.display = 'none';
            logoutBtn.style.display = 'block';
            authPage.style.display = 'none';
            authPage.classList.remove('active');
            showPage('receipt-creator-page'); // Default page after login
            footerNav.style.display = 'flex';
        } else {
            loginBtn.style.display = 'block';
            logoutBtn.style.display = 'none';
            mainContentPages.forEach(p => {
                p.style.display = 'none';
                p.classList.remove('active');
            });
            showPage('auth-page');
            footerNav.style.display = 'none';
        }
    }

    function simulateLogin(method) {
        // In a real app, this would involve actual biometric checks or PIN validation
        console.log(`Attempting login with ${method}`);
        if (method === 'pin' && pinInput.value !== '1234') {
            alert('Invalid PIN. Try "1234".');
            pinInput.value = '';
            return;
        }

        currentUser = { username: method === 'pin' ? `PINUser` : `FaceIDUser`, id: 'mockUserId' };
        // Simulating saving user session
        try {
            localStorage.setItem('quickBillUser', JSON.stringify(currentUser));
        } catch (e) {
            console.warn("localStorage not available. User session won't persist.", e);
        }
        updateAuthUI();
        if (window.ui && typeof window.ui.showToast === 'function') {
            window.ui.showToast(`Logged in with ${method}!`, 'success');
        } else {
            alert(`Logged in with ${method}!`);
        }
        pinInput.value = ''; // Clear PIN input
    }

    function logout() {
        currentUser = null;
        try {
            localStorage.removeItem('quickBillUser');
        } catch (e) {
            console.warn("localStorage not available.", e);
        }
        updateAuthUI();
         if (window.ui && typeof window.ui.showToast === 'function') {
            window.ui.showToast('Logged out successfully.', 'success');
        } else {
            alert('Logged out successfully.');
        }
    }

    // Event Listeners
    if (loginBtn) loginBtn.addEventListener('click', () => updateAuthUI()); // Effectively shows login page
    if (logoutBtn) logoutBtn.addEventListener('click', logout);
    if (faceIdBtn) faceIdBtn.addEventListener('click', () => simulateLogin('Face ID (Simulated)'));
    if (pinLoginBtn) pinLoginBtn.addEventListener('click', () => simulateLogin('pin'));

    // Check for existing session on load
    try {
        const storedUser = localStorage.getItem('quickBillUser');
        if (storedUser) {
            currentUser = JSON.parse(storedUser);
        }
    } catch (e) {
        console.warn("Could not retrieve user from localStorage", e);
        currentUser = null; // Ensure consistent state on error
    }


    // Initial UI setup
    updateAuthUI();

    // Expose functions to global scope if needed by other scripts, or manage via modules/events
    window.auth = {
        getCurrentUser: () => currentUser,
        showPage, // Make showPage globally accessible for navigation
        isUserLoggedIn: () => !!currentUser
    };
});
