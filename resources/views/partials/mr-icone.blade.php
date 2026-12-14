<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @if($nom === 'calendrier')
        <path d="M4 6h16v14H4z M4 10h16 M8 3v5 M16 3v5"/>
    @elseif($nom === 'annule')
        <path d="M4 6h16v14H4z M4 10h16 M8 3v5 M16 3v5 M9.5 13l5 5 M14.5 13l-5 5"/>
    @elseif($nom === 'horloge')
        <path d="M12 3a9 9 0 1 0 0 18a9 9 0 1 0 0-18z M12 7v5l3 2"/>
    @elseif($nom === 'valide')
        <path d="M12 3a9 9 0 1 0 0 18a9 9 0 1 0 0-18z M8 12l3 3l5-6"/>
    @elseif($nom === 'lieu')
        <path d="M12 21s-7-6-7-11a7 7 0 0 1 14 0c0 5-7 11-7 11z M12 8a2 2 0 1 0 0 4a2 2 0 1 0 0-4z"/>
    @elseif($nom === 'etoile')
        <path d="M12 3l2.8 5.7l6.2.9l-4.5 4.4l1.1 6.2L12 17.3l-5.6 2.9l1.1-6.2L3 9.6l6.2-.9z"/>
    @else
        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9 M10 21h4"/>
    @endif
</svg>
