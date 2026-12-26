// Works out "Open now" from the time in India, whatever the visitor's own time zone is.
function showOpenStatus() {
    const parts = new Intl.DateTimeFormat('en-GB', { timeZone: 'Asia/Kolkata', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' }).formatToParts(new Date());
    const part = type => Number(parts.find(item => item.type === type).value);
    const now = part('hour') * 60 + part('minute');
    const minutes = time => { const [h, m] = time.split(':').map(Number); return h * 60 + m; };
    const label = time => { const [h, m] = time.split(':').map(Number); return `${h % 12 || 12}${m ? ':' + String(m).padStart(2, '0') : ''} ${h < 12 ? 'am' : 'pm'}`; };

    for (const status of document.querySelectorAll('.status')) {
        const { opens, closes } = status.dataset;
        const from = minutes(opens);
        const to = minutes(closes);
        // Closing after midnight means the day wraps around.
        const open = to > from ? now >= from && now < to : now >= from || now < to;
        status.textContent = open ? `Open now, until ${label(closes)}` : `Closed now, opens at ${label(opens)}`;
        status.classList.toggle('is-open', open);
        status.hidden = false;
    }
}
showOpenStatus();
setInterval(showOpenStatus, 60000);

// Shrink the header once the page is scrolled.
const shrinkHeader = () => document.documentElement.classList.toggle('scrolled', scrollY > 40);
addEventListener('scroll', shrinkHeader, { passive: true });
shrinkHeader();

// Bring headings and cards up as they scroll into view. Things already on screen are left alone.
const risers = [...document.querySelectorAll('main .section h2, .menu-group, .quote, .shops article')]
    .filter(item => item.getBoundingClientRect().top > innerHeight);
const reveal = new IntersectionObserver(entries => {
    entries.filter(entry => entry.isIntersecting).forEach(({ target }, order) => {
        reveal.unobserve(target);
        target.style.setProperty('--wait', `${order * 0.09}s`);
        target.classList.add('show');
        // Clean up afterwards so the hover effects work normally.
        setTimeout(() => target.classList.remove('will-show', 'show'), 1200 + order * 90);
    });
}, { rootMargin: '0px 0px -8% 0px' });
for (const item of risers) {
    item.classList.add('will-show');
    reveal.observe(item);
}

// The round table. The chosen plate rolls in from the side of the list it was tapped on.
const table = document.querySelector('.table');
if (table) {
    const line = document.querySelector('.stage-line');
    const rim = document.querySelector('.rim textPath');
    const board = document.querySelector('.menu-board');
    // Repeat the name until it goes once around the rim.
    const writeRim = name => { rim.textContent = `${name} • `.repeat(Math.max(1, Math.round(62 / (name.length + 3)))); };
    const dishes = document.querySelectorAll('.dish');
    // Phones, and visitors who turn motion off, get the plate in place at once.
    const calm = matchMedia('(prefers-reduced-motion: reduce), (max-width: 860px)');
    let latest = 0;

    const roll = (item, from, to) => item.animate([
        { transform: `translateX(${from * 115}%) rotate(${from * 200}deg)` },
        { transform: `translateX(${to * 115}%) rotate(${to * 200}deg)` },
    ], { duration: calm.matches ? 0 : 520, easing: 'cubic-bezier(.3, .7, .2, 1)', fill: 'forwards' });

    const serve = async (dish, side = dish.closest('.menu-side').dataset.side === 'left' ? -1 : 1) => {
        const turn = ++latest;
        for (const other of dishes) other.setAttribute('aria-pressed', other === dish);
        line.replaceChildren(...[...dish.children].map(part => part.cloneNode(true)));
        writeRim(dish.dataset.name);

        let next;
        if (dish.dataset.photo) {
            next = new Image();
            next.src = dish.dataset.photo;
            next.alt = `A plate of ${dish.dataset.name}`;
            if (dish.dataset.cutout === '0') next.className = 'round';
            table.classList.add('loading');
            try { await next.decode(); } catch { next = null; }
            // Ignore a slow photo if another dish was tapped meanwhile.
            if (turn !== latest) return;
            table.classList.remove('loading');
        }
        if (!next) {
            next = document.createElement('p');
            next.className = 'table-text';
            next.textContent = dish.dataset.name;
        }

        // First tap: open the table. On phones it opens above the list, so keep the tapped dish in place.
        if (!board.classList.contains('open')) {
            const before = dish.getBoundingClientRect().top;
            board.classList.add('open');
            const stage = document.querySelector('.stage');
            if (getComputedStyle(board).display === 'block') {
                const covered = stage.offsetHeight + 90;
                const moved = dish.getBoundingClientRect().top - Math.max(before, covered);
                scrollBy({ top: moved, behavior: 'instant' });
            }
        }

        if (calm.matches) {
            table.replaceChildren(next);
            return;
        }
        for (const old of [...table.children]) roll(old, 0, -side).finished.then(() => old.remove(), () => old.remove());
        table.append(next);
        roll(next, side, 0);
    };
    // Put the table away. The tapped dish stays where it was on the screen.
    const clear = dish => {
        latest++;
        const before = dish.getBoundingClientRect().top;
        dish.setAttribute('aria-pressed', false);
        board.classList.remove('open');
        table.replaceChildren();
        table.classList.remove('loading');
        line.replaceChildren();
        if (!dish.hidden) scrollBy({ top: dish.getBoundingClientRect().top - before, behavior: 'instant' });
    };
    // Tap a dish to see it. Tap the same dish again to close the table.
    for (const dish of dishes) {
        dish.addEventListener('click', () => dish.getAttribute('aria-pressed') === 'true' ? clear(dish) : serve(dish));
    }

    // The arrows, or a swipe on the table, turn to the next or previous dish.
    const step = by => {
        const list = [...dishes].filter(dish => !dish.hidden);
        const now = list.findIndex(dish => dish.getAttribute('aria-pressed') === 'true');
        const next = now < 0 ? (by > 0 ? 0 : list.length - 1) : (now + by + list.length) % list.length;
        serve(list[next], by);
    };
    for (const button of document.querySelectorAll('.turn')) button.addEventListener('click', () => step(Number(button.dataset.step)));
    let startX = null;
    const turntable = document.querySelector('.turntable');
    turntable.addEventListener('pointerdown', event => { startX = event.clientX; });
    addEventListener('pointerup', event => {
        if (startX !== null && Math.abs(event.clientX - startX) > 40) step(event.clientX < startX ? 1 : -1);
        startX = null;
    });

    // "Veg only" hides non-veg dishes and clears the table if one was on it.
    const vegOnly = document.querySelector('#veg-only');
    vegOnly.parentElement.hidden = false;
    const filter = () => {
        for (const dish of dishes) {
            dish.hidden = vegOnly.checked && dish.dataset.veg === '0';
            if (dish.hidden && dish.getAttribute('aria-pressed') === 'true') clear(dish);
        }
    };
    vegOnly.addEventListener('change', filter);
    filter();
}

// Phone navigation.
const navButton = document.querySelector('.nav-button');
const nav = document.querySelector('#nav');
const setNav = open => {
    navButton.setAttribute('aria-expanded', open);
    nav.classList.toggle('open', open);
};
navButton.hidden = false;
document.documentElement.classList.add('js');
navButton.addEventListener('click', () => setNav(navButton.getAttribute('aria-expanded') !== 'true'));
nav.addEventListener('click', event => { if (event.target.closest('a')) setNav(false); });
document.addEventListener('keydown', event => { if (event.key === 'Escape') setNav(false); });

// The contact form shows the franchise questions only when the topic is Franchise.
const form = document.querySelector('.panel form');
if (form) {
    const { topic, city, space, timeline, message } = form.elements;
    const update = () => {
        const franchise = topic.value === 'Franchise';
        form.querySelector('.franchise').hidden = !franchise;
        for (const field of [city, space, timeline]) field.required = franchise;
        message.required = !franchise;
        form.querySelector('.message-optional').hidden = !franchise;
    };
    form.addEventListener('change', update);
    update();

    // Stop double sending. Coming back with the Back button must not leave the button stuck.
    const button = form.querySelector('button[type=submit]');
    const setSending = sending => {
        button.disabled = sending;
        button.textContent = sending ? 'Sending…' : 'Send message';
    };
    if (form.dataset.whatsapp !== undefined) {
        // Demo copy without a server: hand the message to WhatsApp.
        if (new URLSearchParams(location.search).get('about') === 'franchise') {
            topic.value = 'Franchise';
            update();
        }
        form.addEventListener('submit', event => {
            event.preventDefault();
            const lines = [...form.querySelectorAll('input, select, textarea')]
                .filter(field => field.value && !['website', 'consent'].includes(field.name) && (field.type !== 'radio' || field.checked) && !field.closest('[hidden]'))
                .map(field => `${field.name[0].toUpperCase()}${field.name.slice(1)}: ${field.value}`);
            open(`https://wa.me/${form.dataset.whatsapp}?text=${encodeURIComponent(lines.join('\n'))}`, '_blank', 'noopener');
        });
    } else {
    form.addEventListener('submit', () => setSending(true));
    window.addEventListener('pageshow', () => setSending(false));
    }
}
