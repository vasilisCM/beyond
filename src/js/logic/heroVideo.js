import Player from "@vimeo/player";

// Home hero: fullscreen Vimeo / YouTube video.
// - Autoplays muted on page load (browsers block autoplay with sound), loops, no player UI.
// - Our own buttons: play/pause + sound on/off.
// - Vimeo: Do Not Track (dnt) → no cookies, so it can play before the cookie banner is answered.
// - Picks the highest quality the video offers (Vimeo), falls back silently if the plan doesn't allow it.
// - Pauses while the hero is off-screen (unless the visitor paused it themselves).
// - prefers-reduced-motion: no autoplay, the visitor presses play.

const QUALITY_ORDER = ["8k", "6k", "5k", "4k", "2k", "1440p", "1080p", "720p", "540p", "360p", "240p"];

export default function heroVideo(selector = "[data-hero-video]") {
  const section = document.querySelector(selector);
  if (!section) return;

  const type = section.dataset.heroVideo;
  const id = section.dataset.videoId;
  const mount = section.querySelector("[data-hero-player]");
  const playButton = section.querySelector("[data-hero-play]");
  const soundButton = section.querySelector("[data-hero-sound]");
  if (!id || !mount) return;

  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const state = { playing: false, muted: true, pausedByUser: reduceMotion };

  const render = () => {
    section.classList.toggle("is-playing", state.playing);
    section.classList.toggle("is-muted", state.muted);
    playButton?.setAttribute("aria-label", state.playing ? playButton.dataset.labelPause : playButton.dataset.labelPlay);
    soundButton?.setAttribute("aria-label", state.muted ? soundButton.dataset.labelOn : soundButton.dataset.labelOff);
  };

  const setRatio = (width, height) => {
    if (width && height) section.style.setProperty("--video-ratio", width / height);
  };

  let api = null; // { play, pause, mute, unmute }

  if (type === "file") {
    api = nativeVideo(mount, state, render, setRatio, reduceMotion);
  } else if (type === "youtube") {
    api = youtube(mount, id, state, render, setRatio, reduceMotion);
  } else {
    api = vimeo(mount, id, state, render, reduceMotion);
  }

  playButton?.addEventListener("click", () => {
    if (state.playing) {
      state.pausedByUser = true;
      api.pause();
    } else {
      state.pausedByUser = false;
      api.play();
    }
  });

  soundButton?.addEventListener("click", () => {
    if (state.muted) {
      api.unmute();
      if (!state.playing) {
        state.pausedByUser = false;
        api.play();
      }
    } else {
      api.mute();
    }
  });

  // Pause off-screen, resume when back (only if the visitor didn't pause it)
  if ("IntersectionObserver" in window) {
    new IntersectionObserver(
      ([entry]) => {
        if (!entry.isIntersecting && state.playing) api.pause();
        if (entry.isIntersecting && !state.playing && !state.pausedByUser) api.play();
      },
      { threshold: 0.15 },
    ).observe(section);
  }

  // iOS Low Power Mode / data saver block autoplay: start on the visitor's first touch anywhere on the page
  const kick = () => {
    if (!state.playing && !state.pausedByUser) api.play();
  };
  ["touchstart", "pointerdown", "scroll"].forEach((evt) => window.addEventListener(evt, kick, { once: true, passive: true }));

  render();
}

