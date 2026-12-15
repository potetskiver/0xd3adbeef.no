const BASE = document.body.dataset.base || '/';

/* ------------------------------------------------------------------
   Skrivemaskin: skriver ut tittelen på forsiden, toner så inn resten
   ------------------------------------------------------------------ */
(() => {
  const el = document.getElementById('maintext');
  const fades = document.querySelectorAll('.fade');
  const showAll = () => fades.forEach(f => f.classList.add('in'));

  if (!el) { showAll(); return; }

  const text = el.dataset.text || el.textContent.trim();
  const speed = 200;
  let i = 0;

  el.textContent = '';
  const out = document.createElement('span');
  const cursor = document.createElement('span');
  cursor.id = 'cursor';
  cursor.textContent = '|';
  el.append(out, cursor);

  function type() {
    if (i < text.length) {
      out.textContent = text.slice(0, ++i);
      setTimeout(type, speed);
    } else {
      showAll();
      setInterval(() => {
        cursor.style.visibility = cursor.style.visibility === 'hidden' ? 'visible' : 'hidden';
      }, 500);
    }
  }
  setTimeout(type, 250);
})();

/* ------------------------------------------------------------------
   Hemmelige tastatursnarveier + Konami-kode
   ------------------------------------------------------------------ */
(() => {
  const go = (url) => () => { window.location.href = url; };

  const shortcuts = [
    { keys: 'cydia',  action: go('http://cydia.0xd3adbeef.no/') },
    { keys: 'maven',  action: go('http://maven.0xd3adbeef.no/') },
    { keys: 'github', action: go('https://github.com/potetskiver') },
    { keys: 'old',    action: go('https://0xd3adbeef.no/old') },
    { keys: 'snake',  action: go('https://0xd3adbeef.no/snake') },
    { keys: 'tetris', action: go('https://0xd3adbeef.no/tetris') },
    { keys: 'blogg',  action: go(BASE + 'blog/') },
    {
      keys: ['ArrowUp', 'ArrowUp', 'ArrowDown', 'ArrowDown',
             'ArrowLeft', 'ArrowRight', 'ArrowLeft', 'ArrowRight', 'b', 'a'],
      action: showEasterEgg
    }
  ].map(s => ({ ...s, keys: Array.isArray(s.keys) ? s.keys : s.keys.split(''), index: 0 }));

  document.addEventListener('keydown', (e) => {
    // Ikke kapre tastetrykk når man skriver i søkefeltet
    const t = e.target;
    if (t && (t.isContentEditable || /^(INPUT|TEXTAREA|SELECT)$/.test(t.tagName))) return;

    shortcuts.forEach(s => {
      if (e.key === s.keys[s.index]) {
        if (++s.index === s.keys.length) {
          s.index = 0;
          s.action();
        }
      } else {
        s.index = e.key === s.keys[0] ? 1 : 0;
      }
    });
  });

  function showEasterEgg() {
    if (document.getElementById('easter-egg')) return;
    const overlay = document.createElement('div');
    overlay.id = 'easter-egg';
    Object.assign(overlay.style, {
      position: 'fixed', inset: '0', zIndex: '9999',
      background: 'rgba(0,0,0,0.8)',
      display: 'flex', alignItems: 'center', justifyContent: 'center'
    });

    const img = document.createElement('img');
    img.src = BASE + 'images/bonnie.webp';
    img.alt = '';
    Object.assign(img.style, {
      maxWidth: '95vw', maxHeight: '95vh',
      borderRadius: '16px', boxShadow: '0 4px 24px rgba(0,0,0,0.7)'
    });

    overlay.appendChild(img);
    overlay.addEventListener('click', () => overlay.remove());
    document.body.appendChild(overlay);
    setTimeout(() => overlay.remove(), 10000);
  }
})();

/* ------------------------------------------------------------------
   matrix.exe i sidebaren
   ------------------------------------------------------------------ */
(() => {
  const canvas = document.getElementById('matrix');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  const fontSize = 10;
  const cols = Math.ceil(canvas.width / fontSize);
  const drops = Array.from({ length: cols }, () => Math.random() * -canvas.height);

  ctx.fillStyle = '#0b1a24';
  ctx.fillRect(0, 0, canvas.width, canvas.height);

  function draw() {
    ctx.fillStyle = 'rgba(11, 26, 36, 0.12)';
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    ctx.fillStyle = '#39FF14';
    ctx.font = fontSize + 'px monospace';
    drops.forEach((y, i) => {
      ctx.fillText(String.fromCharCode(33 + Math.random() * 94), i * fontSize, y);
      drops[i] = y > canvas.height + Math.random() * 600 ? 0 : y + fontSize;
    });
  }

  if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    setInterval(draw, 72);
  } else {
    for (let i = 0; i < 40; i++) draw();
  }
})();
