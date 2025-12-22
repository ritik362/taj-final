  gsap.registerPlugin(ScrollTrigger);

        // Dropdown menu functionality
        function toggleDropdown(event) {
            event.preventDefault();
            const dropdown = event.target.closest('.dropdown');
            const content = dropdown.querySelector('.dropdown-content');
            content.classList.toggle('show');
        }

        window.onclick = function (event) {
            if (!event.target.matches('.dropdown a')) {
                const dropdowns = document.getElementsByClassName("dropdown-content");
                for (let i = 0; i < dropdowns.length; i++) {
                    const openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }

        document.addEventListener("DOMContentLoaded", () => {
            // Animation for the main banner and header
            gsap.from(".header", { y: -100, opacity: 0, duration: 1, ease: "power2.out" });
            gsap.from(".text-section > *", {
                opacity: 0,
                y: 20,
                duration: 1,
                delay: 0.5,
                stagger: 0.2,
                ease: "power2.out"
            });
            gsap.from(".img-animated", {
                opacity: 0,
                scale: 0.8,
                duration: 1.5,
                delay: 1.2,
                stagger: 0.1,
                ease: "back.out(1.7)"
            });
// main banner
        const wrapper = document.querySelector('.carousel-wrapper');
        const items = document.querySelectorAll('.carousel-item');
        const totalItems = items.length;
        let currentIndex = 0;
        let autoPlayInterval;

        function animateItem(index) {
            // Animate the main wrapper to slide to the correct position
            gsap.to(wrapper, {
                duration: 2.5, // Increased duration for a slower transition
                x: -index * (100 / totalItems) + '%',
                ease: "power2.inOut"
            });

            // Animate the scale of each image
            items.forEach((item, i) => {
                const image = item.querySelector('.carousel-image');
                if (i === index) {
                    // Zoom in on the active image
                    gsap.to(image, {
                        duration: 2.5, // Increased duration for a slower zoom
                        scale: 1.0,
                        ease: "power2.inOut"
                    });
                } else {
                    // Zoom out on the other images
                    gsap.to(image, {
                        duration: 3.5, // Increased duration for a slower zoom
                        scale: 2.15,
                        ease: "power2.inOut"
                    });
                }
            });
        }

        window.nextItem = function() {
            currentIndex = (currentIndex + 1) % totalItems;
            animateItem(currentIndex);
        };

        window.prevItem = function() {
            currentIndex = (currentIndex - 1 + totalItems) % totalItems;
            animateItem(currentIndex);
        };

        // Autoplay functionality
        function startAutoplay() {
            autoPlayInterval = setInterval(() => {
                nextItem();
            }, 5000); // Increased interval to match the longer animation
        }

        // Stop autoplay on hover to allow user interaction
        const carouselContainer = document.querySelector('.carousel-container');
        carouselContainer.addEventListener('mouseenter', () => clearInterval(autoPlayInterval));
        carouselContainer.addEventListener('mouseleave', startAutoplay);

        // Initial setup
        window.onload = function() {
            animateItem(0); // Start the animation on window load.
            startAutoplay();
        };
            // Auto-scrolling animation for the image banner
            const container = document.querySelector(".image-row-container");
            const height = container.scrollHeight / 2;

            gsap.to(container, {
                y: -height,
                ease: "none",
                repeat: -1,
                duration: 20,
                modifiers: {
                    y: (y) => {
                        return parseFloat(y) % (height) + "px";
                    }
                }
            });

            // GSAP counting animation for stats section
            gsap.utils.toArray(".stat-item h3").forEach(valueEl => {
                let endValue = parseFloat(valueEl.textContent.replace(/[k+]/g, ''));
                const isK = valueEl.textContent.includes('k');
                const isPlus = valueEl.textContent.includes('+');

                if (isK) {
                    endValue = endValue * 1000;
                }

                gsap.fromTo(valueEl,
                    { innerText: 0 },
                    {
                        innerText: endValue,
                        duration: 2,
                        ease: "power1.out",
                        snap: { innerText: 1 },
                        scrollTrigger: {
                            trigger: valueEl,
                            start: "top 80%",
                            once: true,
                        },
                        onUpdate: function () {
                            let displayValue = Math.round(this.targets()[0].innerText);
                            if (isK) {
                                displayValue = (displayValue / 1000).toFixed(1) + 'k';
                                if (displayValue.endsWith('.0k')) {
                                    displayValue = displayValue.slice(0, -3) + 'k';
                                }
                            }
                            if (isPlus) {
                                displayValue += '+';
                            }
                            this.targets()[0].innerText = displayValue;
                        }
                    }
                );
            });

            // IntersectionObserver for the general fade-in sections
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.2
            };

            const observerCallback = (entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            };

            const observer = new IntersectionObserver(observerCallback, observerOptions);
            const sectionsToAnimate = document.querySelectorAll('.fade-in, .image-fade-in');

            sectionsToAnimate.forEach(section => {
                observer.observe(section);
            });

            // GSAP ScrollTrigger to fade in side icons after the banner
            gsap.to(".side-icons, .google-rating-widget", {
                opacity: 1,
                visibility: "visible",
                pointerEvents: "auto",
                duration: 0.5,
                ease: "power2.out",
                scrollTrigger: {
                    trigger: ".banner-container",
                    start: "bottom center",
                    toggleActions: "play none none reverse",
                }
            });
        });

            // GSAP animation for product cards
            gsap.from(".product-card", {
                y: 50,
                opacity: 0,
                stagger: 0.1,
                ease: "power2.out",
                scrollTrigger: {
                    trigger: ".featured-products-section",
                    start: "top 80%",
                    toggleActions: "play none none none"
                }
            });

            // Product Slider functionality
            const productList = document.getElementById('productList');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const scrollDistance = 350; // Distance to scroll
            let autoScrollInterval;

            const startAutoScroll = () => {
                autoScrollInterval = setInterval(() => {
                    if (productList.scrollLeft + productList.clientWidth >= productList.scrollWidth) {
                        productList.scrollLeft = 0;
                    } else {
                        productList.scrollLeft += scrollDistance;
                    }
                }, 3000);
            };

            const resetAutoScroll = () => {
                clearInterval(autoScrollInterval);
                startAutoScroll();
            };

            prevBtn.addEventListener('click', () => {
                productList.scrollLeft -= scrollDistance;
                resetAutoScroll();
            });

            nextBtn.addEventListener('click', () => {
                productList.scrollLeft += scrollDistance;
                resetAutoScroll();
            });
            
            startAutoScroll();
    ;

        function toggleDropdown(event) {
            event.preventDefault();
            document.getElementById("myDropdown").classList.toggle("show");
        }

        window.onclick = function(event) {
            if (!event.target.matches('.dropdown a')) {
                const dropdowns = document.getElementsByClassName("dropdown-content");
                for (let i = 0; i < dropdowns.length; i++) {
                    const openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }

        // our specialization

         gsap.registerPlugin(ScrollTrigger);
        document.addEventListener("DOMContentLoaded", () => {
            // IntersectionObserver for the fade-in sections
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.2
            };

            const observerCallback = (entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            };

            const observer = new IntersectionObserver(observerCallback, observerOptions);
            const sectionsToAnimate = document.querySelectorAll('.fade-in');

            sectionsToAnimate.forEach(section => {
                observer.observe(section);
            });
        });

        // precisio
         gsap.registerPlugin(ScrollTrigger);

            function wrapCharacters(selector) {
                const elements = document.querySelectorAll(selector);
                elements.forEach(el => {
                    let content = el.textContent.trim();
                    let newContent = '';
                    for (let i = 0; i < content.length; i++) {
                        newContent += `<span>${content[i] === ' ' ? '&nbsp;' : content[i]}</span>`;
                    }
                    el.innerHTML = newContent;
                });
            }

            function setupPrecisionSectionAnimation() {
                wrapCharacters('.title, .paragraph');

                const tl = gsap.timeline({
                    scrollTrigger: {
                        trigger: ".precision-section",
                        start: "top center",
                        toggleActions: "play reverse play reverse",
                    }
                });

                tl.from(".gsap-img", {
                    x: 100,
                    opacity: 0,
                    duration: 1,
                    ease: "power2.out",
                });

                tl.from(".title span", {
                    y: 50,
                    opacity: 0,
                    duration: 0.5,
                    stagger: 0.05,
                    ease: "power2.out",
                }, "-=0.8");

                tl.from(".paragraph span", {
                    y: 50,
                    opacity: 0,
                    duration: 0.5,
                    stagger: 0.02,
                    ease: "power2.out",
                }, "-=0.4");
            }
            setupPrecisionSectionAnimation();
        ;

        // product specilization

       // GSAP and ScrollTrigger setup
        gsap.registerPlugin(ScrollTrigger);

        document.addEventListener('DOMContentLoaded', () => {
            const tabButtons = document.querySelectorAll('.tab-btn');
            const tabContents = document.querySelectorAll('.tab-content');

            // Tab functionality
            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    tabContents.forEach(content => content.classList.remove('active'));

                    button.classList.add('active');

                    const tabId = button.getAttribute('data-tab');
                    const targetContent = document.getElementById(tabId);
                    if (targetContent) {
                        targetContent.classList.add('active');
                        gsap.fromTo(targetContent, { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.5, ease: "power2.out" });
                    }
                });
            });

            // Initial animation for the first tab content
            if (tabContents[0]) {
                gsap.fromTo(tabContents[0], { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.5, ease: "power2.out" });
            }

            // GSAP Scroll Animation
            gsap.from('.spec-tabs', {
                opacity: 0,
                y: 50,
                duration: 1,
                ease: "power3.out",
                scrollTrigger: {
                    trigger: '.spec-tabs',
                    start: 'top 80%',
                    toggleActions: 'play none none none'
                }
            });
        });

        // testimonial

        // review

         // New section for the Review Carousel
    const reviews = [
        "\"Working with this team has been an absolute pleasure. Their attention to detail and creative solutions are second to none.\"",
        "\"I'm thoroughly impressed with the quality and speed of their work. They exceeded all our expectations.\"",
        "\"The end result was exactly what we were looking for and more. A truly professional and talented group.\""
    ];
    let currentReviewIndex = 0;
    const reviewTextElement = document.getElementById('review-text');
    const reviewScrollLeftBtn = document.getElementById('review-scroll-left');
    const reviewScrollRightBtn = document.getElementById('review-scroll-right');

    const updateReview = () => {
        // Fade out the text
        reviewTextElement.style.opacity = 0;
        
        // After the fade-out, change the text and fade it back in
        setTimeout(() => {
            reviewTextElement.textContent = reviews[currentReviewIndex];
            reviewTextElement.style.opacity = 1;
        }, 500); // This should match the CSS transition duration
    };

    // Auto-slide functionality
    const slideInterval = 5000; // Change review every 5 seconds
    let autoSlideTimer;

    const startAutoSlide = () => {
        // Clear any existing timers to prevent them from stacking
        clearInterval(autoSlideTimer);
        autoSlideTimer = setInterval(() => {
            currentReviewIndex = (currentReviewIndex + 1) % reviews.length;
            updateReview();
        }, slideInterval);
    };

    // Restart the auto-slide timer after a manual interaction
    const restartAutoSlide = () => {
        clearInterval(autoSlideTimer);
        // Start a new timer after a delay to allow the user to read the review
        setTimeout(startAutoSlide, slideInterval / 2); 
    };

    // Add event listeners for manual navigation
    if (reviewScrollLeftBtn && reviewScrollRightBtn && reviewTextElement) {
        reviewScrollLeftBtn.addEventListener('click', () => {
            currentReviewIndex = (currentReviewIndex - 1 + reviews.length) % reviews.length;
            updateReview();
            restartAutoSlide();
        });
        
        reviewScrollRightBtn.addEventListener('click', () => {
            currentReviewIndex = (currentReviewIndex + 1) % reviews.length;
            updateReview();
            restartAutoSlide();
        });

        // Start the initial auto-slide
        startAutoSlide();
    }

     document.addEventListener('DOMContentLoaded', () => {
            // FAQ Accordion Functionality
            const faqItems = document.querySelectorAll('.faq-item');
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');
                question.addEventListener('click', () => {
                    item.classList.toggle('active');
                });
            });

            // GSAP Animations
            gsap.registerPlugin(ScrollTrigger);

            // FAQ Items Fade In
            gsap.from(".faq-item", {
                scrollTrigger: {
                    trigger: ".faq-container",
                    start: "top 80%",
                    toggleActions: "play none none none"
                },
                opacity: 0,
                y: 50,
                stagger: 0.2,
                duration: 0.6,
                ease: "power2.out"
            });
        });

        
