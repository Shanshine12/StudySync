import "./bootstrap";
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
    init() {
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
            this.$dispatch("studysync:celebrate");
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

window.Alpine = Alpine;
initMotion();
Alpine.start();
