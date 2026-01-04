document.addEventListener("DOMContentLoaded", function () {
    const observerOptions = {
      root: null,
      rootMargin: "0px",
      threshold: 0.15 // Trigger when 15% of the element is visible
    };
  
    const observer = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
          observer.unobserve(entry.target); // Configure to animate only once
        }
      });
    }, observerOptions);
  
    const sections = document.querySelectorAll(".animate-on-scroll");
    sections.forEach((section) => {
      observer.observe(section);
    });

    // Parallax Effect Logic
    const parallaxImages = document.querySelectorAll(".parallax-bg");
    
    window.addEventListener("scroll", () => {
      const scrollY = window.pageYOffset;
      
      parallaxImages.forEach((img) => {
        const parent = img.parentElement.parentElement;
        if (!parent) return; // Guard clause
        
        const parentTop = parent.offsetTop;
        const parentHeight = parent.offsetHeight;
        
        // Speed Factors
        const heroSpeed = 0.7; // Much faster for Hero
        const normalSpeed = 0.5; // Moderate for others
        
        // Check if it's the Hero Section (usually top 0)
        // We can also check by ID if needed, but offsetTop 0 is reliable for Hero
        if (parentTop < 100) { 
           // Move down as we scroll down
           img.style.transform = `translateY(${scrollY * heroSpeed}px) scale(1.2)`;
        } else {
           // For other sections (like Camping)
           // Calculate offset relative to viewport entrance
           // (scrollY + windowHeight) > parentTop AND scrollY < (parentTop + parentHeight)
           const sectionOffset = scrollY - parentTop;
           img.style.transform = `translateY(${sectionOffset * normalSpeed}px) scale(1.2)`;
        }
      });
    });
  });
