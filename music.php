<?php
if (isset($_GET['a']) && $_GET['a'] === 'rebuild') {
    $cacheFile = __DIR__ . '/api/data/top_music_cache.json';
    $coverCacheFile = __DIR__ . '/api/data/cover_art_cache.json';
    
    if (file_exists($cacheFile)) {
        @unlink($cacheFile);
    }
    if (file_exists($coverCacheFile)) {
        @unlink($coverCacheFile);
    }
    
    header('Location: ' . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    exit;
}

$page_title = "Music 🎶";
require_once __DIR__ . '/header.php';
?>

<style>
.fade-right-mask {
    mask-image: linear-gradient(to right, #000 0%, #000 80%, rgba(0,0,0,0) 100%);
    -webkit-mask-image: linear-gradient(to right, #000 0%, #000 80%, rgba(0,0,0,0) 100%);
}
.tracks-grid {
    grid-auto-columns: 9rem;
}
@media (min-width: 768px) {
    .tracks-grid {
        grid-auto-columns: 12rem;
    }
}
@media (min-width: 1024px) {
    .tracks-grid {
        grid-auto-columns: 14rem;
    }
}
.overflow-x-auto {
    overflow-x: auto;
}
.snap-x {
    scroll-snap-type: x mandatory;
}
.scroll-pl-8 {
    scroll-padding-left: 2rem;
}
.snap-start {
    scroll-snap-align: start;
}
.snap-always {
    scroll-snap-stop: always;
}
.nav-group {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}
.nav-group button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.5rem 0.75rem;
    background-color: transparent;
    color: #a78bfa;
    font-weight: 600;
    font-size: 0.875rem;
    transition: max-width 0.3s ease, opacity 0.3s ease, padding 0.3s ease, color 0.2s;
    border: none;
    cursor: pointer;
    max-width: 200px;
    opacity: 1;
    overflow: hidden;
    white-space: nowrap;
}
.nav-group button:hover {
    color: #ffffff;
}
.nav-group button.nav-group-hidden {
    max-width: 0;
    opacity: 0;
    padding-left: 0;
    padding-right: 0;
    pointer-events: none;
}
</style>

<h1 class="heading mb-2">
    Music 
    <svg class="ml-4 h-12 w-12 text-violet-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
        <path d="M18 3a1 1 0 00-1.196-.98l-10 2A1 1 0 006 5v9.114A4.369 4.369 0 005 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V7.82l8-1.6v5.894A4.37 4.37 0 0015 12c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V3z"/>
    </svg>
</h1>

<p class="text-lg mb-4">My favorite music</p>

<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-4">
    <div>
        <h2 class="font-bold text-3xl">Past Day</h2>
        <p class="text-sm text-slate-400">Most played songs in the last 24 hours</p>
    </div>
    <div class="nav-group">
        <button id="back-btn-tracks-day" type="button" onclick="scrollTracksBack('tracks-day')" class="nav-group-hidden">
            <span aria-hidden="true">←</span>
            <span>Previous</span>
        </button>
        <button id="next-btn-tracks-day" type="button" onclick="scrollTracks('tracks-day')">
            <span>Next</span>
            <span aria-hidden="true">→</span>
        </button>
    </div>
</div>
<div id="tracks-day" class="relative mb-12 max-w-[35rem] md:max-w-[45rem] lg:max-w-[52rem] fade-right-mask before:z-10">
    <div class="px-8 grid grid-rows-2 tracks-grid grid-flow-col gap-4 overflow-x-auto no-scrollbar snap-x snap-mandatory scroll-pl-8">
        <?php for ($i = 0; $i < 24; $i++): ?>
            <div class="rounded-lg overflow-hidden animate-pulse">
                <div class="w-full h-0 pt-[100%] bg-slate-900"></div>
            </div>
        <?php endfor; ?>
    </div>
</div>

<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-4">
    <div>
        <h2 class="font-bold text-3xl">Past Month</h2>
        <p class="text-sm text-slate-400">Your most played songs from the last 30 days</p>
    </div>
    <div class="nav-group">
        <button id="back-btn-tracks-short" type="button" onclick="scrollTracksBack('tracks-short')" class="nav-group-hidden">
            <span aria-hidden="true">←</span>
            <span>Previous</span>
        </button>
        <button id="next-btn-tracks-short" type="button" onclick="scrollTracks('tracks-short')">
            <span>Next</span>
            <span aria-hidden="true">→</span>
        </button>
    </div>
</div>
<div id="tracks-short" class="relative mb-12 max-w-[35rem] md:max-w-[45rem] lg:max-w-[52rem] fade-right-mask before:z-10">
    <div class="px-8 grid grid-rows-2 tracks-grid grid-flow-col gap-4 overflow-x-auto no-scrollbar snap-x snap-mandatory scroll-pl-8">
        <?php for ($i = 0; $i < 24; $i++): ?>
            <div class="rounded-lg overflow-hidden animate-pulse">
                <div class="w-full h-0 pt-[100%] bg-slate-900"></div>
            </div>
        <?php endfor; ?>
    </div>
</div>

<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-4">
    <div>
        <h2 class="font-bold text-3xl">Last 6 Months</h2>
        <p class="text-sm text-slate-400">Most played songs over the last 6 months</p>
    </div>
    <div class="nav-group">
        <button id="back-btn-tracks-medium" type="button" onclick="scrollTracksBack('tracks-medium')" class="nav-group-hidden">
            <span aria-hidden="true">←</span>
            <span>Previous</span>
        </button>
        <button id="next-btn-tracks-medium" type="button" onclick="scrollTracks('tracks-medium')">
            <span>Next</span>
            <span aria-hidden="true">→</span>
        </button>
    </div>
</div>
<div id="tracks-medium" class="relative mb-12 max-w-[35rem] md:max-w-[45rem] lg:max-w-[52rem] fade-right-mask before:z-10">
    <div class="px-8 grid grid-rows-2 tracks-grid grid-flow-col gap-4 overflow-x-auto no-scrollbar snap-x snap-mandatory scroll-pl-8">
        <?php for ($i = 0; $i < 24; $i++): ?>
            <div class="rounded-lg overflow-hidden animate-pulse">
                <div class="w-full h-0 pt-[100%] bg-slate-900"></div>
            </div>
        <?php endfor; ?>
    </div>
</div>

<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-4">
    <div>
        <h2 class="font-bold text-3xl">All Time</h2>
        <p class="text-sm text-slate-400">Most played songs of all time</p>
    </div>
    <div class="nav-group">
        <button id="back-btn-tracks-long" type="button" onclick="scrollTracksBack('tracks-long')" class="nav-group-hidden">
            <span aria-hidden="true">←</span>
            <span>Previous</span>
        </button>
        <button id="next-btn-tracks-long" type="button" onclick="scrollTracks('tracks-long')">
            <span>Next</span>
            <span aria-hidden="true">→</span>
        </button>
    </div>
</div>
<div id="tracks-long" class="relative mb-12 max-w-[35rem] md:max-w-[45rem] lg:max-w-[52rem] fade-right-mask before:z-10">
    <div class="px-8 grid grid-rows-2 tracks-grid grid-flow-col gap-4 overflow-x-auto no-scrollbar snap-x snap-mandatory scroll-pl-8">
        <?php for ($i = 0; $i < 24; $i++): ?>
            <div class="rounded-lg overflow-hidden animate-pulse">
                <div class="w-full h-0 pt-[100%] bg-slate-900"></div>
            </div>
        <?php endfor; ?>
    </div>
</div>

<script>
    function updateButtons(sectionId) {
        const section = document.getElementById(sectionId);
        if (!section) return;
        const container = section.querySelector('div');
        if (!container) return;
        const backBtn = document.getElementById(`back-btn-${sectionId}`);
        const nextBtn = document.getElementById(`next-btn-${sectionId}`);
        if (!backBtn || !nextBtn) return;
        const scrollLeft = container.scrollLeft;
        const maxScroll = container.scrollWidth - container.clientWidth;
        if (scrollLeft <= 5) {
            backBtn.classList.add('nav-group-hidden');
        } else {
            backBtn.classList.remove('nav-group-hidden');
        }
        if (scrollLeft >= maxScroll - 5) {
            nextBtn.classList.add('nav-group-hidden');
        } else {
            nextBtn.classList.remove('nav-group-hidden');
        }
    }
    ['tracks-day', 'tracks-short', 'tracks-medium', 'tracks-long'].forEach(sectionId => {
        const section = document.getElementById(sectionId);
        if (section) {
            const container = section.querySelector('div');
            if (container) {
                container.addEventListener('scroll', () => {
                    updateButtons(sectionId);
                });
            }
        }
    });
    const allTracks = {
        'tracks-day': [],
        'tracks-short': [],
        'tracks-medium': [],
        'tracks-long': []
    };
    const renderedCount = {
        'tracks-day': 8,
        'tracks-short': 8,
        'tracks-medium': 8,
        'tracks-long': 8
    };
    const queuedCovers = new Set();
    const coverQueue = [];
    let activeFetches = 0;
    const MAX_CONCURRENT_FETCHES = 6;
    function queueCoverFetch(elementId, index, trackName, artistName) {
        const key = `${elementId}-${index}`;
        if (queuedCovers.has(key)) return;
        queuedCovers.add(key);
        coverQueue.push({ elementId, index, trackName, artistName });
        processCoverQueue();
    }
    function processCoverQueue() {
        if (activeFetches >= MAX_CONCURRENT_FETCHES || coverQueue.length === 0) return;
        while (activeFetches < MAX_CONCURRENT_FETCHES && coverQueue.length > 0) {
            activeFetches++;
            const task = coverQueue.shift();
            const { elementId, index, trackName, artistName } = task;
            fetch(`api/coverArt.php?track=${encodeURIComponent(trackName)}&artist=${encodeURIComponent(artistName)}`)
                .then(res => res.json())
                .then(data => {
                    if (data.image_url) {
                        if (allTracks[elementId] && allTracks[elementId][index]) {
                            allTracks[elementId][index].album.images[0].url = data.image_url;
                            allTracks[elementId][index].isPlaceholder = false;
                        }
                        const img = document.querySelector(`a[data-section="${elementId}"][data-index="${index}"] img`);
                        if (img) {
                            img.src = data.image_url;
                        }
                    }
                })
                .catch(console.error)
                .finally(() => {
                    activeFetches--;
                    processCoverQueue();
                });
        }
    }
    function renderTrackList(tracks, elementId) {
        const wrapper = document.getElementById(elementId);
        if (!wrapper) return;
        const container = wrapper.querySelector('div');
        if (!container) return;
        if (!tracks || !tracks.items || tracks.items.length === 0) {
            container.innerHTML = '<p class="text-lg px-8 py-4 opacity-80">No tracks found.</p>';
            return;
        }
        const countToRender = renderedCount[elementId];
        const visibleItems = tracks.items.slice(0, countToRender);
        let html = '';
        visibleItems.forEach((track, index) => {
            const artistsNames = track.artists.map(a => `<p class="text-sm md:text-base leading-tight md:leading-tight opacity-80">${a.name}</p>`).join('');
            const albumArt = track.album?.images?.[0]?.url || 'public/images/emptysong.jpg';
            const trackUrl = track.external_urls?.lastfm || track.external_urls?.spotify || '#';
            const playsHtml = track.stats?.playcount ? `
                <div class="flex items-center gap-2 text-sm text-violet-400 font-semibold">
                    <svg class="h-4 w-4 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                    </svg>
                    <span>${track.stats.playcount.toLocaleString()} plays</span>
                </div>
            ` : '';
            html += `
            <a href="${trackUrl}" target="_blank" rel="noopener noreferrer" data-section="${elementId}" data-index="${index}" class="group relative snap-start snap-always overflow-hidden rounded-3xl border border-white/10 bg-slate-950 shadow-lg transition hover:border-white/20 hover:shadow-xl flex flex-col h-full">
                <div class="relative overflow-hidden rounded-3xl bg-slate-900">
                    <img src="${albumArt}" alt="${track.name}" width="512" height="512" onerror="this.onerror=null;this.src='public/images/emptysong.jpg'" class="h-full min-h-[12rem] w-full object-cover transition duration-300 group-hover:scale-[1.02]" loading="lazy" />
                </div>
                <div class="p-4 sm:p-5 flex flex-col flex-grow">
                    <p class="font-bold text-lg md:text-xl leading-tight text-white line-clamp-2">${track.name}</p>
                    <div class="mt-2 space-y-1">
                        ${artistsNames}
                    </div>
                    <div class="mt-auto pt-3">
                        ${playsHtml}
                    </div>
                </div>
            </a>`;
        });
        container.innerHTML = html;
        updateButtons(elementId);
    }
    function renderTrackError(message, elementId) {
        const wrapper = document.getElementById(elementId);
        if (!wrapper) return;
        const container = wrapper.querySelector('div');
        if (!container) return;
        container.innerHTML = `<p class="text-lg px-8 py-4 opacity-80">${message}</p>`;
        updateButtons(elementId);
    }
    function scrollTracks(sectionId) {
        const section = document.getElementById(sectionId);
        if (!section) return;
        const container = section.querySelector('div');
        if (!container) return;
        const savedScrollLeft = container.scrollLeft;
        const totalItems = allTracks[sectionId].length;
        let didRender = false;
        if (renderedCount[sectionId] < totalItems) {
            renderedCount[sectionId] = Math.min(renderedCount[sectionId] + 6, totalItems);
            renderTrackList({ items: allTracks[sectionId] }, sectionId);
            didRender = true;
        }
        if (didRender) {
            container.scrollLeft = savedScrollLeft;
        }
        setTimeout(() => {
            const card = container.querySelector('a');
            if (!card) return;
            const cardWidth = card.offsetWidth;
            const style = window.getComputedStyle(container);
            const gap = parseFloat(style.columnGap) || parseFloat(style.gap) || 16;
            const columnWidth = cardWidth + gap;
            const currentColumn = Math.round(savedScrollLeft / columnWidth);
            const nextColumn = currentColumn + 3;
            container.scrollTo({
                left: nextColumn * columnWidth,
                behavior: 'smooth'
            });
        }, 50);
    }
    function scrollTracksBack(sectionId) {
        const section = document.getElementById(sectionId);
        if (!section) return;
        const container = section.querySelector('div');
        if (!container) return;
        const savedScrollLeft = container.scrollLeft;
        const card = container.querySelector('a');
        if (!card) return;
        const cardWidth = card.offsetWidth;
        const style = window.getComputedStyle(container);
        const gap = parseFloat(style.columnGap) || parseFloat(style.gap) || 16;
        const columnWidth = cardWidth + gap;
        const currentColumn = Math.round(savedScrollLeft / columnWidth);
        const nextColumn = Math.max(0, currentColumn - 3);
        container.scrollTo({
            left: nextColumn * columnWidth,
            behavior: 'smooth'
        });
    }
    fetch('api/topMusic.php')
        .then(res => res.json())
        .then(data => {
            if (data.error) {
                renderTrackError(data.error, 'tracks-day');
                renderTrackError(data.error, 'tracks-short');
                renderTrackError(data.error, 'tracks-medium');
                renderTrackError(data.error, 'tracks-long');
                return;
            }
            allTracks['tracks-day'] = data.day?.items || [];
            allTracks['tracks-short'] = data.short?.items || [];
            allTracks['tracks-medium'] = data.medium?.items || [];
            allTracks['tracks-long'] = data.long?.items || [];

            renderTrackList(data.day, 'tracks-day');
            renderTrackList(data.short, 'tracks-short');
            renderTrackList(data.medium, 'tracks-medium');
            renderTrackList(data.long, 'tracks-long');

            ['tracks-day', 'tracks-short', 'tracks-medium', 'tracks-long'].forEach(elementId => {
                const tracks = allTracks[elementId];
                for (let i = 0; i < tracks.length; i++) {
                    if (tracks[i] && tracks[i].isPlaceholder) {
                        queueCoverFetch(elementId, i, tracks[i].name, tracks[i].artists[0]?.name || '');
                    }
                }
            });
        })
        .catch(error => {
            renderTrackError('Unable to load tracks.', 'tracks-day');
            renderTrackError('Unable to load tracks.', 'tracks-short');
            renderTrackError('Unable to load tracks.', 'tracks-medium');
            renderTrackError('Unable to load tracks.', 'tracks-long');
            console.error(error);
        });
</script>

<?php
require_once __DIR__ . '/footer.php';
?>