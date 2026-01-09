/**
 * Projects Pagination Component
 * Handles "Load More" functionality for project cards
 * Shows 9 projects initially, then loads 9 more on button click
 */

export function initProjectsPagination() {
    const projectsGrid = document.querySelector('.projects-grid');
    const loadMoreBtn = document.getElementById('load-more-projects');

    if (!projectsGrid || !loadMoreBtn) return;

    const projectCards = Array.from(projectsGrid.querySelectorAll('.project-card'));
    const itemsPerPage = 9;
    let currentPage = 1;

    // Hide all cards initially
    projectCards.forEach(card => {
        card.style.display = 'none';
    });

    function showProjects() {
        const start = 0;
        const end = currentPage * itemsPerPage;
        const visibleCards = projectCards.slice(start, end);

        // Show cards with animation
        visibleCards.forEach((card, index) => {
            card.style.display = 'block';

            // Trigger reflow for animation
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';

            setTimeout(() => {
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 50);
        });

        // Hide button if all cards are visible
        if (end >= projectCards.length) {
            loadMoreBtn.style.display = 'none';
        } else {
            loadMoreBtn.style.display = 'inline-flex';

            // Update button text with remaining count
            const remaining = projectCards.length - end;
            const btnText = loadMoreBtn.querySelector('.btn-text');
            if (btnText) {
                btnText.textContent = `Voir plus (${remaining} restants)`;
            }
        }
    }

    // Load more button click handler
    loadMoreBtn.addEventListener('click', () => {
        currentPage++;
        showProjects();

        // Smooth scroll to first new card
        const firstNewCardIndex = (currentPage - 1) * itemsPerPage;
        if (projectCards[firstNewCardIndex]) {
            setTimeout(() => {
                projectCards[firstNewCardIndex].scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }, 100);
        }
    });

    // Initial display
    showProjects();
}
