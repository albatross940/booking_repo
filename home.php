<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Royal B&B - Your Regal Retreat</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Slideshow and Parallax Styles */
    .hero-section {
      position: relative;
      height: 100vh;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-align: center;
    }
    .slideshow-bg {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-size: cover;
      background-position: center;
      transition: opacity 1.5s ease-in-out;
      opacity: 0;
    }
    .slideshow-bg.active {
      opacity: 1;
    }
    .overlay {
      position: relative;
      z-index: 10;
      background: rgba(0, 0, 0, 0.55);
      padding: 2.5rem;
      border-radius: 1.25rem;
      max-width: 90%;
    }
    /* Animations */
    @keyframes fadeInUp {
      from { transform: translateY(50px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }
    @keyframes pulseGlow {
      0% { transform: scale(1); box-shadow: 0 0 0 rgba(201, 151, 80, 0.4); }
      50% { transform: scale(1.05); box-shadow: 0 0 25px rgba(201, 151, 80, 0.85); }
      100% { transform: scale(1); box-shadow: 0 0 0 rgba(201, 151, 80, 0.4); }
    }
    .animate-fade-in-up {
      animation: fadeInUp 1s ease-out forwards;
    }
    .animate-pulse-glow {
      animation: pulseGlow 2s infinite;
    }
    /* Parallax Effect */
    .parallax-text {
      transform: translateZ(0);
    }
    /* Custom Font for Regal Look */
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500&display=swap');
    .font-playfair {
      font-family: 'Playfair Display', serif;
    }
    .font-sans {
      font-family: 'Poppins', sans-serif;
    }
    /* Small font improvements */
    .small-text {
      font-size: 1rem;           /* more balanced size */
      letter-spacing: 0.5px;     /* spacing for elegance */
      line-height: 1.8;          /* better readability */
      color: #e5e5e5;            /* softer than pure white */
    }
    .highlight {
      color: #facc15;            /* golden yellow */
      font-weight: 500;
      letter-spacing: 1px;
    }
  </style>
</head>
<body class="min-h-screen bg-gray-900">
  <section class="hero-section">
    <!-- Slideshow Backgrounds -->
    <div class="slideshow-bg active" style="background-image: url('https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');"></div>
    <div class="slideshow-bg" style="background-image: url('https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');"></div>
    <div class="slideshow-bg" style="background-image: url('https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');"></div>
    
    <!-- Content -->
    <div class="overlay max-w-4xl mx-auto">
      <h1 class="text-4xl md:text-6xl lg:text-7xl font-playfair font-bold mb-6 parallax-text animate-fade-in-up text-yellow-200" style="animation-delay: 0.2s;">
        Royal B&B: Where Elegance Meets Comfort
      </h1>
      <p class="small-text mb-8 parallax-text animate-fade-in-up font-sans" style="animation-delay: 0.4s;">
        Indulge in timeless <span class="highlight">luxury</span>, exquisite comfort, and an unforgettable stay.  
        Welcome to <span class="highlight">Royal B&B</span>, your regal retreat.
      </p>
      <a href="index.php" class="inline-block bg-gradient-to-r from-yellow-600 to-amber-800 text-white font-bold text-lg px-8 py-4 rounded-full hover:from-yellow-700 hover:to-amber-900 transition-all duration-300 animate-fade-in-up animate-pulse-glow font-sans tracking-wide uppercase" style="animation-delay: 0.6s;">
        Begin Your Royal Experience
      </a>
    </div>
  </section>

  <script>
    // Slideshow Logic
    const slides = document.querySelectorAll('.slideshow-bg');
    let currentSlide = 0;

    function nextSlide() {
      slides[currentSlide].classList.remove('active');
      currentSlide = (currentSlide + 1) % slides.length;
      slides[currentSlide].classList.add('active');
    }

    setInterval(nextSlide, 5000); // Change slide every 5 seconds

    // Parallax Effect on Scroll
    window.addEventListener('scroll', () => {
      const parallaxElements = document.querySelectorAll('.parallax-text');
      parallaxElements.forEach(el => {
        const offset = window.scrollY * 0.15;
        el.style.transform = `translateY(${offset}px)`;
      });
    });
  </script>
</body>
</html>
