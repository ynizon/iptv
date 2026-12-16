<svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <defs>
        <symbol id="ci-play" viewBox="0 0 24 24"><g fill="currentColor"><path d="M7 4.5v15l12-7.5z"/></g></symbol>
        <symbol id="ci-pause" viewBox="0 0 24 24"><g fill="currentColor"><rect x="6" y="4.5" width="4" height="15" rx="1"/><rect x="14" y="4.5" width="4" height="15" rx="1"/></g></symbol>
        <symbol id="ci-copy" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></g></symbol>
        <symbol id="ci-tv" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="13" rx="2"/><path d="M8 22h8"/></g></symbol>
    </defs>
</svg>
<div class="catalog" id="radios" data-labels="{{ json_encode(['error' => __('This radio cannot be played for now.')]) }}">
    <div class="cat-tabs" role="tablist" aria-label="{{__("Content type")}}">
        <button type="button" class="cat-tab active" role="tab" aria-selected="true">{{__("Radios")}} <span>{{count($radios)}}</span></button>
    </div>

    @if (count($radios) == 0)
        <div class="cat-empty">{{__("No result.")}}</div>
    @else
        <p class="cat-count">{{__("Played live in this page: the radio goes on while you browse the catalog.")}}</p>
        <div class="cat-grid cat-grid-channels">
            @foreach ($radios as $radio)
                <div class="cat-channel cat-radio" data-stream="{{$radio['url']}}">
                    <button type="button" class="cat-channel-link" onclick="radioToggle(this.parentNode)" aria-label="{{__("Listen to :name", ['name' => $radio['name']])}}">
                        <span class="cat-radio-cover">
                            @if (!empty($radio['logo']))
                                <img class="cat-logo cat-radio-logo" loading="lazy" src="/assets/img/radios/{{$radio['logo']}}" alt="" data-name="{{$radio['name']}}" onerror="catalogLogoMissing(this)">
                            @else
                                <span class="cat-logo cat-logo-text" aria-hidden="true">{{$radio['name']}}</span>
                            @endif
                            <span class="cat-radio-state" aria-hidden="true">
                                <svg class="cat-radio-play" width="18" height="18"><use href="#ci-play"/></svg>
                                <svg class="cat-radio-pause" width="18" height="18"><use href="#ci-pause"/></svg>
                            </span>
                        </span>
                        <span class="cat-channel-name">{{$radio['name']}}</span>
                    </button>
                    <div class="cat-channel-actions">
                        <button type="button" class="cat-icon" onclick="navigator.clipboard.writeText(@js($radio['url']))" aria-label="{{__("Copy link")}}" title="{{__("Copy link")}}">
                            <svg width="16" height="16" aria-hidden="true"><use href="#ci-copy"/></svg>
                        </button>
                        <button type="button" class="cat-icon" title="{{$tvLink}}" onclick="addTvStream(this, @js($radio['url']), @js($tvLink))" aria-label="{{__("Send to TV")}}">
                            <svg width="16" height="16" aria-hidden="true"><use href="#ci-tv"/></svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<script>
    // One player for the whole page, out of the list: the radio goes on when another category is shown
    window.radioPlayer = window.radioPlayer || (function () {
        const audio = new Audio();
        audio.preload = "none";
        ["playing", "pause", "waiting", "error"].forEach((type) => audio.addEventListener(type, () => radioRender()));
        return audio;
    })();

    function radioToggle(tile) {
        const player = window.radioPlayer;
        if (player.dataset.stream === tile.dataset.stream && !player.paused) {
            player.pause();
            return;
        }
        if (player.dataset.stream !== tile.dataset.stream) {
            player.dataset.stream = tile.dataset.stream;
            player.src = tile.dataset.stream;
        } else {
            // A live stream: back to now, not where it was paused
            player.load();
        }
        player.play().catch(() => radioRender());
        radioRender();
    }

    function radioRender() {
        const player = window.radioPlayer;
        const root = document.getElementById("radios");
        if (!root) {
            return;
        }
        const failed = player.error !== null;
        root.querySelectorAll(".cat-radio").forEach((tile) => {
            const current = tile.dataset.stream === player.dataset.stream;
            tile.classList.toggle("playing", current && !player.paused && !failed);
            tile.classList.toggle("loading", current && !player.paused && !failed && player.readyState < 3);
            tile.classList.toggle("failed", current && failed);
            tile.title = current && failed ? JSON.parse(root.dataset.labels).error : "";
        });
    }

    radioRender();
</script>
