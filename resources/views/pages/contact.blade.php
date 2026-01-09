@extends('layouts.app')

@section('title', 'Contact - Simova Dev')
@section('description', 'Contactez notre agence pour discuter de votre projet. Nous sommes disponibles pour vos projets web.')

@push('styles')
<style>
    /* Page Hero */
    .page-hero {
        padding: 120px 0 60px;
        position: relative;
        overflow: hidden;
    }
    .page-hero::before {
        content: '';
        position: absolute;
        top: -150px;
        left: 50%;
        transform: translateX(-50%);
        width: 800px;
        height: 800px;
        background: radial-gradient(circle, rgba(255,77,0,0.06) 0%, transparent 50%);
        pointer-events: none;
        animation: pulse-glow 4s ease-in-out infinite;
    }
    @keyframes pulse-glow {
        0%, 100% { opacity: 1; transform: translateX(-50%) scale(1); }
        50% { opacity: 0.7; transform: translateX(-50%) scale(1.05); }
    }

    /* Code Header */
    .code-header {
        font-family: 'JetBrains Mono', monospace;
        margin-bottom: 60px;
        text-align: center;
    }
    .code-header-line {
        display: inline-flex;
        align-items: center;
        gap: 16px;
    }
    .line-number { color: #444; font-size: 14px; }
    .code-comment { color: #6a9955; }
    .code-tag { color: #569cd6; }
    .code-text { color: #d4d4d4; }
    .code-accent { color: #ff4d00; }

    .page-title-code {
        font-size: clamp(2rem, 5vw, 3rem);
        font-weight: 700;
        line-height: 1.2;
    }
    .page-desc {
        color: #888;
        font-size: 1.1rem;
        max-width: 450px;
        margin: 16px auto 0;
    }

    /* Contact Grid */
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: start;
    }
    @media (max-width: 900px) {
        .contact-grid { grid-template-columns: 1fr; gap: 40px; }
    }

    /* Form Card */
    .form-card {
        background: linear-gradient(135deg, #111 0%, #0d0d0d 100%);
        border: 1px solid #1a1a1a;
        border-radius: 20px;
        padding: 40px;
        position: relative;
        overflow: hidden;
    }
    .form-card::before {
        content: '';
        position: absolute;
        top: -2px;
        left: -2px;
        right: -2px;
        bottom: -2px;
        background: linear-gradient(45deg, #ff4d00, #ff6a2a, #ff4d00);
        border-radius: 20px;
        opacity: 0;
        z-index: -1;
        transition: opacity 0.3s ease;
        animation: border-rotate 3s linear infinite;
        background-size: 200% 200%;
    }
    @keyframes border-rotate {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    .form-card:hover::before {
        opacity: 0.3;
    }

    .form-header {
        margin-bottom: 32px;
    }
    .form-title {
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .form-title::before {
        content: '>';
        color: #ff4d00;
        font-family: 'JetBrains Mono', monospace;
    }
    .form-subtitle {
        color: #666;
        font-size: 14px;
    }

    /* Form Inputs */
    .form-group {
        margin-bottom: 24px;
        position: relative;
        animation: fadeInUp 0.6s ease forwards;
        opacity: 0;
    }
    .form-group:nth-child(1) { animation-delay: 0.1s; }
    .form-group:nth-child(2) { animation-delay: 0.15s; }
    .form-group:nth-child(3) { animation-delay: 0.2s; }
    .form-group:nth-child(4) { animation-delay: 0.25s; }
    .form-group:nth-child(5) { animation-delay: 0.3s; }
    .form-group:nth-child(6) { animation-delay: 0.35s; }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 10px;
        color: #888;
        transition: color 0.3s ease;
    }
    .form-group:focus-within .form-label {
        color: #ff4d00;
    }
    .form-input {
        width: 100%;
        padding: 14px 18px;
        background: rgba(255,255,255,0.03);
        border: 1px solid #222;
        border-radius: 10px;
        color: #fff;
        font-size: 14px;
        font-family: inherit;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }
    .form-input:focus {
        outline: none;
        border-color: #ff4d00;
        background: rgba(255,77,0,0.05);
        box-shadow: 0 0 0 3px rgba(255,77,0,0.1), 0 10px 30px rgba(255,77,0,0.2);
        transform: translateY(-2px);
    }
    .form-input:hover:not(:focus) {
        border-color: #333;
        background: rgba(255,255,255,0.05);
    }
    .form-input::placeholder {
        color: #444;
        transition: color 0.3s ease;
    }
    .form-input:focus::placeholder {
        color: #666;
    }
    textarea.form-input {
        resize: vertical;
        min-height: 140px;
    }

    /* Select dropdown styling */
    select.form-input {
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23ff4d00' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 16px center;
        padding-right: 40px;
    }
    select.form-input option {
        background: #111;
        color: #fff;
        padding: 12px;
        border: none;
    }
    select.form-input option:hover,
    select.form-input option:checked {
        background: #ff4d00;
        color: #fff;
    }

    /* Input typing effect */
    .form-input.typing {
        animation: input-pulse 0.3s ease;
    }
    @keyframes input-pulse {
        0%, 100% { box-shadow: 0 0 0 3px rgba(255,77,0,0.1); }
        50% { box-shadow: 0 0 0 6px rgba(255,77,0,0.2); }
    }

    /* Submit Button */
    .submit-btn {
        width: 100%;
        padding: 16px 32px;
        background: linear-gradient(135deg, #ff4d00 0%, #ff6a2a 100%);
        border: none;
        border-radius: 10px;
        color: #fff;
        font-size: 15px;
        font-weight: 600;
        font-family: inherit;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
    }
    .submit-btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }
    .submit-btn:hover::before {
        width: 300px;
        height: 300px;
    }
    .submit-btn:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 15px 40px rgba(255,77,0,0.4), 0 0 60px rgba(255,77,0,0.2);
    }
    .submit-btn:active {
        transform: translateY(-1px) scale(0.98);
    }
    .submit-btn svg {
        transition: transform 0.3s ease;
        position: relative;
        z-index: 1;
    }
    .submit-btn:hover svg {
        transform: translateX(4px);
    }
    .submit-btn span {
        position: relative;
        z-index: 1;
    }
    .submit-btn.sending {
        pointer-events: none;
    }
    .submit-btn.sending::after {
        content: '';
        position: absolute;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255,255,255,0.3);
        border-top-color: #fff;
        border-radius: 50%;
        animation: button-spin 0.8s linear infinite;
    }
    @keyframes button-spin {
        to { transform: rotate(360deg); }
    }

    /* Success Message */
    .success-message {
        padding: 16px 20px;
        background: rgba(34,197,94,0.1);
        border: 1px solid rgba(34,197,94,0.2);
        border-radius: 10px;
        color: #22c55e;
        font-size: 14px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
        animation: slideInDown 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }
    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-30px) scale(0.9);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    .success-message svg {
        animation: check-bounce 0.6s ease 0.3s;
    }
    @keyframes check-bounce {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.3); }
    }

    /* Error Message */
    .error-message {
        padding: 16px 20px;
        background: rgba(239,68,68,0.1);
        border: 1px solid rgba(239,68,68,0.2);
        border-radius: 10px;
        color: #ef4444;
        font-size: 14px;
        margin-bottom: 24px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }
    .error-message svg {
        flex-shrink: 0;
        margin-top: 2px;
    }
    .form-input-error {
        border-color: #ef4444 !important;
        background: rgba(239,68,68,0.05) !important;
    }
    .form-error {
        display: block;
        color: #ef4444;
        font-size: 12px;
        margin-top: 6px;
    }

    /* Info Section */
    .info-section {
    }

    /* Contact Cards */
    .contact-cards {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-bottom: 32px;
    }

    .contact-card {
        background: linear-gradient(135deg, #111 0%, #0d0d0d 100%);
        border: 1px solid #1a1a1a;
        border-radius: 14px;
        padding: 20px 24px;
        display: flex;
        align-items: center;
        gap: 18px;
        transition: all 0.4s ease;
    }
    .contact-card:hover {
        border-color: #2a2a2a;
        transform: translateX(8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.3);
    }

    .contact-icon {
        width: 50px;
        height: 50px;
        background: rgba(255,77,0,0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.3s ease;
    }
    .contact-card:hover .contact-icon {
        background: #ff4d00;
        transform: scale(1.1) rotate(-5deg);
    }
    .contact-icon svg {
        width: 22px;
        height: 22px;
        color: #ff4d00;
        transition: color 0.3s ease;
    }
    .contact-card:hover .contact-icon svg {
        color: #fff;
    }

    .contact-info h4 {
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 4px;
    }
    .contact-info p {
        color: #666;
        font-size: 13px;
    }

    /* Availability Card */
    .availability-card {
        background: linear-gradient(135deg, rgba(34,197,94,0.1) 0%, rgba(34,197,94,0.05) 100%);
        border: 1px solid rgba(34,197,94,0.2);
        border-radius: 14px;
        padding: 24px;
    }

    .availability-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }
    .availability-dot {
        width: 10px;
        height: 10px;
        background: #22c55e;
        border-radius: 50%;
        position: relative;
    }
    .availability-dot::before {
        content: '';
        position: absolute;
        inset: -4px;
        border-radius: 50%;
        border: 2px solid rgba(34,197,94,0.3);
        animation: pulse-ring 2s ease-out infinite;
    }
    @keyframes pulse-ring {
        0% { transform: scale(1); opacity: 1; }
        100% { transform: scale(1.5); opacity: 0; }
    }
    .availability-status {
        color: #22c55e;
        font-weight: 600;
        font-size: 15px;
    }
    .availability-text {
        color: #888;
        font-size: 14px;
        line-height: 1.6;
    }

    /* Response Time */
    .response-card {
        background: linear-gradient(135deg, #111 0%, #0d0d0d 100%);
        border: 1px solid #1a1a1a;
        border-radius: 14px;
        padding: 24px;
        margin-top: 16px;
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .response-icon {
        width: 44px;
        height: 44px;
        background: rgba(255,77,0,0.1);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .response-icon svg {
        width: 20px;
        height: 20px;
        color: #ff4d00;
    }
    .response-info h4 {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 2px;
    }
    .response-info p {
        color: #666;
        font-size: 13px;
    }
</style>
@endpush

@section('content')
<div class="page-hero">
    <div class="max-w-5xl mx-auto px-6">
        <div class="code-header">
            <div class="code-header-line">
                <span class="line-number">1</span>
                <span class="code-comment">// Nouveau projet ?</span>
            </div>
            <div class="code-header-line" style="margin-top: 8px;">
                <span class="line-number">2</span>
                <span class="page-title-code">
                    <span class="code-tag">&lt;h1&gt;</span>
                    <span class="code-text">Travaillons</span>
                    <span class="code-accent">ensemble</span>
                    <span class="code-tag">&lt;/h1&gt;</span>
                </span>
            </div>
            <p class="page-desc">Un projet en tête ? Une question ? N'hésitez pas à nous contacter. Nous répondons généralement sous 24h.</p>
        </div>
    </div>
</div>

<div class="max-w-5xl mx-auto px-6 pb-20">
    <div class="contact-grid">
        <!-- Form -->
        <div class="form-card">
            <div class="form-header">
                <h2 class="form-title">Envoyez-nous un message</h2>
                <p class="form-subtitle">Tous les champs sont requis</p>
                <p style="margin-top: 8px; font-size: 0.9rem; color: #4ade80;">
                    💬 Préférez WhatsApp ? Contactez-nous au <strong>+33 7 83 82 01 67</strong>
                </p>
            </div>

            <form action="{{ route('contact.submit') }}" method="POST">
                @csrf

                @if(session('success'))
                <div class="success-message">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    {{ session('success') }}
                </div>
                @endif

                @if($errors->any())
                <div class="error-message">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                    <div>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="form-group">
                    <label for="name" class="form-label">Nom complet</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required class="form-input @error('name') form-input-error @enderror" placeholder="Votre nom complet">
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Adresse email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required class="form-input @error('email') form-input-error @enderror" placeholder="votre.email@exemple.com">
                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Numero de telephone <span style="color: #666; font-weight: 400;">(optionnel)</span></label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" class="form-input @error('phone') form-input-error @enderror" placeholder="+33 6 12 34 56 78">
                    @error('phone')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="subject" class="form-label">Sujet</label>
                    <select id="subject" name="subject" class="form-input @error('subject') form-input-error @enderror">
                        <option value="projet" {{ old('subject') == 'projet' ? 'selected' : '' }}>Nouveau projet</option>
                        <option value="devis" {{ old('subject') == 'devis' ? 'selected' : '' }}>Demande de devis</option>
                        <option value="collaboration" {{ old('subject') == 'collaboration' ? 'selected' : '' }}>Collaboration</option>
                        <option value="autre" {{ old('subject') == 'autre' ? 'selected' : '' }}>Autre</option>
                    </select>
                    @error('subject')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="message" class="form-label">Message</label>
                    <textarea id="message" name="message" required class="form-input @error('message') form-input-error @enderror" placeholder="Décrivez-moi votre projet : vos objectifs, votre budget indicatif, vos délais souhaités..." rows="6">{{ old('message') }}</textarea>
                    @error('message')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="submit-btn">
                    Envoyer le message
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </form>
        </div>

        <!-- Info -->
        <div class="info-section">
            <div class="contact-cards">
                <a href="https://mail.google.com/mail/?view=cm&fs=1&to=simova.dev@gmail.com" target="_blank" class="contact-card">
                    <div class="contact-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div class="contact-info">
                        <h4>Email</h4>
                        <p>simova.dev@gmail.com</p>
                    </div>
                </a>

                <a href="https://linkedin.com/in/soufiane-simmou" target="_blank" class="contact-card">
                    <div class="contact-icon">
                        <svg fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </div>
                    <div class="contact-info">
                        <h4>LinkedIn</h4>
                        <p>Connectons-nous</p>
                    </div>
                </a>

                <a href="https://tiktok.com/@simova.dev" target="_blank" class="contact-card">
                    <div class="contact-icon">
                        <svg fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64 2.93 2.93 0 01.88.13V9.4a6.84 6.84 0 00-1-.05A6.33 6.33 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1-.1z"/></svg>
                    </div>
                    <div class="contact-info">
                        <h4>TikTok</h4>
                        <p>@simova.dev</p>
                    </div>
                </a>

                <a href="https://instagram.com/simova.dev" target="_blank" class="contact-card">
                    <div class="contact-icon">
                        <svg fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </div>
                    <div class="contact-info">
                        <h4>Instagram</h4>
                        <p>@simova.dev</p>
                    </div>
                </a>
            </div>

            <div class="availability-card">
                <div class="availability-header">
                    <span class="availability-dot"></span>
                    <span class="availability-status">Disponible</span>
                </div>
                <p class="availability-text">Notre équipe est actuellement disponible pour de nouveaux projets. N'hésitez pas à nous contacter pour discuter de vos besoins.</p>
            </div>

            <div class="response-card">
                <div class="response-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="response-info">
                    <h4>Temps de réponse</h4>
                    <p>Généralement sous 24 heures</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const submitBtn = document.querySelector('.submit-btn');
    const inputs = document.querySelectorAll('.form-input');

    // Effet de typing sur les inputs
    inputs.forEach(input => {
        let typingTimer;

        input.addEventListener('input', function() {
            clearTimeout(typingTimer);
            this.classList.add('typing');

            typingTimer = setTimeout(() => {
                this.classList.remove('typing');
            }, 500);
        });

        // Particules au focus
        input.addEventListener('focus', function() {
            createParticles(this);
        });
    });

    // Animation du bouton submit
    if (form) {
        form.addEventListener('submit', function() {
            submitBtn.classList.add('sending');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span>Envoi en cours...</span>';
        });
    }

    // Créer des particules au focus
    function createParticles(element) {
        const rect = element.getBoundingClientRect();
        const particle = document.createElement('div');
        particle.style.position = 'fixed';
        particle.style.left = rect.left + Math.random() * rect.width + 'px';
        particle.style.top = rect.top + 'px';
        particle.style.width = '4px';
        particle.style.height = '4px';
        particle.style.background = '#ff4d00';
        particle.style.borderRadius = '50%';
        particle.style.pointerEvents = 'none';
        particle.style.zIndex = '9999';
        particle.style.opacity = '1';
        particle.style.transition = 'all 0.8s ease-out';

        document.body.appendChild(particle);

        setTimeout(() => {
            particle.style.transform = `translateY(-${30 + Math.random() * 30}px)`;
            particle.style.opacity = '0';
        }, 10);

        setTimeout(() => {
            particle.remove();
        }, 800);
    }

    // Validation en temps réel avec feedback visuel
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const messageInput = document.getElementById('message');

    if (nameInput) {
        nameInput.addEventListener('blur', function() {
            if (this.value.length > 0 && this.value.length < 2) {
                this.style.borderColor = '#ef4444';
            }
        });
    }

    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (this.value && !emailRegex.test(this.value)) {
                this.style.borderColor = '#ef4444';
            }
        });
    }

    if (messageInput) {
        messageInput.addEventListener('input', function() {
            const charCount = this.value.length;
            const label = this.previousElementSibling;

            if (charCount >= 10) {
                this.style.borderColor = '#22c55e';
            } else {
                this.style.borderColor = '';
            }
        });
    }

    // Easter egg: Konami code
    let konamiCode = [];
    const pattern = ['ArrowUp', 'ArrowUp', 'ArrowDown', 'ArrowDown', 'ArrowLeft', 'ArrowRight', 'ArrowLeft', 'ArrowRight', 'b', 'a'];

    document.addEventListener('keydown', function(e) {
        konamiCode.push(e.key);
        konamiCode = konamiCode.slice(-10);

        if (konamiCode.join(',') === pattern.join(',')) {
            activateEasterEgg();
        }
    });

    function activateEasterEgg() {
        const formCard = document.querySelector('.form-card');
        formCard.style.animation = 'rainbow 2s linear infinite';

        setTimeout(() => {
            formCard.style.animation = '';
        }, 5000);
    }
});
</script>

<style>
@keyframes rainbow {
    0% { filter: hue-rotate(0deg); }
    100% { filter: hue-rotate(360deg); }
}
</style>
@endpush
