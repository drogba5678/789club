let isUseDefaultUI = true;
var isPlaying = false;
var player;
var middleViewEl;
var defaultUrl = "rtmp://bintu-play.nanocosmos.de/play";
var defaultServer = {
    "websocket": "wss://bintu-play.nanocosmos.de:443/h5live/stream",
    "hls": "https://bintu-play.nanocosmos.de:443/h5live/http/playlist.m3u8",
    "progressive": "https://bintu-play.nanocosmos.de:443/h5live/http/stream.mp4"
}

var soundoff = $('.soundoff');
var soundon = $('.soundon');
var isMuteH = true;
var params = new URL(window.location.href).searchParams;
var enableSound = params.get("enableSound");

var streamNames = [
    "NsbBK-YjONh?token=6052394a18cc20be2792cdc2"
];

var config = {
    "source": {
        "entries": [{
                "index": 0,
                "label": "high",
                "tag": "this is a high quality stream",
                "info": {
                    "bitrate": 1200,
                    "width": 1280,
                    "height": 720,
                    "framerate": 30
                },
                "h5live": {
                    "server": defaultServer,
                    "rtmp": {
                        "url": defaultUrl,
                        "streamname": streamNames[0]
                    }
                }
            },
            {
                "index": 1,
                "label": "medium",
                "tag": "this is a medium quality stream",
                "info": {
                    "bitrate": 800,
                    "width": 864,
                    "height": 480,
                    "framerate": 30
                },
                "h5live": {
                    "server": defaultServer,
                    "rtmp": {
                        "url": defaultUrl,
                        "streamname": streamNames[0]
                    }
                }
            },
            {
                "index": 2,
                "label": "low",
                "tag": "this is a low quality stream",
                "info": {
                    "bitrate": 400,
                    "width": 426,
                    "height": 240,
                    "framerate": 15
                },
                "h5live": {
                    "server": defaultServer,
                    "rtmp": {
                        "url": defaultUrl,
                        "streamname": streamNames[0]
                    }
                }
            }
        ],
        "options": {
            "adaption": {
                "rule": "none"
            },
            "switch": {
                'method': 'server',
                'pauseOnError': false,
                'forcePlay': true,
                'fastStart': false,
                'timeout': 10,
            }
        },
        "startIndex": 1
    },
    "playback": {
        "autoplay": true,
        "automute": true,
        "muted": true
    },
    "style": {
        "displayMutedAutoplay": false,
        "controls": false,
        "fullScreenControl": false,
        "interactive": true
    },
    "events": {
        "onSwitchStreamSuccess": function(e) {
            //console.log(e);
        },
        "onReady": function(e) {
            middleViewEl = document.getElementById('middleView-playerDiv');
            middleViewEl.ontouchmove = function(event) {
                event.preventDefault();
            }
        },
        "onPlay": function(e) {
            middleViewEl.style.display = "none";
            if (isMuteH) {
                setSoundOffEl();
                if (enableSound == null || enableSound == undefined || enableSound == "true") {
                    soundoff.click();
                }
            } else {
                setSoundOnEl();
            }
            isPlaying = true;
            
        },
        "onMute": function(e) {
            if (isPlaying) {
                setSoundOffEl();
            }

            isMuteH = true;
        },
        "onUnmute": function(e) {
            if (isPlaying) {
                setSoundOnEl();
            }

            isMuteH = false;
        },
        "onPause": function(e) {
            hideSoundEl();
            if (e.data != null && e.data != undefined && e.data.reason != null && e.data.reason != undefined && e.data.reason !== "playbacksuspended") {
                console.log(e);
            } else {
                window.location.reload();
            }
            isPlaying = false;
        },
        "onLoading": function(e) {},
        "onStartBuffering": function(e) {},
        "onStopBuffering": function(e) {}
    }
}

$(window).on("load", function () {
    var getHtmlIframe = $("#pridiviframe").html();
    if (/android/i.test(userAgent) || (/iPad|iPhone|iPod/.test(userAgent) && !window.MSStream) || isIPadPro) {
        $("#pridivbox").html(getHtmlIframe);
        $("#pridiviframe").remove();
        callApiToken();
    } else {
        callApiToken();
    }
    
});

function callApiToken() {
    player = new NanoPlayer("playerDiv");
    player.setup(config).then(function(config) {}, function(error) {
        alert(error.message);
    });
}

var playerDiv = document.getElementById('playerDiv');
var videoEl = document.getElementsByClassName('h5live-playerDiv');
videoEl.ontouchmove = function(event) {
    event.preventDefault();
}

var blocktouchEl = document.getElementsByClassName('blocktouch-playerDiv');
blocktouchEl.ontouchmove = function(event) {
    event.preventDefault();
}

blocktouchEl.ontouchstart = function(event) {
    event.preventDefault();
}

var soundOffEl = document.getElementsByClassName("soundoff");
soundOffEl.ontouchmove = function(event) {
    event.preventDefault();
}

var soundOnEl = document.getElementsByClassName("soundon");
soundOnEl.ontouchmove = function(event) {
    event.preventDefault();
}

function soundOn() {
    player.unmute();
}

function soundOff() {
    player.mute();
}

function setSoundOnEl() {
    soundOffEl[0].style.display = "none";
    soundOnEl[0].style.display = "block";
}

function setSoundOffEl() {
    soundOffEl[0].style.display = "block";
    soundOnEl[0].style.display = "none";
}

function hideSoundEl() {
    soundOffEl[0].style.display = "none";
    soundOnEl[0].style.display = "none";
}