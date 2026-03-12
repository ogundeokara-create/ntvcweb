<?php include 'includes/header.php'; ?>

<!-- Hero Carousel -->
<section class="carousel">
  <div class="slides" id="slides">
    <div class="slide" style="background-image:url('assets/images/campus.jpg')">
      <h1>Modern Campus Facilities</h1>
      <p>Explore our state-of-the-art learning environment.</p>
      <button class="btn">Learn More</button>
    </div>
    <div class="slide" style="background-image:url('assets/images/labs.jpg')">
      <h1>Hands-On Learning</h1>
      <p>Students gaining practical skills in labs.</p>
      <button class="btn">Apply Now</button>
    </div>
    <div class="slide" style="background-image:url('assets/images/graduation.jpg')">
      <h1>Graduation Ceremony</h1>
      <p>Celebrating student success and achievement.</p>
      <button class="btn">Join Us</button>
    </div>
  </div>

  <div class="carousel-nav" id="carouselNav">
    <div class="dot active" data-index="0"></div>
    <div class="dot" data-index="1"></div>
    <div class="dot" data-index="2"></div>
  </div>
</section>

<!-- Featured Highlights -->
<section class="cards">
  <div class="card">
    <h3>Modern Facilities</h3>
    <p>State-of-the-art classrooms, labs, and libraries for a comprehensive learning experience.</p>
  </div>
  <div class="card">
    <h3>Expert Faculty</h3>
    <p>Highly qualified lecturers and industry professionals guiding every student.</p>
  </div>
  <div class="card">
    <h3>Industry Partnerships</h3>
    <p>Collaborations with top organizations for internships and career growth.</p>
  </div>
  <div class="card">
    <h3>Student Support</h3>
    <p>Comprehensive guidance and mentoring programs to support student success.</p>
  </div>
</section>

<!-- Upcoming Events -->
<section class="events">
  <h2>Upcoming Events</h2>
  <div class="events-grid">
    <div class="event-card">
      <h3>Orientation Day</h3>
      <p>March 20, 2026 | Main Hall</p>
    </div>
    <div class="event-card">
      <h3>Career Fair</h3>
      <p>April 5, 2026 | Auditorium</p>
    </div>
    <div class="event-card">
      <h3>Graduation Ceremony</h3>
      <p>June 15, 2026 | Stadium</p>
    </div>
    <div class="event-card">
      <h3>Tech Innovation Week</h3>
      <p>Aug 10, 2026 | ICT Center</p>
    </div>
  </div>
</section>

<!-- Blog / News -->
<section class="blog">
  <h2>Latest News</h2>
  <div class="blog-grid">
    <div class="blog-card">
      <img src="assets/images/blog-placeholder.jpg" alt="Blog Image">
      <h3>New Research Lab Opens</h3>
      <p>By Admin | Jan 2026</p>
    </div>
    <div class="blog-card">
      <img src="assets/images/blog-placeholder.jpg" alt="Blog Image">
      <h3>Students Win Robotics Competition</h3>
      <p>By Faculty | Feb 2026</p>
    </div>
    <div class="blog-card">
      <img src="assets/images/blog-placeholder.jpg" alt="Blog Image">
      <h3>Alumni Success Stories</h3>
      <p>By Communications | Mar 2026</p>
    </div>
  </div>
</section>

<!-- Statistics -->
<section class="statistics">
  <div class="stat">
    <h2 data-target="3000">1069</h2>
    <p>Students</p>
  </div>
  <div class="stat">
    <h2 data-target="120">120</h2>
    <p>Lecturers</p>
  </div>
  <div class="stat">
    <h2 data-target="25">25</h2>
    <p>Programs</p>
  </div>
  <div class="stat">
    <h2 data-target="95">95</h2>
    <p>Employment Rate</p>
  </div>
</section>

<!-- Testimonials -->
<section class="testimonials">
  <h2>Testimonials</h2>
  <div class="testimonials-grid">
    <div class="testimonial">"My experience here was transformative." – Jane Doe</div>
    <div class="testimonial">"The faculty guided me to success." – John Smith</div>
    <div class="testimonial">"Industry partnerships gave me exposure." – Mary Ann</div>
  </div>
</section>

<!-- Call to Action -->
<section class="cta">
  <h2>Ready to Join Us?</h2>
  <button class="btn">Apply Now</button>
  <button class="btn">Download Prospectus</button>
  <button class="btn">Contact Admissions</button>
</section>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/scripts.php'; ?>

<!-- Scripts for Carousel & Statistics Counters -->
<script>
// Carousel
const slides = document.getElementById('slides');
const dots = document.querySelectorAll('.dot');
let index = 0;
function showSlide(i) {
  slides.style.transform = `translateX(-${i * 100}%)`;
  dots.forEach(dot => dot.classList.remove('active'));
  dots[i].classList.add('active');
  index = i;
}
dots.forEach(dot => {
  dot.addEventListener('click', () => showSlide(parseInt(dot.dataset.index)));
});
setInterval(() => {
  index = (index + 1) % dots.length;
  showSlide(index);
}, 5000);

// Animated Counters
function animateCounter(el, target) {
  let count = 0;
  const increment = target / 100;
  const interval = setInterval(() => {
    count += increment;
    if (count >= target) {
      count = target;
      clearInterval(interval);
    }
    el.textContent = Math.floor(count) + "+";
  }, 30);
}

const stats = document.querySelectorAll('.stat h2');
const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      stats.forEach(stat => {
        const target = parseInt(stat.getAttribute('data-target'));
        animateCounter(stat, target);
      });
      observer.disconnect();
    }
  });
}, { threshold: 0.5 });

observer.observe(document.querySelector('.statistics'));
</script>