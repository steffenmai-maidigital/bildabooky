    <style>
        html, body { margin: 0; height: 100%; }
        /* abgedunkelter Raum, das Buch liegt im Licht / a darkened room, the book lies in the light */
        body.reader-body { background: #2f2836 radial-gradient(ellipse 75% 70% at 50% 46%, #564a5c, #2f2836 78%) fixed; color: #fff; font-family: "BDB UI", "Segoe UI", system-ui, sans-serif; overflow: hidden; }
        .reader .icon { width: 24px; height: 24px; flex: none; fill: none; stroke: currentColor; stroke-width: 2.4; stroke-linecap: round; stroke-linejoin: round; }
        .reader { position: fixed; inset: 0; display: flex; flex-direction: column; }
        .reader-header, .reader-footer { display: flex; align-items: center; gap: .6rem; padding: .5rem .8rem; }
        .reader-header { justify-content: space-between; }
        .reader-header b { font-family: "BDB Heading", "BDB UI", system-ui, sans-serif; font-weight: 600; font-size: 1.25rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .reader-footer { justify-content: center; gap: 1.2rem; padding-bottom: max(.6rem, env(safe-area-inset-bottom)); }
        .reader a, .reader button { all: unset; cursor: pointer; background: rgba(255,255,255,.12); color: #fff; border-radius: 999px;
            min-width: 48px; height: 48px; padding: 0 1rem; box-sizing: border-box; display: inline-flex; align-items: center; justify-content: center; gap: .35rem; font-weight: 700; }
        .reader a:focus-visible, .reader button:focus-visible { outline: 3px solid #fff; outline-offset: 2px; }
        .reader-actions { display: flex; gap: .4rem; }
        .reader-author { font-family: "BDB UI", system-ui, sans-serif; font-size: 1rem; font-weight: 500; color: #d9d0de; }
        .reader button.page-turn { width: 72px; height: 72px; padding: 0; background: var(--accent, #ff7a3d); color: var(--accent-ink, #fff); }
        .reader-submit { display: inline-flex; margin: 0; }
        .reader .reader-return { background: rgba(255,209,102,.22); box-shadow: inset 0 0 0 2px #ffd166; }
        .reader-returned { margin: 0 .8rem .4rem; padding: .5rem .8rem; border-radius: 14px; background: #fff3cd; color: #5c4400; font-size: .95rem; line-height: 1.35; }
        .reader-returned span { display: block; margin-top: .15rem; overflow-wrap: anywhere; }
        .reader .reader-submit button { background: #1f7a6f; }
        .reader .reader-submit button.submitted { background: rgba(42,157,143,.25); box-shadow: inset 0 0 0 2px #2a9d8f; }
        .reader button.page-turn .icon { width: 38px; height: 38px; stroke-width: 3; }
        .reader button:disabled { opacity: .3; cursor: default; }
        .reader-stage { flex: 1; display: flex; align-items: center; justify-content: center; min-height: 0; touch-action: pan-y; }
        /* das Buch: Rücken links, Blattkante rechts / the book: spine on the left, page edge on the right */
        .reader-page { border-radius: 3px 8px 8px 3px; box-shadow: 3px 0 0 #fff, 4px 0 0 #c9bba5, 7px 0 0 #fff, 8px 0 0 #b7a68b, 0 14px 46px rgba(0,0,0,.5); }
        .reader-page::after { content: ""; position: absolute; inset: 0 auto 0 0; width: 26px; pointer-events: none; background: linear-gradient(90deg, rgba(38,50,74,.2), rgba(38,50,74,.05) 45%, transparent); }
        .enter-right { animation: enter-r .28s ease-out; } .enter-left { animation: enter-l .28s ease-out; }
        @keyframes enter-r { from { transform: translateX(40px); opacity: 0; } }
        @keyframes enter-l { from { transform: translateX(-40px); opacity: 0; } }
        @media (prefers-reduced-motion: reduce) { .enter-right, .enter-left { animation: none; } }
        @media (max-width: 480px) {   /* neben Cara / next to Cara */
            .reader button.page-turn { width: 64px; height: 64px; }
            .reader #reader-counter { min-width: 4rem; }
        }
        #reader-counter { min-width: 5rem; text-align: center; font-size: 1.15rem; font-weight: 700; font-variant-numeric: tabular-nums; }
        /* Kopfzeile: Knöpfe brechen nie um, der Titel kürzt sich; auf dem Telefon nur die Zeichen
           Header: buttons never wrap, the title shortens; on the phone only the symbols */
        .reader-header > a, .reader-header > span > * { flex: none; white-space: nowrap; }
        .reader-header > b { flex: 1 1 auto; min-width: 0; text-align: center; }
        @media (max-width: 520px) { .reader .reader-word { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); } }
    </style>
