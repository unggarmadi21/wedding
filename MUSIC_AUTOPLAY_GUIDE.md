# Fitur Musik Autoplay - Panduan Implementasi

## 📋 Ringkasan

Fitur musik latar belakang telah diperbarui dengan **autoplay otomatis** untuk semua file MP3 di folder `/public/music/`. Sistem akan:

1. ✅ Otomatis memindai folder `music` saat halaman dimuat
2. ✅ Memutar musik otomatis saat pengunjung membuka website
3. ✅ Menampilkan daftar semua track dalam playlist
4. ✅ Mendukung shuffle dan autoplay next track
5. ✅ Menyimpan preferensi pengguna (volume, autoplay, shuffle)

## 🚀 Fitur Utama

### 1. **Autoplay Otomatis**
- Musik otomatis diputar saat halaman dimuat
- Dapat dinonaktifkan dengan tombol "Auto"
- Preferensi disimpan di session server

### 2. **Pemindaian Folder Dinamis**
- Semua file MP3 di `/public/music/` otomatis terdeteksi
- Diurutkan alphabetically
- Real-time loading tanpa perlu restart

### 3. **Kontrol Pemutaran**
- ▶ Play / ⏸ Pause
- ⏮ Previous / ⏭ Next
- 🔀 Shuffle (acak track)
- 🔁 Autoplay (ke track berikutnya otomatis)

### 4. **Playlist Manager**
- 📋 Tampilkan semua track
- ✓ Klik untuk memilih track
- 📊 Ukuran file tertera
- 🔄 Refresh tracks tanpa reload halaman

### 5. **Volume Control**
- Slider volume 0-100%
- Preferensi disimpan
- Persisten across sessions

## 📁 Struktur File

```
project/
├── app/
│   └── Livewire/
│       └── MusicPlayer.php              ← Updated with autoplay
├── resources/
│   ├── views/
│   │   ├── components/
│   │   │   └── background-music.blade.php
│   │   ├── livewire/
│   │   │   └── music-player.blade.php   ← Updated UI
│   │   └── layouts/
│   │       └── app.blade.php            ← Includes player
│   └── js/
└── public/
    └── music/                            ← Drop MP3 files here
        ├── background-music.mp3
        ├── romantic-song.mp3
        ├── wedding-melody.mp3
        └── ... (semua MP3 akan ter-load)
```

## 🔧 Setup & Konfigurasi

### Step 1: Tambahkan File MP3
Taruh file MP3 Anda di folder `/public/music/`:

```bash
# Contoh
cp /path/to/music.mp3 /home/madi-site/wedding-invitation/public/music/
```

**Tips:**
- Format: MP3 (optimal)
- Ukuran: < 5MB per file
- Bitrate: 128-192 kbps
- Durasi: 2-5 menit (untuk loop)

### Step 2: Verifikasi Setup
Akses halaman aplikasi di http://localhost:8000

**Anda akan melihat:**
- 🎵 Tombol musik di sudut kanan bawah
- Musik otomatis diputar
- Playlist dengan semua track

## 📝 Cara Menggunakan

### Untuk Pengunjung
1. **Buka website** → Musik otomatis bermain
2. **Ubah volume** → Hover ke tombol, geser slider
3. **Lihat playlist** → Klik tombol "📋 List"
4. **Ganti track** → Klik track di playlist atau gunakan Next/Prev
5. **Shuffle** → Klik tombol "🔀 Shuffle" untuk acak
6. **Autoplay** → Klik "🔁 Auto" untuk toggle

### Untuk Developer
Akses komponen Livewire:

```php
// app/Livewire/MusicPlayer.php

// Properties
$isPlaying = true;           // Autoplay enabled
$currentTrack = 0;           // Track index
$volume = 50;                // 0-100
$autoplay = true;            // Next track auto
$shuffle = false;            // Random order
$tracks = [];                // List of tracks

// Methods
togglePlay()                 // Play/Pause
setVolume($vol)             // Set volume
nextTrack()                 // Next or random
previousTrack()             // Previous
selectTrack($index)         // Select specific
toggleAutoplay()            // Toggle auto next
toggleShuffle()             // Toggle random
togglePlaylist()            // Show/hide list
refreshTracks()             // Re-scan folder
```

## 🎯 Lifecycle & Events

```
Page Load
  ↓
mount() → Load all MP3s
  ↓
$isPlaying = true → Audio plays
  ↓
User interaction / Track ends
  ↓
nextTrack() → Load next audio
  ↓
Loop back to track start or next
```

### Livewire Events
```javascript
// Fired when:
'music-toggled'         // Play/pause clicked
'music-volume-changed'  // Volume slider moved
'next-track'            // Next track selected
'prev-track'            // Previous track selected
'track-selected'        // Track from playlist clicked
'autoplay-toggled'      // Autoplay button clicked
'shuffle-toggled'       // Shuffle button clicked
'tracks-refreshed'      // Folder refreshed
```

## 🎨 Kustomisasi

### 1. Ubah Warna Tombol
Edit `/resources/views/livewire/music-player.blade.php`:

```blade
<!-- Ganti warna gradient -->
class="bg-gradient-to-r from-blue-500 to-purple-500"
```

