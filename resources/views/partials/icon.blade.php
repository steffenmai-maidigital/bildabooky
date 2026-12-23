{{-- Gezeichnete Symbole statt Zeichen aus der Geräteschrift (die sehen überall anders aus); dieselben Pfade in js/editor.js
     Drawn symbols instead of characters from the device font (they look different everywhere); same paths in js/editor.js --}}
<svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">{!! [
    'plus'       => '<path d="M12 5v14M5 12h14"/>',
    'back'       => '<path d="M14.5 5.5 8 12l6.5 6.5"/>',
    'next'       => '<path d="M9.5 5.5 16 12l-6.5 6.5"/>',
    'undo'       => '<path d="M8.5 4.5 4 9l4.5 4.5"/><path d="M4.5 9H14a5.5 5.5 0 0 1 0 11h-3.5"/>',
    'fullscreen' => '<path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/>',
    'close'      => '<path d="M6 6l12 12M18 6 6 18"/>',
][$name] !!}</svg>
