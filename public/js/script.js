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

    clearError(email);
    clearError(password);

    if (!email.value.trim()) {
      showError(email, "Email harus diisi");
      isValid = false;
    } else if (!isValidEmail(email.value)) {
      showError(email, "Format email tidak valid");
      isValid = false;
    }

    if (!password.value) {
      showError(password, "Password harus diisi");
      isValid = false;
    }

    if (isValid) {
      const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");

      fetch("/login", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": csrfToken,
        },
        body: JSON.stringify({
          email: email.value,
          password: password.value
        })
      })
        .then(response => {
          if (!response.ok) {
            throw new Error("Email atau password salah");
          }
          return response.json();
        })
        .then(data => {
          alert(data.message || "Login berhasil!");
          window.location.href = data.redirect || "/chat";
        })
        .catch(error => {
          console.error("Login error:", error);
          alert("Login gagal. Periksa email dan kata sandi Anda.");
        });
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

    clearError(fullname);
    clearError(email);
    clearError(password);
    clearError(confirmPassword);

    if (!fullname.value.trim()) {
      showError(fullname, "Nama lengkap harus diisi");
      isValid = false;
    }

    if (!email.value.trim()) {
      showError(email, "Email harus diisi");
      isValid = false;
    } else if (!isValidEmail(email.value)) {
      showError(email, "Format email tidak valid");
      isValid = false;
    }

    if (!password.value) {
      showError(password, "Password harus diisi");
      isValid = false;
    } else if (!isValidPassword(password.value)) {
      showError(password, "Password minimal 8 karakter");
      isValid = false;
    }

    if (!confirmPassword.value) {
      showError(confirmPassword, "Konfirmasi password harus diisi");
      isValid = false;
    } else if (password.value !== confirmPassword.value) {
      showError(confirmPassword, "Password tidak cocok");
      isValid = false;
    }

    if (isValid) {
      const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");

      fetch("/register/save", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": csrfToken,
        },
        body: JSON.stringify({
          fullname: fullname.value,
          email: email.value,
          password: password.value
        })
      })
        .then(response => response.json())
        .then(data => {
          alert(data.message || "Registrasi berhasil!");
          window.location.href = data.redirect || "/Login-daftar";
        })
        .catch(error => {
          console.error("Error:", error);
          alert("Terjadi kesalahan saat menyimpan.");
        });
    }
  });
}

// Handle Logout Button
const logoutBtn = document.getElementById('logoutBtn');
if (logoutBtn) {
  logoutBtn.addEventListener('click', function () {
    fetch('/logout', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      },
    }).then(() => {
      window.location.href = '/Login-daftar';
    });
  });
}

let activeReceiverId = null;
let publicKeyReceiver = null;

document.querySelectorAll('.chat-item').forEach(item => {
    item.addEventListener('click', async () => {
        const receiverId = item.dataset.userId;
        const receiverName = item.dataset.name;
        activeReceiverId = receiverId;

        document.querySelectorAll('.chat-item').forEach(el => el.classList.remove('active'));
        item.classList.add('active');

        document.getElementById('chatWith').innerText = receiverName;
        document.getElementById('receiverId').value = receiverId;

        // Ambil public key dari data attr
        publicKeyReceiver = item.dataset.publicKey;
        console.log('🔑 Public Key Receiver:', publicKeyReceiver);

        if (!publicKeyReceiver || !publicKeyReceiver.includes('-----BEGIN PUBLIC KEY-----')) {
            console.warn('⚠️ WARNING: Public Key missing or invalid!');
        }

        const res = await fetch(`/chat/messages/${receiverId}`);
        const data = await res.json();

        const messageBox = document.getElementById('chatMessages');
        messageBox.innerHTML = '';

        data.messages.forEach(msg => {
            const div = document.createElement('div');
            div.className = 'message ' + (msg.sender_id == currentUserId ? 'to' : 'from');
            div.setAttribute('data-message', msg.content);

            if (msg.sender_id == currentUserId && msg.is_encrypted) {
                // Pengirim tidak boleh lihat isi enkripsi
                div.textContent = msg.content;
            } else if (msg.sender_id == currentUserId) {
                // Pesan biasa dari pengirim
                div.textContent = msg.content;
            } else {
                // Pesan dari lawan bicara
                if (msg.is_encrypted) {
                    try {
                        const privateKey = forge.pki.privateKeyFromPem(currentUserPrivateKey);
                        const encryptedBytes = forge.util.decode64(msg.content);
                        const decrypted = privateKey.decrypt(encryptedBytes, 'RSA-OAEP');
                        div.textContent = decrypted;
                    } catch (e) {
                        div.textContent = '[Encrypted message: failed to decrypt]';
                        console.error('Decryption failed:', e);
                    }
                } else {
                    div.textContent = msg.content;
                }
            }

            messageBox.appendChild(div);
        });
    });
});

document.getElementById('sendBtn').addEventListener('click', async () => {
    const message = document.getElementById('messageInput').value;
    const receiverId = document.getElementById('receiverId').value;
    const encryptionCheckbox = document.getElementById('encryptionCheckbox');
    const isEncrypted = encryptionCheckbox.checked;

    if (!receiverId || !message.trim()) return;

    let finalContent = message;

    if (isEncrypted) {
        if (publicKeyReceiver && publicKeyReceiver.includes('-----BEGIN PUBLIC KEY-----')) {
            try {
                const publicKey = forge.pki.publicKeyFromPem(publicKeyReceiver);
                const encrypted = publicKey.encrypt(message, 'RSA-OAEP');
                finalContent = forge.util.encode64(encrypted);
                console.log('🔒 Encrypted message:', finalContent);
            } catch (e) {
                alert('Encryption failed. Message not sent.');
                console.error('Encryption failed:', e);
                return;
            }
        } else {
            alert('No valid public key available. Cannot encrypt.');
            console.error('Encryption blocked: missing public key');
            return;
        }
    } else {
        console.log('Sending plaintext...');
    }

    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const res = await fetch('/chat/messages', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token
        },
        body: JSON.stringify({
            receiver_id: receiverId,
            content: finalContent,
            is_encrypted: isEncrypted
        })
    });

    const newMsg = await res.json();

    const messageBox = document.getElementById('chatMessages');
    const div = document.createElement('div');
    div.className = 'message to';
    div.setAttribute('data-message', newMsg.content);

    if (isEncrypted) {
        div.textContent = '[Encrypted message sent]';
    } else {
        div.textContent = newMsg.content;
    }

    messageBox.appendChild(div);

    document.getElementById('messageInput').value = '';

    console.log("isEncrypted:", isEncrypted);
    console.log("publicKeyReceiver:", publicKeyReceiver);
});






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
