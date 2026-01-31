const modal = document.getElementById("authModal");
const loginBtn = document.getElementById("loginBtn");
const signupBtn = document.getElementById("signupBtn");
const closeModal = document.getElementById("closeModal");
const loginForm = document.getElementById("loginForm");
const signupForm = document.getElementById("signupForm");
const modalTitle = document.getElementById("modalTitle");
const guestBtn = document.getElementById("guestBtn");

// Open Login Modal
loginBtn.addEventListener("click", () => {
    modal.style.display = "flex";
    loginForm.style.display = "block";
    signupForm.style.display = "none";
    modalTitle.textContent = "Login";
});

// Open Sign Up Modal
signupBtn.addEventListener("click", () => {
    modal.style.display = "flex";
    loginForm.style.display = "none";
    signupForm.style.display = "block";
    modalTitle.textContent = "Sign Up";
});

// Close Modal
closeModal.addEventListener("click", () => modal.style.display = "none");
window.addEventListener("click", (e) => { if (e.target === modal) modal.style.display = "none"; });

// Guest Button
guestBtn.addEventListener("click", () => {
    modal.style.display = "none";
    alert("Continuing as Guest...");
});

// --- Sign Up AJAX ---
signupForm.addEventListener("submit", function(e) {
    e.preventDefault(); // prevent default form submission

    const formData = new FormData(signupForm);

    fetch('../pages/database/signup.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message); // show success/error
        if (data.status === 'success') {
            modal.style.display = "none"; // close modal
            signupForm.reset(); // clear form
        }
    })
    .catch(err => console.error(err));
});
