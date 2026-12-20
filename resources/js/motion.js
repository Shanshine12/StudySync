let refreshPage = null;

export function initMotion() {
    if (refreshPage) {
        refreshPage();
        return;
    }
    const root = document.documentElement;
    const reduced = window.matchMedia("(prefers-reduced-motion: reduce)");
    const finePointer = window.matchMedia("(hover: hover) and (pointer: fine)");
    const animations = new Set();
    const counters = new Map();
    const played = new WeakSet();
    const allowed = () => !reduced.matches;

    function animate(element, frames, options = {}) {
        if (!allowed() || !element.animate) return null;
        const animation = element.animate(frames, {
            duration: 620,
            easing: "cubic-bezier(.22,1,.36,1)",
            fill: "backwards",
            ...options,
        });
        animations.add(animation);
        animation.finished.then(
            () => animations.delete(animation),
            () => animations.delete(animation),
        );
        return animation;
    }

    function stopMotion() {
        animations.forEach((animation) => animation.cancel());
        animations.clear();
        counters.forEach((frame, element) => {
            cancelAnimationFrame(frame);
            element.textContent = element.dataset.countTo;
        });
        counters.clear();
        document
            .querySelectorAll(".ss-ripple, .ss-confetti")
            .forEach((element) => element.remove());
    }

    function syncPreference() {
        root.dataset.motion = allowed() ? "on" : "off";
        root.dataset.motionReason = reduced.matches ? "system" : "none";
        root.dataset.motionVisibility = document.hidden ? "hidden" : "visible";
        if (!allowed()) stopMotion();
    }

    reduced.addEventListener("change", syncPreference);
    document.addEventListener("visibilitychange", () => {
        root.dataset.motionVisibility = document.hidden ? "hidden" : "visible";
        // Count-ups finish immediately in background tabs; real data never waits for an animation.
        if (document.hidden) stopMotion();
    });
    syncPreference();

    function countUp(element) {
        const target = Number(element.dataset.countTo);
        if (!Number.isFinite(target) || target <= 0 || !allowed()) return;
        const started = performance.now();
        const duration = 1000;
        const frame = (time) => {
            if (!allowed() || document.hidden) {
                element.textContent = String(target);
                counters.delete(element);
                return;
            }
            const progress = Math.min(1, (time - started) / duration);
            element.textContent = String(
                Math.round(target * (1 - Math.pow(1 - progress, 3))),
            );
            if (progress < 1)
                counters.set(element, requestAnimationFrame(frame));
            else counters.delete(element);
        };
        element.textContent = "0";
        counters.set(element, requestAnimationFrame(frame));
    }

    const reveals =
        ".ss-greeting, .ss-page-heading, .ss-landing-copy, .ss-centered-heading, .ss-card, .ss-welcome-copy, .ss-focus, .ss-note-card, .ss-task-item, .ss-mini-group, .ss-board-task, .ss-join-panel";
    let watched = [];
    function enter(element, index) {
        element.classList.add("ss-in-view");
        if (played.has(element)) return;
        played.add(element);
        if (!allowed() || document.hidden) return;
        const delay = Math.min((index % 4) * 65, 195);
        if (element.hasAttribute("data-count-to")) countUp(element);
        else if (element.dataset.grow) {
            const axis = element.dataset.grow === "y" ? "Y" : "X";
            animate(
                element,
                [
                    { transform: `scale${axis}(0)` },
                    { transform: `scale${axis}(1)` },
                ],
                { duration: 1100, delay },
            );
        } else if (
            element.matches(reveals) &&
            !element.contains(document.activeElement)
        ) {
            animate(
                element,
                [
                    { opacity: 0, translate: "0 16px" },
                    { opacity: 1, translate: "0 0" },
                ],
                { delay },
            );
        }
    }
    let observer = null;
    if ("IntersectionObserver" in window) {
        observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting)
                        enter(entry.target, watched.indexOf(entry.target));
                    else entry.target.classList.remove("ss-in-view");
                });
            },
            { threshold: 0.08 },
        );
        window.addEventListener("pagehide", () => {
            observer.disconnect();
            stopMotion();
        });
        window.addEventListener("pageshow", (event) => {
            if (event.persisted) {
                syncPreference();
                watched.forEach((element) => observer.observe(element));
            }
        });
    }

    // A soft light follows the pointer, only on roomy, non-form cards.
    function enhance() {
        observer?.disconnect();
        watched = [
            ...new Set([
                ...document.querySelectorAll(reveals),
                ...document.querySelectorAll(
                    "[data-marquee], [data-count-to], [data-grow]",
                ),
            ]),
        ];
        watched.forEach((element) => observer?.observe(element));
        enhanceCards();
    }
    function enhanceCards() {
    document
        .querySelectorAll(".ss-stat, .ss-feature-card, .ss-welcome-banner")
        .forEach((card) => {
            if (card.dataset.lit) return;
            card.dataset.lit = "1";
            let frame = null;
            card.addEventListener(
                "pointermove",
                (event) => {
                    if (
                        !allowed() ||
                        !finePointer.matches ||
                        event.pointerType === "touch"
                    )
                        return;
                    cancelAnimationFrame(frame);
                    frame = requestAnimationFrame(() => {
                        const rect = card.getBoundingClientRect();
                        card.style.setProperty(
                            "--ss-pointer-x",
                            `${event.clientX - rect.left}px`,
                        );
                        card.style.setProperty(
                            "--ss-pointer-y",
                            `${event.clientY - rect.top}px`,
                        );
                    });
                },
                { passive: true },
            );
            card.addEventListener("pointerleave", () => {
                cancelAnimationFrame(frame);
                card.style.removeProperty("--ss-pointer-x");
                card.style.removeProperty("--ss-pointer-y");
            });
        });
    }
    enhance();
    refreshPage = enhance;

    function ripple(button, x, y) {
        if (
            !allowed() ||
            button.disabled ||
            button.getAttribute("aria-disabled") === "true"
        )
            return;
        const bounds = button.getBoundingClientRect();
        const size = Math.max(bounds.width, bounds.height) * 2;
        const dot = document.createElement("span");
        dot.className = "ss-ripple";
        dot.setAttribute("aria-hidden", "true");
        Object.assign(dot.style, {
            width: `${size}px`,
            height: `${size}px`,
            left: `${x - size / 2}px`,
            top: `${y - size / 2}px`,
        });
        button.append(dot);
        const effect = animate(
            dot,
            [
                { transform: "scale(0)", opacity: 0.22 },
                { transform: "scale(1)", opacity: 0 },
            ],
            { duration: 580 },
        );
        if (effect)
            effect.finished.then(
                () => dot.remove(),
                () => dot.remove(),
            );
        else dot.remove();
    }
    const controls =
        ".ss-button, .ss-chip, .ss-nav-link, .ss-menu-toggle, .ss-timer-reset";
    document.addEventListener("pointerdown", (event) => {
        const button = event.target.closest(controls);
        if (!button || event.button !== 0) return;
        const rect = button.getBoundingClientRect();
        ripple(button, event.clientX - rect.left, event.clientY - rect.top);
    });
    document.addEventListener("keydown", (event) => {
        const button = event.target.closest(controls);
        if (!button || event.repeat || !["Enter", " "].includes(event.key))
            return;
        ripple(button, button.clientWidth / 2, button.clientHeight / 2);
    });

    document.addEventListener("studysync:celebrate", (event) => {
        const card = event.target.closest(".ss-focus");
        if (!allowed() || document.hidden || !card) return;
        const colors = ["#FFE93A", "#DCD0F5", "#CBEBD6", "#FFDCBB"];
        for (let i = 0; i < 14; i++) {
            const bit = document.createElement("span");
            bit.className = "ss-confetti";
            bit.setAttribute("aria-hidden", "true");
            bit.style.background = colors[i % colors.length];
            card.append(bit);
            const angle = Math.PI + (i / 13) * Math.PI;
            const distance = 65 + (i % 3) * 30;
            const x = Math.cos(angle) * distance,
                y = Math.sin(angle) * distance;
            const effect = animate(
                bit,
                [
                    {
                        transform: "translate(0,0) rotate(0deg) scale(.5)",
                        opacity: 1,
                    },
                    {
                        transform: `translate(${x}px,${y}px) rotate(${i * 39}deg) scale(1)`,
                        opacity: 1,
                        offset: 0.55,
                    },
                    {
                        transform: `translate(${x * 1.2}px,${y + 95}px) rotate(${i * 64}deg) scale(.7)`,
                        opacity: 0,
                    },
                ],
                { duration: 1100, easing: "cubic-bezier(.2,.6,.3,1)" },
            );
            if (effect)
                effect.finished.then(
                    () => bit.remove(),
                    () => bit.remove(),
                );
            else bit.remove();
        }
    });
}