Warna options:
- Pink to Rose: `from-pink-500 to-rose-500`
- Purple to Pink: `from-purple-500 to-pink-500`
- Blue to Cyan: `from-blue-500 to-cyan-500`
- Green to Emerald: `from-green-500 to-emerald-500`

### 2. Ubah Posisi Tombol
Edit class `fixed bottom-6 right-6`:

```blade
<!-- Bottom-left -->
class="fixed bottom-6 left-6"

<!-- Top-right -->
class="fixed top-6 right-6"

<!-- Top-left -->
class="fixed top-6 left-6"
```

### 3. Disable Autoplay Default
Edit `/app/Livewire/MusicPlayer.php`:

```php
public $isPlaying = false;  // Changed from true
public $autoplay = false;   // Changed from true
```

### 4. Tambah Pre-load Playlist
Edit `mount()` method untuk auto-load specific tracks:

```php
public function mount()
{
    $this->loadTracksFromFolder();
    
    // Auto-select specific track
    if (count($this->tracks) > 2) {
        $this->currentTrack = 2; // Select 3rd track
    }
}
```

## 🔍 Troubleshooting

### ❌ Musik tidak autoplay
**Solusi:**
```php
// Cek di MusicPlayer.php mount()
$this->loadTracksFromFolder();  // Ensure tracks loaded
$this->isPlaying = true;         // Check ini true
```

### ❌ File MP3 tidak terdeteksi
**Solusi:**
```bash
# Verify folder exists
ls -la /home/madi-site/wedding-invitation/public/music/

# Check file permissions
chmod 644 /home/madi-site/wedding-invitation/public/music/*.mp3

# Refresh tracks di aplikasi
# Klik tombol "🔄 Refresh Tracks"
```

### ❌ Autoplay di browser mobile tidak bekerja
**Penyebab:** Browser modern require user interaction
**Solusi:** 
- Tampilin tombol play yang jelas
- User klik tombol → musik dimulai
- Settings di-save untuk kunjungan berikutnya

### ❌ Playlist tidak muncul
**Solusi:**
```php
// Di MusicPlayer.php, cek loadTracksFromFolder()
// Ensure folder readable
// Check tracks array not empty
$this->dispatch('tracks-refreshed', ['count' => count($this->tracks)]);
```

## 📊 Performance Tips

### 1. Optimasi File MP3
```bash
# Kompres MP3 dengan bitrate lebih rendah
ffmpeg -i input.mp3 -b:a 128k output.mp3

# Limit file size < 3MB
ls -lh /home/madi-site/wedding-invitation/public/music/
```

### 2. Cache Playlist
Modifikasi `loadTracksFromFolder()` untuk cache:

```php
private function loadTracksFromFolder()
{
    // Cache untuk 1 jam
    $this->tracks = cache()->remember('music_tracks', 3600, function () {
        // Scan folder...
    });
}
```

### 3. Lazy Load Playlist
```blade
<!-- Hanya load saat tombol LIST diklik -->
@if($showPlaylist)
    <!-- Show tracks... -->
@endif
```

## 🔐 Security

### File Upload (Opsional)
Jika ingin admin upload musik:

```php
// Tambah di MusicPlayer.php
public function uploadMusic($file)
{
    $file->store('music', 'public');
    $this->refreshTracks();
}
```

### Validasi
```php
$validated = $this->validate([
    'file' => 'required|mimes:mp3|max:5120', // Max 5MB
]);
```

## 🚢 Production Deployment

### 1. Upload Music Files
```bash
# Via SCP
scp /local/music/*.mp3 user@server:/app/public/music/

# Or via SFTP/FTP
# Upload to /public/music/
```

### 2. Set Permissions
```bash
chmod 755 /app/public/music/
chmod 644 /app/public/music/*.mp3
```

### 3. Verify
```bash
# SSH ke server
ssh user@server
ls -la /app/public/music/
```

### 4. Clear Cache
```bash
php artisan view:clear
php artisan config:clear
php artisan cache:clear
```

## 📱 Mobile Responsiveness

Fitur ini responsive di:
- ✅ Desktop (Chrome, Firefox, Safari, Edge)
- ✅ Tablet (iPad, Android tablets)
- ✅ Mobile (iOS Safari, Chrome Mobile)

**Note:** Autoplay di mobile memerlukan user interaction pertama

## 🎵 Audio Format Support

| Format | Support | Notes |
|--------|---------|-------|
| MP3    | ✅      | Primary format (recommended) |
| WAV    | ✅      | Lossless, larger file |
| OGG    | ✅      | Open format |
| AAC    | ⚠️      | Limited browser support |
| FLAC   | ❌      | Not web-friendly |

## 🔗 Referensi & Sumber

- [MDN Audio Element](https://developer.mozilla.org/en-US/docs/Web/HTML/Element/audio)
- [Livewire Documentation](https://livewire.laravel.com)
- [Laravel Blade](https://laravel.com/docs/blade)
- [HTML5 Audio API](https://www.w3schools.com/html/html5_audio.asp)

## 📞 Support

Untuk masalah atau pertanyaan:
1. Cek console browser (F12)
2. Baca MUSIC_FEATURE_GUIDE.md
3. Verify MP3 files di /public/music/
4. Check server logs: `php artisan tinker`

---

**Terakhir diupdate:** 6 Desember 2025
**Versi:** 2.0 (Dengan Autoplay)
**Status:** ✅ Production Ready
