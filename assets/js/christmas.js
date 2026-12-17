// Snøfall. Lastes bare inn i desember og fram til 6. januar (se header.php).
(() => {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const snow = document.createElement('canvas');
  snow.setAttribute('aria-hidden', 'true');
  // z-index 0 legger snøen bak #wrap (z-index 1), så vinduet svever over snøfallet.
  snow.style.cssText = 'position:fixed;top:0;left:0;z-index:0;pointer-events:none;';
  document.body.appendChild(snow);
  const ctx = snow.getContext('2d');

  snow.width = window.innerWidth;
  snow.height = window.innerHeight;

  // Når vinduet endrer størrelse (f.eks. flyttes til en annen skjerm), skaleres
  // fnuggene med, så de fyller hele det nye vinduet med en gang.
  window.addEventListener('resize', () => {
    const sx = window.innerWidth / snow.width;
    const sy = window.innerHeight / snow.height;
    snow.width = window.innerWidth;
    snow.height = window.innerHeight;
    flakes.forEach(f => {
      f.x *= sx;
      f.y *= sy;
    });
  });

  const flakes = Array.from({ length: 120 }, () => ({
    x: Math.random() * snow.width,
    y: Math.random() * snow.height,
    r: 1 + Math.random() * 3,
    speed: 0.5 + Math.random() * 1.5,
    drift: Math.random() * Math.PI * 2
  }));

  function fall() {
    ctx.clearRect(0, 0, snow.width, snow.height);
    ctx.fillStyle = 'rgba(255, 255, 255, 0.9)';
    ctx.shadowColor = 'rgba(120, 180, 230, 0.8)';
    ctx.shadowBlur = 3;
    ctx.beginPath();
    flakes.forEach(f => {
      f.y += f.speed;
      f.drift += 0.01;
      f.x += Math.sin(f.drift) * 0.5;
      if (f.y > snow.height) {
        f.y = -f.r;
        f.x = Math.random() * snow.width;
      }
      ctx.moveTo(f.x, f.y);
      ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
    });
    ctx.fill();
    requestAnimationFrame(fall);
  }
  fall();
})();
