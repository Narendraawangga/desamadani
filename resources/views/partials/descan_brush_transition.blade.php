<!-- Bottom-to-Top Brush Transition Overlay to Desa Cantik (DESCAN) -->
<div id="descanBrushOverlay" aria-hidden="true" style="position:fixed;inset:0;z-index:99999;pointer-events:none;transform:translateY(115%);transition:transform 540ms cubic-bezier(0.77,0,0.175,1);will-change:transform;background:linear-gradient(180deg,#1A75BB 0%,#125488 100%);display:flex;align-items:center;justify-content:center;">
    <svg viewBox="0 0 1440 120" preserveAspectRatio="none" style="position:absolute;top:-118px;left:0;width:100%;height:120px;display:block;">
        <path d="M0,120 L0,76 C140,28 290,94 450,52 C610,12 760,82 930,40 C1100,0 1270,68 1440,24 L1440,120 Z" fill="#60A5FA" fill-opacity="0.42"></path>
        <path d="M0,120 L0,88 C180,44 340,104 520,66 C700,28 860,92 1040,56 C1210,22 1340,78 1440,46 L1440,120 Z" fill="#287FC4" fill-opacity="0.75"></path>
        <path d="M0,120 L0,96 C190,60 360,112 560,78 C750,46 920,104 1110,72 C1270,45 1370,92 1440,68 L1440,120 Z" fill="#1A75BB"></path>
    </svg>
    <div style="text-align:center;color:#ffffff;padding:0 24px;opacity:0;transform:translateY(14px);transition:opacity 280ms ease 140ms,transform 320ms ease 140ms;" id="descanBrushLabel">
        <div style="font-size:11px;font-weight:800;letter-spacing:0.22em;text-transform:uppercase;color:#BAE6FD;margin-bottom:6px;">Program Desa Cinta Statistik</div>
        <div style="font-size:clamp(1.5rem,3.5vw,2.5rem);font-weight:900;letter-spacing:-0.02em;">Desa Cantik (DESCAN)</div>
    </div>
</div>
<script>
(function () {
    const overlay = document.getElementById('descanBrushOverlay');
    const label = document.getElementById('descanBrushLabel');
    if (!overlay) return;

    function resetBrushOverlay() {
        overlay.style.transition = 'none';
        overlay.style.transform = 'translateY(115%)';
        overlay.style.pointerEvents = 'none';
        if (label) {
            label.style.opacity = '0';
            label.style.transform = 'translateY(14px)';
        }
        void overlay.offsetHeight;
        overlay.style.transition = 'transform 540ms cubic-bezier(0.77,0,0.175,1)';
    }

    window.addEventListener('pageshow', function (e) {
        if (e.persisted) resetBrushOverlay();
    });

    document.addEventListener('click', function (e) {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        const link = e.target.closest('a[href]');
        if (!link) return;
        const href = link.getAttribute('href') || '';
        if (link.getAttribute('target') === '_blank') return;
        let pathname = '';
        try {
            pathname = new URL(link.href, window.location.origin).pathname;
        } catch (_) {
            return;
        }
        if (pathname !== '/descan' && pathname !== '/descan.html') return;

        e.preventDefault();
        try {
            sessionStorage.setItem('descan_brush_enter', '1');
        } catch (_) {}

        overlay.style.pointerEvents = 'auto';
        requestAnimationFrame(function () {
            overlay.style.transform = 'translateY(0%)';
            if (label) {
                label.style.opacity = '1';
                label.style.transform = 'translateY(0px)';
            }
        });

        setTimeout(function () {
            window.location.href = link.href;
        }, 500);
    });
})();
</script>
