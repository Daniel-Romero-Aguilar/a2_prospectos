function initializeMap(panel) {
    const map = panel.querySelector('[data-map]');
    const points = [...map.querySelectorAll('[data-point]')].sort((a, b) => a.dataset.point - b.dataset.point);
    const cards = panel.querySelectorAll('[data-place]');
    const state = panel.querySelector('select');
    const width = 960, height = 640;
    let zoom = 1, x = 0, y = 0, drag = null;

    function setView(scale, left, top) {
        zoom = scale;
        x = Math.max(0, Math.min(width - width / zoom, left));
        y = Math.max(0, Math.min(height - height / zoom, top));
        map.setAttribute('viewBox', [x, y, width / zoom, height / zoom].join(' '));
        const radius = Math.max(10, 5.5 * width / map.clientWidth) / zoom;
        points.forEach((point, index) => {
            const selected = index === state.selectedIndex;
            point.setAttribute('r', radius * (selected ? 1.35 : 1));
            point.setAttribute('stroke-width', Math.min(3, radius / 3));
            point.style.fill = selected ? 'var(--orange)' : '';
        });
    }

    function select(index, center = true) {
        state.selectedIndex = (index + points.length) % points.length;
        cards.forEach((card, i) => card.hidden = i !== state.selectedIndex);
        const point = points[state.selectedIndex];
        map.append(point);
        if (center) {
            setView(zoom, point.cx.baseVal.value - width / zoom / 2, point.cy.baseVal.value - height / zoom / 2);
        } else {
            setView(zoom, x, y);
        }
    }

    function zoomAt(factor, fx = 0.5, fy = 0.5) {
        const scale = Math.min(12, Math.max(1, zoom * factor));
        const change = 1 / zoom - 1 / scale;
        setView(scale, x + width * fx * change, y + height * fy * change);
    }

    state.addEventListener('change', () => select(state.selectedIndex));
    panel.querySelectorAll('[data-step]').forEach(button => {
        button.onclick = () => select(state.selectedIndex + Number(button.dataset.step));
    });
    panel.querySelector('[data-view="in"]').onclick = () => {
        zoomAt(1.6);
        select(state.selectedIndex);
    };
    panel.querySelector('[data-view="out"]').onclick = () => zoomAt(1 / 1.6);
    panel.querySelector('[data-view="reset"]').onclick = () => setView(1, 0, 0);

    map.addEventListener('wheel', event => {
        event.preventDefault();
        const rect = map.getBoundingClientRect();
        zoomAt(event.deltaY < 0 ? 1.25 : 0.8, (event.clientX - rect.left) / rect.width, (event.clientY - rect.top) / rect.height);
    }, { passive: false });

    map.onpointerdown = event => {
        if (!event.isPrimary) return;
        map.setPointerCapture(event.pointerId);
        drag = { x, y, startX: event.clientX, startY: event.clientY, point: event.target.dataset.point };
    };
    map.onpointermove = event => {
        if (!drag || !event.isPrimary) return;
        const dx = event.clientX - drag.startX, dy = event.clientY - drag.startY;
        if (Math.hypot(dx, dy) > 5) drag.point = undefined;
        const unit = width / map.clientWidth / zoom;
        setView(zoom, drag.x - dx * unit, drag.y - dy * unit);
    };
    map.onpointerup = event => {
        if (!event.isPrimary) return;
        if (drag?.point !== undefined) select(Number(drag.point), false);
        drag = null;
    };
    map.onpointercancel = () => { drag = null; };
    const observer = new ResizeObserver(() => setView(zoom, x, y));
    observer.observe(map);
    select(0);
    return observer;
}

customElements.define('denue-map', class extends HTMLElement {
    connectedCallback() {
        this.observer = initializeMap(this);
    }

    disconnectedCallback() {
        this.observer?.disconnect();
    }
});
