/**
 * Video block — play button replaces thumbnail with YouTube iframe.
 * Usage: <div data-video-embed="https://youtube.com/embed/...">
 */
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-video-embed]').forEach(player => {
        const embedUrl = player.dataset.videoEmbed;
        if (!embedUrl || embedUrl === '#') return;

        const activate = () => {
            const iframe = document.createElement('iframe');
            iframe.src             = embedUrl;
            iframe.allow           = 'autoplay; encrypted-media; picture-in-picture';
            iframe.allowFullscreen = true;
            iframe.title           = 'Corporate video';
            // Hide thumbnail + play btn, show iframe
            player.querySelectorAll('.video-block__thumb, .video-block__thumb-placeholder, .video-block__play-btn')
                  .forEach(el => (el.style.display = 'none'));
            player.appendChild(iframe);
            player.removeEventListener('click',   activate);
            player.removeEventListener('keydown', onKey);
        };

        const onKey = e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); activate(); } };

        player.addEventListener('click',   activate);
        player.addEventListener('keydown', onKey);
    });
});
