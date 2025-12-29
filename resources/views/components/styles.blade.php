<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #1a1a1a;
        color: #ffffff;
        overflow-x: hidden;
    }

    /* Scroll reveal utilities for sections/cards */
    .reveal {
        opacity: 0;
        transform: translateY(28px);
        filter: blur(10px);
        transition: opacity 0.9s ease, transform 0.9s ease, filter 0.9s ease;
        will-change: transform, opacity, filter;
    }

    .reveal.is-visible {
        opacity: 1;
        transform: none;
        filter: none;
    }

    .stagger > * {
        opacity: 0;
        transform: translateY(20px) scale(0.98);
        filter: blur(8px);
        transition: opacity 0.8s ease, transform 0.8s ease, filter 0.8s ease;
        transition-delay: calc(0.08s * var(--i, 0));
        will-change: transform, opacity, filter;
    }

    .stagger.is-visible > * {
        opacity: 1;
        transform: none;
        filter: none;
    }

    /* Navigation */
    nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 2rem 3rem;
        position: sticky;
        top: 0;
        z-index: 1000;
        background-color: rgba(26, 26, 26, 0.95);
        backdrop-filter: blur(10px);
    }

    .logo {
        font-size: 1.5rem;
        font-weight: bold;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: linear-gradient(135deg, #d946ef 0%, #ec4899 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .nav-links {
        display: flex;
        gap: 2rem;
        list-style: none;
    }

    .nav-links a {
        color: #999999;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
        transition: color 0.3s ease;
    }

    .nav-links a:hover,
    .nav-links a.active {
        color: #d946ef;
    }

    /* Hero Section */
    .hero {
        min-height: 90vh;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 3rem;
        position: relative;
        overflow: hidden;
        isolation: isolate;
        background: radial-gradient(circle at 12% 20%, rgba(217, 70, 239, 0.08), transparent 32%),
            radial-gradient(circle at 88% 18%, rgba(236, 72, 153, 0.08), transparent 36%),
            radial-gradient(circle at 26% 80%, rgba(56, 189, 248, 0.06), transparent 32%);
    }

    .hero::before {
        content: '';
        position: absolute;
        inset: -25%;
        background: conic-gradient(from 120deg, rgba(217, 70, 239, 0.07), rgba(236, 72, 153, 0.09), rgba(59, 130, 246, 0.08), rgba(217, 70, 239, 0.07));
        filter: blur(70px);
        opacity: 0;
        transform: scale(1.05) rotate(3deg);
        animation: heroGlow 1.4s ease-out forwards;
        z-index: 1;
    }

    .hero::after {
        content: '';
        position: absolute;
        inset: 8% 6%;
        border-radius: 24px;
        background: linear-gradient(120deg, rgba(255, 255, 255, 0.04), rgba(255, 255, 255, 0)),
            repeating-linear-gradient(90deg, rgba(255, 255, 255, 0.02) 0 1px, transparent 1px 20px),
            repeating-linear-gradient(0deg, rgba(255, 255, 255, 0.02) 0 1px, transparent 1px 20px);
        opacity: 0;
        transform: translateY(12px) scale(0.98);
        animation: heroGridReveal 1s ease-out 0.15s forwards;
        z-index: 2;
    }

    .hero-content {
        flex: 1;
        z-index: 10;
        max-width: 600px;
        opacity: 0;
        transform: translateY(24px);
        animation: heroRise 0.9s cubic-bezier(0.33, 1, 0.68, 1) 0.2s forwards;
    }

    .hero-content h3 {
        font-size: 1rem;
        color: #999999;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 1rem;
        font-weight: 300;
        opacity: 0;
        transform: translateY(12px);
        animation: heroStagger 0.8s ease 0.25s forwards;
    }

    .hero-content h1 {
        font-size: 4rem;
        font-weight: 700;
        background: linear-gradient(135deg, #d946ef 0%, #ec4899 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 1.5rem;
        line-height: 1.1;
        opacity: 0;
        transform: translateY(14px);
        animation: heroStagger 0.9s ease 0.35s forwards;
    }

    .hero-content p {
        color: #999999;
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 2rem;
        max-width: 520px;
        opacity: 0;
        transform: translateY(16px);
        animation: heroStagger 0.9s ease 0.45s forwards;
    }

    .btn {
        display: inline-block;
        padding: 0.8rem 2rem;
        background: linear-gradient(135deg, #d946ef 0%, #ec4899 100%);
        color: white;
        text-decoration: none;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(217, 70, 239, 0.3);
        opacity: 0;
        transform: translateY(18px) scale(0.99);
        animation: heroStagger 0.9s ease 0.55s forwards;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(217, 70, 239, 0.5);
    }

    .hero-image {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
        opacity: 0;
        transform: translateY(26px) scale(0.98);
        animation: heroRise 1s cubic-bezier(0.33, 1, 0.68, 1) 0.4s forwards;
        z-index: 10;
    }

    .hero-image-placeholder {
        width: 350px;
        height: 450px;
        background: linear-gradient(135deg, rgba(217, 70, 239, 0.2) 0%, rgba(236, 72, 153, 0.2) 100%);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #666;
        font-size: 1rem;
        border: 1px solid rgba(217, 70, 239, 0.3);
        box-shadow: 0 15px 60px rgba(0, 0, 0, 0.35), 0 15px 45px rgba(217, 70, 239, 0.18);
        backdrop-filter: blur(4px);
    }

    /* Blob Shapes */
    .blob {
        position: absolute;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(217, 70, 239, 0.2) 0%, rgba(236, 72, 153, 0.2) 100%);
        filter: blur(50px);
        opacity: 0;
        transform: scale(0.85);
        animation: blobEnter 1.1s ease-out forwards, float 6s ease-in-out infinite;
        z-index: 2;
    }

    .blob-1 {
        width: 300px;
        height: 300px;
        top: 10%;
        right: -100px;
        animation-delay: 0.05s, 0s;
    }

    .blob-2 {
        width: 200px;
        height: 200px;
        bottom: 20%;
        left: 5%;
        animation-delay: 0.15s, 2s;
        animation-duration: 1.1s, 8s;
    }

    .blob-3 {
        width: 250px;
        height: 250px;
        bottom: 10%;
        right: 10%;
        animation-delay: 0.25s, 1s;
        animation-duration: 1.1s, 7s;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(20px); }
    }

    @keyframes heroGlow {
        from { opacity: 0; transform: scale(1.08) rotate(6deg); }
        to { opacity: 1; transform: scale(1) rotate(0deg); }
    }

    @keyframes heroGridReveal {
        from { opacity: 0; transform: translateY(18px) scale(0.96); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    @keyframes heroRise {
        from { opacity: 0; transform: translateY(32px) scale(0.97); filter: blur(8px); }
        to { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
    }

    @keyframes heroStagger {
        from { opacity: 0; transform: translateY(18px); filter: blur(4px); }
        to { opacity: 1; transform: translateY(0); filter: blur(0); }
    }

    @keyframes blobEnter {
        from { opacity: 0; transform: scale(0.7); filter: blur(60px); }
        to { opacity: 1; transform: scale(1); filter: blur(50px); }
    }

    /* Services Section */
    .services {
        padding: 6rem 3rem;
        text-align: center;
        background: linear-gradient(180deg, rgba(217, 70, 239, 0.03) 0%, transparent 100%);
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .section-subtitle {
        color: #999999;
        font-size: 0.95rem;
        margin-bottom: 4rem;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .service-card {
        padding: 2rem;
        background: linear-gradient(135deg, rgba(217, 70, 239, 0.05) 0%, rgba(236, 72, 153, 0.05) 100%);
        border: 1px solid rgba(217, 70, 239, 0.2);
        border-radius: 15px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .service-card:hover {
        background: linear-gradient(135deg, rgba(217, 70, 239, 0.1) 0%, rgba(236, 72, 153, 0.1) 100%);
        border-color: rgba(217, 70, 239, 0.4);
        transform: translateY(-5px);
    }

    .service-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto 1.5rem;
        font-size: 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #d946ef;
    }

    .service-card h3 {
        font-size: 1.3rem;
        margin-bottom: 1rem;
        text-transform: uppercase;
        color: #d946ef;
    }

    .service-card p {
        color: #999999;
        font-size: 0.9rem;
        line-height: 1.6;
    }

    /* Portfolio Section */
    .portfolio {
        padding: 6rem 3rem;
        text-align: center;
        background: linear-gradient(180deg, rgba(217, 70, 239, 0.03) 0%, transparent 100%);
    }

    .portfolio-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-top: 3rem;
    }

    .portfolio-item {
        position: relative;
        overflow: hidden;
        border-radius: 15px;
        aspect-ratio: 1;
        background: linear-gradient(135deg, rgba(217, 70, 239, 0.2) 0%, rgba(236, 72, 153, 0.2) 100%);
        border: 1px solid rgba(217, 70, 239, 0.2);
        transition: all 0.3s ease;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #666;
    }

    .portfolio-item:hover {
        transform: scale(1.05);
        border-color: rgba(217, 70, 239, 0.5);
    }

    /* Testimonials Section */
    .testimonials {
        padding: 6rem 3rem;
        text-align: center;
        background: linear-gradient(180deg, rgba(217, 70, 239, 0.03) 0%, transparent 100%);
    }

    .testimonials-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
        max-width: 1200px;
        margin-left: auto;
        margin-right: auto;
    }

    .sentiment-slider {
        max-width: 640px;
        margin: 2rem auto 0;
        padding: 1.5rem;
        border-radius: 16px;
        background: linear-gradient(135deg, rgba(217, 70, 239, 0.06) 0%, rgba(236, 72, 153, 0.06) 100%);
        border: 1px solid rgba(217, 70, 239, 0.2);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .sentiment-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .sentiment-title {
        text-align: left;
    }

    .sentiment-title h4 {
        margin: 0;
        color: #ffffff;
        font-size: 1rem;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .sentiment-title span {
        color: #aaaaaa;
        font-size: 0.85rem;
    }

    .sentiment-output {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-weight: 700;
        color: #ffffff;
        padding: 0.45rem 0.75rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .sentiment-faces {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 0.5rem;
        margin-bottom: 0.5rem;
        font-size: 1.35rem;
        color: #ffffff;
    }

    .sentiment-face {
        opacity: 0.35;
        transition: opacity 0.2s ease;
    }

    .sentiment-face.active {
        opacity: 1;
        filter: drop-shadow(0 6px 15px rgba(217, 70, 239, 0.35));
    }

    .sentiment-range {
        -webkit-appearance: none;
        appearance: none;
        width: 100%;
        height: 12px;
        border-radius: 999px;
        background: linear-gradient(90deg, #ef4444, #f97316, #eab308, #22c55e, #22d3ee);
        outline: none;
        position: relative;
    }

    .sentiment-range::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #0f172a;
        border: 2px solid #e879f9;
        box-shadow: 0 6px 18px rgba(232, 121, 249, 0.35);
        cursor: pointer;
        transition: transform 0.15s ease;
    }

    .sentiment-range::-moz-range-thumb {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #0f172a;
        border: 2px solid #e879f9;
        box-shadow: 0 6px 18px rgba(232, 121, 249, 0.35);
        cursor: pointer;
        transition: transform 0.15s ease;
    }

    .sentiment-range::-webkit-slider-thumb:hover,
    .sentiment-range::-moz-range-thumb:hover {
        transform: scale(1.08);
    }

    .sentiment-scale {
        display: flex;
        justify-content: space-between;
        margin-top: 0.4rem;
        font-size: 0.78rem;
        color: #aaaaaa;
        letter-spacing: 0.1px;
    }

    .testimonial-card {
        padding: 2.5rem 2rem;
        background: linear-gradient(135deg, rgba(217, 70, 239, 0.05) 0%, rgba(236, 72, 153, 0.05) 100%);
        border: 1px solid rgba(217, 70, 239, 0.2);
        border-radius: 20px;
        text-align: left;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }

    .testimonial-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #d946ef 0%, #ec4899 100%);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.4s ease;
    }

    .testimonial-card:hover::before {
        transform: scaleX(1);
    }

    .testimonial-card:hover {
        background: linear-gradient(135deg, rgba(217, 70, 239, 0.1) 0%, rgba(236, 72, 153, 0.1) 100%);
        border-color: rgba(217, 70, 239, 0.4);
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(217, 70, 239, 0.2);
    }

    .stars {
        display: flex;
        gap: 0.4rem;
        margin-bottom: 1.5rem;
        font-size: 1.1rem;
    }

    .stars i {
        color: #fbbf24;
        text-shadow: 0 2px 8px rgba(251, 191, 36, 0.3);
    }

    .testimonial-text {
        color: #cccccc;
        font-size: 0.95rem;
        line-height: 1.7;
        margin-bottom: 1.5rem;
        font-style: italic;
    }

    .testimonial-author h4 {
        color: #ffffff;
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 0.3rem;
    }

    .testimonial-author span {
        color: #999999;
        font-size: 0.85rem;
        font-weight: 400;
    }

    /* Contact Section */
    .contact {
        padding: 6rem 3rem;
        background: linear-gradient(180deg, rgba(217, 70, 239, 0.03) 0%, transparent 100%);
    }

    .contact-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: start;
        max-width: 1200px;
        margin: 0 auto;
    }

    .contact-form {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group input,
    .form-group textarea {
        padding: 0.8rem 1rem;
        background-color: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(217, 70, 239, 0.2);
        border-radius: 8px;
        color: white;
        font-family: 'Poppins', sans-serif;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: rgba(217, 70, 239, 0.5);
        background-color: rgba(255, 255, 255, 0.08);
    }

    .form-group textarea {
        resize: vertical;
        min-height: 150px;
    }

    .contact-map {
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid rgba(217, 70, 239, 0.2);
        height: 400px;
    }

    .contact-map iframe {
        width: 100%;
        height: 100%;
        border: none;
    }

    /* Footer */
    footer {
        padding: 2rem 3rem;
        border-top: 1px solid rgba(217, 70, 239, 0.2);
        text-align: center;
        color: #666;
        font-size: 0.85rem;
        background: linear-gradient(180deg, rgba(217, 70, 239, 0.03) 0%, transparent 100%);
    }

    .footer-content {
        display: flex;
        justify-content: space-around;
        align-items: center;
        flex-wrap: wrap;
        gap: 2rem;
    }

    .footer-contact {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .footer-contact a {
        color: #999999;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .footer-contact a:hover {
        color: #d946ef;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero {
            flex-direction: column;
            padding: 2rem 1.5rem;
        }

        .hero-content h1 {
            font-size: 2.5rem;
        }

        .nav-links {
            display: none;
        }

        .hero-image {
            width: 100%;
        }

        .hero::after {
            inset: 12% 4%;
        }

        .contact-container {
            grid-template-columns: 1fr;
        }

        .footer-content {
            flex-direction: column;
            gap: 1rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: 0.001ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.001ms !important;
        }
    }
</style>
