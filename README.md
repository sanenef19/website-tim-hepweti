<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SMKS HEPWETI CIAMIS - Sekolah Berbasis Teknologi</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      const savedTheme = localStorage.getItem("theme");
      document.documentElement.dataset.theme =
        savedTheme === "dark" ? "dark" : "light";
    </script>
    <style>
      :root {
        --primary-color: #2e7d32;
        --secondary-color: #1b5e20;
        --accent-color: #4caf50;
        --bg-color: #ffffff;
        --surface-color: #ffffff;
        --section-bg: #f9fafb;
        --text-color: #1f2937;
        --muted-text: #4b5563;
        --border-color: #d1d5db;
      }

      [data-theme="dark"] {
        --primary-color: #43a047;
        --secondary-color: #66bb6a;
        --accent-color: #81c784;
        --bg-color: #111827;
        --surface-color: #1f2937;
        --section-bg: #172033;
        --text-color: #f9fafb;
        --muted-text: #d1d5db;
        --border-color: #4b5563;
      }

      * {
        box-sizing: border-box;
      }

      #guru-gallery img {
        width: 100%;
        height: auto;
        aspect-ratio: 3 / 4;
        object-fit: cover;
      }

      #program {
        background-color: #eff7f1;
      }

      [data-theme="dark"] #program {
        background-color: #172033;
      }

      html,
      body {
        max-width: 100%;
        overflow-x: hidden;
      }

      html {
        scroll-behavior: smooth;
        scroll-padding-top: 110px;
      }

      body {
        font-family: "Segoe UI", system-ui, sans-serif;
        scroll-behavior: smooth;
        background-color: var(--bg-color);
        color: var(--text-color);
        transition:
          background-color 0.35s ease,
          color 0.35s ease;
      }

      nav,
      section,
      footer,
      .bg-white,
      .bg-gray-50,
      .bg-gray-900,
      input,
      textarea {
        transition:
          background-color 0.35s ease,
          color 0.35s ease,
          border-color 0.35s ease,
          box-shadow 0.35s ease;
      }

      .scroll-progress {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        z-index: 1200;
        background: linear-gradient(90deg, #4caf50, #81c784);
        transform: scaleX(0);
        transform-origin: left center;
        pointer-events: none;
      }

      .reveal {
        opacity: 0;
        transform: translateY(22px);
        transition:
          opacity 0.65s ease,
          transform 0.65s ease;
      }

      .reveal.is-revealed {
        opacity: 1;
        transform: translateY(0);
      }

      .card-interactive {
        transition:
          transform 0.3s ease,
          box-shadow 0.3s ease;
      }

      .card-interactive:hover {
        transform: translateY(-6px) !important;
        box-shadow: 0 18px 34px rgba(15, 23, 42, 0.14) !important;
      }

      [data-theme="dark"] .card-interactive:hover {
        box-shadow: 0 18px 34px rgba(0, 0, 0, 0.35) !important;
      }

      .ripple-host {
        position: relative;
        overflow: hidden;
        isolation: isolate;
      }

      #backToTop.ripple-host {
        position: fixed;
      }

      .ripple-effect {
        position: absolute;
        width: var(--ripple-size);
        height: var(--ripple-size);
        left: var(--ripple-x);
        top: var(--ripple-y);
        z-index: 0;
        border-radius: 50%;
        background: currentColor;
        opacity: 0.2;
        transform: scale(0);
        pointer-events: none;
        animation: ripple-expand 0.55s ease-out forwards;
      }

      @keyframes ripple-expand {
        to {
          opacity: 0;
          transform: scale(1);
        }
      }

      .navbar-link {
        position: relative;
      }

      .desktop-menu .navbar-link::after,
      #mobile-menu .navbar-link::after {
        position: absolute;
        right: 0;
        bottom: -6px;
        left: 0;
        height: 2px;
        border-radius: 2px;
        background: #81c784;
        content: "";
        transform: scaleX(0);
        transform-origin: center;
        transition: transform 0.25s ease;
      }

      .desktop-menu .navbar-link.active::after,
      #mobile-menu .navbar-link.active::after {
        transform: scaleX(1);
      }

      #backToTop {
        z-index: 950;
        opacity: 0;
        visibility: hidden;
        transform: translateY(12px);
        pointer-events: none;
        transition:
          opacity 0.3s ease,
          transform 0.3s ease,
          visibility 0.3s ease;
      }

      #backToTop.is-visible {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
        pointer-events: auto;
      }

      .toast {
        position: fixed;
        right: 24px;
        bottom: 24px;
        z-index: 1300;
        width: min(390px, calc(100vw - 32px));
        padding: 16px 20px;
        border: 1px solid var(--border-color);
        border-radius: 14px;
        background: var(--surface-color);
        color: var(--text-color);
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.2);
        opacity: 0;
        transform: translateY(14px);
        pointer-events: none;
        transition:
          opacity 0.25s ease,
          transform 0.25s ease;
      }

      .toast.is-visible {
        opacity: 1;
        transform: translateY(0);
      }

      button,
      a.btn-primary,
      a.navbar-contact {
        transition:
          transform 0.3s ease,
          box-shadow 0.3s ease,
          background-color 0.3s ease,
          color 0.3s ease;
      }

      button:hover,
      a.btn-primary:hover,
      a.navbar-contact:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.16);
      }

      #backToTop.is-visible:hover {
        transform: translateY(-3px);
      }

      button:active,
      a.btn-primary:active,
      a.navbar-contact:active {
        transform: scale(0.97);
      }

      input:focus,
      textarea:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.2);
      }

      @media (prefers-reduced-motion: reduce) {
        html {
          scroll-behavior: auto;
        }

        *,
        *::before,
        *::after {
          scroll-behavior: auto !important;
          animation-duration: 0.01ms !important;
          animation-iteration-count: 1 !important;
          transition-duration: 0.01ms !important;
        }

        .reveal {
          opacity: 1;
          transform: none;
        }
      }

      [data-theme="dark"] .bg-white,
      [data-theme="dark"] footer,
      [data-theme="dark"] .bg-gray-900 {
        background-color: var(--surface-color) !important;
        color: var(--text-color) !important;
      }

      [data-theme="dark"] .bg-gray-50,
      [data-theme="dark"] section {
        background-color: var(--section-bg) !important;
      }

      [data-theme="dark"] .text-gray-800,
      [data-theme="dark"] .text-gray-700,
      [data-theme="dark"] h1,
      [data-theme="dark"] h2,
      [data-theme="dark"] h3,
      [data-theme="dark"] h4 {
        color: var(--text-color) !important;
      }

      [data-theme="dark"] .text-gray-600,
      [data-theme="dark"] .text-gray-500,
      [data-theme="dark"] .text-gray-400,
      [data-theme="dark"] label {
        color: var(--muted-text) !important;
      }

      [data-theme="dark"] input,
      [data-theme="dark"] textarea {
        background-color: #111827;
        color: #f9fafb;
        border-color: var(--border-color) !important;
      }

      [data-theme="dark"] .border-gray-300,
      [data-theme="dark"] .border-gray-800 {
        border-color: var(--border-color) !important;
      }

      [data-theme="dark"] .shadow-lg,
      [data-theme="dark"] .shadow-md,
      [data-theme="dark"] .shadow-xl {
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.35) !important;
      }

      .hero-slider {
        position: relative;
        isolation: isolate;
        display: flex;
        min-height: 100vh;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 112px 24px 0;
        background:
          radial-gradient(
            circle at center,
            #0d4675 0%,
            #062444 60%,
            #031428 100%
          );
        color: #ffffff;
      }

      .hero-slider::before,
      .hero-slider::after {
        position: absolute;
        z-index: -1;
        border-radius: 50%;
        content: "";
        pointer-events: none;
      }

      .hero-slider::before {
        top: 32%;
        left: 50%;
        width: min(1100px, 96vw);
        aspect-ratio: 1;
        border: 1px solid rgba(124, 198, 255, 0.13);
        box-shadow:
          0 0 0 42px rgba(124, 198, 255, 0.035),
          0 0 0 84px rgba(124, 198, 255, 0.03),
          0 0 0 126px rgba(124, 198, 255, 0.025);
        transform: translateX(-50%);
      }

      .hero-slider::after {
        top: 45%;
        left: 50%;
        width: min(700px, 76vw);
        aspect-ratio: 1;
        border: 1px solid rgba(124, 198, 255, 0.1);
        box-shadow:
          0 0 0 34px rgba(124, 198, 255, 0.035),
          0 0 0 68px rgba(124, 198, 255, 0.025);
        transform: translateX(-50%);
      }

      .hero-inner {
        position: relative;
        z-index: 1;
        width: min(1160px, 100%);
        margin: 0 auto;
        text-align: center;
      }

      .hero-anchor {
        position: absolute;
        top: 0;
        left: 0;
      }

      .hero-copy {
        position: relative;
        z-index: 3;
        max-width: 900px;
        margin: 0 auto;
      }

      .hero-eyebrow {
        display: block;
        margin-bottom: 4px;
        color: #f0f7ff;
        font-size: clamp(1.7rem, 3.2vw, 2.5rem);
        font-weight: 750;
        letter-spacing: -0.035em;
        line-height: 1.15;
      }

      .hero-copy h1 {
        margin: 0;
        color: #ffffff;
        font-size: clamp(2rem, 3.2vw, 3rem);
        font-weight: 800;
        letter-spacing: -0.045em;
        line-height: 1.12;
      }

      @media (min-width: 951px) {
        .hero-copy h1 {
          white-space: nowrap;
        }
      }

      .hero-copy .highlight-green {
        position: relative;
        color: #43d18b;
      }

      .hero-copy .highlight-white {
        color: #ffffff;
      }

      .hero-copy p {
        max-width: 760px;
        margin: 16px auto 0;
        color: #d6e8f5;
        font-size: clamp(0.95rem, 1.3vw, 1.08rem);
        line-height: 1.65;
      }

      .hero-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
        margin-top: 24px;
      }

      .hero-button {
        display: inline-flex;
        min-height: 50px;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border: 1px solid #ffffff;
        border-radius: 999px;
        padding: 0 23px;
        font-size: 0.95rem;
        font-weight: 700;
        transition:
          background-color 0.2s ease,
          color 0.2s ease,
          transform 0.2s ease;
      }

      .hero-button:hover {
        transform: translateY(-2px);
      }

      .hero-button-primary {
        background: #ffffff;
        color: #083b61;
      }

      .hero-button-primary:hover {
        background: #e8f4fc;
      }

      .hero-button-secondary {
        background: transparent;
        color: #ffffff;
      }

      .hero-button-secondary:hover {
        background: rgba(255, 255, 255, 0.12);
      }

      .hero-proof {
        display: flex;
        max-width: min(100%, 560px);
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin: 16px auto 0 !important;
        color: #d4dfeb !important;
        font-size: 0.8rem !important;
        font-weight: 500;
      }

      .hero-rating {
        color: #ffd447;
        letter-spacing: 0.05em;
      }

      .hero-stage {
        position: relative;
        width: min(1120px, 100%);
        height: 500px;
        margin: 8px auto 0;
      }

      .hero-student-container {
        position: absolute;
        bottom: 0;
        left: 50%;
        width: min(690px, 66%);
        height: min(500px, 100%);
        overflow: hidden;
        transform: translateX(-50%);
      }

      .student-img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center bottom;
        filter: drop-shadow(0 12px 24px rgba(0, 0, 0, 0.16));
      }

      .hero-cards {
        display: contents;
      }

      .hero-feature {
        position: absolute;
        z-index: 1;
        display: flex;
        width: 240px;
        min-height: 74px;
        align-items: center;
        gap: 13px;
        border: 1px solid rgba(255, 255, 255, 0.78);
        border-radius: 13px;
        padding: 12px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        color: #18334b;
        text-align: left;
        box-shadow: 0 12px 30px rgba(0, 20, 42, 0.2);
        animation: float 5s ease-in-out infinite;
      }

      .hero-feature-icon {
        display: grid;
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        place-items: center;
        border-radius: 14px;
        background: #e8f4fc;
        color: #0b5b91;
        font-size: 1.15rem;
      }

      .hero-feature h3,
      .hero-feature p {
        display: block;
      }

      .hero-feature h3 {
        margin: 0 0 3px;
        color: #000000;
        font-size: 0.88rem;
        font-weight: 700;
      }

      [data-theme="dark"] .hero-feature h3 {
        color: #000000 !important;
      }

      .hero-feature p {
        margin: 0;
        color: #64748b;
        font-size: 0.73rem;
        line-height: 1.4;
      }

      .hero-feature-left-top {
        top: 94px;
        left: 5%;
        animation-delay: 0s;
      }

      .hero-feature-left-bottom {
        top: 270px;
        left: -2%;
        animation-delay: 1.2s;
      }

      .hero-feature-right-top {
        top: 76px;
        right: 5%;
        animation-delay: 0.6s;
      }

      .hero-feature-right-bottom {
        top: 225px;
        right: -2%;
        animation-delay: 1.8s;
      }

      @keyframes float {
        0%,
        100% {
          transform: translateY(0);
        }

        50% {
          transform: translateY(-12px);
        }
      }

      @media (min-width: 769px) and (max-width: 950px) {
        .hero-stage {
          display: flex;
          height: auto;
          flex-direction: column;
          align-items: center;
          gap: 20px;
          margin-top: 24px;
        }

        .hero-student-container {
          position: relative;
          bottom: auto;
          left: auto;
          width: min(390px, 72%);
          height: auto;
          aspect-ratio: 1509 / 1042;
          transform: none;
        }

        .hero-cards {
          display: grid;
          width: min(560px, 100%);
          grid-template-columns: repeat(2, minmax(0, 1fr));
          gap: 10px;
        }

        .hero-feature {
          position: static;
          width: auto;
          min-height: 82px;
          gap: 9px;
          padding: 11px;
        }

        .hero-feature-icon {
          width: 38px;
          height: 38px;
          flex-basis: 38px;
          border-radius: 11px;
          font-size: 1rem;
        }

        .hero-feature h3 {
          font-size: 0.82rem;
        }

        .hero-feature p {
          font-size: 0.7rem;
        }
      }

      .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
      }

      .bg-primary {
        background-color: var(--primary-color);
      }

      .bg-secondary {
        background-color: var(--secondary-color);
      }

      .text-accent {
        color: var(--accent-color);
      }

      .btn-primary {
        background-color: var(--primary-color);
        color: white;
        transition: all 0.3s ease;
      }

      .btn-primary:hover {
        background-color: var(--secondary-color);
      }

      .section-divider {
        width: 100px;
        height: 3px;
        background: var(--accent-color);
        margin: 1.5rem auto;
      }

      .contact-section {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        background: linear-gradient(135deg, #0b3d5d 0%, #062d49 58%, #06263e 100%);
        color: #ffffff;
      }

      .contact-section::before {
        position: absolute;
        z-index: -1;
        right: 0;
        bottom: 0;
        left: 0;
        height: 220px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='420' height='180' viewBox='0 0 420 180' fill='none' stroke='%2375b9d1' stroke-opacity='.3' stroke-width='1'%3E%3Cpath d='M0 166H420M18 165V110h60v55M12 110 48 84l36 26M38 165v-24h20v24M102 165v-42h72v42M96 123l42-26 42 26M126 165v-24h22v24M225 165V96h74v69m-84-69 47-31 47 31m-59 69v-34h23v34M330 165v-51h56v51m-62-51 34-23 34 23m-44 51v-20h16v20'/%3E%3Ccircle cx='94' cy='151' r='8'/%3E%3Ccircle cx='194' cy='152' r='7'/%3E%3Ccircle cx='407' cy='147' r='10'/%3E%3C/svg%3E");
        background-position: center bottom;
        background-repeat: repeat-x;
        background-size: 420px 180px;
        content: "";
        opacity: 0.65;
        pointer-events: none;
      }

      .contact-section > .container {
        position: relative;
        z-index: 1;
      }

      .contact-heading h2 {
        color: #ffffff !important;
      }

      .contact-heading p {
        color: #d3e2ec !important;
      }

      .contact-section .section-divider {
        background: #43d18b;
      }

      .whatsapp-float {
        position: fixed;
        right: 22px;
        bottom: 22px;
        z-index: 940;
        display: inline-flex;
        min-height: 46px;
        align-items: center;
        justify-content: center;
        gap: 9px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 999px;
        padding: 0 18px;
        background: #18a85b;
        color: #ffffff;
        font-size: 0.9rem;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
        transition:
          background-color 0.2s ease,
          transform 0.2s ease,
          box-shadow 0.2s ease;
      }

      .whatsapp-float:hover {
        transform: translateY(-3px);
        background: #128c4b;
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.3);
      }

      #backToTop.is-visible {
        bottom: 82px;
      }

      footer {
        background: var(--surface-color);
      }

      .theme-toggle {
        width: 42px;
        height: 42px;
        border-radius: 9999px;
        border: 1px solid var(--border-color);
        background: var(--surface-color);
        color: var(--text-color);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition:
          background-color 0.35s ease,
          color 0.35s ease,
          border-color 0.35s ease,
          transform 0.2s ease;
      }

      .theme-toggle:hover {
        transform: rotate(12deg);
        color: var(--primary-color);
      }

      .navbar-link {
        color: var(--text-color) !important;
      }

      #mobile-menu {
        background: var(--surface-color);
        border-top: 1px solid var(--border-color);
      }

      .pill-navbar {
        position: fixed;
        top: 16px;
        left: 50%;
        width: calc(100% - 48px);
        max-width: 1180px;
        transform: translateX(-50%);
        z-index: 1000;
        background: transparent !important;
        padding: 0;
        box-shadow: none !important;
      }

      .navbar-pill {
        width: 100%;
        min-height: 72px;
        margin: 0 auto;
        padding: 8px 10px 8px 12px;
        display: flex;
        align-items: center;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 999px;
        background: rgba(23, 23, 47, 0.58);
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.22);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
      }

      .navbar-brand {
        display: flex;
        align-items: center;
        min-width: 260px;
        color: #ffffff;
      }

      .navbar-brand-image {
        width: 50px;
        height: 50px;
        flex: 0 0 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        border-radius: 50%;
        background: #ffffff;
        overflow: hidden;
      }

      .navbar-brand-image img {
        width: 42px;
        height: 42px;
        margin: 0;
        object-fit: contain;
      }

      .navbar-brand h1,
      .navbar-brand p {
        color: #ffffff !important;
      }

      .navbar-brand h1 {
        font-size: 0.78rem;
        line-height: 1.15;
      }

      .navbar-brand p {
        margin-top: 3px;
        color: #cbd5e1 !important;
      }

      .desktop-menu {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: clamp(18px, 2.5vw, 36px);
      }

      .desktop-menu .navbar-link {
        color: #e8eaf6 !important;
        font-size: 0.875rem;
        font-weight: 600;
        transition:
          color 0.25s ease,
          transform 0.25s ease;
      }

      .desktop-menu .navbar-link:hover {
        color: #81c784 !important;
        transform: translateY(-1px);
      }

      .navbar-actions {
        display: flex;
        align-items: center;
        gap: 8px;
      }

      .navbar-contact {
        min-width: 138px;
        height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        background: #ffffff;
        color: #17172f !important;
        font-size: 0.82rem;
        font-weight: 700;
        transition:
          background-color 0.25s ease,
          transform 0.25s ease;
      }

      .navbar-contact:hover {
        background: #e8eaf6;
        transform: translateY(-1px);
      }

      .navbar-actions .theme-toggle {
        width: 44px;
        height: 44px;
        border: 1px solid rgba(255, 255, 255, 0.18);
        background: transparent;
        color: #ffffff;
      }

      [data-theme="dark"] .navbar-pill {
        border-color: rgba(255, 255, 255, 0.16);
        background: rgba(15, 23, 42, 0.72);
      }

      @media (max-width: 768px) {
        .pill-navbar {
          top: 10px;
          width: calc(100% - 24px);
          padding: 0;
          background: transparent !important;
        }

        .navbar-pill {
          min-height: 64px;
          padding: 7px 8px;
        }

        .navbar-brand {
          min-width: 0;
          flex: 1;
        }

        .navbar-brand-image {
          width: 44px;
          height: 44px;
          flex-basis: 44px;
          margin-right: 7px;
        }

        .navbar-brand-image img {
          width: 36px;
          height: 36px;
        }

        .navbar-brand h1 {
          max-width: 155px;
          font-size: 0.72rem;
        }

        .navbar-brand p {
          max-width: 155px;
          font-size: 0.58rem;
        }

        #mobile-menu {
          position: absolute;
          top: 72px;
          left: 0;
          width: 100%;
          margin: 0;
          border: 1px solid rgba(255, 255, 255, 0.14);
          border-radius: 18px;
          background: rgba(23, 23, 47, 0.82) !important;
          box-shadow: 0 12px 24px rgba(15, 23, 42, 0.28);
          backdrop-filter: blur(12px);
          -webkit-backdrop-filter: blur(12px);
        }

        .hero-slider {
          min-height: 0;
          padding: 126px 18px 34px;
        }

        .whatsapp-float {
          right: 16px;
          bottom: 16px;
          min-height: 44px;
          padding: 0 15px;
          font-size: 0.84rem;
        }

        #backToTop.is-visible {
          bottom: 72px;
        }

        .hero-slider::before {
          top: 20%;
          width: 125vw;
        }

        .hero-slider::after {
          top: 27%;
          width: 95vw;
        }

        .hero-copy h1 {
          font-size: clamp(2.25rem, 10vw, 3.4rem);
        }

        .hero-copy p {
          max-width: 540px;
          margin-top: 14px;
        }

        .hero-actions {
          gap: 10px;
          margin-top: 22px;
        }

        .hero-button {
          min-height: 46px;
          padding: 0 17px;
          font-size: 0.88rem;
        }

        .hero-stage {
          display: flex;
          height: auto;
          flex-direction: column;
          align-items: center;
          gap: 20px;
          margin-top: 24px;
        }

        .hero-student-container {
          position: relative;
          bottom: auto;
          left: auto;
          width: min(390px, 88%);
          height: auto;
          aspect-ratio: 1509 / 1042;
          transform: none;
        }

        .hero-cards {
          display: grid;
          width: min(560px, 100%);
          grid-template-columns: repeat(2, minmax(0, 1fr));
          gap: 10px;
        }

        .hero-feature {
          position: static;
          width: auto;
          min-height: 82px;
          gap: 9px;
          border-radius: 14px;
          padding: 11px;
        }

        .hero-feature-icon {
          width: 38px;
          height: 38px;
          flex-basis: 38px;
          border-radius: 11px;
          font-size: 1rem;
        }

        .hero-feature h3 {
          font-size: 0.82rem;
        }

        .hero-feature p {
          font-size: 0.7rem;
        }

        nav .container {
          padding-top: 0.65rem;
          padding-bottom: 0.65rem;
        }

        nav img {
          width: 42px;
          height: 42px;
          margin-right: 0.55rem;
        }

        nav h1 {
          max-width: 190px;
          font-size: 0.85rem;
          line-height: 1.2;
        }

        nav p {
          max-width: 190px;
          font-size: 0.65rem;
          line-height: 1.25;
        }

        .mobile-nav-actions {
          display: flex;
          align-items: center;
          gap: 0.5rem;
        }

        .mobile-nav-actions #menu-toggle {
          color: #ffffff;
        }

        .theme-toggle {
          width: 38px;
          height: 38px;
        }

        #mobile-menu a {
          color: #ffffff !important;
        }

        section {
          overflow: hidden;
        }
      }

      @media (max-width: 380px) {
        .hero-actions {
          flex-direction: column;
          align-items: stretch;
        }

        .hero-feature {
          align-items: flex-start;
          flex-direction: column;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .hero-feature {
          animation: none;
        }
      }
    </style>
  </head>

  <body>
    <div id="scroll-progress" class="scroll-progress" aria-hidden="true"></div>
    <!-- Navbar -->
    <nav class="pill-navbar">
      <div class="navbar-pill">
        <!-- Logo -->
        <div class="navbar-brand">
          <div class="navbar-brand-image">
            <img
              src="image/imglogo.png"
              alt="Logo SMKS HEPWETI CIAMIS"
              width="42"
              height="42"
            />
          </div>
          <div>
            <h1 class="font-bold">SMKS HEPWETI CIAMIS</h1>
            <p class="text-xs">Sekolah GRATIS dan BERKUALITAS</p>
          </div>
        </div>
        <!-- Desktop Menu -->
        <div class="desktop-menu hidden md:flex">
          <a href="#home" class="navbar-link hover:text-green-700 font-medium"
            >Beranda</a
          >
          <a
            href="#profile"
            class="navbar-link hover:text-green-700 font-medium"
            >Profil</a
          >
          <a
            href="#program"
            class="navbar-link hover:text-green-700 font-medium"
            >Program</a
          >
          <a
            href="#facility"
            class="navbar-link hover:text-green-700 font-medium"
            >Fasilitas</a
          >
          <a
            href="#guru-gallery"
            class="navbar-link hover:text-green-700 font-medium"
            >Guru</a
          >
          <a
            href="#contact"
            class="navbar-link hover:text-green-700 font-medium"
            >Kontak</a
          >
        </div>
        <div class="navbar-actions hidden md:flex">
          <button
            id="desktop-theme-toggle"
            class="theme-toggle"
            type="button"
            aria-label="Aktifkan dark mode"
            title="Ganti tema"
          >
            <i class="theme-icon fas fa-moon"></i>
          </button>
          <a href="hfc.html" class="navbar-contact">HFC Competition</a>
        </div>
        <!-- Mobile Actions -->
        <div class="mobile-nav-actions md:hidden">
          <button
            id="mobile-theme-toggle"
            class="theme-toggle"
            type="button"
            aria-label="Aktifkan dark mode"
            title="Ganti tema"
          >
            <i class="theme-icon fas fa-moon"></i>
          </button>
          <button
            id="menu-toggle"
            class="text-gray-800 focus:outline-none p-2"
            type="button"
            aria-label="Buka menu navigasi"
            aria-expanded="false"
            aria-controls="mobile-menu"
          >
            <i class="fas fa-bars text-xl"></i>
          </button>
        </div>
      </div>
      <!-- Mobile Menu -->
      <div id="mobile-menu" class="md:hidden hidden px-4 pb-4">
        <a
          href="#home"
          class="navbar-link block py-2 text-gray-800 hover:text-green-700 font-medium"
          >Beranda</a
        >
        <a
          href="#profile"
          class="navbar-link block py-2 text-gray-800 hover:text-green-700 font-medium"
          >Profil</a
        >
        <a
          href="#program"
          class="navbar-link block py-2 text-gray-800 hover:text-green-700 font-medium"
          >Program</a
        >
        <a
          href="#facility"
          class="navbar-link block py-2 text-gray-800 hover:text-green-700 font-medium"
          >Fasilitas</a
        >
        <a
          href="#guru-gallery"
          class="navbar-link block py-2 text-gray-800 hover:text-green-700 font-medium"
          >Guru</a
        >
        <a
          href="#contact"
          class="navbar-link block py-2 text-gray-800 hover:text-green-700 font-medium"
          >Kontak</a
        >
        <a
          href="hfc.html"
          class="navbar-link block py-2 text-gray-800 hover:text-green-700 font-medium"
          >HFC Competition</a
        >
      </div>
    </nav>
    <!-- JavaScript Toggle Menu Mobile -->
    <script>
      const menuToggle = document.getElementById("menu-toggle");
      const mobileMenu = document.getElementById("mobile-menu");

      menuToggle.addEventListener("click", function () {
        mobileMenu.classList.toggle("hidden");
        const isOpen = !mobileMenu.classList.contains("hidden");
        menuToggle.setAttribute("aria-expanded", String(isOpen));
        menuToggle.setAttribute(
          "aria-label",
          isOpen ? "Tutup menu navigasi" : "Buka menu navigasi",
        );
        menuToggle.innerHTML = isOpen
          ? '<i class="fas fa-times text-xl"></i>'
          : '<i class="fas fa-bars text-xl"></i>';
      });

      mobileMenu.querySelectorAll("a").forEach((link) => {
        link.addEventListener("click", () => {
          mobileMenu.classList.add("hidden");
          menuToggle.setAttribute("aria-expanded", "false");
          menuToggle.setAttribute("aria-label", "Buka menu navigasi");
          menuToggle.innerHTML = '<i class="fas fa-bars text-xl"></i>';
        });
      });

      function updateThemeControls(theme) {
        document.querySelectorAll(".theme-icon").forEach((icon) => {
          icon.className =
            theme === "dark" ? "theme-icon fas fa-sun" : "theme-icon fas fa-moon";
        });

        document.querySelectorAll(".theme-toggle").forEach((button) => {
          button.setAttribute(
            "aria-label",
            theme === "dark"
              ? "Aktifkan light mode"
              : "Aktifkan dark mode",
          );
        });
      }

      function toggleTheme() {
        const currentTheme =
          document.documentElement.dataset.theme === "dark"
            ? "dark"
            : "light";
        const nextTheme = currentTheme === "dark" ? "light" : "dark";
        document.documentElement.dataset.theme = nextTheme;
        localStorage.setItem("theme", nextTheme);
        updateThemeControls(nextTheme);
      }

      document
        .getElementById("desktop-theme-toggle")
        .addEventListener("click", toggleTheme);
      document
        .getElementById("mobile-theme-toggle")
        .addEventListener("click", toggleTheme);

      updateThemeControls(
        document.documentElement.dataset.theme === "dark" ? "dark" : "light",
      );
    </script>

    <!-- Hero -->
    <section id="beranda" class="hero-slider" aria-labelledby="hero-title">
      <span id="home" class="hero-anchor" aria-hidden="true"></span>
      <div class="hero-inner">
        <div class="hero-copy">
          <span class="hero-eyebrow">SMKS HEPWETI CIAMIS</span>
          <h1 id="hero-title">
            Sekolah <span class="highlight-green">GRATIS</span> dan
            <span class="highlight-white">BERKUALITAS</span>
          </h1>
          <p>
            Sekolah Menengah Kejuruan Berbasis Teknologi Informasi dan
            Komunikasi<br />
            yang Unggul dan Berkarakter
          </p>
          <div class="hero-actions">
            <a href="#daftar" class="hero-button hero-button-primary">
              Daftar Sekarang
              <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
            <a href="#program" class="hero-button hero-button-secondary">
              Lihat Program
            </a>
          </div>
          <div class="hero-proof">
            <span class="hero-rating" aria-label="5 bintang">★★★★★</span>
            <span>4.9 Ulasan Google • Akreditasi Unggul • Sekolah Gratis</span>
          </div>
        </div>

        <div class="hero-stage">
          <div class="hero-student-container">
            <img
              src="image/siswa.png"
              alt="Dua siswa SMKS HEPWETI CIAMIS menggunakan laptop"
              class="student-img"
            />
          </div>
          <div class="hero-cards">
            <article class="hero-feature hero-feature-left-top">
              <span class="hero-feature-icon" aria-hidden="true">
                <i class="fas fa-school"></i>
              </span>
              <div>
                <h3>Sekolah Gratis</h3>
                <p>Bebas Biaya Pendidikan</p>
              </div>
            </article>
            <article class="hero-feature hero-feature-left-bottom">
              <span class="hero-feature-icon" aria-hidden="true">
                <i class="fas fa-laptop-code"></i>
              </span>
              <div>
                <h3>Fasilitas Lengkap</h3>
                <p>Lab Komputer &amp; Praktik Modern</p>
              </div>
            </article>
            <article class="hero-feature hero-feature-right-top">
              <span class="hero-feature-icon" aria-hidden="true">
                <i class="fas fa-user-tie"></i>
              </span>
              <div>
                <h3>Guru Profesional</h3>
                <p>Pengajar Berpengalaman &amp; Ahli</p>
              </div>
            </article>
            <article class="hero-feature hero-feature-right-bottom">
              <span class="hero-feature-icon" aria-hidden="true">
                <i class="fas fa-briefcase"></i>
              </span>
              <div>
                <h3>Siap Kerja</h3>
                <p>Program Keahlian Unggulan</p>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- Profile Section -->
    <section id="profile" class="py-16 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="text-center mb-12" data-aos="fade-up">
          <h2 class="text-3xl md:text-4xl font-bold text-gray-800">
            Profil Sekolah
          </h2>
          <div
            class="section-divider mx-auto my-4 w-24 h-1 bg-blue-600 rounded-full"
          ></div>
          <p class="text-gray-600 max-w-3xl mx-auto">
            SMKS HEPWETI CIAMIS adalah sekolah menengah kejuruan dengan
            penekanan pada penguasaan teknologi informasi dan komunikasi.
          </p>
        </div>

        <div class="flex flex-col md:flex-row gap-8 items-center">
          <!-- gambar lama
          <div class="md:w-1/2" data-aos="fade-right">
            <div class="relative group perspective">
              <div
                class="relative w-full h-full transition-transform duration-700 transform-style-preserve-3d"
              >
                <div class="absolute inset-0 backface-hidden">
                  <img
                    src="image/tentang.webp"
                    alt="Visi Misi SMKS HEPWETI CIAMIS - Sekolah dengan gedung modern dan taman hijau"
                    class="w-full rounded-lg shadow-lg"
                  />
                </div>
                <div
                  class="absolute inset-0 backface-hidden rotate-y-180 flex items-center justify-center bg-green-600 rounded-lg shadow-lg"
                >
                  <img
                    src="image/logo.png"
                    alt="Logo SMKS HEPWETI CIAMIS"
                    class="w-32 h-32 object-contain mb-4"
                  />
                  <p class="text-white text-xl font-semibold text-center mt-2">
                    SMKS HEPWETI CIAMIS
                  </p>
                </div>
              </div>
            </div>
            <style>
              .perspective {
                perspective: 1000px;
              }

              .transform-style-preserve-3d {
                transform-style: preserve-3d;
              }

              .backface-hidden {
                backface-visibility: hidden;
              }

              .rotate-y-180 {
                transform: rotateY(180deg);
              }

              /* ✅ Fix: hover ke elemen yang benar */
              .group:hover .transform-style-preserve-3d {
                transform: rotateY(180deg);
              }
            </style>
          </div>-->

          <div
            class="w-full mb-8 md:w-1/2 md:mb-0 md:pr-8 flex justify-center"
            data-aos="fade-right"
          >
            <div
              class="relative w-full h-[300px] sm:h-[350px] md:h-[400px] [perspective:1000px]"
            >
              <div
                class="w-full h-full transition-transform duration-700 transform-style-preserve-3d hover:rotate-y-180"
              >
                <div class="absolute w-full h-full backface-hidden">
                  <img
                    src="image/tentang.webp"
                    alt="alt2"
                    class="rounded-xl shadow-xl w-full h-full object-cover"
                  />
                </div>
                <div
                  class="absolute w-full h-full rotate-y-180 backface-hidden rounded-xl shadow-xl overflow-hidden"
                >
                  <img
                    src="image/tentang.webp"
                    alt="alt"
                    class="w-full h-full object-cover"
                  />
                  <div
                    class="absolute inset-0 bg-black/50 flex items-center justify-center px-4"
                  >
                    <p
                      class="text-white font-semibold text-xl text-center drop-shadow-lg leading-relaxed"
                    >
                      SMKS HEPWETI CIAMIS<br />dengan kurikulum modern dan
                      religius!
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <style>
              /* efek flip gambar */
              .transform-style-preserve-3d {
                transform-style: preserve-3d;
              }
              .backface-hidden {
                backface-visibility: hidden;
              }
              .rotate-y-180 {
                transform: rotateY(180deg);
              }
              .hover\:rotate-y-180:hover {
                transform: rotateY(180deg);
              }
            </style>
          </div>

          <div class="md:w-1/2" data-aos="fade-left">
            <h3 class="text-2xl font-bold text-gray-800 mb-4">Visi</h3>
            <p class="text-gray-700 mb-6">
              Menjadikan SMK HEPWETI Ciamis sebagai pusat pencetak wirausahawan muda yang kreatif, inovatif, dan berkarakter Teknopreneur di tahun 2030.
            </p>

            <h3 class="text-2xl font-bold text-gray-800 mb-4">Misi</h3>
            <ul class="text-gray-700 space-y-3">
              <li
                class="flex items-start"
                data-aos="fade-up"
                data-aos-delay="100"
              >
                <i class="fas fa-check-circle text-green-600 mt-1 mr-2"></i>
                <span>Mengembangkan pembelajaran project based learning yang berbasis produk nyata dan kebutuhan pasar</span>
              </li>
              <li
                class="flex items-start"
                data-aos="fade-up"
                data-aos-delay="200"
              >
                <i class="fas fa-check-circle text-green-600 mt-1 mr-2"></i>
                <span>Mewujudkan SMK HEPWETI Ciamis sebagai teaching industry yang produknya dijual dan menguntungkan</span>
              </li>
              <li
                class="flex items-start"
                data-aos="fade-up"
                data-aos-delay="300"
              >
                <i class="fas fa-check-circle text-green-600 mt-1 mr-2"></i>
                <span>Menanamkan nilai mandiri, kreatif, dan pantang menyerah melalui program kewirausahaan</span>
              </li>
              <li
                class="flex items-start"
                data-aos="fade-up"
                data-aos-delay="400"
              >
                <i class="fas fa-check-circle text-green-600 mt-1 mr-2"></i>
                <span>Menerapkan digital marketing untuk memasarkan produk siswa ke pasar lokal dan nasional</span>
              </li>
              <li
                class="flex items-start"
                data-aos="fade-up"
                data-aos-delay="500"
              >
                <i class="fas fa-check-circle text-green-600 mt-1 mr-2"></i>
                <span>Membentuk lulusan yang beriman, beretika, dan cinta produk Indonesia</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- Program Section -->
    <section id="program" class="py-16 bg-white">
      <div class="container mx-auto px-4">
        <div class="text-center mb-12" data-aos="fade-up" data-aos-delay="100">
          <h2 class="text-3xl md:text-4xl font-bold text-gray-800">
            Program Unggulan
          </h2>
          <div
            class="section-divider mx-auto my-4 w-24 h-1 bg-blue-600 rounded-full"
          ></div>
          <p class="text-gray-600 max-w-3xl mx-auto">
            Berbagai program unggulan yang kami tawarkan untuk pengembangan
            potensi siswa
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <!-- Program 1 -->
          <div
            class="bg-white rounded-lg shadow-md overflow-hidden transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl hover:border hover:border-green-600"
            data-aos="zoom-in"
            data-aos-delay="100"
          >
            <div class="h-48 overflow-hidden">
              <img
                src="image/program.webp"
                alt="Program pembelajaran di SMKS HEPWETI CIAMIS dengan siswa sedang belajar bersama"
                class="w-full h-full object-cover transition-transform duration-500 hover:scale-110"
              />
            </div>
            <div class="p-6">
              <h3 class="text-xl font-bold text-gray-800 mb-2">
                Tahfizh Quran
              </h3>
              <p class="text-gray-600 mb-4">
                Program penghafalan Al-Quran dengan target minimal 3 juz selama
                3 tahun belajar.
              </p>
              <a
                href="#"
                class="text-green-600 font-medium flex items-center group mt-auto"
              >
                Selengkapnya
                <i
                  class="fas fa-arrow-right ml-2 transition-transform duration-300 group-hover:translate-x-1"
                ></i>
              </a>
            </div>
          </div>

          <!-- Program 2 -->
          <div
            class="bg-white rounded-lg shadow-md overflow-hidden transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl hover:border hover:border-green-600"
            data-aos="fade-up"
            data-aos-delay="100"
          >
            <div class="h-48 overflow-hidden">
              <img
                src="image/program2.png"
                alt="Laboratorium komputer SMKS HEPWETI CIAMIS dengan peralatan modern untuk pembelajaran coding"
                class="w-full h-full object-cover transition-transform duration-500 hover:scale-110"
              />
            </div>
            <div class="p-6">
              <h3 class="text-xl font-bold text-gray-800 mb-2">
                Teknologi Informasi
              </h3>
              <p class="text-gray-600 mb-4">
                Pembelajaran pemrograman, jaringan komputer, dan pengembangan
                aplikasi website.
              </p>
              <a href="#" class="text-green-600 font-medium flex items-center">
                Selengkapnya <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </div>
          </div>

          <!-- Program 3 -->
          <div
            class="bg-white rounded-lg shadow-md overflow-hidden transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl hover:border hover:border-green-600"
            data-aos="fade-up"
            data-aos-delay="100"
          >
            <div class="h-48 overflow-hidden">
              <img
                src="image/program3.jpg"
                alt="Kegiatan robotic club SMKS HEPWETI CIAMIS dengan siswa sedang merancang robot"
                class="w-full h-full object-cover transition-transform duration-500 hover:scale-110"
              />
            </div>
            <div class="p-6">
              <h3 class="text-xl font-bold text-gray-800 mb-2">
                Robotika & IoT
              </h3>
              <p class="text-gray-600 mb-4">
                Pengembangan kompetensi dalam bidang robotika dan Internet of
                Things melalui berbagai proyek.
              </p>
              <a href="#" class="text-green-600 font-medium flex items-center">
                Selengkapnya <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Facility Section -->
    <section id="facility" class="py-16 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="text-center mb-12" data-aos="fade-up">
          <h2 class="text-3xl md:text-4xl font-bold text-gray-800">
            Fasilitas Sekolah
          </h2>
          <div
            class="section-divider mx-auto my-4 w-24 h-1 bg-blue-600 rounded-full"
          ></div>
          <p class="text-gray-600 max-w-3xl mx-auto">
            Fasilitas modern dan lengkap untuk mendukung proses pembelajaran
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <!-- Fasilitas 1 -->
          <div
            class="bg-white rounded-lg p-6 shadow-md flex items-start transition-transform transform hover:-translate-y-2 hover:shadow-xl hover:shadow-green-100 hover:border hover:border-green-500/30 duration-300 ease-out"
            data-aos="zoom-in-up"
          >
            <div
              class="text-green-600 text-3xl mr-4 transition-transform duration-300 group-hover:scale-105"
            >
              <i class="fas fa-laptop"></i>
            </div>
            <div>
              <h3 class="text-xl font-bold text-gray-800 mb-2">
                Laboratorium Komputer
              </h3>
              <p class="text-gray-600">
                Ruangan ber-AC dengan perangkat komputer terbaru dan koneksi
                internet cepat.
              </p>
            </div>
          </div>

          <!-- Fasilitas 2 -->
          <div
            class="bg-white rounded-lg p-6 shadow-md flex items-start transition-transform transform hover:-translate-y-2 hover:shadow-xl hover:shadow-green-100 hover:border hover:border-green-500/30 duration-300 ease-out"
            data-aos="zoom-in-up"
          >
            <div
              class="text-green-600 text-3xl mr-4 transition-transform duration-300 group-hover:scale-105"
            >
              <i class="fas fa-mosque"></i>
            </div>
            <div>
              <h3 class="text-xl font-bold text-gray-800 mb-2">Musholla</h3>
              <p class="text-gray-600">
                Tempat ibadah yang nyaman dengan fasilitas wudhu yang memadai.
              </p>
            </div>
          </div>

          <!-- Fasilitas 3 -->
          <div
            class="bg-white rounded-lg p-6 shadow-md flex items-start transition-transform transform hover:-translate-y-2 hover:shadow-xl hover:shadow-green-100 hover:border hover:border-green-500/30 duration-300 ease-out"
            data-aos="zoom-in-up"
          >
            <div
              class="text-green-600 text-3xl mr-4 transition-transform duration-300 group-hover:scale-105"
            >
              <i class="fas fa-book"></i>
            </div>
            <div>
              <h3 class="text-xl font-bold text-gray-800 mb-2">Perpustakaan</h3>
              <p class="text-gray-600">
                Koleksi buku lengkap dengan ruang baca yang nyaman dan sistem
                digital.
              </p>
            </div>
          </div>

          <!-- Fasilitas 4 -->
          <div
            class="bg-white rounded-lg p-6 shadow-md flex items-start transition-transform transform hover:-translate-y-2 hover:shadow-xl hover:shadow-green-100 hover:border hover:border-green-500/30 duration-300 ease-out"
            data-aos="zoom-in-up"
          >
            <div
              class="text-green-600 text-3xl mr-4 transition-transform duration-300 group-hover:scale-105"
            >
              <i class="fas fa-flask"></i>
            </div>
            <div>
              <h3 class="text-xl font-bold text-gray-800 mb-2">
                Laboratorium Sains
              </h3>
              <p class="text-gray-600">
                Peralatan praktikum lengkap untuk mata pelajaran fisika, kimia,
                dan biologi.
              </p>
            </div>
          </div>

          <!-- Fasilitas 5 -->
          <div
            class="bg-white rounded-lg p-6 shadow-md flex items-start transition-transform transform hover:-translate-y-2 hover:shadow-xl hover:shadow-green-100 hover:border hover:border-green-500/30 duration-300 ease-out"
            data-aos="zoom-in-up"
          >
            <div
              class="text-green-600 text-3xl mr-4 transition-transform duration-300 group-hover:scale-105"
            >
              <i class="fas fa-basketball-ball"></i>
            </div>
            <div>
              <h3 class="text-xl font-bold text-gray-800 mb-2">
                Lapangan Olahraga
              </h3>
              <p class="text-gray-600">
                Lapangan basket, futsal, dan voli dengan standar kompetisi.
              </p>
            </div>
          </div>

          <!-- Fasilitas 6 -->
          <div
            class="bg-white rounded-lg p-6 shadow-md flex items-start transition-transform transform hover:-translate-y-2 hover:shadow-xl hover:shadow-green-100 hover:border hover:border-green-500/30 duration-300 ease-out"
            data-aos="zoom-in-up"
          >
            <div
              class="text-green-600 text-3xl mr-4 transition-transform duration-300 group-hover:scale-105"
            >
              <i class="fas fa-wifi"></i>
            </div>
            <div>
              <h3 class="text-xl font-bold text-gray-800 mb-2">WiFi Area Free</h3>
              <p class="text-gray-600">
                Akses internet nirkabel kecepatan tinggi di seluruh area
                sekolah.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Galeri Section -->
    <section class="py-16 bg-white">
      <div class="container mx-auto px-4">
        <div class="text-center mb-12">
          <h2 class="text-3xl md:text-4xl font-bold text-gray-800">
            Galeri Kegiatan
          </h2>
          <div class="section-divider"></div>
          <p class="text-gray-600 max-w-3xl mx-auto">
            Momen-momen berharga di SMKS HEPWETI CIAMIS
          </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
          <div class="overflow-hidden rounded-lg">
            <img
              src="image/galeri1.jpg"
              alt="Kegiatan outbound siswa SMKS HEPWETI CIAMIS di alam terbuka dengan aktivitas team building"
              class="w-full h-48 object-cover hover:scale-110 transition duration-300"
            />
          </div>

          <div class="overflow-hidden rounded-lg">
            <img
              src="image/galeri2.jpg"
              alt="Siswa SMKS HEPWETI CIAMIS sedang presentasi proyek teknologi di depan kelas"
              class="w-full h-48 object-cover hover:scale-110 transition duration-300"
            />
          </div>
          <div class="overflow-hidden rounded-lg">
            <img
              src="image/galeri3.jpeg"
              alt="Kegiatan shalat berjamaah di musholla sekolah dengan siswa berbaris rapi"
              class="w-full h-48 object-cover hover:scale-110 transition duration-300"
            />
          </div>
          <div class="overflow-hidden rounded-lg">
            <img
              src="image/galeri4.jpg"
              alt="Kompetisi robotika antar sekolah dengan siswa SMKS HEPWETI CIAMIS sedang menguji robot"
              class="w-full h-48 object-cover hover:scale-110 transition duration-300"
            />
          </div>
          <div class="overflow-hidden rounded-lg">
            <img
              src="image/galeri5.webp"
              alt="Kegiatan belajar di laboratorium komputer dengan siswa fokus pada layar monitor"
              class="w-full h-48 object-cover hover:scale-110 transition duration-300"
            />
          </div>
          <div class="overflow-hidden rounded-lg">
            <img
              src="image/galeri6.jpg"
              alt="Upacara bendera di lapangan sekolah dengan seluruh siswa mengenakan seragam"
              class="w-full h-48 object-cover hover:scale-110 transition duration-300"
            />
          </div>
          <div class="overflow-hidden rounded-lg">
            <img
              src="image/galeri7.jpg"
              alt="Siswa SMKS HEPWETI CIAMIS menerima penghargaan di sebuah kompetisi teknologi"
              class="w-full h-48 object-cover hover:scale-110 transition duration-300"
            />
          </div>
        </div>

        <div class="text-center mt-8">
          <a
            href="#"
            class="btn-primary px-6 py-3 rounded-full font-medium inline-block"
            >Lihat Galeri Lainnya</a
          >
        </div>
      </div>
    </section>

    <!-- Duplikat Galeri Section -->
    <section id="guru-gallery" class="py-16 bg-white">
      <div class="container mx-auto px-4">
        <div class="text-center mb-12">
          <h2 class="text-3xl md:text-4xl font-bold text-gray-800">
            FOTO GURU HEBAT
          </h2>
          <div class="section-divider"></div>
          <p class="text-gray-600 max-w-3xl mx-auto">
            Siap belajar bersama guru-guru muda dan profesional
          </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
          <div class="overflow-hidden rounded-lg">
            <img
              src="image/dul.jpeg"
              alt="Guru muda SMKS HEPWETI CIAMIS"
              class="w-full aspect-[3/4] object-cover hover:scale-110 transition duration-300"
            />
          </div>

          <div class="overflow-hidden rounded-lg">
            <img
              src="image/dul.jpeg"
              alt="Siswa SMKS HEPWETI CIAMIS sedang presentasi proyek teknologi di depan kelas"
              class="w-full h-48 object-cover hover:scale-110 transition duration-300"
            />
          </div>
          <div class="overflow-hidden rounded-lg">
            <img
              src="image/dul.jpeg"
              alt="Kegiatan shalat berjamaah di musholla sekolah dengan siswa berbaris rapi"
              class="w-full h-48 object-cover hover:scale-110 transition duration-300"
            />
          </div>
          <div class="overflow-hidden rounded-lg">
            <img
              src="image/dul.jpeg"
              alt="Kompetisi robotika antar sekolah dengan siswa SMKS HEPWETI CIAMIS sedang menguji robot"
              class="w-full h-48 object-cover hover:scale-110 transition duration-300"
            />
          </div>
          <div class="overflow-hidden rounded-lg">
            <img
              src="image/dul.jpeg"
              alt="Kegiatan belajar di laboratorium komputer dengan siswa fokus pada layar monitor"
              class="w-full h-48 object-cover hover:scale-110 transition duration-300"
            />
          </div>
          <div class="overflow-hidden rounded-lg">
            <img
              src="image/dul.jpeg"
              alt="Upacara bendera di lapangan sekolah dengan seluruh siswa mengenakan seragam"
              class="w-full h-48 object-cover hover:scale-110 transition duration-300"
            />
          </div>
          <div class="overflow-hidden rounded-lg">
            <img
              src="image/dul.jpeg"
              alt="Siswa SMKS HEPWETI CIAMIS menerima penghargaan di sebuah kompetisi teknologi"
              class="w-full h-48 object-cover hover:scale-110 transition duration-300"
            />
          </div>
        </div>

        <div class="text-center mt-8">
          <a
            href="#"
            class="btn-primary px-6 py-3 rounded-full font-medium inline-block"
            >Lihat Galeri Lainnya</a
          >
        </div>
      </div>
    </section>

    <!-- Kontak & Peta Section -->
    <section id="contact" class="contact-section py-16">
      <div class="container mx-auto px-4">
        <div class="contact-heading text-center mb-12">
          <h2 class="text-3xl md:text-4xl font-bold text-gray-800">
            Hubungi Kami
          </h2>
          <div class="section-divider"></div>
          <p class="text-gray-600 max-w-3xl mx-auto">
            Kami siap menjawab pertanyaan Anda tentang SMKS HEPWETI CIAMIS
          </p>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
          <!-- Form Kontak -->
          <div id="daftar" class="lg:w-1/2">
            <div class="bg-white p-8 rounded-lg shadow-md">
              <h3 class="text-2xl font-bold text-gray-800 mb-6">Kirim Pesan</h3>
              <form id="contact-form" novalidate>
                <div class="mb-4">
                  <label for="name" class="block text-gray-700 mb-2"
                    >Nama Lengkap</label
                  >
                  <input
                    type="text"
                    id="name"
                    name="name"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600"
                  />
                </div>
                <div class="mb-4">
                  <label for="email" class="block text-gray-700 mb-2"
                    >Email</label
                  >
                  <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600"
                  />
                </div>
                <div class="mb-4">
                  <label for="phone" class="block text-gray-700 mb-2"
                    >Nomor Telepon</label
                  >
                  <input
                    type="tel"
                    id="phone"
                    name="phone"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600"
                  />
                </div>
                <div class="mb-4">
                  <label for="message" class="block text-gray-700 mb-2"
                    >Pesan</label
                  >
                  <textarea
                    id="message"
                    name="message"
                    rows="4"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600"
                  ></textarea>
                </div>
                <button
                  type="submit"
                  class="btn-primary px-6 py-3 rounded-full font-medium w-full"
                >
                  Kirim Pesan
                </button>
              </form>
            </div>
          </div>

          <!-- Info Kontak & Peta -->
          <div class="lg:w-1/2 space-y-6">
            <div class="bg-white p-8 rounded-lg shadow-md">
              <h3 class="text-2xl font-bold text-gray-800 mb-6">
                Informasi Kontak
              </h3>
              <div class="space-y-4">
                <div class="flex items-start">
                  <div class="text-green-600 text-xl mr-4 mt-1">
                    <i class="fas fa-map-marker-alt"></i>
                  </div>
                  <div>
                    <h4 class="font-bold text-gray-800">Alamat</h4>
                    <p class="text-gray-600">
                      Jl. Siliwangi No. 258, Maleber, Kec. Ciamis, Kabupaten
                      Ciamis, Jawa Barat 46214
                    </p>
                  </div>
                </div>
                <div class="flex items-start">
                  <div class="text-green-600 text-xl mr-4 mt-1">
                    <i class="fas fa-phone-alt"></i>
                  </div>
                  <div>
                    <h4 class="font-bold text-gray-800">Telepon</h4>
                    <p class="text-gray-600">+62 895-4161-32293</p>
                  </div>
                </div>
                <div class="flex items-start">
                  <div class="text-green-600 text-xl mr-4 mt-1">
                    <i class="fas fa-envelope"></i>
                  </div>
                  <div>
                    <h4 class="font-bold text-gray-800">Email</h4>
                    <p class="text-gray-600">Hepweti@gmail.com</p>
                  </div>
                </div>
                <div class="flex items-start">
                  <div class="text-green-600 text-xl mr-4 mt-1">
                    <i class="fas fa-clock"></i>
                  </div>
                  <div>
                    <h4 class="font-bold text-gray-800">Jam Operasional</h4>
                    <p class="text-gray-600">Senin-Jumat: 07.30 - 16.00 WIB</p>
                    <p class="text-gray-600">Sabtu: 08.00 - 12.00 WIB</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Peta Sekolah -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
              <div style="min-height: 280px; width: 100%; overflow: hidden">
                <iframe
                  src="https://maps.google.com/maps?q=Jl.+Siliwangi+No.+258,+Maleber,+Kec.+Ciamis,+Kabupaten+Ciamis,+Jawa+Barat+46214&t=&z=16&ie=UTF8&iwloc=&output=embed"
                  width="100%"
                  height="280"
                  style="border: 0; border-radius: 12px; display: block"
                  allowfullscreen=""
                  loading="lazy"
                  title="Peta Lokasi SMKS HEPWETI CIAMIS"
                  aria-label="Peta digital yang menampilkan lokasi SMKS HEPWETI CIAMIS di Jl. Siliwangi No. 258, Maleber, Ciamis"
                ></iframe>
              </div>
              <div class="px-4 py-3 text-right">
                <a
                  href="https://www.google.com/maps/search/?api=1&amp;query=SMKS+Hepweti+Ciamis+Jl.+Siliwangi+No.+258+Maleber+Ciamis"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="text-sm font-semibold text-green-700 hover:text-green-800 hover:underline"
                >
                  Buka di Google Maps
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
      <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <!-- Tentang Sekolah -->
          <div>
            <h3 class="text-xl font-bold mb-4">Tentang Kami</h3>
            <p class="text-gray-400 mb-4">
              SMKS HEPWETI CIAMIS adalah sekolah kejuruan yang berfokus pada
              pengembangan kompetensi teknologi dan keterampilan vokasi.
            </p>
            <div class="flex space-x-4">
              <a href="#" class="text-gray-400 hover:text-green-500 text-xl">
                <i class="fab fa-facebook-f"></i>
              </a>
              <a href="#" class="text-gray-400 hover:text-green-500 text-xl">
                <i class="fab fa-twitter"></i>
              </a>
              <a href="#" class="text-gray-400 hover:text-green-500 text-xl">
                <i class="fab fa-instagram"></i>
              </a>
              <a href="#" class="text-gray-400 hover:text-green-500 text-xl">
                <i class="fab fa-youtube"></i>
              </a>
            </div>
          </div>

          <!-- Link Cepat -->
          <div>
            <h3 class="text-xl font-bold mb-4">Link Cepat</h3>
            <ul class="space-y-2">
              <li>
                <a href="#" class="text-gray-400 hover:text-green-500"
                  >Pendaftaran Online</a
                >
              </li>
              <li>
                <a href="#" class="text-gray-400 hover:text-green-500"
                  >Jadwal Pembelajaran</a
                >
              </li>
              <li>
                <a href="#" class="text-gray-400 hover:text-green-500"
                  >Kalender Akademik</a
                >
              </li>
              <li>
                <a href="#" class="text-gray-400 hover:text-green-500"
                  >E-Learning</a
                >
              </li>
              <li>
                <a href="#" class="text-gray-400 hover:text-green-500">Karir</a>
              </li>
              <li>
                <a
                  href="hfc.html"
                  class="text-gray-400 hover:text-green-500"
                  >HFC Hepweti Futsal Competition</a
                >
              </li>
            </ul>
          </div>

          <!-- Berita Terbaru -->
          <div>
            <h3 class="text-xl font-bold mb-4">Berita Terbaru</h3>
            <div class="space-y-4">
              <div>
                <a href="#" class="text-green-500 hover:underline">
                  Siswa SMKS HEPWETI CIAMIS Juara Kompetisi Robotika Nasional
                </a>
                <p class="text-gray-500 text-sm">15 Mei 2023</p>
              </div>
              <div>
                <a href="#" class="text-green-500 hover:underline">
                  Peluncuran Program Baru: Kelas Intensif Coding
                </a>
                <p class="text-gray-500 text-sm">2 April 2023</p>
              </div>
              <div>
                <a href="#" class="text-green-500 hover:underline">
                  Kegiatan Muharram 1445 H bersama Seluruh Civitas Sekolah
                </a>
                <p class="text-gray-500 text-sm">20 Juli 2023</p>
              </div>
            </div>
          </div>
        </div>

        <div
          class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-400"
        >
          <p>&copy; 2025 SMKS HEPWETI CIAMIS. All Rights Reserved.</p>
        </div>
      </div>
    </footer>

    
<!-- Floating WhatsApp Button -->
<a href="https://wa.me/6283827400022?text=Halo%20SMK%20Hepweti%20Ciamis,%20saya%20ingin%20bertanya%20tentang%20sekolah."
   class="whatsapp-float"
   target="_blank"
   rel="noopener noreferrer">

    <svg viewBox="0 0 32 32" width="20" height="20" fill="currentColor">
        <path d="M16.04 2.67A13.26 13.26 0 0 0 4.65 22.74L2.8 29.33l6.74-1.77a13.27 13.27 0 1 0 6.5-24.89Zm0 24.13a10.9 10.9 0 0 1-5.55-1.52l-.4-.24-4 1.05 1.07-3.9-.26-.42a10.91 10.91 0 1 1 9.14 5.03Zm5.99-8.17c-.33-.17-1.96-.97-2.27-1.08-.3-.11-.52-.17-.74.17-.22.33-.85 1.08-1.04 1.3-.19.22-.39.25-.72.08-.33-.17-1.4-.52-2.67-1.65-.99-.88-1.66-1.97-1.85-2.3-.19-.33-.02-.52.15-.69.15-.15.33-.39.5-.58.17-.19.22-.33.33-.55.11-.22.05-.42-.03-.58-.08-.17-.74-1.8-1.02-2.46-.27-.65-.54-.56-.74-.57h-.63c-.22 0-.58.08-.88.42-.3.33-1.16 1.13-1.16 2.76s1.19 3.2 1.35 3.42c.17.22 2.33 3.56 5.65 4.99.79.34 1.4.55 1.88.7.79.25 1.51.21 2.08.13.63-.09 1.96-.8 2.24-1.57.28-.77.28-1.43.19-1.57-.08-.14-.3-.22-.63-.39Z"/>
    </svg>

    <span>Tanya via WhatsApp</span>
</a>

<style>
.whatsapp-float {
    position: fixed;
    bottom: 25px;
    right: 25px;
    z-index: 99999;

    display: flex;
    align-items: center;
    gap: 9px;

    padding: 11px 19px;
    background: #16a765;
    color: #ffffff;

    font-family: Arial, sans-serif;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;

    border-radius: 50px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.20);

    transition: all 0.3s ease;
}

