# DEPRAX Beats

Minimal, zero-database self-hosted audio showcase built in a single PHP file. Designed and tested to run smoothly on legacy hardware (**Raspberry Pi 1 Model B**, ARMv6, 512MB RAM) using **DietPi**, **Lighttpd**, **PHP-FPM**, and **Tailscale Funnel**.

## Repository Structure
- `index.php` — Scans the current directory for `.mp3` and `.ogg` files and renders an HTML5 audio player list.
- `lighttpd-deprax.conf.example` — Minimal Lighttpd configuration snippet (PHP-FPM socket + bandwidth throttling).
- `.gitignore` — Prevents personal audio files and generated QR codes from being committed.

## Key Optimizations for Legacy Hardware
- **Lazy loading (`preload="none"`)**: Prevents mobile browsers from downloading all tracks at once when opening the page, avoiding CPU spikes during TLS/tunnel encryption.
- **Per-connection throttling (`connection.kbytes-per-second = 150`)**: Caps download speed in Lighttpd so the single-core CPU doesn't saturate at 100% under Tailscale Funnel.
- **Single-track playback**: Lightweight vanilla JS pauses any other playing track when a new one starts.
- **Safe URLs & escaping**: Handles spaces, quotes, and special characters in filenames via `rawurlencode()` and `htmlspecialchars()`.

## Rebuild from Scratch (DietPi)

### 1. Install packages
```bash
apt update
apt install -y lighttpd php-fpm qrencode