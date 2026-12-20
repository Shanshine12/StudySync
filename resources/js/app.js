import "./bootstrap";
import "@hotwired/turbo";
import "../css/polish.css";
import Alpine from "alpinejs";
import { initMotion } from "./motion";

Alpine.data("liveTasks", () => ({
    timer: null,
    controller: null,
    search(now = false) {
        clearTimeout(this.timer);
        this.timer = setTimeout(
            () => {
                const url = new URL(window.location.href);
                const q = this.$refs.q.value.trim();
                if (q) url.searchParams.set("q", q);
                else url.searchParams.delete("q");
                url.searchParams.delete("page");
                this.load(url);
            },
            now ? 0 : 300,
        );
    },
    intercept(event) {
        const link = event.target.closest("a.ss-chip, [data-task-pager] a");
        if (!link) return;
        event.preventDefault();
        this.load(new URL(link.href));
    },
    async load(url) {
        this.controller?.abort();
        this.controller = new AbortController();
        try {
            const res = await fetch(url, {
                headers: { "X-Requested-With": "XMLHttpRequest" },
                signal: this.controller.signal,
            });
            if (!res.ok) throw new Error("Request failed");
            const doc = new DOMParser().parseFromString(
                await res.text(),
                "text/html",
            );
            for (const key of ["count", "filters", "results"]) {
                const next = doc.querySelector(`[data-task-${key}]`);
                const current = this.$root.querySelector(`[data-task-${key}]`);
                if (next && current) current.innerHTML = next.innerHTML;
            }
            window.history.replaceState(null, "", url);
        } catch (error) {
            if (error.name !== "AbortError") window.location.href = url;
        }
    },
}));

Alpine.data("focusTimer", (key) => ({
    remaining: 1500,
    running: false,
    endAt: null,
    finished: false,
    interval: null,
    audio: null,
    muted: false,
    init() {
        try {
            this.muted = localStorage.getItem("studysync-timer-muted") === "1";
        } catch {
            /* Sound preference is optional. */
        }
        try {
            const saved = JSON.parse(sessionStorage.getItem(key));
            if (
                saved &&
                Number.isFinite(saved.remaining) &&
                saved.remaining >= 0 &&
                saved.remaining <= 1500
            ) {
                this.remaining = saved.remaining;
                this.endAt = Number.isFinite(saved.endAt) ? saved.endAt : null;
                this.running = Boolean(saved.running && this.endAt);
                this.finished = this.remaining === 0;
                this.tick();
            }
        } catch {
            /* Timer also works when storage is unavailable. */
        }
        this.interval = setInterval(() => this.tick(), 500);
    },
    get display() {
        return `${String(Math.floor(this.remaining / 60)).padStart(2, "0")}:${String(this.remaining % 60).padStart(2, "0")}`;
    },
    save() {
        try {
            sessionStorage.setItem(
                key,
                JSON.stringify({
                    remaining: this.remaining,
                    running: this.running,
                    endAt: this.endAt,
                }),
            );
        } catch {}
    },
    tick() {
        if (!this.running) return;
        this.remaining = Math.max(
            0,
            Math.min(1500, Math.ceil((this.endAt - Date.now()) / 1000)),
        );
        if (this.remaining === 0) {
            this.running = false;
            this.finished = true;
            this.endAt = null;
            this.save();
            this.chime();
            this.$dispatch("studysync:celebrate");
        }
    },
    toggleMute() {
        this.muted = !this.muted;
        try {
            localStorage.setItem("studysync-timer-muted", this.muted ? "1" : "0");
        } catch {
            /* Sound preference is optional. */
        }
        if (!this.muted) this.chime();
    },
    unlockAudio() {
        try {
            this.audio ??= new (window.AudioContext || window.webkitAudioContext)();
            this.audio.resume?.();
        } catch {
            /* Sound is optional. */
        }
    },
    chime() {
        if (this.muted) return;
        try {
            this.unlockAudio();
            const ctx = this.audio;
            if (!ctx) return;
            [659.25, 783.99, 1046.5].forEach((freq, i) => {
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                const t = ctx.currentTime + i * 0.28;
                osc.type = "sine";
                osc.frequency.value = freq;
                gain.gain.setValueAtTime(0.0001, t);
                gain.gain.exponentialRampToValueAtTime(0.25, t + 0.03);
                gain.gain.exponentialRampToValueAtTime(0.0001, t + 0.55);
                osc.connect(gain).connect(ctx.destination);
                osc.start(t);
                osc.stop(t + 0.6);
            });
        } catch {
            /* Sound is optional. */
        }
    },
    toggle() {
        this.tick();
        if (this.running) {
            this.running = false;
            this.endAt = null;
        } else {
            if (this.finished) {
                this.remaining = 1500;
                this.finished = false;
            }
            this.unlockAudio();
            this.running = true;
            this.endAt = Date.now() + this.remaining * 1000;
        }
        this.save();
    },
    reset() {
        this.remaining = 1500;
        this.running = false;
        this.finished = false;
        this.endAt = null;
        this.save();
    },
    destroy() {
        clearInterval(this.interval);
    },
}));

Alpine.data("copyCode", (messages = {}) => ({
    copied: false,
    message: messages.idle ?? "Bagikan kode ini ke teman kelompokmu.",
    timeout: null,
    async copy() {
        const value = this.$refs.code.textContent.trim();
        try {
            if (!navigator.clipboard?.writeText)
                throw new Error("Clipboard unavailable");
            await navigator.clipboard.writeText(value);
            this.copied = true;
            this.message = messages.copied ?? "Kode undangan berhasil disalin.";
            clearTimeout(this.timeout);
            this.timeout = setTimeout(() => {
                this.copied = false;
                this.message = messages.idle ?? "Bagikan kode ini ke teman kelompokmu.";
            }, 2500);
        } catch {
            this.message =
                messages.failed ??
                "Belum bisa menyalin otomatis. Pilih kode di atas, lalu salin secara manual.";
        }
    },
    destroy() {
        clearTimeout(this.timeout);
    },
}));

Alpine.store("confirm", {
    open: false,
    message: "",
    label: "",
    form: null,
    previous: null,
    ask(form) {
        this.form = form;
        this.message = form.dataset.confirm;
        this.label =
            form.dataset.confirmLabel ||
            document.getElementById("confirm-dialog")?.dataset.defaultLabel ||
            "OK";
        this.previous = document.activeElement;
        this.open = true;
        setTimeout(() => document.getElementById("confirm-cancel")?.focus(), 30);
    },
    accept() {
        const form = this.form;
        this.open = false;
        this.form = null;
        if (!form) return;
        form.dataset.confirmed = "1";
        form.requestSubmit();
        setTimeout(() => delete form.dataset.confirmed, 500);
    },
    close() {
        if (!this.open) return;
        this.open = false;
        this.form = null;
        this.previous?.focus?.();
    },
});

// Form bertanda data-confirm meminta persetujuan lewat dialog sendiri.
document.addEventListener(
    "submit",
    (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (!form.dataset.confirm || form.dataset.confirmed) return;
        event.preventDefault();
        Alpine.store("confirm").ask(form);
    },
    true,
);

window.Alpine = Alpine;
initMotion();
document.addEventListener("turbo:load", () => initMotion());
Alpine.start();
