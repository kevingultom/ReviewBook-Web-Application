<footer id="footer" class="footer">
  <div class="container copyright text-center py-4">
    <p class="mb-2">
      © <span>Copyright</span> <strong class="px-1 sitename">Ruang Buku</strong> <span>All Rights Reserved</span>
    </p>
    <div class="credits small">
      Designed by <span class="designer">Kevin G</span> | Powered by <a href="https://sanbercode.com/overview " target="_blank" rel="noopener">Sanbercode</a> | Distributed by <a href="https://themewagon.com" target="_blank" rel="noopener">ThemeWagon</a>
    </div>
  </div>
</footer>

<style>
  :root {
    --footer-bg: #0f172a; 
    --footer-text: #e2e8f0;
    --footer-text-secondary: #94a3b8;
    --footer-link: #4ade80;
    --footer-link-hover: #22c55e;
  }

  @media (prefers-color-scheme: light) {
    :root {
      --footer-bg: #f9fafb; 
      --footer-text: #1e293b;
      --footer-text-secondary: #64748b;
      --footer-link: #16a34a;
      --footer-link-hover: #15803d;
    }
  }

  .footer {
    background-color: var(--footer-bg);
    color: var(--footer-text);
    padding: 2.5rem 0;
    font-size: 0.95rem;
    transition: background-color 0.3s ease, color 0.3s ease;
    animation: fadeInUp 0.6s ease-out;
  }

  .copyright p {
    margin: 0;
    font-size: 1rem;
    font-weight: 400;
    color: var(--footer-text);
  }

  .sitename {
    font-weight: 700;
    color: var(--footer-link);
    transition: color 0.2s ease;
  }

  .credits {
    margin-top: 0.5rem;
    color: var(--footer-text-secondary);
    font-size: 0.85rem;
  }

  .credits a, .designer {
    color: var(--footer-link);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s ease, transform 0.2s ease;
  }

  .credits a:hover, .designer:hover {
    color: var(--footer-link-hover);
    transform: translateY(-1px);
    text-decoration: underline;
  }
  @media (max-width: 768px) {
    .footer {
      padding: 2rem 0;
    }

    .copyright p {
      font-size: 0.9rem;
    }

    .credits {
      font-size: 0.8rem;
    }
  }

  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
</style>