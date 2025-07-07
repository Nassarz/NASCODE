// js/firebaseInit.js
import { initializeApp } from "https://www.gstatic.com/firebasejs/9.22.1/firebase-app.js";
import { getFirestore } from "https://www.gstatic.com/firebasejs/9.22.1/firebase-firestore.js";
import { getAuth } from "https://www.gstatic.com/firebasejs/9.22.1/firebase-auth.js";

// Your web app's Firebase configuration
const firebaseConfig = {
  apiKey: "AIzaSyBKMJXNkrFbqre0NpYdT3gXvBdKIpwVVVw",
  authDomain: "receipts-5628e.firebaseapp.com",
  // databaseURL: "https://receipts-5628e-default-rtdb.europe-west1.firebasedatabase.app", // Not using RTDB as per plan
  projectId: "receipts-5628e",
  storageBucket: "receipts-5628e.appspot.com", // Corrected: .appspot.com for storageBucket
  messagingSenderId: "330226941181",
  appId: "1:330226941181:web:957d93d5f9642fe6f3d294",
  measurementId: "G-DDP2368HDN"
};

// Initialize Firebase
let app;
let firestoreDB;
let firebaseAuth;

try {
  app = initializeApp(firebaseConfig);
  firestoreDB = getFirestore(app);
  firebaseAuth = getAuth(app); // We might use this later for actual user auth
  console.log("Firebase initialized successfully.");
} catch (error) {
  console.error("Firebase initialization failed:", error);
  if (window.ui && typeof window.ui.showToast === 'function') {
    window.ui.showToast("Error: Could not connect to Firebase services.", "error", 5000);
  } else {
    alert("Error: Could not connect to Firebase services. Check console for details.");
  }
  // Prevent further execution if Firebase fails to initialize
  app = null;
  firestoreDB = null;
  firebaseAuth = null;
  window.firebaseReadyState = { initialized: true, success: false, error: error };
}

if (app && firestoreDB) {
  window.firebaseReadyState = { initialized: true, success: true };
} else if (!window.firebaseReadyState) { // If try block didn't run due to import error or something unexpected
  window.firebaseReadyState = { initialized: false, success: false, error: "Initialization block not reached" };
}


export { app, firestoreDB, firebaseAuth };
