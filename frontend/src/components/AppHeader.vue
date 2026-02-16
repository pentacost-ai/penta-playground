<template>
  <header class="header">
    <div class="container header-inner">
      <router-link to="/" class="branding">
        <span class="brand-name">Pentecost AI</span>
      </router-link>
      <nav class="nav" :class="{ open: menuOpen }">
        <router-link to="/" @click="menuOpen = false">Home</router-link>
        <router-link to="/about" @click="menuOpen = false">About</router-link>
        <router-link to="/services" @click="menuOpen = false">Services</router-link>
        <router-link to="/resources" @click="menuOpen = false">Resources</router-link>
        <router-link to="/blog" @click="menuOpen = false">Blog</router-link>
        <router-link to="/contact" @click="menuOpen = false">Contact</router-link>
        <router-link to="/contact" class="cta" @click="menuOpen = false">Get Started</router-link>
      </nav>
      <button type="button" class="menu-toggle" aria-label="Toggle menu" @click="menuOpen = !menuOpen">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
      </button>
    </div>
  </header>
</template>

<script setup>
import { ref } from 'vue'

const menuOpen = ref(false)
</script>

<style scoped>
.header {
  background-color: var(--color-bg);
  padding: 1rem 0;
  border-bottom: 1px solid var(--color-nav-active-bg);
}

.header-inner {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 1rem;
}

.branding {
  font-weight: 700;
  font-size: 1.25rem;
}

.nav {
  display: flex;
  align-items: center;
  gap: 0.25rem;
  flex-wrap: wrap;
}

.nav a {
  padding: 0.5rem 1rem;
  border-radius: 4px;
  transition: background-color 0.3s ease;
  font-weight: 600;
}

.nav a:hover,
.nav a.router-link-active {
  background-color: var(--color-nav-active-bg);
}

.cta {
  background: linear-gradient(90deg, var(--color-gradient-start), var(--color-gradient-end));
  margin-left: 0.5rem;
}

.menu-toggle {
  display: none;
  flex-direction: column;
  gap: 5px;
  background: none;
  border: none;
  color: var(--color-text);
  cursor: pointer;
  padding: 0.5rem;
}

.bar {
  width: 24px;
  height: 2px;
  background: currentColor;
}

@media (max-width: 768px) {
  .menu-toggle {
    display: flex;
  }

  .nav {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: var(--color-bg);
    flex-direction: column;
    padding: 1rem;
    border-bottom: 1px solid var(--color-nav-active-bg);
  }

  .nav.open {
    display: flex;
  }

  .cta {
    margin-left: 0;
  }
}
</style>