.whatsapp-float:hover {
    background: #128c55;
    transform: translateY(-4px);
    box-shadow: 0 7px 18px rgba(0,0,0,0.25);
}

.whatsapp-float svg {
    flex-shrink: 0;
}

@media (max-width: 600px) {
    .whatsapp-float {
        bottom: 18px;
        right: 15px;
        padding: 10px 16px;
        font-size: 13px;
    }
}
</style>

    <!-- Back to Top Button -->
    <button
      id="backToTop"
      type="button"
      aria-label="Kembali ke atas"
      class="fixed bottom-8 right-8 bg-green-600 text-white p-3 rounded-full shadow-lg"
    >
      <i class="fas fa-arrow-up"></i>
    </button>
    <div id="toast" class="toast" role="status" aria-live="polite"></div>

    <!-- JavaScript -->
    <script>
      // Scroll progress and back-to-top visibility
      const backToTopBtn = document.getElementById("backToTop");
      const scrollProgress = document.getElementById("scroll-progress");
      let scrollFrame = null;

      function updateScrollUI() {
        if (scrollFrame !== null) return;

        scrollFrame = window.requestAnimationFrame(() => {
          const scrollableHeight =
            document.documentElement.scrollHeight - window.innerHeight;
          const progress =
            scrollableHeight > 0
              ? Math.min(window.scrollY / scrollableHeight, 1)
              : 0;
          scrollProgress.style.transform = `scaleX(${progress})`;
          backToTopBtn.classList.toggle("is-visible", window.scrollY > 300);
          scrollFrame = null;
        });
      }

      window.addEventListener("scroll", updateScrollUI, { passive: true });
      window.addEventListener("resize", updateScrollUI);
      updateScrollUI();

      backToTopBtn.addEventListener("click", () => {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });

      // Smooth anchor navigation
      document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener("click", function (e) {
          const target = document.querySelector(this.getAttribute("href"));
          if (!target) return;

          e.preventDefault();
          target.scrollIntoView({ behavior: "smooth", block: "start" });
        });
      });

      // Scroll reveal for section content and cards
      const revealElements = new Set();
      document
        .querySelectorAll(
          "[data-aos], section .text-center, section .grid > div, #contact .bg-white, footer .grid > div, footer .border-t",
        )
        .forEach((element) => revealElements.add(element));

      document
        .querySelectorAll("section .grid > div, #contact .bg-white")
        .forEach((card) => card.classList.add("card-interactive"));

      const prefersReducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
      ).matches;

      if ("IntersectionObserver" in window && !prefersReducedMotion) {
        const revealObserver = new IntersectionObserver(
          (entries, observer) => {
            entries.forEach((entry) => {
              if (!entry.isIntersecting) return;
              entry.target.classList.add("is-revealed");
              observer.unobserve(entry.target);
            });
          },
          { threshold: 0.12, rootMargin: "0px 0px -6% 0px" },
        );

        revealElements.forEach((element) => {
          element.classList.add("reveal");
          revealObserver.observe(element);
        });
      } else {
        revealElements.forEach((element) =>
          element.classList.add("is-revealed"),
        );
      }

      // Highlight the navigation link for the section currently in view
      if ("IntersectionObserver" in window) {
        const sectionObserver = new IntersectionObserver(
          (entries) => {
            const visibleSections = entries.filter(
              (entry) => entry.isIntersecting,
            );
            if (!visibleSections.length) return;

            visibleSections.sort(
              (a, b) =>
                Math.abs(a.boundingClientRect.top - window.innerHeight * 0.25) -
                Math.abs(b.boundingClientRect.top - window.innerHeight * 0.25),
            );
            const activeSectionId = visibleSections[0].target.id;

            document.querySelectorAll(".navbar-link").forEach((link) => {
              const isActive =
                link.getAttribute("href") === `#${activeSectionId}`;
              link.classList.toggle("active", isActive);
              if (isActive) {
                link.setAttribute("aria-current", "location");
              } else {
                link.removeAttribute("aria-current");
              }
            });
          },
          { rootMargin: "-20% 0px -70% 0px", threshold: 0 },
        );

        document
          .querySelectorAll("section[id]")
          .forEach((section) => sectionObserver.observe(section));
      }

      // Lightweight click ripple for buttons and button-like links
      document.addEventListener("click", (event) => {
        const control = event.target.closest(
          "button, a.btn-primary, a.navbar-contact",
        );
        if (!control) return;

        control.classList.add("ripple-host");
        const bounds = control.getBoundingClientRect();
        const diameter = Math.max(bounds.width, bounds.height) * 2;
        const ripple = document.createElement("span");
        ripple.className = "ripple-effect";
        ripple.style.setProperty("--ripple-size", `${diameter}px`);
        ripple.style.setProperty(
          "--ripple-x",
          `${event.clientX - bounds.left - diameter / 2}px`,
        );
        ripple.style.setProperty(
          "--ripple-y",
          `${event.clientY - bounds.top - diameter / 2}px`,
        );
        control.appendChild(ripple);
        window.setTimeout(() => ripple.remove(), 600);
      });

      // Contact form validation and non-submitting feedback
      const contactForm = document.getElementById("contact-form");
      const toast = document.getElementById("toast");
      let toastTimeout;

      function showToast(message) {
        toast.textContent = message;
        toast.classList.add("is-visible");
        window.clearTimeout(toastTimeout);
        toastTimeout = window.setTimeout(() => {
          toast.classList.remove("is-visible");
        }, 4500);
      }

      const nameField = document.getElementById("name");
      const messageField = document.getElementById("message");

      [nameField, messageField].forEach((field) => {
        field.addEventListener("input", () => field.setCustomValidity(""));
      });

      contactForm.addEventListener("submit", (event) => {
        event.preventDefault();
        nameField.setCustomValidity(
          nameField.value.trim() ? "" : "Silakan isi nama lengkap.",
        );
        messageField.setCustomValidity(
          messageField.value.trim() ? "" : "Silakan isi pesan Anda.",
        );

        if (!contactForm.checkValidity()) {
          contactForm.reportValidity();
          showToast("Periksa kembali data pada formulir sebelum melanjutkan.");
          return;
        }

        showToast(
          "Formulir tervalidasi. Fitur pengiriman pesan belum terhubung.",
        );
      });
    </script>
  </body>
</html>
