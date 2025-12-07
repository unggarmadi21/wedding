# Background Music Feature

## Overview
This wedding invitation website includes a beautiful background music player component that allows guests to play ambient music while browsing.

## Features

### 1. **Fixed Music Player Button**
   - Located at the bottom-right of the screen
   - Gradient pink-to-rose styling with hover effects
   - Smooth animations and transitions
   - Always visible on all pages

### 2. **Play/Pause Toggle**
   - Click the button to play/pause background music
   - Icon changes based on playback state
   - Visual feedback with ring effect when playing

### 3. **Volume Control**
   - Adjustable volume slider (0-100%)
   - Settings persist in browser localStorage
   - Accessible from the expanded controls panel

### 4. **Track Management**
   - Support for multiple background tracks
   - Next/Previous track navigation
   - Current track information displayed
   - Automatic looping when track ends

### 5. **Persistent State**
   - Remembers if music was playing
   - Saves volume preference
   - Uses browser localStorage for persistence

### 6. **Responsive Design**
   - Works on desktop, tablet, and mobile
   - Smooth animations and transitions
   - Dark mode support
   - Touch-friendly button sizing

## File Structure

```
├── resources/
│   ├── views/
│   │   ├── components/
│   │   │   └── background-music.blade.php    # Main music player component
│   │   └── layouts/
│   │       └── app.blade.php                 # Layout with music player included
│   └── js/
│       └── music-player.js                   # Optional: separate JS module
├── public/
│   └── music/                                # Directory for music files
│       ├── background-music.mp3
│       ├── background-music-2.mp3
│       └── background-music-3.mp3
└── app/
    └── Livewire/
        └── MusicPlayer.php                   # Optional: Livewire component
```

## Setup Instructions

### 1. Add Music Files
Place your MP3 music files in `/public/music/`:
- `background-music.mp3`
- `background-music-2.mp3`
- `background-music-3.mp3`

**Recommended audio settings:**
- Format: MP3
- Bitrate: 128-192 kbps (for smaller file sizes)
- Duration: 2-5 minutes (will loop)
- Volume: Normalized to -3dB to -6dB

### 2. The Component is Already Integrated
The music player is included in your main app layout at `/resources/views/layouts/app.blade.php`

### 3. Optional: Customize Music Player

#### Add More Tracks
Edit `/resources/views/components/background-music.blade.php` and add more track sources:

```html
<source src="{{ asset('music/background-music-4.mp3') }}" type="audio/mpeg">
```

#### Change Colors
Modify the gradient classes in the component:
```blade
<!-- Change from pink-rose to blue-purple -->
class="bg-gradient-to-r from-blue-500 to-purple-500 hover:from-blue-600 hover:to-purple-600"
```

#### Change Position
The player is fixed at `bottom-6 right-6`. To move it:
```blade
<!-- Move to bottom-left -->
class="fixed bottom-6 left-6 z-50"
```

## Usage

### For Users
1. **Play Music**: Click the music button (bottom-right)
2. **Adjust Volume**: Hover over the button and use the volume slider
3. **Change Track**: Use Next/Previous buttons in the expanded panel
4. **Close Panel**: Click elsewhere or move away from the button

### For Developers

#### Using the Blade Component
```blade
<x-background-music />
```

#### Customizing JavaScript Events
Edit the event listeners in the component:

```javascript
// Listen for play event
audio.addEventListener('play', function() {
    console.log('Music started playing');
});

// Listen for pause event
audio.addEventListener('pause', function() {
    console.log('Music paused');
});

// Listen for volume change
volumeSlider.addEventListener('input', function() {
    audio.volume = this.value / 100;
});
```

## Browser Compatibility
- ✅ Chrome/Edge 90+
- ✅ Firefox 88+
- ✅ Safari 14+
- ✅ Mobile browsers with autoplay disabled

## Autoplay Policy
Modern browsers require user interaction before playing audio. The component:
- Shows a play button initially
- Plays music only when user clicks the button
- Remembers user preference for return visits
- Gracefully handles autoplay restrictions

## Performance Considerations

1. **Audio File Size**: Keep MP3 files under 3MB for optimal loading
2. **Preload**: Set `preload="auto"` for better responsiveness
3. **Loop**: Audio automatically loops without interruption
4. **Memory**: Component uses localStorage for minimal memory footprint

## Troubleshooting

### Music Not Playing
- Check browser console for errors
- Ensure audio files are in `/public/music/` directory
- Check file permissions (should be 644)
- Verify browser allows audio playback

### Volume Not Working
- Clear browser cache and localStorage
- Try in a different browser
- Check audio element isn't muted at OS level

### Music Files Not Found
- Ensure file paths are correct in the component
- Check file extensions match (`.mp3`)
- Verify files are readable by the web server

## Future Enhancements

- [ ] Playlist queue management
- [ ] Shuffle and repeat modes
- [ ] Visualizer animations
- [ ] Fade in/out effects
- [ ] Music metadata display (artist, title)
- [ ] Custom notifications for track changes
- [ ] Admin panel to manage music files
- [ ] User preferences in database instead of localStorage

## License
This component is part of the wedding invitation website and follows the same license as the main project.
