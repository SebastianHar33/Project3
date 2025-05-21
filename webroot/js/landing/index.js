document.addEventListener('DOMContentLoaded', function() {
    // Handle anchor scrolling from URL
    function handleAnchorScroll() {
        // Get hash value from URL (content after #)
        const hash = window.location.hash;
        
        // If hash exists and is not empty
        if (hash && hash.length > 1) {
            // Remove # to get pure ID
            const targetId = hash.substring(1);
            
            // Find target element
            const targetElement = document.getElementById(targetId);
            
            // If target element is found, scroll to it
            if (targetElement) {
                // Give browser some time to fully load the page, then scroll
                setTimeout(function() {
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }, 100);
            }
        }
    }
    
    // Handle anchor when page loads
    handleAnchorScroll();
    
    // Also handle when URL hash changes
    window.addEventListener('hashchange', handleAnchorScroll);
    
    // Add click events to navigation links for smooth scrolling
    const navLinks = document.querySelectorAll('a[href^="#"]');
    navLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            // Get target ID (without #)
            const targetId = this.getAttribute('href').substring(1);
            
            // If ID is not empty
            if (targetId) {
                const targetElement = document.getElementById(targetId);
                
                // If target element is found
                if (targetElement) {
                    e.preventDefault(); // Prevent default navigation
                    
                    // Smooth scroll to target
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    
                    // Update URL without navigation
                    window.history.pushState(null, null, '#' + targetId);
                }
            }
        });
    });
}); 