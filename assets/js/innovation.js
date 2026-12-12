(() => {
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.main-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    });
    nav.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
      nav.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
      toggle.setAttribute('aria-label', 'Open menu');
    }));
  }

  const counters = document.querySelectorAll('[data-count]');
  const animateCounter = element => {
    const target = Number(element.dataset.count || 0);
    const suffix = element.dataset.suffix || '';
    const start = performance.now();
    const duration = 1400;
    const step = now => {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 4);
      element.textContent = Math.round(target * eased).toString().padStart(element.dataset.count.length, '0') + suffix;
      if (progress < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });
    counters.forEach(counter => observer.observe(counter));
  } else counters.forEach(animateCounter);
})();

/* ORBITA AI chat interface */
(() => {
  const root = document.querySelector('#orbita-chat');
  if (!root) return;
  const launcher = root.querySelector('.orbita-chat-launcher');
  const panel = root.querySelector('.orbita-chat-panel');
  const close = root.querySelector('.orbita-chat-close');
  const form = root.querySelector('.orbita-chat-form');
  const input = form.querySelector('input');
  const messages = root.querySelector('.orbita-chat-messages');
  const setOpen = open => {
    panel.hidden = !open;
    launcher.setAttribute('aria-expanded', String(open));
    if (open) input.focus();
  };
  launcher.addEventListener('click', () => setOpen(panel.hidden));
  close.addEventListener('click', () => setOpen(false));
  const addMessage = (text, type) => {
    const node = document.createElement('div');
    node.className = 'orbita-message orbita-message-' + type;
    node.textContent = text;
    messages.appendChild(node);
    messages.scrollTop = messages.scrollHeight;
    return node;
  };
  form.addEventListener('submit', async event => {
    event.preventDefault();
    const message = input.value.trim();
    if (!message) return;
    addMessage(message, 'user');
    input.value = '';
    const status = document.createElement('div');
    status.className = 'orbita-message-status';
    status.textContent = 'ORBITA is thinking…';
    messages.appendChild(status);
    messages.scrollTop = messages.scrollHeight;
    try {
      const response = await fetch('/api/chat', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({message})
      });
      if (!response.ok) throw new Error('AI service is not connected yet.');
      const data = await response.json();
      status.remove();
      addMessage(data.reply || 'I could not generate a response. Please try again.', 'ai');
    } catch (error) {
      status.remove();
      addMessage('The chat interface is ready, but the live AI service is not connected yet. A secure server-side AI API needs to be configured before I can reply.', 'ai');
    }
  });
})();
