<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RSGM Unimus - Sistem Jadwal Perawat</title>
    <link rel="stylesheet" href="css/style_login.css">
</head>

<body>
<div class="login-container">
    <!-- Bagian Kiri: Ilustrasi -->
    <div class="login-illustration-section">
        <!-- Logo RSGM Unimus -->
        <div class="logo-container">
            <img src="asset/logo_rsgm.png" alt="RSGM Unimus Logo">
        </div>

        <div class="illustration-content">
            <h2>Sistem Jadwal Perawat<br/>RSGM Unimus untuk membantu<br/>kelola jadwal dengan mudah</h2>
            
            <!-- Ilustrasi Perawat dengan Topi & Clipboard -->
            <svg class="illustration-image" viewBox="0 0 300 300" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Platform/Base -->
                <ellipse cx="150" cy="260" rx="120" ry="15" fill="#1ABC9C" opacity="0.2"/>
                <ellipse cx="150" cy="250" rx="110" ry="30" fill="#16A085"/>
                
                <!-- Clipboard -->
                <rect x="100" y="140" width="100" height="130" rx="8" fill="#FFFFFF" stroke="#0D7377" stroke-width="4"/>
                <rect x="130" y="135" width="40" height="15" rx="5" fill="#0D7377"/>
                <line x1="115" y1="170" x2="185" y2="170" stroke="#1ABC9C" stroke-width="3" stroke-linecap="round"/>
                <line x1="115" y1="190" x2="185" y2="190" stroke="#1ABC9C" stroke-width="3" stroke-linecap="round"/>
                <line x1="115" y1="210" x2="165" y2="210" stroke="#1ABC9C" stroke-width="3" stroke-linecap="round"/>
                <circle cx="115" cy="230" r="4" fill="#16A085"/>
                <circle cx="115" cy="245" r="4" fill="#16A085"/>
                
                <!-- Nurse Cap -->
                <ellipse cx="80" cy="100" rx="35" ry="8" fill="#FFFFFF"/>
                <path d="M 45 100 Q 45 85, 80 80 Q 115 85, 115 100" fill="#FFFFFF" stroke="#0D7377" stroke-width="2"/>
                
                <!-- Red Cross on Cap -->
                <rect x="75" y="85" width="10" height="20" rx="2" fill="#E74C3C"/>
                <rect x="70" y="90" width="20" height="10" rx="2" fill="#E74C3C"/>
                
                <!-- Medical Symbols -->
                <circle cx="220" cy="180" r="18" fill="#FFFFFF" opacity="0.9" stroke="#1ABC9C" stroke-width="2"/>
                <path d="M220 170 L220 190 M210 180 L230 180" stroke="#1ABC9C" stroke-width="3" stroke-linecap="round"/>
                
                <circle cx="50" cy="200" r="18" fill="#FFFFFF" opacity="0.9" stroke="#16A085" stroke-width="2"/>
                <path d="M50 190 L50 210 M40 200 L60 200" stroke="#16A085" stroke-width="3" stroke-linecap="round"/>
            </svg>
        </div>
    </div>

    <!-- Bagian Kanan: Form Login -->
    <div class="login-form-section">
        <div class="header">
            <h1>Sistem Jadwal Perawat</h1>
            <p>Silakan masuk ke akun Anda</p>
        </div>

        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            @if (session('message'))
                <div class="message">{{ session('message') }}</div>
            @endif
            
            @if ($errors->any())
                <div class="message">{{ $errors->first() }}</div>
            @endif

            <div class="input-group">
                <div class="select-wrapper custom-dropdown">
                    <div class="selected">Pilih Posisi</div>
                    <select id="posisi" name="posisi">
                        <option value="" disabled selected>Pilih Posisi</option>
                        <option value="direktur">Direktur</option>
                        <option value="kepegawaian">Kepegawaian</option>
                        <option value="kepala perawat">Kepala Perawat</option>
                        <option value="perawat">Perawat</option>
                    </select>
                </div>
            </div>

            <div class="input-group">
                <label for="username">Masukkan Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan Username" required value="{{ old('username') }}">
            </div>

            <div class="input-group password-group">
                <label for="password">Masukkan Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan Password" required>
                <span class="toggle-password" id="togglePassword">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="#1ABC9C" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 11 C9 3, 15 3, 21 11"></path>
                        <circle cx="12" cy="14" r="3"></circle>
                    </svg>
                </span>
            </div>

            <button type="submit" class="login-button">Masuk</button>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        
        // === Custom dropdown functionality ===
        const wrapper = document.querySelector(".custom-dropdown");
        const select = document.getElementById("posisi");
        const selected = wrapper.querySelector(".selected");
        const dropdown = document.createElement("div");
        dropdown.classList.add("custom-items");
        
        [...select.options].forEach(opt => {
            if (!opt.value) return;
            const item = document.createElement("div");
            item.classList.add("option");
            item.innerText = opt.text;
            item.addEventListener("click", () => {
                selected.innerText = opt.text; 
                selected.style.color = "#374151";
                select.value = opt.value;
                dropdown.style.display = "none";
            });
            dropdown.appendChild(item);
        });
        
        wrapper.appendChild(dropdown);
        
        selected.addEventListener("click", () => {
            dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
        });
        
        document.addEventListener("click", (e) => {
            if (!wrapper.contains(e.target)) dropdown.style.display = "none";
        });

        // === Password toggle functionality ===
        const passwordInput = document.getElementById("password");
        const togglePassword = document.getElementById("togglePassword");
        
        if (!togglePassword || !passwordInput) return;

        togglePassword.addEventListener("click", function() {
            const svg = togglePassword.querySelector("svg");
            
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                // Mata Tertutup (tambah garis miring merah)
                svg.innerHTML = `
                    <path d="M3 11 C9 3, 15 3, 21 11"></path>
                    <circle cx="12" cy="14" r="3"></circle>
                    <line x1="4" y1="20" x2="20" y2="4" stroke="#E74C3C" stroke-width="2"/>
                `;
            } else {
                passwordInput.type = "password";
                // Mata Terbuka (hijau lagi)
                svg.innerHTML = `
                    <path d="M3 11 C9 3, 15 3, 21 11"></path>
                    <circle cx="12" cy="14" r="3"></circle>
                `;
            }
        });
    });
</script>
</body>
</html>