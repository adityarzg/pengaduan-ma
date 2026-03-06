<style>
    body {
        background: radial-gradient(circle at top left, #f0f7ff 0%, #ffffff 40%, #f5f5f7 100%) !important;
        position: relative;
        overflow-x: hidden;
    }

    body::before {
        content: '';
        position: absolute;
        top: -10%;
        right: -10%;
        width: 40%;
        height: 60%;
        background: radial-gradient(circle, rgba(0, 102, 255, 0.05) 0%, rgba(255, 255, 255, 0) 70%);
        z-index: -1;
        pointer-events: none;
    }

    .fi-main {
        animation: revealUp 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    @keyframes revealUp {
        from { opacity: 0; transform: translateY(24px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .fi-logo {
        margin-bottom: 2rem;
    }

    .fi-admin-login-container .fi-card {
        border: 1px solid rgba(210, 210, 215, 0.5) !important;
        box-shadow: 0 40px 80px rgba(0, 102, 255, 0.05) !important;
        border-radius: 24px !important;
        backdrop-filter: blur(20px);
        background-color: rgba(255, 255, 255, 0.8) !important;
    }

    .fi-admin-login-container .fi-btn {
        border-radius: 12px !important;
        padding-top: 0.75rem !important;
        padding-bottom: 0.75rem !important;
        font-weight: 700 !important;
        letter-spacing: -0.01em !important;
        transition: all 0.3s ease !important;
    }

    .fi-admin-login-container .fi-btn:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 8px 20px rgba(0, 102, 255, 0.2) !important;
    }

    .fi-input {
        border-radius: 10px !important;
        border-color: #d2d2d7 !important;
    }

    .fi-input:focus-within {
        border-color: #0066ff !important;
        box-shadow: 0 0 0 4px rgba(0, 102, 255, 0.1) !important;
    }
</style>

<div class="fixed top-8 left-8 hidden lg:block">
    <a href="/" class="flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-blue-600 transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
        Kembali ke Beranda
    </a>
</div>
