/**
 * SPA Navigation Logic
 */
/*async function loadContent(pageId) {
    const section = document.getElementById(pageId);
    
    // Only fetch if the section is empty
    if (section && section.innerHTML.trim() === '') {
        try { 
            const response = await fetch(`partials/${pageId}.html`); 
            if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
            const htmlContent = await response.text();
            section.innerHTML = htmlContent;

            // Initialize page-specific logic after content loads
            if (pageId === 'user-dash') initUserDashboard();
            if (pageId === 'login') initLoginLogic();
            if (pageId === 'visitor-services') initVisitorPortal();
            if (pageId === 'admin-dash') initAdminDashboard();
            if (pageId === 'contact') initContactSupport(); // <- Contact form initialization
            
        } catch (error) {
            console.error(`Error loading ${pageId}:`, error);
        }
    }
}

function navigateTo(pageId) {
    const sections = document.querySelectorAll('.page-section');
    sections.forEach(s => s.classList.remove('active'));
    
    const activeSection = document.getElementById(pageId);
    if(activeSection) {
        loadContent(pageId).then(() => {
            activeSection.classList.add('active');
            window.scrollTo(0, 0);
        });
    }
}*/
async function loadContent(pageId) {
    const section = document.getElementById(pageId);
    if (!section) return;

    // 1. SECURITY CHECK: Only allow 'user-dash' if logged in
    if (pageId === 'user-dash' && !IS_LOGGED_IN) {
        alert("Please login to access the dashboard.");
        navigateTo('login');
        return;
    }

    // 2. FETCH LOGIC: Only fetch if the section is currently empty
    if (section.innerHTML.trim() === '') {
        try { 
            // Determine extension: user-dash is .php, others are .html
            const extension = (pageId === 'user-dash') ? 'php' : 'html';
            
            // TARGET THE PARTIALS FOLDER DIRECTLY
            const path = `partials/${pageId}.${extension}`; 

            console.log("Fetching from path:", path); 
            const response = await fetch(path); 
            
            if (!response.ok) {
                throw new Error(`File not found: ${path} (Status: ${response.status})`);
            }
            
            const htmlContent = await response.text();
            section.innerHTML = htmlContent;

            // 3. Re-run dashboard scripts if necessary
            if (pageId === 'user-dash' && typeof initUserDashboard === 'function') {
                initUserDashboard();
            }
        } catch (error) {
            console.error(`SPA Error:`, error);
            section.innerHTML = `
                <div style="color:red; padding:20px; border:1px solid red; background:#fff5f5; border-radius:8px;">
                    <strong>Navigation Error:</strong> ${error.message}<br>
                    <small>Verify that <code>${pageId}.${(pageId === 'user-dash') ? 'php' : 'html'}</code> is inside the <b>partials</b> folder.</small>
                </div>`;
        }
    }
}


function navigateTo(pageId) {
    // If user is not logged in, they can ONLY see login, register, or home
    const publicPages = ['login', 'register', 'home'];
    
    if (!IS_LOGGED_IN && !publicPages.includes(pageId)) {
        console.warn("Unauthorized access attempt to:", pageId);
        navigateTo('login');
        return; 
    }

    // Hide all sections
    const sections = document.querySelectorAll('.page-section');
    sections.forEach(s => s.classList.remove('active'));
    
    // Show target section
    const target = document.getElementById(pageId);
    if (target) {
        target.classList.add('active');
        loadContent(pageId);
    }
}

/**
 * Login Validation Logic
 * Checks if all fields are filled before allowing login
 */
function initLoginLogic() {
    const loginBtn = document.querySelector('#login .btn');
    if (!loginBtn) return;

    loginBtn.onclick = (e) => {
        e.preventDefault();

        const userType = document.getElementById("userType").value.trim();
        const userID = document.querySelector("#login input[type='text']").value.trim();
        const password = document.querySelector("#login input[type='password']").value.trim();

        // Validation: Deny empty login
        if (!userType || !userID || !password) {
            alert("⚠ Please fill in all fields to login for parking.");
            return;
        }

        // Optional: You can add more checks here (e.g., password length, ID format)

        // Proceed to user dashboard if validation passes
        navigateTo('user-dash');
    };
}

// Ensure the function runs when login section loads
document.addEventListener("DOMContentLoaded", () => {
    initLoginLogic();
});

// Keep it globally accessible if needed
window.initLoginLogic = initLoginLogic;


/**
 * User Dashboard Logic
 */
