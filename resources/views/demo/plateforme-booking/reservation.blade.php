<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation | BookFlow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --primary: #4f46e5; --primary-light: #818cf8; --accent: #06b6d4; --dark: #0f172a; --darker: #020617; --card: rgba(255,255,255,0.03); --border: rgba(255,255,255,0.08); --white: #ffffff; --gray: #94a3b8; --success: #10b981; }
        body { font-family: 'DM Sans', sans-serif; background: var(--darker); color: var(--white); min-height: 100vh; }

        .navbar { position: fixed; top: 0; left: 0; right: 0; z-index: 100; padding: 20px 60px; display: flex; justify-content: space-between; align-items: center; background: rgba(2,6,23,0.9); backdrop-filter: blur(20px); border-bottom: 1px solid var(--border); }
        .logo { font-size: 1.5rem; font-weight: 700; color: var(--white); text-decoration: none; display: flex; align-items: center; gap: 10px; }
        .logo-icon { width: 36px; height: 36px; background: linear-gradient(135deg, var(--primary), var(--accent)); border-radius: 10px; display: flex; align-items: center; justify-content: center; }

        .main { padding: 120px 60px 80px; max-width: 1200px; margin: 0 auto; }

        .booking-layout { display: grid; grid-template-columns: 1fr 380px; gap: 40px; }

        .booking-steps { margin-bottom: 40px; }
        .steps-bar { display: flex; gap: 0; }
        .step { flex: 1; position: relative; text-align: center; padding: 20px; }
        .step::before { content: ''; position: absolute; top: 50%; left: 0; right: 0; height: 2px; background: var(--border); z-index: 0; }
        .step:first-child::before { left: 50%; }
        .step:last-child::before { right: 50%; }
        .step-circle { width: 40px; height: 40px; background: var(--dark); border: 2px solid var(--border); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; position: relative; z-index: 1; font-weight: 600; }
        .step.active .step-circle { background: var(--primary); border-color: var(--primary); }
        .step.completed .step-circle { background: var(--success); border-color: var(--success); }
        .step-label { font-size: 0.85rem; color: var(--gray); }
        .step.active .step-label { color: var(--white); }

        .section { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 32px; margin-bottom: 24px; }
        .section-title { font-size: 1.2rem; font-weight: 600; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; }
        .section-title svg { color: var(--primary); }

        .services-list { display: flex; flex-direction: column; gap: 12px; }
        .service-option { display: flex; align-items: center; gap: 16px; padding: 20px; border: 1px solid var(--border); border-radius: 12px; cursor: pointer; transition: all 0.3s; }
        .service-option:hover { border-color: var(--primary); }
        .service-option.selected { border-color: var(--primary); background: rgba(79,70,229,0.1); }
        .service-radio { width: 22px; height: 22px; border-radius: 50%; border: 2px solid var(--gray); position: relative; flex-shrink: 0; }
        .service-option.selected .service-radio { border-color: var(--primary); }
        .service-option.selected .service-radio::after { content: ''; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 12px; height: 12px; background: var(--primary); border-radius: 50%; }
        .service-info { flex: 1; }
        .service-info h4 { font-size: 1rem; margin-bottom: 4px; }
        .service-info span { font-size: 0.85rem; color: var(--gray); }
        .service-price { font-size: 1.1rem; font-weight: 700; }

        .calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 8px; }
        .calendar-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .calendar-header h3 { font-size: 1.1rem; }
        .calendar-nav { display: flex; gap: 8px; }
        .calendar-nav button { width: 36px; height: 36px; border-radius: 8px; border: 1px solid var(--border); background: transparent; color: var(--white); cursor: pointer; }
        .calendar-nav button:hover { border-color: var(--primary); color: var(--primary); }
        .day-header { text-align: center; font-size: 0.75rem; color: var(--gray); padding: 8px; text-transform: uppercase; }
        .day-cell { aspect-ratio: 1; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-size: 0.9rem; cursor: pointer; transition: all 0.2s; border: 1px solid transparent; }
        .day-cell:hover:not(.disabled) { background: rgba(79,70,229,0.2); }
        .day-cell.today { border-color: var(--primary); }
        .day-cell.selected { background: var(--primary); color: var(--white); }
        .day-cell.disabled { opacity: 0.3; cursor: not-allowed; }

        .time-slots { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
        .time-slot { padding: 14px; text-align: center; border: 1px solid var(--border); border-radius: 10px; font-size: 0.9rem; cursor: pointer; transition: all 0.2s; }
        .time-slot:hover:not(.disabled) { border-color: var(--primary); }
        .time-slot.selected { background: var(--primary); border-color: var(--primary); }
        .time-slot.disabled { opacity: 0.3; cursor: not-allowed; text-decoration: line-through; }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group.full { grid-column: span 2; }
        .form-group label { font-size: 0.85rem; color: var(--gray); }
        .form-group input, .form-group textarea { padding: 14px 16px; background: var(--dark); border: 1px solid var(--border); border-radius: 10px; color: var(--white); font-size: 0.95rem; font-family: inherit; }
        .form-group input:focus, .form-group textarea:focus { outline: none; border-color: var(--primary); }
        .form-group textarea { resize: vertical; min-height: 100px; }

        /* Summary Sidebar */
        .booking-summary { position: sticky; top: 120px; }
        .summary-card { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 28px; }
        .summary-title { font-size: 1.2rem; font-weight: 600; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid var(--border); }
        .summary-item { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid var(--border); }
        .summary-item:last-of-type { border-bottom: none; }
        .summary-label { color: var(--gray); font-size: 0.9rem; }
        .summary-value { font-weight: 500; text-align: right; }
        .summary-value.highlight { color: var(--primary); }
        .summary-total { display: flex; justify-content: space-between; font-size: 1.2rem; font-weight: 700; padding-top: 16px; margin-top: 16px; border-top: 1px solid var(--border); }
        .confirm-btn { width: 100%; padding: 18px; background: linear-gradient(135deg, var(--primary), var(--accent)); border: none; border-radius: 12px; color: var(--white); font-size: 1rem; font-weight: 600; cursor: pointer; margin-top: 24px; transition: all 0.3s; }
        .confirm-btn:hover { transform: translateY(-2px); box-shadow: 0 15px 30px rgba(79,70,229,0.3); }
        .confirm-btn:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }

        .trust-info { margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border); }
        .trust-item { display: flex; align-items: center; gap: 10px; font-size: 0.85rem; color: var(--gray); margin-bottom: 10px; }
        .trust-item svg { color: var(--success); width: 18px; height: 18px; }

        @media (max-width: 1024px) { .booking-layout { grid-template-columns: 1fr; } .booking-summary { position: static; } }
        @media (max-width: 768px) { .main { padding: 100px 24px 60px; } .navbar { padding: 16px 24px; } .form-row { grid-template-columns: 1fr; } .form-group.full { grid-column: span 1; } .time-slots { grid-template-columns: repeat(3, 1fr); } }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('demo.plateforme-booking') }}" class="logo">
            <div class="logo-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            BookFlow
        </a>
    </nav>

    <main class="main">
        <div class="booking-steps">
            <div class="steps-bar">
                <div class="step completed" id="step1">
                    <div class="step-circle">✓</div>
                    <div class="step-label">Service</div>
                </div>
                <div class="step active" id="step2">
                    <div class="step-circle">2</div>
                    <div class="step-label">Date & Heure</div>
                </div>
                <div class="step" id="step3">
                    <div class="step-circle">3</div>
                    <div class="step-label">Informations</div>
                </div>
                <div class="step" id="step4">
                    <div class="step-circle">4</div>
                    <div class="step-label">Confirmation</div>
                </div>
            </div>
        </div>

        <div class="booking-layout">
            <div class="booking-form">
                <!-- Service Selection -->
                <div class="section" id="serviceSection">
                    <h3 class="section-title">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        Choisissez votre service
                    </h3>
                    <div class="services-list">
                        <div class="service-option selected" onclick="selectService(this, 'Soin Signature', 120, 90)">
                            <div class="service-radio"></div>
                            <div class="service-info">
                                <h4>Soin Signature Premium</h4>
                                <span>90 minutes</span>
                            </div>
                            <div class="service-price">€120</div>
                        </div>
                        <div class="service-option" onclick="selectService(this, 'Massage Relaxant', 85, 60)">
                            <div class="service-radio"></div>
                            <div class="service-info">
                                <h4>Massage Relaxant</h4>
                                <span>60 minutes</span>
                            </div>
                            <div class="service-price">€85</div>
                        </div>
                        <div class="service-option" onclick="selectService(this, 'Hydratation Intense', 65, 45)">
                            <div class="service-radio"></div>
                            <div class="service-info">
                                <h4>Hydratation Intense</h4>
                                <span>45 minutes</span>
                            </div>
                            <div class="service-price">€65</div>
                        </div>
                        <div class="service-option" onclick="selectService(this, 'Massage Pierres Chaudes', 95, 75)">
                            <div class="service-radio"></div>
                            <div class="service-info">
                                <h4>Massage Pierres Chaudes</h4>
                                <span>75 minutes</span>
                            </div>
                            <div class="service-price">€95</div>
                        </div>
                    </div>
                </div>

                <!-- Date Selection -->
                <div class="section" id="dateSection">
                    <h3 class="section-title">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Sélectionnez une date
                    </h3>
                    <div class="calendar-header">
                        <h3 id="monthYear">Janvier 2026</h3>
                        <div class="calendar-nav">
                            <button onclick="changeMonth(-1)">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button onclick="changeMonth(1)">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="calendar-grid" id="calendarGrid"></div>
                </div>

                <!-- Time Selection -->
                <div class="section" id="timeSection">
                    <h3 class="section-title">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Choisissez un horaire
                    </h3>
                    <div class="time-slots" id="timeSlots">
                        <div class="time-slot" onclick="selectTime(this, '09:00')">09:00</div>
                        <div class="time-slot" onclick="selectTime(this, '09:30')">09:30</div>
                        <div class="time-slot" onclick="selectTime(this, '10:00')">10:00</div>
                        <div class="time-slot disabled">10:30</div>
                        <div class="time-slot" onclick="selectTime(this, '11:00')">11:00</div>
                        <div class="time-slot" onclick="selectTime(this, '11:30')">11:30</div>
                        <div class="time-slot disabled">12:00</div>
                        <div class="time-slot disabled">12:30</div>
                        <div class="time-slot" onclick="selectTime(this, '14:00')">14:00</div>
                        <div class="time-slot" onclick="selectTime(this, '14:30')">14:30</div>
                        <div class="time-slot" onclick="selectTime(this, '15:00')">15:00</div>
                        <div class="time-slot" onclick="selectTime(this, '15:30')">15:30</div>
                        <div class="time-slot disabled">16:00</div>
                        <div class="time-slot" onclick="selectTime(this, '16:30')">16:30</div>
                        <div class="time-slot" onclick="selectTime(this, '17:00')">17:00</div>
                        <div class="time-slot" onclick="selectTime(this, '17:30')">17:30</div>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="section" id="infoSection">
                    <h3 class="section-title">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Vos informations
                    </h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Prénom</label>
                            <input type="text" placeholder="Marie" id="firstName">
                        </div>
                        <div class="form-group">
                            <label>Nom</label>
                            <input type="text" placeholder="Dupont" id="lastName">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" placeholder="marie@exemple.com" id="email">
                        </div>
                        <div class="form-group">
                            <label>Téléphone</label>
                            <input type="tel" placeholder="+33 6 12 34 56 78" id="phone">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group full">
                            <label>Notes (optionnel)</label>
                            <textarea placeholder="Allergies, préférences particulières..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary Sidebar -->
            <div class="booking-summary">
                <div class="summary-card">
                    <h3 class="summary-title">Récapitulatif</h3>
                    <div class="summary-item">
                        <span class="summary-label">Service</span>
                        <span class="summary-value" id="summaryService">Soin Signature Premium</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Durée</span>
                        <span class="summary-value" id="summaryDuration">90 min</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Date</span>
                        <span class="summary-value highlight" id="summaryDate">--</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Heure</span>
                        <span class="summary-value highlight" id="summaryTime">--</span>
                    </div>
                    <div class="summary-total">
                        <span>Total</span>
                        <span id="summaryTotal">€120</span>
                    </div>
                    <button class="confirm-btn" id="confirmBtn" onclick="confirmBooking()">Confirmer la réservation</button>
                    <div class="trust-info">
                        <div class="trust-item">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Annulation gratuite 24h avant
                        </div>
                        <div class="trust-item">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Confirmation instantanée
                        </div>
                        <div class="trust-item">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Paiement sur place
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        let selectedService = { name: 'Soin Signature Premium', price: 120, duration: 90 };
        let selectedDate = null;
        let selectedTime = null;
        let currentMonth = 0;
        let currentYear = 2026;
        const months = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];

        function selectService(el, name, price, duration) {
            document.querySelectorAll('.service-option').forEach(s => s.classList.remove('selected'));
            el.classList.add('selected');
            selectedService = { name, price, duration };
            document.getElementById('summaryService').textContent = name;
            document.getElementById('summaryDuration').textContent = duration + ' min';
            document.getElementById('summaryTotal').textContent = '€' + price;
        }

        function renderCalendar() {
            const grid = document.getElementById('calendarGrid');
            grid.innerHTML = '';
            const days = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
            days.forEach(d => grid.innerHTML += `<div class="day-header">${d}</div>`);

            const firstDay = new Date(currentYear, currentMonth, 1);
            const lastDay = new Date(currentYear, currentMonth + 1, 0);
            let startDay = firstDay.getDay() || 7;

            for (let i = 1; i < startDay; i++) grid.innerHTML += '<div class="day-cell disabled"></div>';

            const today = new Date();
            for (let i = 1; i <= lastDay.getDate(); i++) {
                const date = new Date(currentYear, currentMonth, i);
                const isPast = date < today;
                const isToday = date.toDateString() === today.toDateString();
                const isSelected = selectedDate && selectedDate.toDateString() === date.toDateString();

                grid.innerHTML += `<div class="day-cell ${isPast ? 'disabled' : ''} ${isToday ? 'today' : ''} ${isSelected ? 'selected' : ''}" onclick="${isPast ? '' : 'selectDate(this, ' + i + ')'}">${i}</div>`;
            }

            document.getElementById('monthYear').textContent = months[currentMonth] + ' ' + currentYear;
        }

        function changeMonth(delta) {
            currentMonth += delta;
            if (currentMonth < 0) { currentMonth = 11; currentYear--; }
            if (currentMonth > 11) { currentMonth = 0; currentYear++; }
            renderCalendar();
        }

        function selectDate(el, day) {
            document.querySelectorAll('.day-cell').forEach(d => d.classList.remove('selected'));
            el.classList.add('selected');
            selectedDate = new Date(currentYear, currentMonth, day);
            document.getElementById('summaryDate').textContent = day + ' ' + months[currentMonth] + ' ' + currentYear;
            updateStep(2);
        }

        function selectTime(el, time) {
            if (el.classList.contains('disabled')) return;
            document.querySelectorAll('.time-slot').forEach(t => t.classList.remove('selected'));
            el.classList.add('selected');
            selectedTime = time;
            document.getElementById('summaryTime').textContent = time;
            updateStep(3);
        }

        function updateStep(step) {
            document.querySelectorAll('.step').forEach((s, i) => {
                s.classList.remove('active', 'completed');
                if (i < step) s.classList.add('completed');
                if (i === step) s.classList.add('active');
            });
        }

        function confirmBooking() {
            if (!selectedDate || !selectedTime) {
                alert('Veuillez sélectionner une date et un horaire');
                return;
            }
            window.location.href = '/demo/plateforme-booking/confirmation';
        }

        renderCalendar();
        gsap.from('.section', { y: 30, opacity: 0, duration: 0.6, stagger: 0.15, ease: 'power2.out' });
    </script>
</body>
</html>
