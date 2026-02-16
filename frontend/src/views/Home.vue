<template>
  <div class="home">
    <section class="hero">
      <div class="container hero-inner">
        <h1 class="hero-title">Where Ethics Meets Innovation.</h1>
        <p class="hero-subtitle text-accent">
          Empowering ethical AI with cutting-edge technology.
        </p>
        <router-link to="/contact" class="btn-gradient">Get Started</router-link>
        <div class="hero-image-wrap">
          <img
            :src="heroImageSrc"
            alt="AI and ethics"
            class="hero-image"
            @error="usePlaceholder"
          />
        </div>
      </div>
    </section>

    <section class="content-grid-section">
      <div class="container">
        <div class="content-grid">
          <div class="content-box">
            <h2>Our Mission</h2>
            <p>To create AI solutions that respect human values and promote transparency.</p>
            <router-link to="/about" class="link">Learn more &rarr;</router-link>
          </div>
          <div class="content-box">
            <h2>Features</h2>
            <ul>
              <li>Ethical AI frameworks</li>
              <li>Advanced machine learning</li>
              <li>Robust data privacy</li>
            </ul>
            <router-link to="/services" class="link">Services &rarr;</router-link>
          </div>
          <div class="content-box">
            <h2>Contact Us</h2>
            <p>Reach out to learn more about our projects and collaborations.</p>
            <router-link to="/contact" class="btn-gradient">Contact</router-link>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
const placeholderUrl = 'https://via.placeholder.com/600x300/1E40AF/ffffff?text=AI+%26+Ethics'
// Use your hero image: set to '/faded_edges_image.jpg' when the file is in public/
const heroImageSrc = placeholderUrl

function usePlaceholder(e) {
  e.target.src = placeholderUrl
}
</script>

<style scoped>
.hero {
  padding: 3rem 0 4rem;
  text-align: center;
}

.hero-inner {
  display: flex;
  flex-direction: column;
  align-items: center;
}

.hero-title {
  font-size: 2.5rem;
  font-weight: 400;
  margin-bottom: 1rem;
  max-width: 20ch;
}

@media (min-width: 640px) {
  .hero-title {
    font-size: 3rem;
  }
}

@media (min-width: 1024px) {
  .hero-title {
    font-size: 3.5rem;
  }
}

.hero-subtitle {
  margin-bottom: 1.5rem;
  font-size: 1.1rem;
}

.hero-image-wrap {
  margin-top: 2rem;
  max-width: 600px;
}

.hero-image {
  width: 100%;
  height: auto;
  border-radius: var(--radius);
  box-shadow: 0 4px 20px rgba(59, 60, 230, 0.3);
}

.content-grid-section {
  padding: 2rem 0 4rem;
}

.content-grid {
  display: grid;
  gap: 1.5rem;
  grid-template-columns: 1fr;
}

@media (min-width: 768px) {
  .content-grid {
    grid-template-columns: repeat(3, 1fr);
  }
}

.content-box {
  background-color: var(--color-card-bg);
  padding: 1.5rem;
  border-radius: var(--radius);
}

.content-box h2 {
  font-size: 1.25rem;
  margin-bottom: 0.75rem;
}

.content-box ul {
  margin: 0 0 1rem;
  padding-left: 1.25rem;
}

.content-box .link {
  color: var(--color-text-muted);
  font-size: 0.95rem;
}

.content-box .link:hover {
  color: var(--color-text);
  text-decoration: underline;
}
</style>