function initUserDashboard() {
    // 1. Sidebar Tab Switching
    const links = document.querySelectorAll(".sidebar-link");
    const tabs = document.querySelectorAll(".tab-content");
    
    links.forEach(link => {
        link.onclick = (e) => {
            e.preventDefault();
            const tabId = link.getAttribute('data-tab');
            
            tabs.forEach(t => t.classList.remove("active-tab"));
            const targetTab = document.getElementById(tabId);
            if(targetTab) targetTab.classList.add("active-tab");
            
            links.forEach(l => l.classList.remove("active-link"));
            link.classList.add("active-link");
        };
    });

    // 2. Search Functionality
    const searchInput = document.getElementById("vehicleSearch");
    if(searchInput) {
        searchInput.onkeyup = function() {
            const filter = searchInput.value.toLowerCase();
            const rows = document.getElementById("vehicleTable").getElementsByTagName("tr");
            
            for (let row of rows) {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(filter) ? "" : "none";
            }
        };
    }

    // 3. Form Submission with Duplicate Plate Check
    const vehicleForm = document.getElementById("vehicleForm");
    if(vehicleForm) {
        vehicleForm.onsubmit = function(e) {
            e.preventDefault();
            const plate = document.getElementById("plate").value.trim().toUpperCase();
            const model = document.getElementById("model").value.trim();
            const color = document.getElementById("color").value.trim();
            const tableBody = document.getElementById("vehicleTable");

            // Duplicate Check
            let isDuplicate = false;
            const rows = tableBody.getElementsByTagName("tr");
            for (let row of rows) {
                if (row.cells[0] && row.cells[0].innerText.toUpperCase() === plate) {
                    isDuplicate = true;
                    break;
                }
            }

            if (isDuplicate) {
                const errorMsg = document.getElementById("errorMsg");
                if(errorMsg) {
                    errorMsg.style.display = "block";
                    setTimeout(() => { errorMsg.style.display = "none"; }, 3000);
                }
                return;
            }

            // Append Row with Delete Button
            const newRow = `<tr>
                <td style="padding:10px; border: 1px solid #ddd;">${plate}</td>
                <td style="padding:10px; border: 1px solid #ddd;">${model}</td>
                <td style="padding:10px; border: 1px solid #ddd;">${color}</td>
                <td style="padding:10px; border: 1px solid #ddd; text-align: center;">
                    <button class="btn" style="background: #ef4444; padding: 5px 10px; font-size: 0.8rem;" onclick="deleteVehicle(this)">Delete</button>
                </td>
            </tr>`;
            tableBody.insertAdjacentHTML('beforeend', newRow);

            const successMsg = document.getElementById("successMsg");
            if(successMsg) {
                successMsg.style.display = "block";
                setTimeout(() => { successMsg.style.display = "none"; }, 3000);
            }
            vehicleForm.reset();
        };
    }
}

/**
 * Visitor Status Check
 */
function checkVisitorStatus() {
    const idInput = document.getElementById("statusRequestID");
    if (idInput && idInput.value.trim() !== "") {
        alert("Status for ID " + idInput.value + ": Pending Review by Campus Safety.");
    } else {
        alert("Please enter a valid Request ID.");
    }
}

/**
 * Functional Actions (Global Helpers)
 */

// Revoke Vehicle Permit
function deleteVehicle(button) {
    if (confirm("Are you sure you want to revoke this vehicle's parking permit?")) {
        const row = button.closest("tr");
        row.style.transition = "0.3s";
        row.style.opacity = "0";
        setTimeout(() => {
            row.remove();
            updateAdminStats();
        }, 300);
    }
}

// Approve/Reject Visitor Requests
function handleRequest(button, status) {
    const row = button.closest("tr");
    const name = row.cells[0].innerText;
    
    if (status === 'approve') {
        alert(`Request for ${name} has been APPROVED.`);
        row.style.background = "#f0fdf4";
    } else {
        alert(`Request for ${name} has been REJECTED.`);
        row.style.background = "#fef2f2";
    }
    
    setTimeout(() => {
        row.remove();
        updateAdminStats();
    }, 500);
}

// Simple Stat Updater
function updateAdminStats() {
    const pendingRequests = document.querySelectorAll("#admin-approvals-tab tbody tr").length;
    const pendingStatDisplay = document.querySelector("#admin-overview-tab .card:nth-child(2) h1");
    
    if (pendingStatDisplay) {
        pendingStatDisplay.innerText = pendingRequests;
    }
}

/**
 * Persistence Fix: Keep Admin Dash open on refresh
 */
function checkNavigationPersistence() {
    const lastPage = localStorage.getItem('activePage');
    if (lastPage === 'admin-dash') {
        if (typeof navigateTo === "function") navigateTo('admin-dash');
    }
}

// Initialize when the dashboard is loaded
document.addEventListener("DOMContentLoaded", () => {
    if (document.getElementById("admin-dash").classList.contains("active")) {
        initAdminDashboard();
    }
});

/**
 * Contact Support Logic (NEW)
 */
/**
 * Contact Support Logic
 */function initContactSupport() {
    const form = document.getElementById("contactForm");
    if (!form) return;

    form.addEventListener("submit", function (e) {
        e.preventDefault(); // stop page reload / SPA navigation

        const name = document.getElementById("contactName").value.trim();
        const message = document.getElementById("contactMessage").value.trim();

        if (!name || !message) {
            alert("⚠ Please fill in all fields.");
            return;
        }

        // Simple confirmation message
        alert(`Hi ${name}, thank you! Our support will be with you soon.`);

        form.reset();
    });
}

// Make it accessible after SPA loads content
window.initContactSupport = initContactSupport;


/**
 * Global Helper Functions
 */
function deleteVehicle(btn) {
    if (confirm("Are you sure you want to remove this vehicle?")) {
        btn.closest('tr').remove();
    }
}

// Ensure navigateTo and helpers are globally available
window.navigateTo = navigateTo;
window.checkVisitorStatus = checkVisitorStatus;
window.deleteVehicle = deleteVehicle;
window.deleteUserVehicle = function(plate) {
    let confirmPlate = prompt("Please type the plate number '" + plate + "' to confirm removal:");
    if (confirmPlate !== null) {
        if (confirmPlate.trim().toUpperCase() === plate.toUpperCase()) {
            window.location.href = "/AIP_PROJECT/IP_PROJECT/includes/delete_vehicle.php?plate=" + encodeURIComponent(plate);
        } else {
            alert("Access denied try again message.");
        }
    }
};

// Initial Load
document.addEventListener('DOMContentLoaded', () => {
    navigateTo('home');
});

// At the end of main.js or index.php
window.onload = () => {
    navigateTo('home');
};