# DEPRAX Beats

Minimal self-hosted audio showcase built for low-power hardware (tested on a Raspberry Pi 1 Model B running DietPi, Lighttpd, PHP-FPM, and Tailscale Funnel).

## Features
- Zero-database directory scan for `.mp3` and `.ogg` tracks.
- Lazy audio loading (`preload="none"`) to keep CPU/encryption spikes low.
- Single-track playback enforcement in vanilla JS.
- Safe HTML escaping and URL segment encoding.

## Deployment notes
- Drop `index.php` into your web root.
- Upload tracks directly to the same directory (ignored by Git via `.gitignore`).
- For low-power boards under HTTPS tunnels, consider per-connection bandwidth throttling in Lighttpd (`connection.kbytes-per-second`).