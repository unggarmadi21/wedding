<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\File;

class MusicPlayer extends Component
{
    public $isPlaying = true;  // Autoplay enabled
    public $currentTrack = 0;
    public $volume = 100;
    public $tracks = [];
    public $autoplay = true;
    public $shuffle = false;
    public $showPlaylist = false;

    public function mount()
    {
        // Load all MP3 files dari folder music
        $this->loadTracksFromFolder();
        
        // Load saved preferences (default volume: 100)
        $this->volume = session('music_volume', 100);
        $this->autoplay = session('music_autoplay', true);
        $this->shuffle = session('music_shuffle', false);
    }

    private function loadTracksFromFolder()
    {
        $musicPath = public_path('music');
        
        if (!is_dir($musicPath)) {
            mkdir($musicPath, 0755, true);
        }

        $files = File::files($musicPath);
        $this->tracks = [];

        foreach ($files as $file) {
            $extension = strtolower($file->getExtension());
            
            // Hanya load MP3 files
            if ($extension === 'mp3') {
                $filename = $file->getFilename();
                $this->tracks[] = [
                    'name' => pathinfo($filename, PATHINFO_FILENAME),
                    'url' => 'music/' . $filename,
                    'size' => round($file->getSize() / 1024 / 1024, 2),
                    'duration' => '0:00',
                ];
            }
        }

        // Sort tracks by name
        usort($this->tracks, function ($a, $b) {
            return strcmp($a['name'], $b['name']);
        });

        if (empty($this->tracks)) {
            $this->tracks[] = [
                'name' => 'No music files found',
                'url' => '',
                'size' => 0,
                'duration' => '0:00',
            ];
        }
    }

    public function togglePlay()
    {
        $this->isPlaying = !$this->isPlaying;
        session(['music_playing' => $this->isPlaying]);
        $this->dispatch('music-toggled', ['isPlaying' => $this->isPlaying]);
    }

    // Called when user clicks "Open Invitation" button — start playback
    public function startInvitation()
    {
        $this->isPlaying = true;
        session(['music_playing' => $this->isPlaying]);
        $this->dispatch('music-toggled', ['isPlaying' => $this->isPlaying]);
    }

    public function setVolume($volume)
    {
        $this->volume = (int) $volume;
        session(['music_volume' => $this->volume]);
        $this->dispatch('music-volume-changed', ['volume' => $this->volume]);
    }

    public function toggleAutoplay()
    {
        $this->autoplay = !$this->autoplay;
        session(['music_autoplay' => $this->autoplay]);
        $this->dispatch('autoplay-toggled', ['autoplay' => $this->autoplay]);
    }

    public function toggleShuffle()
    {
        $this->shuffle = !$this->shuffle;
        session(['music_shuffle' => $this->shuffle]);
        $this->dispatch('shuffle-toggled', ['shuffle' => $this->shuffle]);
    }

    public function nextTrack()
    {
        if (count($this->tracks) > 1) {
            if ($this->shuffle) {
                $this->currentTrack = rand(0, count($this->tracks) - 1);
            } else {
                $this->currentTrack = ($this->currentTrack + 1) % count($this->tracks);
            }
            $this->isPlaying = true;
            $this->dispatch('next-track', ['track' => $this->currentTrack, 'url' => $this->tracks[$this->currentTrack]['url']]);
        }
    }

    public function previousTrack()
    {
        if (count($this->tracks) > 1) {
            $this->currentTrack = ($this->currentTrack - 1 + count($this->tracks)) % count($this->tracks);
            $this->isPlaying = true;
            $this->dispatch('prev-track', ['track' => $this->currentTrack, 'url' => $this->tracks[$this->currentTrack]['url']]);
        }
    }

    public function selectTrack($trackIndex)
    {
        if (isset($this->tracks[$trackIndex])) {
            $this->currentTrack = $trackIndex;
            $this->isPlaying = true;
            $this->dispatch('track-selected', ['track' => $this->currentTrack, 'url' => $this->tracks[$this->currentTrack]['url']]);
        }
    }

    public function togglePlaylist()
    {
        $this->showPlaylist = !$this->showPlaylist;
    }

    public function refreshTracks()
    {
        $this->loadTracksFromFolder();
        $this->dispatch('tracks-refreshed', ['count' => count($this->tracks)]);
    }

    public function render()
    {
        return view('livewire.music-player');
    }
}
