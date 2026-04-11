<template>
  <footer class="footer">
    <div class="container footer-inner">
      <p class="text-accent">
        &copy; {{ new Date().getFullYear() }} Pentecost AI. Where ethics meets innovation.
      </p>
      <nav class="footer-nav">
        <router-link to="/">Home</router-link>
        <router-link to="/about">About</router-link>
        <router-link to="/contact">Contact</router-link>
      </nav>
    </div>
  </footer>
</template>

<style scoped>
.footer {
  background-color: var(--color-bg);
  padding: 2rem 0;
  border-top: 1px solid var(--color-nav-active-bg);
  margin-top: auto;
}

.footer-inner {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
}

.footer p {
  margin: 0;
  font-size: 0.9rem;
}

.footer-nav {
  display: flex;
  gap: 1rem;
}

.footer-nav a:hover {
  text-decoration: underline;
}
</style>
