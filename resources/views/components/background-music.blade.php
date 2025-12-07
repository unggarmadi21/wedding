<!-- Background Music Component -->
<div id="music-player" class="fixed bottom-6 right-6 z-50">
    <audio id="background-music" loop preload="auto" style="display: none;">
        <source src="{{ asset('music/background-music.mp3') }}" type="audio/mpeg">
        <source src="{{ asset('music/background-music-2.mp3') }}" type="audio/mpeg">
        Your browser does not support the audio element.
    </audio>

    <div id="music-toggle" class="bg-gradient-to-r from-pink-500 to-rose-500 hover:from-pink-600 hover:to-rose-600 text-white rounded-full p-4 shadow-lg cursor-pointer transition-all duration-300 hover:scale-110 flex items-center justify-center w-16 h-16"
         title="Toggle Background Music">
        <svg id="music-icon-play" class="w-6 h-6 hidden" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
            <path d="M11.596 8.697l-6.363-3.692c-.54-.313-1.233.066-1.233.697v7.384c0 .63.692 1.01 1.233.697l6.363-3.692a.802.802 0 0 0 0-1.394z"/>
        </svg>
        <svg id="music-icon-pause" class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
            <path d="M6 3.5a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-1 0V4a.5.5 0 0 1 .5-.5zm4 0a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-1 0V4a.5.5 0 0 1 .5-.5z"/>
        </svg>
    </div>

    <div id="music-tooltip" class="absolute bottom-20 right-0 bg-gray-800 text-white text-sm rounded-lg px-3 py-2 mb-2 opacity-0 pointer-events-none transition-opacity duration-300 whitespace-nowrap">
        <span id="tooltip-text">Click to play music</span>
    </div>

    <!-- Volume and Track Controls (Optional) -->
    <div id="music-expanded" class="absolute bottom-24 right-0 bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 mb-2 opacity-0 pointer-events-none transition-all duration-300 w-48 hidden">
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Volume</label>
            <input type="range" id="volume-slider" min="0" max="100" value="50" class="w-full">
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Current Track</label>
            <p id="current-track" class="text-sm text-gray-600 dark:text-gray-400 truncate">Loading...</p>
        </div>
        <div class="flex gap-2">
            <button id="prev-track" class="flex-1 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 px-3 py-2 rounded text-sm">
                ← Prev
            </button>
            <button id="next-track" class="flex-1 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 px-3 py-2 rounded text-sm">
                Next →
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const audio = document.getElementById('background-music');
    const toggle = document.getElementById('music-toggle');
    const playIcon = document.getElementById('music-icon-play');
    const pauseIcon = document.getElementById('music-icon-pause');
    const tooltip = document.getElementById('music-tooltip');
    const tooltipText = document.getElementById('tooltip-text');
    const volumeSlider = document.getElementById('volume-slider');
    const expanded = document.getElementById('music-expanded');

    // Load saved state from localStorage
    const isPlaying = localStorage.getItem('musicPlaying') === 'true';
    const savedVolume = localStorage.getItem('musicVolume') || 50;

    audio.volume = savedVolume / 100;
    volumeSlider.value = savedVolume;

    if (isPlaying) {
        audio.play().catch(() => {
            console.log('Autoplay blocked by browser');
        });
        updatePlayState(true);
    }

    function updatePlayState(playing) {
        if (playing) {
            playIcon.classList.add('hidden');
            pauseIcon.classList.remove('hidden');
            tooltipText.textContent = 'Click to pause music';
            toggle.classList.add('ring-2', 'ring-pink-300');
        } else {
            playIcon.classList.remove('hidden');
            pauseIcon.classList.add('hidden');
            tooltipText.textContent = 'Click to play music';
            toggle.classList.remove('ring-2', 'ring-pink-300');
        }
        localStorage.setItem('musicPlaying', playing);
    }

    // Toggle play/pause
    toggle.addEventListener('click', function() {
        if (audio.paused) {
            audio.play();
            updatePlayState(true);
        } else {
            audio.pause();
            updatePlayState(false);
        }
    });

    // Show tooltip on hover
    toggle.addEventListener('mouseenter', function() {
        tooltip.classList.remove('opacity-0');
    });

    toggle.addEventListener('mouseleave', function() {
        tooltip.classList.add('opacity-0');
    });

    // Volume control
    volumeSlider.addEventListener('input', function() {
        audio.volume = this.value / 100;
        localStorage.setItem('musicVolume', this.value);
    });

    // Update play state when audio ends
    audio.addEventListener('ended', function() {
        updatePlayState(false);
    });

    // Expanded controls toggle (optional - can be triggered by long press or secondary click)
    toggle.addEventListener('contextmenu', function(e) {
        e.preventDefault();
        expanded.classList.toggle('hidden');
        if (!expanded.classList.contains('hidden')) {
            expanded.classList.remove('opacity-0');
            expanded.classList.add('pointer-events-auto', 'opacity-100');
        } else {
            expanded.classList.add('opacity-0');
            expanded.classList.remove('pointer-events-auto', 'opacity-100');
        }
    });
});
</script>

<style>
    #music-player {
        animation: fadeIn 0.5s ease-in;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    #music-toggle {
        transition: all 0.3s ease;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    #music-toggle:active {
        transform: scale(0.95);
    }
</style>
