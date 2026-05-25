<svg class="w-full h-full opacity-35" viewBox="0 0 500 400" preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#6366f1" />
            <stop offset="50%" stop-color="#a855f7" />
            <stop offset="100%" stop-color="#06b6d4" />
        </linearGradient>
        <linearGradient id="grad2" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#ec4899" />
            <stop offset="50%" stop-color="#f43f5e" />
            <stop offset="100%" stop-color="#eab308" />
        </linearGradient>
    </defs>
    <style>
        .abstract-path {
            stroke-dasharray: 1000;
            stroke-dashoffset: 1000;
            opacity: 0;
            animation: draw-svg 3s ease-in-out forwards, float-svg 5s ease-in-out infinite alternate;
        }
        .abstract-circle {
            opacity: 0;
            animation: appear-svg 0.8s ease-in-out 2.5s forwards, pulse-svg 2.5s ease-in-out infinite alternate;
        }
        .abstract-path:nth-child(1) { animation-delay: 0.1s; }
        .abstract-path:nth-child(2) { animation-delay: 0.2s; }
        .abstract-path:nth-child(3) { animation-delay: 0.3s; }
        .abstract-path:nth-child(4) { animation-delay: 0.4s; }
        .abstract-path:nth-child(5) { animation-delay: 0.5s; }
        .abstract-path:nth-child(6) { animation-delay: 0.6s; }
        .abstract-path:nth-child(7) { animation-delay: 0.7s; }
        .abstract-path:nth-child(8) { animation-delay: 0.8s; }
        .abstract-path:nth-child(9) { animation-delay: 0.9s; }
        .abstract-path:nth-child(10) { animation-delay: 1.0s; }
        .abstract-path:nth-child(11) { animation-delay: 1.1s; }
        .abstract-path:nth-child(12) { animation-delay: 1.2s; }
        .abstract-path:nth-child(13) { animation-delay: 1.3s; }
        .abstract-path:nth-child(14) { animation-delay: 1.4s; }
        @keyframes draw-svg {
            to { stroke-dashoffset: 0; opacity: 1; }
        }
        @keyframes appear-svg {
            to { opacity: 1; transform: scale(1.2); }
        }
        @keyframes float-svg {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(3deg); }
        }
        @keyframes pulse-svg {
            0%, 100% { transform: scale(1); opacity: 0.9; }
            50% { transform: scale(1.4); opacity: 1; }
        }
    </style>
    <!-- Complex abstract shapes -->
    <path class="abstract-path" d="M50,200 Q150,100 250,200 T450,200" stroke="url(#grad1)" stroke-width="2.5" fill="none"/>
    <path class="abstract-path" d="M50,250 Q200,350 350,250 T450,250" stroke="url(#grad2)" stroke-width="2.5" fill="none"/>
    <path class="abstract-path" d="M100,100 Q250,50 400,100" stroke="url(#grad1)" stroke-width="2" fill="none"/>
    <path class="abstract-path" d="M100,300 Q250,350 400,300" stroke="url(#grad2)" stroke-width="2" fill="none"/>
    <!-- Intersecting lines -->
    <path class="abstract-path" d="M150,50 L150,350" stroke="url(#grad1)" stroke-width="1.5" fill="none"/>
    <path class="abstract-path" d="M250,50 L250,350" stroke="url(#grad2)" stroke-width="1.5" fill="none"/>
    <path class="abstract-path" d="M350,50 L350,350" stroke="url(#grad1)" stroke-width="1.5" fill="none"/>
    <!-- Diagonal elements -->
    <path class="abstract-path" d="M50,50 L450,350" stroke="url(#grad1)" stroke-width="1.2" fill="none"/>
    <path class="abstract-path" d="M450,50 L50,350" stroke="url(#grad2)" stroke-width="1.2" fill="none"/>
    <path class="abstract-path" d="M100,50 L400,350" stroke="url(#grad1)" stroke-width="1" fill="none"/>
    <path class="abstract-path" d="M400,50 L100,350" stroke="url(#grad2)" stroke-width="1" fill="none"/>
    <!-- Curved elements -->
    <path class="abstract-path" d="M50,150 Q150,50 250,150 T450,150" stroke="url(#grad1)" stroke-width="1.5" fill="none"/>
    <path class="abstract-path" d="M50,250 Q150,350 250,250 T450,250" stroke="url(#grad2)" stroke-width="1.5" fill="none"/>
    <!-- Floating circles -->
    <circle class="abstract-circle" cx="150" cy="100" r="6" fill="url(#grad1)"/>
    <circle class="abstract-circle" cx="350" cy="300" r="6" fill="url(#grad2)"/>
    <circle class="abstract-circle" cx="250" cy="200" r="9" fill="url(#grad1)"/>
    <circle class="abstract-circle" cx="100" cy="250" r="5" fill="url(#grad2)"/>
    <circle class="abstract-circle" cx="400" cy="150" r="5" fill="url(#grad1)"/>
</svg>