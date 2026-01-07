@props(['title' => 'Questions Fréquentes'])

<div class="faq-section">
    <div class="faq-header">
        <div class="code-header-line">
            <span class="line-number">1</span>
            <span class="code-comment">// FAQ</span>
        </div>
        <h2 class="faq-title">{{ $title }}</h2>
    </div>

    <div class="faq-list">
        <!-- Question 1 -->
        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
                <span>Quels sont vos délais de réalisation ?</span>
                <svg class="faq-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    <p>Les délais varient selon le type de projet :</p>
                    <ul>
                        <li><strong>Site vitrine:</strong> 3 jours garantis</li>
                        <li><strong>E-commerce:</strong> Sur devis (selon complexité)</li>
                        <li><strong>SaaS / Application:</strong> Sur devis (selon fonctionnalités)</li>
                        <li><strong>Automatisation:</strong> Sur devis</li>
                    </ul>
                    <p>Je fournis toujours un planning détaillé avant de commencer et je respecte les échéances convenues.</p>
                </div>
            </div>
        </div>

        <!-- Question 2 -->
        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
                <span>Acceptez-vous les projets à budget limité ?</span>
                <svg class="faq-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    <p>Oui, absolument ! Je comprends que chaque projet a ses contraintes budgétaires.</p>
                    <p>Je peux proposer :</p>
                    <ul>
                        <li>Une approche par phases (MVP d'abord, puis évolutions)</li>
                        <li>Des solutions adaptées à votre budget</li>
                        <li>Un développement progressif pour étaler les coûts</li>
                    </ul>
                    <p>Discutons de vos besoins et trouvons la meilleure solution ensemble.</p>
                </div>
            </div>
        </div>

        <!-- Question 3 -->
        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
                <span>Proposez-vous la maintenance après livraison ?</span>
                <svg class="faq-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    <p>Oui, je propose des forfaits de maintenance mensuelle :</p>
                    <ul>
                        <li><strong>Basique (15€/mois):</strong> Hébergement gratuit, mises à jour de sécurité, monitoring 24/7, support par email</li>
                        <li><strong>Premium (39€/mois):</strong> Tout du Basique + nom de domaine gratuit + hébergement optimisé + support WhatsApp prioritaire + backups quotidiens</li>
                    </ul>
                    <p>De plus, tous mes projets incluent <strong>1 mois d'assistance hébergement gratuite</strong> après la livraison.</p>
                </div>
            </div>
        </div>

        <!-- Question 4 -->
        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
                <span>Puis-je modifier le site moi-même après livraison ?</span>
                <svg class="faq-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    <p>Oui, absolument ! Tous mes projets incluent :</p>
                    <ul>
                        <li>Un panel d'administration intuitif</li>
                        <li>Une documentation claire</li>
                        <li>Le code source complet</li>
                        <li>Support initial pour la prise en main</li>
                    </ul>
                    <p>Vous serez autonome pour gérer le contenu, les produits, et les fonctionnalités de base.</p>
                </div>
            </div>
        </div>

        <!-- Question 5 -->
        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
                <span>Travaillez-vous avec des clients à l'international ?</span>
                <svg class="faq-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    <p>Je travaille principalement avec des clients français.</p>
                    <p>Je communique en <strong>français</strong>.</p>
                    <p>Communication flexible via email et WhatsApp (messages vocaux ou appels selon votre préférence).</p>
                </div>
            </div>
        </div>

        <!-- Question 6 -->
        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
                <span>Comment se déroule un projet type ?</span>
                <svg class="faq-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    <p>Voici mon processus standard :</p>
                    <ol>
                        <li><strong>Échange WhatsApp gratuit</strong> (messages vocaux ou appels selon votre préférence) - Comprendre vos besoins</li>
                        <li><strong>Devis détaillé</strong> - Proposition avec planning et tarification</li>
                        <li><strong>Acompte</strong> (30%) - Lancement officiel du projet</li>
                        <li><strong>Développement</strong> - Sprints avec points réguliers</li>
                        <li><strong>Livraison</strong> - Documentation, mise en production</li>
                        <li><strong>Paiement final</strong> (70%) - Après validation complète</li>
                    </ol>
                    <p>Communication transparente à chaque étape !</p>
                </div>
            </div>
        </div>

        <!-- Question 7 -->
        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
                <span>Quelles technologies utilisez-vous ?</span>
                <svg class="faq-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    <p>Je travaille avec un stack moderne et éprouvé :</p>
                    <ul>
                        <li><strong>Backend:</strong> Laravel, Node.js, Python</li>
                        <li><strong>Frontend:</strong> React, Vue.js, Tailwind CSS, HTML5, CSS3</li>
                        <li><strong>Databases:</strong> MySQL, PostgreSQL, SQLite</li>
                        <li><strong>APIs:</strong> REST, GraphQL, intégrations tierces</li>
                        <li><strong>Hébergement:</strong> Railway, Vercel, AWS, selon vos besoins</li>
                        <li><strong>Paiements:</strong> Stripe, PayPal</li>
                    </ul>
                    <p>Je choisis les technologies les plus adaptées à votre projet.</p>
                </div>
            </div>
        </div>

        <!-- Question 8 -->
        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
                <span>Offrez-vous une garantie ?</span>
                <svg class="faq-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    <p>Oui, tous mes projets incluent :</p>
                    <ul>
                        <li><strong>1 mois d'assistance hébergement gratuite</strong> après livraison</li>
                        <li>Code testé et de qualité professionnelle</li>
                        <li>Documentation complète</li>
                        <li>Support initial pour la prise en main</li>
                    </ul>
                    <p>Ma priorité est votre satisfaction à long terme.</p>
                </div>
            </div>
        </div>

        <!-- Question 9 -->
        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
                <span>Puis-je voir des exemples de votre travail ?</span>
                <svg class="faq-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    <p>Bien sûr ! Consultez ma <a href="{{ route('projets') }}" style="color: #ff4d00; text-decoration: underline;">section Projets</a> qui présente mes réalisations.</p>
                    <p>Certains projets clients sont confidentiels, mais je peux partager des screenshots ou organiser une présentation via WhatsApp.</p>
                    <p>Mon portfolio inclut notamment :</p>
                    <ul>
                        <li>Un e-commerce de luxe (parfumerie premium)</li>
                        <li>Des SaaS fonctionnels</li>
                        <li>Des outils d'automatisation avec IA</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Question 10 -->
        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
                <span>Comment gérez-vous les changements en cours de projet ?</span>
                <svg class="faq-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    <p>Je comprends que les besoins peuvent évoluer en cours de route :</p>
                    <ul>
                        <li><strong>Changements mineurs:</strong> Inclus dans le forfait initial</li>
                        <li><strong>Changements majeurs:</strong> Devis additionnel après discussion</li>
                    </ul>
                    <p>Communication transparente et documentation de tous les changements pour éviter les malentendus.</p>
                    <p>L'objectif est toujours de livrer le produit qui correspond réellement à vos besoins, même s'ils évoluent.</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .faq-section {
        margin: 60px 0;
    }

    .faq-header {
        text-align: center;
        margin-bottom: 50px;
    }
    .faq-header .code-header-line {
        display: inline-flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 16px;
        font-family: 'JetBrains Mono', monospace;
    }
    .faq-header .line-number {
        color: #444;
        font-size: 14px;
    }
    .faq-header .code-comment {
        color: #6a9955;
        font-size: 14px;
    }
    .faq-title {
        font-size: clamp(2rem, 4vw, 2.5rem);
        font-weight: 700;
        color: #ff4d00;
    }

    .faq-list {
        max-width: 900px;
        margin: 0 auto;
    }

    .faq-item {
        background: linear-gradient(135deg, #111 0%, #0d0d0d 100%);
        border: 1px solid #1a1a1a;
        border-radius: 12px;
        margin-bottom: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .faq-item:hover {
        border-color: #2a2a2a;
    }
    .faq-item.active {
        border-color: #ff4d00;
    }

    .faq-question {
        width: 100%;
        padding: 20px 24px;
        background: none;
        border: none;
        color: #fff;
        font-size: 1.1rem;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        transition: color 0.3s ease;
    }
    .faq-question:hover {
        color: #ff4d00;
    }

    @media (max-width: 768px) {
        .faq-question {
            padding: 16px 18px;
            font-size: 1rem;
            gap: 12px;
        }
    }

    @media (max-width: 480px) {
        .faq-question {
            padding: 14px 14px;
            font-size: 0.95rem;
            gap: 10px;
        }
    }

    .faq-icon {
        width: 24px;
        height: 24px;
        color: #ff4d00;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    @media (max-width: 480px) {
        .faq-icon {
            width: 20px;
            height: 20px;
        }
    }
    .faq-item.active .faq-icon {
        transform: rotate(180deg);
    }

    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
    }
    .faq-item.active .faq-answer {
        max-height: 1000px;
    }

    .faq-answer-content {
        padding: 0 24px 24px 24px;
        color: #d4d4d4;
        font-size: 15px;
        line-height: 1.7;
    }

    @media (max-width: 768px) {
        .faq-answer-content {
            padding: 0 18px 18px 18px;
            font-size: 14px;
        }
    }

    @media (max-width: 480px) {
        .faq-answer-content {
            padding: 0 14px 14px 14px;
            font-size: 13px;
        }
    }
    .faq-answer-content p {
        margin-bottom: 12px;
    }
    .faq-answer-content p:last-child {
        margin-bottom: 0;
    }
    .faq-answer-content ul,
    .faq-answer-content ol {
        margin: 12px 0;
        padding-left: 24px;
    }
    .faq-answer-content li {
        margin-bottom: 8px;
        color: #d4d4d4;
    }
    .faq-answer-content strong {
        color: #ff4d00;
    }
</style>
@endpush

@push('scripts')
<script>
function toggleFaq(button) {
    const faqItem = button.closest('.faq-item');
    const wasActive = faqItem.classList.contains('active');

    // Close all FAQs
    document.querySelectorAll('.faq-item').forEach(item => {
        item.classList.remove('active');
    });

    // Open clicked FAQ if it wasn't already open
    if (!wasActive) {
        faqItem.classList.add('active');
    }
}
</script>
@endpush
