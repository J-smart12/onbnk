  document.addEventListener('DOMContentLoaded', function() {
            const animatedElements = document.querySelectorAll('.animate-on-scroll');
            
            // Create intersection observer with mobile-optimized settings
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        // Element is entering viewport
                        entry.target.classList.add('animated');
                    } else {
                        // Element is leaving viewport - remove class to reset animation
                        entry.target.classList.remove('animated');
                        
                        // Force reflow to allow re-animation
                        void entry.target.offsetWidth;
                    }
                });
            }, {
                threshold: 0.1, // Lower threshold for mobile
                rootMargin: window.innerWidth < 768 ? '0px 0px -50px 0px' : '0px 0px -100px 0px' // Mobile-optimized margins
            });

            // Observe all elements
            animatedElements.forEach(el => {
                observer.observe(el);
            });

            // Check initial state for elements already in view
            function checkInitialState() {
                animatedElements.forEach(el => {
                    const rect = el.getBoundingClientRect();
                    const windowHeight = window.innerHeight || document.documentElement.clientHeight;
                    const isVisible = rect.top <= windowHeight * 0.8 && rect.bottom >= 0;
                    
                    if (isVisible) {
                        el.classList.add('animated');
                    }
                });
            }
            
            // Run on page load and resize
            checkInitialState();
            window.addEventListener('resize', checkInitialState);
        });