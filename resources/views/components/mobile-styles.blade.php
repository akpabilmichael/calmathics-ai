<style>
    /*
    |--------------------------------------------------------------------------
    | CALMATHICS MOBILE AND TABLET COMPATIBILITY
    |--------------------------------------------------------------------------
    |
    | Shared safeguards loaded after each page's own styles. They prevent
    | common phone/tablet issues: iOS input zoom, horizontal overflow,
    | small tap targets and floating controls hidden by device safe areas.
    |
    */

    html {
        -webkit-text-size-adjust: 100%;
        text-size-adjust: 100%;
    }

    body {
        overflow-x: hidden;
    }

    @supports (min-height: 100dvh) {
        .auth-shell,
        .game-page {
            min-height: 100dvh;
        }

        .admin-main {
            min-height: calc(100dvh - 70px);
        }
    }

    img,
    video {
        max-width: 100%;
    }

    button,
    a,
    input,
    select,
    textarea {
        -webkit-tap-highlight-color: transparent;
    }

    @media (max-width: 1024px) {
        .shell,
        .content,
        .admin-page {
            max-width: 100%;
        }

        .table-wrap,
        .table-wrapper,
        .table-container,
        .admin-table-wrap {
            -webkit-overflow-scrolling: touch;
        }
    }

    @media (max-width: 768px) {
        input[type="text"]:not(.otp-input),
        input[type="tel"],
        input[type="email"],
        input[type="password"],
        input[type="search"],
        input[type="number"],
        select,
        textarea {
            font-size: 16px !important;
        }

        .btn,
        .admin-btn,
        .submit-btn,
        .start-button,
        .next-button,
        .replay-button,
        .share-button,
        .secondary-button,
        .option-button,
        .chip {
            min-height: 44px;
        }

        .wa-float {
            right: calc(16px + env(safe-area-inset-right));
            bottom: calc(18px + env(safe-area-inset-bottom));
        }

        .prose table,
        .faq-answer table {
            display: block;
            width: 100%;
            overflow-x: auto;
        }
    }

    @media (max-width: 480px) {
        .hero-actions .btn,
        .cta-actions .btn,
        .product-actions .btn {
            width: 100%;
        }

        .card,
        .modal-card {
            max-width: 100%;
        }
    }

    @media (pointer: coarse) {
        .btn,
        button,
        .nav-links a,
        .nav-login,
        .nav-logout,
        .profile-link,
        .logout-button,
        .admin-nav a {
            touch-action: manipulation;
        }
    }
</style>
