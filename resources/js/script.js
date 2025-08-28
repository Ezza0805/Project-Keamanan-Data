// Fungsi untuk validasi email
function isValidEmail(email) {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return emailRegex.test(email);
}

// Fungsi untuk validasi password
function isValidPassword(password) {
  return password.length >= 8;
}

// Fungsi untuk menampilkan pesan error
function showError(input, message) {
  const formGroup = input.parentElement.parentElement;
  const errorDiv =
    formGroup.querySelector(".error-message") || document.createElement("div");
  errorDiv.className = "error-message";
  errorDiv.textContent = message;
  if (!formGroup.querySelector(".error-message")) {
    formGroup.appendChild(errorDiv);
  }
  input.classList.add("error");
}

// Fungsi untuk menghapus pesan error
function clearError(input) {
  const formGroup = input.parentElement.parentElement;
  const errorDiv = formGroup.querySelector(".error-message");
  if (errorDiv) {
    formGroup.removeChild(errorDiv);
  }
  input.classList.remove("error");
}

// Handle Login Form
const loginForm = document.getElementById("loginForm");
if (loginForm) {
  loginForm.addEventListener("submit", function (e) {
    e.preventDefault();
    let isValid = true;

    const email = document.getElementById("email");
    const password = document.getElementById("password");

    // Clear previous errors
    clearError(email);
    clearError(password);

    // Validate email
    if (!email.value.trim()) {
      showError(email, "Email harus diisi");
      isValid = false;
    } else if (!isValidEmail(email.value)) {
      showError(email, "Format email tidak valid");
      isValid = false;
    }

    // Validate password
    if (!password.value) {
      showError(password, "Password harus diisi");
      isValid = false;
    }

    if (isValid) {
      // Simulasi login
      console.log("Login dengan:", {
        email: email.value,
        password: password.value,
      });
      // Di sini Anda bisa menambahkan kode untuk mengirim data ke server
      alert("Login berhasil!");
      // Redirect ke halaman utama setelah login
      window.location.href = "index.html";
    }
  });
}

// Handle Register Form
const registerForm = document.getElementById("registerForm");
if (registerForm) {
  registerForm.addEventListener("submit", function (e) {
    e.preventDefault();
    let isValid = true;

    const fullname = document.getElementById("fullname");
    const email = document.getElementById("email");
    const password = document.getElementById("password");
    const confirmPassword = document.getElementById("confirm-password");

    // Clear previous errors
    clearError(fullname);
    clearError(email);
    clearError(password);
    clearError(confirmPassword);

    // Validate fullname
    if (!fullname.value.trim()) {
      showError(fullname, "Nama lengkap harus diisi");
      isValid = false;
    }

    // Validate email
    if (!email.value.trim()) {
      showError(email, "Email harus diisi");
      isValid = false;
    } else if (!isValidEmail(email.value)) {
      showError(email, "Format email tidak valid");
      isValid = false;
    }

    // Validate password
    if (!password.value) {
      showError(password, "Password harus diisi");
      isValid = false;
    } else if (!isValidPassword(password.value)) {
      showError(password, "Password minimal 8 karakter");
      isValid = false;
    }

    // Validate confirm password
    if (!confirmPassword.value) {
      showError(confirmPassword, "Konfirmasi password harus diisi");
      isValid = false;
    } else if (password.value !== confirmPassword.value) {
      showError(confirmPassword, "Password tidak cocok");
      isValid = false;
    }

    if (isValid) {
      // Simulasi registrasi
      console.log("Registrasi dengan:", {
        fullname: fullname.value,
        email: email.value,
        password: password.value,
      });
      // Di sini Anda bisa menambahkan kode untuk mengirim data ke server
      alert("Registrasi berhasil!");
      // Redirect ke halaman login setelah registrasi
      window.location.href = "login.html";
    }
  });
}

// Tambahkan style untuk pesan error
const style = document.createElement("style");
style.textContent = `
  .error-message {
      color: #ff3333;
      font-size: 0.8rem;
      margin-top: 0.25rem;
      margin-left: 0.5rem;
  }

  .error {
      border-color: #ff3333 !important;
  }

  .form-group {
      margin-bottom: 1.5rem;
  }
`;
document.head.appendChild(style);
