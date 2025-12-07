<div>
    <!-- Audio element - will be unmuted on user interaction -->
    <audio 
        id="background-music-player"
        autoplay
        muted
        loop
        preload="auto"
        style="display: none;"
        crossorigin="anonymous"
    >
        @if(isset($tracks[$currentTrack]) && $tracks[$currentTrack]['url'])
            <source src="{{ asset($tracks[$currentTrack]['url']) }}" type="audio/mpeg">
        @endif
    </audio>

    <script>
        console.log('[MusicPlayer] Audio initialization script loaded');
        
        let audio = document.getElementById('background-music-player');
        let audioUnmuted = false;
        
        if (!audio) {
            console.error('[MusicPlayer] ERROR: Audio element not found!');
        } else {
            console.log('[MusicPlayer] Audio element found:', audio.id);
            console.log('[MusicPlayer] Audio src:', audio.currentSrc);
            console.log('[MusicPlayer] Preload:', audio.preload);
            console.log('[MusicPlayer] Muted:', audio.muted);
            
            // Set volume to max
            audio.volume = 1.0;
            console.log('[MusicPlayer] Volume set to:', audio.volume);
            
            // Wait a bit for source to load, then play
            setTimeout(() => {
                if (audio && audio.paused) {
                    console.log('[MusicPlayer] Attempting muted autoplay...');
                    audio.play().then(() => {
                        console.log('[MusicPlayer] ✓ Muted autoplay started');
                        console.log('[MusicPlayer] Current time:', audio.currentTime);
                        console.log('[MusicPlayer] Duration:', audio.duration);
                        console.log('[MusicPlayer] Paused:', audio.paused);
                    }).catch(err => {
                        console.warn('[MusicPlayer] Muted autoplay error:', err.name, err.message);
                    });
                }
            }, 500);
        }
        
        // Unmute and ensure audio plays on first user interaction
        function handleUserInteraction() {
            if (audioUnmuted) return;
            
            audio = document.getElementById('background-music-player');
            if (!audio) {
                console.error('[MusicPlayer] Audio element lost during interaction!');
                return;
            }
            
            console.log('[MusicPlayer] User interaction detected');
            console.log('[MusicPlayer] Audio state - Paused:', audio.paused, 'Muted:', audio.muted);
            
            // Unmute
            audio.muted = false;
            audioUnmuted = true;
            
            console.log('[MusicPlayer] ✓ Audio unmuted');
            console.log('[MusicPlayer] Volume:', audio.volume);
            
            // Make sure it's playing
            if (audio.paused) {
                console.log('[MusicPlayer] Audio was paused, restarting...');
                audio.play().then(() => {
                    console.log('[MusicPlayer] ✓ Audio play() succeeded');
                }).catch(err => {
                    console.error('[MusicPlayer] Audio play() failed:', err.name, err.message);
                });
            } else {
                console.log('[MusicPlayer] Audio already playing');
            }
            
            // Remove listeners
            document.removeEventListener('click', handleUserInteraction);
            document.removeEventListener('keydown', handleUserInteraction);
            document.removeEventListener('touchstart', handleUserInteraction);
            document.removeEventListener('scroll', handleUserInteraction);
        }
        
        // Listen for user interaction
        document.addEventListener('click', handleUserInteraction);
        document.addEventListener('keydown', handleUserInteraction);
        document.addEventListener('touchstart', handleUserInteraction);
        document.addEventListener('scroll', handleUserInteraction);
        
        console.log('[MusicPlayer] ✓ Script initialized - waiting for user interaction...');
    </script>
</div>
