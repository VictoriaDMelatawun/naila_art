// auth.js – menangani login, register, logout, dan proteksi halaman

// Fungsi untuk mengecek status autentikasi
async function checkAuth() {
  try {
    const res = await fetch('check_auth.php', {
      method: 'GET',
      credentials: 'include'
    });
    const data = await res.json();
    return data.authenticated;
  } catch (error) {
    console.error('Error checking auth:', error);
    return false;
  }
}

// Fungsi untuk melindungi halaman (redirect ke login jika belum login)
async function protectPage() {
  const isAuthenticated = await checkAuth();
  if (!isAuthenticated) {
    window.location.href = 'login.html';
  }
}

// Fungsi untuk redirect jika sudah login (untuk halaman login/register)
async function redirectIfAuthenticated() {
  const isAuthenticated = await checkAuth();
  if (isAuthenticated) {
    window.location.href = 'index.html';
  }
}

// Wait for DOM to be ready before running protection
document.addEventListener('DOMContentLoaded', function() {
  // Proteksi halaman - jalankan di semua halaman kecuali login/register
  const currentPage = window.location.pathname.split('/').pop();
  if (currentPage !== 'login.html' && currentPage !== 'register.html') {
    protectPage();
  } else if (currentPage === 'login.html' || currentPage === 'register.html') {
    redirectIfAuthenticated();
  }
});

// Login
if (document.getElementById('loginForm')) {
  document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    if (!email || !password) {
      alert('Email dan password harus diisi!');
      return;
    }

    try {
      const res = await fetch('login.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
        body: JSON.stringify({ email, password })
      });

      const data = await res.json();

      if (res.ok && data.success) {
        alert('Login berhasil!');
        window.location.href = 'index.html';
      } else {
        alert(data.message || 'Email atau password salah!');
      }
    } catch (error) {
      console.error('Login error:', error);
      alert('Terjadi kesalahan. Silakan coba lagi.');
    }
  });
}

// Register
if (document.getElementById('registerForm')) {
  document.getElementById('registerForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const data = {
      nama: document.getElementById('nama').value,
      email: document.getElementById('regEmail').value,
      no_hp: document.getElementById('no_hp').value || null,
      password: document.getElementById('regPassword').value
    };

    if (!data.nama || !data.email || !data.password) {
      alert('Nama, email, dan password harus diisi!');
      return;
    }

    if (data.password.length < 6) {
      alert('Password minimal 6 karakter!');
      return;
    }

    try {
      const res = await fetch('register.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
      });

      const result = await res.json();

      if (res.ok && result.success) {
        alert('Pendaftaran berhasil! Silakan login.');
        window.location.href = 'login.html';
      } else {
        alert(result.message || 'Gagal daftar. Coba lagi!');
      }
    } catch (error) {
      console.error('Register error:', error);
      alert('Terjadi kesalahan. Silakan coba lagi.');
    }
  });
}

// Logout
if (document.getElementById('logoutBtn')) {
  document.getElementById('logoutBtn').addEventListener('click', async () => {
    try {
      await fetch('logout.php', { 
        method: 'POST', 
        credentials: 'include' 
      });
      alert('Logout berhasil!');
      window.location.href = 'login.html';
    } catch (error) {
      console.error('Logout error:', error);
      window.location.href = 'login.html';
    }
  });
}