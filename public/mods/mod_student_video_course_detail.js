/**
 * Student Video Course Detail Module
 * Handles video course viewing interface similar to Udemy
 */

// Simple initialization without class
function initStudentVideoCourse() {
    console.log('Student video course module loaded');

    // Bind click events to video items
    document.addEventListener('click', function(e) {
        if (e.target.closest('.video-item')) {
            e.preventDefault();
            const videoItem = e.target.closest('.video-item');
            console.log('Video item clicked:', videoItem.dataset.title);
            playVideo(videoItem);
        }
    });
}

function playVideo(videoItem) {
    console.log('Playing video:', videoItem.dataset.title);

    // Remove active class from all video items
    document.querySelectorAll('.video-item').forEach(item => {
        item.classList.remove('active');
    });

    // Add active class to clicked video
    videoItem.classList.add('active');

    // Update video player
    const embeddedVideo = videoItem.dataset.embeddedVideo;
    const title = videoItem.dataset.title;
    const description = videoItem.dataset.description;

    console.log('Embedded video content:', embeddedVideo);

    // Update video player content
    const videoPlayer = document.getElementById('videoPlayer');
    const videoWrapper = videoPlayer ? videoPlayer.querySelector('.video-content-wrapper') : null;

    if (videoPlayer && videoWrapper) {
        console.log('Video player found, updating content...');
        // Clear existing content first
        videoWrapper.innerHTML = '';

        // Add the new embedded video content directly
        videoWrapper.innerHTML = embeddedVideo;

        // Force re-render by temporarily hiding and showing
        videoPlayer.style.display = 'none';
        setTimeout(() => {
            videoPlayer.style.display = 'block';
            console.log('Video player updated');
        }, 10);
    } else {
        console.error('Video player or wrapper element not found!');
    }

    // Update video info
    const titleElement = document.getElementById('currentVideoTitle');
    const descriptionElement = document.getElementById('currentVideoDescription');

    if (titleElement) {
        titleElement.textContent = title;
    }

    if (descriptionElement) {
        if (description) {
            descriptionElement.textContent = description;
            descriptionElement.style.display = 'block';
        } else {
            descriptionElement.style.display = 'none';
        }
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    initStudentVideoCourse();
});

// Also try immediate initialization in case DOM is already loaded
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initStudentVideoCourse);
} else {
    initStudentVideoCourse();
}
