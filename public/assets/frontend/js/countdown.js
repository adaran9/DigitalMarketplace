/**
 * Simple countdown.
 * Markup: <div class="countdown" data-date="DD-MM-YYYY" data-time="HH:MM"> with .day/.hour/.min/.sec children.
 * When the date has passed, the countdown wrapper is hidden instead of showing "EXPIRED".
 */
const countdown = function (_config) {
  const root = document.querySelector(_config.target);
  if (!root) return;

  const [day, month, year] = (root.dataset.date || '').split('-').map(Number);
  const [hour = 0, min = 0] = (root.dataset.time || '').split(':').map(Number);
  const target = new Date(year, month - 1, day, hour, min, 0, 0).getTime();

  const parts = {};
  ['day', 'hour', 'min', 'sec'].forEach((unit) => {
    parts[unit] = root.querySelector(`.${unit} .num`);
    const word = root.querySelector(`.${unit} .word`);
    if (word) word.textContent = _config[`${unit}Word`] || '';
  });

  const hide = () => {
    const wrapper = root.closest(_config.hideOnExpire || '.sale-offer__countdown') || root;
    wrapper.style.visibility = 'hidden';
  };

  if (Number.isNaN(target)) return hide();

  const addZero = (x) => (x < 10 ? '0' + x : String(x));
  let timer = null;

  const tick = () => {
    const distance = target - Date.now();
    if (distance <= 0) {
      clearInterval(timer);
      hide();
      return;
    }
    const values = {
      day: Math.floor(distance / 86400000),
      hour: Math.floor((distance % 86400000) / 3600000),
      min: Math.floor((distance % 3600000) / 60000),
      sec: Math.floor((distance % 60000) / 1000),
    };
    Object.keys(values).forEach((unit) => {
      if (parts[unit]) parts[unit].textContent = addZero(values[unit]);
    });
  };

  tick();
  timer = setInterval(tick, 1000);
};
