// ─── animations.js ────────────────────────────────────────────────────────────
// All anime.js v4 animations for the School Attendance system.
// Imported by app.js so it runs on every page automatically.
//
// We use data attributes (e.g. data-animate="card") to mark HTML elements.
// The animation runs here — views stay clean.
//
// anime.js v4 API change from v3:
//   animate(targets, properties)  ← first arg is the target selector/element
//   easing strings changed: 'easeOutQuart' → 'outQuart'
//   stagger() is now a named import, not anime.stagger()
// ─────────────────────────────────────────────────────────────────────────────

import { animate, stagger } from 'animejs';

document.addEventListener('DOMContentLoaded', () => {

    // ── Page header: slide down from top ─────────────────────────────────────
    const header = document.querySelector('[data-animate="header"]');
    if (header) {
        animate(header, {
            opacity: [0, 1],
            translateY: [-16, 0],
            duration: 450,
            ease: 'outCubic',
        });
    }

    // ── Stat cards (dashboard): stagger in from below ─────────────────────────
    const cards = document.querySelectorAll('[data-animate="card"]');
    if (cards.length) {
        animate(cards, {
            opacity: [0, 1],
            translateY: [28, 0],
            duration: 500,
            delay: stagger(80),   // each card appears 80ms after the previous
            ease: 'outQuart',
        });
    }

    // ── Table rows: slide in from the left, staggered ────────────────────────
    const rows = document.querySelectorAll('[data-animate="row"]');
    if (rows.length) {
        animate(rows, {
            opacity: [0, 1],
            translateX: [-14, 0],
            duration: 380,
            delay: stagger(35),
            ease: 'outCubic',
        });
    }

    // ── Form fields: fade up one by one ──────────────────────────────────────
    const fields = document.querySelectorAll('[data-animate="field"]');
    if (fields.length) {
        animate(fields, {
            opacity: [0, 1],
            translateY: [12, 0],
            duration: 350,
            delay: stagger(55),
            ease: 'outCubic',
        });
    }

    // ── Attendance student rows: cascade in (mark attendance page) ────────────
    const attendanceRows = document.querySelectorAll('[data-animate="attendance-row"]');
    if (attendanceRows.length) {
        animate(attendanceRows, {
            opacity: [0, 1],
            translateX: [-18, 0],
            duration: 320,
            delay: stagger(25),
            ease: 'outCubic',
        });
    }

    // ── Flash messages: slide down, then auto-dismiss after 4 seconds ─────────
    const flashes = document.querySelectorAll('[data-animate="flash"]');
    if (flashes.length) {
        // Appear
        animate(flashes, {
            opacity: [0, 1],
            translateY: [-10, 0],
            duration: 400,
            ease: 'outCubic',
        });

        // Disappear after 4s
        setTimeout(() => {
            animate(flashes, {
                opacity: [1, 0],
                translateY: [0, -10],
                duration: 300,
                ease: 'inCubic',
                onComplete: () => flashes.forEach(el => el.remove()),
            });
        }, 4000);
    }

    // ── Progress bars (student dashboard): animate width from 0 ──────────────
    document.querySelectorAll('[data-animate="progress-bar"]').forEach(bar => {
        const targetWidth = bar.dataset.width || '0';
        bar.style.width = '0%';
        animate(bar, {
            width: targetWidth + '%',
            duration: 900,
            delay: 200,
            ease: 'outQuart',
        });
    });

});