function vimeo(mount, id, state, render, reduceMotion) {
  const player = new Player(mount, {
    url: `https://vimeo.com/${id}`, // "123456789" or "123456789/hash" (unlisted)
    // background mode = Vimeo's own "hero video" mode: muted inline autoplay + loop, no UI. Most reliable autoplay on iOS.
    // Sound can still be turned on with our button (setVolume).
    background: !reduceMotion,
    autoplay: !reduceMotion,
    muted: true,
    loop: true,
    controls: false,
    playsinline: true,
    dnt: true,
    autopause: false,
    title: false,
    byline: false,
    portrait: false,
    keyboard: false,
    pip: false,
  });

  const section = mount.closest("[data-hero-video]");

  player.on("play", () => {
    state.playing = true;
    render();
  });
  player.on("pause", () => {
    state.playing = false;
    render();
  });
  player.on("volumechange", (data) => {
    state.muted = data.volume === 0;
    render();
  });

  player.ready().then(async () => {
    try {
      const [width, height] = await Promise.all([player.getVideoWidth(), player.getVideoHeight()]);
      if (width && height) section.style.setProperty("--video-ratio", width / height);
    } catch (e) {}

    // Highest quality only outside background mode (there Vimeo picks it itself, and setQuality stalls playback)
    if (reduceMotion) {
      try {
        const qualities = (await player.getQualities()).map((q) => q.id);
        const best = QUALITY_ORDER.find((q) => qualities.includes(q));
        if (best) await player.setQuality(best);
      } catch (e) {}
    }

    // Watchdog: some browsers (iOS, some desktop Chrome sessions) report "play" but stay at 0:00 → start it again
    const ensurePlaying = async () => {
      if (state.pausedByUser) return;
      try {
        const [paused, time] = await Promise.all([player.getPaused(), player.getCurrentTime()]);
        if (paused || time === 0) await player.play();
      } catch (e) {}
    };
    ensurePlaying();
    setTimeout(ensurePlaying, 1500);
    setTimeout(ensurePlaying, 4000);
  });

  return {
    play: () => player.play().catch(() => {}),
    pause: () => player.pause().catch(() => {}),
    mute: () => player.setMuted(true).then(() => player.setVolume(0)).catch(() => {}),
    unmute: () =>
      player
        .setMuted(false)
        .then(() => player.setVolume(1))
        .catch(() => {}),
  };
}

function youtube(mount, id, state, render, setRatio, reduceMotion) {
  let player = null;
  const queue = [];
  setRatio(16, 9);

  const create = () => {
    player = new window.YT.Player(mount, {
      host: "https://www.youtube-nocookie.com",
      videoId: id,
      playerVars: {
        autoplay: reduceMotion ? 0 : 1,
        mute: 1,
        controls: 0,
        loop: 1,
        playlist: id,
        playsinline: 1,
        rel: 0,
        modestbranding: 1,
        disablekb: 1,
        iv_load_policy: 3,
        fs: 0,
      },
      events: {
        onReady: () => {
          queue.splice(0).forEach((fn) => fn());
        },
        onStateChange: (event) => {
          state.playing = event.data === window.YT.PlayerState.PLAYING;
          state.muted = player.isMuted();
          render();
        },
      },
    });
  };

  if (window.YT && window.YT.Player) {
    create();
  } else {
    const previous = window.onYouTubeIframeAPIReady;
    window.onYouTubeIframeAPIReady = () => {
      if (previous) previous();
      create();
    };
    const script = document.createElement("script");
    script.src = "https://www.youtube.com/iframe_api";
    document.head.appendChild(script);
  }

  const run = (fn) => (player && player.playVideo ? fn() : queue.push(fn));

  return {
    play: () => run(() => player.playVideo()),
    pause: () => run(() => player.pauseVideo()),
    mute: () =>
      run(() => {
        player.mute();
        state.muted = true;
        render();
      }),
    unmute: () =>
      run(() => {
        player.unMute();
        player.setVolume(100);
        state.muted = false;
        render();
      }),
  };
}

// MP4 straight from the site (<video muted playsinline autoplay loop>): plays on every phone/browser, no iframe
function nativeVideo(video, state, render, setRatio, reduceMotion) {
  video.muted = true;
  video.defaultMuted = true;
  if (reduceMotion) {
    video.removeAttribute("autoplay");
    video.pause();
  }

  const sync = () => {
    state.playing = !video.paused;
    state.muted = video.muted;
    render();
  };
  ["play", "playing", "pause", "volumechange"].forEach((evt) => video.addEventListener(evt, sync));
  video.addEventListener("loadedmetadata", () => setRatio(video.videoWidth, video.videoHeight));
  if (video.readyState >= 1) setRatio(video.videoWidth, video.videoHeight);

  const play = () => video.play().catch(() => {});
  if (!reduceMotion) play();

  return {
    play,
    pause: () => video.pause(),
    mute: () => {
      video.muted = true;
    },
    unmute: () => {
      video.muted = false;
      video.volume = 1;
    },
  };
}
