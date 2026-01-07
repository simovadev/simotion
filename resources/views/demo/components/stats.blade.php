@props([
    'stats' => []
])

<section class="demo-stats">
    <div class="demo-container">
        <div class="stats-grid">
            @foreach($stats as $stat)
            <div class="stat-item">
                <div class="stat-value" data-value="{{ $stat['value'] }}">0</div>
                <div class="stat-suffix">{{ $stat['suffix'] ?? '' }}</div>
                <div class="stat-label">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    .demo-stats {
        background: linear-gradient(135deg, var(--demo-accent) 0%, color-mix(in srgb, var(--demo-accent) 80%, black) 100%);
        padding: 80px 2rem;
        position: relative;
        overflow: hidden;
    }

    .demo-stats::before {
        content: '';
        position: absolute;
        inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 3rem;
        position: relative;
        z-index: 1;
    }

    .stat-item {
        text-align: center;
        color: white;
    }

    .stat-value {
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 800;
        line-height: 1;
        display: inline;
    }

    .stat-suffix {
        font-size: clamp(1.5rem, 3vw, 2.5rem);
        font-weight: 700;
        display: inline;
        margin-left: 0.25rem;
    }

    .stat-label {
        margin-top: 0.75rem;
        font-size: 1rem;
        opacity: 0.9;
        font-weight: 500;
    }

    @media (max-width: 1024px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 640px) {
        .stats-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .demo-stats {
            padding: 60px 1rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statValues = document.querySelectorAll('.stat-value');

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    const targetValue = parseInt(element.dataset.value);
                    animateCounter(element, targetValue);
                    observer.unobserve(element);
                }
            });
        }, { threshold: 0.5 });

        statValues.forEach(stat => observer.observe(stat));

        function animateCounter(element, target) {
            const duration = 2000;
            const startTime = performance.now();

            function update(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const easeOut = 1 - Math.pow(1 - progress, 3);
                const current = Math.floor(easeOut * target);

                element.textContent = current.toLocaleString('fr-FR');

                if (progress < 1) {
                    requestAnimationFrame(update);
                }
            }

            requestAnimationFrame(update);
        }
    });
</script>
